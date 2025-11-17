<?php

declare(strict_types=1);

namespace BlackCat\Storage\Config;

use BlackCat\Storage\Contracts\StorageDriverInterface;
use BlackCat\Storage\Drivers\InMemoryDriver;
use BlackCat\Storage\Drivers\S3Driver;
use BlackCat\Storage\Drivers\GcsDriver;
use BlackCat\Storage\Drivers\AzureBlobDriver;
use Closure;
use InvalidArgumentException;

final class StorageConfig
{
    /**
     * @param array<string,mixed> $drivers
     */
    public function __construct(
        private readonly array $drivers,
        private readonly string $defaultDriver,
        private readonly ?Closure $factory = null
    ) {
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new InvalidArgumentException("Storage config not found: {$path}");
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $payload = match ($ext) {
            'php' => require $path,
            'json' => json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR),
            'yml', 'yaml' => self::parseYaml($path),
            default => throw new InvalidArgumentException("Unsupported config format: {$ext}"),
        };

        if (!is_array($payload)) {
            throw new InvalidArgumentException("Storage config must return array: {$path}");
        }

        $payload = self::resolvePlaceholders($payload);

        return new self(
            $payload['drivers'] ?? [],
            (string) ($payload['default'] ?? 'in-memory')
        );
    }

    public function driver(string $name): array
    {
        if (!isset($this->drivers[$name])) {
            throw new InvalidArgumentException("Storage driver {$name} not configured");
        }

        return $this->drivers[$name];
    }

    public function defaultDriver(): string
    {
        return $this->defaultDriver;
    }

    public function factory(): Closure
    {
        if ($this->factory) {
            return $this->factory;
        }

        $drivers = $this->drivers;
        $default = $this->defaultDriver;

        return static function (string $nickname = null) use ($drivers, $default): StorageDriverInterface {
            $name = $nickname ?? $default;
            if (!isset($drivers[$name])) {
                throw new InvalidArgumentException("Storage driver {$name} not configured");
            }

            $definition = $drivers[$name];
            return match ($definition['driver'] ?? 'in-memory') {
                's3' => new S3Driver($definition),
                'gcs' => new GcsDriver($definition),
                'azure' => new AzureBlobDriver($definition),
                default => new InMemoryDriver(),
            };
        };
    }

    private static function parseYaml(string $path): array
    {
        if (!function_exists('yaml_parse_file')) {
            throw new InvalidArgumentException('ext-yaml required to parse storage config');
        }

        $parsed = yaml_parse_file($path);
        if (!is_array($parsed)) {
            throw new InvalidArgumentException("Invalid YAML config {$path}");
        }

        return $parsed;
    }

    /**
     * @param mixed $value
     * @return mixed
     */
    private static function resolvePlaceholders(mixed $value): mixed
    {
        if (is_string($value)) {
            if (preg_match('/^\$\{env:([^}]+)}/', $value, $m)) {
                return getenv($m[1]) ?: '';
            }
            if (preg_match('/^\$\{file:([^}]+)}/', $value, $m)) {
                return is_file($m[1]) ? trim((string) file_get_contents($m[1])) : '';
            }

            return $value;
        }

        if (is_array($value)) {
            $resolved = [];
            foreach ($value as $key => $inner) {
                $resolved[$key] = self::resolvePlaceholders($inner);
            }
            return $resolved;
        }

        return $value;
    }
}
