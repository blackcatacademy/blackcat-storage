<?php

declare(strict_types=1);

namespace BlackCat\Storage;

/**
 * Auto-generated descriptor stub to anchor blackcat-storage source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-storage';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'See ECOSYSTEM.md for canonical role description.',
            'integrations' => 'Documented in ECOSYSTEM.md integrations column.',
            'status' => 'bootstrap',
        ];
    }
}
