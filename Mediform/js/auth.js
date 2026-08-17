/* ============================================================
   auth.js — Login, Crear cuenta, Editar perfil, Cerrar sesión
   MedicForm · TecnoEasy · Grupo 6

   Depende de: storage.js
   Usado en:   login.php, index.php
   ============================================================ */


/* ══════════════════════════════════════════════════════════
   LOGIN  — fetch a login.php (POST)
   El campo "usuario" en el HTML se envía como email a PHP
══════════════════════════════════════════════════════════ */

async function handleLogin() {
  const email = document.getElementById('login-user').value.trim();
  const pass  = document.getElementById('login-pass').value;
  const errEl = document.getElementById('login-error');

  if (!email || !pass) {
    showLoginError('Por favor ingresa usuario y contraseña.');
    return;
  }

  const btn = document.querySelector('.btn-primary');
  if (btn) { btn.disabled = true; btn.textContent = 'Verificando...'; }

  try {
    const formData = new FormData();
    formData.append('email',    email);
    formData.append('password', pass);

    const res  = await fetch('login.php', { method: 'POST', body: formData });
    const data = await res.json();

    if (data.ok) {
      errEl.classList.remove('show');
      window.location.href = data.redirect || 'formulario.php';
    } else {
      showLoginError(data.mensaje || 'Error al iniciar sesión.');
    }

  } catch (err) {
    showLoginError('No se pudo conectar al servidor. Verifica tu conexión.');
    console.error('[MediForm] Error login:', err);
  } finally {
    if (btn) { btn.disabled = false; btn.textContent = 'Iniciar sesión'; }
  }
}

function showLoginError(msg) {
  const errEl = document.getElementById('login-error');
  if (!errEl) return;
  errEl.textContent = msg;
  errEl.classList.add('show');
}

document.addEventListener('DOMContentLoaded', () => {
  const passInput = document.getElementById('login-pass');
  if (passInput) {
    passInput.addEventListener('keydown', e => {
      if (e.key === 'Enter') handleLogin();
    });
  }
});


/* ══════════════════════════════════════════════════════════
   MODAL — CREAR CUENTA  (fetch a registro.php)
══════════════════════════════════════════════════════════ */

function openCrearCuenta(e) {
  if (e) e.preventDefault();
  document.getElementById('modal-crear').classList.remove('hidden');
}

function closeCrearCuenta() {
  document.getElementById('modal-crear').classList.add('hidden');
}

async function handleCrearCuenta() {
  const nombre  = document.getElementById('reg-nombre').value.trim();
  const numPro  = document.getElementById('reg-num-pro').value.trim();
  const esp     = document.getElementById('reg-esp').value.trim();
  const pass    = document.getElementById('reg-pass').value;
  const hosp    = document.getElementById('reg-hosp').value.trim();
  const dir     = document.getElementById('reg-dir').value.trim();
  const email   = document.getElementById('reg-email').value.trim();
  const tel     = document.getElementById('reg-tel').value.trim();

  if (!nombre || !pass || !hosp || !email || !numPro) {
    alert('Por favor completa los campos obligatorios: nombre, N° profesional, email, contraseña y hospital.');
    return;
  }

  const formData = new FormData();
  formData.append('action',  'registro');
  formData.append('nombre',  nombre);
  formData.append('num_pro', numPro);
  formData.append('esp',     esp);
  formData.append('pass',    pass);
  formData.append('email',   email);
  formData.append('hosp',    hosp);
  formData.append('dir',     dir);
  formData.append('tel',     tel);

  const firmaInput = document.getElementById('reg-firma-file');
  const logoInput  = document.getElementById('reg-logo-file');
  if (firmaInput && firmaInput.files[0]) formData.append('firma', firmaInput.files[0]);
  if (logoInput  && logoInput.files[0])  formData.append('logo',  logoInput.files[0]);

  const btnCrear = document.querySelector('#modal-crear .btn-modal-ok');
  if (btnCrear) { btnCrear.disabled = true; btnCrear.textContent = 'Creando...'; }

  try {
    const res  = await fetch('registro.php', { method: 'POST', body: formData });
    const data = await res.json();

    if (data.ok) {
      closeCrearCuenta();
      alert('¡Cuenta creada exitosamente! Ya puedes iniciar sesión con tu correo y contraseña.');
    } else {
      alert('Error: ' + (data.mensaje || 'No se pudo crear la cuenta.'));
    }
  } catch (err) {
    alert('No se pudo conectar al servidor.');
    console.error('[MediForm] Error registro:', err);
  } finally {
    if (btnCrear) { btnCrear.disabled = false; btnCrear.textContent = 'Crear'; }
  }
}


