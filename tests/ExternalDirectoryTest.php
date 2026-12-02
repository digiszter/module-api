<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests;

use PHPUnit\Framework\TestCase;
use SchoolOs\ModuleApi\ExternalDirectory\DirectoryAccount;
use SchoolOs\ModuleApi\ExternalDirectory\DirectoryAddress;
use SchoolOs\ModuleApi\ExternalDirectory\DirectoryGroup;
use SchoolOs\ModuleApi\ExternalDirectory\DirectoryMember;
use SchoolOs\ModuleApi\ExternalDirectory\DirectoryProvider;
use SchoolOs\ModuleApi\ExternalDirectory\DirectoryRefusal;
use SchoolOs\ModuleApi\ExternalDirectory\NewAccount;
use SchoolOs\ModuleApi\Integration\Compatibility;
use SchoolOs\ModuleApi\Integration\IntegrationAdapter;
use SchoolOs\ModuleApi\Integration\IntegrationFunction;
use SchoolOs\ModuleApi\InvalidInput;
use SchoolOs\ModuleApi\Tests\Fixture\SampleDirectoryProvider;

/** The port of `core.directory` and its value objects, without a host: what an adapter package builds. */
final class ExternalDirectoryTest extends TestCase
{
    public function testEveryCapabilityIsOptionalAndAReadOnlyAdapterFits(): void
    {
        $function = new IntegrationFunction(DirectoryProvider::FUNCTION, DirectoryProvider::VERSION, DirectoryProvider::class, DirectoryProvider::CAPABILITIES);
        $adapter = new IntegrationAdapter('sample_vendor.directory', DirectoryProvider::FUNCTION, '1.0', SampleDirectoryProvider::class, []);
        $this->assertSame([], Compatibility::problems($function, $adapter));
        $this->assertSame(['credentials', 'delete'], Compatibility::missing($adapter, [DirectoryProvider::CREDENTIALS, DirectoryProvider::DELETE]));
        $this->assertNull((new SampleDirectoryProvider())->account('anyone@example.org'));
    }

    public function testAnAccountIsItsIdAndItsAddressesOnlyFindIt(): void
    {
        $account = new DirectoryAccount('1000000000000000000042', ' Minta.Tanar@Example.ORG ', 'Tanár', 'Minta', '',
            ['MT@example.org', 'minta.tanar@example.org', 'mt@example.org'], created: new \DateTimeImmutable('2026-09-01T08:00:00+02:00'));
        $this->assertSame('minta.tanar@example.org', $account->address);
        $this->assertSame(['minta.tanar@example.org', 'mt@example.org'], $account->addresses(), 'lower case, the primary first, each once');
        $this->assertSame('Minta Tanár', $account->name());
        $this->assertSame('minta.tanar@example.org', (new DirectoryAccount('a-1', 'minta.tanar@example.org'))->name());
        $this->assertFalse($account->suspended || $account->admin || $account->guest);
        $this->assertSame('example.org', DirectoryAddress::domain($account->address));
        foreach ([
            static fn () => new DirectoryAccount('', 'a@example.org'),
            static fn () => new DirectoryAccount('has space', 'a@example.org'),
            static fn () => new DirectoryAccount('a-1', 'not an address'),
            static fn () => new DirectoryAccount('a-1', 'a@example.org', aliases: ['nope']),
        ] as $i => $invalid) {
            try {
                $invalid();
                $this->fail("invalid account $i accepted");
            } catch (InvalidInput) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function testANewAccountGroupAndMemberAreChecked(): void
    {
        $new = new NewAccount('Uj.Kollega@example.org', 'Kolléga', 'Új');
        $this->assertSame('uj.kollega@example.org', $new->address);
        $group = new DirectoryGroup('9A-Szulok@Example.org', 'A 9.A szülői', 'Szülői lista', ['9a@example.org'], externalMembers: true);
        $this->assertSame(['9a-szulok@example.org', ['9a@example.org'], null, true], [$group->address, $group->aliases, $group->id, $group->externalMembers]);
        $member = new DirectoryMember('Parent@Elsewhere.example.net', DirectoryMember::EXTERNAL);
        $this->assertSame(['parent@elsewhere.example.net', null, false], [$member->address, $member->id, $member->guest]);
        foreach ([
            static fn () => new NewAccount('a@example.org', '', 'Új'),
            static fn () => new NewAccount('a@example.org', str_repeat('x', 61), 'Új'),
            static fn () => new DirectoryGroup('g@example.org', id: 'bad id'),
            static fn () => new DirectoryGroup('g@example.org', str_repeat('x', 256)),
            static fn () => new DirectoryMember('m@example.org', 'owner'),
            static fn () => new DirectoryMember('m@example.org', id: ''),
        ] as $i => $invalid) {
            try {
                $invalid();
                $this->fail("invalid value $i accepted");
            } catch (InvalidInput) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function testARefusalNamesAKnownReason(): void
    {
        $refusal = new DirectoryRefusal(DirectoryRefusal::PROTECTED, 'an administrator');
        $this->assertSame(['protected', 'protected: an administrator'], [$refusal->reason, $refusal->getMessage()]);
        $this->assertSame('exists', (new DirectoryRefusal(DirectoryRefusal::EXISTS))->getMessage());
        $this->expectException(\InvalidArgumentException::class);
        new DirectoryRefusal('retry');
    }
}
