<?php

declare(strict_types=1);

// Entrypoint: faz boot da app, que carrega .env e todos os config/*.php.
// A partir daqui, app()/config() apenas leem o container.
require_once __DIR__.'/bootstrap/app.php';

$appEnv = (string) config('app.env', 'dev');
$env = in_array($appEnv, ['production', 'dev', 'testing'], true) ? $appEnv : 'dev';

$connection = (string) config('database.default', 'mysql');
$db = (array) config("database.connections.{$connection}", []);

$dbConfig = match ($connection) {
    'sqlite' => [
        'adapter' => 'sqlite',
        'name' => (string) ($db['database'] ?? ''),
    ],
    default => [
        'adapter' => $db['driver'] ?? $connection,
        'host' => $db['host'] ?? '127.0.0.1',
        'name' => $db['database'] ?? 'logistics',
        'user' => $db['username'] ?? 'root',
        'pass' => $db['password'] ?? '',
        'port' => $db['port'] ?? ($connection === 'pgsql' ? 5432 : 3306),
        'charset' => $db['charset'] ?? ($connection === 'pgsql' ? 'utf8' : 'utf8mb4'),
    ],
};

return
[
    'paths' => [
        'migrations' => '%%PHINX_CONFIG_DIR%%/database/migrations',
        'seeds' => '%%PHINX_CONFIG_DIR%%/database/seeds',
    ],
    'environments' => [
        'default_migration_table' => 'phinxlog',
        'default_environment' => $env,
        'production' => $dbConfig,
        'dev' => $dbConfig,
        'testing' => $dbConfig,
    ],
    'version_order' => 'creation',
];
