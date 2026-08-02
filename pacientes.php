<?php
session_start();
require_once 'conexion.php';

// Procesar inserción de nuevo paciente usando los nombres exactos de tu base de datos
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nombre'])) {
    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $edad = trim($_POST['edad']);
    $genero = trim($_POST['genero']);
    $telefono = trim($_POST['telefono']);
    $tipo_sangre = trim($_POST['tipo_sangre']);
    $alergias = trim($_POST['alergias']);
    $estado_clinico = trim($_POST['estado_clinico']);
    $fecha_registro = date('Y-m-d H:i:s');

    // Crear columna programa_familiar si no existe (funcion acordada)
    try{ $pdo->exec("ALTER TABLE pacientes ADD COLUMN IF NOT EXISTS programa_familiar VARCHAR(100) DEFAULT 'General'"); }catch(Exception $e){}
    try{ $pdo->exec("ALTER TABLE pacientes ADD COLUMN IF NOT EXISTS folio_familiar VARCHAR(50) NULL"); }catch(Exception $e){}
    $programa_familiar = trim($_POST['programa_familiar'] ?? 'General');
    $folio_familiar = trim($_POST['folio_familiar'] ?? '');

    try {
        $stmt = $pdo->prepare("INSERT INTO pacientes (nombre, apellidos, edad, genero, telefono, tipo_sangre, alergias, estado_clinico, fecha_registro, programa_familiar, folio_familiar) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $apellidos, $edad, $genero, $telefono, $tipo_sangre, $alergias, $estado_clinico, $fecha_registro, $programa_familiar, $folio_familiar]);
        header("Location: pacientes.php");
        exit();
    } catch (PDOException $e) {
        $error_mensaje = "Error al registrar el paciente: " . $e->getMessage();
    }
}

// Lógica segura para eliminar paciente evitando errores si alguna tabla usa otro nombre de columna
if (isset($_GET['eliminar'])) {
    $id_eliminar = $_GET['eliminar'];
    try {
        $pdo->beginTransaction();
        
        // Intentar limpiar dependencias de forma segura e individual
        try { $pdo->prepare("DELETE FROM laboratorio WHERE id_paciente = ?")->execute([$id_eliminar]); } catch (PDOException $ex) {}
        try { $pdo->prepare("DELETE FROM recetas WHERE id_paciente = ?")->execute([$id_eliminar]); } catch (PDOException $ex) {}
        try { $pdo->prepare("DELETE FROM citas WHERE id_paciente = ?")->execute([$id_eliminar]); } catch (PDOException $ex) {}

        // Finalmente eliminar el registro del paciente
        $stmt_del = $pdo->prepare("DELETE FROM pacientes WHERE id_paciente = ?");
        $stmt_del->execute([$id_eliminar]);

        $pdo->commit();
        header("Location: pacientes.php");
        exit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error_mensaje = "Error al eliminar el registro: " . $e->getMessage();
    }
}

