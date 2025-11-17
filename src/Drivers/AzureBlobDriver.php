<?php

declare(strict_types=1);

namespace BlackCat\Storage\Drivers;

use BlackCat\Storage\Contracts\StorageDriverInterface;
use InvalidArgumentException;

final class AzureBlobDriver implements StorageDriverInterface
{
    private string $container;

    public function __construct(private readonly array $config)
    {
        $this->container = $config['container'] ?? '';
        if ($this->container === '') {
            throw new InvalidArgumentException('Azure driver requires container');
        }
    }

    public function put(string $path, string $contents, array $options = []): void
    {
        $target = $this->localPath($path);
        $dir = dirname($target);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        file_put_contents($target, $contents);
    }

    public function get(string $path): string
    {
        $target = $this->localPath($path);
        return is_file($target) ? (string) file_get_contents($target) : '';
    }

    public function delete(string $path): void
    {
        $target = $this->localPath($path);
        if (is_file($target)) {
            unlink($target);
        }
    }

    public function list(string $prefix = ''): array
    {
        $dir = $this->containerDir();
        if (!is_dir($dir)) {
            return [];
        }
        $files = [];
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir));
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $relative = substr($file->getPathname(), strlen($dir) + 1);
                if ($prefix === '' || str_starts_with($relative, $prefix)) {
                    $files[] = $relative;
                }
            }
        }
        return $files;
    }

    private function containerDir(): string
    {
        return sys_get_temp_dir() . '/blackcat-storage-azure-' . $this->container;
    }

    private function localPath(string $path): string
    {
        return $this->containerDir() . '/' . ltrim($path, '/');
    }
}
