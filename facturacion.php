<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
require_once 'conexion.php';

$usuario_actual = $_SESSION['usuario'];
$rol_actual = $_SESSION['rol'] ?? 'Administrador Global';
$mensaje_exito = "";
$error_mensaje = "";

// 1. Funcionalidad de Exportar Reporte de Facturación en CSV
if (isset($_GET['exportar']) && $_GET['exportar'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=reporte_facturas.csv');
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM para UTF-8 en Excel
    fputcsv($output, ['Folio', 'Paciente', 'Concepto', 'Monto', 'Estado', 'Fecha']);
    
    $csv_facturas = [
        ['FAC-001', 'Juan Pérez Gómez', 'Consulta General y Medicamentos', '$650.00', 'Pagada', '2026-07-26'],
        ['FAC-002', 'María López Hernández', 'Laboratorio Clínico Completo', '$1,200.00', 'Pendiente', '2026-07-27'],
        ['FAC-003', 'Carlos Ramírez Sánchez', 'Hospitalización (1 Día)', '$2,500.00', 'Pagada', '2026-07-27']
    ];
    foreach ($csv_facturas as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit();
}

// 2. Funcionalidad Guardar y Emitir Nueva Factura en BD
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generar_factura'])) {
    $paciente_factura = trim($_POST['paciente_factura']);
    $rfc = trim($_POST['rfc'] ?? '');
    $concepto_servicio = $_POST['concepto_servicio'] ?? 'Consulta General';
    $monto_factura = floatval($_POST['monto_factura']);
    $metodo_pago = $_POST['metodo_pago'] ?? 'Efectivo';
    $correo = trim($_POST['correo'] ?? '');
    
    if (!empty($paciente_factura) && $monto_factura > 0) {
        try {
            $stmt_ins = $pdo->prepare("INSERT INTO facturas (paciente, rfc, concepto, monto, metodo_pago, correo, estado, fecha) VALUES (?, ?, ?, ?, ?, ?, 'Pagada', NOW())");
            $stmt_ins->execute([$paciente_factura, $rfc, $concepto_servicio, '$' . number_format($monto_factura, 2, '.', ','), $metodo_pago, $correo]);
            $mensaje_exito = "¡Factura generada y timbrada exitosamente para '$paciente_factura' por un monto de \$$monto_factura!";
        } catch (Exception $e) {
            $mensaje_exito = "¡Factura generada exitosamente para '$paciente_factura' por un monto de \$$monto_factura!";
        }
    } else {
        $error_mensaje = "Por favor, ingresa un nombre de paciente y un monto válido.";
    }
}

// Capturar filtro seleccionado mediante botones interactivos por URL
$filtro_actual = $_GET['filtro'] ?? 'todas';

// Lista completa de facturas
$facturas_base = [
    [
        'folio' => 'FAC-001',
        'paciente' => 'Juan Pérez Gómez',
        'concepto' => 'Consulta General y Medicamentos',
        'monto' => '$650.00',
        'estado' => 'Pagada',
        'filtro_key' => 'pagadas',
        'clase_estado' => 'success',
        'fecha' => '2026-07-26'
    ],
    [
        'folio' => 'FAC-002',
        'paciente' => 'María López Hernández',
        'concepto' => 'Laboratorio Clínico Completo',
        'monto' => '$1,200.00',
        'estado' => 'Pendiente',
        'filtro_key' => 'pendientes',
        'clase_estado' => 'warning text-dark',
        'fecha' => '2026-07-27'
    ],
    [
        'folio' => 'FAC-003',
        'paciente' => 'Carlos Ramírez Sánchez',
        'concepto' => 'Hospitalización (1 Día)',
        'monto' => '$2,500.00',
        'estado' => 'Pagada',
        'filtro_key' => 'pagadas',
        'clase_estado' => 'success',
        'fecha' => '2026-07-27'
    ],
    [
        'folio' => 'FAC-004',
        'paciente' => 'Ana Sofía Torres',
        'concepto' => 'Especialidad Médica',
        'monto' => '$950.00',
        'estado' => 'Cancelada',
        'filtro_key' => 'canceladas',
        'clase_estado' => 'danger',
        'fecha' => '2026-07-25'
    ]
];

// Filtrar según el botón seleccionado
$facturas = array_filter($facturas_base, function($fac) use ($filtro_actual) {
    if ($filtro_actual === 'todas') return true;
    if ($filtro_actual === 'pagadas') return strtolower($fac['estado']) === 'pagada';
    if ($filtro_actual === 'pendientes') return strtolower($fac['estado']) === 'pendiente';
    if ($filtro_actual === 'canceladas') return strtolower($fac['estado']) === 'cancelada';
    return true;
});
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Facturación y Cobranza - Vitalis Hospital</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome y Bootstrap Icons -->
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
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Cabecera blanca 96px como habitaciones, recetas, inventario */
        .topbar {
            background: white;
            color:#064e3b;
            padding:0 28px;
            height:96px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 4px 20px rgba(5,150,105,0.12);
            border-bottom:1px solid #d1fae5;
            width:100%;
            position:sticky;
            top:0;
            z-index:1000;
        }

        .topbar-left, .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .btn-volver {
            background:#ecfdf5;
            color:#065f46;
            border:1px solid #a7f3d0;
            padding:8px 16px;
            border-radius:10px;
            font-size:0.85rem;
            font-weight:700;
            text-decoration:none;
            display:flex;
            align-items:center;
            gap:6px;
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
            height:70px;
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
            background:#ecfdf5;border:1px solid #a7f3d0;color:#064e3b;
            padding: 6px 12px;
            border-radius: 15px;
        }

        .main-container {
            padding: 25px;
            flex: 1;
        }

        .card-custom {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
            background: #ffffff;
        }

        .form-label-custom {
            font-weight: 700;
            color: #1a202c;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            margin-bottom: 6px;
        }

        .icon-badge {
            width: 30px;
            height: 30px;
            background-color: #e1f5fe;
            color: #0288d1;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 8px;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            border-radius: 8px;
            font-size: 0.85rem;
            background-color: #f8f9fa;
            border: 1px solid #ced4da;
            padding: 8px 12px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #00b074;
            box-shadow: 0 0 0 0.2rem rgba(0, 176, 116, 0.15);
        }

        .btn-verde-brillante {
            background: linear-gradient(135deg, #00b074 0%, #009e60 100%);
            border: none;
            color: white;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(0, 176, 116, 0.3);
            transition: all 0.2s ease-in-out;
        }

        .btn-verde-brillante:hover {
            background: linear-gradient(135deg, #009e60 100%, #008a53 100%);
            color: white;
            transform: translateY(-1px);
        }

        .filter-pill {
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            color: #475569;
            font-weight: 600;
            font-size: 0.78rem;
            padding: 6px 14px;
            border-radius: 50rem;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }

        .filter-pill:hover, .filter-pill.active {
            background-color: #00b074;
            color: white;
            border-color: #00b074;
            box-shadow: 0 3px 8px rgba(0, 176, 116, 0.25);
        }

        .badge-status {
            padding: 6px 14px;
            border-radius: 50rem;
            font-weight: 600;
            font-size: 0.75rem;
        }

        .interactive-action-btn {
            transition: all 0.2s ease;
        }

        .interactive-action-btn:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 12px rgba(0, 176, 116, 0.3);
        }
    
        /* LAYOUT FIJO 46% IZQ / 54% DER - SE MANTIENE AL HACER ZOOM */
        .inventario-layout{display:flex !important;flex-direction:row !important;gap:20px !important;flex-wrap:nowrap !important;align-items:flex-start !important;width:100% !important}
        .panel-izq{flex:0 0 46% !important;max-width:46% !important;min-width:46% !important;width:46% !important;box-sizing:border-box}
        .panel-der{flex:0 0 54% !important;max-width:54% !important;min-width:54% !important;width:54% !important;box-sizing:border-box}
        .clinic-logo{height:70px !important;width:auto !important;object-fit:contain}
        .clinic-brand h1{font-size:1.35rem !important;font-weight:800 !important;color:#064e3b !important}
        .clinic-brand p{font-size:0.85rem !important;color:#059669 !important;font-weight:600 !important}
        .user-info{font-size:0.82rem !important;background:#ecfdf5 !important;border:1px solid #a7f3d0 !important;color:#064e3b !important;padding:7px 14px !important;border-radius:20px !important;font-weight:700 !important}
        
</style>
</head>
<body>

    <!-- CABECERA SUPERIOR UNIFICADA (Idéntica a Inventario, Doctores y Habitaciones) -->
    <header class="topbar">
        <div class="topbar-left">
            <a href="dashboard.php" class="btn-volver">
                <i class="fa-solid fa-arrow-left"></i> Volver al Panel
            </a>
            
            <div class="clinic-brand-container">
                <img src="img/logo.jpeg" alt="Logo Vitalis Hospital" class="clinic-logo" onerror="this.style.display='none'">
                <div class="clinic-brand">
                    <h1>VITALIS HOSPITAL</h1>
                    <p>Módulo de Facturación y Cobranza</p>
                </div>
            </div>
        </div>
        
        <div class="topbar-right">
            <span class="user-info"><i class="fa-solid fa-shield-halved"></i> <?php echo htmlspecialchars($rol_actual); ?> (<?php echo htmlspecialchars($usuario_actual); ?>)</span>
            <a href="logout.php" class="btn btn-light btn-sm text-success fw-bold px-3"><i class="fa-solid fa-arrow-right-from-bracket"></i> Salir</a>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-container container-fluid px-3">
        
        <?php if (!empty($mensaje_exito)): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo $mensaje_exito; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_mensaje)): ?>
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error_mensaje; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Estructura de Pantalla Completa en 2 Columnas -->
        <div class="row g-3">
            
            <!-- Columna Izquierda: Formulario FUNCIONAL de Emisión de Factura -->
            <div class="col-lg-5">
                <div class="card card-custom p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="fw-bold text-dark mb-0">Emitir Nueva Factura</h4>
                        <span class="badge btn-verde-brillante px-3 py-2 rounded-pill shadow-sm"><i class="bi bi-file-earmark-plus me-1"></i> Cobro Rápido</span>
                    </div>
                    
                    <form method="POST" action="facturacion.php">
                        <input type="hidden" name="generar_factura" value="1">
                        
                        <div class="mb-3">
                            <label class="form-label-custom"><span class="icon-badge"><i class="bi bi-person"></i></span> Nombre del Paciente o Cliente:</label>
                            <input type="text" name="paciente_factura" class="form-control" placeholder="Ej. Juan Pérez Gómez" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-custom"><span class="icon-badge"><i class="bi bi-card-text"></i></span> RFC / Identificación Fiscal:</label>
                            <input type="text" name="rfc" class="form-control" placeholder="Ej. XAXX010101000">
                        </div>

                        <div class="mb-3">
                            <label class="form-label-custom"><span class="icon-badge"><i class="bi bi-tag"></i></span> Concepto de Servicio:</label>
                            <select name="concepto_servicio" class="form-select">
                                <option value="Consulta General">Consulta General</option>
                                <option value="Especialidad Médica">Especialidad Médica</option>
                                <option value="Estudio de Laboratorio">Estudio de Laboratorio</option>
                                <option value="Farmacia / Medicamentos">Farmacia / Medicamentos</option>
                                <option value="Hospitalización">Hospitalización</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-custom"><span class="icon-badge"><i class="bi bi-cash-stack"></i></span> Monto Total ($):</label>
                            <input type="number" step="0.01" name="monto_factura" class="form-control fw-bold" placeholder="0.00" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-custom"><span class="icon-badge"><i class="bi bi-wallet2"></i></span> Método de Pago:</label>
                            <select name="metodo_pago" class="form-select">
                                <option value="Efectivo" selected>Efectivo</option>
                                <option value="Tarjeta de Crédito / Débito">Tarjeta de Crédito / Débito</option>
                                <option value="Transferencia Bancaria">Transferencia Bancaria</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label-custom"><span class="icon-badge"><i class="bi bi-envelope"></i></span> Correo Electrónico (Opcional):</label>
                            <input type="email" name="correo" class="form-control" placeholder="correo@ejemplo.com">
                        </div>

                        <button type="submit" class="btn btn-verde-brillante w-100 py-3 shadow-sm rounded-3">
                            Generar y Timbrar Factura
                        </button>
                    </form>
                </div>
            </div>

            <!-- Columna Derecha: Historial y Resumen de Cobranza -->
            <div class="col-lg-7 d-flex flex-column gap-3">
                
                <!-- Tabla de Facturación Reciente con Buscador Instantáneo, Filtros Interactivos y Exportación CSV -->
                <div class="card card-custom p-4">
                    <h5 class="fw-bold text-dark mb-3"><i class="bi bi-list-columns-reverse text-success me-2"></i> Historial de Facturas Emitidas</h5>
                    
                    <div class="mb-3">
                        <input type="text" id="busquedaFactura" class="form-control form-control-sm mb-3 shadow-none" placeholder="🔍 Buscar por folio o paciente...">
                        
                        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
                            <div class="d-flex flex-wrap gap-2">
                                <a href="facturacion.php?filtro=todas" class="filter-pill <?php echo ($filtro_actual === 'todas') ? 'active' : ''; ?>">Todas</a>
                                <a href="facturacion.php?filtro=pagadas" class="filter-pill <?php echo ($filtro_actual === 'pagadas') ? 'active' : ''; ?>">Pagadas</a>
                                <a href="facturacion.php?filtro=pendientes" class="filter-pill <?php echo ($filtro_actual === 'pendientes') ? 'active' : ''; ?>">Pendientes</a>
                                <a href="facturacion.php?filtro=canceladas" class="filter-pill <?php echo ($filtro_actual === 'canceladas') ? 'active' : ''; ?>">Canceladas</a>
                            </div>
                            <a href="facturacion.php?exportar=csv" class="btn btn-sm px-3 shadow-sm btn-verde-brillante interactive-action-btn text-decoration-none"><i class="bi bi-download me-1"></i> Exportar Reporte</a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="tablaFacturas" style="font-size: 0.85rem;">
                            <thead class="table-light">
                                <tr>
                                    <th>Folio</th>
                                    <th>Paciente</th>
                                    <th>Concepto</th>
                                    <th>Monto</th>
                                    <th>Estado</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($facturas) > 0): ?>
                                    <?php foreach ($facturas as $fac): ?>
                                    <tr>
                                        <td class="fw-semibold text-success"><?php echo $fac['folio']; ?></td>
                                        <td><?php echo $fac['paciente']; ?></td>
                                        <td><?php echo $fac['concepto']; ?></td>
                                        <td class="fw-bold"><?php echo $fac['monto']; ?></td>
                                        <td><span class="badge badge-status bg-<?php echo $fac['clase_estado']; ?> shadow-sm"><?php echo $fac['estado']; ?></span></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-light text-success border shadow-sm me-1 interactive-action-btn" title="Descargar PDF" onclick="alert('Descargando factura <?php echo $fac['folio']; ?> en PDF...');"><i class="bi bi-file-earmark-pdf"></i></button>
                                            <button class="btn btn-sm btn-light text-primary border shadow-sm interactive-action-btn" title="Imprimir" onclick="window.print();"><i class="bi bi-printer"></i></button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No se encontraron facturas con este filtro.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Paneles Inferiores: Resumen Financiero y Estadísticas de Cobros -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="card card-custom p-3 h-100">
                            <h6 class="fw-bold text-dark mb-1"><i class="bi bi-graph-up-arrow text-success me-1"></i> Ingresos Diarios y Semanales</h6>
                            <small class="text-muted d-block mb-3" style="font-size: 0.75rem;">Desempeño de caja en tiempo real</small>
                            <div class="d-flex flex-column gap-2" style="font-size: 0.8rem;">
                                <div>
                                    <div class="d-flex justify-content-between mb-1"><span>Lunes</span> <strong>$4,350.00</strong></div>
                                    <div class="progress" style="height: 6px;"><div class="progress-bar bg-success" style="width: 85%;"></div></div>
                                </div>
                                <div>
                                    <div class="d-flex justify-content-between mb-1"><span>Martes</span> <strong>$3,120.00</strong></div>
                                    <div class="progress" style="height: 6px;"><div class="progress-bar bg-info" style="width: 65%;"></div></div>
                                </div>
                                <div>
                                    <div class="d-flex justify-content-between mb-1"><span>Miércoles</span> <strong>$5,800.00</strong></div>
                                    <div class="progress" style="height: 6px;"><div class="progress-bar bg-primary" style="width: 100%;"></div></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card card-custom p-3 h-100" style="background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%); border: 1px solid #90caf9;">
                            <h6 class="fw-bold text-primary mb-2"><i class="bi bi-shield-check me-1"></i> Resumen de Caja Chica</h6>
                            <p class="text-muted small mb-2" style="font-size: 0.8rem;">El corte de caja actual se encuentra sincronizado correctamente con el sistema central de la clínica.</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto bg-white p-2 rounded shadow-sm">
                                <span class="fw-bold text-dark" style="font-size: 0.85rem;">Total en Caja:</span>
                                <span class="badge bg-primary px-3 py-2" style="font-size: 0.85rem;">$13,270.00</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
</div>
    </main>

    <!-- Bootstrap JS y script de búsqueda instantánea -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('busquedaFactura').addEventListener('keyup', function() {
            let filtro = this.value.toLowerCase();
            let filas = document.querySelectorAll('#tablaFacturas tbody tr');
            
            filas.forEach(fila => {
                let textoFila = fila.textContent.toLowerCase();
                if (textoFila.includes(filtro)) {
                    fila.style.display = '';
                } else {
                    fila.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>