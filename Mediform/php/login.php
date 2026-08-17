<?php
/* ============================================================
   login.php — Página de Login con autenticación BD
   MedicForm · TecnoEasy · Grupo 6
   ============================================================ */

session_start();

// Si ya hay sesión activa, ir directo al formulario
if (isset($_SESSION['medico_id'])) {
    header('Location: formulario.php');
    exit;
}

// ── Procesar login vía POST (llamado por fetch desde auth.js) ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    header('Content-Type: application/json');
    require_once __DIR__ . '/conexion.php';

    $email = trim($_POST['email']   ?? '');
    $pass  = trim($_POST['password'] ?? '');

    // Validación básica
    if (!$email || !$pass) {
        echo json_encode(['ok' => false, 'mensaje' => 'Por favor ingresa usuario y contraseña.']);
        exit;
    }

    try {
        // Buscar médico por email usando la vista v_perfil_medico
        // + password_hash desde la tabla medicos directamente
        $stmt = $pdo->prepare("
            SELECT
                m.id              AS medico_id,
                m.password_hash,
                m.activo,
                v.medico_nombre,
                v.medico_matricula,
                v.medico_especializacion,
                v.medico_email,
                v.medico_firma,
                v.hospital_nombre,
                v.hospital_direccion,
                v.hospital_telefono,
                v.hospital_logo
            FROM medicos m
            JOIN v_perfil_medico v ON v.medico_id = m.id
            WHERE m.email = ?
            LIMIT 1
        ");
        $stmt->execute([$email]);
        $medico = $stmt->fetch();

        // Verificar si existe y está activo
        if (!$medico) {
            echo json_encode(['ok' => false, 'mensaje' => 'Usuario o contraseña incorrectos.']);
            exit;
        }
        if (!$medico['activo']) {
            echo json_encode(['ok' => false, 'mensaje' => 'Esta cuenta está desactivada. Contacta al administrador.']);
            exit;
        }

        // Verificar contraseña con bcrypt
        if (!password_verify($pass, $medico['password_hash'])) {
            echo json_encode(['ok' => false, 'mensaje' => 'Usuario o contraseña incorrectos.']);
            exit;
        }

        // ── LOGIN EXITOSO ──

        // Guardar sesión PHP
        $_SESSION['medico_id']              = $medico['medico_id'];
        $_SESSION['medico_nombre']          = $medico['medico_nombre'];
        $_SESSION['medico_matricula']       = $medico['medico_matricula'];
        $_SESSION['medico_especializacion'] = $medico['medico_especializacion'];
        $_SESSION['medico_email']           = $medico['medico_email'];
        $_SESSION['medico_firma']           = $medico['medico_firma'];
        $_SESSION['hospital_nombre']        = $medico['hospital_nombre'];
        $_SESSION['hospital_direccion']     = $medico['hospital_direccion'];
        $_SESSION['hospital_telefono']      = $medico['hospital_telefono'];
        $_SESSION['hospital_logo']          = $medico['hospital_logo'];

        // Registrar sesión en tabla sesiones
        $token    = bin2hex(random_bytes(32)); // Token único de 64 chars
        $ip       = $_SERVER['REMOTE_ADDR'] ?? null;
        $stmtSes  = $pdo->prepare("
            INSERT INTO sesiones (id_medico, token, ip_origen, activa)
            VALUES (?, ?, ?, 1)
        ");
        $stmtSes->execute([$medico['medico_id'], $token, $ip]);

        // Guardar token en sesión por si se necesita después
        $_SESSION['token_sesion'] = $token;

        echo json_encode(['ok' => true, 'redirect' => 'formulario.php']);

    } catch (PDOException $e) {
        error_log('[MediForm] Error login: ' . $e->getMessage());
        echo json_encode(['ok' => false, 'mensaje' => 'Error del servidor. Intenta más tarde.']);
    }
    exit;
}

// ── Procesar registro de cuenta vía POST con action=registro ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'registro') {
    // Este bloque lo manejamos desde auth.js con fetch
    // Se deja preparado para cuando se implemente registro por PHP puro
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MedicForm — Login</title>
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/login.css">
</head>
<body>

<!-- ─── TOPBAR ─── -->
<header class="topbar">
  <a class="topbar-logo" href="#">
    <img src="../img/Homee.png" width="420" height="95" alt="Logo">
  </a>
</header>

<!-- ─── LOGIN PAGE ─── -->
<main class="login-page">
  <div class="login-card">

    <div class="login-avatar">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <circle cx="12" cy="8" r="4"/>
        <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
      </svg>
    </div>

    <h1 class="login-title">LOGIN</h1>

    <div class="field-group">
      <label class="field-label" for="login-user">Usuario</label>
      <input class="field-input" type="text" id="login-user"
             placeholder="Correo electrónico *"
             autocomplete="username">
    </div>

    <div class="field-group">
      <label class="field-label" for="login-pass">Contraseña</label>
      <input class="field-input" type="password" id="login-pass"
             placeholder="Contraseña *"
             autocomplete="current-password">
    </div>

    <div class="error-msg" id="login-error"></div>

    <button class="btn-primary" onclick="handleLogin()">Iniciar sesión</button>

    <p class="login-link">
      ¿No tienes una cuenta? <a href="#" onclick="openCrearCuenta(event)">Créala aquí</a>
    </p>

  </div>
</main>


<!-- ══════════════════════════════════════════════
     MODAL: CREAR CUENTA
══════════════════════════════════════════════ -->
<div class="modal-overlay hidden" id="modal-crear">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">CREAR CUENTA</span>
    </div>

    <div class="modal-body">

      <!-- DATOS DEL MÉDICO -->
      <div class="section-label">Datos del médico</div>
      <div class="form-grid">

        <div class="form-field">
          <label>Nombre completo <span class="req">*</span></label>
          <input type="text" id="reg-nombre" placeholder="Nombre completo">
        </div>

        <div class="form-field">
          <label>N° identificación profesional <span class="req">*</span></label>
          <input type="text" id="reg-num-pro" placeholder="N° profesional">
        </div>

        <div class="form-field">
          <label>Nombre de especialización <span class="req">*</span></label>
          <input type="text" id="reg-esp" placeholder="Especialidad médica">
        </div>

        <div class="form-field">
          <label>Contraseña <span class="req">*</span></label>
          <input type="password" id="reg-pass" placeholder="Contraseña segura">
        </div>

        <div class="form-field full">
          <label>Firma del médico (PNG sin fondo)</label>
          <div class="upload-box">
            <img class="upload-preview" id="prev-firma" src="" alt="Firma">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
              <polyline points="17 8 12 3 7 8"/>
              <line x1="12" y1="3" x2="12" y2="15"/>
            </svg>
            <div>Firma del médico</div>
            <input type="file" id="reg-firma-file" accept="image/png"
                   onchange="previewFile(this,'prev-firma')">
          </div>
        </div>

      </div>

      <!-- DATOS DEL HOSPITAL -->
      <div class="mt-20">
        <div class="section-label">Datos del hospital</div>
      </div>
      <div class="form-grid mt-8">

        <div class="form-field">
          <label>Nombre del hospital <span class="req">*</span></label>
          <input type="text" id="reg-hosp" placeholder="Nombre del hospital">
        </div>

        <div class="form-field">
          <label>Dirección del hospital <span class="req">*</span></label>
          <input type="text" id="reg-dir" placeholder="Dirección física">
        </div>

        <div class="form-field">
          <label>Correo electrónico del médico <span class="req">*</span></label>
          <input type="email" id="reg-email" placeholder="correo@hospital.com">
        </div>

        <div class="form-field">
          <label>Número fijo <span class="req">*</span></label>
          <input type="tel" id="reg-tel" placeholder="Número fijo">
        </div>

        <div class="form-field full">
          <label>Logo del hospital (PNG sin fondo)</label>
          <div class="upload-box">
            <img class="upload-preview" id="prev-logo" src="" alt="Logo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="3" y="3" width="18" height="18" rx="2"/>
              <circle cx="8.5" cy="8.5" r="1.5"/>
              <polyline points="21 15 16 10 5 21"/>
            </svg>
            <div>Logo del hospital</div>
            <input type="file" id="reg-logo-file" accept="image/png"
                   onchange="previewFile(this,'prev-logo')">
          </div>
        </div>

      </div>
    </div><!-- /modal-body -->

    <div class="modal-footer">
      <button class="btn-secondary" onclick="closeCrearCuenta()">Cancelar</button>
      <button class="btn-modal-ok" onclick="handleCrearCuenta()">Crear</button>
    </div>
  </div>
</div>


<!-- ─── SCRIPTS ─── -->
<script src="../js/storage.js"></script>
<script src="../js/auth.js"></script>

</body>
</html>