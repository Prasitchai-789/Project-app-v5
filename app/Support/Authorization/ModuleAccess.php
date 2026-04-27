<?php

namespace App\Support\Authorization;

use InvalidArgumentException;

class ModuleAccess
{
    public static function roles(string $module): array
    {
        $roles = config("modules.access.{$module}.roles");

        if (! is_array($roles) || $roles === []) {
            throw new InvalidArgumentException("Module access roles are not configured for [{$module}].");
        }

        return $roles;
    }

    public static function roleMiddleware(string $module): string
    {
        return 'role:'.implode('|', self::roles($module));
    }

    public static function webMiddleware(string $module, array $extra = ['auth']): array
    {
        return array_values(array_filter([
            ...$extra,
            self::roleMiddleware($module),
        ]));
    }

    public static function apiMiddleware(?string $permission = null): array
    {
        return array_values(array_filter([
            'auth:sanctum',
            $permission ? "permission:{$permission}" : null,
        ]));
    }
}
