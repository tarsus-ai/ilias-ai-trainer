<?php

declare(strict_types=1);

namespace TarsusIlias\Tests\Service;

use TarsusIlias\Client\ClientFactory;
use TarsusIlias\Client\ConfigurationException;
use TarsusIlias\Client\MockClient;
use TarsusIlias\Client\TransportException;
use TarsusIlias\Index\Repository;
use TarsusIlias\Index\Status;
use TarsusIlias\Material\ResourceId;
use TarsusIlias\Service\ManagerApi;
use TarsusIlias\Support\Config;
use TarsusIlias\Tests\PluginTestCase;

/**
 * The knowledge blocks panel on the teacher's side: the blocks of indexed
 * material of this course only, changed or deleted only when they belong
 * to that material, and every refusal of Tarsus answered with its message.
 * The demo client stands in for the brain.
 */
final class KnowledgeBlocksTest extends PluginTestCase
{
    /** The course the Tarsus object lives in. */
    private const COURSE = 12;

    /** The Tarsus object. */
    private const OBJECT = 7;

    /** A file in the course. */
    private const FILE = 34;

    /** @var array<string, array<string, mixed>> The fake material table: resource id => row. */
    private array $materials = [];

    /** Whether the teacher may read the material. */
    private bool $readable = true;

    protected function setUp(): void
    {
        parent::setUp();
        $this->installCourse();
        ClientFactory::override(new MockClient());
    }

    protected function tearDown(): void
    {
        ClientFactory::override(null);
        parent::tearDown();
    }

    public function testTheBlocksOfIndexedMaterialAreListed(): void
    {
        $resourceid = $this->material(Status::INDEXED);
        $answer = $this->api()->bits($resourceid, '');
        $this->assertTrue($answer['ok']);
        $this->assertSame('', $answer['error']);
        $this->assertCount(3, $answer['bits']);
        $this->assertSame(['id', 'type', 'title', 'text', 'image', 'edited'], array_keys($answer['bits'][0]), 'the resource of a block stays on the server');
        $this->assertSame('Sample block 1', $answer['bits'][0]['title']);
        $this->assertFalse($answer['bits'][0]['edited']);
        $this->assertSame('', $answer['offset'], 'one page');
        $this->assertFalse($answer['changed']);
    }

    public function testChangedMaterialSaysItsBlocksAreAboutToBeReplaced(): void
    {
        $answer = $this->api()->bits($this->material(Status::PENDING_REINDEX), '');
        $this->assertTrue($answer['ok']);
        $this->assertTrue($answer['changed'], 'the panel warns that indexing again replaces the changes');
    }

    public function testMaterialWithoutBlocksIsRefused(): void
    {
        $resourceid = $this->material(Status::NOT_INDEXED);
        $answer = $this->api()->bits($resourceid, '');
        $this->assertFalse($answer['ok']);
        $this->assertSame('bits_not_indexed', $answer['error']);
        $this->assertFalse($answer['row']['canbits'], 'the row loses its button');

        $answer = $this->api()->bits(ResourceId::build(self::COURSE, 'file', 99), '');
        $this->assertSame('bits_not_indexed', $answer['error'], 'material the plugin never indexed');
    }

    public function testOnlyThisCoursesMaterialIsShownOrChanged(): void
    {
        $other = ResourceId::build(55, 'file', self::FILE);
        $this->materials[$other] = $this->row($other, Status::INDEXED);
        $api = $this->api();
        $this->assertSame('invalid_resource', $api->bits($other, '')['error']);
        $this->assertSame('invalid_resource', $api->editBit($other, self::blockOf($other), 'Title', 'Text')['error']);
        $this->assertSame('invalid_resource', $api->deleteBit($other, self::blockOf($other))['error']);
        $this->assertSame('invalid_resource', $api->bits('not-a-resource', '')['error']);

        $resourceid = $this->material(Status::INDEXED);
        $this->readable = false;
        $this->assertSame('invalid_resource', $api->bits($resourceid, '')['error'], 'material the teacher may not read');
    }

    public function testABlockIsChanged(): void
    {
        $resourceid = $this->material(Status::INDEXED);
        $bitid = $this->firstBlock($resourceid);
        $answer = $this->api()->editBit($resourceid, $bitid, '  Photosynthesis ', " Plants turn light into sugar.\n");
        $this->assertTrue($answer['ok']);
        $this->assertNotSame($bitid, $answer['bit']['id'], 'Tarsus files a changed block under a new id');
        $this->assertSame('Photosynthesis', $answer['bit']['title']);
        $this->assertSame('Plants turn light into sugar.', $answer['bit']['text']);
        $this->assertTrue($answer['bit']['edited']);
    }

