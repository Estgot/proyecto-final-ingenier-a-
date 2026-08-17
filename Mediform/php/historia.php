<?php
/* ============================================================
   historia.php — Historia Clínica
   MedicForm · TecnoEasy · Grupo 6
   ============================================================ */

session_start();

if (!isset($_SESSION['medico_id'])) {
    header('Location: login.php');
    exit;
}

/* ─── Datos del médico y hospital desde sesión ─── */
$medicoNombre   = $_SESSION['medico_nombre']          ?? '';
$medicoMatricula= $_SESSION['medico_matricula']       ?? '';
$medicoEsp      = $_SESSION['medico_especializacion'] ?? '';
$medicoFirma    = $_SESSION['medico_firma']           ?? null;
$hospitalNombre = $_SESSION['hospital_nombre']        ?? '';
$hospitalDir    = $_SESSION['hospital_direccion']     ?? '';
$hospitalTel    = $_SESSION['hospital_telefono']      ?? '';
$hospitalEmail  = $_SESSION['medico_email']           ?? '';
$hospitalLogo   = $_SESSION['hospital_logo']          ?? null;

/* ─── Fecha de generación ─── */
$fechaGen = date('d/m/Y');

/* ─── Datos del paciente desde sessionStorage (llegaron por JS) ─── */
/* Los datos se pasan desde formulario.php via URL params o sessionStorage */
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MedicForm — Historia Clínica</title>
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/historia.css">
</head>
<body>

<!-- ════════════════════════════════════
     TOPBAR
════════════════════════════════════ -->
<header class="topbar">
  <a class="topbar-logo" href="#">
    <img src="../img/Homee.png" width="350" height="80" alt="Logo">
  </a>
  <div class="topbar-spacer"></div>
  <div class="topbar-actions">
    <button class="btn-top" onclick="window.location.href='formulario.php'">
      Ir a formulario del paciente
    </button>
  </div>
</header>

<!-- ════════════════════════════════════
     LAYOUT
