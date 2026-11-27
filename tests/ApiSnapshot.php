<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests;

/**
 * The public surface of the API as text, one line per class, constant, property and method, sorted: `api.txt` records
 * it, and a change to it is a version decision (CHANGELOG.md). Plain reflection, no tool of the host.
 */
final class ApiSnapshot
{
    public static function generate(string $sourceDirectory): string
    {
        $lines = [];
        foreach (self::classes($sourceDirectory) as $class) {
            $reflection = new \ReflectionClass($class);
            $kind = $reflection->isInterface() ? 'interface' : ($reflection->isEnum() ? 'enum' : ($reflection->isFinal() ? 'final ' : '').($reflection->isReadOnly() ? 'readonly ' : '').'class');
            $parents = array_values(array_filter([$reflection->getParentClass() === false ? null : $reflection->getParentClass()->getName(), ...$reflection->getInterfaceNames()]));
            $lines[] = "$kind $class".($parents === [] ? '' : ' : '.implode(', ', $parents));
            foreach ($reflection->getReflectionConstants(\ReflectionClassConstant::IS_PUBLIC) as $constant) {
                if ($constant->getDeclaringClass()->getName() === $class) {
                    $lines[] = "  const {$constant->getName()} = ".var_export($constant->getValue(), true);
                }
            }
            foreach ($reflection->getProperties(\ReflectionProperty::IS_PUBLIC) as $property) {
                if ($property->getDeclaringClass()->getName() === $class) {
                    $lines[] = '  '.($property->isStatic() ? 'static ' : '').'$'.$property->getName().': '.$property->getType();
                }
            }
            foreach ($reflection->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
                if ($method->getDeclaringClass()->getName() !== $class) {
                    continue;
                }
                $parameters = array_map(static fn (\ReflectionParameter $p): string => ($p->hasType() ? $p->getType().' ' : '')
                    .($p->isVariadic() ? '...' : '').'$'.$p->getName()
                    .($p->isDefaultValueAvailable() ? ' = '.str_replace("\n", '', var_export($p->getDefaultValue(), true)) : ''), $method->getParameters());
                $lines[] = '  '.($method->isStatic() ? 'static ' : '').$method->getName().'('.implode(', ', $parameters).')'
                    .($method->hasReturnType() ? ': '.$method->getReturnType() : '');
            }
        }
        return implode("\n", $lines)."\n";
    }

    /** @return list<class-string> */
    private static function classes(string $sourceDirectory): array
    {
        $classes = [];
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($sourceDirectory, \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if ($file instanceof \SplFileInfo && $file->getExtension() === 'php') {
                $relative = substr($file->getPathname(), strlen($sourceDirectory) + 1, -4);
                /** @var class-string $class */
                $class = 'SchoolOs\\ModuleApi\\'.str_replace('/', '\\', $relative);
                $classes[] = $class;
            }
        }
        sort($classes);
        return $classes;
    }
}
