<?php

declare(strict_types=1);

namespace BlackCat\Storage\Drivers;

use BlackCat\Storage\Contracts\StorageDriverInterface;

final class InMemoryDriver implements StorageDriverInterface
{
    /**
     * @var array<string,string>
     */
    private array $store = [];

    public function put(string $path, string $contents, array $options = []): void
    {
        $this->store[$path] = $contents;
    }

    public function get(string $path): string
    {
        return $this->store[$path] ?? '';
    }

    public function delete(string $path): void
    {
        unset($this->store[$path]);
    }

    public function list(string $prefix = ''): array
    {
        return array_values(array_filter(array_keys($this->store), static fn(string $key) => str_starts_with($key, $prefix)));
    }
}
