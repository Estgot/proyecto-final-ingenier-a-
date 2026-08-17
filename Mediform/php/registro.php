<?php
/* ============================================================
   registro.php — Crear nueva cuenta (médico + hospital)
   MedicForm · TecnoEasy · Grupo 6

   Recibe:  POST con datos del médico y hospital
   Retorna: JSON { ok: true } o { ok: false, mensaje: '...' }
   ============================================================ */

header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require_once __DIR__ . '/conexion.php';

/* ─── Solo acepta POST ─── */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido.']);
    exit;
}

/* ══════════════════════════════════════════════════════════
   1. RECOGER Y VALIDAR CAMPOS
══════════════════════════════════════════════════════════ */

$nombre  = trim($_POST['nombre']  ?? '');
$numPro  = trim($_POST['num_pro'] ?? '');
$esp     = trim($_POST['esp']     ?? '');
$pass    = $_POST['pass']          ?? '';
$email   = trim($_POST['email']   ?? '');
$hosp    = trim($_POST['hosp']    ?? '');
$dir     = trim($_POST['dir']     ?? '');
$tel     = trim($_POST['tel']     ?? '');

/* Campos obligatorios */
if (!$nombre || !$numPro || !$pass || !$email || !$hosp || !$dir || !$tel) {
    echo json_encode([
        'ok'      => false,
        'mensaje' => 'Por favor completa todos los campos obligatorios.'
    ]);
    exit;
}

/* Validar formato de email */
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'ok'      => false,
        'mensaje' => 'El correo electrónico no tiene un formato válido.'
    ]);
    exit;
}

/* Contraseña mínimo 6 caracteres */
if (strlen($pass) < 6) {
    echo json_encode([
        'ok'      => false,
        'mensaje' => 'La contraseña debe tener al menos 6 caracteres.'
    ]);
    exit;
}


/* ══════════════════════════════════════════════════════════
   2. VERIFICAR QUE NO EXISTA EL EMAIL NI EL N° PROFESIONAL
══════════════════════════════════════════════════════════ */

try {
    /* Email duplicado */
    $stmtCheck = $pdo->prepare("SELECT id FROM medicos WHERE email = ? LIMIT 1");
    $stmtCheck->execute([$email]);
    if ($stmtCheck->fetch()) {
        echo json_encode([
            'ok'      => false,
            'mensaje' => 'Ya existe una cuenta registrada con ese correo electrónico.'
        ]);
        exit;
    }

    /* Número profesional duplicado */
    $stmtCheck2 = $pdo->prepare("SELECT id FROM medicos WHERE numero_profesional = ? LIMIT 1");
    $stmtCheck2->execute([$numPro]);
    if ($stmtCheck2->fetch()) {
        echo json_encode([
            'ok'      => false,
            'mensaje' => 'El número de identificación profesional ya está registrado.'
        ]);
        exit;
    }

} catch (PDOException $e) {
    error_log('[MediForm] Error verificación registro: ' . $e->getMessage());
    echo json_encode(['ok' => false, 'mensaje' => 'Error del servidor al verificar datos.']);
    exit;
}


/* ══════════════════════════════════════════════════════════
   3. SUBIR ARCHIVOS (firma y logo) — opcionales
══════════════════════════════════════════════════════════ */

/* Carpeta de destino — relativa a la raíz del proyecto */
$carpetaImg = __DIR__ . '/../img/';

/* Crear carpeta si no existe */
if (!is_dir($carpetaImg)) {
    mkdir($carpetaImg, 0755, true);
}

$firmaUrl = null;
$logoUrl  = null;

/**
 * Sube un archivo PNG a /img/ y retorna la ruta relativa
 * o null si hubo error / no se envió archivo.
 */
function subirImagen(string $campo, string $carpeta, string $prefijo): ?string {
    if (!isset($_FILES[$campo]) || $_FILES[$campo]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $archivo  = $_FILES[$campo];
    $ext      = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    $mimeReal = mime_content_type($archivo['tmp_name']);

    /* Solo PNG */
    if ($ext !== 'png' || $mimeReal !== 'image/png') {
        return null;
    }

    /* Máximo 2 MB */
    if ($archivo['size'] > 2 * 1024 * 1024) {
        return null;
    }

    $nombreFinal = $prefijo . '_' . uniqid() . '.png';
    $destino     = $carpeta . $nombreFinal;

    if (move_uploaded_file($archivo['tmp_name'], $destino)) {
        return '../img/' . $nombreFinal; // ruta relativa desde php/
    }
    return null;
}

$firmaUrl = subirImagen('firma', $carpetaImg, 'firma');
$logoUrl  = subirImagen('logo',  $carpetaImg, 'logo');


/* ══════════════════════════════════════════════════════════
   4. INSERTAR EN BASE DE DATOS (transacción)
      Orden: primero hospital, luego médico (FK)
══════════════════════════════════════════════════════════ */

try {
    $pdo->beginTransaction();

    /* ── 4a. Insertar hospital ── */
    $stmtHosp = $pdo->prepare("
        INSERT INTO hospitales (nombre, direccion, email, telefono_fijo, logo_url)
        VALUES (?, ?, ?, ?, ?)
    ");
    /*
     * Nota: el email del hospital se deja igual al del médico
     * si no se capturó email separado para el hospital.
     * Si en el futuro se agrega campo email-hospital al form,
     * reemplazar $email por $emailHosp aquí.
     */
    $stmtHosp->execute([$hosp, $dir, $email, $tel, $logoUrl]);
    $idHospital = $pdo->lastInsertId();

    /* ── 4b. Encriptar contraseña con bcrypt ── */
    $passwordHash = password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12]);

    /* ── 4c. Insertar médico ── */
    $stmtMed = $pdo->prepare("
        INSERT INTO medicos
            (id_hospital, nombre_completo, numero_profesional,
             especializacion, email, password_hash, firma_url)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmtMed->execute([
        $idHospital,
        $nombre,
        $numPro,
        $esp ?: null,
        $email,
        $passwordHash,
        $firmaUrl
    ]);

    $pdo->commit();

    echo json_encode([
        'ok'      => true,
        'mensaje' => 'Cuenta creada exitosamente.'
    ]);

} catch (PDOException $e) {
    $pdo->rollBack();
    error_log('[MediForm] Error creando cuenta: ' . $e->getMessage());

    /* Mensaje amigable para email duplicado en hospital */
    if ($e->getCode() === '23000') {
        echo json_encode([
            'ok'      => false,
            'mensaje' => 'El correo electrónico ya está en uso. Intenta con otro.'
        ]);
    } else {
        echo json_encode([
            'ok'      => false,
            'mensaje' => 'Error al guardar los datos. Intenta de nuevo.'
        ]);
    }
}