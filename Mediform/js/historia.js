/* ============================================================
   historia.js — Rellena la historia clínica con datos
                 del paciente guardados en sessionStorage
   MedicForm · TecnoEasy · Grupo 6

   Depende de: storage.js
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {
  const pac = Storage.loadPaciente();

  if (!pac) {
    console.warn('[MediForm] No hay datos de paciente en sesión.');
    return;
  }

  /* ── Helper: poner texto o valor por defecto ── */
  function set(id, valor, defecto = '—') {
    const el = document.getElementById(id);
    if (el) el.textContent = valor && valor.trim() ? valor.trim() : defecto;
  }

  /* ══════════════════════════════════════
     DATOS DEL PACIENTE
  ══════════════════════════════════════ */
  const nombreCompleto = [
    pac.primerNombre,
    pac.segundoNombre,
    pac.primerApellido,
    pac.segundoApellido
  ].filter(Boolean).join(' ');

  set('hc-tipo-doc',     'Tipo de documento: ' + (pac.tipoDoc || '—'));
  set('hc-cedula',       'Cedula: '             + (pac.numDoc  || '—'));
  set('hc-nombre-pac',   'Nombre: '             + (nombreCompleto || '—'));
  set('hc-sexo',         'Sexo: '               + (pac.sexo    || '—'));
  set('hc-edad',         'Edad: '               + (pac.edad    || '—'));

  /* ══════════════════════════════════════
     SIGNOS VITALES
  ══════════════════════════════════════ */
  set('hc-pa',    'Presion arterial: '       + (pac.presionArterial   || '—') + ' mmHg');
  set('hc-fc',    'Frecuencia cardiaca: '    + (pac.frecCardiaca      || '—') + ' LPM');
  set('hc-fr',    'Frecuencia respiratoria: '+ (pac.frecRespiratoria  || '—') + ' RPM');
  set('hc-temp',  'Temperatura corporal: '   + (pac.temperatura       || '—') + ' C°');
  set('hc-talla', 'Altura: '                 + (pac.talla             || '—') + ' cm');
  set('hc-peso',  'Peso: '                   + (pac.peso              || '—') + ' kg');
  set('hc-sat',   'Saturacion de oxigeno: '  + (pac.saturacion        || '—') + ' %');

  /* ══════════════════════════════════════
     ANAMNESIS
  ══════════════════════════════════════ */
  set('hc-motivo',        pac.motivoConsulta,  'No registrado.');
  set('hc-enfermedad',    pac.enfermedadActual,'No registrado.');
  set('hc-ant-personales',pac.antPersonales,   'Ninguno.');
  set('hc-ant-familiares',pac.antFamiliares,   'Ninguno.');
  set('hc-rev-sistema',   pac.revSistema,      'No registrado.');

  /* ══════════════════════════════════════
     EXAMEN FÍSICO
  ══════════════════════════════════════ */
  set('hc-ef-general',      pac.efGeneral,      'No se encontro algo que reportar.');
  set('hc-ef-cabeza',       pac.efCabeza,       'No se encontro algo que reportar.');
  set('hc-ef-abdomen',      pac.efAbdomen,      'No se encontro algo que reportar.');
  set('hc-ef-extremidades', pac.efExtremidades, 'No se encontro algo que reportar.');
  set('hc-ef-piel',         pac.efPiel,         'No se encontro algo que reportar.');
  set('hc-ef-ojos',         pac.efOjos,         'No se encontro algo que reportar.');
  set('hc-ef-cardio',       pac.efCardio,       'No se encontro algo que reportar.');

  /* ══════════════════════════════════════
     PARACLÍNICOS
  ══════════════════════════════════════ */
  set('hc-par-obs', pac.parObservaciones, 'No se encontro algo que reportar.');

  /* ══════════════════════════════════════
     DIAGNÓSTICO Y TRATAMIENTO
  ══════════════════════════════════════ */
  set('hc-dx-nombre',   pac.dxNombre,   '—');
  set('hc-dx-detalles', pac.dxDetalles, '—');
  set('hc-tx-nombre',   pac.txNombre,   '—');
  set('hc-tx-detalles', pac.txDetalles, '—');

  /* ══════════════════════════════════════
     MEDICAMENTOS
  ══════════════════════════════════════ */
  const container = document.getElementById('hc-medicamentos');
  const meds = pac.medicamentos || [];

  if (meds.length === 0 || meds.every(m => !m.nombre)) {
    container.innerHTML = '<p style="font-size:0.85rem;color:var(--text-mid);padding-left:10px">No se recetaron medicamentos.</p>';
  } else {
    container.innerHTML = meds
      .filter(m => m.nombre)
      .map((m, i) => `
        <div class="hc-med-item">
          <div class="hc-med-titulo">MEDICAMENTO ${i + 1}</div>
          <div class="hc-med-linea">Nombre del medicamento: ${m.nombre || '—'}.</div>
          <div class="hc-med-linea">Dosis: ${m.dosis || '—'}.</div>
          <div class="hc-med-linea">Presentacion: ${m.presentacion || '—'}.</div>
          <div class="hc-med-linea">Justificacion de uso: ${m.justificacion || '—'}.</div>
        </div>
      `).join('');
  }
});