// Obtener todos los pacientes de la base de datos
try {
    $stmt_pacientes = $pdo->query("SELECT * FROM pacientes ORDER BY id_paciente DESC");
    $lista_pacientes = $stmt_pacientes->fetchAll();
} catch (PDOException $e) {
    $lista_pacientes = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clínica de Ozumba - Control de Pacientes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #047857 0%, #10b981 100%);
            --primary-color: #059669;
            --primary-hover: #047857;
            --bg-main: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --border-color: #e5e7eb;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg-main); color: var(--text-main); display: flex; flex-direction: column; min-height: 100vh; }

        .topbar{background:white;color:#064e3b;padding:0 28px;height:96px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 4px 20px rgba(5,150,105,0.12);border-bottom:1px solid #d1fae5;position:sticky;top:0;z-index:1000}
        .topbar-left{display:flex;align-items:center;gap:15px}
        .btn-back-top{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;padding:8px 16px;border-radius:10px;font-weight:700;font-size:0.85rem;text-decoration:none;display:flex;align-items:center;gap:6px}
        .btn-back-top:hover{background:#d1fae5;color:#064e3b}
        .clinic-brand-container{display:flex;align-items:center;gap:12px}
        .clinic-logo{height:70px;width:auto;object-fit:contain;background:white;padding:2px 4px;border-radius:8px}
        .clinic-brand h1{font-size:1.35rem;font-weight:800;margin:0;color:#064e3b}
        .clinic-brand p{font-size:0.85rem;margin:0;color:#059669;font-weight:600}
        .topbar-right{display:flex;align-items:center;gap:10px}
        .user-info{font-size:0.82rem;background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;padding:7px 14px;border-radius:20px;font-weight:700}

        .main-container { flex: 1; padding: 25px 35px; width: 100%; max-width: 100%; margin: 0 auto; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
        .page-header-titles h2 { font-size: 1.5rem; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 12px; }
        .page-header-titles p { color: var(--text-muted); font-size: 0.9rem; margin-top: 4px; }
        .header-actions { display: flex; gap: 10px; }
        .btn-export { background: #2563eb; color: white; border: none; padding: 10px 16px; border-radius: 8px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; }
        .btn-export:hover { background: #1d4ed8; }

        /* Distribución fija 46% izquierda 54% derecha - no se deforma al zoom */
        .pacientes-layout { display: grid; grid-template-columns: 46% 54%; gap: 25px; align-items: start; width:100%; }
        .pacientes-layout > * { min-width:0; }
        @media (max-width: 1200px) { .pacientes-layout { grid-template-columns: 1fr; } }

        .card { background: var(--card-bg); border-radius: 12px; border: 1px solid var(--border-color); box-shadow: 0 1px 3px rgba(0,0,0,0.04); padding: 24px; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid var(--border-color); }
        .card-header h3 { font-size: 1.15rem; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 10px; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .form-group { margin-bottom: 4px; }
        .form-group.full-width { grid-column: span 2; }
        .form-group label { display: block; font-size: 0.82rem; font-weight: 600; margin-bottom: 5px; color: var(--text-main); }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; padding: 8px 10px; border: 1.5px solid var(--border-color); border-radius: 8px; font-size: 0.88rem; outline: none; background: #ffffff; color: var(--text-main);
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12);
        }

        .btn-submit {
            background: var(--primary-color); color: white; border: none; width: 100%; padding: 11px; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 0.92rem; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 8px; grid-column: span 2;
        }
        .btn-submit:hover { background: var(--primary-hover); }

        .table-toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 15px; flex-wrap: wrap; }
        .search-box { position: relative; flex: 1; min-width: 200px; }
        .search-box input { width: 100%; padding: 9px 14px 9px 38px; border: 1.5px solid var(--border-color); border-radius: 8px; font-size: 0.95rem; outline: none; background: #f9fafb; }
        .search-box i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted); }
        .filter-status { padding: 9px 14px; border: 1.5px solid var(--border-color); border-radius: 8px; font-size: 0.90rem; background: #f9fafb; color: var(--text-main); outline: none; cursor: pointer; }

        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; white-space: nowrap; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid var(--border-color); }
        th { background-color: #f8fafc; font-weight: 700; color: var(--text-main); text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; }
        tbody tr:hover { background-color: #f9fafb; }

        .badge { padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; display: inline-flex; align-items: center; gap: 5px; }
        .badge-stable { background: #d1fae5; color: #065f46; }
        .badge-observation { background: #fef3c7; color: #92400e; }
        .badge-critical { background: #fee2e2; color: #991b1b; }

        .actions-cell { display: flex; gap: 6px; justify-content: center; }
        .btn-action { border: 1px solid var(--border-color); cursor: pointer; font-size: 0.85rem; padding: 5px 9px; border-radius: 6px; background: white; text-decoration: none; display: inline-flex; align-items: center; }
        .btn-action.view { color: #2563eb; }
        .btn-action.delete { color: #dc2626; }

        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); backdrop-filter: blur(2px); z-index: 1000; display: none; justify-content: center; align-items: center; padding: 20px; }
        .modal-overlay.active { display: flex; }
        .modal-card { background: white; border-radius: 12px; width: 100%; max-width: 620px; padding: 30px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 12px; }
        .modal-close { background: none; border: none; font-size: 1.2rem; cursor: pointer; color: var(--text-muted); }
        .modal-body p { margin-bottom: 10px; font-size: 0.93rem; }
        .modal-body strong { color: var(--text-main); display: inline-block; width: 180px; }
    </style>
</head>
<body>

    <header class="topbar">
        <div class="topbar-left">
            <a href="dashboard.php" class="btn-back-top"><i class="fa-solid fa-arrow-left"></i> Volver al Panel</a>
            <div class="clinic-brand-container">
                <img src="img/logo.jpeg" alt="Logo" class="clinic-logo">
                <div class="clinic-brand">
                    <h1>CLÍNICA DE OZUMBA</h1>
                    <p>Módulo de Control de Pacientes</p>
                </div>
            </div>
        </div>
        <div class="topbar-right">
            <span class="user-info"><i class="fa-solid fa-user-shield"></i> Administrador Global</span>
        </div>
    </header>

    <main class="main-container">
        <?php if (isset($error_mensaje)): ?>
            <div style="margin-bottom: 20px; padding: 12px; background: #fee2e2; color: #991b1b; border-radius: 8px; font-weight: 500;">
                <i class="fa-solid fa-triangle-exclamation"></i> <?php echo $error_mensaje; ?>
            </div>
        <?php endif; ?>

        <div class="page-header">
            <div class="page-header-titles">
                <h2><i class="fa-solid fa-hospital-user" style="color: var(--primary-color);"></i> Control y Expedientes de Pacientes</h2>
                <p>Gestión de registros clínicos, datos personales, alergias y estado de salud actual.</p>
            </div>
            <div class="header-actions">
                <button class="btn-export" onclick="alert('Generando reporte...');"><i class="fa-solid fa-download"></i> Descargar Reporte</button>
            </div>
        </div>

        <div class="pacientes-layout">
            
            <!-- Panel izquierdo (mitad de pantalla) -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-user-plus" style="color: var(--primary-color);"></i> Registrar Nuevo Paciente</h3>
                </div>
                <form action="" method="POST">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nombre(s):</label>
                            <input type="text" name="nombre" placeholder="Ej. Carlos" required>
                        </div>
                        <div class="form-group">
                            <label>Apellidos:</label>
                            <input type="text" name="apellidos" placeholder="Ej. Mendoza" required>
                        </div>
                        <div class="form-group">
                            <label>Edad:</label>
                            <input type="number" name="edad" placeholder="Ej. 42" required>
                        </div>
                        <div class="form-group">
                            <label>Género:</label>
                            <select name="genero" required>
                                <option value="">Seleccionar...</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Número de Contacto:</label>
                            <input type="text" name="telefono" placeholder="Ej. 5512345678" required>
                        </div>
                        <div class="form-group">
                            <label>Tipo de Sangre:</label>
                            <select name="tipo_sangre" required>
                                <option value="">Seleccionar...</option>
                                <option value="O+">O+</option><option value="O-">O-</option>
                                <option value="A+">A+</option><option value="A-">A-</option>
                                <option value="B+">B+</option><option value="B-">B-</option>
                                <option value="AB+">AB+</option><option value="AB-">AB-</option>
                            </select>
                        </div>
                        <div class="form-group full-width">
                            <label>Alergias o Antecedentes:</label>
                            <textarea name="alergias" rows="2" placeholder="Ej. Penicilina" required></textarea>
                        </div>
                        <div class="form-group full-width">
                            <label>Estado Clínico:</label>
                            <select name="estado_clinico" required>
                                <option value="">Seleccionar estado...</option>
                                <option value="Estable">Estable</option>
                                <option value="En observación">En observación</option>
                                <option value="Crítico">Crítico</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-submit">
                            <i class="fa-solid fa-floppy-disk"></i> Guardar Expediente de Paciente
                        </button>
                    </div>
                </form>
            </div>

            <!-- Panel derecho (mitad de pantalla) -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fa-solid fa-table-list" style="color: var(--primary-color);"></i> Lista de Pacientes Registrados</h3>
                </div>
                
                <div class="table-toolbar">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="searchInput" placeholder="Buscar..." onkeyup="filtrarTabla()">
                    </div>
                    <select class="filter-status" id="statusFilter" onchange="filtrarTabla()">
                        <option value="">Todos los estados</option>
                        <option value="Estable">Estable</option>
                        <option value="En observación">En observación</option>
                        <option value="Crítico">Crítico</option>
                    </select>
                </div>

                <div class="table-responsive">
                    <table id="pacientesTable">
                        <thead>
                            <tr>
                                <th>ID Paciente</th>
                                <th>Paciente</th>
                                <th>Edad / Género</th>
                                <th>Contacto</th>
                                <th>Sangre</th>
                                <th>Programa Familiar</th>
                                <th>Estado Clínico</th>
                                <th style="text-align: center;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="pacientesTableBody">
                            <?php if (count($lista_pacientes) > 0): ?>
                                <?php foreach ($lista_pacientes as $row): 
                                    $estado = $row['estado_clinico'];
                                    $badge_class = 'badge-stable';
                                    $badge_icon = 'fa-circle-check';
                                    if (strtolower($estado) == 'en observación') { $badge_class = 'badge-observation'; $badge_icon = 'fa-triangle-exclamation'; }
                                    if (strtolower($estado) == 'crítico') { $badge_class = 'badge-critical'; $badge_icon = 'fa-fire'; }
                                ?>
                                    <tr data-estado="<?php echo htmlspecialchars($estado); ?>">
                                        <td><strong>PAC-<?php echo str_pad($row['id_paciente'], 3, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['nombre'] . ' ' . $row['apellidos']); ?></td>
                                        <td><?php echo htmlspecialchars($row['edad']); ?> años (<?php echo htmlspecialchars($row['genero']); ?>)</td>
                                        <td><?php echo htmlspecialchars($row['telefono']); ?></td>
                                        <td><span class="badge" style="background:#f1f5f9; color:#334155; font-weight:700;"><?php echo htmlspecialchars($row['tipo_sangre']); ?></span></td>
                                        <td><span class="badge" style="background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0"><i class="fa-solid fa-people-group"></i> <?php echo htmlspecialchars($row['programa_familiar'] ?? 'General'); ?><?php if(!empty($row['folio_familiar'])) echo ' - '.htmlspecialchars($row['folio_familiar']); ?></span></td>
                                        <td><span class="badge <?php echo $badge_class; ?>"><i class="fa-solid <?php echo $badge_icon; ?>"></i> <?php echo htmlspecialchars($estado); ?></span></td>
                                        <td class="actions-cell">
                                            <button class="btn-action view" onclick="verDetalle('PAC-<?php echo str_pad($row['id_paciente'], 3, '0', STR_PAD_LEFT); ?>', '<?php echo addslashes($row['nombre'] . ' ' . $row['apellidos']); ?>', '<?php echo addslashes($row['edad']); ?>', '<?php echo addslashes($row['genero']); ?>', '<?php echo addslashes($row['telefono']); ?>', '<?php echo addslashes($row['tipo_sangre']); ?>', '<?php echo addslashes($row['alergias']); ?>', '<?php echo addslashes($estado); ?>', '<?php echo addslashes($row['fecha_registro']); ?>')"><i class="fa-solid fa-eye"></i></button>
                                            <a href="pacientes.php?eliminar=<?php echo $row['id_paciente']; ?>" class="btn-action delete" onclick="return confirm('¿Estás seguro de eliminar este expediente?');"><i class="fa-solid fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 20px; color: var(--text-muted);">No hay pacientes registrados en la base de datos.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <div class="modal-overlay" id="detalleModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3><i class="fa-solid fa-id-card" style="color: var(--primary-color);"></i> Expediente Clínico</h3>
                <button class="modal-close" onclick="cerrarModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="modal-body" id="modalContent"></div>
            <div style="margin-top: 20px; text-align: right;">
                <button onclick="window.print()" class="btn-submit" style="width: auto; padding: 8px 20px; display: inline-flex;"><i class="fa-solid fa-print"></i> Imprimir</button>
            </div>
        </div>
    </div>

    <script>
        function filtrarTabla() {
            const searchText = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            const filas = document.querySelectorAll('#pacientesTableBody tr');

            filas.forEach(fila => {
                const textoFila = fila.innerText.toLowerCase();
                const estadoFila = fila.getAttribute('data-estado');
                const matchSearch = textoFila.includes(searchText);
                const matchStatus = statusFilter === "" || estadoFila === statusFilter;
                fila.style.display = (matchSearch && matchStatus) ? "" : "none";
            });
        }

        function verDetalle(id, nombre, edad, genero, tel, sangre, alergias, estado, fecha) {
            document.getElementById('modalContent').innerHTML = `
                <p><strong>ID:</strong> ${id}</p>
                <p><strong>Nombre:</strong> ${nombre}</p>
                <p><strong>Edad:</strong> ${edad} años</p>
                <p><strong>Género:</strong> ${genero}</p>
                <p><strong>Teléfono:</strong> ${tel}</p>
                <p><strong>Tipo de Sangre:</strong> ${sangre}</p>
                <p><strong>Alergias:</strong> ${alergias}</p>
                <p><strong>Estado Clínico:</strong> ${estado}</p>
                <p><strong>Fecha Registro:</strong> ${fecha}</p>
            `;
            document.getElementById('detalleModal').classList.add('active');
        }

        function cerrarModal() {
            document.getElementById('detalleModal').classList.remove('active');
        }
    </script>
</body>
</html>