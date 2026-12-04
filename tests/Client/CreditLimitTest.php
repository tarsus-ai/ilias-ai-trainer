<?php

declare(strict_types=1);

namespace TarsusIlias\Tests\Client;

use TarsusIlias\Client\HttpClient;
use TarsusIlias\Support\Budget;
use TarsusIlias\Tests\PluginTestCase;

/**
 * The calls that cost AI credits carry the month's limit, so Tarsus
 * enforces it as well: max_ai_credits and the first of the month, the
 * period of the brain figure. Every other call, and an installation
 * without a limit, sends exactly what it sent before.
 */
final class CreditLimitTest extends PluginTestCase
{
    private const FIELDS = ['state' => 'ask', 'brain_id' => 'brain-1', 'api_key' => 'key-1'];

    private const GENERATE = '/api/t0/activity/generate/next/widgets';

    public function testACallThatCostsCreditsCarriesTheMonthsLimit(): void
    {
        $this->configure(['monthly_limit' => '500']);
        $fields = self::client()->limits(self::GENERATE, self::FIELDS);
        $this->assertSame('500', $fields['max_ai_credits']);
        $this->assertSame((string) Budget::monthStart(), $fields['start_timestamp'], 'from the first of the month, like the brain figure');
        $this->assertArrayNotHasKey('end_timestamp', $fields, 'up to now');
        $this->assertSame(self::FIELDS + ['max_ai_credits' => '500', 'start_timestamp' => (string) Budget::monthStart()], $fields, 'the other fields as they were');
    }

    public function testEveryCallThatCostsCreditsCarriesIt(): void
    {
        $this->configure(['monthly_limit' => '500']);
        $paths = [
            self::GENERATE,
            '/api/t0/activity/generate/audio/explainer/stack',
            '/api/t0/activity/evaluate/open-question/widget',
            '/api/t0/activity/evaluate/cross-multiplication-question/widget',
            '/api/t0/activity/evaluate/trade-costing-question/widget',
        ];
        $this->assertSame($paths, HttpClient::CREDIT_PATHS);
        foreach ($paths as $path) {
            $this->assertSame('500', self::client()->limits($path, self::FIELDS)['max_ai_credits'] ?? null, $path);
        }
    }

    public function testFreeCallsSendWhatTheySentBefore(): void
    {
        $this->configure(['monthly_limit' => '500']);
        $free = [
            '/api/t0/activity/retrieve/next/widgets',
            '/api/t0/activity/evaluate/single-choice-question/widget',
            '/api/t0/activity/evaluate/true-false-question/widget',
            '/api/t0/activity/retrieve/widget/references',
            '/api/t0/activity/retrieve/user/analytics',
            '/api/t0/activity/reset/user/widgets',
            'awareness/get/usage',
            'access/track/text-bits',
        ];
        foreach ($free as $path) {
            $this->assertSame(self::FIELDS, self::client()->limits($path, self::FIELDS), $path);
        }
    }

    public function testWithoutALimitNothingIsAdded(): void
    {
        $this->configure(['monthly_limit' => '0']);
        $this->assertSame(self::FIELDS, self::client()->limits(self::GENERATE, self::FIELDS), '0 means no limit');
    }

    public function testUntilALimitIsSetThePackagesCreditsBoundAsBefore(): void
    {
        $this->configure(['monthly_limit' => null, 'plan_credits' => '2500']);
        $this->assertSame('2500', self::client()->limits(self::GENERATE, self::FIELDS)['max_ai_credits'], 'the limit the plugin itself applies');
        $this->assertSame(Budget::limit(), 2500);
    }

    public function testTheLimitFollowsAChangeAtOnce(): void
    {
        $this->configure(['monthly_limit' => '500']);
        $client = self::client();
        $this->assertSame('500', $client->limits(self::GENERATE, self::FIELDS)['max_ai_credits']);
        $this->configure(['monthly_limit' => '800']);
        $this->assertSame('800', $client->limits(self::GENERATE, self::FIELDS)['max_ai_credits'], 'raised by an administrator');
    }

    private static function client(): LimitFieldsClient
    {
        return new LimitFieldsClient('https://brain.example', 'key-1', 'brain-1');
    }
}

/**
 * Exposes the limit fields without any network.
 */
final class LimitFieldsClient extends HttpClient
{
    /**
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function limits(string $path, array $params): array
    {
        return $this->limitFields($path, $params);
    }
}