════════════════════════════════════ -->
<div class="historia-page">

  <!-- Título -->
  <div class="historia-titulo">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
      <polyline points="14 2 14 8 20 8"/>
      <line x1="16" y1="13" x2="8" y2="13"/>
      <line x1="16" y1="17" x2="8" y2="17"/>
    </svg>
    <span>HISTORIA CLINICA</span>
  </div>

  <!-- Botones de descarga -->
  <div class="historia-btns-descarga">
    <button class="btn-descarga pdf" onclick="descargarPDF()">Descargar en PDF</button>
    <button class="btn-descarga word" onclick="descargarWord()">Descargar en Word</button>
  </div>

  <!-- ════════════════════════════════════
       DOCUMENTO
  ════════════════════════════════════ -->
  <div class="historia-doc" id="historia-doc">

    <!-- ENCABEZADO HOSPITAL -->
    <div class="hc-encabezado">
      <div class="hc-enc-logo">
        <?php if ($hospitalLogo): ?>
          <img src="<?= htmlspecialchars($hospitalLogo) ?>" alt="Logo hospital">
        <?php else: ?>
          <div class="hc-enc-logo-placeholder">LOGO DEL HOSPITAL</div>
        <?php endif; ?>
      </div>
      <div class="hc-enc-info">
        <div class="hc-enc-nombre"><?= htmlspecialchars($hospitalNombre) ?: 'Hospital xxxxxxxxxx' ?></div>
        <div class="hc-enc-meta"><?= htmlspecialchars($hospitalDir) ?: 'Cr 00x calle 00x #000' ?></div>
        <div class="hc-enc-meta"><?= htmlspecialchars($hospitalEmail) ?: 'xxxxxxxxxxxx@gmail.com' ?></div>
        <div class="hc-enc-meta"><?= htmlspecialchars($hospitalTel) ?: '01-0000000000000' ?></div>
      </div>
      <div class="hc-enc-fecha">
        <div class="hc-enc-fecha-label">Fecha de generacion</div>
        <div class="hc-enc-fecha-val"><?= $fechaGen ?></div>
      </div>
    </div>

    <div class="hc-divider"></div>

    <!-- DATOS DEL PACIENTE Y MÉDICO -->
    <div class="hc-dos-col">
      <div class="hc-col">
        <div class="hc-seccion-titulo">DATOS DEL PACIENTE</div>
        <div class="hc-line" id="hc-tipo-doc">Tipo de documento: </div>
        <div class="hc-line" id="hc-cedula">Cedula: </div>
        <div class="hc-line" id="hc-nombre-pac">Nombre: </div>
        <div class="hc-line" id="hc-sexo">Sexo: </div>
        <div class="hc-line" id="hc-edad">Edad: </div>
      </div>
      <div class="hc-col hc-col-border">
        <div class="hc-seccion-titulo">DATOS DEL MEDICO</div>
        <div class="hc-line">Numero profesional: <?= htmlspecialchars($medicoMatricula) ?></div>
        <div class="hc-line">Nombre: <?= htmlspecialchars($medicoNombre) ?></div>
        <div class="hc-line">Especializacion: <?= htmlspecialchars($medicoEsp) ?></div>
      </div>
    </div>

    <div class="hc-divider"></div>

    <!-- SIGNOS VITALES -->
    <div class="hc-seccion-titulo center">SIGNOS VITALES</div>
    <div class="hc-dos-col hc-vitales-grid">
      <div class="hc-col">
        <div class="hc-line" id="hc-pa">Presion arterial: </div>
        <div class="hc-line" id="hc-fc">Frecuencia cardiaca: </div>
        <div class="hc-line" id="hc-fr">Frecuencia respiratoria: </div>
        <div class="hc-line" id="hc-temp">Temperatura corporal: </div>
      </div>
      <div class="hc-col">
        <div class="hc-line" id="hc-talla">Altura: </div>
        <div class="hc-line" id="hc-peso">Peso: </div>
        <div class="hc-line" id="hc-sat">Saturacion de oxigeno: </div>
      </div>
    </div>

    <div class="hc-divider"></div>

    <!-- ANAMNESIS -->
    <div class="hc-parrafo">
      <span class="hc-bold">MOTIVO DE LA CONSULTA:</span>
      <span id="hc-motivo"> —</span>
    </div>
    <div class="hc-parrafo">
      <span class="hc-bold">ENFERMEDAD ACTUAL:</span>
      <span id="hc-enfermedad"> —</span>
    </div>
    <div class="hc-parrafo">
      <span class="hc-bold">ANTECEDENTES PERSONALES:</span>
      <span id="hc-ant-personales"> —</span>
    </div>
    <div class="hc-parrafo">
      <span class="hc-bold">ANTECEDENTES FAMILIARES:</span>
      <span id="hc-ant-familiares"> —</span>
    </div>
    <div class="hc-parrafo">
      <span class="hc-bold">REVISION POR SISTEMA:</span>
      <span id="hc-rev-sistema"> —</span>
    </div>

    <div class="hc-divider"></div>

    <!-- EXAMEN FÍSICO -->
    <div class="hc-seccion-titulo center">NOTAS DE EXAMENES FISICOS</div>
    <div class="hc-parrafo"><span class="hc-bold">GENERAL:</span> <span id="hc-ef-general">No se encontro algo que reportar.</span></div>
    <div class="hc-parrafo"><span class="hc-bold">CABEZA Y CUELLO:</span> <span id="hc-ef-cabeza">No se encontro algo que reportar.</span></div>
    <div class="hc-parrafo"><span class="hc-bold">ABDOMEN:</span> <span id="hc-ef-abdomen">No se encontro algo que reportar.</span></div>
    <div class="hc-parrafo"><span class="hc-bold">EXTREMIDADES:</span> <span id="hc-ef-extremidades">No se encontro algo que reportar.</span></div>
    <div class="hc-parrafo"><span class="hc-bold">PIEL Y ANEXOS:</span> <span id="hc-ef-piel">No se encontro algo que reportar.</span></div>
    <div class="hc-parrafo"><span class="hc-bold">OJOS, NARIZ, BOCA Y OIDOS:</span> <span id="hc-ef-ojos">No se encontro algo que reportar.</span></div>
    <div class="hc-parrafo"><span class="hc-bold">CARDIOPULMONAR:</span> <span id="hc-ef-cardio">No se encontro algo que reportar.</span></div>

    <div class="hc-divider"></div>

    <!-- PARACLÍNICOS -->
    <div class="hc-parrafo">
      <span class="hc-bold">OBSERVACIONES DE LOS RESULTADOS PARACLINICOS:</span>
      <span id="hc-par-obs"> No se encontro algo que reportar.</span>
    </div>

    <div class="hc-divider"></div>

    <!-- DIAGNÓSTICO -->
    <div class="hc-seccion-titulo center">DIAGNOSTICO FINAL</div>
    <div class="hc-parrafo">Nombre del diagnostico: <span id="hc-dx-nombre">—</span></div>
    <div class="hc-parrafo">Detalles: <span id="hc-dx-detalles">—</span></div>

    <div class="hc-divider"></div>

    <!-- TRATAMIENTO -->
    <div class="hc-seccion-titulo center">TRATAMIENTO RECOMENDADO</div>
    <div class="hc-parrafo">Nombre del tratamiento: <span id="hc-tx-nombre">—</span></div>
    <div class="hc-parrafo">Detalles: <span id="hc-tx-detalles">—</span></div>

    <div class="hc-divider"></div>

    <!-- MEDICAMENTOS -->
    <div class="hc-seccion-titulo center">MEDICAMENTOS RECETADOS</div>
    <div id="hc-medicamentos">
      <!-- Se rellena dinámicamente desde JS -->
    </div>

    <div class="hc-divider"></div>

    <!-- FIRMA -->
    <div class="hc-firma-block">
      <?php if ($medicoFirma): ?>
        <img class="hc-firma-img" src="<?= htmlspecialchars($medicoFirma) ?>" alt="Firma digital">
      <?php else: ?>
        <div class="hc-firma-placeholder">FIRMA DIGITAL DEL MEDICO</div>
      <?php endif; ?>
      <div class="hc-firma-linea"></div>
      <div class="hc-firma-titulo">FIRMA</div>
      <div class="hc-firma-nombre">[<?= htmlspecialchars($medicoNombre) ?>]</div>
    </div>

  </div><!-- /historia-doc -->
</div><!-- /historia-page -->


<!-- ─── SCRIPTS ─── -->
<script src="../js/storage.js"></script>
<script src="../js/historia.js"></script>
<script src="../js/exportar.js"></script>

</body>
</html>