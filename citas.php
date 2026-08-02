<?php
session_start();
require_once 'conexion.php';

// Lógica para procesar el formulario cuando se envía por POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nombre_paciente'])) {
    $nombre_paciente = trim($_POST['nombre_paciente']);
    $telefono = trim($_POST['telefono']);
    $fecha_hora = trim($_POST['fecha_hora']);
    $consultorio = trim($_POST['consultorio']);
    $tipo_cita = trim($_POST['tipo_cita']);
    $medico_asignado = trim($_POST['medico_asignado']);
    $estado_clinico = trim($_POST['estado_clinico']);
    $prioridad = trim($_POST['prioridad']);
    $folio_previo = trim($_POST['folio_previo']);
    $motivo_consulta = trim($_POST['motivo_consulta']);

    try {
        $stmt = $pdo->prepare("INSERT INTO citas (nombre_paciente, telefono, fecha_hora, consultorio, tipo_cita, medico_asignado, estado_clinico, prioridad, folio_previo, motivo_consulta, estatus) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Confirmada')");
        $stmt->execute([$nombre_paciente, $telefono, $fecha_hora, $consultorio, $tipo_cita, $medico_asignado, $estado_clinico, $prioridad, $folio_previo, $motivo_consulta]);
        
        header("Location: citas.php");
        exit();
    } catch (PDOException $e) {
        $error_mensaje = "Error al guardar la cita: " . $e->getMessage();
    }
}

// Lógica para eliminar cita usando el campo real 'id_cita'
if (isset($_GET['eliminar'])) {
    $id_eliminar = $_GET['eliminar'];
    try {
        $stmt_del = $pdo->prepare("DELETE FROM citas WHERE id_cita = ?");
        $stmt_del->execute([$id_eliminar]);
        header("Location: citas.php");
        exit();
    } catch (PDOException $e) {
        $error_mensaje = "Error al eliminar la cita.";
    }
}

// Capturar el término de búsqueda si el usuario escribió algo
$busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

