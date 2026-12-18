<?php

declare(strict_types=1);

namespace TarsusIlias\Tests\Client;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TarsusIlias\Client\ConfigurationException;
use TarsusIlias\Client\HttpClient;

/**
 * What every call carries: the API key, the license key of an existing
 * Tarsus customer, and a brain ID only when there is one.
 */
final class HttpClientTest extends TestCase
{
    public function testAPartnerCustomerSendsApiKeyAndBrainId(): void
    {
        $client = new InspectableClient('https://brain.example', 'key-1', 'brain-1');
        $fields = $client->fields(['brain_id' => 'brain-1', 'state' => 'ask']);
        $this->assertSame('key-1', $fields['api_key']);
        $this->assertSame('brain-1', $fields['brain_id']);
        $this->assertArrayNotHasKey(HttpClient::LICENSE_FIELD, $fields, 'no license key, no field');
        $this->assertSame('ask', $fields['state'], 'the caller\'s fields pass through');
    }

    public function testAnExistingTarsusCustomerSendsTheLicenseKeyWithTheApiKey(): void
    {
        $client = new InspectableClient('https://brain.example', 'key-1', '', ' LK-42 ');
        $fields = $client->fields(['brain_id' => $client->brainForTest(), 'state' => 'ask']);
        $this->assertSame('key-1', $fields['api_key'], 'the API key still travels');
        $this->assertSame('LK-42', $fields[HttpClient::LICENSE_FIELD], 'Der Partner übergibt den License-Key zusammen mit dem API-Key');
        $this->assertArrayNotHasKey('brain_id', $fields, 'a license key stands in place of a brain ID');
    }

    public function testTheLicenseKeyReplacesAConfiguredBrainId(): void
    {
        $client = new InspectableClient('https://brain.example', 'key-1', 'brain-9', 'LK-42');
        $fields = $client->fields(['brain_id' => $client->brainForTest()]);
        $this->assertArrayNotHasKey('brain_id', $fields, 'either api_key and brain_id, or api_key and license_key - never all three');
        $this->assertSame('LK-42', $fields[HttpClient::LICENSE_FIELD]);
        $this->assertSame('key-1', $fields['api_key']);
    }

    public function testWithoutBrainAndLicenseKeyTheClientRefusesToCall(): void
    {
        $client = new InspectableClient('https://brain.example', 'key-1', '');
        $this->expectException(ConfigurationException::class);
        $client->brainForTest();
    }

    public function testTheLicenseFieldIsOneConstant(): void
    {
        $this->assertSame('license_key', HttpClient::LICENSE_FIELD, 'switching the transport is a one-line change');
    }

    /**
     * @return array<string, array{string}>
     */
    public static function states(): array
    {
        return ['ask' => ['ask'], 'learn' => ['learn'], 'practice' => ['practice'], 'discuss' => ['discuss']];
    }

    /**
     * Adaptive language travels with every generation call as 'true' or
     * 'false' (Tarsus refuses anything else), right after
     * visual_accessibility; nothing else in the call changes.
     */
    #[DataProvider('states')]
    public function testGenerationFieldsCarryAdaptiveLanguage(string $state): void
    {
        $client = new InspectableClient('https://brain.example', 'key-1', 'brain-1');
        $params = ['contextid' => 'ctx', 'conversationstyle' => 2, 'visualaccessibility' => true, 'anticheat' => true];

        $absent = $client->generation($params, $state);
        $off = $client->generation($params + ['adaptivelanguage' => false], $state);
        $on = $client->generation($params + ['adaptivelanguage' => true], $state);

        $this->assertSame('false', $absent['adaptive_language'], 'not set: off');
        $this->assertSame('false', $off['adaptive_language']);
        $this->assertSame('true', $on['adaptive_language']);
        $this->assertSame($absent, $off, 'off is exactly what was sent before the option existed, plus the field');

        $keys = array_keys($on);
        $this->assertSame(array_search('visual_accessibility', $keys, true) + 1, array_search('adaptive_language', $keys, true));
        unset($on['adaptive_language'], $off['adaptive_language']);
        $this->assertSame($off, $on, 'the option changes no other field');
        $this->assertSame('true', $on['visual_accessibility'], 'the neighbour keeps its own value');
        $this->assertSame('true', $on['anti_cheat']);
        $this->assertSame($state, $on['state']);
    }

    /**
     * Only true switches it on: values from an older settings row (0, 1,
     * '', null) behave as stored.
     */
    public function testOnlyATrueSettingSwitchesItOn(): void
    {
        $client = new InspectableClient('https://brain.example', 'key-1', 'brain-1');
        foreach ([[null, 'false'], [0, 'false'], ['', 'false'], ['0', 'false'], [1, 'true'], ['1', 'true'], [true, 'true']] as [$value, $sent]) {
            $this->assertSame($sent, $client->generation(['adaptivelanguage' => $value], 'ask')['adaptive_language'], var_export($value, true));
        }
    }
}

/**
 * Exposes the request assembly without any network.
 */
final class InspectableClient extends HttpClient
{
    /**
     * @param array<string, mixed> $params
     * @return array<string, mixed>
     */
    public function fields(array $params): array
    {
        return $this->requestFields($params);
    }

    public function brainForTest(): string
    {
        $method = new \ReflectionMethod(HttpClient::class, 'brain');
        $method->setAccessible(true);
        return (string) $method->invoke($this);
    }

    /**
     * The fields every generation call shares.
     *
     * @param array<string, mixed> $params
     * @return array<string, string>
     */
    public function generation(array $params, string $state): array
    {
        $method = new \ReflectionMethod(HttpClient::class, 'generationFields');
        $method->setAccessible(true);
        return (array) $method->invoke($this, $params, $state);
    }
}
