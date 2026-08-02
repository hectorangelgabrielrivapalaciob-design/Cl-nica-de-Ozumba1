<?php
session_start();
require_once 'conexion.php';
if(!isset($_SESSION['usuario'])){ header("Location: login.php"); exit(); }
$rol_actual = $_SESSION['rol'] ?? $_SESSION['rol_usuario'] ?? 'Admin';
if(strpos(strtolower($rol_actual),'admin')===false && strpos(strtolower($rol_actual),'doctor')===false){
    echo "<script>alert('No tienes permisos.'); window.location='dashboard.php';</script>"; exit();
}
$mensaje=""; $status="";
$doctores_fijos = [
 ['nombre'=>'Dr. Alejandro Ruiz','especialidad'=>'Cardiología'],
 ['nombre'=>'Dra. Sofía Martínez','especialidad'=>'Urgencias'],
 ['nombre'=>'Dr. Carlos Hernández','especialidad'=>'Medicina Interna'],
 ['nombre'=>'Dra. Kenia Benites','especialidad'=>'Pediatría'],
 ['nombre'=>'Dr. Miguel Ángel Torres','especialidad'=>'Cirugía'],
 ['nombre'=>'Dra. Ana Patricia Morales','especialidad'=>'Medicina Familiar'],
 ['nombre'=>'Dr. Jorge Luis Ramírez','especialidad'=>'Traumatología'],
 ['nombre'=>'Dra. Carmen Sánchez','especialidad'=>'Ginecología'],
 ['nombre'=>'Dr. Fernando Díaz','especialidad'=>'Neurología'],
 ['nombre'=>'Dra. Rosa Isela Castro','especialidad'=>'Oncología'],
 ['nombre'=>'Dr. Ricardo Ortiz','especialidad'=>'Cardiología'],
 ['nombre'=>'Dra. Gabriela Mendoza','especialidad'=>'Urgencias'],
 ['nombre'=>'Dr. Francisco Javier Luna','especialidad'=>'Medicina Interna'],
 ['nombre'=>'Dra. Beatriz Adriana Flores','especialidad'=>'Pediatría'],
 ['nombre'=>'Dr. Eduardo Vargas','especialidad'=>'Cirugía'],
 ['nombre'=>'Dra. Claudia Jimena Rojas','especialidad'=>'Ginecología'],
 ['nombre'=>'Dr. Mario Alberto Cruz','especialidad'=>'Traumatología'],
 ['nombre'=>'Dra. Daniela Navarro','especialidad'=>'Neurología'],
 ['nombre'=>'Dr. Héctor Gabriel Gallardo','especialidad'=>'Medicina General'],
 ['nombre'=>'Dra. Verónica Silva','especialidad'=>'Oncología'],
 ['nombre'=>'Dr. Sergio Armando Medina','especialidad'=>'Cardiología'],
 ['nombre'=>'Dra. Diana Laura Ríos','especialidad'=>'Urgencias'],
 ['nombre'=>'Dr. Roberto Carlos Espinoza','especialidad'=>'Medicina Interna'],
 ['nombre'=>'Dra. Mónica Estefanía Aguilar','especialidad'=>'Pediatría'],
 ['nombre'=>'Dr. Esteban Montero','especialidad'=>'Cirugía'],
];
try{
 $pdo->exec("CREATE TABLE IF NOT EXISTS habitaciones (id_habitacion INT AUTO_INCREMENT PRIMARY KEY, numero VARCHAR(10), tipo VARCHAR(50) DEFAULT 'General', estado VARCHAR(20) DEFAULT 'Disponible', id_paciente INT NULL, estado_clinico VARCHAR(20) DEFAULT 'Estable', alerta_emergencia VARCHAR(20) DEFAULT 'Ninguna', doctor_asignado VARCHAR(100) NULL)");
 $cols=$pdo->query("SHOW COLUMNS FROM habitaciones")->fetchAll(PDO::FETCH_COLUMN,0);
 if(!in_array('doctor_asignado',$cols)) $pdo->exec("ALTER TABLE habitaciones ADD COLUMN doctor_asignado VARCHAR(100) NULL");
 if(!in_array('alerta_emergencia',$cols)) $pdo->exec("ALTER TABLE habitaciones ADD COLUMN alerta_emergencia VARCHAR(20) DEFAULT 'Ninguna'");
 if(!in_array('estado_clinico',$cols)) $pdo->exec("ALTER TABLE habitaciones ADD COLUMN estado_clinico VARCHAR(20) DEFAULT 'Estable'");
 if(!in_array('id_paciente',$cols)) $pdo->exec("ALTER TABLE habitaciones ADD COLUMN id_paciente INT NULL");
 if(!in_array('numero',$cols)) $pdo->exec("ALTER TABLE habitaciones ADD COLUMN numero VARCHAR(10)");
 $total=(int)$pdo->query("SELECT COUNT(*) FROM habitaciones")->fetchColumn();
 if($total<45){ for($i=$total+1;$i<=45;$i++){ $tipo=($i<=10?'UCI':($i<=20?'Urgencias':'General')); $pdo->prepare("INSERT INTO habitaciones (numero,tipo,estado,estado_clinico,alerta_emergencia,doctor_asignado) VALUES (?,?,'Disponible','Estable','Ninguna','No asignado')")->execute([strval($i),$tipo]); } }
}catch(Exception $e){ $mensaje="Auto-fix: ".$e->getMessage(); $status="warning"; }

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['accion_cama'])){
 $id=intval($_POST['id_habitacion']); $acc=$_POST['accion_cama'];
 try{
  if($acc==='ocupar'){
   $nom=trim($_POST['nombre_paciente']??''); $est=trim($_POST['estado_clinico']??'Estable'); $alert=trim($_POST['alerta_emergencia']??'Ninguna'); $doc=trim($_POST['doctor_asignado']??'Dr. General');
   if($nom!==''){ $s=$pdo->prepare("SELECT id_paciente FROM pacientes WHERE nombre=? LIMIT 1"); $s->execute([$nom]); $p=$s->fetch(); if($p) $id_p=$p['id_paciente']; else{ try{$pdo->prepare("INSERT INTO pacientes (nombre,apellidos,edad,genero,telefono,tipo_sangre,alergias,estado_clinico,fecha_registro,estado) VALUES (?, '', 0,'Masculino','','O+','Ninguna',?,NOW(),'Activo')")->execute([$nom,$est]);}catch(Exception $e){$pdo->prepare("INSERT INTO pacientes (nombre,apellidos,edad,genero,telefono) VALUES (?, '', 0,'Masculino','')")->execute([$nom]);} $id_p=$pdo->lastInsertId(); } $pdo->prepare("UPDATE habitaciones SET estado='Ocupada',id_paciente=?,estado_clinico=?,alerta_emergencia=?,doctor_asignado=? WHERE id_habitacion=?")->execute([$id_p,$est,$alert,$doc,$id]); $mensaje="Cama #$id asignada a $nom"; $status="success"; }
  }elseif($acc==='editar'){ $est=trim($_POST['estado_clinico']??'Estable'); $alert=trim($_POST['alerta_emergencia']??'Ninguna'); $doc=trim($_POST['doctor_asignado']??''); $pdo->prepare("UPDATE habitaciones SET estado_clinico=?,alerta_emergencia=?,doctor_asignado=? WHERE id_habitacion=?")->execute([$est,$alert,$doc,$id]); $mensaje="Cama #$id actualizada"; $status="success"; }
  elseif($acc==='liberar'){ $pdo->prepare("UPDATE habitaciones SET estado='Disponible',id_paciente=NULL,estado_clinico='Estable',alerta_emergencia='Ninguna',doctor_asignado='No asignado' WHERE id_habitacion=?")->execute([$id]); $mensaje="Cama #$id liberada"; $status="success"; }
 }catch(PDOException $e){ $mensaje="Error: ".$e->getMessage(); $status="danger"; }
}
try{
 try{ $res=$pdo->query("SELECT h.*, p.nombre AS nombre_paciente, p.apellidos, p.edad, p.genero, p.tipo_sangre, p.alergias, p.telefono, p.fecha_registro FROM habitaciones h LEFT JOIN pacientes p ON h.id_paciente=p.id_paciente ORDER BY CAST(h.numero AS UNSIGNED) ASC"); $habs=$res->fetchAll(PDO::FETCH_ASSOC); }
 catch(Exception $e){ $res=$pdo->query("SELECT *, NULL as nombre_paciente, NULL as apellidos, NULL as edad, NULL as genero, NULL as tipo_sangre, NULL as alergias, NULL as telefono, NULL as fecha_registro FROM habitaciones ORDER BY CAST(numero AS UNSIGNED) ASC"); $habs=$res->fetchAll(PDO::FETCH_ASSOC); }
}catch(Exception $e){ $habs=[]; $mensaje=$e->getMessage(); $status="danger"; }
try{ $lista_pacientes=$pdo->query("SELECT CONCAT(nombre,' ',COALESCE(apellidos,'')) as nombre_completo FROM pacientes WHERE estado='Activo' LIMIT 100")->fetchAll(); }catch(Exception $e){ $lista_pacientes=[]; }
try{ $lista_doctores=$pdo->query("SELECT id_doctor,nombre,apellidos,especialidad FROM doctores ORDER BY nombre")->fetchAll(); }catch(Exception $e){ $lista_doctores=[]; }
$todos=array_merge($doctores_fijos,$lista_doctores);
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Vitalis - Habitaciones</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body{background:#f0fdf4;margin:0;font-family:'Segoe UI',sans-serif}
.topbar{background:white;color:#064e3b;padding:0 28px;height:96px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 4px 20px rgba(5,150,105,0.12);border-bottom:1px solid #d1fae5;position:sticky;top:0;z-index:1000}
.btn-volver{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;padding:8px 16px;border-radius:10px;font-weight:700;text-decoration:none;display:flex;gap:6px;align-items:center}
.clinic-logo{height:70px}
.card-hab{border:none;border-radius:14px;box-shadow:0 4px 15px rgba(0,0,0,0.06);overflow:hidden;transition:0.2s;background:white}
.card-hab:hover{transform:translateY(-3px)}
.border-disponible{border-top:6px solid #10b981}
.border-ocupada{border-top:6px solid #ef4444}
.border-urgente{border-top:6px solid #f59e0b;animation:blinkB 1s infinite}
.border-emergencia{border-top:6px solid #dc2626;animation:blinkB 0.5s infinite}
.parpadeo-urgente{animation:parpN 0.9s infinite}
.parpadeo-emergencia{animation:parpR 0.5s infinite}
@keyframes parpN{0%{background:#fff}50%{background:#ffedd5}100%{background:#fff}}
@keyframes parpR{0%{background:#fff}50%{background:#fecaca}100%{background:#fff}}
@keyframes blinkB{0%{opacity:1}50%{opacity:0.6}100%{opacity:1}}
</style></head><body>
<header class="topbar">
<div style="display:flex;align-items:center;gap:15px"><a href="dashboard.php" class="btn-volver"><i class="fa-solid fa-arrow-left"></i> Volver</a><img src="img/logo.jpeg" class="clinic-logo" onerror="this.style.display='none'"><div><h1 style="font-size:1.35rem;font-weight:800;margin:0;color:#064e3b">VITALIS HOSPITAL</h1><p style="margin:0;color:#059669;font-weight:600;font-size:0.85rem">Camas (<?php echo count($habs); ?>/45)</p></div></div>
<div style="display:flex;gap:10px;align-items:center"><span style="background:#ecfdf5;border:1px solid #a7f3d0;padding:7px 14px;border-radius:20px;font-weight:700;font-size:0.82rem"><i class="fa-solid fa-shield-halved"></i> <?php echo htmlspecialchars($rol_actual); ?></span><a href="logout.php" class="btn-volver" style="background:#fef2f2;border-color:#fecaca;color:#dc2626">Salir</a></div>
</header>
<main class="container-fluid py-4">
<?php if($mensaje): ?><div class="alert alert-<?php echo $status; ?> alert-dismissible fade show"><?php echo htmlspecialchars($mensaje); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
<div class="row g-3">
<?php foreach($habs as $hab):
 $ocup=$hab['estado']=='Ocupada'; $alert=strtolower(trim($hab['alerta_emergencia']??'ninguna'));
 if($alert=='emergencia') $cl='border-emergencia parpadeo-emergencia'; elseif($alert=='urgente') $cl='border-urgente parpadeo-urgente'; else $cl=$ocup?'border-ocupada':'border-disponible';
?>
<div class="col-md-6 col-lg-4 col-xl-3">
<div class="card card-hab <?php echo $cl; ?>"><div class="card-body">
<div class="d-flex justify-content-between"><h6 class="mb-0"><i class="fa-solid fa-bed" style="color:#059669"></i> Cama #<?php echo htmlspecialchars($hab['numero']); ?></h6><span class="badge <?php echo $ocup?'bg-danger':'bg-success'; ?>"><?php echo $hab['estado']; ?></span></div>
<small class="text-muted"><?php echo $hab['tipo']; ?> | <?php echo $hab['estado_clinico']; ?><?php if($alert!='ninguna' && $alert!=''): ?> | <span class="fw-bold text-<?php echo $alert=='emergencia'?'danger':'warning'; ?>">Alerta <?php echo $hab['alerta_emergencia']; ?></span><?php endif; ?></small>
<?php if($ocup): ?>
<hr class="my-2"><p class="mb-1"><strong>Paciente:</strong> <?php echo htmlspecialchars(trim(($hab['nombre_paciente']??'').' '.($hab['apellidos']??''))); ?></p><p class="mb-1"><strong>Doctor:</strong> <?php echo htmlspecialchars($hab['doctor_asignado']); ?></p>
<div class="d-flex gap-2 mt-3">
<button class="btn btn-primary btn-sm flex-fill" data-bs-toggle="modal" data-bs-target="#modalHistorial<?php echo $hab['id_habitacion']; ?>"><i class="fa-solid fa-clock-rotate-left"></i> Historial</button>
<button class="btn btn-warning btn-sm flex-fill" data-bs-toggle="modal" data-bs-target="#modalEditar<?php echo $hab['id_habitacion']; ?>"><i class="fa-solid fa-pen"></i> Editar</button>
</div>
<form method="POST" class="mt-2"><input type="hidden" name="id_habitacion" value="<?php echo $hab['id_habitacion']; ?>"><input type="hidden" name="accion_cama" value="liberar"><button class="btn btn-danger btn-sm w-100">Liberar</button></form>
<?php else: ?>
<p class="text-muted small mt-2">Disponible</p><button class="btn btn-success btn-sm w-100" style="background:#059669" data-bs-toggle="modal" data-bs-target="#modalOcupar<?php echo $hab['id_habitacion']; ?>"><i class="fa-solid fa-user-plus"></i> Asignar Paciente</button>
<?php endif; ?>
</div></div>
</div>

<div class="modal fade" id="modalOcupar<?php echo $hab['id_habitacion']; ?>" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="POST">
<div class="modal-header" style="background:#f0fdf4"><h5 class="modal-title">Asignar Cama #<?php echo $hab['numero']; ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
<input type="hidden" name="id_habitacion" value="<?php echo $hab['id_habitacion']; ?>"><input type="hidden" name="accion_cama" value="ocupar">
<div class="mb-2"><label class="fw-bold">Paciente</label><input type="text" name="nombre_paciente" class="form-control" list="listaPacientes" required></div>
<div class="mb-2"><label class="fw-bold">Estado Clínico</label><select name="estado_clinico" class="form-select"><option>Estable</option><option>Observación</option><option>Delicado</option><option>Crítico</option></select></div>
<div class="mb-2"><label class="fw-bold">Alerta</label><select name="alerta_emergencia" class="form-select"><option value="Ninguna">Ninguna</option><option value="Urgente">Urgente</option><option value="Emergencia">Emergencia</option></select></div>
<div class="mb-2"><label class="fw-bold">Doctor (25)</label><select name="doctor_asignado" class="form-select" required><option value="">Seleccionar...</option><?php foreach($todos as $d){ $n=$d['nombre']??''; $e=$d['especialidad']??'General'; echo '<option value="'.htmlspecialchars($n).'">'.htmlspecialchars($n.' - '.$e).'</option>'; } ?></select></div>
</div>
<div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button><button type="submit" class="btn btn-success">Asignar</button></div>
</form></div></div></div>

<div class="modal fade" id="modalEditar<?php echo $hab['id_habitacion']; ?>" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="POST">
<div class="modal-header bg-warning bg-opacity-10"><h5 class="modal-title">Editar Cama #<?php echo $hab['numero']; ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
<input type="hidden" name="id_habitacion" value="<?php echo $hab['id_habitacion']; ?>"><input type="hidden" name="accion_cama" value="editar">
<div class="mb-2"><label class="fw-bold">Doctor</label><select name="doctor_asignado" class="form-select"><option value="<?php echo htmlspecialchars($hab['doctor_asignado']); ?>" selected>Actual: <?php echo htmlspecialchars($hab['doctor_asignado']); ?></option><?php foreach($todos as $d){ $n=$d['nombre']??''; $e=$d['especialidad']??''; echo '<option value="'.htmlspecialchars($n).'">'.htmlspecialchars($n.' - '.$e).'</option>'; } ?></select></div>
<div class="mb-2"><label class="fw-bold">Estado Clínico</label><select name="estado_clinico" class="form-select"><option <?php if($hab['estado_clinico']=='Estable') echo 'selected'; ?>>Estable</option><option <?php if($hab['estado_clinico']=='Observación') echo 'selected'; ?>>Observación</option><option <?php if($hab['estado_clinico']=='Delicado') echo 'selected'; ?>>Delicado</option><option <?php if($hab['estado_clinico']=='Crítico') echo 'selected'; ?>>Crítico</option></select></div>
<div class="mb-2"><label class="fw-bold">Alerta</label><select name="alerta_emergencia" class="form-select"><option value="Ninguna" <?php if($hab['alerta_emergencia']=='Ninguna') echo 'selected'; ?>>Ninguna</option><option value="Urgente" <?php if($hab['alerta_emergencia']=='Urgente') echo 'selected'; ?>>Urgente</option><option value="Emergencia" <?php if($hab['alerta_emergencia']=='Emergencia') echo 'selected'; ?>>Emergencia</option></select></div>
</div>
<div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button><button type="submit" class="btn btn-warning">Guardar</button></div>
</form></div></div></div>

<div class="modal fade" id="modalHistorial<?php echo $hab['id_habitacion']; ?>" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content">
<div class="modal-header" style="background:#f0fdf4;border-bottom:2px solid #10b981"><h5 class="modal-title"><i class="fa-solid fa-file-medical"></i> Historial Clínico - Cama #<?php echo $hab['numero']; ?> - <?php echo htmlspecialchars(trim(($hab['nombre_paciente']??'').' '.($hab['apellidos']??''))); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body">
<div class="row g-3">
<div class="col-md-6"><div class="card" style="border:1px solid #d1fae5"><div class="card-header bg-light fw-bold"><i class="fa-solid fa-user"></i> Datos Paciente</div><div class="card-body small">
<p class="mb-1"><strong>Nombre:</strong> <?php echo htmlspecialchars(trim(($hab['nombre_paciente']??'N/A').' '.($hab['apellidos']??''))); ?></p>
<p class="mb-1"><strong>Edad:</strong> <?php echo htmlspecialchars($hab['edad']??'N/A'); ?></p>
<p class="mb-1"><strong>Género:</strong> <?php echo htmlspecialchars($hab['genero']??'N/A'); ?></p>
<p class="mb-1"><strong>Sangre:</strong> <span class="badge bg-danger"><?php echo htmlspecialchars($hab['tipo_sangre']??'O+'); ?></span></p>
<p class="mb-1"><strong>Tel:</strong> <?php echo htmlspecialchars($hab['telefono']??'N/A'); ?></p>
<p class="mb-1"><strong>Alergias:</strong> <span class="text-danger"><?php echo htmlspecialchars($hab['alergias']??'Ninguna'); ?></span></p>
<p class="mb-1"><strong>Ingreso:</strong> <?php echo htmlspecialchars($hab['fecha_registro']??date('Y-m-d')); ?></p>
</div></div></div>
<div class="col-md-6"><div class="card" style="border:1px solid #d1fae5"><div class="card-header bg-light fw-bold"><i class="fa-solid fa-bed"></i> Estado Actual</div><div class="card-body small">
<p class="mb-1"><strong>Cama:</strong> #<?php echo $hab['numero']; ?> - <?php echo $hab['tipo']; ?></p>
<p class="mb-1"><strong>Estado:</strong> <span class="badge <?php echo $hab['estado']=='Ocupada'?'bg-danger':'bg-success'; ?>"><?php echo $hab['estado']; ?></span></p>
<p class="mb-1"><strong>Clínico:</strong> <span class="badge bg-warning text-dark"><?php echo $hab['estado_clinico']; ?></span></p>
<p class="mb-1"><strong>Alerta:</strong> <?php echo $hab['alerta_emergencia']!='Ninguna' ? '<span class="badge bg-danger">'.$hab['alerta_emergencia'].'</span>' : '<span class="badge bg-success">Ninguna</span>'; ?></p>
<p class="mb-1"><strong>Doctor:</strong> <?php echo htmlspecialchars($hab['doctor_asignado']); ?></p>
</div></div></div>
</div>
<hr><h6><i class="fa-solid fa-clock"></i> Historial de Atención</h6>
<div style="background:#f8fffe;border:1px solid #d1fae5;border-radius:8px;padding:12px;max-height:180px;overflow-y:auto;font-size:0.9rem">
<?php
try{
 $idp=$hab['id_paciente']??0;
 if($idp){
  try{ $q=$pdo->prepare("SELECT fecha_hora, descripcion, estado FROM bitacora WHERE id_paciente=? ORDER BY fecha_hora DESC LIMIT 10"); $q->execute([$idp]); $bits=$q->fetchAll(); }
  catch(Exception $e){ $bits=[]; }
  if($bits){ foreach($bits as $b){ echo '<div class="mb-2 border-bottom pb-1"><small class="text-muted">'.htmlspecialchars($b['fecha_hora']??'').' - '.htmlspecialchars($b['estado']??'').'</small><br>'.htmlspecialchars($b['descripcion']??'').'</div>'; } }
  else{ echo 'Paciente en Cama #'.htmlspecialchars($hab['numero']).' - Estado '.htmlspecialchars($hab['estado_clinico']).' con '.htmlspecialchars($hab['doctor_asignado']).'.<br>Ingreso: '.htmlspecialchars($hab['fecha_registro']??'').'<br><br>Sin registros en bitácora aún.'; }
 }else echo 'Cama asignada recientemente, sin historial previo.';
}catch(Exception $e){ echo 'Error historial: '.htmlspecialchars($e->getMessage()); }
?>
</div>
</div>
<div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button><button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditar<?php echo $hab['id_habitacion']; ?>" data-bs-dismiss="modal">Editar</button></div>
</div></div></div>

<?php endforeach; ?>
</div></main>
<datalist id="listaPacientes"><?php foreach($lista_pacientes as $lp){ echo '<option value="'.htmlspecialchars($lp['nombre_completo']).'">'; } ?></datalist>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