    public function testTheTextIsChecked(): void
    {
        $resourceid = $this->material(Status::INDEXED);
        $bitid = $this->firstBlock($resourceid);
        $api = $this->api();
        $this->assertSame('bit_text_required', $api->editBit($resourceid, $bitid, 'Title', "  \n ")['error']);
        $this->assertSame('bit_too_long', $api->editBit($resourceid, $bitid, str_repeat('a', 1001), 'Text')['error']);
        $this->assertSame('bit_too_long', $api->editBit($resourceid, $bitid, 'Title', str_repeat('a', 50001))['error']);
        $answer = $api->editBit($resourceid, $bitid, str_repeat('ä', 1000), str_repeat('ä', 50000));
        $this->assertTrue($answer['ok'], 'the limits count characters, not bytes');
        $this->assertSame('', $api->editBit($resourceid, $bitid, '', 'Only a text')['bit']['title'], 'the title may stay empty');
    }

    public function testOnlyTheMaterialsOwnBlocksAreChanged(): void
    {
        $resourceid = $this->material(Status::INDEXED);
        $foreign = self::blockOf(ResourceId::build(55, 'file', self::FILE));
        $api = $this->api();
        foreach ([$foreign, 'unknown-block', ''] as $bitid) {
            $edited = $api->editBit($resourceid, $bitid, 'Title', 'Text');
            $this->assertFalse($edited['ok']);
            $this->assertTrue($edited['gone'] ?? false, $bitid);
            $this->assertSame('bit_gone', $edited['error']);
            $deleted = $api->deleteBit($resourceid, $bitid);
            $this->assertTrue($deleted['gone'] ?? false, $bitid);
        }
    }

    public function testABlockIsDeleted(): void
    {
        $resourceid = $this->material(Status::INDEXED);
        $answer = $this->api()->deleteBit($resourceid, $this->firstBlock($resourceid));
        $this->assertSame(['ok' => true, 'error' => ''], $answer);
    }

    public function testTheLastBlockStays(): void
    {
        $resourceid = $this->material(Status::INDEXED);
        $bitid = $this->firstBlock($resourceid);
        ClientFactory::override(self::refusing('AT LEAST ONE BIT IS REQUIRED. TO DELETE ALL BITS UNTRACK THE ENTIRE RESOURCE'));
        $answer = $this->api()->deleteBit($resourceid, $bitid);
        $this->assertFalse($answer['ok']);
        $this->assertTrue($answer['last']);
        $this->assertSame('bit_last', $answer['error']);
    }

    public function testABlockTheBrainNoLongerHoldsIsGone(): void
    {
        $resourceid = $this->material(Status::INDEXED);
        $bitid = $this->firstBlock($resourceid);
        ClientFactory::override(self::refusing('BIT ID IS UNAVAILABLE OR NO LONGER AVAILABLE'));
        $this->assertTrue($this->api()->editBit($resourceid, $bitid, 'Title', 'Text')['gone']);
        $this->assertTrue($this->api()->deleteBit($resourceid, $bitid)['gone']);
    }

    public function testOtherRefusalsAreReported(): void
    {
        $resourceid = $this->material(Status::INDEXED);
        $bitid = $this->firstBlock($resourceid);
        ClientFactory::override(self::refusing('SOMETHING ELSE'));
        $answer = $this->api()->editBit($resourceid, $bitid, 'Title', 'Text');
        $this->assertSame(['ok' => false, 'error' => 'transport_error'], $answer);
    }

    public function testAnUnreachableBrainIsReported(): void
    {
        $resourceid = $this->material(Status::INDEXED);
        $bitid = $this->firstBlock($resourceid);
        ClientFactory::override(new MockClient(true, 503));
        $api = $this->api();
        $this->assertSame('transport_error', $api->bits($resourceid, '')['error']);
        $this->assertSame('transport_error', $api->editBit($resourceid, $bitid, 'Title', 'Text')['error']);
        $this->assertSame('transport_error', $api->deleteBit($resourceid, $bitid)['error']);
    }

    public function testAnUnconfirmedDeletionFails(): void
    {
        $resourceid = $this->material(Status::INDEXED);
        $bitid = $this->firstBlock($resourceid);
        ClientFactory::override(new class () extends MockClient {
            public function deleteBit(string $bitid, string $resourceid): bool
            {
                return false;
            }
        });
        $this->assertSame(['ok' => false, 'error' => 'action_failed'], $this->api()->deleteBit($resourceid, $bitid));
    }

    public function testTheGuardrailsAndTheSettingsAnswerWithTheirMessage(): void
    {
        $resourceid = $this->material(Status::INDEXED);
        $this->configure(['killswitch' => '1']);
        $this->assertSame('guardrail_blocked_killswitch', $this->api()->bits($resourceid, '')['error']);

        $this->configure(['killswitch' => '0']);
        ClientFactory::override(new class () extends MockClient {
            public function listBits(string $resourceid, string $offset, int $limit): array
            {
                throw new ConfigurationException('err_notconfigured');
            }
        });
        $this->assertSame('err_notconfigured', $this->api()->bits($resourceid, '')['error']);
    }

    private function api(): ManagerApi
    {
        return new ManagerApi(self::OBJECT, self::COURSE);
    }

