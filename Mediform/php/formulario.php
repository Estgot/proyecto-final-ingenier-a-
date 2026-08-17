<?php
/* ============================================================
   index.php — Formulario de Pacientes (página principal)
   MedicForm · TecnoEasy · Grupo 6
   ============================================================ */

session_start();

/* ─── Proteger ruta: si no hay sesión, redirigir al login ─── */
if (!isset($_SESSION['medico_id'])) {
    header('Location: login.php');
    exit;
}

/* ─── Datos del médico y hospital desde la sesión ─── */
$medicoNombre  = $_SESSION['medico_nombre']          ?? 'Médico';
$medicoFirma   = $_SESSION['medico_firma']           ?? null;
$hospitalNombre= $_SESSION['hospital_nombre']        ?? '';
$hospitalLogo  = $_SESSION['hospital_logo']          ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MedicForm — Formulario de Pacientes</title>
  <link rel="stylesheet" href="../css/global.css">
  <link rel="stylesheet" href="../css/formulario.css">
</head>
<body>

<!-- ════════════════════════════════════
     TOPBAR
════════════════════════════════════ -->
<header class="topbar">
  <a class="topbar-logo" href="#">
    <img src="../img/Homee.png" width="420" height="95" alt="Logo">
  </a>
  <div class="topbar-spacer"></div>
  <div class="topbar-actions">
    <button class="btn-top" onclick="openEditPerfil()">Editar perfil</button>
    <button class="btn-top danger" onclick="showConfirmLogout()">Cerrar sesión</button>
  </div>
</header>

<!-- ════════════════════════════════════
     BARRA SECUNDARIA
════════════════════════════════════ -->
<div class="subbar">
  <div class="subbar-left">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
      <polyline points="14 2 14 8 20 8"/>
    </svg>
    <span>FORMULARIO DE PACIENTES</span>
  </div>
  <div class="subbar-actions">
    <button class="btn-subbar primary" onclick="goToHistoria()">Ir a historia clínica</button>
    <button class="btn-subbar secondary" onclick="openConfirmNuevo()">Tomar nuevo paciente</button>
  </div>
</div>

<!-- ════════════════════════════════════
     LAYOUT PRINCIPAL
