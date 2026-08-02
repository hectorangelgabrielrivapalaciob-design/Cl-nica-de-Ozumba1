<?php
session_start();
require_once 'conexion.php';
$error="";
if($_SERVER['REQUEST_METHOD']=='POST'){
    $usuario=trim($_POST['usuario']); $pass=trim($_POST['password']);
    try{
        $stmt=$pdo->prepare("SELECT * FROM usuarios_sistema WHERE usuario=? AND estado='Activo' LIMIT 1");
        $stmt->execute([$usuario]); $user=$stmt->fetch(PDO::FETCH_ASSOC);
        $valid=false;
        if($user){ if($user['password_hash']===$pass) $valid=true; if(password_verify($pass,$user['password_hash'])) $valid=true; }
        if($valid){
            $stmtRol=$pdo->prepare("SELECT nombre_rol FROM roles WHERE id_rol=?");
            $stmtRol->execute([$user['id_rol']]); $rolRow=$stmtRol->fetch();
            $rolNombre=$rolRow?$rolRow['nombre_rol']:'Doctor';
            $esAdmin=(stripos($rolNombre,'admin')!==false) || ($usuario=='riva_palacio0102');
            $token=rand(100000,999999);
            $_SESSION['token_2fa']=$token;
            $_SESSION['token_expira']=time()+600;
            $_SESSION['pre_usuario']=$user;
            $_SESSION['pre_rol']=$rolNombre;
            $_SESSION['tipo_login']=$esAdmin?'admin':'doctor';
            $_SESSION['token_debug']=$token;
            header("Location: verificar_token.php"); exit();
        } else $error="Usuario o contraseña incorrectos";
    }catch(Exception $e){ $error="Error: ".$e->getMessage(); }
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Clínica Ozumba - Login</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Inter',sans-serif}
body{background:linear-gradient(135deg,#ecfdf5,#d1fae5,#a7f3d0);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.card{width:100%;max-width:480px;background:white;border-radius:20px;box-shadow:0 20px 60px rgba(5,150,105,0.18);overflow:hidden}
.header{padding:18px 28px 22px;background:white;text-align:center;border-bottom:1px solid #d1fae5}
.header img{width:100%;max-width:360px;height:auto;display:block;margin:0 auto}
.body{padding:28px}
.tabs{display:flex;gap:10px;margin-bottom:20px}
.tab{flex:1;padding:12px;border-radius:12px;border:2px solid #d1fae5;text-align:center;font-weight:700;cursor:pointer;background:#f0fdf4;color:#065f46;font-size:0.9rem}
.tab.active{background:linear-gradient(135deg,#065f46,#10b981);color:white;box-shadow:0 4px 12px rgba(16,185,129,0.25);border-color:#10b981}
input{width:100%;padding:14px 16px;border:2px solid #a7f3d0;border-radius:12px;font-size:1rem;margin-bottom:14px;background:white}
input:focus{border-color:#10b981;outline:none;box-shadow:0 0 0 4px rgba(16,185,129,0.12)}
.btn{width:100%;padding:14px;background:linear-gradient(135deg,#065f46,#10b981);color:white;border:none;border-radius:12px;font-weight:800;font-size:1.05rem;cursor:pointer;box-shadow:0 6px 16px rgba(5,150,105,0.25)}
.error{background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:14px;font-size:0.9rem}
</style></head><body>
<div class="card">
<div class="header">
<img src="img/logo.jpeg" alt="Clinica de Ozumba">
</div>
<div class="body">
<div class="tabs">
<div class="tab active" id="tabA" onclick="setRol('admin')">Administracion<br><small>con correo</small></div>
<div class="tab" id="tabD" onclick="setRol('doctor')">Doctores<br><small>sin correo</small></div>
</div>
<?php if($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<form method="POST">
<input name="usuario" id="usuario" placeholder="Usuario" required>
<input name="password" type="password" placeholder="Contraseña" required>
<button class="btn">Siguiente</button>
</form>
</div>
</div>
<script>
function setRol(r){
 document.getElementById('tabA').classList.remove('active'); document.getElementById('tabD').classList.remove('active');
 if(r=='admin'){ document.getElementById('tabA').classList.add('active'); document.getElementById('usuario').placeholder='riva_palacio0102';}
 else{ document.getElementById('tabD').classList.add('active'); document.getElementById('usuario').placeholder='dr.alejandro.ruiz';}
}
</script>
</body></html>
