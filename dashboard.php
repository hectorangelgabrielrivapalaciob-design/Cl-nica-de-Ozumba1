<?php
session_start();
if (isset($_GET['logout'])) {
    $_SESSION = array();
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
    }
    session_destroy();
    header("Location: login.php");
    exit();
}
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }
require_once 'conexion.php';
$rol_actual = $_SESSION['rol'] ?? $_SESSION['rol_usuario'] ?? 'Admin';
$es_doctor = (stripos(strtolower($rol_actual),'doctor')!==false) || ($_SESSION['es_doctor'] ?? false);
$es_admin = !$es_doctor;
try { $pdo->exec("USE hospital_riva_palacio"); } catch(Exception $e){}

if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['accion_cita'])){
 $dia=intval($_POST['inputDia'] ?? 1); 
 $pac=trim($_POST['inputPaciente'] ?? ''); 
 $tipo=$_POST['inputEspecialidad']??'Primera vez';
 $estatus=$_POST['inputEstatus']??'Por atender';
 $fecha=sprintf("2026-%02d-%02d 10:00:00", date('m'), $dia);
 try{ 
     $pdo->prepare("INSERT INTO citas (nombre_paciente, telefono, fecha_hora, consultorio, tipo_cita, medico_asignado, estado_clinico, prioridad, motivo_consulta, estatus) VALUES (?, '5512345678', ?, 'Consultorio 1', ?, 'Dr. General', 'Estable', 'Media', ?, ?)")->execute([$pac,$fecha,$tipo,$tipo,$estatus]); 
     $existe = $pdo->prepare("SELECT id_paciente FROM pacientes WHERE nombre = ? LIMIT 1");
     $existe->execute([$pac]);
     if(!$existe->fetch()){
       $pdo->prepare("INSERT INTO pacientes (nombre, apellidos, edad, genero, telefono, tipo_sangre, alergias, estado_clinico, fecha_registro, estado) VALUES (?, '', 0, 'Masculino', '', 'O+', 'Ninguna', 'Estable', NOW(), 'Activo')")->execute([$pac]);
     }
 }catch(Exception $e){}
 header("Location: dashboard.php"); exit();
}

