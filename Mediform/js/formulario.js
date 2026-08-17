/* ============================================================
   formulario.js — Navegación entre secciones y recolección
                   de datos del paciente
   MedicForm · TecnoEasy · Grupo 6
   ============================================================ */

let currentStep = 0;
const TOTAL_STEPS = 5;

/* ══════════════════════════════════════════════════════════
   INICIALIZACIÓN
══════════════════════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', () => {
  const saved = Storage.loadPaciente();
  if (saved) restorePatientFields(saved);
  goToStep(0);
  const form = document.getElementById('patient-form');
  if (form) {
    form.addEventListener('change', autoSave);
    form.addEventListener('input',  autoSave);
  }
});

function autoSave() {
  Storage.savePaciente(collectPatientData());
}

/* ══════════════════════════════════════════════════════════
   NAVEGACIÓN
══════════════════════════════════════════════════════════ */

function goToStep(n) {
  if (n < 0 || n >= TOTAL_STEPS) return;
  deactivateStep(currentStep);
  currentStep = n;
  activateStep(n);
  const content = document.querySelector('.form-content');
  if (content) content.scrollTop = 0;
}

function activateStep(n) {
  const card = document.getElementById('sec-' + n);
  const step = document.getElementById('step-' + n);
  if (card) card.classList.add('active');
  if (step) step.classList.add('active');
}

function deactivateStep(n) {
  const card = document.getElementById('sec-' + n);
  const step = document.getElementById('step-' + n);
  if (card) card.classList.remove('active');
  if (step) step.classList.remove('active');
}

/* ══════════════════════════════════════════════════════════
   IR A HISTORIA CLÍNICA
══════════════════════════════════════════════════════════ */

function goToHistoria() {
  const primerNombre   = document.getElementById('p-primer-nombre')?.value.trim();
  const primerApellido = document.getElementById('p-primer-apellido')?.value.trim();

  if (!primerNombre && !primerApellido) {
    alert('Por favor completa al menos el nombre y apellido del paciente antes de ir a la historia clínica.');
    goToStep(0);
    return;
  }

  Storage.savePaciente(collectPatientData());
  window.location.href = 'historia.php';
}

/* ══════════════════════════════════════════════════════════
   RECOLECCIÓN DE DATOS
══════════════════════════════════════════════════════════ */

function collectPatientData() {
  const f = id => {
    const el = document.getElementById(id);
    return el ? el.value.trim() : '';
  };

  return {
    primerNombre:     f('p-primer-nombre'),
    segundoNombre:    f('p-segundo-nombre'),
    primerApellido:   f('p-primer-apellido'),
    segundoApellido:  f('p-segundo-apellido'),
    tipoDoc:          f('p-tipo-doc'),
    numDoc:           f('p-num-doc'),
    edad:             f('p-edad'),
    sexo:             f('p-sexo'),
    motivoConsulta:   f('p-motivo'),
    enfermedadActual: f('p-enfermedad'),
    antPersonales:    f('p-ant-personales'),
    antFamiliares:    f('p-ant-familiares'),
    revSistema:       f('p-rev-sistema'),
    presionArterial:  f('v-pa'),
    frecCardiaca:     f('v-fc'),
    frecRespiratoria: f('v-fr'),
    temperatura:      f('v-temp'),
    saturacion:       f('v-sat'),
    glasgow:          f('v-glasgow'),
    peso:             f('v-peso'),
    talla:            f('v-talla'),
    efGeneral:        f('ef-general'),
    efCabeza:         f('ef-cabeza'),
    efAbdomen:        f('ef-abdomen'),
    efExtremidades:   f('ef-extremidades'),
    efPiel:           f('ef-piel'),
    efOjos:           f('ef-ojos'),
    efCardio:         f('ef-cardio'),
    parObservaciones: f('par-observaciones'),
    dxNombre:         f('dx-principal'),
    dxDetalles:       f('dx-detalles'),
    txNombre:         f('tx-nombre'),
    txDetalles:       f('tx-detalles'),
    medicamentos:     collectMedicamentos(),
    _timestamp:       new Date().toISOString()
  };
}

/* ══════════════════════════════════════════════════════════
   RESTAURAR CAMPOS
══════════════════════════════════════════════════════════ */

