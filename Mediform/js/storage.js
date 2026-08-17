/* ============================================================
   storage.js — Persistencia de datos del médico y hospital
   MedicForm · TecnoEasy

   Guarda los datos del médico/hospital en localStorage.
   Los datos del paciente NO se persisten (solo viven en memoria
   durante la sesión, se borran al cerrar sesión o nuevo paciente).
   ============================================================ */

const Storage = (() => {

  const KEY_MEDICO   = 'mf_medico';
  const KEY_PACIENTE = 'mf_paciente_temp'; // temporal, solo sesión

  /* ──────────────────────────────────────────
     MÉDICO / HOSPITAL  (persiste entre sesiones)
  ────────────────────────────────────────── */

  function saveMedico(data) {
    try {
      localStorage.setItem(KEY_MEDICO, JSON.stringify(data));
      return true;
    } catch (e) {
      console.error('[MF Storage] Error guardando médico:', e);
      return false;
    }
  }

  function loadMedico() {
    try {
      const raw = localStorage.getItem(KEY_MEDICO);
      return raw ? JSON.parse(raw) : null;
    } catch (e) {
      console.error('[MF Storage] Error cargando médico:', e);
      return null;
    }
  }

  function clearMedico() {
    localStorage.removeItem(KEY_MEDICO);
  }

  /* ──────────────────────────────────────────
     PACIENTE  (solo sessionStorage — se borra
     automáticamente al cerrar la pestaña)
  ────────────────────────────────────────── */

  function savePaciente(data) {
    try {
      sessionStorage.setItem(KEY_PACIENTE, JSON.stringify(data));
      return true;
    } catch (e) {
      console.error('[MF Storage] Error guardando paciente:', e);
      return false;
    }
  }

  function loadPaciente() {
    try {
      const raw = sessionStorage.getItem(KEY_PACIENTE);
      return raw ? JSON.parse(raw) : null;
    } catch (e) {
      return null;
    }
  }

  function clearPaciente() {
    sessionStorage.removeItem(KEY_PACIENTE);
  }

  /* ──────────────────────────────────────────
     AUTH TOKEN  (simple flag de sesión activa)
  ────────────────────────────────────────── */

  function setSession(active) {
    if (active) {
      sessionStorage.setItem('mf_session', '1');
    } else {
      sessionStorage.removeItem('mf_session');
    }
  }

  function hasSession() {
    return sessionStorage.getItem('mf_session') === '1';
  }

  /* ──────────────────────────────────────────
     FIRMA / LOGO  (base64 en localStorage)
  ────────────────────────────────────────── */

  function saveFirma(base64) {
    try { localStorage.setItem('mf_firma', base64); } catch(e) {}
  }
  function loadFirma() {
    return localStorage.getItem('mf_firma') || null;
  }

  function saveLogo(base64) {
    try { localStorage.setItem('mf_logo', base64); } catch(e) {}
  }
  function loadLogo() {
    return localStorage.getItem('mf_logo') || null;
  }

  /* ──────────────────────────────────────────
     PUBLIC API
  ────────────────────────────────────────── */
  return {
    saveMedico,
    loadMedico,
    clearMedico,
    savePaciente,
    loadPaciente,
    clearPaciente,
    setSession,
    hasSession,
    saveFirma,
    loadFirma,
    saveLogo,
    loadLogo
  };

})();