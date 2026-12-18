<?php

declare(strict_types=1);

namespace TarsusIlias\Tests\Activity;

use TarsusIlias\Activity\Conversation;
use TarsusIlias\Activity\Settings;
use TarsusIlias\Client\HttpClient;
use TarsusIlias\Tests\PluginTestCase;

/**
 * The object's adaptive language setting reaches every call of the coach:
 * the coach's parameters carry it, and the client sends it to Tarsus as
 * adaptive_language. Nothing else in the parameters changes.
 */
final class ConversationTest extends PluginTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $user = $this->createMock(\ilObjUser::class);
        $user->method('getId')->willReturn(42);
        $user->method('getFullname')->willReturn('Test Learner');
        $user->method('getLanguage')->willReturn('de');
        $GLOBALS['DIC']['ilUser'] = $user;
    }

    public function testTheParametersCarryTheSetting(): void
    {
        $settings = new Settings(5);
        $settings->visualaccessibility = true;
        $off = Conversation::params(5, 'Coach', 'About things', $settings, ['r1']);
        $settings->adaptivelanguage = true;
        $on = Conversation::params(5, 'Coach', 'About things', $settings, ['r1']);

        $this->assertFalse($off['adaptivelanguage']);
        $this->assertTrue($on['adaptivelanguage']);
        $keys = array_keys($on);
        $this->assertSame(array_search('visualaccessibility', $keys, true) + 1, array_search('adaptivelanguage', $keys, true));
        unset($on['adaptivelanguage'], $off['adaptivelanguage']);
        $this->assertSame($off, $on, 'nothing else changes');
        $this->assertTrue($on['visualaccessibility']);
    }

    public function testFromTheSettingToTarsus(): void
    {
        $client = new class ('https://brain.example', 'key-1', 'brain-1') extends HttpClient {
            /**
             * @param array<string, mixed> $params
             * @return array<string, string>
             */
            public function generation(array $params, string $state): array
            {
                $method = new \ReflectionMethod(HttpClient::class, 'generationFields');
                $method->setAccessible(true);
                return (array) $method->invoke($this, $params, $state);
            }
        };
        foreach ([true, false] as $on) {
            $settings = new Settings(5);
            $settings->adaptivelanguage = $on;
            $params = Conversation::params(5, 'Coach', '', $settings, []);
            foreach (['ask', 'learn', 'practice', 'discuss'] as $state) {
                $this->assertSame($on ? 'true' : 'false', $client->generation($params, $state)['adaptive_language'], $state);
            }
        }
    }
}
