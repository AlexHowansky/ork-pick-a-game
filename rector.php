<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/bin',
        __DIR__ . '/public/index.php',
        __DIR__ . '/src',
    ])
    ->withPhpSets();