════════════════════════════════════ -->
<div class="form-layout">

  <!-- ── SIDEBAR ── -->
  <aside class="sidebar">
    <nav class="sidebar-nav">
      <div class="sidebar-step active" onclick="goToStep(0)" id="step-0">
        IDENTIFICACION Y ANAMNESIS
      </div>
      <div class="sidebar-step" onclick="goToStep(1)" id="step-1">
        SIGNOS VITALES
      </div>
      <div class="sidebar-step" onclick="goToStep(2)" id="step-2">
        EXAMEN FISICO
      </div>
      <div class="sidebar-step" onclick="goToStep(3)" id="step-3">
        RESULTADOS PARACLINICOS
      </div>
      <div class="sidebar-step" onclick="goToStep(4)" id="step-4">
        DIAGNOSTICO Y TRATAMIENTO
      </div>
    </nav>
  </aside>

  <!-- ── CONTENIDO DEL FORMULARIO ── -->
  <div class="form-content">
  <form id="patient-form">

    <!-- ══════════════════════════════
         SECCIÓN 1: Identificación y Anamnesis
    ══════════════════════════════ -->
    <div class="section-card active" id="sec-0">

      <div class="section-card-header">
        <span class="section-card-title">IDENTIFICACION Y ANAMNESIS</span>
      </div>

      <div class="section-card-body">

        <!-- Datos personales -->
        <div class="block-spacer">
          <div class="subsection-title">Datos personales del paciente</div>
          <div class="form-row">
            <div class="form-field">
              <input type="text" id="p-primer-nombre" placeholder="Primer nombre*">
            </div>
            <div class="form-field">
              <input type="text" id="p-segundo-nombre" placeholder="Segundo nombre*">
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <input type="text" id="p-primer-apellido" placeholder="Primer apellido*">
            </div>
            <div class="form-field">
              <input type="text" id="p-segundo-apellido" placeholder="Segundo apellido*">
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <select id="p-tipo-doc">
                <option value="">Tipo de documento</option>
                <option>Cédula de ciudadanía</option>
                <option>Tarjeta de identidad</option>
                <option>Pasaporte</option>
                <option>Cédula extranjería</option>
                <option>Registro civil</option>
              </select>
            </div>
            <div class="form-field">
              <input type="text" id="p-num-doc" placeholder="Numero de documento*">
            </div>
          </div>
          <div class="form-row">
            <div class="form-field">
              <select id="p-sexo">
                <option value="">Sexo</option>
                <option>Masculino</option>
                <option>Femenino</option>
              </select>
            </div>
            <div class="form-field">
              <input type="number" id="p-edad" placeholder="Edad*">
            </div>
          </div>
        </div>

        <!-- Motivos de la consulta -->
        <div class="block-spacer">
          <div class="subsection-title">Motivos de la consulta</div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="p-motivo" placeholder="Motivos de la consulta*"></textarea>
            </div>
          </div>
        </div>

        <!-- Enfermedad actual -->
        <div class="block-spacer">
          <div class="subsection-title">Enfermedad actual</div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="p-enfermedad" placeholder="Enfermedad actual*"></textarea>
            </div>
          </div>
        </div>

        <!-- Antecedentes -->
        <div class="block-spacer">
          <div class="subsection-title">Antecedentes y revision por el sistema</div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="p-ant-personales" placeholder="Antecedentes personales*"></textarea>
            </div>
          </div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="p-ant-familiares" placeholder="Antecedentes familiares*"></textarea>
            </div>
          </div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="p-rev-sistema" placeholder="Revision por sistema*"></textarea>
            </div>
          </div>
        </div>

      </div><!-- /section-card-body -->

      <div class="section-footer">
        <span></span>
        <button class="btn-nav next" onclick="goToStep(1)" type="button">
          Siguiente
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
        </button>
      </div>
    </div>


    <!-- ══════════════════════════════
         SECCIÓN 2: Signos Vitales
    ══════════════════════════════ -->
    <div class="section-card" id="sec-1">

      <div class="section-card-header">
        <span class="section-card-title">SIGNOS VITALES</span>
      </div>

      <div class="section-card-body">
        <div class="block-spacer">
          <div class="subsection-title">Mediciones</div>
          <div class="vitals-grid">
            <div class="vital-card">
              <div class="vital-label">Presión arterial</div>
              <input class="vital-input" type="text" id="v-pa" placeholder="120/80">
              <div class="vital-unit">mmHg</div>
            </div>
            <div class="vital-card">
              <div class="vital-label">Frecuencia cardíaca</div>
              <input class="vital-input" type="number" id="v-fc" placeholder="72">
              <div class="vital-unit">lpm</div>
            </div>
            <div class="vital-card">
              <div class="vital-label">Frecuencia respiratoria</div>
              <input class="vital-input" type="number" id="v-fr" placeholder="16">
              <div class="vital-unit">rpm</div>
            </div>
            <div class="vital-card">
              <div class="vital-label">Temperatura</div>
              <input class="vital-input" type="number" step="0.1" id="v-temp" placeholder="36.5">
              <div class="vital-unit">°C</div>
            </div>
            <div class="vital-card">
              <div class="vital-label">Saturación O₂</div>
              <input class="vital-input" type="number" id="v-sat" placeholder="98">
              <div class="vital-unit">%</div>
            </div>
            <div class="vital-card">
              <div class="vital-label">Peso</div>
              <input class="vital-input" type="number" step="0.1" id="v-peso" placeholder="70">
              <div class="vital-unit">kg</div>
            </div>
            <div class="vital-card">
              <div class="vital-label">Altura</div>
              <input class="vital-input" type="number" step="0.1" id="v-talla" placeholder="170">
              <div class="vital-unit">cm</div>
            </div>
          </div>
        </div>
      </div>

      <div class="section-footer">
        <button class="btn-nav prev" onclick="goToStep(0)" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
          Anterior
        </button>
        <button class="btn-nav next" onclick="goToStep(2)" type="button">
          Siguiente
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
        </button>
      </div>
    </div>


    <!-- ══════════════════════════════
         SECCIÓN 3: Examen Físico
    ══════════════════════════════ -->
    <div class="section-card" id="sec-2">

      <div class="section-card-header">
        <span class="section-card-title">EXAMEN FISICO</span>
      </div>

      <div class="section-card-body">

        <div class="block-spacer">
          <div class="subsection-title">General</div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="ef-general" placeholder="Notas generales"></textarea>
            </div>
          </div>
        </div>

        <div class="block-spacer">
          <div class="subsection-title">Cabeza y cuello</div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="ef-cabeza" placeholder="Notas sobre la cabeza y el cuello"></textarea>
            </div>
          </div>
        </div>

        <div class="block-spacer">
          <div class="subsection-title">Abdomen</div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="ef-abdomen" placeholder="Notas sobre el abdomen"></textarea>
            </div>
          </div>
        </div>

        <div class="block-spacer">
          <div class="subsection-title">Extremidades</div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="ef-extremidades" placeholder="Notas sobre las extremidades como piernas, pies, brazos o manos"></textarea>
            </div>
          </div>
        </div>

        <div class="block-spacer">
          <div class="subsection-title">Piel y anexos</div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="ef-piel" placeholder="Notas sobre la piel o los anexos como piel o uñas"></textarea>
            </div>
          </div>
        </div>

        <div class="block-spacer">
          <div class="subsection-title">Ojos, nariz, boca y oídos</div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="ef-ojos" placeholder="Notas sobre los ojos, nariz, boca y oídos"></textarea>
            </div>
          </div>
        </div>

        <div class="block-spacer">
          <div class="subsection-title">Cardiopulmonar</div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="ef-cardio" placeholder="Notas sobre cardiopulmonar"></textarea>
            </div>
          </div>
        </div>

      </div>

      <div class="section-footer">
        <button class="btn-nav prev" onclick="goToStep(1)" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
          Anterior
        </button>
        <button class="btn-nav next" onclick="goToStep(3)" type="button">
          Siguiente
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
        </button>
      </div>
    </div>


    <!-- ══════════════════════════════
         SECCIÓN 4: Resultados Paraclínicos
    ══════════════════════════════ -->
    <div class="section-card" id="sec-3">

      <div class="section-card-header">
        <span class="section-card-title">RESULTADOS PARACLINICOS</span>
      </div>

      <div class="section-card-body">
        <div class="block-spacer">
          <div class="subsection-title">Observaciones de los resultados paraclínicos</div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="par-observaciones" placeholder="Observaciones" style="min-height:140px"></textarea>
            </div>
          </div>
        </div>
      </div>

      <div class="section-footer">
        <button class="btn-nav prev" onclick="goToStep(2)" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
          Anterior
        </button>
        <button class="btn-nav next" onclick="goToStep(4)" type="button">
          Siguiente
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
        </button>
      </div>
    </div>


    <!-- ══════════════════════════════
         SECCIÓN 5: Diagnóstico y Tratamiento
    ══════════════════════════════ -->
    <div class="section-card" id="sec-4">

      <div class="section-card-header">
        <span class="section-card-title">DIAGNOSTICO Y TRATAMIENTO</span>
      </div>

      <div class="section-card-body">

        <!-- Diagnóstico final -->
        <div class="block-spacer">
          <div class="subsection-title">Diagnóstico final</div>
          <div class="form-row single">
            <div class="form-field">
              <input type="text" id="dx-principal" placeholder="Nombre del diagnóstico*">
            </div>
          </div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="dx-detalles" placeholder="Detalles del diagnóstico"></textarea>
            </div>
          </div>
        </div>

        <!-- Tratamiento asociado -->
        <div class="block-spacer">
          <div class="subsection-title">Tratamiento asociado</div>
          <div class="form-row single">
            <div class="form-field">
              <input type="text" id="tx-nombre" placeholder="Nombre del tratamiento">
            </div>
          </div>
          <div class="form-row single">
            <div class="form-field">
              <textarea id="tx-detalles" placeholder="Detalles del tratamiento"></textarea>
            </div>
          </div>
        </div>

        <!-- Medicamentos recetados -->
        <div class="block-spacer">
          <div class="subsection-title">Medicamentos recetados</div>
          <div id="medicamentos-container">
            <!-- Medicamento 1 (inicial) -->
            <div class="medicamento-item" id="med-0">
              <div class="form-row">
                <div class="form-field">
                  <input type="text" id="med-0-nombre" placeholder="Nombre del medicamento">
                </div>
                <div class="form-field">
                  <input type="text" id="med-0-justificacion" placeholder="Justificación de uso">
                </div>
              </div>
              <div class="form-row">
                <div class="form-field">
                  <input type="text" id="med-0-dosis" placeholder="Dosis (ej: 2 cada 8 horas)">
                </div>
                <div class="form-field">
                  <input type="text" id="med-0-presentacion" placeholder="Presentación (ej: 500 mg)">
                </div>
              </div>
            </div>
          </div>
          <button class="btn-agregar-med" type="button" onclick="agregarMedicamento()" style="background:var(--navy);color:#fff;border:none;padding:9px 18px;border-radius:8px;font-weight:600;cursor:pointer;font-size:0.84rem;box-shadow:0 2px 8px rgba(0,27,61,0.2);">
            + Agregar otro medicamento
          </button>
        </div>

      </div>

      <div class="section-footer">
        <button class="btn-nav prev" onclick="goToStep(3)" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
          Anterior
        </button>
        <button class="btn-nav success" onclick="goToHistoria()" type="button">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
          Ir a Historia Clínica
        </button>
      </div>
    </div>

  </form>
  </div><!-- /form-content -->
