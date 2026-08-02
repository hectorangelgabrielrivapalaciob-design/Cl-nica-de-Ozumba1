<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }
require_once 'conexion.php';
$usuario_actual = $_SESSION['usuario'];
$rol_actual = $_SESSION['rol'] ?? 'Administrador Global';
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laboratorio Clínico - Vitalis Hospital</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--bg:#f0fdf4;--primary:#059669;--primary-dark:#064e3b}
*{font-family:'Inter',sans-serif;box-sizing:border-box}
body{background:var(--bg);margin:0;padding:0;display:flex;flex-direction:column;min-height:100vh}
/* CABECERA BLANCA 96PX COMO OTROS MODULOS */
.topbar{background:white;color:#064e3b;padding:0 28px;height:96px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 4px 20px rgba(5,150,105,0.12);border-bottom:1px solid #d1fae5;width:100%;position:sticky;top:0;z-index:1000}
.topbar-left,.topbar-right{display:flex;align-items:center;gap:15px}
.btn-volver{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;padding:8px 16px;border-radius:10px;font-size:0.85rem;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:6px}
.btn-volver:hover{background:#d1fae5}
.clinic-logo{height:70px;width:auto;object-fit:contain}
.clinic-brand h1{font-size:1.35rem;font-weight:800;margin:0;color:#064e3b}
.clinic-brand p{font-size:0.85rem;color:#059669;margin:0;font-weight:600}
.user-info{font-size:0.82rem;background:#ecfdf5;border:1px solid #a7f3d0;color:#064e3b;padding:7px 14px;border-radius:20px;font-weight:700}
.main-container{padding:22px;flex:1}
.card-custom{border:none;border-radius:16px;box-shadow:0 4px 15px rgba(0,0,0,0.06);background:#fff;border:1px solid #e2e8f0}

/* STATS */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:18px}
.stat-card{background:white;border-radius:14px;padding:16px;display:flex;align-items:center;gap:14px;box-shadow:0 2px 10px rgba(0,0,0,0.04);border:1px solid #e2e8f0}
.stat-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem}
.stat-icon.green{background:#d1fae5;color:#059669}.stat-icon.blue{background:#dbeafe;color:#2563eb}.stat-icon.amber{background:#fef3c7;color:#d97706}.stat-icon.purple{background:#f3e8ff;color:#9333ea}
.stat-info h3{font-size:1.4rem;font-weight:800;margin:0;color:#1e293b}
.stat-info p{font-size:0.78rem;color:#64748b;margin:0;font-weight:600}

/* FICHA REGISTRO */
.ficha-card{background:white;border-radius:16px;padding:20px;box-shadow:0 4px 12px rgba(0,0,0,0.05);border:1px solid #e2e8f0;height:fit-content}
.ficha-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
.ficha-title{font-weight:800;font-size:1.05rem;color:#1e293b;margin:0}
.btn-nuevo{background:#10b981;color:white;border:none;padding:4px 12px;border-radius:20px;font-size:0.76rem;font-weight:600}
.ficha-label{font-weight:600;font-size:0.82rem;color:#1e293b;display:flex;align-items:center;gap:6px;margin-bottom:5px}
.ficha-icon{width:20px;height:20px;background:#e0f2fe;color:#0ea5e9;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:0.7rem}
.ficha-input,.ficha-select,.ficha-textarea{background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:9px 12px;font-size:0.85rem;width:100%}
.ficha-input:focus,.ficha-select:focus,.ficha-textarea:focus{border-color:#10b981;outline:none;box-shadow:0 0 0 2px rgba(16,185,129,0.15)}
.ficha-textarea{min-height:70px;resize:none}
.btn-guardar{background:linear-gradient(135deg,#059669 0%,#10b981 100%);color:white;border:none;width:100%;padding:12px;border-radius:10px;font-weight:800;margin-top:10px;box-shadow:0 4px 12px rgba(5,150,105,0.25)}
.btn-guardar:hover{transform:translateY(-1px)}

/* LAYOUT FIJO 46/54 */
.inventario-layout{display:flex !important;flex-direction:row !important;gap:18px !important;flex-wrap:nowrap !important;align-items:flex-start !important;width:100% !important}
.panel-izq{flex:0 0 46% !important;max-width:46% !important;min-width:46% !important;width:46% !important;box-sizing:border-box}
.panel-der{flex:0 0 54% !important;max-width:54% !important;min-width:54% !important;width:54% !important;box-sizing:border-box}
.filter-pill{border:1px solid #cbd5e1;background:#fff;color:#475569;font-weight:600;font-size:0.75rem;padding:5px 12px;border-radius:50rem;text-decoration:none;display:inline-block;cursor:pointer}
.filter-pill.active,.filter-pill:hover{background:#059669;color:white;border-color:#059669}
.badge-status{font-size:0.72rem;padding:4px 8px;border-radius:6px}
.btn-action{width:30px;height:30px;border-radius:8px;border:1px solid #e2e8f0;background:white;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;margin:0 2px}
.btn-action.view{color:#0ea5e9}.btn-action.view:hover{background:#e0f2fe}
.btn-action.delete{color:#ef4444}.btn-action.delete:hover{background:#fef2f2}
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.5);display:none;align-items:center;justify-content:center;z-index:2000}
.modal-overlay.active{display:flex}
.modal-card{background:white;border-radius:16px;padding:24px;width:90%;max-width:560px;box-shadow:0 20px 60px rgba(0,0,0,0.2)}
</style></head><body>
<header class="topbar">
<div class="topbar-left"><a href="dashboard.php" class="btn-volver"><i class="bi bi-arrow-left"></i> Volver al Panel Principal</a><div style="display:flex;align-items:center;gap:12px"><img src="img/logo.jpeg" class="clinic-logo" onerror="this.style.display='none'"><div class="clinic-brand"><h1>VITALIS HOSPITAL</h1><p>Control y Resultados de Laboratorio</p></div></div></div>
<div class="topbar-right"><span class="user-info"><i class="fa-solid fa-shield-halved"></i> <?php echo htmlspecialchars($rol_actual); ?> (<?php echo htmlspecialchars($usuario_actual); ?>)</span><a href="logout.php" class="btn-volver" style="background:#fef2f2;border-color:#fecaca;color:#dc2626"><i class="fa-solid fa-right-from-bracket"></i> Salir</a></div>
</header>

<main class="main-container">
<!-- STATS -->
<div class="stats-grid">
<div class="stat-card"><div class="stat-icon green"><i class="fa-solid fa-flask"></i></div><div class="stat-info"><h3 id="statTotal">3</h3><p>Total Estudios</p></div></div>
<div class="stat-card"><div class="stat-icon blue"><i class="fa-solid fa-check-double"></i></div><div class="stat-info"><h3 id="statComp">1</h3><p>Completados</p></div></div>
<div class="stat-card"><div class="stat-icon amber"><i class="fa-solid fa-clock"></i></div><div class="stat-info"><h3 id="statPend">2</h3><p>Pendientes</p></div></div>
<div class="stat-card"><div class="stat-icon purple"><i class="fa-solid fa-vial"></i></div><div class="stat-info"><h3>12</h3><p>Pruebas Disponibles</p></div></div>
</div>

<div class="inventario-layout">
<!-- IZQ 46% FORMULARIO -->
<div class="panel-izq">
<div class="ficha-card">
<div class="ficha-header"><h5 class="ficha-title"><i class="bi bi-file-earmark-medical text-success"></i> Registro de Estudio</h5><button type="button" class="btn-nuevo" onclick="limpiarForm()"><i class="bi bi-plus-circle"></i> Nuevo</button></div>

<div class="mb-3"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-person"></i></span> Paciente:</label><input type="text" id="pacienteNombre" class="ficha-input" placeholder="Ej. Juan Pérez Gómez"></div>

<div class="row g-2 mb-3"><div class="col-6"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-upc-scan"></i></span> Folio:</label><input type="text" id="folioLab" class="ficha-input" value="LAB-004" readonly style="background:#f1f5f9;font-weight:700"></div><div class="col-6"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-calendar-event"></i></span> Fecha:</label><input type="date" id="fechaEstudio" class="ficha-input"></div></div>

<div class="mb-3"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-eyedropper"></i></span> Tipo de Prueba:</label><select id="tipoPrueba" class="ficha-select"><option value="">Seleccionar...</option><option>Biometría Hemática Completa</option><option>Química Sanguínea (6 elementos)</option><option>Examen General de Orina</option><option>Perfil Tiroideo</option><option>Perfil Hepático</option><option>Antígeno Prostático</option><option>Prueba COVID-19</option><option>Cultivo Faríngeo</option><option>Grupo Sanguíneo y Rh</option><option>Prueba de Embarazo</option><option>Perfil Lipídico</option><option>Hemoglobina Glucosilada</option></select></div>

<div class="row g-2 mb-3"><div class="col-6"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-flag"></i></span> Prioridad:</label><select id="prioridadPrueba" class="ficha-select"><option>Normal</option><option>Urgente</option><option>Emergencia</option></select></div><div class="col-6"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-check2-circle"></i></span> Estatus:</label><select id="estatusPrueba" class="ficha-select"><option>Completado</option><option>Pendiente</option><option>En Proceso</option><option>Cancelado</option></select></div></div>

<div class="mb-3"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-clipboard2-pulse"></i></span> Resultado / Observaciones:</label><textarea id="resultadoEstudio" class="ficha-textarea" placeholder="Ej. Valores dentro de rangos normales. Hemoglobina 14.2 g/dL..."></textarea></div>

<div class="row g-2 mb-3"><div class="col-6"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-person-badge"></i></span> Médico Solicitante:</label><select class="ficha-select"><option>Dr. Alejandro Ruiz</option><option>Dra. Sofía Martínez</option><option>Dr. Carlos Hernández</option><option>Dra. Kenia Benites</option></select></div><div class="col-6"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-geo-alt"></i></span> Área:</label><select class="ficha-select"><option>Hematología</option><option>Química Clínica</option><option>Microbiología</option><option>Inmunología</option><option>Urgencias</option></select></div></div>

<button type="button" class="btn-guardar" onclick="agregarEstudio()"><i class="fa-solid fa-flask-vial"></i> Registrar Estudio Clínico</button>
</div>

<!-- Mini panel informativo -->
<div class="card-custom p-3 mt-3" style="background:linear-gradient(135deg,#ecfdf5 0%,#d1fae5 100%);border:1px solid #a7f3d0">
<h6 class="fw-bold text-success mb-2"><i class="bi bi-lightbulb"></i> Tiempos de Entrega</h6><div style="font-size:0.8rem;color:#064e3b"><div class="d-flex justify-content-between mb-1"><span>Biometría / Química</span><strong>2-4 hrs</strong></div><div class="d-flex justify-content-between mb-1"><span>Cultivos</span><strong>24-72 hrs</strong></div><div class="d-flex justify-content-between"><span>Urgencias</span><strong class="text-danger">30-60 min</strong></div></div>
</div>
</div>

<!-- DER 54% TABLA -->
<div class="panel-der">
<div class="card-custom p-3 mb-3">
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2"><h6 class="fw-bold mb-0"><i class="bi bi-table text-success"></i> Historial de Estudios</h6><div class="d-flex gap-2"><input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Buscar paciente, folio..." style="min-width:180px" onkeyup="filtrarTabla()"><select id="statusFilter" class="form-select form-select-sm" style="width:130px" onchange="filtrarTabla()"><option value="">Todos</option><option value="Completado">Completados</option><option value="Pendiente">Pendientes</option><option value="En Proceso">En Proceso</option></select><button class="btn btn-sm btn-outline-success" onclick="window.print()"><i class="bi bi-download"></i></button></div></div>

<div class="d-flex gap-2 mb-3 flex-wrap">
<span class="filter-pill active" onclick="setFiltro('')">Todos</span><span class="filter-pill" onclick="setFiltro('Completado')">Completados</span><span class="filter-pill" onclick="setFiltro('Pendiente')">Pendientes</span><span class="filter-pill" onclick="setFiltro('Urgente')">Urgentes</span>
</div>

<div class="table-responsive"><table class="table table-hover align-middle" style="font-size:0.82rem"><thead class="table-light"><tr><th>Folio</th><th>Paciente</th><th>Prueba</th><th>Resultado</th><th>Estado</th><th>Fecha</th><th class="text-center">Acciones</th></tr></thead><tbody id="labTableBody">
<tr data-status="Completado"><td><strong class="text-success">LAB-001</strong><br><span class="badge bg-danger" style="font-size:0.6rem">Normal</span></td><td>Juan Pérez Gómez</td><td>Biometría Hemática</td><td><small>Valores normales...</small></td><td><span class="badge bg-success badge-status"><i class="fa-solid fa-check"></i> Completado</span></td><td>2026-07-26</td><td class="text-center"><button class="btn-action view" onclick="verDetalle('LAB-001','Juan Pérez Gómez','Biometría Hemática','Valores dentro de rangos normales','Completado','2026-07-26')"><i class="fa-solid fa-eye"></i></button><button class="btn-action delete" onclick="eliminarFila(this)"><i class="fa-solid fa-trash"></i></button></td></tr>
<tr data-status="Pendiente"><td><strong class="text-success">LAB-002</strong><br><span class="badge bg-warning text-dark" style="font-size:0.6rem">Urgente</span></td><td>María López Hernández</td><td>Perfil Tiroideo</td><td><small>Pendiente análisis...</small></td><td><span class="badge bg-warning text-dark badge-status"><i class="fa-solid fa-clock"></i> Pendiente</span></td><td>2026-07-27</td><td class="text-center"><button class="btn-action view" onclick="verDetalle('LAB-002','María López Hernández','Perfil Tiroideo','Pendiente análisis','Pendiente','2026-07-27')"><i class="fa-solid fa-eye"></i></button><button class="btn-action delete" onclick="eliminarFila(this)"><i class="fa-solid fa-trash"></i></button></td></tr>
<tr data-status="En Proceso"><td><strong class="text-success">LAB-003</strong><br><span class="badge bg-info" style="font-size:0.6rem">Normal</span></td><td>María Guadalupe Sánchez</td><td>Química Sanguínea (6)</td><td><small>En proceso analítica</small></td><td><span class="badge bg-info badge-status"><i class="fa-solid fa-flask"></i> En Proceso</span></td><td>2026-07-27</td><td class="text-center"><button class="btn-action view" onclick="verDetalle('LAB-003','María Guadalupe Sánchez','Química Sanguínea (6)','En proceso en área analítica','En Proceso','2026-07-27')"><i class="fa-solid fa-eye"></i></button><button class="btn-action delete" onclick="eliminarFila(this)"><i class="fa-solid fa-trash"></i></button></td></tr>
</tbody></table></div>
</div>

<div class="row g-3">
<div class="col-md-6"><div class="card-custom p-3 h-100"><h6 class="fw-bold mb-2"><i class="bi bi-graph-up text-success"></i> Productividad Diaria</h6><div style="font-size:0.8rem"><div class="d-flex justify-content-between mb-1"><span>Hematología</span><strong>24</strong></div><div class="progress mb-2" style="height:6px"><div class="progress-bar bg-success" style="width:80%"></div></div><div class="d-flex justify-content-between mb-1"><span>Química</span><strong>18</strong></div><div class="progress mb-2" style="height:6px"><div class="progress-bar bg-primary" style="width:60%"></div></div><div class="d-flex justify-content-between mb-1"><span>Microbiología</span><strong>9</strong></div><div class="progress" style="height:6px"><div class="progress-bar bg-warning" style="width:35%"></div></div></div></div></div>
<div class="col-md-6"><div class="card-custom p-3 h-100" style="background:linear-gradient(135deg,#eff6ff 0%,#dbeafe 100%);border:1px solid #bfdbfe"><h6 class="fw-bold text-primary mb-2"><i class="bi bi-shield-check"></i> Control de Calidad</h6><p class="small text-muted mb-2" style="font-size:0.8rem">Equipos calibrados y controles internos validados. Última calibración hace 2 horas.</p><div class="d-flex justify-content-between bg-white p-2 rounded shadow-sm"><span class="fw-bold" style="font-size:0.82rem">Estado Sistema:</span><span class="badge bg-success">Operativo 100%</span></div></div></div>
</div>
</div>
</div>
</main>

<div class="modal-overlay" id="detalleModal"><div class="modal-card"><div class="d-flex justify-content-between align-items-center mb-3"><h5 class="fw-bold mb-0"><i class="fa-solid fa-file-medical text-success"></i> Detalle Estudio</h5><button class="btn-close" onclick="cerrarModal()"></button></div><div id="modalContent" style="font-size:0.9rem"></div><div class="mt-3 text-end"><button onclick="window.print()" class="btn btn-success btn-sm"><i class="fa-solid fa-print"></i> Imprimir Reporte</button> <button onclick="cerrarModal()" class="btn btn-secondary btn-sm">Cerrar</button></div></div></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('fechaEstudio').valueAsDate = new Date();
let contadorLabs=3;
function limpiarForm(){document.getElementById('pacienteNombre').value='';document.getElementById('tipoPrueba').value='';document.getElementById('resultadoEstudio').value='';contadorLabs++;document.getElementById('folioLab').value='LAB-'+String(contadorLabs+1).padStart(3,'0');}
function agregarEstudio(){
 const nombre=document.getElementById('pacienteNombre').value.trim();
 const prueba=document.getElementById('tipoPrueba').value;
 const estatus=document.getElementById('estatusPrueba').value;
 const resultado=document.getElementById('resultadoEstudio').value.trim();
 const fecha=document.getElementById('fechaEstudio').value;
 const prioridad=document.getElementById('prioridadPrueba').value;
 if(!nombre||!prueba||!estatus||!resultado||!fecha){alert('Completa todos los campos');return;}
 contadorLabs++;
 let idLab='LAB-'+String(contadorLabs).padStart(3,'0');
 let badgeClass=estatus==='Completado'?'bg-success':(estatus==='Pendiente'?'bg-warning text-dark':'bg-info');
 let badgeIcon=estatus==='Completado'?'fa-check':'fa-clock';
 let prioClass=prioridad==='Urgente'?'bg-warning text-dark':(prioridad==='Emergencia'?'bg-danger':'bg-success');
 const tbody=document.getElementById('labTableBody');
 const newRow=document.createElement('tr');
 newRow.setAttribute('data-status',estatus);
 newRow.innerHTML=`<td><strong class="text-success">${idLab}</strong><br><span class="badge ${prioClass}" style="font-size:0.6rem">${prioridad}</span></td><td>${nombre}</td><td>${prueba}</td><td><small>${resultado.substring(0,40)}...</small></td><td><span class="badge ${badgeClass} badge-status"><i class="fa-solid ${badgeIcon}"></i> ${estatus}</span></td><td>${fecha}</td><td class="text-center"><button class="btn-action view" onclick="verDetalle('${idLab}','${nombre}','${prueba}','${resultado}','${estatus}','${fecha}')"><i class="fa-solid fa-eye"></i></button><button class="btn-action delete" onclick="eliminarFila(this)"><i class="fa-solid fa-trash"></i></button></td>`;
 tbody.insertBefore(newRow,tbody.firstChild);
 document.getElementById('statTotal').innerText=contadorLabs;
 if(estatus==='Completado') document.getElementById('statComp').innerText=parseInt(document.getElementById('statComp').innerText)+1; else document.getElementById('statPend').innerText=parseInt(document.getElementById('statPend').innerText)+1;
 limpiarForm(); alert('¡Estudio registrado con éxito!');
}
function eliminarFila(btn){if(confirm('¿Eliminar registro?')){btn.closest('tr').remove();document.getElementById('statTotal').innerText=document.querySelectorAll('#labTableBody tr').length;}}
function filtrarTabla(){const search=document.getElementById('searchInput').value.toLowerCase();const status=document.getElementById('statusFilter').value;document.querySelectorAll('#labTableBody tr').forEach(fila=>{const txt=fila.innerText.toLowerCase();const est=fila.getAttribute('data-status');const m1=txt.includes(search);const m2=status===""||est===status;fila.style.display=m1&&m2?"":"none";});}
function setFiltro(v){document.getElementById('statusFilter').value=v;filtrarTabla();document.querySelectorAll('.filter-pill').forEach(p=>p.classList.remove('active'));event.target.classList.add('active');}
function verDetalle(id,paciente,prueba,resultado,estatus,fecha){document.getElementById('modalContent').innerHTML=`<div class="card" style="background:#f8fffe;border:1px solid #d1fae5"><div class="card-body"><p><strong>Folio:</strong> ${id}</p><p><strong>Paciente:</strong> ${paciente}</p><p><strong>Prueba:</strong> ${prueba}</p><p><strong>Estatus:</strong> ${estatus}</p><p><strong>Resultado:</strong> ${resultado}</p><p><strong>Fecha:</strong> ${fecha}</p></div></div>`;document.getElementById('detalleModal').classList.add('active');}
function cerrarModal(){document.getElementById('detalleModal').classList.remove('active');}
document.getElementById('detalleModal').addEventListener('click',function(e){if(e.target===this) cerrarModal();});
</script>
</body></html>
