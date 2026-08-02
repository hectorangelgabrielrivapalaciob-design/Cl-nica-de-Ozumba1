<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
require_once 'conexion.php';

$usuario_actual = $_SESSION['usuario'];
$rol_actual = $_SESSION['rol'] ?? 'Administrador Global';

$error_mensaje = null;
$mensaje_exito = null;

// Procesar actualización de estatus directamente desde el modal o formulario de la tarjeta
if (isset($_POST['actualizar_estatus'])) {
    $id_doc_estatus = intval($_POST['id_doctor']);
    $nuevo_estatus = trim($_POST['estatus']);
    
    $estatus_validos = ['Disponible', 'En Consulta', 'En Cirugía', 'Fuera de Turno'];
    if (in_array($nuevo_estatus, $estatus_validos)) {
        try {
            $stmt_upd = $pdo->prepare("UPDATE doctores SET estatus = ? WHERE id_doctor = ?");
            $stmt_upd->execute([$nuevo_estatus, $id_doc_estatus]);
            $mensaje_exito = "Estatus y parpadeo actualizados correctamente.";
        } catch (PDOException $e) {
            $error_mensaje = "Error al actualizar el estatus: " . $e->getMessage();
        }
    }
}

// Procesar eliminación de doctor si se solicita
if (isset($_GET['eliminar'])) {
    $id_doctor_eliminar = intval($_GET['eliminar']);
    try {
        $stmt_del = $pdo->prepare("DELETE FROM doctores WHERE id_doctor = ?");
        $stmt_del->execute([$id_doctor_eliminar]);
        header("Location: doctores.php");
        exit();
    } catch (PDOException $e) {
        $error_mensaje = "Error al eliminar el doctor: " . $e->getMessage();
    }
}

