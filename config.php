<?php
// Configuración de la base de datos.
// Opciones (de mayor a menor prioridad):
//   1. Variables de entorno: DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS
//   2. Un archivo config.local.php (ignorado por git) que devuelva el mismo array
//   3. Los valores por defecto de abajo (típicos de XAMPP)
$local = is_file(__DIR__ . '/config.local.php') ? require __DIR__ . '/config.local.php' : [];

return [
    'host'     => getenv('DB_HOST') ?: ($local['host']     ?? '127.0.0.1'),
    'port'     => (int) (getenv('DB_PORT') ?: ($local['port'] ?? 3306)),
    'database' => getenv('DB_NAME') ?: ($local['database'] ?? 'api_tareas'),
    'user'     => getenv('DB_USER') ?: ($local['user']     ?? 'root'),
    'password' => getenv('DB_PASS') ?: ($local['password'] ?? ''),
];
