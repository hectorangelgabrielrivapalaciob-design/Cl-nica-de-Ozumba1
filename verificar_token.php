<?php
session_start();
require_once 'conexion.php';
require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';
require_once 'PHPMailer/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;

if(!isset($_SESSION['token_2fa']) || !isset($_SESSION['pre_usuario'])){ header("Location: login.php"); exit(); }
$error=""; $success=""; $mailErr="";
$tipo = $_SESSION['tipo_login'] ?? 'admin';
$isAdmin = ($tipo=='admin');
$token = $_SESSION['token_2fa'];
$GMAIL_USER = 'hectorangelgabrielrivapalaciob@gmail.com';
$GMAIL_PASS = 'edctbfskhodluicj';

if(isset($_POST['accion']) && $_POST['accion']=='enviar_correo' && $isAdmin){
    $correo = trim($_POST['correo_envio'] ?? '');
    if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
        $error="Escribe un correo válido";
    } else {
        try{
            $mail = new PHPMailer(true);
            $mail->isSMTP(); $mail->Host='smtp.gmail.com'; $mail->SMTPAuth=true;
            $mail->Username=$GMAIL_USER; $mail->Password=$GMAIL_PASS;
            $mail->SMTPSecure='tls'; $mail->Port=587;
            $mail->setFrom($GMAIL_USER,'Clínica de Ozumba');
            $mail->addAddress($correo); $mail->isHTML(true);
            $mail->Subject='Token Clínica Ozumba - '.$token;
            $mail->Body="<div style='font-family:Arial;padding:20px'><h2 style='color:#047857'>Tu token: <b style='font-size:36px'>$token</b></h2><p>Usuario: {$_SESSION['pre_usuario']['usuario']}<br>Expira 10 min</p></div>";
            $mail->send();
            $success="Token enviado a $correo";
            $_SESSION['correo_destino']=$correo;
        }catch(Exception $e){ $error="Error Gmail: ".$e->getMessage(); $_SESSION['correo_destino']=$correo; }
    }
}

if(isset($_POST['accion']) && $_POST['accion']=='verificar_token'){
    $ing = trim($_POST['token_verif'] ?? '');
    if(time() > $_SESSION['token_expira']){ $error="Token expirado"; }
    elseif($ing == $_SESSION['token_2fa']){
        $user = $_SESSION['pre_usuario'];
        $_SESSION['usuario']=$user['usuario']; $_SESSION['id_usuario']=$user['id_usuario'];
        $_SESSION['rol']=$_SESSION['pre_rol']; $_SESSION['rol_usuario']=$_SESSION['pre_rol'];
        $_SESSION['es_doctor']= ($tipo=='doctor');
        unset($_SESSION['token_2fa'],$_SESSION['pre_usuario'],$_SESSION['pre_rol'],$_SESSION['token_debug'],$_SESSION['tipo_login'],$_SESSION['token_expira'],$_SESSION['correo_destino']);
        header("Location: dashboard.php"); exit();
    } else { $error="Token incorrecto"; }
}
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Verificación 2FA</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Inter',sans-serif}
body{background:linear-gradient(135deg,#ecfdf5,#d1fae5,#a7f3d0);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.card{width:100%;max-width:520px;background:white;border-radius:20px;box-shadow:0 20px 60px rgba(5,150,105,0.18);overflow:hidden}
.header{background:white;padding:16px 20px;text-align:center;border-bottom:1px solid #d1fae5}
.header img{width:100%;max-width:340px;height:auto;display:block;margin:0 auto}
.body{padding:28px}
.label{font-size:0.85rem;font-weight:700;color:#065f46;margin-bottom:6px;display:block}
input{width:100%;padding:14px;border:2px solid #a7f3d0;border-radius:12px;font-size:1rem;margin-bottom:12px}
.btn{width:100%;padding:14px;border:none;border-radius:12px;font-weight:800;cursor:pointer;font-size:1rem;margin-bottom:12px}
.btn-green{background:linear-gradient(135deg,#065f46,#10b981);color:white}
.token-input{letter-spacing:8px;font-size:1.5rem;text-align:center;font-weight:800}
.error{background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:12px;font-size:0.9rem}
.success{background:#dcfce7;color:#065f46;padding:10px;border-radius:8px;margin-bottom:12px;font-size:0.9rem;border:1px solid #86efac}
.divider{height:1px;background:#d1fae5;margin:18px 0}
.doctor-box{background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:2px dashed #10b981;border-radius:16px;padding:18px;text-align:center;margin-bottom:12px}
.token-big{font-size:3rem;font-weight:900;letter-spacing:8px;color:#047857}
</style></head><body>
<div class="card">
<div class="header">
<img src="img/logo.jpeg" alt="Clinica de Ozumba">
</div>
<div class="body">
<?php if($error): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<?php if($success): ?><div class="success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
<?php if($isAdmin): ?>
<form method="POST">
<label class="label">Escribe tu correo para recibir el token:</label>
<input type="email" name="correo_envio" placeholder="hectorangelgabrielrivapalaciob@gmail.com" required value="<?php echo htmlspecialchars($_SESSION['correo_destino'] ?? ''); ?>">
<input type="hidden" name="accion" value="enviar_correo">
<button class="btn btn-green">Enviar token de verificacion</button>
</form>
<div class="divider"></div>
<form method="POST">
<label class="label">Escribe el token de verificacion (6 digitos):</label>
<input type="text" name="token_verif" class="token-input" placeholder="000000" maxlength="6" required>
<input type="hidden" name="accion" value="verificar_token">
<button class="btn btn-green">Iniciar sesion</button>
</form>
<?php else: ?>
<div class="doctor-box">
<div style="font-size:0.8rem;font-weight:700;color:#065f46">TU CODIGO - COPIALO</div>
<div class="token-big"><?php echo htmlspecialchars($_SESSION['token_debug']); ?></div>
<div style="font-size:0.75rem;color:#6b7280">Usuario: <?php echo htmlspecialchars($_SESSION['pre_usuario']['usuario']); ?></div>
</div>
<form method="POST">
<label class="label">Escribe el token:</label>
<input type="text" name="token_verif" class="token-input" placeholder="000000" maxlength="6" required>
<input type="hidden" name="accion" value="verificar_token">
<button class="btn btn-green">Iniciar sesion</button>
</form>
<?php endif; ?>
<p style="text-align:center;margin-top:14px"><a href="login.php" style="color:#059669;font-size:0.85rem">Volver al login</a></p>
</div>
</div>
</body></html>
