<?php

declare(strict_types=1);

namespace TarsusIlias\Tests\Client;

use PHPUnit\Framework\TestCase;
use TarsusIlias\Client\HttpClient;

/**
 * The knowledge blocks calls: what each one sends to Tarsus, and how a
 * block as Tarsus keeps it becomes what the panel shows.
 */
final class BitsClientTest extends TestCase
{
    private const RESOURCE = 'site0123456789ab:12:file:34:main';

    public function testAPageOfBlocksAsksForTheBlocksOfTheResource(): void
    {
        $client = self::client();
        [$path, $fields] = self::sent($client, fn() => $client->listBits(self::RESOURCE, '', 50));
        $this->assertSame('access/retrieve/resource-bits', $path);
        $this->assertSame(self::RESOURCE, $fields['resource_id']);
        $this->assertSame('50', $fields['limit']);
        $this->assertSame('brain-1', $fields['brain_id']);
        $this->assertSame('key-1', $fields['api_key']);
        $this->assertArrayNotHasKey('offset', $fields, 'the first page starts at the beginning');
    }

    public function testALaterPageStartsWhereThePageBeforeEnded(): void
    {
        $client = self::client();
        [, $fields] = self::sent($client, fn() => $client->listBits(self::RESOURCE, 'point-42', 0));
        $this->assertSame('point-42', $fields['offset']);
        $this->assertSame('1', $fields['limit'], 'at least one block per page');
    }

    public function testFindingBlocksSendsEachIdOnce(): void
    {
        $client = self::client();
        [$path, $fields] = self::sent($client, fn() => $client->findBits(['bit-a', 'bit-b', 'bit-a', '']));
        $this->assertSame('access/retrieve/selected-bits', $path);
        $this->assertSame('["bit-a","bit-b"]', $fields['bit_ids']);
        $this->assertSame('brain-1', $fields['brain_id']);
    }

    public function testFindingNoBlocksAsksTarsusNothing(): void
    {
        $client = self::client();
        $this->assertSame([], $client->findBits([]));
        $this->assertSame([], $client->findBits(['']));
        $this->assertSame([], $client->sent);
    }

    public function testChangingABlockSendsItsNewTitleAndText(): void
    {
        $client = self::client();
        [$path, $fields] = self::sent($client, fn() => $client->editBit('bit-a', 'Photosynthesis', 'Plants turn light into sugar.'));
        $this->assertSame('access/edit/bit', $path);
        $this->assertSame('bit-a', $fields['bit_id']);
        $this->assertSame('Photosynthesis', $fields['title']);
        $this->assertSame('Plants turn light into sugar.', $fields['text']);
        $this->assertSame('brain-1', $fields['brain_id']);
    }

    public function testDeletingABlockNamesItsResource(): void
    {
        $client = self::client();
        [$path, $fields] = self::sent($client, fn() => $client->deleteBit('bit-a', self::RESOURCE));
        $this->assertSame('access/delete/bit', $path);
        $this->assertSame('bit-a', $fields['bit_id']);
        $this->assertSame(self::RESOURCE, $fields['resource_id']);
    }

    public function testAnExistingTarsusCustomerSendsTheLicenseKeyInstead(): void
    {
        $client = new BitsRecordingClient('https://brain.example', 'key-1', '', 'LK-42');
        [, $fields] = self::sent($client, fn() => $client->listBits(self::RESOURCE, '', 50));
        $this->assertSame('LK-42', $fields[HttpClient::LICENSE_FIELD]);
        $this->assertArrayNotHasKey('brain_id', $fields, 'as every other call');
    }

    public function testBlocksComeInTheOrderOfTheirSource(): void
    {
        $page = HttpClient::blockPage(['access' => [
            'bits' => [
                ['id' => 'c', 'text' => 'Third', 'metadata' => ['bitPositionInSource' => 3]],
                'not a block',
                ['id' => 'a', 'text' => 'First', 'metadata' => ['bitPositionInSource' => 1]],
                ['text' => 'No id'],
                ['id' => 'b', 'text' => 'Second', 'metadata' => ['bitPositionInSource' => '2']],
            ],
            'offset' => 'point-9',
        ]]);
        $this->assertSame(['a', 'b', 'c'], array_column($page['bits'], 'id'));
        $this->assertSame('point-9', $page['offset']);
        $this->assertSame(['bits' => [], 'offset' => ''], HttpClient::blockPage([]), 'nothing to show');
    }

    public function testABlockIsReadAsThePanelShowsIt(): void
    {
        $block = HttpClient::blockItem([
            'id' => 'point-1',
            'payload' => [
                'type' => 'Image',
                'title' => 'Leaf',
                'text' => '@BLANK',
                'data' => ['content' => 'iVBORw0KGgo=', 'extension' => 'png'],
                'redacted' => true,
                'metadata' => ['sourceId' => self::RESOURCE, 'bitPositionInSource' => 4],
            ],
        ]);
        $this->assertSame('point-1', $block['id'], 'a vector-store point keeps its id');
        $this->assertSame('image', $block['type']);
        $this->assertSame('Leaf', $block['title']);
        $this->assertSame('', $block['text'], 'Tarsus marks a picture without a description with @BLANK');
        $this->assertSame('data:image/png;base64,iVBORw0KGgo=', $block['image']);
        $this->assertTrue($block['edited'], 'a block a person changed');
        $this->assertSame(4.0, $block['position']);
        $this->assertSame(self::RESOURCE, $block['sourceid']);
    }

    public function testOnlyWhatIsSafeIsShown(): void
    {
        $block = HttpClient::blockItem([
            'id' => 'point-2',
            'type' => 'image',
            'text' => 'A leaf',
            'url' => 'javascript:alert(1)',
            'redacted' => 'true',
            'metadata' => ['bitPositionInSource' => 'first'],
        ]);
        $this->assertSame('', $block['image'], 'only pictures and https links');
        $this->assertFalse($block['edited'], 'only Tarsus\'s own flag counts');
        $this->assertSame(0.0, $block['position']);
        $this->assertSame('', $block['sourceid']);
        $this->assertSame('https://cdn.example/leaf.png', HttpClient::blockItem(['id' => 'x', 'type' => 'image', 'url' => 'https://cdn.example/leaf.png'])['image']);
        $this->assertSame('text', HttpClient::blockItem(['id' => 'x', 'type' => ''])['type']);
        $this->assertSame('', HttpClient::blockItem(['id' => 'x', 'type' => 'text', 'text' => ['no', 'text']])['text']);
    }

    private static function client(): BitsRecordingClient
    {
        return new BitsRecordingClient('https://brain.example', 'key-1', 'brain-1');
    }

    /**
     * The path and fields of the one call the client sent.
     *
     * @return array{0: string, 1: array<string, mixed>}
     */
    private static function sent(BitsRecordingClient $client, callable $call): array
    {
        try {
            $call();
            self::fail('the call should have been sent');
        } catch (BitsSent $e) {
            // The call stops where it would go out.
        }
        self::assertCount(1, $client->sent);
        return $client->sent[0];
    }
}

/**
 * Records the calls instead of sending them.
 */
final class BitsRecordingClient extends HttpClient
{
    /** @var array<int, array{0: string, 1: array<string, mixed>}> */
    public array $sent = [];

    /**
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    protected function limitFields(string $path, array $params): array
    {
        $this->sent[] = [$path, $params];
        throw new BitsSent();
    }
}

/**
 * Stops a recorded call before it goes out.
 */
final class BitsSent extends \RuntimeException
{
}
