<?php

declare(strict_types=1);

namespace TarsusIlias\Tests\Activity;

use PHPUnit\Framework\TestCase;
use TarsusIlias\Activity\Settings;

/**
 * Adaptive language in the object's row (column adaptive_lang, added by
 * step 11 of sql/dbupdate.php): stored as 0 or 1 right after visual_acc,
 * read back as it was saved, off for a row from before the step, and kept
 * by a copy of the object. The other columns are written as before.
 */
final class SettingsTest extends TestCase
{
    /** The columns version 2.3.0 writes, in its order. */
    private const COLUMNS_230 = [
        'is_online', 'conv_style', 'dqr', 'industry', 'tax_levels', 'q_types', 'operators', 'anticheat',
        'learn_tempo', 'ask_on', 'test_on', 'build_on', 'discuss_on', 'gif_on', 'think_level', 'visual_acc',
        'refs_on', 'voice_on', 'learn_method', 'interaction', 'compl_progress',
    ];

    /** @var array<int, array<string, mixed>> The fake rep_robj_xtar_data table by obj_id. */
    private array $table = [];

    /** @var array<int, array{string, array<string, mixed>, array<string, mixed>}> Every replace() call. */
    private array $writes = [];

    /** @var \SplObjectStorage<object, array<string, mixed>|null> The row behind each statement. */
    private \SplObjectStorage $rows;

    protected function setUp(): void
    {
        parent::setUp();
        $this->table = [];
        $this->writes = [];
        $this->rows = new \SplObjectStorage();
        $db = $this->createMock(\ilDBInterface::class);
        $db->method('queryF')->willReturnCallback(function (string $sql, array $types, array $values): \ilDBStatement {
            $this->assertStringContainsString('FROM ' . Settings::TABLE, $sql);
            $statement = $this->createMock(\ilDBStatement::class);
            $this->rows[$statement] = $this->table[(int) $values[0]] ?? null;
            return $statement;
        });
        $db->method('fetchAssoc')->willReturnCallback(fn(\ilDBStatement $statement): ?array => $this->rows[$statement]);
        $db->method('replace')->willReturnCallback(function (string $table, array $primary, array $other): int {
            $this->writes[] = [$table, $primary, $other];
            $row = ['obj_id' => $primary['obj_id'][1]];
            foreach ($other as $column => [$type, $value]) {
                // As the database returns it: every value as a string.
                $row[$column] = (string) $value;
            }
            $this->table[(int) $primary['obj_id'][1]] = $row;
            return 1;
        });
        $dic = new \ILIAS\DI\Container();
        $dic['ilDB'] = $db;
        $GLOBALS['DIC'] = $dic;
    }

    public function testSaveWritesTheColumnAfterVisualAccessibility(): void
    {
        foreach ([[true, 1], [false, 0]] as [$on, $stored]) {
            $settings = new Settings(5);
            $settings->adaptivelanguage = $on;
            $settings->save();
            [$table, $primary, $other] = end($this->writes);
            $this->assertSame(Settings::TABLE, $table);
            $this->assertSame(['obj_id' => ['integer', 5]], $primary);
            $this->assertSame(['integer', $stored], $other['adaptive_lang']);

            $expected = self::COLUMNS_230;
            array_splice($expected, array_search('visual_acc', $expected, true) + 1, 0, ['adaptive_lang']);
            $this->assertSame($expected, array_keys($other), 'one new column; the others as in 2.3.0');
        }
        [, , $on] = $this->writes[0];
        [, , $off] = $this->writes[1];
        unset($on['adaptive_lang'], $off['adaptive_lang']);
        $this->assertSame($off, $on, 'the option changes no other column');
    }

    public function testLoad(): void
    {
        $old = new Settings(5);
        $old->visualaccessibility = true;
        $old->anticheat = true;
        $old->save();
        $row = $this->table[5];

        unset($this->table[5]['adaptive_lang']);
        $before = Settings::load(5);
        $this->assertFalse($before->adaptivelanguage, 'a row without the column: off');

        foreach (['1' => true, '0' => false, '' => false] as $value => $on) {
            $this->table[5] = ['adaptive_lang' => (string) $value] + $row;
            $loaded = Settings::load(5);
            $this->assertSame($on, $loaded->adaptivelanguage, var_export($value, true));
            $a = get_object_vars($loaded);
            $b = get_object_vars($before);
            unset($a['adaptivelanguage'], $b['adaptivelanguage']);
            $this->assertSame($b, $a, 'the column changes no other setting');
        }
        $this->table[5] = ['adaptive_lang' => null] + $row;
        $this->assertFalse(Settings::load(5)->adaptivelanguage, 'NULL: off');

        $this->assertFalse(Settings::load(6)->adaptivelanguage, 'no row at all: off');
    }

    public function testSavedAsLoaded(): void
    {
        foreach ([true, false] as $on) {
            $settings = new Settings(5);
            $settings->adaptivelanguage = $on;
            $settings->visualaccessibility = !$on;
            $settings->save();
            $loaded = Settings::load(5);
            $this->assertSame($on, $loaded->adaptivelanguage);
            $this->assertSame(!$on, $loaded->visualaccessibility, 'the neighbour keeps its own value');
        }
    }

    public function testACopyKeepsIt(): void
    {
        $settings = new Settings(5);
        $settings->adaptivelanguage = true;
        $copy = $settings->copyTo(9);
        $this->assertSame(9, $copy->objid);
        $this->assertTrue($copy->adaptivelanguage);
        $copy->save();
        $this->assertTrue(Settings::load(9)->adaptivelanguage);
        $this->assertFalse((new Settings(5))->copyTo(9)->adaptivelanguage);
    }
}
