<?php
/* ============================================================
   perfil.php — Editar perfil del médico y hospital
   MedicForm · TecnoEasy · Grupo 6

   Recibe:  POST con datos actualizados del médico/hospital
   Retorna: JSON { ok: true } o { ok: false, mensaje: '...' }
   ============================================================ */

header('Content-Type: application/json');
session_start();

/* ─── Verificar sesión activa ─── */
if (!isset($_SESSION['medico_id'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'mensaje' => 'Sesión no válida. Inicia sesión nuevamente.']);
    exit;
}

/* ─── Solo acepta POST ─── */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'mensaje' => 'Método no permitido.']);
    exit;
}

require_once __DIR__ . '/conexion.php';

/* ══════════════════════════════════════════════════════════
   1. RECOGER CAMPOS
══════════════════════════════════════════════════════════ */

$medicoId  = $_SESSION['medico_id'];
$nombre    = trim($_POST['nombre']  ?? '');
$numPro    = trim($_POST['num_pro'] ?? '');
$esp       = trim($_POST['esp']     ?? '');
$email     = trim($_POST['email']   ?? '');
$hosp      = trim($_POST['hosp']    ?? '');
$dir       = trim($_POST['dir']     ?? '');
$tel       = trim($_POST['tel']     ?? '');
$nuevaPass = $_POST['nueva_pass']    ?? '';

/* Validar obligatorios */
if (!$nombre || !$email || !$hosp || !$dir || !$tel) {
    echo json_encode([
        'ok'      => false,
        'mensaje' => 'Por favor completa todos los campos obligatorios.'
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'ok'      => false,
        'mensaje' => 'El correo electrónico no tiene un formato válido.'
    ]);
    exit;
}

if ($nuevaPass && strlen($nuevaPass) < 6) {
    echo json_encode([
        'ok'      => false,
        'mensaje' => 'La nueva contraseña debe tener al menos 6 caracteres.'
    ]);
    exit;
}


/* ══════════════════════════════════════════════════════════
   2. SUBIR NUEVOS ARCHIVOS si se enviaron
══════════════════════════════════════════════════════════ */

$carpetaImg = __DIR__ . '/../img/';
if (!is_dir($carpetaImg)) {
    mkdir($carpetaImg, 0755, true);
}