try {
    if ($busqueda !== '') {
        // Si hay texto en el buscador, filtramos por nombre del paciente
        $stmt_citas = $pdo->prepare("SELECT * FROM citas WHERE nombre_paciente LIKE ? ORDER BY id_cita DESC");
        $stmt_citas->execute(["%" . $busqueda . "%"]);
    } else {
        // Si no, traemos todas las citas
        $stmt_citas = $pdo->query("SELECT * FROM citas ORDER BY id_cita DESC");
    }
    $lista_citas = $stmt_citas->fetchAll();
} catch (PDOException $e) {
    $lista_citas = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clínica de Ozumba - Panel de Administración</title>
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

        .topbar{background:white;color:#064e3b;padding:0 28px;height:96px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 4px 20px rgba(5,150,105,0.12);border-bottom:1px solid #d1fae5;position:sticky;top:0;z-index:1000;width:100%}
        .topbar-left,.topbar-right{display:flex;align-items:center;gap:15px}
        .btn-volver{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;padding:8px 16px;border-radius:10px;font-weight:700;text-decoration:none;display:flex;gap:6px;align-items:center;font-size:0.85rem}
        .btn-volver:hover{background:#d1fae5;color:#064e3b}
        .clinic-brand-container{display:flex;align-items:center;gap:12px}
        .clinic-logo{height:70px;width:auto;object-fit:contain;background:white;padding:2px 4px;border-radius:8px}
        .clinic-brand h1{font-size:1.35rem;font-weight:800;margin:0;line-height:1.2;color:#064e3b}
        .clinic-brand p{font-size:0.85rem;margin:0;color:#059669;font-weight:600}
        .user-info{font-size:0.82rem;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;padding:7px 14px;border-radius:20px;font-weight:700}

        .main-container {
            padding: 20px;
            flex: 1;
        }

        .panel-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #e5e7eb;
        }

        .btn-primary-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        .btn-primary-custom:hover {
            background-color: #047857;
            border-color: #047857;
            color: white;
        }
    </style>
</head>
<body>

    <header class="topbar">
        <div class="topbar-left">
            <a href="dashboard.php" class="btn-volver"><i class="fa-solid fa-arrow-left"></i> Volver al Panel Principal</a>
            <div class="clinic-brand-container">
                <img src="img/logo.jpeg" alt="Logo Clínica de Ozumba" class="clinic-logo" onerror="this.style.display='none'">
                <div class="clinic-brand">
                    <h1 style="font-size:1.35rem;font-weight:800;margin:0;color:#064e3b">CLÍNICA DE OZUMBA</h1>
                    <p style="margin:0;color:#059669;font-weight:600;font-size:0.85rem">Control de Citas • Panel de Administración</p>
                </div>
            </div>
        </div>
        <div class="topbar-right">
            <span class="user-info"><i class="fa-solid fa-shield-halved"></i> Administrador</span>
            <a href="logout.php" class="btn-volver" style="background:#fef2f2;border-color:#fecaca;color:#dc2626">Salir</a>
        </div>
    </header>

    <main class="main-container container-fluid">
        <?php if (isset($error_mensaje)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error_mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            
            <!-- PANEL IZQUIERDO: Agendar Nueva Cita -->
            <div class="col-lg-5">
                <div class="panel-card">
                    <form action="" method="POST">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold text-dark m-0" style="font-size: 1.1rem;">Agendar Nueva Cita</h5>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="continuidadSwitch" checked>
                                <label class="form-check-label small text-muted" for="continuidadSwitch">Continuidad</label>
                            </div>
                        </div>

                        <!-- Nombre del Paciente -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Nombre del Paciente *</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                <input type="text" class="form-control" name="nombre_paciente" placeholder="Ej. María López" required>
                            </div>
                        </div>

                        <!-- Teléfono y Fecha -->
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-secondary">Teléfono</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="font-size: 0.8rem;">+52</span>
                                    <input type="text" class="form-control" name="telefono" placeholder="55 55 1234 5678">
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-secondary">Fecha y Hora *</label>
                                <input type="datetime-local" class="form-control" name="fecha_hora" required>
                            </div>
                        </div>

                        <!-- Consultorio y Tipo de Cita -->
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-secondary">Consultorio/Sala *</label>
                                <select class="form-select" name="consultorio" required>
                                    <option value="" selected disabled>Seleccione sala...</option>
                                    <option value="Sala 1 - Urgencias">Sala 1 - Urgencias</option>
                                    <option value="Sala 2 - Pediatría">Sala 2 - Pediatría</option>
                                    <option value="Sala 3 - Cardiología">Sala 3 - Cardiología</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-secondary">Tipo de Cita</label>
                                <select class="form-select" name="tipo_cita">
                                    <option value="Continuidad" selected>Continuidad</option>
                                    <option value="Primera vez">Primera vez</option>
                                    <option value="Subsecuente">Subsecuente</option>
                                </select>
                            </div>
                        </div>

                        <!-- Médico Asignado -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Médico Asignado *</label>
                            <select class="form-select" name="medico_asignado" required>
                                <option value="" selected disabled>Seleccione médico...</option>
                                <option value="Dra. Gabriela Mendoza">Dra. Gabriela Mendoza</option>
                                <option value="Dra. Sofía Martínez">Dra. Sofía Martínez</option>
                            </select>
                        </div>

                        <!-- Estado Clínico -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Estado Clínico del Paciente</label>
                            <select class="form-select" name="estado_clinico">
                                <option value="Estable" selected>Estable</option>
                                <option value="En observación">En observación</option>
                                <option value="Delicado">Delicado</option>
                                <option value="Crítico">Crítico</option>
                            </select>
                        </div>

                        <!-- Prioridad -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary d-block">Prioridad</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="prioridad" id="prio_baja" value="Baja" checked>
                                <label class="btn btn-outline-primary btn-sm" for="prio_baja">Baja</label>

                                <input type="radio" class="btn-check" name="prioridad" id="prio_media" value="Media">
                                <label class="btn btn-outline-warning text-dark btn-sm" for="prio_media">Media</label>

                                <input type="radio" class="btn-check" name="prioridad" id="prio_alta" value="Alta">
                                <label class="btn btn-outline-danger btn-sm" for="prio_alta">Alta</label>

                                <input type="radio" class="btn-check" name="prioridad" id="prio_urgente" value="Urgente">
                                <label class="btn btn-danger text-white btn-sm" for="prio_urgente">Urgente</label>
                            </div>
                        </div>

                        <!-- Folio de Cita Previa -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Folio de Cita Previa</label>
                            <input type="text" class="form-control" name="folio_previo" placeholder="Ej. FOL-2026-1847 (opcional)">
                        </div>

                        <!-- Motivo de la Consulta -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Motivo de la Consulta</label>
                            <textarea class="form-control" name="motivo_consulta" rows="2" placeholder="Seguimiento de hipertensión..."></textarea>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fa-solid fa-calendar-check"></i> Guardar y Agendar Cita
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- PANEL DERECHO: Agenda de Citas Activas con Buscador -->
            <div class="col-lg-7">
                <div class="panel-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark m-0" style="font-size: 1.1rem;">
                            <i class="fa-solid fa-calendar-days text-success"></i> Agenda de Citas Activas
                        </h5>
                    </div>

                    <!-- Formulario de Buscador -->
                    <form method="GET" action="citas.php" class="input-group mb-3">
                        <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                        <input type="text" class="form-control" name="buscar" placeholder="Buscar por nombre de paciente..." value="<?php echo htmlspecialchars($busqueda); ?>">
                        <button class="btn btn-outline-success" type="submit">Buscar</button>
                        <?php if ($busqueda !== ''): ?>
                            <a href="citas.php" class="btn btn-outline-secondary" title="Limpiar búsqueda"><i class="fa-solid fa-rotate-left"></i></a>
                        <?php endif; ?>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Paciente</th>
                                    <th>Médico</th>
                                    <th>Fecha y Hora</th>
                                    <th>Motivo</th>
                                    <th>Estado Clínico</th>
                                    <th>Estatus</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($lista_citas) > 0): ?>
                                    <?php foreach ($lista_citas as $row): 
                                        $badge_class = "bg-warning text-dark";
                                        $estado_c = $row['estado_clinico'] ?? '';
                                        if ($estado_c == 'Estable') $badge_class = "bg-success";
                                        if ($estado_c == 'Crítico' || $estado_c == 'Delicado') $badge_class = "bg-danger";
                                        if ($estado_c == 'En observación') $badge_class = "bg-info text-dark";
                                    ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($row['id_cita']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['nombre_paciente']); ?></td>
                                            <td><?php echo htmlspecialchars($row['medico_asignado']); ?></td>
                                            <td><?php echo htmlspecialchars($row['fecha_hora']); ?></td>
                                            <td><?php echo htmlspecialchars($row['motivo_consulta']); ?></td>
                                            <td><span class="badge <?php echo $badge_class; ?>"><?php echo htmlspecialchars($row['estado_clinico']); ?></span></td>
                                            <td><span class="badge bg-success"><?php echo htmlspecialchars($row['estatus']); ?></span></td>
                                            <td>
                                                <a href="citas.php?eliminar=<?php echo $row['id_cita']; ?>" class="btn btn-sm btn-outline-danger p-1" onclick="return confirm('¿Está seguro de eliminar esta cita?');"><i class="fa-solid fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">No se encontraron citas registradas con ese nombre.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>