/* ══════════════════════════════════════════════════════════
   MODAL — EDITAR PERFIL  (usado en index.php)
══════════════════════════════════════════════════════════ */

function openEditPerfil() {
  document.getElementById('modal-perfil').classList.remove('hidden');
}

function closePerfil() {
  document.getElementById('modal-perfil').classList.add('hidden');
}

async function savePerfil() {
  const formData = new FormData();
  formData.append('action',  'editar_perfil');
  formData.append('nombre',  document.getElementById('edit-nombre').value.trim());
  formData.append('num_pro', document.getElementById('edit-num-pro').value.trim());
  formData.append('esp',     document.getElementById('edit-esp').value.trim());
  formData.append('hosp',    document.getElementById('edit-hosp').value.trim());
  formData.append('dir',     document.getElementById('edit-dir').value.trim());
  formData.append('email',   document.getElementById('edit-email').value.trim());
  formData.append('tel',     document.getElementById('edit-tel').value.trim());

  const newPass = document.getElementById('edit-pass').value;
  if (newPass) formData.append('nueva_pass', newPass);

  const firmaInput = document.getElementById('edit-firma-file');
  const logoInput  = document.getElementById('edit-logo-file');
  if (firmaInput && firmaInput.files[0]) formData.append('firma', firmaInput.files[0]);
  if (logoInput  && logoInput.files[0])  formData.append('logo',  logoInput.files[0]);

  try {
    const res  = await fetch('perfil.php', { method: 'POST', body: formData });
    const data = await res.json();

    if (data.ok) {
      closePerfil();
      alert('Perfil actualizado correctamente.');
      window.location.reload();
    } else {
      alert('Error: ' + (data.mensaje || 'No se pudo actualizar el perfil.'));
    }
  } catch (err) {
    alert('No se pudo conectar al servidor.');
    console.error('[MediForm] Error perfil:', err);
  }
}


/* ══════════════════════════════════════════════════════════
   CERRAR SESIÓN
══════════════════════════════════════════════════════════ */

function showConfirmLogout() {
  document.getElementById('modal-confirm-logout').classList.remove('hidden');
}
function closeConfirmLogout() {
  document.getElementById('modal-confirm-logout').classList.add('hidden');
}

async function handleLogout() {
  try {
    await fetch('logout.php', { method: 'POST' });
  } catch(e) {}

  Storage.clearPaciente();
  closeConfirmLogout();
  window.location.href = 'login.php';
}


/* ══════════════════════════════════════════════════════════
   NUEVO PACIENTE
══════════════════════════════════════════════════════════ */

function openConfirmNuevo() {
  document.getElementById('modal-confirm-nuevo').classList.remove('hidden');
}
function closeConfirmNuevo() {
  document.getElementById('modal-confirm-nuevo').classList.add('hidden');
}
function confirmarNuevoPaciente() {
  Storage.clearPaciente();
  clearPatientFields();
  closeConfirmNuevo();
  if (typeof goToStep === 'function') goToStep(0);
}

function clearPatientFields() {
  const form = document.getElementById('patient-form');
  if (!form) return;
  form.querySelectorAll('input, textarea, select').forEach(el => {
    if (el.type === 'select-one') el.selectedIndex = 0;
    else el.value = '';
  });
}


/* ══════════════════════════════════════════════════════════
   HELPERS — Upload preview
══════════════════════════════════════════════════════════ */

function previewFile(input, previewId) {
  const prev = document.getElementById(previewId);
  if (!input.files || !input.files[0]) return;
  const reader = new FileReader();
  reader.onload = e => {
    input._base64 = e.target.result;
    if (prev) {
      prev.src = e.target.result;
      prev.style.display = 'block';
    }
  };
  reader.readAsDataURL(input.files[0]);
}


/* ══════════════════════════════════════════════════════════
   CERRAR MODALES AL HACER CLICK EN OVERLAY
══════════════════════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', () => {
  const overlays = [
    'modal-crear',
    'modal-perfil',
    'modal-confirm-nuevo',
    'modal-confirm-logout'
  ];
  overlays.forEach(id => {
    const el = document.getElementById(id);
    if (el) {
      el.addEventListener('click', function(e) {
        if (e.target === this) this.classList.add('hidden');
      });
    }
  });
});