$total_citas=0;$total_pacientes=0;$total_doctores=25;$doctores_ocupados=0;$total_hab=45;$hab_ocupadas=0;
$lista_citas_db=[];$lista_hab=[];$lista_meds=[];$alertas_bajo=[];$alertas_venc=[];$lista_lab=[];$lista_estados_clinicos=[];
try{
    // CONSERVANDO TUS 4 PACIENTES REGISTRADOS - cuenta todo sin filtro estado para no borrarlos
    $total_citas=(int)$pdo->query("SELECT COUNT(*) FROM citas")->fetchColumn();
    $total_pacientes=(int)$pdo->query("SELECT COUNT(*) FROM pacientes")->fetchColumn();
    try{ $total_doctores=(int)$pdo->query("SELECT COUNT(*) FROM doctores")->fetchColumn(); if($total_doctores==0) $total_doctores=25; $doctores_ocupados=(int)$pdo->query("SELECT COUNT(*) FROM doctores WHERE estatus IN ('En Consulta','En Cirugía','Ocupado')")->fetchColumn(); }catch(Exception $e){$total_doctores=25;}
    try{ 
        $total_hab=(int)$pdo->query("SELECT COUNT(*) FROM habitaciones")->fetchColumn(); 
        if($total_hab==0) $total_hab=45; 
        $hab_ocupadas=(int)$pdo->query("SELECT COUNT(*) FROM habitaciones WHERE estado='Ocupada'")->fetchColumn(); 
        // Si quieres que inicie 45/0, asegurate que en tu BD todas esten en Disponible
    }catch(Exception $e){$total_hab=45; $hab_ocupadas=0;}
    $lista_citas_db=$pdo->query("SELECT id_cita,nombre_paciente,fecha_hora,estatus,estado_clinico FROM citas ORDER BY fecha_hora DESC LIMIT 150")->fetchAll(PDO::FETCH_ASSOC);
    // PANEL HABITACIONES COMO ANTES - CON NUMERO DE CAMA
    $lista_hab=$pdo->query("SELECT h.id_habitacion,h.numero,h.tipo,h.estado,p.nombre,p.apellidos FROM habitaciones h LEFT JOIN pacientes p ON h.id_paciente=p.id_paciente ORDER BY h.numero ASC LIMIT 45")->fetchAll(PDO::FETCH_ASSOC);
    $lista_estados_clinicos=$pdo->query("SELECT p.id_paciente,p.nombre,p.apellidos,p.estado_clinico,p.historial_resumen,d.nombre as doctor_nombre,h.numero as habitacion FROM pacientes p LEFT JOIN habitaciones h ON h.id_paciente=p.id_paciente LEFT JOIN doctores d ON p.id_doctor=d.id_doctor WHERE p.estado='Activo' ORDER BY p.id_paciente DESC LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
    if(empty($lista_estados_clinicos)){
      $lista_estados_clinicos=$pdo->query("SELECT h.id_habitacion as id_paciente,p.nombre,p.apellidos,h.estado_clinico,p.nombre as historial_resumen,d.nombre as doctor_nombre,h.numero as habitacion FROM habitaciones h LEFT JOIN pacientes p ON h.id_paciente=p.id_paciente LEFT JOIN doctores d ON h.id_doctor=d.id_doctor WHERE h.estado='Ocupada' LIMIT 50")->fetchAll(PDO::FETCH_ASSOC);
    }
    try{ $lista_meds=$pdo->query("SELECT nombre,stock,estado,vencimiento FROM inventario_farmacia ORDER BY stock ASC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC); }catch(Exception $e){ $lista_meds=$pdo->query("SELECT nombre,stock,estado,vencimiento FROM medicamentos ORDER BY stock ASC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC); }
    try{ $alertas_bajo=$pdo->query("SELECT nombre,stock FROM inventario_farmacia WHERE stock<=15 ORDER BY stock ASC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC); }catch(Exception $e){ $alertas_bajo=$pdo->query("SELECT nombre,stock FROM medicamentos WHERE stock<=15 ORDER BY stock ASC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC); }
    try{ $alertas_venc=$pdo->query("SELECT nombre,vencimiento,DATEDIFF(vencimiento,CURDATE()) as dias FROM inventario_farmacia WHERE vencimiento <= DATE_ADD(CURDATE(), INTERVAL 60 DAY) ORDER BY vencimiento ASC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC); }catch(Exception $e){ $alertas_venc=$pdo->query("SELECT nombre,vencimiento FROM medicamentos WHERE vencimiento <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) ORDER BY vencimiento ASC LIMIT 8")->fetchAll(PDO::FETCH_ASSOC); }
    try{ $lista_lab=$pdo->query("SELECT id_paciente,tipo_estudio,estatus,resultado,fecha_solicitud FROM laboratorio ORDER BY fecha_solicitud DESC LIMIT 20")->fetchAll(PDO::FETCH_ASSOC);}catch(Exception $e){$lista_lab=[];}
}catch(Exception $e){}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes"><title>Dashboard - Clinica Ozumba</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{--primary-gradient:linear-gradient(135deg,#065f46 0%,#059669 50%,#10b981 100%);--border:#d1fae5}
*{box-sizing:border-box;margin:0;padding:0;font-family:'Inter',sans-serif}
html,body{width:100%;overflow-x:hidden}
body{background:linear-gradient(135deg,#ecfdf5,#d1fae5,#a7f3d0);color:#064e3b;min-height:100vh}
.topbar{background:white;height:96px;padding:0 28px;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:1000;box-shadow:0 4px 20px rgba(5,150,105,0.12);border-bottom:1px solid var(--border)}
.topbar .logo{height:70px}
.menu-toggle{background:var(--primary-gradient);border:none;color:white;width:48px;height:48px;border-radius:12px;cursor:pointer;font-size:1.2rem}
.role-badge{background:#ecfdf5;border:1px solid #a7f3d0;padding:7px 14px;border-radius:20px;font-size:0.82rem;font-weight:700}
.btn-cerrar{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:9px 18px;border-radius:10px;font-weight:700;text-decoration:none;display:flex;gap:8px;font-size:0.85rem}
.sidebar-overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.45);z-index:1001;display:none}.sidebar-overlay.active{display:block}
.hamburger-menu{position:fixed;top:0;left:-340px;width:320px;height:100%;background:white;z-index:1002;transition:left 0.3s;overflow-y:auto}
.hamburger-menu.active{left:0}
.menu-header{padding:18px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center}
.menu-header img{height:42px}
.menu-list{list-style:none;padding:12px}
.menu-list a{display:flex;gap:12px;padding:12px 14px;color:#065f46;text-decoration:none;border-radius:12px;font-weight:600;font-size:0.9rem}
.menu-list a:hover{background:#ecfdf5}
.menu-list a i{width:20px;color:#059669}
.menu-section{font-size:0.7rem;font-weight:800;color:#6b7280;text-transform:uppercase;padding:14px 14px 4px}
.main-container{padding:22px 28px;width:100%;max-width:100%;margin:0 auto}
.metrics-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px;margin-bottom:22px}
.metric-card{background:white;border-radius:16px;padding:16px;border:1px solid var(--border);position:relative;min-width:0}
.metric-card::before{content:'';position:absolute;top:0;left:0;width:100%;height:4px;background:var(--primary-gradient);border-radius:16px 16px 0 0}
.metric-card-top{display:flex;align-items:center;gap:10px;margin-bottom:8px}
.metric-card .icon{width:44px;height:44px;min-width:44px;border-radius:12px;background:#ecfdf5;display:flex;align-items:center;justify-content:center;color:#059669;font-size:1.2rem}
.metric-card h3{font-size:0.85rem;color:#064e3b;font-weight:800;text-transform:uppercase}
.metric-card .value{font-size:2rem;font-weight:800;color:#064e3b;line-height:1}
.metric-card .sub{font-size:0.68rem;color:#6b7280;margin-top:4px}
.dashboard-grid-main{display:grid;grid-template-columns:minmax(0,2.2fr) minmax(0,1fr);gap:20px;margin-bottom:20px}
.dashboard-grid-bottom{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
.card{background:white;border-radius:14px;border:1px solid var(--border);padding:18px;width:100%;min-width:0;overflow:hidden}
.card-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;padding-bottom:10px;border-bottom:1px solid var(--border);flex-wrap:wrap;gap:10px}
.card-header h2{font-size:1rem;font-weight:800;display:flex;gap:8px;align-items:center}
.agenda-form{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;background:#f8fffe;border:1px solid #d1fae5;padding:10px;border-radius:10px}
.agenda-form input,.agenda-form select{padding:8px 10px;border:1px solid #a7f3d0;border-radius:8px;font-size:0.85rem;flex:1;min-width:110px}
.btn-agregar{background:var(--primary-gradient);color:white;border:none;padding:8px 16px;border-radius:8px;font-weight:700;cursor:pointer}
.calendar-table{width:100%;border-collapse:collapse;font-size:0.85rem;table-layout:fixed}
.calendar-table th{padding:8px;color:#6b7280;font-size:0.72rem;text-transform:uppercase}
.calendar-table td{border:1px solid #f0f5f1;padding:5px;height:82px;vertical-align:top;background:white;cursor:pointer}
.calendar-table td:hover{background:#f0fdf4}
.day-num{font-weight:800;font-size:0.9rem}
.calendar-event-badge{display:block;font-size:0.62rem;padding:2px 5px;border-radius:5px;margin-top:2px;color:white;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.badge-atendida{background:#10b981}.badge-por-atender{background:#f59e0b}.badge-no-atendida{background:#ef4444}.badge-urgencia{background:#dc2626}.badge-en-espera{background:#3b82f6}.badge-cancelada{background:#9ca3af}
.hab-card{padding:10px 12px;border-radius:10px;margin-bottom:8px;border:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;font-size:0.85rem}
.hab-card.disponible{background:#f0fdf4;border-left:4px solid #10b981}
.hab-card.ocupada{background:#fef2f2;border-left:4px solid #ef4444}
.badge{padding:3px 9px;border-radius:12px;font-size:0.68rem;font-weight:800}
.badge-success{background:#dcfce7;color:#166534}.badge-warning{background:#fef3c7;color:#92400e}.badge-danger{background:#fee2e2;color:#991b1b}
.scroll-panel{max-height:380px;overflow-y:auto}
.scroll-panel-small{max-height:280px;overflow-y:auto}
.clinico-card{border:1px solid var(--border);border-radius:12px;padding:10px;margin-bottom:8px;background:#f8fffe}
.legend{display:flex;gap:10px;flex-wrap:wrap;margin:10px 0;font-size:0.68rem}
.dot{width:10px;height:10px;border-radius:3px;display:inline-block}
@media(max-width:1200px){.dashboard-grid-main{grid-template-columns:1fr}.dashboard-grid-bottom{grid-template-columns:1fr}.metrics-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:640px){.metrics-grid{grid-template-columns:1fr}.topbar{height:78px;padding:0 12px}.topbar .logo{height:48px}.main-container{padding:12px}.agenda-form{flex-direction:column}}
</style></head><body>
<header class="topbar">
<div style="display:flex;align-items:center;gap:18px">
<button class="menu-toggle" id="menuToggle"><i class="fa-solid fa-bars"></i></button>
<img src="img/logo.jpeg" alt="logo" class="logo">
</div>
<div style="display:flex;align-items:center;gap:12px">
<span class="role-badge"><i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['usuario']); ?> | <?php echo $es_admin?'Admin':'Doctor'; ?></span>
<a href="dashboard.php?logout=1" class="btn-cerrar"><i class="fa-solid fa-right-from-bracket"></i> Salir</a>
</div>
</header>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
<nav class="hamburger-menu" id="hamburgerMenu">
<div class="menu-header">
<img src="img/logo.jpeg" alt="logo">
<button id="menuClose" style="background:none;border:none;font-size:1.3rem;cursor:pointer"><i class="fa-solid fa-xmark"></i></button>
</div>
<ul class="menu-list">
<div class="menu-section">Principal</div>
<li><a href="dashboard.php"><i class="fa-solid fa-house"></i> Inicio / Agenda</a></li>
<li><a href="citas.php"><i class="fa-solid fa-calendar-check"></i> Control de Citas</a></li>
<li><a href="pacientes.php"><i class="fa-solid fa-hospital-user"></i> Control de Pacientes</a></li>
<div class="menu-section">Atencion Medica</div>
<li><a href="recetas.php"><i class="fa-solid fa-prescription-bottle-medical"></i> Expedicion de Recetas</a></li>
<li><a href="doctores.php"><i class="fa-solid fa-user-doctor"></i> Estatus de Doctores</a></li>
<?php if($es_admin): ?><li><a href="habitaciones.php"><i class="fa-solid fa-bed"></i> Habitaciones</a></li><?php endif; ?>
<div class="menu-section">Gestion</div>
<?php if($es_admin): ?>
<li><a href="inventario.php"><i class="fa-solid fa-pills"></i> Inventario / Farmacia</a></li>
<li><a href="facturacion.php"><i class="fa-solid fa-file-invoice-dollar"></i> Facturacion</a></li>
<li><a href="laboratorio.php"><i class="fa-solid fa-flask-vial"></i> Laboratorio</a></li>
<?php endif; ?>
<li><a href="bitacora.php"><i class="fa-solid fa-clipboard-list"></i> Bitacora</a></li>
<li style="margin-top:14px"><a href="dashboard.php?logout=1" style="color:#ef4444"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesion</a></li>
</ul>
</nav>

<main class="main-container">
<div class="metrics-grid">
<div class="metric-card">
<div class="metric-card-top"><div class="icon"><i class="fa-solid fa-calendar-check"></i></div><h3>Citas Totales</h3></div>
<div class="value"><?php echo $total_citas; ?></div><div class="sub">Solo Control de Citas</div>
</div>
<div class="metric-card">
<div class="metric-card-top"><div class="icon"><i class="fa-solid fa-hospital-user"></i></div><h3>Pacientes Activos</h3></div>
<div class="value"><?php echo $total_pacientes; ?></div><div class="sub">Tus 4 pacientes conservados</div>
</div>
<div class="metric-card">
<div class="metric-card-top"><div class="icon"><i class="fa-solid fa-user-doctor"></i></div><h3>Cuerpo Medico</h3></div>
<div class="value"><?php echo $total_doctores; ?> <small style="font-size:0.85rem;color:#6b7280">/ <?php echo $doctores_ocupados; ?></small></div><div class="sub"><?php echo $doctores_ocupados; ?> ocupados</div>
</div>
<div class="metric-card">
<div class="metric-card-top"><div class="icon"><i class="fa-solid fa-bed"></i></div><h3>Camas Libres</h3></div>
<div class="value"><?php echo $total_hab; ?> <small style="font-size:0.85rem;color:#6b7280">/ <?php echo $hab_ocupadas; ?></small></div><div class="sub"><?php echo ($total_hab-$hab_ocupadas); ?> libres - <?php echo $hab_ocupadas; ?> ocupadas</div>
</div>
</div>

<div class="dashboard-grid-main">
<div class="card">
<div class="card-header"><h2><i class="fa-solid fa-calendar-days" style="color:#059669"></i> Agenda Interactiva</h2><div style="display:flex;gap:8px"><button id="prevMonth" style="padding:6px 10px;border:1px solid #d1fae5;border-radius:8px;background:white;cursor:pointer"><i class="fa-solid fa-chevron-left"></i></button><div id="currentMonthYear" style="font-weight:800"></div><button id="nextMonth" style="padding:6px 10px;border:1px solid #d1fae5;border-radius:8px;background:white;cursor:pointer"><i class="fa-solid fa-chevron-right"></i></button></div></div>
<div class="legend">
<span><i class="dot" style="background:#10b981"></i> Atendida</span>
<span><i class="dot" style="background:#f59e0b"></i> Por atender</span>
<span><i class="dot" style="background:#ef4444"></i> No atendida</span>
<span><i class="dot" style="background:#dc2626"></i> Urgencia</span>
<span><i class="dot" style="background:#3b82f6"></i> En espera</span>
<span><i class="dot" style="background:#9ca3af"></i> Cancelada</span>
</div>
<form method="POST" class="agenda-form">
<input type="hidden" name="accion_cita" value="1">
<input type="number" name="inputDia" id="inputDia" placeholder="Dia (1-31)" min="1" max="31" required>
<input type="text" name="inputPaciente" id="inputPaciente" placeholder="Nombre Paciente" required>
<select name="inputEspecialidad">
<option value="Primera vez">Primera vez</option>
<option value="Continuidad">Continuidad</option>
<option value="Control">Control</option>
<option value="Urgencia">Urgencia</option>
</select>
<select name="inputEstatus">
<option value="Por atender">Por atender</option>
<option value="Atendida">Atendida</option>
<option value="No atendida">No atendida</option>
<option value="Urgencia">Urgencia</option>
<option value="En espera">En espera</option>
<option value="Cancelada">Cancelada</option>
</select>
<button type="submit" class="btn-agregar"><i class="fa-solid fa-plus"></i> Agregar</button>
</form>
<table class="calendar-table"><thead><tr><th>Dom</th><th>Lun</th><th>Mar</th><th>Mie</th><th>Jue</th><th>Vie</th><th>Sab</th></tr></thead><tbody id="calendarBody"></tbody></table>
</div>

<div>
<div class="card" style="margin-bottom:18px">
<div class="card-header"><h2><i class="fa-solid fa-bed" style="color:#059669"></i> Habitaciones y Estatus de Camas</h2></div>
<div class="scroll-panel">
<?php 
// REGRESADO COMO ANTES - CON NUMERO DE CAMA
foreach($lista_hab as $h){ 
  $num = $h['numero'] ?? $h['id_habitacion'];
  $tipo = $h['tipo'] ?? 'General';
  $estado = $h['estado'] ?? 'Disponible';
  $ocup = ($estado=='Ocupada');
  $nom = trim(($h['nombre']??'').' '.($h['apellidos']??''));
  if(!$ocup) $nom = 'Disponible';
  echo "<div class='hab-card ".($ocup?'ocupada':'disponible')."'><div><strong>Cama #".htmlspecialchars($num)."</strong> - ".htmlspecialchars($tipo)."<br><small>".htmlspecialchars($nom)."</small></div><span class='badge ".($ocup?'badge-danger':'badge-success')."'>".htmlspecialchars($estado)."</span></div>";
} 
if(empty($lista_hab)) echo "<div style='padding:12px;color:#6b7280'>Sin camas registradas - Verifica tabla habitaciones</div>"; 
?>
</div>
<div style="font-size:0.7rem;color:#059669;margin-top:8px;text-align:center"><i class="fa-solid fa-rotate"></i> <?php echo $total_hab; ?> camas totales - <?php echo $hab_ocupadas; ?> ocupadas - Se actualiza conforme asignas</div>
</div>

<div class="card" style="margin-bottom:18px">
<div class="card-header"><h2><i class="fa-solid fa-heart-pulse" style="color:#ef4444"></i> Estados Clinicos Pacientes Activos</h2></div>
<div class="scroll-panel">
<?php foreach($lista_estados_clinicos as $c){
  $nom=trim(($c['nombre']??'').' '.($c['apellidos']??''));
  if(!$nom) continue;
  $estado=$c['estado_clinico']??'Estable';
  $badge=$estado=='Critico'?'badge-danger':($estado=='Estable'?'badge-success':'badge-warning');
  $doc=$c['doctor_nombre']??'Sin asignar';
  $hab=$c['habitacion']??'-';
  $hist=htmlspecialchars(substr($c['historial_resumen']??'Sin historial',0,90));
  echo "<div class='clinico-card'><div style='font-weight:800'>".htmlspecialchars($nom)." <small style='color:#6b7280'>Cama #{$hab}</small></div><div style='font-size:0.74rem;margin-top:4px'><span class='badge $badge'>{$estado}</span> Dr. {$doc}</div><div style='font-size:0.72rem;color:#4b5563;margin-top:6px'>Historial: {$hist}</div></div>";
} if(empty($lista_estados_clinicos)) echo "<div style='padding:12px;color:#6b7280'>Sin pacientes activos - Tus 4 pacientes apareceran aqui si estan en cama</div>"; ?>
</div>
</div>

<div class="card">
<div class="card-header"><h2><i class="fa-solid fa-flask" style="color:#7c3aed"></i> Laboratorio - Tiempo Real</h2></div>
<div class="scroll-panel">
<?php foreach($lista_lab as $lab){
  $res=$lab['resultado']??$lab['estatus']??'Pendiente';
  $color=(stripos($res,'positiv')!==false)?'badge-danger':((stripos($res,'negativ')!==false)?'badge-success':'badge-warning');
  echo "<div class='hab-card disponible'><div><strong>".htmlspecialchars($lab['tipo_estudio']??'Estudio')."</strong><br><small>ID Pac: ".($lab['id_paciente']??'')."</small></div><span class='badge $color'>".htmlspecialchars($res)."</span></div>";
} if(empty($lista_lab)) echo "<div style='padding:12px;color:#6b7280'>Sin resultados</div>"; ?>
</div>
</div>
</div>
</div>

<?php if($es_admin): ?>
<div class="dashboard-grid-bottom">
<div class="card"><div class="card-header"><h2><i class="fa-solid fa-pills" style="color:#059669"></i> Inventario Farmacia</h2></div>
<input type="text" id="busquedaFarmacia" placeholder="Buscar medicamento..." style="width:100%;padding:8px;border:1px solid #d1fae5;border-radius:8px;margin-bottom:10px;font-size:0.85rem">
<div class="scroll-panel-small"><table style="width:100%;font-size:0.85rem;border-collapse:collapse"><tr style="background:#f9fafb"><th style="text-align:left;padding:8px">Med</th><th>Stock</th><th>Estatus</th></tr>
<?php foreach($lista_meds as $m){ $b=$m['stock']<=5?'badge-danger':($m['stock']<=15?'badge-warning':'badge-success'); echo "<tr class='fila-med'><td style='padding:8px;border-bottom:1px solid #f3f4f6'>".htmlspecialchars($m['nombre'])."</td><td style='text-align:center'>".$m['stock']."</td><td style='text-align:center'><span class='badge $b'>".htmlspecialchars($m['estado'])."</span></td></tr>"; } ?>
</table></div></div>
<div class="card"><div class="card-header"><h2><i class="fa-solid fa-triangle-exclamation" style="color:#f59e0b"></i> Alertas Stock Bajo</h2></div><div class="scroll-panel-small">
<?php foreach($alertas_bajo as $ab){ echo "<div style='display:flex;justify-content:space-between;padding:10px;background:#fffbeb;border:1px solid #fde68a;border-radius:8px;margin-bottom:6px;font-size:0.85rem'><div><strong>".$ab['nombre']."</strong><br><small>Quedan ".$ab['stock']."</small></div><span class='badge badge-warning'>Bajo</span></div>"; } if(empty($alertas_bajo)) echo "<div style='padding:12px;color:#6b7280'>Sin alertas</div>"; ?>
</div></div>
<div class="card"><div class="card-header"><h2><i class="fa-solid fa-clock" style="color:#ef4444"></i> Proximos Vencimientos</h2></div><div class="scroll-panel-small">
<?php foreach($alertas_venc as $av){ $dias=$av['dias']??'--'; echo "<div style='display:flex;justify-content:space-between;padding:10px;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;margin-bottom:6px;font-size:0.85rem'><div><strong>".$av['nombre']."</strong><br><small>Vence: ".$av['vencimiento']."</small></div><span class='badge badge-danger'>".(is_numeric($dias)?$dias.' dias':'Vence')."</span></div>"; } if(empty($alertas_venc)) echo "<div style='padding:12px;color:#6b7280'>Sin vencimientos</div>"; ?>
</div></div>
</div>
<?php endif; ?>
</main>
<script>
const menuToggle=document.getElementById('menuToggle'),hamburgerMenu=document.getElementById('hamburgerMenu'),sidebarOverlay=document.getElementById('sidebarOverlay'),menuClose=document.getElementById('menuClose');
menuToggle.onclick=()=>{hamburgerMenu.classList.add('active');sidebarOverlay.classList.add('active');}
menuClose.onclick=sidebarOverlay.onclick=()=>{hamburgerMenu.classList.remove('active');sidebarOverlay.classList.remove('active');}
const citas=<?php echo json_encode($lista_citas_db); ?>;
let currentDate=new Date(2026,6,1);
function getBadgeClass(estatus, estado_clinico){
    let e=((estatus||'')+' '+(estado_clinico||'')).toLowerCase();
    if(e.includes('atendida') && !e.includes('no atendida')) return 'badge-atendida';
    if(e.includes('por atender') || e.includes('pendiente')) return 'badge-por-atender';
    if(e.includes('no atendida') || e.includes('no asist')) return 'badge-no-atendida';
    if(e.includes('urgencia') || e.includes('critico')) return 'badge-urgencia';
    if(e.includes('espera') || e.includes('confirmada')) return 'badge-en-espera';
    if(e.includes('cancelada')) return 'badge-cancelada';
    return 'badge-en-espera';
}
function renderCalendar(){
 const year=currentDate.getFullYear(),month=currentDate.getMonth();
 document.getElementById('currentMonthYear').textContent=currentDate.toLocaleDateString('es-MX',{month:'long',year:'numeric'});
 const firstDay=new Date(year,month,1).getDay(),daysInMonth=new Date(year,month+1,0).getDate();
 const body=document.getElementById('calendarBody');body.innerHTML='';let date=1;
 for(let i=0;i<6;i++){let row=document.createElement('tr');
  for(let j=0;j<7;j++){let cell=document.createElement('td');
   if(i===0&&j<firstDay){cell.innerHTML='';}
   else if(date>daysInMonth){cell.innerHTML='';}
   else{
    let dayNum=document.createElement('div');dayNum.className='day-num';dayNum.textContent=date;cell.appendChild(dayNum);
    citas.forEach(c=>{let d=new Date(c.fecha_hora);if(d.getDate()==date&&d.getMonth()==month&&d.getFullYear()==year){let b=document.createElement('span');b.className='calendar-event-badge '+getBadgeClass(c.estatus,c.estado_clinico);b.textContent=c.nombre_paciente.substring(0,18);cell.appendChild(b);}});
    cell.addEventListener('click',(function(d){return function(){document.getElementById('inputDia').value=d; document.getElementById('inputPaciente').focus();};})(date));
    date++;
   }
   row.appendChild(cell);
  }
  body.appendChild(row);if(date>daysInMonth) break;
 }
}
document.getElementById('prevMonth').onclick=()=>{currentDate.setMonth(currentDate.getMonth()-1);renderCalendar();}
document.getElementById('nextMonth').onclick=()=>{currentDate.setMonth(currentDate.getMonth()+1);renderCalendar();}
renderCalendar();
document.getElementById('busquedaFarmacia')?.addEventListener('keyup',function(){let f=this.value.toLowerCase();document.querySelectorAll('.fila-med').forEach(r=>{r.style.display=r.textContent.toLowerCase().includes(f)?'':'none';});});
</script>
</body></html>
