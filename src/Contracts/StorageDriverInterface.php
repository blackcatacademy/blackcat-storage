<?php

declare(strict_types=1);

namespace BlackCat\Storage\Contracts;

interface StorageDriverInterface
{
    public function put(string $path, string $contents, array $options = []): void;

    public function get(string $path): string;

    public function delete(string $path): void;

    /**
     * @return string[]
     */
    public function list(string $prefix = ''): array;
}
