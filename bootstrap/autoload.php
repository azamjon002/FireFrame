<?php

declare(strict_types=1);

spl_autoload_register(static function (string $className): void {
    $namespaceMap = [
        'App\\'       => 'app/',
        'FireFrame\\' => 'src/',
    ];

    $basePath = dirname(__DIR__);

    foreach ($namespaceMap as $namespacePrefix => $baseDirectory) {
        if (!str_starts_with($className, $namespacePrefix)) {
            continue;
        }

        $relativeClass = substr($className, strlen($namespacePrefix));

        $filePath = $basePath . '/' . $baseDirectory . str_replace('\\', '/', $relativeClass) . '.php';

        if (is_file($filePath)) {
            require $filePath;
        }

        return;
    }
});
