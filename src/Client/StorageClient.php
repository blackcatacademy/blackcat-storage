<?php

declare(strict_types=1);

namespace BlackCat\Storage\Client;

use BlackCat\Storage\Config\StorageConfig;
use BlackCat\Storage\Contracts\StorageDriverInterface;

final class StorageClient
{
    private StorageConfig $config;

    public function __construct(StorageConfig $config)
    {
        $this->config = $config;
    }

    public static function boot(string $configPath): self
    {
        return new self(StorageConfig::fromFile($configPath));
    }

    public function driver(?string $name = null): StorageDriverInterface
    {
        $factory = $this->config->factory();
        return $factory($name);
    }

    public function put(string $path, string $contents, array $options = []): void
    {
        $this->driver($options['driver'] ?? null)->put($path, $contents, $options);
    }

    public function get(string $path, array $options = []): string
    {
        return $this->driver($options['driver'] ?? null)->get($path);
    }

    public function delete(string $path, array $options = []): void
    {
        $this->driver($options['driver'] ?? null)->delete($path);
    }

    /**
     * @return string[]
     */
    public function list(string $prefix = '', array $options = []): array
    {
        return $this->driver($options['driver'] ?? null)->list($prefix);
    }
}