</div><!-- /form-layout -->


<!-- ════════════════════════════════════
     MODAL: EDITAR PERFIL
════════════════════════════════════ -->
<div class="modal-overlay hidden" id="modal-perfil">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">EDITAR PERFIL</span>
    </div>
    <div class="modal-body">

      <div class="section-label">Datos del médico</div>
      <div class="form-grid">
        <div class="form-field">
          <label>Nombre completo</label>
          <input type="text" id="edit-nombre" placeholder="Nombre completo"
                 value="<?= htmlspecialchars($medicoNombre) ?>">
        </div>
        <div class="form-field">
          <label>N° identificación profesional</label>
          <input type="text" id="edit-num-pro" placeholder="N° profesional"
                 value="<?= htmlspecialchars($_SESSION['medico_matricula'] ?? '') ?>">
        </div>
        <div class="form-field">
          <label>Especialización</label>
          <input type="text" id="edit-esp" placeholder="Especialidad médica"
                 value="<?= htmlspecialchars($_SESSION['medico_especializacion'] ?? '') ?>">
        </div>
        <div class="form-field">
          <label>Nueva contraseña</label>
          <input type="password" id="edit-pass" placeholder="Dejar en blanco para no cambiar">
        </div>
        <div class="form-field full">
          <label>Firma digital (PNG sin fondo)</label>
          <div class="upload-box">
            <?php if ($medicoFirma): ?>
              <img class="upload-preview" id="edit-prev-firma"
                   src="<?= htmlspecialchars($medicoFirma) ?>"
                   style="display:block" alt="Firma actual">
            <?php else: ?>
              <img class="upload-preview" id="edit-prev-firma" src="" alt="Firma">
            <?php endif; ?>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
              <polyline points="17 8 12 3 7 8"/>
              <line x1="12" y1="3" x2="12" y2="15"/>
            </svg>
            <div>Cambiar firma</div>
            <input type="file" id="edit-firma-file" accept="image/png"
                   onchange="previewFile(this,'edit-prev-firma')">
          </div>
        </div>
      </div>

      <div class="mt-20">
        <div class="section-label">Datos del hospital</div>
      </div>
      <div class="form-grid mt-8">
        <div class="form-field">
          <label>Nombre del hospital</label>
          <input type="text" id="edit-hosp" placeholder="Nombre del hospital"
                 value="<?= htmlspecialchars($hospitalNombre) ?>">
        </div>
        <div class="form-field">
          <label>Dirección</label>
          <input type="text" id="edit-dir" placeholder="Dirección"
                 value="<?= htmlspecialchars($_SESSION['hospital_direccion'] ?? '') ?>">
        </div>
        <div class="form-field">
          <label>Correo electrónico</label>
          <input type="email" id="edit-email" placeholder="correo@hospital.com"
                 value="<?= htmlspecialchars($_SESSION['medico_email'] ?? '') ?>">
        </div>
        <div class="form-field">
          <label>Número fijo</label>
          <input type="tel" id="edit-tel" placeholder="Número fijo"
                 value="<?= htmlspecialchars($_SESSION['hospital_telefono'] ?? '') ?>">
        </div>
        <div class="form-field full">
          <label>Logo del hospital (PNG sin fondo)</label>
          <div class="upload-box">
            <?php if ($hospitalLogo): ?>
              <img class="upload-preview" id="edit-prev-logo"
                   src="<?= htmlspecialchars($hospitalLogo) ?>"
                   style="display:block" alt="Logo actual">
            <?php else: ?>
              <img class="upload-preview" id="edit-prev-logo" src="" alt="Logo">
            <?php endif; ?>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <rect x="3" y="3" width="18" height="18" rx="2"/>
              <circle cx="8.5" cy="8.5" r="1.5"/>
              <polyline points="21 15 16 10 5 21"/>
            </svg>
            <div>Cambiar logo</div>
            <input type="file" id="edit-logo-file" accept="image/png"
                   onchange="previewFile(this,'edit-prev-logo')">
          </div>
        </div>
      </div>

    </div>
    <div class="modal-footer">
      <button class="btn-secondary" onclick="closePerfil()">Cancelar</button>
      <button class="btn-modal-ok" onclick="savePerfil()">Guardar cambios</button>
    </div>
  </div>
