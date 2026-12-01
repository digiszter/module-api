<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SchoolOs\ModuleApi\Integration\AdapterStatus;
use SchoolOs\ModuleApi\Integration\AdapterUnavailable;
use SchoolOs\ModuleApi\Integration\Compatibility;
use SchoolOs\ModuleApi\Integration\ExternalId;
use SchoolOs\ModuleApi\Integration\Freshness;
use SchoolOs\ModuleApi\Integration\IntegrationAdapter;
use SchoolOs\ModuleApi\Integration\IntegrationFunction;
use SchoolOs\ModuleApi\Integration\Outcome;
use SchoolOs\ModuleApi\Integration\RetryPolicy;
use SchoolOs\ModuleApi\InvalidInput;
use SchoolOs\ModuleApi\InvalidRegistration;
use SchoolOs\ModuleApi\Tests\Fixture\SampleFeed;
use SchoolOs\ModuleApi\Tests\Fixture\SampleFeedAdapter;
use SchoolOs\ModuleApi\Tests\Fixture\SampleJob;

/** The integration contract's value objects and rules (D-24), without a host. */
final class IntegrationContractTest extends TestCase
{
    public function testAFunctionAndItsAdapter(): void
    {
        $function = new IntegrationFunction('sample_notes.feed', '1.2', SampleFeed::class, ['since', 'paging']);
        $this->assertSame(['sample_notes', 1, 2], [$function->owner(), $function->major(), $function->minor()]);
        $adapter = new IntegrationAdapter('sample_vendor.feed', 'sample_notes.feed', '1.1', SampleFeedAdapter::class, ['since']);
        $this->assertSame('sample_vendor', $adapter->owner());
        $this->assertSame([], Compatibility::problems($function, $adapter));
        $this->assertSame([], Compatibility::missing($adapter, ['since']));
        $this->assertSame(['paging'], Compatibility::missing($adapter, ['since', 'paging']), 'a capability the call needs and the adapter lacks');
    }

    /** @return array<string,array{string,list<string>,string}> */
    public static function incompatible(): array
    {
        return [
            'another major' => ['2.0', [], 'another major'],
            'a newer minor' => ['1.3', [], 'newer than'],
            'a capability the function does not define' => ['1.0', ['streaming'], 'does not define'],
        ];
    }

    /** @param list<string> $capabilities */
    #[DataProvider('incompatible')]
    public function testAnIncompatibleAdapterIsNamed(string $version, array $capabilities, string $problem): void
    {
        $function = new IntegrationFunction('sample_notes.feed', '1.2', SampleFeed::class, ['since']);
        $problems = Compatibility::problems($function, new IntegrationAdapter('sample_vendor.feed', 'sample_notes.feed', $version, SampleFeedAdapter::class, $capabilities));
        $this->assertCount(1, $problems);
        $this->assertStringContainsString($problem, $problems[0]);
    }

    public function testAnAdapterOfAnotherFunctionOrWithoutThePortIsNoFit(): void
    {
        $function = new IntegrationFunction('sample_notes.feed', '1.0', SampleFeed::class);
        $this->assertStringContainsString('serves sample_notes.other',
            Compatibility::problems($function, new IntegrationAdapter('sample_vendor.feed', 'sample_notes.other', '1.0', SampleFeedAdapter::class))[0]);
        $this->assertStringContainsString('does not implement',
            Compatibility::problems($function, new IntegrationAdapter('sample_vendor.feed', 'sample_notes.feed', '1.0', SampleJob::class))[0]);
    }