// Obtener la lista de doctores ordenada del 1 al 25 (ASC) y contar sus citas asociadas
$lista_doctores = [];
try {
    $sql = "SELECT d.*, 
            (SELECT COUNT(*) FROM citas c WHERE c.id_doctor = d.id_doctor) AS total_citas 
            FROM doctores d ORDER BY d.id_doctor ASC";
    $stmt_doctores = $pdo->query($sql);
    $lista_doctores = $stmt_doctores->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    try {
        $stmt_doctores = $pdo->query("SELECT * FROM doctores ORDER BY id_doctor ASC");
        $lista_doctores = $stmt_doctores->fetchAll(PDO::FETCH_ASSOC);
        foreach($lista_doctores as &$d) { $d['total_citas'] = 0; }
    } catch (PDOException $ex) {
        $lista_doctores = [];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estatus de Doctores y Consultorios - Vitalis Hospital</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #047857 0%, #10b981 100%);
            --primary-color: #059669;
            --bg-main: #f0fdf4;
            --text-main: #1f2937;
        }

        body {
            background-color: var(--bg-main);
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Cabecera grande igual que habitaciones / pacientes / citas - 96px logo 70px */
        .topbar{background:white;color:#064e3b;padding:0 28px;height:96px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 4px 20px rgba(5,150,105,0.12);border-bottom:1px solid #d1fae5;position:sticky;top:0;z-index:1000;width:100%}
        .topbar-left,.topbar-right{display:flex;align-items:center;gap:15px}
        .btn-volver{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;padding:8px 16px;border-radius:10px;font-weight:700;text-decoration:none;display:flex;gap:6px;align-items:center;font-size:0.85rem}
        .btn-volver:hover{background:#d1fae5;color:#064e3b}
        .clinic-brand-container{display:flex;align-items:center;gap:12px}
        .clinic-logo{height:70px;width:auto;object-fit:contain;background:white;padding:2px 4px;border-radius:8px}
        .clinic-brand h1{font-size:1.35rem;font-weight:800;margin:0;line-height:1.2;color:#064e3b}
        .clinic-brand p{font-size:0.85rem;margin:0;color:#059669;font-weight:600}
        .user-info{font-size:0.82rem;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;padding:7px 14px;border-radius:20px;font-weight:700}

        /* Paneles fijos 46% izq 54% der - no se deforman al zoom */
        .doctores-layout{display:grid;grid-template-columns:46% 54%;gap:25px;align-items:start;width:100%}
        .doctores-layout > *{min-width:0}
        @media (max-width: 1200px){.doctores-layout{grid-template-columns:1fr}}

        .main-container {
            padding: 25px;
            flex: 1;
        }

        /* Efecto de parpadeo (Blink animation) idéntico al módulo de habitaciones */
        @keyframes parpadeoAlerta {
            0% { opacity: 1; box-shadow: 0 0 10px rgba(239, 68, 68, 0.8); }
            50% { opacity: 0.4; box-shadow: 0 0 2px rgba(239, 68, 68, 0.2); }
            100% { opacity: 1; box-shadow: 0 0 10px rgba(239, 68, 68, 0.8); }
        }

        @keyframes parpadeoConsulta {
            0% { opacity: 1; box-shadow: 0 0 10px rgba(245, 158, 11, 0.8); }
            50% { opacity: 0.5; box-shadow: 0 0 2px rgba(245, 158, 11, 0.2); }
            100% { opacity: 1; box-shadow: 0 0 10px rgba(245, 158, 11, 0.8); }
        }

        /* Tarjetas de doctor con contorno e indicador de color dinámico */
        .doctor-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            padding: 20px;
            border: 3px solid #e5e7eb;
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .doctor-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        /* Clases de estatus con bordes y parpadeo dinámico */
        .doctor-card.estatus-disponible { 
            border-color: #10b981; 
        }
        .doctor-card.estatus-consulta { 
            border-color: #f59e0b; 
            animation: parpadeoConsulta 1.8s infinite;
        }
        .doctor-card.estatus-cirugia { 
            border-color: #ef4444; 
            animation: parpadeoAlerta 1.2s infinite;
        }
        .doctor-card.estatus-fuera { 
            border-color: #6b7280; 
            opacity: 0.85;
        }

        .badge-status-disponible { background-color: #10b981; color: white; }
        .badge-status-consulta { background-color: #f59e0b; color: white; }
        .badge-status-cirugia { background-color: #ef4444; color: white; }
        .badge-status-fuera { background-color: #6b7280; color: white; }

        .consultorio-badge {
            background-color: #f3f4f6;
            color: #374151;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .citas-counter-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 8px 12px;
            text-align: center;
            margin: 12px 0;
        }
    </style>
</head>
<body>

    <!-- CABECERA SUPERIOR -->
    <header class="topbar">
        <div class="topbar-left">
            <a href="dashboard.php" class="btn-volver">
                <i class="fa-solid fa-arrow-left"></i> Volver al Panel
            </a>
            
            <div class="clinic-brand-container">
                <img src="img/logo.jpeg" alt="Logo Vitalis Hospital" class="clinic-logo" onerror="this.style.display='none'">
                <div class="clinic-brand">
                    <h1>VITALIS HOSPITAL</h1>
                    <p>Módulo de Estatus de Doctores y Consultorios</p>
                </div>
            </div>
        </div>
        
        <div class="topbar-right">
            <span class="user-info"><i class="fa-solid fa-shield-halved"></i> <?php echo htmlspecialchars($rol_actual); ?> (<?php echo htmlspecialchars($usuario_actual); ?>)</span>
            <a href="logout.php" class="btn btn-light btn-sm text-success fw-bold px-3"><i class="fa-solid fa-arrow-right-from-bracket"></i> Salir</a>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-container container-fluid">
        <?php if ($error_mensaje): ?>
            <div class="alert alert-danger py-2"><?php echo $error_mensaje; ?></div>
        <?php endif; ?>
        <?php if ($mensaje_exito): ?>
            <div class="alert alert-success py-2"><?php echo $mensaje_exito; ?></div>
        <?php endif; ?>

        <!-- BARRA DE ACCESOS Y LEYENDA -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3 bg-white p-3 rounded-3 shadow-sm border">
            <h5 class="fw-bold text-dark m-0" style="font-size: 1.1rem;">
                <i class="fa-solid fa-user-doctor text-success me-2"></i> Estatus de Doctores en Tiempo Real (Consultorios 1 al 25)
            </h5>
            
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="small text-muted fw-bold">Estatus y Alertas:</span>
                <span class="badge badge-status-disponible px-2 py-1">Disponible</span>
                <span class="badge badge-status-consulta px-2 py-1">En Consulta (Parpadea)</span>
                <span class="badge badge-status-cirugia px-2 py-1">En Cirugía (Alerta)</span>
                <span class="badge badge-status-fuera px-2 py-1">Fuera de Turno</span>
            </div>
        </div>

        <!-- GRID DE TARJETAS DE DOCTORES (Ordenadas del 1 al 25) -->
        <div class="row g-4">
            <?php if (count($lista_doctores) > 0): ?>
                <?php foreach ($lista_doctores as $doc): 
                    $id_d = $doc['id_doctor'];
                    $nombre_completo = htmlspecialchars($doc['nombre']);
                    $especialidad = !empty($doc['especialidad']) ? htmlspecialchars($doc['especialidad']) : 'Medicina General';
                    $consultorio = !empty($doc['consultorio']) ? htmlspecialchars($doc['consultorio']) : 'Consultorio #' . str_pad($id_d, 2, '0', STR_PAD_LEFT);
                    
                    $telefono = !empty($doc['telefono']) ? htmlspecialchars($doc['telefono']) : 'N/D';
                    $horario = !empty($doc['horario']) ? htmlspecialchars($doc['horario']) : 'Turno Regular';
                    $total_citas = intval($doc['total_citas'] ?? 0);

                    $estatus = trim($doc['estatus'] ?? 'Disponible');
                    
                    // Clases dinámicas para el contorno (borde parpadeante o fijo)
                    $card_class = 'estatus-disponible';
                    $badge_class = 'badge-status-disponible';

                    if ($estatus === 'En Consulta') {
                        $card_class = 'estatus-consulta';
                        $badge_class = 'badge-status-consulta';
                    } elseif ($estatus === 'En Cirugía') {
                        $card_class = 'estatus-cirugia';
                        $badge_class = 'badge-status-cirugia';
                    } elseif ($estatus === 'Fuera de Turno') {
                        $card_class = 'estatus-fuera';
                        $badge_class = 'badge-status-fuera';
                    }
                ?>
                    <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                        <div class="doctor-card <?php echo $card_class; ?>">
                            <div>
                                <!-- Encabezado de la Tarjeta -->
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="consultorio-badge"><i class="fa-solid fa-door-open text-success"></i> <?php echo $consultorio; ?></span>
                                    <span class="badge <?php echo $badge_class; ?> px-2 py-1 fw-bold"><?php echo $estatus; ?></span>
                                </div>

                                <h6 class="fw-bold text-dark mb-1" style="font-size: 1.05rem;"><?php echo $nombre_completo; ?></h6>
                                <p class="text-muted small mb-2"><i class="fa-solid fa-stethoscope text-success me-1"></i> <?php echo $especialidad; ?></p>
                                
                                <!-- Contador de Citas / Pacientes Asignados -->
                                <div class="citas-counter-box">
                                    <div class="text-success fw-bold" style="font-size: 1.2rem;">
                                        <i class="fa-solid fa-calendar-check me-1"></i> <?php echo $total_citas; ?>
                                    </div>
                                    <span class="text-muted" style="font-size: 0.75rem; text-transform: uppercase; font-weight: 600;">Citas / Pacientes Asignados</span>
                                </div>

                                <!-- Selector desplegable directo en la tarjeta para cambiar estatus y activar alerta/parpadeo instantáneo -->
                                <form action="doctores.php" method="POST" class="mb-3">
                                    <input type="hidden" name="id_doctor" value="<?php echo $id_d; ?>">
                                    <div class="input-group input-group-sm">
                                        <label class="input-group-text bg-light text-muted small"><i class="fa-solid fa-sliders"></i></label>
                                        <select name="estatus" class="form-select form-select-sm fw-bold" onchange="this.form.submit()">
                                            <option value="Disponible" <?php echo ($estatus == 'Disponible') ? 'selected' : ''; ?>>Disponible</option>
                                            <option value="En Consulta" <?php echo ($estatus == 'En Consulta') ? 'selected' : ''; ?>>En Consulta (Parpadea)</option>
                                            <option value="En Cirugía" <?php echo ($estatus == 'En Cirugía') ? 'selected' : ''; ?>>En Cirugía (Alerta)</option>
                                            <option value="Fuera de Turno" <?php echo ($estatus == 'Fuera de Turno') ? 'selected' : ''; ?>>Fuera de Turno</option>
                                        </select>
                                        <input type="hidden" name="actualizar_estatus" value="1">
                                    </div>
                                </form>

                                <div class="small text-secondary mb-1">
                                    <i class="fa-solid fa-phone me-1 text-muted"></i> <strong>Tel:</strong> <?php echo $telefono; ?>
                                </div>
                                <div class="small text-secondary mb-2">
                                    <i class="fa-solid fa-clock me-1 text-muted"></i> <strong>Horario:</strong> <?php echo $horario; ?>
                                </div>
                            </div>

                            <!-- Pie de tarjeta con acciones -->
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <span class="text-muted" style="font-size: 0.75rem;">ID Med: #<?php echo $id_d; ?></span>
                                <div class="d-flex gap-1">
                                    <a href="doctores.php?editar=<?php echo $id_d; ?>" class="btn btn-sm btn-outline-primary py-0 px-2" title="Editar Doctor">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="doctores.php?eliminar=<?php echo $id_d; ?>" class="btn btn-sm btn-outline-danger py-0 px-2" title="Eliminar Doctor" onclick="return confirm('¿Estás seguro de eliminar este doctor del sistema?');">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="text-center py-5 bg-white rounded-3 shadow-sm border text-muted">
                        No hay doctores registrados en este momento.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>