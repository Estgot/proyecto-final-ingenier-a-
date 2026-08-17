/* ============================================================
   exportar.js — Exportar historia clínica a PDF y Word
   MedicForm · TecnoEasy · Grupo 6
   ============================================================ */

/* ══════════════════════════════════════════════════════════
   DESCARGAR PDF — usando html2canvas + jsPDF
   Se descarga directo sin abrir diálogo de impresión
══════════════════════════════════════════════════════════ */
async function descargarPDF() {
  const doc = document.getElementById('historia-doc');
  if (!doc) { alert('No se encontró el documento.'); return; }

  const btn = document.querySelector('.btn-descarga.pdf');
  const textoOriginal = btn ? btn.textContent : '';
  if (btn) { btn.textContent = 'Generando PDF...'; btn.disabled = true; }

  try {
    await cargarScript('https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js');
    await cargarScript('https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js');

    const nombrePac     = document.getElementById('hc-nombre-pac')?.textContent
      .replace('Nombre: ','').trim().replace(/\s+/g,'_') || 'Paciente';
    const fecha         = new Date().toLocaleDateString('es-CO').replace(/\//g,'-');
    const nombreArchivo = `HC_${nombrePac}_${fecha}.pdf`;

    /* Capturar todo el documento completo de una vez */
    const canvas = await html2canvas(doc, {
      scale:           2,
      useCORS:         true,
      allowTaint:      true,
      backgroundColor: '#ffffff',
      logging:         false,
      width:           doc.offsetWidth,
      height:          doc.scrollHeight,
      windowWidth:     doc.offsetWidth,
      windowHeight:    doc.scrollHeight
    });

    const { jsPDF } = window.jspdf;
    const pdf     = new jsPDF('p', 'mm', 'a4');
    const pageW   = pdf.internal.pageSize.getWidth();
    const pageH   = pdf.internal.pageSize.getHeight();
    const margin  = 10;
    const usableW = pageW - margin * 2;
    const usableH = pageH - margin * 2;

    /* Altura total en mm */
    const totalH_mm = (canvas.height * usableW) / canvas.width;
    /* Altura de una página en px del canvas */
    const pageH_px  = Math.round((canvas.width * usableH) / usableW);
    /* Número exacto de páginas */
    const numPages  = Math.ceil(canvas.height / pageH_px);

    for (let i = 0; i < numPages; i++) {
      if (i > 0) pdf.addPage();

      const srcY  = i * pageH_px;
      const srcH  = Math.min(pageH_px, canvas.height - srcY);

      /* Canvas temporal con el fragmento de esta página */
      const tmp   = document.createElement('canvas');
      tmp.width   = canvas.width;
      tmp.height  = srcH;
      tmp.getContext('2d').drawImage(
        canvas, 0, srcY, canvas.width, srcH, 0, 0, canvas.width, srcH
      );

      const fragH_mm = (srcH * usableW) / canvas.width;
      pdf.addImage(tmp.toDataURL('image/jpeg', 0.98), 'JPEG',
        margin, margin, usableW, fragH_mm);
    }

    pdf.save(nombreArchivo);
    registrarExportacion(nombrePac, 'PDF', nombreArchivo);

  } catch(e) {
    console.error('[MediForm] Error generando PDF:', e);
    alert('No se pudo generar el PDF. Intenta de nuevo.');
  } finally {
    if (btn) { btn.textContent = textoOriginal; btn.disabled = false; }
  }
}

/* Carga un script externo dinámicamente (solo si no está ya cargado) */
function cargarScript(url) {
  return new Promise((resolve, reject) => {
    if (document.querySelector(`script[src="${url}"]`)) { resolve(); return; }
    const s   = document.createElement('script');
    s.src     = url;
    s.onload  = resolve;
    s.onerror = reject;
    document.head.appendChild(s);
  });
}

/* ══════════════════════════════════════════════════════════
   HELPERS
══════════════════════════════════════════════════════════ */

async function imgToBase64(src) {
  if (!src) return null;
  try {
    const res  = await fetch(src);
    const blob = await res.blob();
    return new Promise((resolve) => {
      const reader = new FileReader();
      reader.onloadend = () => resolve(reader.result);
      reader.onerror  = () => resolve(null);
      reader.readAsDataURL(blob);
    });
  } catch(e) { return null; }
}

function txt(id, defecto = '—') {
  const el = document.getElementById(id);
  return el ? (el.textContent.trim() || defecto) : defecto;
}

function esc(str) {
  return (str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
}

/* ══════════════════════════════════════════════════════════
   DESCARGAR WORD
══════════════════════════════════════════════════════════ */
async function descargarWord() {

  /* ── Nombre archivo ── */
  const nombrePac     = txt('hc-nombre-pac').replace('Nombre: ','').trim().replace(/\s+/g,'_') || 'Paciente';
  const fecha         = new Date().toLocaleDateString('es-CO').replace(/\//g,'-');
  const nombreArchivo = `HC_${nombrePac}_${fecha}.doc`;

  /* ── Imágenes a base64 ── */
  const logoEl  = document.querySelector('.hc-enc-logo img');
  const firmaEl = document.querySelector('.hc-firma-img');
  const logoB64  = logoEl  ? await imgToBase64(logoEl.src)  : null;
  const firmaB64 = firmaEl ? await imgToBase64(firmaEl.src) : null;

  /* ── Datos del encabezado ── */
  const hospitalNombre = esc(document.querySelector('.hc-enc-nombre')?.textContent.trim() || '—');
  const encMetas       = document.querySelectorAll('.hc-enc-meta');
  const hospitalDir    = esc(encMetas[0]?.textContent.trim() || '');
  const hospitalEmail  = esc(encMetas[1]?.textContent.trim() || '');
  const hospitalTel    = esc(encMetas[2]?.textContent.trim() || '');
  const fechaGen       = esc(document.querySelector('.hc-enc-fecha-val')?.textContent.trim() || fecha);

  /* ── Datos paciente ── */
  const tipoDoc = esc(txt('hc-tipo-doc'));
  const cedula  = esc(txt('hc-cedula'));
  const nombre  = esc(txt('hc-nombre-pac'));
  const sexo    = esc(txt('hc-sexo'));
  const edad    = esc(txt('hc-edad'));

  /* ── Datos médico ── */
  const medLines      = document.querySelectorAll('.hc-col-border .hc-line');
  const matricula     = esc(medLines[0]?.textContent.trim() || '—');
  const medNombre     = esc(medLines[1]?.textContent.trim() || '—');
  const medEsp        = esc(medLines[2]?.textContent.trim() || '—');
  const medNombreTexto= esc((medLines[1]?.textContent || '').replace('Nombre: ','').trim());

  /* ── Signos vitales ── */
  const pa   = esc(txt('hc-pa'));
  const fc   = esc(txt('hc-fc'));
  const fr   = esc(txt('hc-fr'));
  const temp = esc(txt('hc-temp'));
  const tall = esc(txt('hc-talla'));
  const peso = esc(txt('hc-peso'));
  const sat  = esc(txt('hc-sat'));

  /* ── Anamnesis ── */
  const motivo     = esc(txt('hc-motivo'));
  const enfermedad = esc(txt('hc-enfermedad'));
  const antPers    = esc(txt('hc-ant-personales'));
  const antFam     = esc(txt('hc-ant-familiares'));
  const revSis     = esc(txt('hc-rev-sistema'));

  /* ── Examen físico ── */
  const efGen  = esc(txt('hc-ef-general'));
  const efCab  = esc(txt('hc-ef-cabeza'));
  const efAbd  = esc(txt('hc-ef-abdomen'));
  const efExt  = esc(txt('hc-ef-extremidades'));
  const efPiel = esc(txt('hc-ef-piel'));
  const efOjos = esc(txt('hc-ef-ojos'));
  const efCard = esc(txt('hc-ef-cardio'));

  /* ── Paraclínicos ── */
  const parObs = esc(txt('hc-par-obs'));

  /* ── Diagnóstico y tratamiento ── */
  const dxNom  = esc(txt('hc-dx-nombre'));
  const dxDet  = esc(txt('hc-dx-detalles'));
  const txNom  = esc(txt('hc-tx-nombre'));
  const txDet  = esc(txt('hc-tx-detalles'));

  /* ── Medicamentos ── */
  const medItems = document.querySelectorAll('#hc-medicamentos .hc-med-item');
  let medHTML = '';
  if (medItems.length === 0) {
    medHTML = `<p style="font-size:10pt;margin:4px 0 4px 12px">No se recetaron medicamentos.</p>`;
  } else {
    medItems.forEach((item, i) => {
      const lineas = item.querySelectorAll('.hc-med-linea');
      medHTML += `<p style="font-weight:bold;color:#001b3d;font-size:10pt;margin:8px 0 2px"><b>MEDICAMENTO ${i+1}</b></p>`;
      lineas.forEach(l => {
        medHTML += `<p style="font-size:10pt;margin:1px 0 1px 12px">${esc(l.textContent.trim())}</p>`;
      });
    });
  }

  /* ── Logo HTML (tamaño controlado) ── */
  const logoHTML = logoB64
    ? `<img src="${logoB64}" width="100" height="60" style="object-fit:contain;">`
    : `<div style="width:100px;height:60px;background:#dce8f5;border:2pt solid #001b3d;font-size:7pt;font-weight:bold;color:#001b3d;text-align:center;padding:6px;box-sizing:border-box;">LOGO DEL HOSPITAL</div>`;

  /* ── Firma HTML (tamaño controlado) ── */
  const firmaHTML = firmaB64
    ? `<img src="${firmaB64}" width="160" height="55" style="object-fit:contain;display:block;margin:0 auto 4px;">`
    : `<div style="width:160px;height:55px;background:#dce8f5;border:2pt solid #001b3d;font-size:7pt;font-weight:bold;color:#001b3d;text-align:center;padding:6px;box-sizing:border-box;margin:0 auto 4px;">FIRMA DIGITAL DEL MEDICO</div>`;

  /* ══════════════════════════════════════════════════════
     HTML DEL DOCUMENTO
  ══════════════════════════════════════════════════════ */
  const html = `
<html xmlns:o='urn:schemas-microsoft-com:office:office'
      xmlns:w='urn:schemas-microsoft-com:office:word'
      xmlns='http://www.w3.org/TR/REC-html40'>
<head>
  <meta charset="utf-8">
  <meta name=ProgId content=Word.Document>
  <!--[if gte mso 9]><xml>
    <w:WordDocument>
      <w:View>Print</w:View>
      <w:Zoom>100</w:Zoom>
      <w:DoNotOptimizeForBrowser/>
    </w:WordDocument>
  </xml><![endif]-->
  <style>
    body     { font-family:Arial,sans-serif; font-size:10pt; color:#0a1628; margin:1.5cm 2cm; }
    table    { width:100%; border-collapse:collapse; }
    td       { vertical-align:top; font-size:10pt; padding:2px 4px; }
    hr       { border:none; border-top:1.5pt solid #001b3d; margin:10px 0; }
    .titulo  { font-size:10pt; font-weight:bold; color:#001b3d; text-decoration:underline;
               text-transform:uppercase; text-align:center; margin:10px 0 6px; }
    .bold    { font-weight:bold; color:#001b3d; }
    .linea   { font-size:10pt; margin:2px 0; }
    .bordizq { border-left:1.5pt solid #001b3d; padding-left:14px; }
  </style>
</head>
<body>

<!-- ENCABEZADO HOSPITAL -->
<table>
  <tr>
    <td style="width:110px;vertical-align:middle">${logoHTML}</td>
    <td style="vertical-align:middle;padding-left:12px">
      <p style="font-size:13pt;font-weight:bold;color:#001b3d;margin:0 0 3px">${hospitalNombre}</p>
      <p style="font-size:9pt;color:#3a5070;margin:1px 0">${hospitalDir}</p>
      <p style="font-size:9pt;color:#3a5070;margin:1px 0">${hospitalEmail}</p>
      <p style="font-size:9pt;color:#3a5070;margin:1px 0">${hospitalTel}</p>
    </td>
    <td style="width:140px;text-align:right;vertical-align:middle">
      <p style="font-size:9pt;color:#3a5070;margin:0">Fecha de generacion</p>
      <p style="font-size:10pt;font-weight:bold;color:#001b3d;margin:2px 0">${fechaGen}</p>
    </td>
  </tr>
</table>

<hr>

<!-- DATOS PACIENTE Y MÉDICO -->
<table>
  <tr>
    <td style="width:50%">
      <p class="titulo" style="text-align:left">DATOS DEL PACIENTE</p>
      <p class="linea">${tipoDoc}</p>
      <p class="linea">${cedula}</p>
      <p class="linea">${nombre}</p>
      <p class="linea">${sexo}</p>
      <p class="linea">${edad}</p>
    </td>
    <td class="bordizq" style="width:50%">
      <p class="titulo" style="text-align:left">DATOS DEL MEDICO</p>
      <p class="linea">${matricula}</p>
      <p class="linea">${medNombre}</p>
      <p class="linea">${medEsp}</p>
    </td>
  </tr>
</table>

<hr>

<!-- SIGNOS VITALES -->
<p class="titulo">SIGNOS VITALES</p>
<table>
  <tr>
    <td style="width:50%">
      <p class="linea">${pa}</p>
      <p class="linea">${fc}</p>
      <p class="linea">${fr}</p>
      <p class="linea">${temp}</p>
    </td>
    <td style="width:50%">
      <p class="linea">${tall}</p>
      <p class="linea">${peso}</p>
      <p class="linea">${sat}</p>
    </td>
  </tr>
</table>

<hr>

<!-- ANAMNESIS -->
<p class="linea"><b>MOTIVO DE LA CONSULTA:</b> ${motivo}</p>
<p class="linea"><b>ENFERMEDAD ACTUAL:</b> ${enfermedad}</p>
<p class="linea"><b>ANTECEDENTES PERSONALES:</b> ${antPers}</p>
<p class="linea"><b>ANTECEDENTES FAMILIARES:</b> ${antFam}</p>
<p class="linea"><b>REVISION POR SISTEMA:</b> ${revSis}</p>

<hr>

<!-- EXAMEN FÍSICO -->
<p class="titulo">NOTAS DE EXAMENES FISICOS</p>
<p class="linea"><b>GENERAL:</b> ${efGen}</p>
<p class="linea"><b>CABEZA Y CUELLO:</b> ${efCab}</p>
<p class="linea"><b>ABDOMEN:</b> ${efAbd}</p>
<p class="linea"><b>EXTREMIDADES:</b> ${efExt}</p>
<p class="linea"><b>PIEL Y ANEXOS:</b> ${efPiel}</p>
<p class="linea"><b>OJOS, NARIZ, BOCA Y OIDOS:</b> ${efOjos}</p>
<p class="linea"><b>CARDIOPULMONAR:</b> ${efCard}</p>

<hr>

<!-- PARACLÍNICOS -->
<p class="linea"><b>OBSERVACIONES DE LOS RESULTADOS PARACLINICOS:</b> ${parObs}</p>

<hr>

<!-- DIAGNÓSTICO -->
<p class="titulo">DIAGNOSTICO FINAL</p>
<p class="linea">Nombre del diagnostico: ${dxNom}</p>
<p class="linea">Detalles: ${dxDet}</p>

<hr>

<!-- TRATAMIENTO -->
<p class="titulo">TRATAMIENTO RECOMENDADO</p>
<p class="linea">Nombre del tratamiento: ${txNom}</p>
<p class="linea">Detalles: ${txDet}</p>

<hr>

<!-- MEDICAMENTOS -->
<p class="titulo">MEDICAMENTOS RECETADOS</p>
${medHTML}

<hr>

<!-- FIRMA -->
<table width="100%" cellpadding="0" cellspacing="0">
  <tr>
    <td width="33%"></td>
    <td width="34%" align="center" style="text-align:center;padding-top:24px">
      ${firmaHTML}
      <hr style="width:180px;border:none;border-top:1.5pt solid #001b3d;margin:4px auto;">
      <p align="center" style="font-weight:bold;text-decoration:underline;color:#001b3d;font-size:10pt;margin:2px 0;text-align:center"><b><u>FIRMA</u></b></p>
      <p align="center" style="font-size:10pt;font-style:italic;color:#3a5070;margin:0;text-align:center">[${medNombreTexto}]</p>
    </td>
    <td width="33%"></td>
  </tr>
</table>

</body>
</html>`;

  /* ── Descargar ── */
  const blob = new Blob(['\ufeff', html], { type: 'application/msword' });
  const url  = URL.createObjectURL(blob);
  const link = document.createElement('a');
  link.href     = url;
  link.download = nombreArchivo;
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);

  registrarExportacion(nombrePac, 'WORD', nombreArchivo);
  setTimeout(() => URL.revokeObjectURL(url), 3000);
}

/* ══════════════════════════════════════════════════════════
   REGISTRAR EXPORTACIÓN EN BD
══════════════════════════════════════════════════════════ */
async function registrarExportacion(nombrePaciente, formato, nombreArchivo) {
  try {
    const formData = new FormData();
    formData.append('nombre_paciente', nombrePaciente);
    formData.append('formato',         formato);
    formData.append('nombre_archivo',  nombreArchivo);
    await fetch('exportar.php', { method: 'POST', body: formData });
  } catch(e) {
    console.warn('[MediForm] No se pudo registrar exportación:', e);
  }
}