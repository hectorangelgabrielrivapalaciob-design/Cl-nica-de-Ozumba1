<?php
session_start();
require_once 'conexion.php';

// Validar inicio de sesión y rol

if(!isset($_SESSION['usuario'])){ header("Location: login.php"); exit(); }
if(!isset($_SESSION['2fa_verificado']) || $_SESSION['2fa_verificado']!==true){ /* compat */ if(!isset($_SESSION['usuario'])){ header("Location: login.php"); exit(); } }
$rol_actual = strtolower($_SESSION['rol'] ?? $_SESSION['rol_usuario'] ?? '');
if(strpos($rol_actual,'admin')===false && strpos($rol_actual,'doctor')===false){
    echo "<script>alert('No tienes permisos.'); window.location='dashboard.php';</script>"; exit();
}

$usuario_actual = $_SESSION['usuario'];

$mensaje = "";
$status = "";
$receta_imprimir = null;

// 1. PROCESAR EL REGISTRO DE LA RECETA
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guardar_receta'])) {
    $nombre_paciente = trim($_POST['nombre_paciente']);
    $id_doctor = intval($_POST['id_doctor']);
    $edad = intval($_POST['edad']);
    $peso = floatval($_POST['peso']);
    $alergias = trim($_POST['alergias']);
    $ta = trim($_POST['ta']);
    $temperatura = trim($_POST['temperatura']);
    $diagnostico_icd = trim($_POST['diagnostico_icd']);
    $tipo_atencion = trim($_POST['tipo_atencion']);
    $medicamentos = trim($_POST['medicamentos']);
    $recomendaciones = trim($_POST['recomendaciones']);
    $dieta = trim($_POST['dieta']);
    $proxima_cita = $_POST['proxima_cita'];

    try {
        $stmt = $pdo->prepare("INSERT INTO recetas (nombre_paciente, id_doctor, edad, peso, alergias, ta, temperatura, diagnostico_icd, tipo_atencion, medicamentos, recomendaciones, dieta, proxima_cita, fecha_emision) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        
        if ($stmt->execute([$nombre_paciente, $id_doctor, $edad, $peso, $alergias, $ta, $temperatura, $diagnostico_icd, $tipo_atencion, $medicamentos, $recomendaciones, $dieta, $proxima_cita])) {
            $id_receta_nueva = $pdo->lastInsertId();
            header("Location: recetas.php?imprimir=" . $id_receta_nueva);
            exit();
        }
    } catch (PDOException $e) {
        $mensaje = "Error al registrar la receta: " . $e->getMessage();
        $status = "danger";
    }
}

// 2. MODO IMPRESIÓN / VISUALIZACIÓN
if (isset($_GET['imprimir'])) {
    $id_receta = intval($_GET['imprimir']);
    $stmt_imp = $pdo->prepare("SELECT r.*, d.nombre as d_nom, d.apellidos as d_ape, d.especialidad FROM recetas r LEFT JOIN doctores d ON r.id_doctor = d.id_doctor WHERE r.id_receta = ? LIMIT 1");
    $stmt_imp->execute([$id_receta]);
    $receta_imprimir = $stmt_imp->fetch(PDO::FETCH_ASSOC);
}

