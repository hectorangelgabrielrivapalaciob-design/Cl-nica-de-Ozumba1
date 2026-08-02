<?php
session_start();
require_once 'conexion.php';

// Validar que haya sesión iniciada
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$nombre_usuario = $_SESSION['usuario'];
$mensaje = "";

// Si el usuario envió el formulario para actualizar su correo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuevo_correo = trim($_POST['correo']);
    
    // Actualizar el correo en la base de datos para el usuario actual
    $stmt = $conn->prepare("UPDATE usuarios_sistema SET correo = ? WHERE usuario = ?");
    $stmt->bind_param("ss", $nuevo_correo, $nombre_usuario);
    
    if ($stmt->execute()) {
        $mensaje = "¡Correo actualizado correctamente!";
    } else {
        $mensaje = "Error al actualizar el correo.";
    }
    $stmt->close();
}

// Consultar el correo actual del usuario
$stmt = $conn->prepare("SELECT correo, rol FROM usuarios_sistema WHERE usuario = ?");
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$datos_user = $resultado->fetch_assoc();
$correo_actual = $datos_user['correo'] ?? '';
$rol_usuario = $datos_user['rol'] ?? '';
$stmt->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurar Correo - Hospital Riva Palacio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h3 class="fw-bold text-primary mb-3"><i class="bi bi-envelope-check"></i> Configurar Correo de Acceso</h3>
                    <p class="text-muted small">Administra el correo electrónico donde recibirás los códigos de verificación para tu cuenta: <strong><?php echo htmlspecialchars($nombre_usuario); ?></strong></p>

                    <?php if (!empty($mensaje)): ?>
                        <div class="alert alert-info py-2"><?php echo $mensaje; ?></div>
                    <?php endif; ?>

                    <form action="perfil.php" method="POST">
                        <div class="mb-3">
                            <label for="correo" class="form-label fw-semibold">Correo Electrónico:</label>
                            <input type="email" class="form-control" id="correo" name="correo" value="<?php echo htmlspecialchars($correo_actual); ?>" required placeholder="ejemplo@correo.com">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2"><i class="bi bi-save"></i> Guardar Correo</button>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="dashboard.php" class="text-decoration-none text-secondary"><i class="bi bi-arrow-left"></i> Volver al Panel de Control</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>