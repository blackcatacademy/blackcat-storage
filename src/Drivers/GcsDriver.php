<?php

declare(strict_types=1);

namespace BlackCat\Storage\Drivers;

use BlackCat\Storage\Contracts\StorageDriverInterface;
use InvalidArgumentException;

final class GcsDriver implements StorageDriverInterface
{
    private string $bucket;

    public function __construct(private readonly array $config)
    {
        $this->bucket = $config['bucket'] ?? '';
        if ($this->bucket === '') {
            throw new InvalidArgumentException('GCS driver requires bucket');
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
        $dir = $this->bucketDir(); 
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

    private function bucketDir(): string
    {
        return sys_get_temp_dir() . '/blackcat-storage-gcs-' . $this->bucket;
    }

    private function localPath(string $path): string
    {
        return $this->bucketDir() . '/' . ltrim($path, '/');
    }
}
