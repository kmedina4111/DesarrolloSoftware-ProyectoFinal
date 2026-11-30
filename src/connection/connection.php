<?php
/* Conexión PDO a MySQL (MAMP). Uso: require __DIR__ . '/../connection/connection.php'; $pdo = db();
   Las variables de entorno DB_* permiten cambiar los datos (por ejemplo en Docker) sin tocar este archivo. */

function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '8889';
    $name = getenv('DB_NAME') ?: 'sendero_digital';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: 'root';

    try {
        $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        // El detalle (host, usuario) va al log del servidor, no a la página
        error_log('Error de conexión a la base de datos: ' . $e->getMessage());
        http_response_code(500);
        exit('No se pudo conectar a la base de datos.');
    }
    return $pdo;
}