function restorePatientFields(data) {
  const pairs = {
    'p-primer-nombre':    data.primerNombre,
    'p-segundo-nombre':   data.segundoNombre,
    'p-primer-apellido':  data.primerApellido,
    'p-segundo-apellido': data.segundoApellido,
    'p-tipo-doc':         data.tipoDoc,
    'p-num-doc':          data.numDoc,
    'p-edad':             data.edad,
    'p-sexo':             data.sexo,
    'p-motivo':           data.motivoConsulta,
    'p-enfermedad':       data.enfermedadActual,
    'p-ant-personales':   data.antPersonales,
    'p-ant-familiares':   data.antFamiliares,
    'p-rev-sistema':      data.revSistema,
    'v-pa':               data.presionArterial,
    'v-fc':               data.frecCardiaca,
    'v-fr':               data.frecRespiratoria,
    'v-temp':             data.temperatura,
    'v-sat':              data.saturacion,
    'v-glasgow':          data.glasgow,
    'v-peso':             data.peso,
    'v-talla':            data.talla,
    'ef-general':         data.efGeneral,
    'ef-cabeza':          data.efCabeza,
    'ef-abdomen':         data.efAbdomen,
    'ef-extremidades':    data.efExtremidades,
    'ef-piel':            data.efPiel,
    'ef-ojos':            data.efOjos,
    'ef-cardio':          data.efCardio,
    'par-observaciones':  data.parObservaciones,
    'dx-principal':       data.dxNombre,
    'dx-detalles':        data.dxDetalles,
    'tx-nombre':          data.txNombre,
    'tx-detalles':        data.txDetalles
  };

  Object.entries(pairs).forEach(([id, val]) => {
    const el = document.getElementById(id);
    if (el && val) el.value = val;
  });

  /* ── Restaurar medicamentos dinámicos ── */
  const meds = data.medicamentos || [];
  if (meds.length === 0) return;

  const container = document.getElementById('medicamentos-container');
  if (!container) return;

  meds.forEach((med, i) => {
    if (i === 0) {
      /* El primer medicamento ya existe en el HTML, solo rellenar */
      const n = document.getElementById('med-0-nombre');
      const j = document.getElementById('med-0-justificacion');
      const d = document.getElementById('med-0-dosis');
      const p = document.getElementById('med-0-presentacion');
      if (n) n.value = med.nombre        || '';
      if (j) j.value = med.justificacion || '';
      if (d) d.value = med.dosis         || '';
      if (p) p.value = med.presentacion  || '';
    } else {
      /* Los demás hay que crearlos dinámicamente */
      const idx = medCount++;
      const div = document.createElement('div');
      div.classList.add('medicamento-item');
      div.id = 'med-' + idx;
      div.innerHTML = `
        <button class="btn-remove-med" type="button" onclick="eliminarMedicamento('med-${idx}')" title="Eliminar">✕</button>
        <div class="form-row">
          <div class="form-field">
            <input type="text" id="med-${idx}-nombre" placeholder="Nombre del medicamento" value="${med.nombre || ''}">
          </div>
          <div class="form-field">
            <input type="text" id="med-${idx}-justificacion" placeholder="Justificación de uso" value="${med.justificacion || ''}">
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <input type="text" id="med-${idx}-dosis" placeholder="Dosis (ej: 2 cada 8 horas)" value="${med.dosis || ''}">
          </div>
          <div class="form-field">
            <input type="text" id="med-${idx}-presentacion" placeholder="Presentación (ej: 500 mg)" value="${med.presentacion || ''}">
          </div>
        </div>
      `;
      container.appendChild(div);
    }
  });
}

/* ══════════════════════════════════════════════════════════
   MEDICAMENTOS DINÁMICOS
══════════════════════════════════════════════════════════ */

let medCount = 1;

function agregarMedicamento() {
  const container = document.getElementById('medicamentos-container');
  const idx = medCount++;
  const div = document.createElement('div');
  div.classList.add('medicamento-item');
  div.id = 'med-' + idx;
  div.innerHTML = `
    <button class="btn-remove-med" type="button" onclick="eliminarMedicamento('med-${idx}')" title="Eliminar">✕</button>
    <div class="form-row">
      <div class="form-field">
        <input type="text" id="med-${idx}-nombre" placeholder="Nombre del medicamento">
      </div>
      <div class="form-field">
        <input type="text" id="med-${idx}-justificacion" placeholder="Justificación de uso">
      </div>
    </div>
    <div class="form-row">
      <div class="form-field">
        <input type="text" id="med-${idx}-dosis" placeholder="Dosis (ej: 2 cada 8 horas)">
      </div>
      <div class="form-field">
        <input type="text" id="med-${idx}-presentacion" placeholder="Presentación (ej: 500 mg)">
      </div>
    </div>
  `;
  container.appendChild(div);
}

function eliminarMedicamento(id) {
  const el = document.getElementById(id);
  if (el) el.remove();
}

function collectMedicamentos() {
  const items = document.querySelectorAll('#medicamentos-container .medicamento-item');
  const meds = [];
  items.forEach(item => {
    const id = item.id.replace('med-', '');
    meds.push({
      nombre:        document.getElementById('med-' + id + '-nombre')?.value.trim()        || '',
      justificacion: document.getElementById('med-' + id + '-justificacion')?.value.trim() || '',
      dosis:         document.getElementById('med-' + id + '-dosis')?.value.trim()         || '',
      presentacion:  document.getElementById('med-' + id + '-presentacion')?.value.trim()  || ''
    });
  });
  return meds;
}