<?php
/* ============================================================
   conexion.php — Conexión a la base de datos MediForm
   MedicForm · TecnoEasy · Grupo 6

   Uso: require_once __DIR__ . '/conexion.php';
   Resultado: variable $pdo lista para usar (PDO)
   ============================================================ */

/* ─── CONFIGURACIÓN ─── */
define('DB_HOST',    'localhost');
define('DB_PORT',    '3306');
define('DB_NAME',    'mediform');
define('DB_USER',    'root');       // Cambiar en producción
define('DB_PASS',    '');           // Cambiar en producción
define('DB_CHARSET', 'utf8mb4');

/* ─── CONEXIÓN PDO ─── */
try {
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST,
        DB_PORT,
        DB_NAME,
        DB_CHARSET
    );

    $opciones = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // Lanza excepciones en error
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // Resultados como array asociativo
        PDO::ATTR_EMULATE_PREPARES   => false,                    // Prepared statements reales
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $opciones);

} catch (PDOException $e) {
    /*
     * En producción NUNCA mostrar el mensaje real del error.
     * Solo se loguea internamente y se muestra un mensaje genérico.
     */
    error_log('[MediForm] Error de conexión BD: ' . $e->getMessage());

    http_response_code(500);
    die(json_encode([
        'ok'      => false,
        'mensaje' => 'No se pudo conectar al servidor. Intenta más tarde.'
    ]));
}