function subirImagenPerfil(string $campo, string $carpeta, string $prefijo): ?string {
    if (!isset($_FILES[$campo]) || $_FILES[$campo]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $archivo  = $_FILES[$campo];
    $ext      = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
    $mimeReal = mime_content_type($archivo['tmp_name']);

    if ($ext !== 'png' || $mimeReal !== 'image/png') {
        return null;
    }
    if ($archivo['size'] > 2 * 1024 * 1024) {
        return null;
    }

    $nombreFinal = $prefijo . '_' . uniqid() . '.png';
    $destino     = $carpeta . $nombreFinal;

    if (move_uploaded_file($archivo['tmp_name'], $destino)) {
        return '../img/' . $nombreFinal;
    }
    return null;
}

$nuevaFirmaUrl = subirImagenPerfil('firma', $carpetaImg, 'firma');
$nuevoLogoUrl  = subirImagenPerfil('logo',  $carpetaImg, 'logo');


/* ══════════════════════════════════════════════════════════
   3. OBTENER ID DEL HOSPITAL DEL MÉDICO
══════════════════════════════════════════════════════════ */

try {
    $stmtGet = $pdo->prepare("SELECT id_hospital FROM medicos WHERE id = ? LIMIT 1");
    $stmtGet->execute([$medicoId]);
    $medicoActual = $stmtGet->fetch();

    if (!$medicoActual) {
        echo json_encode(['ok' => false, 'mensaje' => 'Médico no encontrado.']);
        exit;
    }

    $idHospital = $medicoActual['id_hospital'];


/* ══════════════════════════════════════════════════════════
   4. ACTUALIZAR EN BD (transacción)
══════════════════════════════════════════════════════════ */

    $pdo->beginTransaction();

    /* ── 4a. Actualizar hospital ── */
    if ($nuevoLogoUrl) {
        /* Si subió nuevo logo, actualizar ruta */
        $stmtHosp = $pdo->prepare("
            UPDATE hospitales
            SET nombre        = ?,
                direccion     = ?,
                telefono_fijo = ?,
                logo_url      = ?
            WHERE id = ?
        ");
        $stmtHosp->execute([$hosp, $dir, $tel, $nuevoLogoUrl, $idHospital]);
    } else {
        /* Sin nuevo logo, mantener el existente */
        $stmtHosp = $pdo->prepare("
            UPDATE hospitales
            SET nombre        = ?,
                direccion     = ?,
                telefono_fijo = ?
            WHERE id = ?
        ");
        $stmtHosp->execute([$hosp, $dir, $tel, $idHospital]);
    }

    /* ── 4b. Actualizar médico ── */
    if ($nuevaPass && $nuevaFirmaUrl) {
        /* Cambió contraseña Y firma */
        $hash = password_hash($nuevaPass, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmtMed = $pdo->prepare("
            UPDATE medicos
            SET nombre_completo    = ?,
                numero_profesional = ?,
                especializacion    = ?,
                email              = ?,
                password_hash      = ?,
                firma_url          = ?
            WHERE id = ?
        ");
        $stmtMed->execute([$nombre, $numPro, $esp ?: null, $email, $hash, $nuevaFirmaUrl, $medicoId]);

    } elseif ($nuevaPass) {
        /* Solo cambió contraseña */
        $hash = password_hash($nuevaPass, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmtMed = $pdo->prepare("
            UPDATE medicos
            SET nombre_completo    = ?,
                numero_profesional = ?,
                especializacion    = ?,
                email              = ?,
                password_hash      = ?
            WHERE id = ?
        ");
        $stmtMed->execute([$nombre, $numPro, $esp ?: null, $email, $hash, $medicoId]);

    } elseif ($nuevaFirmaUrl) {
        /* Solo cambió firma */
        $stmtMed = $pdo->prepare("
            UPDATE medicos
            SET nombre_completo    = ?,
                numero_profesional = ?,
                especializacion    = ?,
                email              = ?,
                firma_url          = ?
            WHERE id = ?
        ");
        $stmtMed->execute([$nombre, $numPro, $esp ?: null, $email, $nuevaFirmaUrl, $medicoId]);

    } else {
        /* Solo datos de texto */
        $stmtMed = $pdo->prepare("
            UPDATE medicos
            SET nombre_completo    = ?,
                numero_profesional = ?,
                especializacion    = ?,
                email              = ?
            WHERE id = ?
        ");
        $stmtMed->execute([$nombre, $numPro, $esp ?: null, $email, $medicoId]);
    }

    $pdo->commit();

    /* ── 5. Actualizar datos en $_SESSION ── */
    $_SESSION['medico_nombre']          = $nombre;
    $_SESSION['medico_matricula']       = $numPro;
    $_SESSION['medico_especializacion'] = $esp;
    $_SESSION['medico_email']           = $email;
    $_SESSION['hospital_nombre']        = $hosp;
    $_SESSION['hospital_direccion']     = $dir;
    $_SESSION['hospital_telefono']      = $tel;

    if ($nuevaFirmaUrl) $_SESSION['medico_firma']  = $nuevaFirmaUrl;
    if ($nuevoLogoUrl)  $_SESSION['hospital_logo'] = $nuevoLogoUrl;

    echo json_encode(['ok' => true, 'mensaje' => 'Perfil actualizado correctamente.']);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('[MediForm] Error actualizando perfil: ' . $e->getMessage());

    if ($e->getCode() === '23000') {
        echo json_encode([
            'ok'      => false,
            'mensaje' => 'El correo electrónico ya está en uso por otra cuenta.'
        ]);
    } else {
        echo json_encode([
            'ok'      => false,
            'mensaje' => 'Error al guardar los cambios. Intenta de nuevo.'
        ]);
    }
}