    /**
     * A file of the course with the given status.
     */
    private function material(string $status): string
    {
        $resourceid = ResourceId::build(self::COURSE, 'file', self::FILE);
        $this->materials[$resourceid] = $this->row($resourceid, $status);
        return $resourceid;
    }

    /**
     * @return array<string, mixed>
     */
    private function row(string $resourceid, string $status): array
    {
        return [
            'id' => 1, 'resource_id' => $resourceid, 'asset_id' => '', 'container_ref' => self::COURSE, 'src_type' => 'file',
            'src_ref' => self::FILE, 'content_hash' => '', 'bit_ref' => '', 'idx_status' => $status, 'attempts' => 0,
            'next_retry' => 0, 'created' => 1, 'modified' => 1,
        ];
    }

    private function firstBlock(string $resourceid): string
    {
        $answer = $this->api()->bits($resourceid, '');
        $this->assertTrue($answer['ok']);
        return $answer['bits'][0]['id'];
    }

    /**
     * The id of a demo block of a resource.
     */
    private static function blockOf(string $resourceid): string
    {
        return 'mock-' . bin2hex($resourceid) . '-1';
    }

    /**
     * A brain that refuses every change with the given answer.
     */
    private static function refusing(string $answer): MockClient
    {
        return new class ($answer) extends MockClient {
            private string $answer;

            public function __construct(string $answer)
            {
                parent::__construct();
                $this->answer = $answer;
            }

            public function editBit(string $bitid, string $title, string $text): array
            {
                throw new TransportException(400, 'refused', $this->answer);
            }

            public function deleteBit(string $bitid, string $resourceid): bool
            {
                throw new TransportException(400, 'refused', $this->answer);
            }
        };
    }

    /**
     * The course around the material: the material table, the repository
     * tree (everything lives and sits in the course), the teacher's read
     * permission, and the guardrails' state (always fresh). The
     * configuration stays with the plugin's fake.
     */
    private function installCourse(): void
    {
        $dic = $GLOBALS['DIC'];
        $config = $dic['ilDB'];
        $rows = new \SplObjectStorage();
        $statement = function (array $result) use ($rows): \ilDBStatement {
            $statement = $this->createMock(\ilDBStatement::class);
            $rows[$statement] = $result;
            return $statement;
        };

        $db = $this->createMock(\ilDBInterface::class);
        $db->method('queryF')->willReturnCallback(function (string $sql, array $types, array $values) use ($config, $statement): \ilDBStatement {
            if (stripos($sql, 'FROM ' . Config::TABLE) !== false) {
                return $config->queryF($sql, $types, $values);
            }
            if (stripos($sql, 'FROM ' . Repository::TABLE) !== false) {
                $row = $this->materials[(string) ($values[0] ?? '')] ?? null;
                return $statement($row === null ? [] : [$row]);
            }
            // The inclusions and the guardrails' state: nothing stored.
            return $statement([]);
        });
        $db->method('query')->willReturnCallback(function (string $sql) use ($config, $statement): \ilDBStatement {
            if (stripos($sql, 'FROM ' . Config::TABLE) !== false) {
                return $config->query($sql);
            }
            if (strpos($sql, 'object_reference.ref_id') !== false) {
                // Every object of the course exists.
                return $statement([['obj_id' => 1]]);
            }
            return $statement([]);
        });
        $db->method('fetchAssoc')->willReturnCallback(function (\ilDBStatement $result) use ($config, $rows): ?array {
            if (!$rows->contains($result)) {
                return $config->fetchAssoc($result);
            }
            $pending = $rows[$result];
            $row = array_shift($pending);
            $rows[$result] = $pending;
            return $row;
        });
        $db->method('numRows')->willReturnCallback(static fn(\ilDBStatement $result): int => $rows->contains($result) ? count($rows[$result]) : 0);
        $db->method('replace')->willReturnCallback(static fn(string $table, array $primary, array $other): int => $table === Config::TABLE
            ? $config->replace($table, $primary, $other) : 1);
        $db->method('manipulateF')->willReturnCallback(static fn(string $sql, array $types, array $values): int => $config->manipulateF($sql, $types, $values));
        $db->method('quote')->willReturnCallback(static fn($value, string $type): string => $config->quote($value, $type));

        $tree = $this->createMock(\ilTree::class);
        $tree->method('isInTree')->willReturn(true);
        $tree->method('isDeleted')->willReturn(false);
        $tree->method('isGrandChild')->willReturn(true);
        $tree->method('checkForParentType')->willReturn(0);

        $cache = $this->createMock(\ilObjectDataCache::class);
        $cache->method('lookupObjId')->willReturn(1);
        $cache->method('lookupType')->willReturn('crs');

        $access = $this->createMock(\ilAccessHandler::class);
        $access->method('checkAccess')->willReturnCallback(fn(): bool => $this->readable);

        $dic['ilDB'] = $db;
        $dic['tree'] = $tree;
        $dic['ilObjDataCache'] = $cache;
        $dic['ilAccess'] = $access;
    }
}
