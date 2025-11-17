<?php

declare(strict_types=1);

namespace BlackCat\Storage\Integrity;

use BlackCat\Storage\Contracts\StorageDriverInterface;

final class IntegrityChecker
{
    public function verify(StorageDriverInterface $driver, string $path, string $expectedHash): bool
    {
        $contents = $driver->get($path);
        return hash('sha256', $contents) === $expectedHash;
    }
}
