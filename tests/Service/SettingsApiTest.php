<?php

declare(strict_types=1);

namespace TarsusIlias\Tests\Service;

use PHPUnit\Framework\Attributes\DataProvider;
use TarsusIlias\Activity\Settings;
use TarsusIlias\Service\SettingsApi;
use TarsusIlias\Support\Plan;
use TarsusIlias\Tests\PluginTestCase;

/**
 * Adaptive language in the settings panel of the coach: a checkbox right
 * after Accessible content, off until a teacher ticks it, in every
 * package. Ticking or unticking it changes this one setting only.
 */
final class SettingsApiTest extends PluginTestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function packages(): array
    {
        return [
            'Ask question' => [Plan::ASK],
            'Knowledge test' => [Plan::PRACTICE],
            'Build knowledge' => [Plan::LEARN],
            'Pay as you grow' => [Plan::PAYG],
        ];
    }

    #[DataProvider('packages')]
    public function testTheCheckbox(string $package): void
    {
        $this->configure(['plan' => $package]);
        $settings = new Settings(7);
        $this->assertFalse($settings->adaptivelanguage, 'off for a new object');

        [$section, $index, $field] = $this->find((new SettingsApi($settings))->describe(), 'adaptivelanguage');
        $this->assertSame([
            'name' => 'adaptivelanguage', 'type' => 'checkbox', 'label' => 'adaptivelanguage',
            'help' => 'adaptivelanguage_help', 'value' => false,
        ], $field, 'a plain checkbox, never locked: no package restricts it');
        [$neighboursection, $neighbourindex] = $this->find((new SettingsApi($settings))->describe(), 'visualaccessibility');
        $this->assertSame([$neighboursection, $neighbourindex + 1], [$section, $index], 'right after Accessible content');

        $settings->adaptivelanguage = true;
        $this->assertTrue($this->find((new SettingsApi($settings))->describe(), 'adaptivelanguage')[2]['value']);
    }

    #[DataProvider('packages')]
    public function testApply(string $package): void
    {
        $this->configure(['plan' => $package]);
        $plain = new Settings(7);
        $plain->visualaccessibility = true;
        $ticked = clone $plain;
        $this->assertSame([], (new SettingsApi($plain))->apply([]));
        $this->assertSame([], (new SettingsApi($ticked))->apply(['adaptivelanguage' => true]));
        $this->assertFalse($plain->adaptivelanguage, 'not sent: stays off');
        $this->assertTrue($ticked->adaptivelanguage, 'ticked');
        $a = get_object_vars($plain);
        $b = get_object_vars($ticked);
        unset($a['adaptivelanguage'], $b['adaptivelanguage']);
        $this->assertSame($a, $b, 'nothing else changed');

        $api = new SettingsApi($ticked);
        $this->assertSame([], $api->apply([]));
        $this->assertTrue($ticked->adaptivelanguage, 'not sent: kept');
        $this->assertSame([], $api->apply(['visualaccessibility' => false]));
        $this->assertTrue($ticked->adaptivelanguage, 'the neighbour does not take it along');
        $this->assertFalse($ticked->visualaccessibility);

        $this->assertSame([], $api->apply(['adaptivelanguage' => false]));
        $this->assertFalse($ticked->adaptivelanguage, 'unticked');
        $this->assertSame([], $api->apply(['adaptivelanguage' => '1']));
        $this->assertTrue($ticked->adaptivelanguage, '1 counts as ticked');
        $this->assertSame([], $api->apply(['adaptivelanguage' => null]));
        $this->assertFalse($ticked->adaptivelanguage, 'null (no value from the form) as unticked');
    }

    /**
     * A field of the panel by name: its section, its place and the field.
     *
     * @param array<string, mixed> $panel
     * @return array{int, int, array<string, mixed>}
     */
    private function find(array $panel, string $name): array
    {
        $found = [];
        foreach ($panel['sections'] as $s => $section) {
            foreach ($section['fields'] as $i => $field) {
                if (($field['name'] ?? '') === $name) {
                    $found[] = [$s, $i, $field];
                }
            }
        }
        $this->assertCount(1, $found, $name . ' appears once');
        return $found[0];
    }
}
