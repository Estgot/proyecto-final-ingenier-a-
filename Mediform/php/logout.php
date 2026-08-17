<?php
/* ============================================================
   logout.php — Cerrar sesión
   MedicForm · TecnoEasy · Grupo 6

   Recibe:  POST (llamado por fetch desde auth.js)
   Retorna: JSON { ok: true } y destruye la sesión PHP
   ============================================================ */

header('Content-Type: application/json');
session_start();

require_once __DIR__ . '/conexion.php';

/* ─── Solo acepta POST ─── */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido.']);
    exit;
}

try {
    /* ── Marcar sesión como inactiva en la BD ── */
    if (isset($_SESSION['medico_id']) && isset($_SESSION['token_sesion'])) {
        $stmt = $pdo->prepare("
            UPDATE sesiones
            SET    activa       = 0,
                   fecha_cierre = NOW()
            WHERE  id_medico    = ?
              AND  token        = ?
              AND  activa       = 1
        ");
        $stmt->execute([
            $_SESSION['medico_id'],
            $_SESSION['token_sesion']
        ]);
    }
} catch (PDOException $e) {
    error_log('[MediForm] Error cerrando sesión en BD: ' . $e->getMessage());
    /* No interrumpir el logout aunque falle la BD */
}

/* ── Destruir sesión PHP completamente ── */
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

echo json_encode(['ok' => true]);