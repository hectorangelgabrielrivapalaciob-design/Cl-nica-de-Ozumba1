<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }
require_once 'conexion.php';
$usuario_actual = $_SESSION['usuario'];

try{
$pdo->exec("ALTER TABLE `bitacora` 
ADD COLUMN IF NOT EXISTS `edad` INT NULL,
ADD COLUMN IF NOT EXISTS `sexo` VARCHAR(20) NULL,
ADD COLUMN IF NOT EXISTS `motivo` TEXT NULL,
ADD COLUMN IF NOT EXISTS `habitacion` VARCHAR(50) NULL,
ADD COLUMN IF NOT EXISTS `alergias` TEXT NULL,
ADD COLUMN IF NOT EXISTS `fecha_ingreso` DATE NULL,
ADD COLUMN IF NOT EXISTS `diagnostico` TEXT NULL,
ADD COLUMN IF NOT EXISTS `pruebas` TEXT NULL,
ADD COLUMN IF NOT EXISTS `historia` TEXT NULL,
ADD COLUMN IF NOT EXISTS `situacion` TEXT NULL,
ADD COLUMN IF NOT EXISTS `precaucion` TEXT NULL,
ADD COLUMN IF NOT EXISTS `neuro` TEXT NULL,
ADD COLUMN IF NOT EXISTS `cardiaco` TEXT NULL,
ADD COLUMN IF NOT EXISTS `resp` TEXT NULL,
ADD COLUMN IF NOT EXISTS `gi` TEXT NULL,
ADD COLUMN IF NOT EXISTS `gu` TEXT NULL,
ADD COLUMN IF NOT EXISTS `musculo` TEXT NULL,
ADD COLUMN IF NOT EXISTS `dieta` TEXT NULL,
ADD COLUMN IF NOT EXISTS `vias` TEXT NULL,
ADD COLUMN IF NOT EXISTS `signos` JSON NULL,
ADD COLUMN IF NOT EXISTS `labs` JSON NULL,
ADD COLUMN IF NOT EXISTS `piel_estado` VARCHAR(20) NULL,
ADD COLUMN IF NOT EXISTS `piel_trat` TEXT NULL,
ADD COLUMN IF NOT EXISTS `plan` TEXT NULL,
ADD COLUMN IF NOT EXISTS `notas` TEXT NULL,
ADD COLUMN IF NOT EXISTS `firma` VARCHAR(255) NULL,
ADD COLUMN IF NOT EXISTS `f_firma` DATE NULL");
}catch(Exception $e){}

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['guardar'])){
 try{
  $labs = json_encode(['hgb'=>$_POST['hgb']??'','phos'=>$_POST['phos']??'','hct'=>$_POST['hct']??'','crt'=>$_POST['crt']??'','wbc'=>$_POST['wbc']??'','bun'=>$_POST['bun']??'','plt'=>$_POST['plt']??'','pt'=>$_POST['pt']??'','na1'=>$_POST['na1']??'','na2'=>$_POST['na2']??'','trop'=>$_POST['trop']??'','k'=>$_POST['k']??'','mg'=>$_POST['mg']??'','otro'=>$_POST['otro']??'']);
  $signos = json_encode(['08'=>$_POST['s08']??'','12'=>$_POST['s12']??'','16'=>$_POST['s16']??'']);
  $stmt=$pdo->prepare("INSERT INTO bitacora (nombre,edad,sexo,motivo,habitacion,alergias,fecha_ingreso,diagnostico,pruebas,historia,situacion,precaucion,neuro,cardiaco,resp,gi,gu,musculo,dieta,vias,signos,labs,piel_estado,piel_trat,plan,notas,firma,f_firma) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
  $stmt->execute([$_POST['nombre']??'',$_POST['edad']??0,$_POST['sexo']??'',$_POST['motivo']??'',$_POST['hab']??'',$_POST['alergias']??'',$_POST['f_ingreso']??date('Y-m-d'),$_POST['diag']??'',$_POST['pruebas']??'',$_POST['historia']??'',json_encode($_POST['situ']??[]),json_encode($_POST['prec']??[]),$_POST['neuro']??'',$_POST['cardiaco']??'',$_POST['resp']??'',$_POST['gi']??'',$_POST['gu']??'',$_POST['musculo']??'',$_POST['dieta']??'',$_POST['vias']??'',$signos,$labs,$_POST['piel_est']??'',$_POST['piel_trat']??'',$_POST['plan']??'',$_POST['notas']??'',$_POST['firma']??'',$_POST['f_firma']??date('Y-m-d')]);
  $msg="Guardado en bitacora ID #".$pdo->lastInsertId();
 }catch(Exception $e){ $msg="Error: ".$e->getMessage(); }
}

try{ $registros = $pdo->query("SELECT id, nombre, edad, sexo, habitacion, diagnostico, creado FROM bitacora ORDER BY creado DESC")->fetchAll(); }catch(Exception $e){ $registros=[]; }
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Antecedentes del Paciente - Clínica de Ozumba</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body{background:#e8f5e9;margin:0;font-family:Arial,sans-serif}
.topbar{background:white;height:90px;display:flex;justify-content:space-between;align-items:center;padding:0 20px;box-shadow:0 2px 12px rgba(0,0,0,0.08);border-bottom:3px solid #059669;position:sticky;top:0;z-index:100}
.logo{height:65px;border-radius:8px}
.hoja{width:8.5in;min-height:11in;background:white;margin:0 auto;position:relative;overflow:hidden;box-shadow:0 0 30px rgba(0,0,0,0.12);border:2px solid #059669;border-radius:10px}
.watermark-imss{position:absolute;top:50%;left:50%;width:95%;height:95%;background:url('img/logo.jpeg') no-repeat center/contain;opacity:0.11;transform:translate(-50%,-50%);pointer-events:none;z-index:0;filter:grayscale(20%)}
.watermark-imss::after{content:"CLÍNICA DE OZUMBA";position:absolute;top:50%;left:50%;transform:translate(-50%,-50%) rotate(-30deg);font-size:90px;font-weight:900;color:rgba(5,150,105,0.04);white-space:nowrap;letter-spacing:10px}
.header-top{display:flex;justify-content:space-between;align-items:center;border:2px solid #059669;padding:8px 12px;background:#d1fae5;border-radius:8px;margin:10px 10px 6px 10px;position:relative;z-index:1}
table.ante{width:calc(100% - 20px);margin:0 10px;border-collapse:collapse;font-size:8.2pt;position:relative;z-index:1}
table.ante td, table.ante th{border:2px solid #059669;padding:4px 6px;vertical-align:top}
table.ante th{background:#a7f3d0;color:#064e3b;text-align:center;font-weight:900;font-size:8.8pt}
table.ante td{background:#f0fdf4}
.inp{border:none;border-bottom:1.2px solid #064e3b;width:88%;font-size:8.2pt;background:transparent}
.sel{border:1.5px solid #059669;border-radius:5px;font-size:7.8pt;padding:2px 4px;background:white;font-weight:600;color:#064e3b}
.ta{width:100%;border:1.5px solid #059669;border-radius:5px;font-size:7.8pt;padding:3px;resize:none;background:white;min-height:38px}
.body-img{width:100%;height:auto;max-height:135px;object-fit:contain}
.body-card{border:2px solid #059669;border-radius:10px;background:white;padding:4px;text-align:center}
.tabla-registros{width:calc(100% - 20px);margin:12px 10px;border-collapse:collapse;font-size:8pt;position:relative;z-index:1}
.tabla-registros th{background:#059669;color:white;padding:6px;font-size:8.5pt}
.tabla-registros td{border:1px solid #059669;padding:5px;background:white}
@media print{
 @page{size:letter;margin:6mm}
 body{background:white !important}
 .no-print{display:none !important}
 .hoja{box-shadow:none !important;border:none !important;width:100% !important;border-radius:0 !important;margin:0 !important}
 .watermark-imss{opacity:0.14 !important;-webkit-print-color-adjust:exact;print-color-adjust:exact}
 table.ante th{background:#a7f3d0 !important;-webkit-print-color-adjust:exact;print-color-adjust:exact}
 table.ante td{background:#f0fdf4 !important;-webkit-print-color-adjust:exact;print-color-adjust:exact}
}
</style></head><body>
<header class="topbar no-print">
<div style="display:flex;align-items:center;gap:12px"><a href="dashboard.php" class="btn btn-outline-success btn-sm fw-bold"><i class="fa-solid fa-arrow-left"></i></a><img src="img/logo.jpeg" class="logo" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3774/3774294.png'"></div>
<div class="d-flex gap-2"><button class="btn btn-success btn-sm fw-bold" onclick="window.print()"><i class="fa-solid fa-print"></i> Imprimir Carta con Marca Agua</button></div>
</header>

<?php if(isset($msg)): ?><div class="alert alert-success no-print m-2 py-2"><?php echo $msg; ?></div><?php endif; ?>

<div style="padding:10px"><div class="hoja">
<div class="watermark-imss"></div>

<div class="header-top">
<div style="display:flex;align-items:center;gap:10px"><img src="img/logo.jpeg" style="height:42px;border-radius:6px" onerror="this.style.display='none'"><div><h1 style="font-size:12.5pt;font-weight:900;margin:0;color:#064e3b">ANTECEDENTES DEL PACIENTE</h1><small style="font-size:7pt;color:#047857;font-weight:700">CLÍNICA DE OZUMBA • Reporte de Enfermería — Confidencial • Con Marca de Agua Seguridad</small></div></div>
<div style="display:flex;gap:8px;align-items:center"><div style="width:64px;height:64px;background:white;border:2px solid #059669;border-radius:8px;display:flex;align-items:center;justify-content:center"><i class="fa-solid fa-qrcode" style="font-size:28px;color:#064e3b"></i></div><div style="font-size:7pt;text-align:right"><strong><?php echo date('d/m/Y'); ?></strong><br><?php echo date('H:i'); ?><br><?php echo htmlspecialchars($usuario_actual); ?></div></div>
</div>

<form method="POST">
<table class="ante">
<tr><th colspan="3">ANTECEDENTES DEL PACIENTE</th></tr>
<tr><td style="width:42%">Nombre: <input type="text" name="nombre" id="inputNombre" class="inp" required></td><td style="width:20%">Edad: <input type="number" name="edad" class="inp" style="width:40px"> años</td><td style="width:38%">Sexo: <select name="sexo" id="selSexo" class="sel" onchange="cambiarCuerpos()" style="width:130px"><option value="">Seleccionar</option><option value="Masculino">Masculino</option><option value="Femenino">Femenino</option></select></td></tr>
<tr><td>Motivo: <input type="text" name="motivo" class="inp"></td><td>Habitacion: <select name="hab" class="sel"><option>1</option><option>2</option><option>3</option><option>4</option><option>5</option><option>UCI</option><option>Urgencias</option></select></td><td>Alergias: <select name="alergias" class="sel"><option>Ninguna</option><option>Penicilina</option><option>Látex</option><option>Medicamentos</option></select></td></tr>
</table>

<table class="ante" style="margin-top:6px">
<tr><td style="width:25%">Fecha Ingreso: <input type="date" name="f_ingreso" class="inp" value="<?php echo date('Y-m-d'); ?>"><br><br><strong>Diagnostico Principal:</strong><br><textarea name="diag" class="ta" rows="4"></textarea></td><td style="width:30%"><strong>Pruebas / Procedimientos</strong><br><textarea name="pruebas" class="ta" rows="3"></textarea><div style="margin-top:5px"><strong>Historia Medica</strong><br><textarea name="historia" class="ta" rows="4"></textarea></div></td><td style="width:22%"><strong>Situacion</strong><br><label style="font-size:7.5pt"><input type="checkbox" name="situ[]" value="Riesgo de caida"> Riesgo de caida</label><br><label style="font-size:7.5pt"><input type="checkbox" name="situ[]" value="Alarma"> Alarma</label><br><label style="font-size:7.5pt"><input type="checkbox" name="situ[]" value="Confusion"> Confusion</label><br><label style="font-size:7.5pt"><input type="checkbox" name="situ[]" value="Restricciones"> Restricciones</label><br><label style="font-size:7.5pt"><input type="checkbox" name="situ[]" value="Suicidio"> Suicidio</label></td><td style="width:23%"><strong>Precaucion</strong><br><label style="font-size:7.5pt"><input type="checkbox" name="prec[]" value="Ninguna" checked> Ninguna</label><br><label style="font-size:7.5pt"><input type="checkbox" name="prec[]" value="Gotas"> Gotas</label><br><label style="font-size:7.5pt"><input type="checkbox" name="prec[]" value="Contacto"> Contacto</label><br><label style="font-size:7.5pt"><input type="checkbox" name="prec[]" value="Aerea"> Aerea</label><br><label style="font-size:7.5pt"><input type="checkbox" name="prec[]" value="Convulsion"> Convulsion</label></td></tr>
</table>

<table class="ante" style="margin-top:6px">
<tr><th style="width:28%">VALORACIONES</th><th style="width:32%">VIAS IV / LIQUIDOS</th><th style="width:40%">PLAN DE CUIDADOS / INTEGRIDAD</th></tr>
<tr><td>Neuro:<br><textarea name="neuro" class="ta" rows="2"></textarea></td><td rowspan="2"><textarea name="vias" class="ta" rows="6"></textarea></td><td rowspan="2"><textarea name="plan" class="ta" rows="6"></textarea></td></tr>
<tr><td>Cardiaco:<br><textarea name="cardiaco" class="ta" rows="2"></textarea></td></tr>
<tr><td>Respiratorio:<br><textarea name="resp" class="ta" rows="2"></textarea></td><td><strong>SIGNOS VITALES / GLUCOSA</strong><br><div style="font-size:7.8pt">08:00: <input type="text" name="s08" class="inp" style="width:72%"><br>12:00: <input type="text" name="s12" class="inp" style="width:72%"><br>16:00: <input type="text" name="s16" class="inp" style="width:72%"></div></td><td rowspan="4" style="background:#e8f5e9;vertical-align:top">
<div style="text-align:center;font-weight:900;font-size:8.5pt;background:#059669;color:white;padding:4px;border-radius:5px;margin:-4px -4px 6px -4px">INTEGRIDAD DE LA PIEL</div>
<div style="font-size:7pt;font-weight:700">Intacto / herida / quirurgico <select name="piel_est" class="sel"><option>Intacto</option><option>Herida</option><option>Quirúrgico</option><option>Escara</option></select></div>
<div style="display:flex;gap:6px;margin-top:6px">
<div class="body-card" style="flex:1"><img id="imgFrente" src="img/frente2.jpeg" class="body-img"><div style="font-size:7pt;font-weight:800;color:#064e3b">Frente</div></div>
<div class="body-card" style="flex:1"><img id="imgEspalda" src="img/espalda2.jpeg" class="body-img"><div style="font-size:7pt;font-weight:800;color:#064e3b">Espalda</div></div>
</div>
<div style="margin-top:6px">Traamient:<br><textarea name="piel_trat" class="ta" rows="2"></textarea></div>
</td></tr>
<tr><td>GI:<br><textarea name="gi" class="ta" rows="2"></textarea></td><td><strong>LABORATORIOS</strong><br>
<table style="width:100%;font-size:6.8pt;border-collapse:collapse"><tr><td style="border:1.5px solid #059669;background:white">Hgb: <input type="text" name="hgb" class="inp" style="width:28px"></td><td style="border:1.5px solid #059669;background:white">Phos: <input type="text" name="phos" class="inp" style="width:28px"></td></tr><tr><td style="border:1.5px solid #059669;background:white">Hct: <input type="text" name="hct" class="inp" style="width:28px"></td><td style="border:1.5px solid #059669;background:white">Crt: <input type="text" name="crt" class="inp" style="width:28px"></td></tr><tr><td style="border:1.5px solid #059669;background:white">Wbc: <input type="text" name="wbc" class="inp" style="width:28px"></td><td style="border:1.5px solid #059669;background:white">Bun: <input type="text" name="bun" class="inp" style="width:28px"></td></tr><tr><td style="border:1.5px solid #059669;background:white">Plt: <input type="text" name="plt" class="inp" style="width:28px"></td><td style="border:1.5px solid #059669;background:white">PT/INR: <input type="text" name="pt" class="inp" style="width:28px"></td></tr><tr><td style="border:1.5px solid #059669;background:white">Na: <input type="text" name="na1" class="inp" style="width:28px"></td><td style="border:1.5px solid #059669;background:white"></td></tr><tr><td style="border:1.5px solid #059669;background:white">Na: <input type="text" name="na2" class="inp" style="width:28px"></td><td style="border:1.5px solid #059669;background:white"></td></tr><tr><td style="border:1.5px solid #059669;background:white">Troponina: <input type="text" name="trop" class="inp" style="width:22px"></td><td style="border:1.5px solid #059669;background:white">Mg: <input type="text" name="mg" class="inp" style="width:28px"></td></tr><tr><td style="border:1.5px solid #059669;background:white">K+: <input type="text" name="k" class="inp" style="width:28px"></td><td style="border:1.5px solid #059669;background:white"></td></tr><tr><td colspan="2" style="border:1.5px solid #059669;background:white">Otro: <input type="text" name="otro" class="inp" style="width:75%"></td></tr></table>
</td></tr>
<tr><td style="height:72px">GU:<br><textarea name="gu" class="ta" rows="2" style="min-height:42px"></textarea></td><td style="height:72px" rowspan="2"><strong>NOTAS</strong><br><textarea name="notas" class="ta" rows="5" style="min-height:95px"></textarea></td></tr>
<tr><td style="height:72px">Musculoesqueletico:<br><textarea name="musculo" class="ta" rows="2" style="min-height:42px"></textarea></td></tr>
<tr><td style="height:72px">Dieta:<br><textarea name="dieta" class="ta" rows="2" style="min-height:42px"></textarea></td><td colspan="2" style="height:72px;vertical-align:bottom">
<div style="border-top:1.5px solid #064e3b;text-align:center;padding-top:8px">
<div style="font-weight:900;font-size:8.5pt;color:#064e3b">AUTORIZADO</div>
<div style="margin:10px 0">___________________________</div>
<div style="font-size:7.5pt">Firma de Autorizado<br>Nombre: <input type="text" name="firma" class="inp" style="width:50%"><br>Fecha: <input type="date" name="f_firma" class="inp" style="width:40%" value="<?php echo date('Y-m-d'); ?>"></div>
</div>
</td></tr>
</table>

<div class="no-print" style="margin:12px 10px 0 10px;display:flex;gap:8px">
<button type="submit" name="guardar" value="1" class="btn btn-success btn-sm fw-bold"><i class="fa-solid fa-floppy-disk"></i> Guardar en Bitacora</button>
<button type="button" class="btn btn-primary btn-sm fw-bold" onclick="window.print()"><i class="fa-solid fa-print"></i> Imprimir con Marca Agua</button>
</div>
</form>

<!-- TABLA DE REGISTROS CON BUSQUEDA POR NOMBRE -->
<div class="no-print" style="margin:18px 10px 10px 10px;border:2px solid #059669;border-radius:10px;overflow:hidden;background:white">
<div style="background:#059669;color:white;padding:8px 12px;font-weight:900;display:flex;justify-content:space-between;align-items:center">
<span><i class="fa-solid fa-table-list"></i> REGISTROS GUARDADOS - Buscar por Nombre del Paciente</span>
<input type="text" id="buscarNombre" placeholder="Buscar por nombre..." onkeyup="filtrarTabla()" style="border-radius:6px;border:none;padding:4px 10px;font-size:8.5pt;width:220px">
</div>
<div style="max-height:260px;overflow-y:auto">
<table class="tabla-registros" id="tablaRegistros">
<thead><tr><th>ID</th><th>Nombre Paciente</th><th>Edad</th><th>Sexo</th><th>Habitación</th><th>Diagnóstico</th><th>Fecha</th><th>Acción</th></tr></thead>
<tbody>
<?php foreach($registros as $r): ?>
<tr>
<td><?php echo $r['id']; ?></td>
<td class="fw-bold"><?php echo htmlspecialchars($r['nombre']); ?></td>
<td><?php echo $r['edad']; ?></td>
<td><?php echo $r['sexo']; ?></td>
<td><?php echo htmlspecialchars($r['habitacion']); ?></td>
<td><?php echo htmlspecialchars(substr($r['diagnostico']??'',0,40)); ?></td>
<td><?php echo substr($r['creado']??'',0,16); ?></td>
<td><button class="btn btn-outline-success" style="font-size:7pt;padding:2px 6px" onclick="document.getElementById('inputNombre').value='<?php echo htmlspecialchars($r['nombre']); ?>'; window.scrollTo(0,0);"><i class="fa-solid fa-eye"></i> Ver</button></td>
</tr>
<?php endforeach; ?>
<?php if(empty($registros)): ?><tr><td colspan="8" style="text-align:center;color:#666;padding:15px">No hay registros aún - Guarda tu primera bitácora</td></tr><?php endif; ?>
</tbody>
</table>
</div>
</div>

</div></div>

<script>
function cambiarCuerpos(){
 let sexo=document.getElementById('selSexo').value;
 let frente=document.getElementById('imgFrente');
 let espalda=document.getElementById('imgEspalda');
 if(sexo==='Femenino'){frente.src='img/frente2.jpeg';espalda.src='img/espalda2.jpeg';}
 else if(sexo==='Masculino'){frente.src='img/frente1.jpeg';espalda.src='img/espalda1.jpeg';}
}
function filtrarTabla(){
 let filtro=document.getElementById('buscarNombre').value.toLowerCase();
 let filas=document.getElementById('tablaRegistros').getElementsByTagName('tr');
 for(let i=1;i<filas.length;i++){
  let nombre=filas[i].getElementsByTagName('td')[1];
  if(nombre){
   let txt=nombre.textContent||nombre.innerText;
   filas[i].style.display=txt.toLowerCase().indexOf(filtro)>-1?'':'none';
  }
 }
}
</script>
</body></html>