</div>
════════════════════════════════════ -->
<div class="modal-overlay hidden" id="modal-confirm-nuevo">
  <div class="modal confirm-modal">
    <div class="modal-header">
      <span class="modal-title">Advertencia</span>
    </div>
    <div class="confirm-body">
      <div class="confirm-icon">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 2L2.5 20.5H21.5L12 2Z" fill="#f59e0b" stroke="#b45309" stroke-width="1.5" stroke-linejoin="round"/>
          <line x1="12" y1="9" x2="12" y2="14" stroke="#7c2d12" stroke-width="2" stroke-linecap="round"/>
          <circle cx="12" cy="17" r="1" fill="#7c2d12"/>
        </svg>
      </div>
      <div class="confirm-title">¿Tomar nuevo paciente?</div>
      <p class="confirm-desc">Se eliminarán <strong>todos los datos del paciente actual</strong>. Esta acción no se puede deshacer.</p>
    </div>
    <div class="confirm-footer">
      <button class="btn-confirm-no" onclick="closeConfirmNuevo()">No</button>
      <button class="btn-confirm-yes" onclick="confirmarNuevoPaciente()">Sí, nuevo paciente</button>
    </div>
  </div>
</div>


<!-- ════════════════════════════════════
     MODAL: CONFIRMAR CERRAR SESIÓN
