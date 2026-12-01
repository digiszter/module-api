<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

/**
 * Whether an adapter fits a function (D-24), the same rules for the host and a module's own tests: the same function,
 * the same major version and no newer minor than the host's function, only the function's capabilities, its port
 * implemented. Every problem is one line; none: it fits.
 */
final class Compatibility
{
    /** @return list<string> */
    public static function problems(IntegrationFunction $function, IntegrationAdapter $adapter): array
    {
        if ($adapter->function !== $function->id) {
            return ["the provider {$adapter->provider} serves {$adapter->function}, not {$function->id}"];
        }
        $problems = [];
        [$major, $minor] = IntegrationFunction::version($adapter->version, $adapter->provider);
        if ($major !== $function->major()) {
            $problems[] = "the provider {$adapter->provider} implements version {$adapter->version} of {$function->id}, the installation has {$function->version} (another major)";
        } elseif ($minor > $function->minor()) {
            $problems[] = "the provider {$adapter->provider} implements version {$adapter->version} of {$function->id}, newer than the installation's {$function->version}";
        }
        foreach (array_diff($adapter->capabilities, $function->capabilities) as $capability) {
            $problems[] = "the provider {$adapter->provider} offers the capability $capability, which {$function->id} does not define";
        }
        if (!interface_exists($function->port)) {
            $problems[] = "the port of {$function->id} is no interface: {$function->port}";
        } elseif (!class_exists($adapter->adapter)) {
            $problems[] = "the adapter of {$adapter->provider} is no class: {$adapter->adapter}";
        } elseif (!is_subclass_of($adapter->adapter, $function->port)) {
            $problems[] = "the adapter of {$adapter->provider} does not implement {$function->port}";
        }
        return $problems;
    }

    /**
     * The capabilities a caller needs that the adapter does not offer.
     *
     * @param list<string> $needs
     * @return list<string>
     */
    public static function missing(IntegrationAdapter $adapter, array $needs): array
    {
        return array_values(array_diff($needs, $adapter->capabilities));
    }
}
