<?php

declare(strict_types=1);

namespace TarsusIlias\Tests\Output;

use PHPUnit\Framework\Attributes\DataProvider;
use TarsusIlias\Output\Views;
use TarsusIlias\Tests\PluginTestCase;

/**
 * The coach's page as ILIAS sends it, before the coach's script runs.
 */
final class ViewsTest extends PluginTestCase
{
    /**
     * A coach with one mode, and one with every mode, the voice input and
     * the teacher's tools.
     *
     * @return array<string, array{array<string, mixed>}>
     */
    public static function coaches(): array
    {
        return [
            'ask only' => [['modes' => ['ask']]],
            'everything' => [[
                'modes' => ['ask', 'test', 'build', 'discuss'],
                'voice' => true,
                'teacher' => true,
                'demo' => true,
            ]],
        ];
    }

    /**
     * Send is the only submit button of the coach and comes switched off:
     * the coach's script switches it on once it handles it, so a click
     * before that cannot send the bare form and leave the page.
     *
     * @param array<string, mixed> $config
     */
    #[DataProvider('coaches')]
    public function testSendComesSwitchedOff(array $config): void
    {
        $page = new \DOMDocument();
        $errors = libxml_use_internal_errors(true);
        $page->loadHTML('<?xml encoding="UTF-8"?>' . Views::chat('tarsus-chat-1', $config));
        libxml_clear_errors();
        libxml_use_internal_errors($errors);

        $send = [];
        $others = [];
        foreach ($page->getElementsByTagName('button') as $button) {
            if (in_array('tarsus-chat-submit', explode(' ', $button->getAttribute('class')), true)) {
                $send[] = $button;
            } else {
                $others[] = $button->getAttribute('type');
            }
        }

        $this->assertCount(1, $send, 'one Send button');
        $this->assertSame('submit', $send[0]->getAttribute('type'));
        $this->assertTrue($send[0]->hasAttribute('disabled'), 'Send comes switched off');
        $this->assertNotSame([], $others);
        $this->assertSame(
            [],
            array_values(array_filter($others, static fn(string $type): bool => $type !== 'button')),
            'every other button is a plain button'
        );
    }
}