    /** @return array<string,array{\Closure():object}> */
    public static function invalidRegistrations(): array
    {
        return [
            'an id without its module' => [static fn (): object => new IntegrationFunction('feed', '1.0', SampleFeed::class)],
            'an upper-case id' => [static fn (): object => new IntegrationFunction('Sample.feed', '1.0', SampleFeed::class)],
            'a version of three numbers' => [static fn (): object => new IntegrationFunction('sample_notes.feed', '1.0.0', SampleFeed::class)],
            'a capability listed twice' => [static fn (): object => new IntegrationFunction('sample_notes.feed', '1.0', SampleFeed::class, ['a', 'a'])],
            'a wrong capability' => [static fn (): object => new IntegrationFunction('sample_notes.feed', '1.0', SampleFeed::class, ['Paging'])],
            'a provider without its module' => [static fn (): object => new IntegrationAdapter('vendor', 'sample_notes.feed', '1.0', SampleFeedAdapter::class)],
            'an adapter without a version' => [static fn (): object => new IntegrationAdapter('sample_vendor.feed', 'sample_notes.feed', 'v1', SampleFeedAdapter::class)],
            'too many attempts' => [static fn (): object => new RetryPolicy(11)],
            'a base over the maximum' => [static fn (): object => new RetryPolicy(3, 60, 30)],
        ];
    }

    /** @param \Closure():object $make */
    #[DataProvider('invalidRegistrations')]
    public function testInvalidRegistrationsAreRefused(\Closure $make): void
    {
        $this->expectException(InvalidRegistration::class);
        $make();
    }

    public function testAnExternalIdIsKeyedByItsSource(): void
    {
        $this->assertSame('door_a:42', (new ExternalId('door_a', '42'))->key());
        $this->assertNotSame((new ExternalId('door_a', '42'))->key(), (new ExternalId('door_b', '42'))->key());
        foreach ([['door a', '42'], ['door_a', ''], ['door_a', 'with space'], ['door_a', str_repeat('x', 129)]] as [$source, $value]) {
            try {
                new ExternalId($source, $value);
                $this->fail("accepted: $source/$value");
            } catch (InvalidInput) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function testOutcomes(): void
    {
        $this->assertTrue(Outcome::accepted()->acknowledged());
        $this->assertTrue(Outcome::duplicate()->acknowledged());
        $this->assertFalse(Outcome::transient('busy')->acknowledged());
        $this->assertTrue(Outcome::transient('busy')->retryable());
        $this->assertFalse(Outcome::uncertain('timeout')->retryable(), 'an uncertain outcome is never retried blindly');
        $this->assertFalse(Outcome::permanent('wrong')->retryable());
        $this->assertSame('door_a:1', Outcome::accepted()->for(new ExternalId('door_a', '1'))->id?->key());
        $this->expectException(\InvalidArgumentException::class);
        Outcome::transient("two\nlines");
    }

    public function testTheRetryIsBoundedAndHonoursRetryAfter(): void
    {
        $policy = new RetryPolicy(4, 5, 60);
        $this->assertSame([5, 10, 20, null], array_map(static fn (int $n): ?int => $policy->delay(Outcome::transient('busy'), $n), [1, 2, 3, 4]));
        $this->assertSame(30, $policy->delay(Outcome::transient('busy', 30), 1), 'never sooner than the Retry-After');
        $this->assertNull($policy->delay(Outcome::transient('busy', 600), 1), 'a Retry-After over the maximum ends the tries');
        $this->assertNull($policy->delay(Outcome::uncertain('timeout'), 1));
        $this->assertNull($policy->delay(Outcome::permanent('wrong'), 1));
        $this->assertSame(60, (new RetryPolicy(10, 5, 60))->delay(Outcome::transient('busy'), 9), 'the backoff stops at the maximum');
    }

    public function testFreshnessAndHealth(): void
    {
        $now = new \DateTimeImmutable('2026-01-05 12:00:00');
        $this->assertSame(Freshness::UNKNOWN, (new Freshness(null, 600))->state($now));
        $this->assertSame(Freshness::FRESH, (new Freshness($now->modify('-10 minutes'), 600))->state($now));
        $this->assertSame(Freshness::STALE, (new Freshness($now->modify('-11 minutes'), 600))->state($now));
        $this->assertSame('healthy', (new AdapterStatus('a_b.c', 'default', 'v_x.y'))->health());
        $this->assertSame('disabled', (new AdapterStatus('a_b.c', 'default', '', AdapterUnavailable::UNBOUND))->health());
        $this->assertSame('unhealthy', (new AdapterStatus('a_b.c', 'default', 'v_x.y', AdapterUnavailable::INCOMPATIBLE))->health());
    }
}
