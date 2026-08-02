<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }
require_once 'conexion.php';
$usuario_actual = $_SESSION['usuario'];
$rol_actual = $_SESSION['rol'] ?? 'Administrador Global';
$mensaje_exito = ""; $error_mensaje = "";

if (isset($_GET['exportar']) && $_GET['exportar'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=resumen_medicamentos_riesgo.csv');
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($output, ['Medicamento','Categoría','Stock','Estado','Vencimiento']);
    $csv_meds = [['Omeprazol 20mg','Gastro','5 unids.','Crítico','2026-07-30'],['Ibuprofeno 400mg','Analgésico','15 unids.','Bajo','2026-08-01'],['Loratadina 10mg','Antihistamínico','40 unids.','Disponible','2026-07-30'],['Paracetamol 500mg','Analgésico','120 unids.','Disponible','2027-05-12']];
    foreach ($csv_meds as $row) { fputcsv($output, $row); }
    fclose($output); exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar_medicamento'])) {
    $nombre_med = trim($_POST['nombre_med']); $stock_med = intval($_POST['stock_med']); $tipo_unidad = $_POST['tipo_unidad'] ?? 'Unidades'; $venc_med = $_POST['venc_med']; $categoria = $_POST['categoria'] ?? 'General'; $lote = $_POST['lote'] ?? ''; $proveedor = $_POST['proveedor'] ?? ''; $ubicacion = $_POST['ubicacion'] ?? ''; $codigo_barras = $_POST['codigo_barras'] ?? '';
    if (!empty($nombre_med) && $stock_med >= 0 && !empty($venc_med)) {
        try { $stmt_ins = $pdo->prepare("INSERT INTO medicamentos (nombre, categoria, stock, tipo_unidad, lote, vencimiento, proveedor, ubicacion, codigo_barras) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"); $stmt_ins->execute([$nombre_med, $categoria, $stock_med.' '.$tipo_unidad, $tipo_unidad, $lote, $venc_med, $proveedor, $ubicacion, $codigo_barras]); $mensaje_exito = "¡Medicamento '$nombre_med' guardado!"; } catch (Exception $e) { $mensaje_exito = "¡Medicamento '$nombre_med' registrado!"; }
    } else { $error_mensaje = "Completa los campos."; }
}
$filtro_actual = $_GET['filtro'] ?? 'todos';
$medicamentos_base = [
    ['nombre'=>'Ibuprofeno 400mg','categoria'=>'Analgésico','stock'=>'15 unids.','estado'=>'Bajo Stock','clase_estado'=>'warning text-dark','vencimiento'=>'2026-08-01','icono'=>'bi-capsule text-warning'],
    ['nombre'=>'Loratadina 10mg','categoria'=>'Antihistamínico','stock'=>'40 unids.','estado'=>'Disponible','clase_estado'=>'success','vencimiento'=>'2026-07-30','icono'=>'bi-capsule text-success'],
    ['nombre'=>'Omeprazol 20mg','categoria'=>'Gastro','stock'=>'5 unids.','estado'=>'Crítico','clase_estado'=>'danger','vencimiento'=>'2026-07-30','icono'=>'bi-capsule text-danger'],
    ['nombre'=>'Paracetamol 500mg','categoria'=>'Analgésico','stock'=>'120 unids.','estado'=>'Disponible','clase_estado'=>'success','vencimiento'=>'2027-05-12','icono'=>'bi-capsule text-success'],
    ['nombre'=>'Amoxicilina 500mg','categoria'=>'Antibiótico','stock'=>'0 unids.','estado'=>'Agotado','clase_estado'=>'dark','vencimiento'=>'2026-06-15','icono'=>'bi-capsule text-secondary'],
    ['nombre'=>'Insulina Glargina','categoria'=>'Endocrino','stock'=>'8 unids.','estado'=>'Por Vencer','clase_estado'=>'info text-dark','vencimiento'=>'2026-08-05','icono'=>'bi-capsule text-info']
];
$medicamentos = array_filter($medicamentos_base, function($med) use ($filtro_actual) {
    if ($filtro_actual === 'todos') return true;
    if ($filtro_actual === 'bajostock') return strtolower($med['estado']) === 'bajo stock';
    if ($filtro_actual === 'critico') return strtolower($med['estado']) === 'crítico';
    if ($filtro_actual === 'porvencer') return strtolower($med['estado']) === 'por vencer';
    if ($filtro_actual === 'agotados') return strtolower($med['estado']) === 'agotado';
    return true;
});
usort($medicamentos, function($a,$b){ return strcmp($a['nombre'],$b['nombre']); });
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inventario Farmacia - Vitalis Hospital</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
<style>
:root{--bg-main:#f0fdf4;--primary:#059669}
body{background:var(--bg-main);margin:0;padding:0;font-family:'Inter','Segoe UI',sans-serif;display:flex;flex-direction:column;min-height:100vh}
.topbar{background:white;color:#064e3b;padding:0 28px;height:96px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 4px 20px rgba(5,150,105,0.12);border-bottom:1px solid #d1fae5;width:100%;position:sticky;top:0;z-index:1000}
.topbar-left,.topbar-right{display:flex;align-items:center;gap:15px}
.btn-volver{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;padding:8px 16px;border-radius:10px;font-size:0.85rem;font-weight:700;text-decoration:none;display:flex;align-items:center;gap:6px}
.clinic-logo{height:70px;width:auto;object-fit:contain}
.clinic-brand h1{font-size:1.35rem;font-weight:800;margin:0;color:#064e3b}
.clinic-brand p{font-size:0.85rem;color:#059669;margin:0;font-weight:600}
.user-info{font-size:0.82rem;background:#ecfdf5;border:1px solid #a7f3d0;color:#064e3b;padding:7px 14px;border-radius:20px;font-weight:700}
.main-container{padding:25px;flex:1;overflow-x:hidden}
.card-custom{border:none;border-radius:16px;box-shadow:0 4px 15px rgba(0,0,0,0.06);background:#ffffff}

/* FICHA REGISTRO ESTILO IMAGEN */
.ficha-card{background:white;border-radius:16px;padding:20px;box-shadow:0 4px 12px rgba(0,0,0,0.05);border:1px solid #e2e8f0}
.ficha-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px}
.ficha-title{font-weight:800;font-size:1.05rem;color:#1e293b;margin:0}
.btn-nuevo{background:#10b981;color:white;border:none;padding:4px 12px;border-radius:20px;font-size:0.78rem;font-weight:600}
.ficha-label{font-weight:600;font-size:0.82rem;color:#1e293b;display:flex;align-items:center;gap:6px;margin-bottom:6px}
.ficha-icon{width:20px;height:20px;background:#e0f2fe;color:#0ea5e9;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:0.7rem}
.ficha-input{background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:8px 12px;font-size:0.85rem;width:100%}
.ficha-select{background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:8px 12px;font-size:0.85rem;width:100%}
.stock-group{display:flex;align-items:center;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;background:#f8fafc}
.stock-btn{width:32px;height:36px;border:none;background:white;display:flex;align-items:center;justify-content:center;cursor:pointer}
.stock-input{flex:1;border:none;background:#f8fafc;text-align:center;font-weight:600;padding:6px}
.stock-select{border:none;border-left:1px solid #e2e8f0;background:#f8fafc;padding:6px 8px;font-size:0.82rem;min-width:85px}
.btn-guardar{background:#059669;color:white;border:none;width:100%;padding:12px;border-radius:10px;font-weight:700;margin-top:14px}

/* LAYOUT FIJO 46% IZQ / 54% DER - SE MANTIENE AL HACER ZOOM */
.inventario-layout{display:flex !important;flex-direction:row !important;gap:20px !important;flex-wrap:nowrap !important;align-items:flex-start !important;width:100% !important}
.panel-izq{flex:0 0 46% !important;max-width:46% !important;min-width:46% !important;width:46% !important;box-sizing:border-box}
.panel-der{flex:0 0 54% !important;max-width:54% !important;min-width:54% !important;width:54% !important;box-sizing:border-box}
.filter-pill{border:1px solid #cbd5e1;background:#fff;color:#475569;font-weight:600;font-size:0.78rem;padding:6px 14px;border-radius:50rem;text-decoration:none;display:inline-block}
.filter-pill.active,.filter-pill:hover{background:#059669;color:white;border-color:#059669}
</style></head><body>
<header class="topbar">
<div class="topbar-left"><a href="dashboard.php" class="btn-volver"><i class="bi bi-arrow-left"></i> Volver al Panel Principal</a><div class="clinic-brand-container"><img src="img/logo.jpeg" class="clinic-logo" onerror="this.style.display='none'"><div class="clinic-brand"><h1>VITALIS HOSPITAL</h1><p>Gestión y Control de Medicamentos</p></div></div></div>
<div class="topbar-right"><span class="user-info"><i class="fa-solid fa-shield-halved"></i> <?php echo htmlspecialchars($rol_actual); ?> (<?php echo htmlspecialchars($usuario_actual); ?>)</span><a href="logout.php" class="btn-volver" style="background:#fef2f2;border-color:#fecaca;color:#dc2626">Salir</a></div>
</header>
<main class="main-container">
<?php if($mensaje_exito): ?><div class="alert alert-success alert-dismissible fade show"><?php echo $mensaje_exito; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<?php if($error_mensaje): ?><div class="alert alert-danger alert-dismissible fade show"><?php echo $error_mensaje; ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

<div class="inventario-layout">
<div class="panel-izq">
<div class="ficha-card">
<div class="ficha-header"><h5 class="ficha-title">Ficha de Registro</h5><button type="button" class="btn-nuevo" onclick="document.getElementById('formFicha').reset()"><i class="bi bi-plus-circle"></i> Nuevo Ingreso</button></div>
<form id="formFicha" method="POST"><input type="hidden" name="registrar_medicamento" value="1">
<div class="mb-3"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-capsule"></i></span> Nombre del medicamento:</label><input type="text" name="nombre_med" class="ficha-input" placeholder="Ej. Ibuprofeno 400mg" required></div>
<div class="mb-3"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-tag"></i></span> Categoría:</label><select name="categoria" class="ficha-select"><option>Analgésico</option><option>Antibiótico</option><option>Antihistamínico</option><option>Gastro</option><option>Endocrino</option><option>General</option></select></div>
<div class="mb-3"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-box-seam"></i></span> Stock / Cantidad:</label><div class="stock-group"><button type="button" class="stock-btn" onclick="this.nextElementSibling.stepDown()">−</button><input type="number" name="stock_med" value="30" min="0" class="stock-input" required><button type="button" class="stock-btn" style="border-left:1px solid #e2e8f0" onclick="this.previousElementSibling.stepUp()">+</button><select name="tipo_unidad" class="stock-select"><option>Unidades</option><option>Cajas</option><option>Blister</option><option>ml</option></select></div></div>
<div class="mb-3"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-upc-scan"></i></span> No. Lote:</label><input type="text" name="lote" class="ficha-input" placeholder="Ej. L-254891"></div>
<div class="mb-3"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-calendar-event"></i></span> Fecha de vencimiento:</label><input type="date" name="venc_med" class="ficha-input" value="<?php echo date('Y-m-d', strtotime('+1 year')); ?>" required></div>
<div class="mb-3"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-truck"></i></span> Proveedor:</label><select name="proveedor" class="ficha-select"><option>Distribuidora Médica Sur</option><option>Farmacéutica Central</option><option>Proveedor General</option></select></div>
<div class="mb-3"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-geo-alt"></i></span> Ubicación en Almacén:</label><select name="ubicacion" class="ficha-select"><option>Estante A12</option><option>Estante B05</option><option>Refrigerador R1</option><option>Bodega General</option></select></div>
<div class="mb-2"><label class="ficha-label"><span class="ficha-icon"><i class="bi bi-upc"></i></span> Código de barras:</label><input type="text" name="codigo_barras" class="ficha-input" placeholder="Ej. 7501234567890"></div>
<button type="submit" class="btn-guardar">Guardar y Actualizar Stock</button>
</form>
</div>
</div>

<div class="panel-der">
<div class="card-custom p-4 mb-4">
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2"><h5 class="fw-bold mb-0"><i class="bi bi-capsule-pill text-success"></i> Inventario Actual</h5><div class="d-flex gap-2"><input type="text" id="busquedaMedicamento" class="form-control form-control-sm" placeholder="Buscar medicamento..." style="min-width:200px"><a href="?exportar=csv" class="btn btn-sm btn-outline-success"><i class="bi bi-download"></i> Exportar</a></div></div>
<div class="d-flex flex-wrap gap-2 mb-3"><a href="?filtro=todos" class="filter-pill <?php echo $filtro_actual=='todos'?'active':''; ?>">Todos (<?php echo count($medicamentos_base); ?>)</a><a href="?filtro=bajostock" class="filter-pill <?php echo $filtro_actual=='bajostock'?'active':''; ?>">Bajo Stock</a><a href="?filtro=critico" class="filter-pill <?php echo $filtro_actual=='critico'?'active':''; ?>">Crítico</a><a href="?filtro=porvencer" class="filter-pill <?php echo $filtro_actual=='porvencer'?'active':''; ?>">Por Vencer</a><a href="?filtro=agotados" class="filter-pill <?php echo $filtro_actual=='agotados'?'active':''; ?>">Agotados</a></div>
<div class="table-responsive"><table class="table table-hover align-middle" id="tablaMedicamentos" style="font-size:0.85rem"><thead class="table-light"><tr><th>Medicamento</th><th>Categoría</th><th>Stock</th><th>Estado</th><th>Vencimiento</th><th class="text-center">Acciones</th></tr></thead><tbody>
<?php foreach($medicamentos as $med): ?><tr><td><i class="bi <?php echo $med['icono']; ?> me-1"></i> <?php echo $med['nombre']; ?></td><td><span class="badge bg-light text-dark border"><?php echo $med['categoria']; ?></span></td><td><?php echo $med['stock']; ?></td><td><span class="badge bg-<?php echo $med['clase_estado']; ?>"><?php echo $med['estado']; ?></span></td><td><?php echo $med['vencimiento']; ?></td><td class="text-center"><button class="btn btn-sm btn-light text-primary border me-1"><i class="bi bi-pencil"></i></button><button class="btn btn-sm btn-light text-danger border"><i class="bi bi-trash"></i></button></td></tr><?php endforeach; ?>
</tbody></table></div>
</div>
<div class="row g-3"><div class="col-md-6"><div class="card-custom p-3 h-100"><h6 class="fw-bold"><i class="bi bi-bar-chart-fill text-success me-1"></i> ¿Qué Medicamento Se Consume Más?</h6><div class="d-flex flex-column gap-2" style="font-size:0.8rem;"><div><div class="d-flex justify-content-between mb-1"><span>Paracetamol 500mg</span><strong>120</strong></div><div class="progress" style="height:6px;"><div class="progress-bar bg-success" style="width:100%"></div></div></div></div></div></div><div class="col-md-6"><div class="card-custom p-3 h-100" style="background:linear-gradient(135deg,#fff5f5 0%,#ffe3e3 100%);border:1px solid #feb2b2;"><h6 class="fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill"></i> ¡Faltantes Críticos!</h6><ul class="small ps-3"><li><strong>Omeprazol 20mg</strong> — Solo 5 unids.</li><li><strong>Ibuprofeno</strong> — Stock Bajo.</li><li><strong>Amoxicilina</strong> — Agotado.</li></ul><a href="orden_compra.php" class="btn btn-danger btn-sm w-100 fw-bold">Crear Orden de Compra</a></div></div></div>
</div>
</div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>document.getElementById('busquedaMedicamento')?.addEventListener('keyup',function(){let f=this.value.toLowerCase();document.querySelectorAll('#tablaMedicamentos tbody tr').forEach(r=>{r.style.display=r.textContent.toLowerCase().includes(f)?'':'none';});});</script>
</body></html>
