<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SchoolOs\ModuleApi\Auth\Permission;
use SchoolOs\ModuleApi\Auth\PermissionBundle;
use SchoolOs\ModuleApi\Auth\PermissionRegistrar;
use SchoolOs\ModuleApi\Auth\PositionType;
use SchoolOs\ModuleApi\InvalidRegistration;
use SchoolOs\ModuleApi\Registrar;

/** The permission contract's value objects (D-26): a bundle, a right's declaration, a position type, without a host. */
final class PermissionContractTest extends TestCase
{
    public function testABundleAndAPositionTypeBelongToTheirModule(): void
    {
        $bundle = new PermissionBundle('sample_notes.keeper', 2, 'Jegyzetfelelős', ['sample_notes_o', 'sample_notes_i'],
            positions: ['school.secretary', 'sample_notes.coordinator'], unit: true);
        $this->assertSame(['sample_notes', 2, true], [$bundle->owner(), $bundle->version, $bundle->unit]);
        $this->assertSame('sample_notes', (new PositionType('sample_notes.coordinator', 'Koordinátor', 2))->owner());
        $this->assertTrue((new Permission('sample_notes_sign', sensitive: true))->sensitive);
    }

    /**
     * The declarations are an optional interface of their own: `Registrar` keeps its 2.0 methods, so a registrar written
     * for it (an older host's, a module repository's own double) stays a valid implementation.
     */
    public function testANameCountsCharactersNotBytes(): void
    {
        $this->assertSame(60, mb_strlen((new PermissionBundle('sample_notes.keeper', 1, str_repeat('é', 60), ['a_o']))->name));
        $this->assertSame(120, mb_strlen((new PositionType('sample_notes.coordinator', str_repeat('ő', 120)))->name));
    }

    public function testTheDeclarationsLeaveTheRegistrarUnchanged(): void
    {
        $registrar = array_map(static fn (\ReflectionMethod $m): string => $m->name, (new \ReflectionClass(Registrar::class))->getMethods());
        $declarations = array_map(static fn (\ReflectionMethod $m): string => $m->name, (new \ReflectionClass(PermissionRegistrar::class))->getMethods());
        $this->assertSame(['permission', 'permissionBundle', 'positionType'], $declarations);
        $this->assertSame([], array_values(array_intersect($registrar, $declarations)));
        $this->assertFalse(is_subclass_of(Registrar::class, PermissionRegistrar::class));
    }

    /** @return array<string,array{\Closure():object}> */
    public static function invalid(): array
    {
        return [
            'an id without the module' => [static fn (): object => new PermissionBundle('keeper', 1, 'X', ['a_o'])],
            'version 0' => [static fn (): object => new PermissionBundle('sample_notes.keeper', 0, 'X', ['a_o'])],
            'no name' => [static fn (): object => new PermissionBundle('sample_notes.keeper', 1, ' ', ['a_o'])],
            'no right' => [static fn (): object => new PermissionBundle('sample_notes.keeper', 1, 'X', [])],
            'a right twice' => [static fn (): object => new PermissionBundle('sample_notes.keeper', 1, 'X', ['a_o', 'a_o'])],
            'a scoped right' => [static fn (): object => new PermissionBundle('sample_notes.keeper', 1, 'X', ['a_o@3'])],
            'a position type without a namespace' => [static fn (): object => new PermissionBundle('sample_notes.keeper', 1, 'X', ['a_o'], positions: ['director'])],
            'a right with a capital' => [static fn (): object => new Permission('Sample_o')],
            'a position type without the module' => [static fn (): object => new PositionType('coordinator', 'X')],
            'no holder' => [static fn (): object => new PositionType('sample_notes.coordinator', 'X', 0)],
            'a bundle name of 61 characters' => [static fn (): object => new PermissionBundle('sample_notes.keeper', 1, str_repeat('é', 61), ['a_o'])],
            'a position type name of 121 characters' => [static fn (): object => new PositionType('sample_notes.coordinator', str_repeat('ő', 121))],
            'a name of broken UTF-8' => [static fn (): object => new PermissionBundle('sample_notes.keeper', 1, "\xC3", ['a_o'])],
        ];
    }

    /** @param \Closure():object $make */
    #[DataProvider('invalid')]
    public function testAnInvalidDeclarationIsRefused(\Closure $make): void
    {
        $this->expectException(InvalidRegistration::class);
        $make();
    }
}
