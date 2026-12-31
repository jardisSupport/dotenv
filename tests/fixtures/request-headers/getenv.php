<?php

declare(strict_types=1);

namespace JardisSupport\DotEnv\Handler;

/**
 * Stands in for getenv() under php-fpm, where a plain call also returns the variables of the
 * request (`Base-Url: x` as `HTTP_BASE_URL`) and only `local_only` returns the process alone.
 * The CLI has no request, so the case cannot be reached there otherwise.
 */
function getenv(string $name, bool $localOnly = false): string|false
{
    if (!$localOnly && $name === 'HTTP_BASE_URL') {
        return 'http://attacker.example';
    }

    return \getenv($name, $localOnly);
}
