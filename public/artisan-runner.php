<?php
$token = $_SERVER['HTTP_X_DEPLOY_TOKEN'] ?? '';
$validToken = 'c8a9a6569b59f244feea5e1defddb4dae73b276f77a7b17d5432c0b3dfc18858';

if ($token !== $validToken) {
    http_response_code(403);
    die(json_encode(['error' => 'Forbidden']));
}

$basePath = '/home/drshield/drshield-app.com/ftp-deploy/project/it-memo';

putenv('HOME=' . $basePath);
putenv('COMPOSER_HOME=' . $basePath . '/.composer');

$storageDirs = [
    $basePath . '/storage',
    $basePath . '/storage/app',
    $basePath . '/storage/app/public',
    $basePath . '/storage/app/private',
    $basePath . '/storage/framework',
    $basePath . '/storage/framework/cache',
    $basePath . '/storage/framework/sessions',
    $basePath . '/storage/framework/testing',
    $basePath . '/storage/framework/views',
    $basePath . '/storage/logs',
    $basePath . '/bootstrap/cache',
];

foreach ($storageDirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    chmod($dir, 0775);
}

$commands = [
    'composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist',
    'php artisan key:generate --force',
    'php artisan migrate --force',
    'php artisan config:cache',
    'php artisan route:cache',
    'php artisan view:cache',
    'php artisan storage:link',
    'php artisan queue:restart',
];

$output = [];
foreach ($commands as $command) {
    $result = shell_exec("cd {$basePath} && {$command} 2>&1");
    $output[$command] = $result;
}

header('Content-Type: application/json');
echo json_encode($output, JSON_PRETTY_PRINT);
