<?php
/* ============================================================
   exportar.php — Registrar exportación en BD
   MedicForm · TecnoEasy · Grupo 6

   Guarda en tabla exportaciones el log de cada descarga.
   ============================================================ */

header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['medico_id'])) {
    echo json_encode(['ok' => false]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false]);
    exit;
}

require_once __DIR__ . '/conexion.php';

$nombrePaciente = trim($_POST['nombre_paciente'] ?? 'Paciente');
$formato        = trim($_POST['formato']         ?? 'PDF');
$nombreArchivo  = trim($_POST['nombre_archivo']  ?? '');
$medicoId       = $_SESSION['medico_id'];

/* Validar formato */
if (!in_array($formato, ['PDF', 'WORD'])) {
    $formato = 'PDF';
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO exportaciones (id_medico, nombre_paciente, formato, nombre_archivo)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$medicoId, $nombrePaciente, $formato, $nombreArchivo]);

    echo json_encode(['ok' => true]);
} catch (PDOException $e) {
    error_log('[MediForm] Error registrando exportación: ' . $e->getMessage());
    echo json_encode(['ok' => false]);
}