// 3. CONSULTAR DOCTORES DISPONIBLES
try {
    $doctores = $pdo->query("SELECT id_doctor, nombre, apellidos, especialidad FROM doctores")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $doctores = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Riva Palacio - Expedición de Receta Médica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Barra superior unificada */
                .topbar-left, .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .btn-volver {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background 0.2s;
        }

        .btn-volver:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
        }

        .clinic-brand-container {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .clinic-logo {
            height: 70px;
            width: auto;
            width: auto;
            object-fit: contain;
            background: white;
            padding: 3px 6px;
            border-radius: 6px;
        }

        .clinic-brand h1 {
            font-size: 1.1rem;
            font-weight: 700;
            margin: 0;
            line-height: 1.2;
        }

        .clinic-brand p {
            font-size: 0.75rem;
            opacity: 0.9;
            margin: 0;
        }

        .user-info {
            font-size: 0.9rem;
            background: rgba(255, 255, 255, 0.15);
            padding: 6px 12px;
            border-radius: 15px;
        }

        .main-title {
            color: #059669;
            font-weight: 800;
        }
        .card-form {
            background: #ffffff;
            border: 2px solid #059669;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .section-title {
            font-size: 1rem;
            font-weight: 700;
            color: #212529;
            margin-bottom: 6px;
        }
        .badge-pill-custom {
            background-color: #e9ecef;
            color: #495057;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 50rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .badge-allergy {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 50rem;
        }
        .vital-box {
            background-color: #f0fdf4;
            border-radius: 12px;
            padding: 10px;
            text-align: center;
            border: 1px solid #bbf7d0;
        }
        
        /* Estilos específicos del formato de receta oficial impreso */
        .receta-oficial {
            background: #fff;
            border: 2px solid #059669;
            border-radius: 12px;
            padding: 40px;
            color: #212529;
            max-width: 100%;
            margin: 0 auto;
        }
        .receta-box-section {
            border: 1px solid #ced4da;
            border-radius: 6px;
            margin-bottom: 15px;
            overflow: hidden;
        }
        .receta-box-title {
            background-color: #f8f9fa;
            border-bottom: 1px solid #ced4da;
            padding: 6px 12px;
            font-weight: 700;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .receta-box-body {
            padding: 12px;
            font-size: 0.95rem;
        }

        @media print {
            .no-print, header, .btn { display: none !important; }
            body { background: white !important; padding: 0; }
            .receta-oficial { border: none !important; padding: 10px !important; box-shadow: none !important; width: 100% !important; max-width: 100% !important; }
        }
    
        .topbar {
            background: white;
            color: #064e3b;
            padding: 0 28px;
            height: 96px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(5,150,105,0.12);
            border-bottom: 1px solid #d1fae5;
            width: 100%;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .topbar .clinic-logo {
            height: 70px;
            width: auto;
            object-fit: contain;
        }
        .btn-volver {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .btn-volver:hover {
            background: #d1fae5;
            color: #064e3b;
        }
        .clinic-brand h1 { color: #064e3b; }
        .clinic-brand p { color: #059669; }
        .user-info {
            font-size: 0.82rem;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #064e3b;
            padding: 7px 14px;
            border-radius: 20px;
            font-weight: 700;
        }

</style>
</head>
<body>

<!-- BARRA SUPERIOR UNIFICADA -->
<header class="topbar no-print">
    <div class="topbar-left">
        <a href="dashboard.php" class="btn-volver">
            <i class="bi bi-arrow-left"></i> Volver al Panel Principal
        </a>
        
        <div class="clinic-brand-container">
            <img src="img/logo.jpeg" alt="Logo Vitalis Hospital" class="clinic-logo" onerror="this.style.display='none'">
            <div class="clinic-brand">
                <h1>VITALIS HOSPITAL</h1>
                <p>Expedición de Receta Médica</p>
            </div>
        </div>
    </div>
    
    <div class="topbar-right">
        <span class="user-info"><i class="fa-solid fa-shield-halved"></i> <?php echo htmlspecialchars($rol_actual); ?> (<?php echo htmlspecialchars($_SESSION['usuario'] ?? ''); ?>)</span>
        <a href="logout.php" class="btn-volver" style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;"><i class="fa-solid fa-arrow-right-from-bracket"></i> Salir</a>
    </div>
</header>

<div class="container-fluid px-4 py-4">
    
    <?php if ($receta_imprimir): ?>
        <!-- VISTA PREVIA / IMPRESIÓN DE RECETA -->
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="no-print d-flex justify-content-between mb-3">
                    <a href="recetas.php" class="btn btn-outline-secondary fw-bold rounded-pill px-4"><i class="bi bi-arrow-left"></i> Nueva Receta</a>
                    <button onclick="window.print();" class="btn btn-success fw-bold rounded-pill px-4 shadow" style="background-color: #059669; border-color: #059669;"><i class="bi bi-printer-fill me-2"></i> Imprimir Receta Oficial</button>
                </div>
                
                <div class="receta-oficial shadow-sm">
                    <!-- Cabecera: Logotipo a la izquierda, dirección al centro, QR a la derecha -->
                    <div class="row align-items-center mb-3">
                        <div class="col-4 text-start">
                            <img src="img/logo.jpeg" alt="Logotipo Vitalis Hospital" style="max-height: 75px; width: auto;" onerror="this.onerror=null; this.src='https://via.placeholder.com/150x60?text=Vitalis+Hospital';">
                        </div>
                        <div class="col-4 text-center">
                            <small class="text-muted d-block" style="font-size: 0.8rem; line-height: 1.3;">Av. Principal #100, Estado de México<br>Tel: 55-9876-5432</small>
                        </div>
                        <div class="col-4 text-end">
                            <div class="border p-2 d-inline-block bg-light rounded shadow-sm">
                                <i class="bi bi-qr-code text-dark" style="font-size: 3.5rem;"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Título RECETA MÉDICA estrictamente centrado en el medio -->
                    <div class="text-center my-4">
                        <h2 class="fw-bold m-0" style="color: #059669; letter-spacing: 2px;">RECETA MÉDICA</h2>
                    </div>

                    <!-- Datos del Paciente -->
                    <div class="receta-box-section">
                        <div class="receta-box-title text-center">Datos del Paciente</div>
                        <div class="receta-box-body">
                            <div class="row">
                                <div class="col-12 mb-1">
                                    <strong>Nombre:</strong> <?php echo htmlspecialchars($receta_imprimir['nombre_paciente']); ?> 
                                    &nbsp;|&nbsp; <strong>Edad:</strong> <?php echo $receta_imprimir['edad']; ?> años 
                                    &nbsp;|&nbsp; <strong>Peso:</strong> <?php echo $receta_imprimir['peso']; ?> kg
                                </div>
                                <div class="col-12">
                                    <strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($receta_imprimir['fecha_emision'])); ?> 
                                    &nbsp;|&nbsp; <strong>Folio:</strong> VHT-2026-<?php echo str_pad($receta_imprimir['id_receta'], 4, '0', STR_PAD_LEFT); ?>
                                </div>
                                <?php if(!empty($receta_imprimir['alergias'])): ?>
                                <div class="col-12 text-danger mt-1">
                                    <strong>Alergias:</strong> <?php echo htmlspecialchars($receta_imprimir['alergias']); ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Diagnóstico -->
                    <div class="receta-box-section">
                        <div class="receta-box-title">Diagnóstico</div>
                        <div class="receta-box-body fw-bold text-dark">
                            <?php echo htmlspecialchars($receta_imprimir['diagnostico_icd']); ?>
                        </div>
                    </div>

                    <!-- Medicamentos Prescritos -->
                    <div class="receta-box-section">
                        <div class="receta-box-title">Medicamentos Prescritos (<?php echo htmlspecialchars($receta_imprimir['tipo_atencion']); ?>)</div>
                        <div class="receta-box-body" style="white-space: pre-line; min-height: 90px;">
                            <?php echo htmlspecialchars($receta_imprimir['medicamentos']); ?>
                        </div>
                    </div>

                    <!-- Recomendaciones -->
                    <?php if(!empty($receta_imprimir['recomendaciones'])): ?>
                    <div class="receta-box-section">
                        <div class="receta-box-title">Recomendaciones</div>
                        <div class="receta-box-body" style="white-space: pre-line;">
                            <?php echo htmlspecialchars($receta_imprimir['recomendaciones']); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Dieta Recomendada -->
                    <?php if(!empty($receta_imprimir['dieta'])): ?>
                    <div class="receta-box-section">
                        <div class="receta-box-title">Dieta Recomendada</div>
                        <div class="receta-box-body">
                            <?php echo htmlspecialchars($receta_imprimir['dieta']); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Pie de página: Indicaciones y Firma del Doctor con nombre completo -->
                    <div class="row mt-5 align-items-end pt-3">
                        <div class="col-7">
                            <span class="fw-bold d-block mb-1" style="font-size: 0.9rem;">INDICACIONES GENERALES:</span>
                            <p class="text-muted small mb-0"><i class="bi bi-check-circle-fill text-success"></i> <?php echo !empty($receta_imprimir['proxima_cita']) ? "Próxima cita programada para el: " . $receta_imprimir['proxima_cita'] : "Mantener reposo e hidración adecuada según indicaciones."; ?></p>
                        </div>
                        <div class="col-5 text-end">
                            <div style="border-top: 1.5px solid #212529; display: inline-block; width: 260px; padding-top: 6px; text-align: center;">
                                <p class="fw-bold mb-0" style="font-size: 0.9rem;">
                                    Dr(a). <?php echo htmlspecialchars($receta_imprimir['d_nom'] . " " . $receta_imprimir['d_ape']); ?>
                                </p>
                                <span class="text-muted d-block" style="font-size: 0.75rem;"><?php echo htmlspecialchars($receta_imprimir['especialidad']); ?> - Vitalis Hospital</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- FORMULARIO DE CAPTURA -->
        <div class="d-flex align-items-center mb-4">
            <div class="bg-success text-white p-2 rounded-3 fs-3 me-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 55px; height: 55px; background-color: #059669 !important;">
                <i class="bi bi-prescription2"></i>
            </div>
            <h1 class="main-title fs-2 mb-0">Expedición de Receta Médica</h1>
        </div>

        <form action="recetas.php" method="POST">
            <div class="row g-4">
                
                <!-- COLUMNA IZQUIERDA -->
                <div class="col-12 col-lg-6">
                    <div class="card-form h-100">
                        
                        <!-- 1. Nombre del Paciente -->
                        <div class="mb-4">
                            <label class="section-title">1. Nombre del Paciente</label>
                            <small class="text-muted d-block mb-2">(Escribir manualmente)</small>
                            <input type="text" name="nombre_paciente" class="form-control form-control-lg bg-light" placeholder="Escriba nombre completo del paciente" required>
                        </div>

                        <!-- 2. Médico que Atendió -->
                        <div class="mb-4">
                            <label class="section-title">2. Médico que Atendió</label>
                            <select name="id_doctor" class="form-select form-select-lg border-success" required>
                                <option value="">Seleccionar médico...</option>
                                <?php foreach($doctores as $doc): ?>
                                    <option value="<?php echo $doc['id_doctor']; ?>">
                                        Dr(a). <?php echo htmlspecialchars($doc['nombre'] . " " . $doc['apellidos']); ?> (<?php echo htmlspecialchars($doc['especialidad']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Resumen del Paciente -->
                        <div class="mb-4">
                            <label class="section-title">Resumen del Paciente</label>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <span class="badge-pill-custom"><i class="bi bi-person text-success"></i> <input type="number" name="edad" placeholder="Edad" class="form-control form-control-sm d-inline-block w-auto border-0 bg-transparent" style="padding:0; width:50px;" required> años</span>
                                <span class="badge-pill-custom"><i class="bi bi-speedometer2 text-success"></i> <input type="number" step="0.1" name="peso" placeholder="Peso" class="form-control form-control-sm d-inline-block w-auto border-0 bg-transparent" style="padding:0; width:60px;" required> kg</span>
                                <span class="badge-allergy"><i class="bi bi-exclamation-triangle-fill"></i> <input type="text" name="alergias" placeholder="Alergias (ej. PENICILINA)" class="form-control form-control-sm d-inline-block w-auto border-0 bg-transparent text-danger fw-bold" style="padding:0; width:140px;"></span>
                            </div>
                        </div>

                        <!-- Signos Vitales -->
                        <div class="mb-4">
                            <label class="section-title">Signos Vitales</label>
                            <div class="row g-2 mt-1">
                                <div class="col-6">
                                    <div class="vital-box">
                                        <div class="fw-bold text-success"><i class="bi bi-heart-pulse"></i> TA</div>
                                        <input type="text" name="ta" class="form-control text-center fw-bold mt-1" placeholder="120/80">
                                        <small class="text-muted" style="font-size: 0.75rem;">Presión arterial</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="vital-box">
                                        <div class="fw-bold text-success"><i class="bi bi-thermometer-half"></i> Temp</div>
                                        <input type="text" name="temperatura" class="form-control text-center fw-bold mt-1" placeholder="36.6°C">
                                        <small class="text-muted" style="font-size: 0.75rem;">Temperatura</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Diagnóstico Clínico -->
                        <div class="mb-3">
                            <label class="section-title">Diagnóstico Clínico</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-clipboard2-pulse"></i> ICD-10</span>
                                <input type="text" name="diagnostico_icd" class="form-control" placeholder="J02.9 Faringitis aguda" required>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- COLUMNA DERECHA -->
                <div class="col-12 col-lg-6">
                    <div class="card-form h-100 d-flex flex-column justify-content-between">
                        <div>
                            <!-- 3. Indicaciones y Medicamentos -->
                            <div class="mb-4">
                                <label class="section-title mb-2"><i class="bi bi-capsule text-success"></i> 3. Indicaciones y Medicamentos</label>
                                <div class="btn-group w-100 mb-3" role="group">
                                    <input type="radio" class="btn-check" name="tipo_atencion" id="primera" value="Primera vez" checked>
                                    <label class="btn btn-outline-success fw-bold" for="primera"><i class="bi bi-check2"></i> Primera vez</label>
                                    
                                    <input type="radio" class="btn-check" name="tipo_atencion" id="continuidad" value="Continuidad">
                                    <label class="btn btn-outline-secondary fw-bold" for="continuidad">Continuidad</label>
                                </div>
                                
                                <textarea name="medicamentos" class="form-control mb-3" rows="5" placeholder="Escriba los medicamentos y dosis..." required></textarea>
                            </div>

                            <!-- 4. Recomendaciones Generales -->
                            <div class="mb-3">
                                <label class="section-title">4. Recomendaciones Generales</label>
                                <textarea name="recomendaciones" class="form-control" rows="2" placeholder="Escriba recomendaciones..."></textarea>
                            </div>

                            <!-- Dieta recomendada -->
                            <div class="mb-3">
                                <label class="section-title">Dieta recomendada</label>
                                <input type="text" name="dieta" class="form-control" placeholder="Escriba dieta...">
                            </div>

                            <!-- 5. Próxima Cita -->
                            <div class="mb-4">
                                <label class="section-title">5. Próxima Cita</label>
                                <input type="date" name="proxima_cita" class="form-control">
                            </div>
                        </div>

                        <!-- Botón de Envío -->
                        <button type="submit" name="guardar_receta" class="btn btn-success w-100 fw-bold py-3 text-white fs-5 shadow rounded-pill" style="background-color: #059669; border-color: #059669;">
                            <i class="bi bi-file-earmark-medical-fill me-2"></i> Generar Receta Médica
                        </button>
                    </div>
                </div>

            </div>
        </form>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>