════════════════════════════════════ -->
<div class="modal-overlay hidden" id="modal-confirm-logout">
  <div class="modal confirm-modal">
    <div class="modal-header">
      <span class="modal-title">Cerrar sesión</span>
    </div>
    <div class="confirm-body">
      <div class="confirm-icon">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12 2L2.5 20.5H21.5L12 2Z" fill="#f59e0b" stroke="#b45309" stroke-width="1.5" stroke-linejoin="round"/>
          <line x1="12" y1="9" x2="12" y2="14" stroke="#7c2d12" stroke-width="2" stroke-linecap="round"/>
          <circle cx="12" cy="17" r="1" fill="#7c2d12"/>
        </svg>
      </div>
      <div class="confirm-title">¿Cerrar sesión?</div>
      <p class="confirm-desc">Los datos del paciente actual se perderán. Los datos de tu perfil se conservarán.</p>
    </div>
    <div class="confirm-footer">
      <button class="btn-confirm-no" onclick="closeConfirmLogout()">No</button>
      <button class="btn-confirm-yes" onclick="handleLogout()">Cerrar sesión</button>
    </div>
  </div>
</div>


<!-- ─── SCRIPTS ─── -->
<script src="../js/storage.js"></script>
<script src="../js/auth.js"></script>
<script src="../js/formulario.js"></script>

<script>
/* Función de navegación a historia — definida inline por seguridad */
function goToHistoria() {
  // Validar campos obligatorios de todas las secciones
  const obligatorios = [
    { id: 'p-primer-nombre',   label: 'Primer nombre',      sec: 0 },
    { id: 'p-primer-apellido', label: 'Primer apellido',    sec: 0 },
    { id: 'p-tipo-doc',        label: 'Tipo de documento',  sec: 0 },
    { id: 'p-num-doc',         label: 'Número de documento',sec: 0 },
    { id: 'p-edad',            label: 'Edad',               sec: 0 },
    { id: 'p-sexo',            label: 'Sexo',               sec: 0 },
    { id: 'p-motivo',          label: 'Motivo de consulta', sec: 0 },
    { id: 'p-enfermedad',      label: 'Enfermedad actual',  sec: 0 },
    { id: 'p-ant-personales',  label: 'Antecedentes personales', sec: 0 },
    { id: 'p-ant-familiares',  label: 'Antecedentes familiares', sec: 0 },
    { id: 'p-rev-sistema',     label: 'Revisión por sistema', sec: 0 },
    { id: 'dx-principal',      label: 'Diagnóstico final',  sec: 4 },
    { id: 'tx-nombre',         label: 'Nombre del tratamiento', sec: 4 },
  ];

  for (const campo of obligatorios) {
    const el = document.getElementById(campo.id);
    if (!el || !el.value.trim()) {
      alert(`Por favor completa el campo "${campo.label}" antes de ir a la historia clínica.`);
      if (typeof goToStep === 'function') goToStep(campo.sec);
      if (el) el.focus();
      return;
    }
  }

  // Guardar datos en sessionStorage antes de navegar
  if (typeof collectPatientData === 'function' && typeof Storage !== 'undefined') {
    Storage.savePaciente(collectPatientData());
  }

  window.location.href = 'historia.php';
}
</script>

</body>
</html>