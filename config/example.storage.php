<?php

declare(strict_types=1);

return [
    'default' => 'local',
    'storage_dir' => __DIR__ . '/../var',
    'drivers' => [
        'local' => [
            'driver' => 'in-memory',
        ],
        's3' => [
            'driver' => 's3',
            'bucket' => 'blackcat-dev',
            'region' => 'us-east-1',
            'endpoint' => '${env:S3_ENDPOINT}',
        ],
        'analytics' => [
            'driver' => 'gcs',
            'bucket' => 'blackcat-analytics',
        ],
        'kopia' => [
            'driver' => 'azure',
            'container' => 'backups',
        ],
    ],
];
