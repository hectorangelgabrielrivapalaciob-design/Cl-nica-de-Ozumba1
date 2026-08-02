-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-08-2026 a las 07:55:52
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `hospital_riva_palacio`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `bitacora`
--

CREATE TABLE `bitacora` (
  `id` int(11) NOT NULL,
  `creado` datetime DEFAULT current_timestamp(),
  `nombre` varchar(255) NOT NULL,
  `edad` int(11) DEFAULT NULL,
  `sexo` varchar(20) DEFAULT NULL,
  `motivo` text DEFAULT NULL,
  `habitacion` varchar(50) DEFAULT NULL,
  `alergias` text DEFAULT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  `diagnostico` text DEFAULT NULL,
  `pruebas` text DEFAULT NULL,
  `historia` text DEFAULT NULL,
  `situacion` text DEFAULT NULL,
  `precaucion` text DEFAULT NULL,
  `neuro` text DEFAULT NULL,
  `cardiaco` text DEFAULT NULL,
  `resp` text DEFAULT NULL,
  `gi` text DEFAULT NULL,
  `gu` text DEFAULT NULL,
  `musculo` text DEFAULT NULL,
  `dieta` text DEFAULT NULL,
  `vias` text DEFAULT NULL,
  `signos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`signos`)),
  `labs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`labs`)),
  `piel_estado` varchar(20) DEFAULT NULL,
  `piel_trat` text DEFAULT NULL,
  `plan` text DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `firma` varchar(255) DEFAULT NULL,
  `f_firma` date DEFAULT NULL,
  `area_hospitalaria` varchar(100) NOT NULL,
  `tipo_evento` varchar(100) NOT NULL,
  `personal_responsable` varchar(150) NOT NULL,
  `nivel_prioridad` enum('Baja','Media','Alta','Crítica') DEFAULT 'Media',
  `descripcion_detallada` text NOT NULL,
  `estado_seguimiento` enum('Registrado','En Atención','Resuelto') DEFAULT 'Registrado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id_cita` int(11) NOT NULL,
  `id_paciente` int(11) DEFAULT NULL,
  `id_doctor` int(11) DEFAULT NULL,
  `fecha_cita` datetime DEFAULT NULL,
  `motivo_detallado` text DEFAULT NULL,
  `estado` varchar(30) DEFAULT 'Pendiente',
  `estado_clinico` varchar(50) DEFAULT 'Estable',
  `nombre_paciente` varchar(255) DEFAULT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `fecha_hora` datetime DEFAULT NULL,
  `consultorio` varchar(100) DEFAULT NULL,
  `tipo_cita` varchar(50) DEFAULT NULL,
  `medico_asignado` varchar(100) DEFAULT NULL,
  `prioridad` varchar(50) DEFAULT NULL,
  `folio_previo` varchar(50) DEFAULT NULL,
  `motivo_consulta` text DEFAULT NULL,
  `estatus` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id_cita`, `id_paciente`, `id_doctor`, `fecha_cita`, `motivo_detallado`, `estado`, `estado_clinico`, `nombre_paciente`, `telefono`, `fecha_hora`, `consultorio`, `tipo_cita`, `medico_asignado`, `prioridad`, `folio_previo`, `motivo_consulta`, `estatus`) VALUES
(12, NULL, NULL, NULL, NULL, 'Pendiente', 'En observación', 'HECTOR ANGEL GABRIEL RIVA PALACIO BANDA', '5578901234', '2026-07-27 22:12:00', 'Sala 1 - Urgencias', 'Primera vez', 'Dra. Sofía Martínez', 'Media', '', 'Mental mente no se encuentra bien, ancidad, miedo, rencor, ira. por pensar que su novia era para el, cuando en realidad, el era para ella pero ella no era para el', 'Confirmada'),
(14, NULL, NULL, NULL, NULL, 'Pendiente', 'Estable', 'Asael Armando Del Valle Cielos', '5578901234', '2026-07-27 22:41:00', 'Sala 1 - Urgencias', 'Primera vez', 'Dra. Gabriela Mendoza', 'Media', '', 'es pendejo', 'Confirmada'),
(16, NULL, NULL, NULL, NULL, 'Pendiente', 'En observación', 'Edgar Hiram Riva Palacio Banda', '5611219142', '2026-07-28 10:23:00', 'Sala 1 - Urgencias', 'Primera vez', 'Dra. Sofía Martínez', 'Alta', '', 'convulciones', 'Confirmada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `doctores`
--

CREATE TABLE `doctores` (
  `id_doctor` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `especialidad` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `apellidos` varchar(100) DEFAULT NULL,
  `estatus` varchar(50) DEFAULT 'Disponible'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `doctores`
--

INSERT INTO `doctores` (`id_doctor`, `nombre`, `especialidad`, `telefono`, `apellidos`, `estatus`) VALUES
(1, 'Dr. Alejandro Ruiz', 'Cardiología', '555-0101', NULL, 'Disponible'),
(2, 'Dra. Sofía Martínez', 'Pediatría', '555-0102', NULL, 'Disponible'),
(3, 'Dr. Carlos Hernández', 'Medicina General', '555-0103', NULL, 'Disponible'),
(4, 'Dra. Kenia Benites ', 'Ginecología', '555-0104', NULL, 'Disponible'),
(5, 'Dr. Miguel Ángel Torres', 'Traumatología', '555-0105', NULL, 'Disponible'),
(6, 'Dra. Ana Patricia Morales', 'Dermatología', '555-0106', NULL, 'Disponible'),
(7, 'Dr. Jorge Luis Ramírez', 'Neurología', '555-0107', NULL, 'Disponible'),
(8, 'Dra. Carmen Sánchez', 'Oftalmología', '555-0108', NULL, 'Disponible'),
(9, 'Dr. Fernando Díaz', 'Otorrinolaringología', '555-0109', NULL, 'Disponible'),
(10, 'Dra. Rosa Isela Castro', 'Urología', '555-0110', NULL, 'Disponible'),
(11, 'Dr. Ricardo Ortiz', 'Psiquiatría', '555-0111', NULL, 'Disponible'),
(12, 'Dra. Gabriela Mendoza', 'Cardiología Pediátrica', '555-0112', NULL, 'Disponible'),
(13, 'Dr. Francisco Javier Luna', 'Oncología', '555-0113', NULL, 'Disponible'),
(14, 'Dra. Beatriz Adriana Flores', 'Endocrinología', '555-0114', NULL, 'Disponible'),
(15, 'Dr. Eduardo Vargas', 'Nefrología', '555-0115', NULL, 'Disponible'),
(16, 'Dra. Claudia Jimena Rojas', 'Pneumología', '555-0116', NULL, 'Disponible'),
(17, 'Dr. Mario Alberto Cruz', 'Reumatología', '555-0117', NULL, 'Disponible'),
(18, 'Dra. Daniela Navarro', 'Medicina Interna', '555-0118', NULL, 'Disponible'),
(19, 'Dr. Héctor Gabriel Gallardo', 'Cirugía General', '555-0119', NULL, 'Disponible'),
(20, 'Dra. Verónica Silva', 'Geriatría', '555-0120', NULL, 'Disponible'),
(21, 'Dr. Sergio Armando Medina', 'Angiología', '555-0121', NULL, 'Disponible'),
(22, 'Dra. Diana Laura Ríos', 'Alergología', '555-0122', NULL, 'Disponible'),
(23, 'Dr. Roberto Carlos Espinoza', 'Infectología', '555-0123', NULL, 'Disponible'),
(24, 'Dra. Mónica Estefanía Aguilar', 'Hematología', '555-0124', NULL, 'Disponible'),
(25, 'Dr. Esteban Montero', 'Medicina de Urgencias', '555-0125', NULL, 'Disponible');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `habitaciones`
--

CREATE TABLE `habitaciones` (
  `id_habitacion` int(11) NOT NULL,
  `numero` varchar(20) NOT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'Disponible',
  `id_paciente` int(11) DEFAULT NULL,
  `estado_clinico` varchar(50) DEFAULT 'Estable',
  `alerta_emergencia` varchar(100) DEFAULT 'Ninguna',
  `doctor_asignado` varchar(150) DEFAULT 'No asignado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `habitaciones`
--

INSERT INTO `habitaciones` (`id_habitacion`, `numero`, `tipo`, `estado`, `id_paciente`, `estado_clinico`, `alerta_emergencia`, `doctor_asignado`) VALUES
(46, '1', 'UCI', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(47, '2', 'UCI', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(48, '3', 'UCI', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(49, '4', 'UCI', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(50, '5', 'UCI', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(51, '6', 'UCI', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(52, '7', 'UCI', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(53, '8', 'UCI', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(54, '9', 'UCI', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(55, '10', 'UCI', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(56, '11', 'Urgencias', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(57, '12', 'Urgencias', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(58, '13', 'Urgencias', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(59, '14', 'Urgencias', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(60, '15', 'Urgencias', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(61, '16', 'Urgencias', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(62, '17', 'Urgencias', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(63, '18', 'Urgencias', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(64, '19', 'Urgencias', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(65, '20', 'Urgencias', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(66, '21', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(67, '22', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(68, '23', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(69, '24', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(70, '25', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(71, '26', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(72, '27', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(73, '28', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(74, '29', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(75, '30', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(76, '31', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(77, '32', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(78, '33', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(79, '34', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(80, '35', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(81, '36', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(82, '37', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(83, '38', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(84, '39', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(85, '40', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(86, '41', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(87, '42', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(88, '43', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(89, '44', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado'),
(90, '45', 'General', 'Disponible', NULL, 'Estable', 'Ninguna', 'No asignado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario_farmacia`
--

CREATE TABLE `inventario_farmacia` (
  `id_inventario` int(11) NOT NULL,
  `id_medicamento` int(11) DEFAULT NULL,
  `nombre` varchar(150) NOT NULL,
  `categoria` varchar(100) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `estado` varchar(50) NOT NULL DEFAULT 'Disponible',
  `lote` varchar(50) NOT NULL,
  `vencimiento` date NOT NULL,
  `proveedor` varchar(150) NOT NULL,
  `ubicacion` varchar(100) NOT NULL,
  `codigo_barras` varchar(100) NOT NULL,
  `consumo_reciente` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `laboratorio`
--

CREATE TABLE `laboratorio` (
  `id_laboratorio` int(11) NOT NULL,
  `id_paciente` int(11) DEFAULT NULL,
  `tipo_prueba` varchar(100) NOT NULL,
  `resultado` text DEFAULT NULL,
  `fecha_prueba` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacientes`
--

CREATE TABLE `pacientes` (
  `id_paciente` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(100) DEFAULT NULL,
  `edad` int(11) DEFAULT NULL,
  `genero` varchar(20) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `tipo_sangre` varchar(5) DEFAULT NULL,
  `alergias` varchar(255) DEFAULT NULL,
  `estado_clinico` varchar(50) DEFAULT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  `hora_ingreso` time DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`id_paciente`, `nombre`, `apellidos`, `edad`, `genero`, `telefono`, `tipo_sangre`, `alergias`, `estado_clinico`, `fecha_ingreso`, `hora_ingreso`, `direccion`, `fecha_registro`) VALUES
(10, 'HECTOR ANGEL GABRIEL', 'RIVA PALACIO BANDA', 19, 'Masculino', '5611219142', 'O+', 'es un pendejo por creerle a su novia', 'Crítico', NULL, NULL, NULL, '2026-07-28 06:31:40'),
(16, 'Edgar Hiram Riva Palacio Banda', '', 0, 'Masculino', '', 'O+', 'Ninguna', 'Observación', NULL, NULL, NULL, '2026-07-28 10:27:21'),
(17, 'Asael Armando Del Valle Cielos', '', 0, 'Masculino', '', 'O+', 'Ninguna', 'Observación', NULL, NULL, NULL, '2026-07-31 12:02:52');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recetas`
--

CREATE TABLE `recetas` (
  `id_receta` int(11) NOT NULL,
  `id_cita` int(11) DEFAULT NULL,
  `detalles` text DEFAULT NULL,
  `fecha_emision` timestamp NOT NULL DEFAULT current_timestamp(),
  `nombre_paciente` varchar(150) DEFAULT NULL,
  `edad` int(11) DEFAULT NULL,
  `peso` decimal(5,2) DEFAULT NULL,
  `alergias` varchar(255) DEFAULT NULL,
  `ta` varchar(20) DEFAULT NULL,
  `temperatura` varchar(20) DEFAULT NULL,
  `diagnostico_icd` varchar(255) DEFAULT NULL,
  `tipo_atencion` varchar(50) DEFAULT NULL,
  `medicamentos` text DEFAULT NULL,
  `recomendaciones` text DEFAULT NULL,
  `dieta` text DEFAULT NULL,
  `proxima_cita` date DEFAULT NULL,
  `id_doctor` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `recetas`
--

INSERT INTO `recetas` (`id_receta`, `id_cita`, `detalles`, `fecha_emision`, `nombre_paciente`, `edad`, `peso`, `alergias`, `ta`, `temperatura`, `diagnostico_icd`, `tipo_atencion`, `medicamentos`, `recomendaciones`, `dieta`, `proxima_cita`, `id_doctor`) VALUES
(1, NULL, NULL, '2026-07-26 06:04:21', 'Asael Armando Del Valle Cielos', 19, 73.00, '', '120/80', '32.3', 'Escoliosis lubar', 'Primera vez', 'Paracetamol 500gm, ampicilina 500mg', 'colgarse de una barra por 1 o 2 minutos, sobadas corpores y terapia', 'no comer muchas carnes rojas y mas jugos, vitaminas', '2026-07-30', 0),
(2, NULL, NULL, '2026-07-26 06:11:33', 'Asael Armando Del Valle Cielos', 19, 73.00, '', '120/80', '32.3°C', 'Escoliosis lubar', 'Primera vez', 'Paracetamol de 500gm\r\nAmpicilina de 500gm', 'Terapia, colgarse de una barra por 1 o 2 minutos, sobada corporal', 'no comer muchas carnes rojas y mas jugos, vitaminas', '2026-07-30', 0),
(3, NULL, NULL, '2026-07-26 20:06:00', 'Asael Armando Del Valle Cielos', 19, 72.00, 'Tramadol', '120/80', '32.3°C', 'Escoliosis lubar', 'Primera vez', 'Paracetamol 500gm\r\nAmpicilina de 500gm', 'Estiramientos, Colgarse de una barra por 1 o 2 minutos, terapia fisica, no cargar coas pesadas y reposo', 'no comer muchas carnes rojas y mas jugos, vitaminas', '2026-07-30', 2),
(4, NULL, NULL, '2026-07-27 03:19:02', 'Asael Armando Del Valle Cielos', 19, 72.00, 'Tramadol', '120/80', '32.3°C', 'Escoliosis lubar', 'Primera vez', 'sdfghjkcxxcvbn', 'huwdhuaafg3hafp3qua7', 'no comer muchas carnes rojas y mas jugos, vitaminas', '2026-07-30', 2),
(5, NULL, NULL, '2026-07-27 21:09:57', 'Asael Armando Del Valle Cielos', 19, 72.00, 'Tramadol', '120/80', '32.3°C', 'Pendejiosis', 'Primera vez', 'Dejar de pensar en pedejadas, distraerce con un libro o leyendo la biblio para que se purifique', 'no dejarlo solo, corre el reisgo de que se mate por pendejo', 'no comer muchas carnes rojas y mas jugos, vitaminas', '2026-07-27', 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reporte_enfermeria`
--

CREATE TABLE `reporte_enfermeria` (
  `id_reporte` int(11) NOT NULL,
  `id_paciente` int(11) DEFAULT NULL,
  `nombre` varchar(255) NOT NULL,
  `edad` int(11) DEFAULT NULL,
  `sexo` enum('Femenino','Masculino','Otro') DEFAULT 'Otro',
  `motivo_ingreso` text DEFAULT NULL,
  `habitacion` varchar(50) DEFAULT NULL,
  `alergias` text DEFAULT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  `diagnostico_principal` text DEFAULT NULL,
  `situacion_riesgo_caida` tinyint(1) DEFAULT 0,
  `situacion_alarma` tinyint(1) DEFAULT 0,
  `situacion_confusion` tinyint(1) DEFAULT 0,
  `situacion_restricciones` tinyint(1) DEFAULT 0,
  `situacion_suicidio` tinyint(1) DEFAULT 0,
  `precaucion_ninguna` tinyint(1) DEFAULT 1,
  `precaucion_gotas` tinyint(1) DEFAULT 0,
  `precaucion_contacto` tinyint(1) DEFAULT 0,
  `precaucion_aerea` tinyint(1) DEFAULT 0,
  `precaucion_convulsion` tinyint(1) DEFAULT 0,
  `pruebas_procedimientos` text DEFAULT NULL,
  `historia_medica` text DEFAULT NULL,
  `vias_tipo` varchar(255) DEFAULT NULL,
  `vias_velocidad` varchar(50) DEFAULT NULL,
  `vias_notas` text DEFAULT NULL,
  `signos_vitales` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`signos_vitales`)),
  `lab_hgb` varchar(20) DEFAULT NULL,
  `lab_hct` varchar(20) DEFAULT NULL,
  `lab_wbc` varchar(20) DEFAULT NULL,
  `lab_plt` varchar(20) DEFAULT NULL,
  `lab_na` varchar(20) DEFAULT NULL,
  `lab_k` varchar(20) DEFAULT NULL,
  `lab_creatinina` varchar(20) DEFAULT NULL,
  `lab_bun` varchar(20) DEFAULT NULL,
  `lab_otros` text DEFAULT NULL,
  `val_neuro` text DEFAULT NULL,
  `val_cardiaco` text DEFAULT NULL,
  `val_respiratorio` text DEFAULT NULL,
  `val_gi` text DEFAULT NULL,
  `val_gu` text DEFAULT NULL,
  `val_musculo` text DEFAULT NULL,
  `val_dieta` text DEFAULT NULL,
  `piel_estado` enum('Integra','Herida','Quirurgica','Escara') DEFAULT 'Integra',
  `piel_marcas` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`piel_marcas`)),
  `piel_tratamiento` text DEFAULT NULL,
  `plan_objetivo` text DEFAULT NULL,
  `plan_intervenciones` text DEFAULT NULL,
  `plan_observaciones` text DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `fecha_firma` date DEFAULT NULL,
  `firma_enfermeria` varchar(255) DEFAULT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reporte_enfermeria_final`
--

CREATE TABLE `reporte_enfermeria_final` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) DEFAULT NULL,
  `edad` int(11) DEFAULT NULL,
  `sexo` varchar(20) DEFAULT NULL,
  `motivo` text DEFAULT NULL,
  `habitacion` varchar(50) DEFAULT NULL,
  `alergias` text DEFAULT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  `diagnostico` text DEFAULT NULL,
  `pruebas` text DEFAULT NULL,
  `historia` text DEFAULT NULL,
  `situacion` text DEFAULT NULL,
  `precaucion` text DEFAULT NULL,
  `neuro` text DEFAULT NULL,
  `cardiaco` text DEFAULT NULL,
  `resp` text DEFAULT NULL,
  `gi` text DEFAULT NULL,
  `gu` text DEFAULT NULL,
  `musculo` text DEFAULT NULL,
  `dieta` text DEFAULT NULL,
  `vias` text DEFAULT NULL,
  `signos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`signos`)),
  `labs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`labs`)),
  `piel_estado` varchar(20) DEFAULT NULL,
  `piel_trat` text DEFAULT NULL,
  `marcas` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`marcas`)),
  `plan` text DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `firma` varchar(255) DEFAULT NULL,
  `f_firma` date DEFAULT NULL,
  `creado` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reporte_enfermeria_v2`
--

CREATE TABLE `reporte_enfermeria_v2` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) DEFAULT NULL,
  `edad` int(11) DEFAULT NULL,
  `sexo` varchar(20) DEFAULT NULL,
  `motivo` text DEFAULT NULL,
  `habitacion` varchar(50) DEFAULT NULL,
  `alergias` text DEFAULT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  `diagnostico` text DEFAULT NULL,
  `pruebas` text DEFAULT NULL,
  `historia` text DEFAULT NULL,
  `situacion` text DEFAULT NULL,
  `precaucion` text DEFAULT NULL,
  `valoraciones` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`valoraciones`)),
  `vias` text DEFAULT NULL,
  `signos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`signos`)),
  `labs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`labs`)),
  `piel_estado` varchar(20) DEFAULT NULL,
  `piel_trat` text DEFAULT NULL,
  `plan` text DEFAULT NULL,
  `notas` text DEFAULT NULL,
  `firma` varchar(255) DEFAULT NULL,
  `fecha_firma` date DEFAULT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre_rol`) VALUES
(1, 'Administrador'),
(2, 'Doctor');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_sistema`
--

CREATE TABLE `usuarios_sistema` (
  `id_usuario` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios_sistema`
--

INSERT INTO `usuarios_sistema` (`id_usuario`, `id_rol`, `usuario`, `password_hash`, `correo`, `estado`) VALUES
(1, 1, 'riva_palacio0102', 'HectorA117', 'hectorangelgabrielrivapalaciob@gmail.com', 'Activo'),
(29, 2, 'doctor.alejandro', 'Doc2026_01', NULL, 'Activo'),
(30, 2, 'doctor.sofia', 'Doc2026_02', NULL, 'Activo'),
(31, 2, 'doctor.carlos', 'Doc2026_03', NULL, 'Activo'),
(32, 2, 'doctor.kenia', 'Doc2026_04', NULL, 'Activo'),
(33, 2, 'doctor.miguel', 'Doc2026_05', NULL, 'Activo'),
(34, 2, 'doctor.ana', 'Doc2026_06', NULL, 'Activo'),
(35, 2, 'doctor.jorge', 'Doc2026_07', NULL, 'Activo'),
(36, 2, 'doctor.carmen', 'Doc2026_08', NULL, 'Activo'),
(37, 2, 'doctor.fernando', 'Doc2026_09', NULL, 'Activo'),
(38, 2, 'doctor.rosa', 'Doc2026_10', NULL, 'Activo'),
(39, 2, 'doctor.ricardo', 'Doc2026_11', NULL, 'Activo'),
(40, 2, 'doctor.gabriela', 'Doc2026_12', NULL, 'Activo'),
(41, 2, 'doctor.francisco', 'Doc2026_13', NULL, 'Activo'),
(42, 2, 'doctor.beatriz', 'Doc2026_14', NULL, 'Activo'),
(43, 2, 'doctor.eduardo', 'Doc2026_15', NULL, 'Activo'),
(44, 2, 'doctor.claudia', 'Doc2026_16', NULL, 'Activo'),
(45, 2, 'doctor.mario', 'Doc2026_17', NULL, 'Activo'),
(46, 2, 'doctor.daniela', 'Doc2026_18', NULL, 'Activo'),
(47, 2, 'doctor.hector', 'Doc2026_19', NULL, 'Activo'),
(48, 2, 'doctor.veronica', 'Doc2026_20', NULL, 'Activo'),
(49, 2, 'doctor.sergio', 'Doc2026_21', NULL, 'Activo'),
(50, 2, 'doctor.diana', 'Doc2026_22', NULL, 'Activo'),
(51, 2, 'doctor.roberto', 'Doc2026_23', NULL, 'Activo'),
(52, 2, 'doctor.monica', 'Doc2026_24', NULL, 'Activo'),
(53, 2, 'doctor.esteban', 'Doc2026_25', NULL, 'Activo'),
(54, 2, 'dr.alejandro.ruiz', 'Doc2026_01', '', 'Activo'),
(55, 2, 'dra.sofia.martinez', 'Doc2026_02', '', 'Activo'),
(56, 2, 'dr.carlos.hernandez', 'Doc2026_03', '', 'Activo'),
(57, 2, 'dra.kenia.benites', 'Doc2026_04', '', 'Activo'),
(58, 2, 'dr.miguel.torres', 'Doc2026_05', '', 'Activo'),
(59, 2, 'dra.ana.morales', 'Doc2026_06', '', 'Activo'),
(60, 2, 'dr.jorge.ramirez', 'Doc2026_07', '', 'Activo'),
(61, 2, 'dra.carmen.sanchez', 'Doc2026_08', '', 'Activo'),
(62, 2, 'dr.fernando.diaz', 'Doc2026_09', '', 'Activo'),
(63, 2, 'dra.rosa.castro', 'Doc2026_10', '', 'Activo'),
(64, 2, 'dr.ricardo.ortiz', 'Doc2026_11', '', 'Activo'),
(65, 2, 'dra.gabriela.mendoza', 'Doc2026_12', '', 'Activo'),
(66, 2, 'dr.francisco.luna', 'Doc2026_13', '', 'Activo'),
(67, 2, 'dra.beatriz.flores', 'Doc2026_14', '', 'Activo'),
(68, 2, 'dr.eduardo.vargas', 'Doc2026_15', '', 'Activo'),
(69, 2, 'dra.claudia.rojas', 'Doc2026_16', '', 'Activo'),
(70, 2, 'dr.mario.cruz', 'Doc2026_17', '', 'Activo'),
(71, 2, 'dra.daniela.navarro', 'Doc2026_18', '', 'Activo'),
(72, 2, 'dr.hector.gallardo', 'Doc2026_19', '', 'Activo'),
(73, 2, 'dra.veronica.silva', 'Doc2026_20', '', 'Activo'),
(74, 2, 'dr.sergio.medina', 'Doc2026_21', '', 'Activo'),
(75, 2, 'dra.diana.rios', 'Doc2026_22', '', 'Activo'),
(76, 2, 'dr.roberto.espinoza', 'Doc2026_23', '', 'Activo'),
(77, 2, 'dra.monica.aguilar', 'Doc2026_24', '', 'Activo'),
(78, 2, 'dr.esteban.montero', 'Doc2026_25', '', 'Activo');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `bitacora`
--
ALTER TABLE `bitacora`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id_cita`),
  ADD KEY `id_paciente` (`id_paciente`),
  ADD KEY `id_doctor` (`id_doctor`);

--
-- Indices de la tabla `doctores`
--
ALTER TABLE `doctores`
  ADD PRIMARY KEY (`id_doctor`);

--
-- Indices de la tabla `habitaciones`
--
ALTER TABLE `habitaciones`
  ADD PRIMARY KEY (`id_habitacion`);

--
-- Indices de la tabla `inventario_farmacia`
--
ALTER TABLE `inventario_farmacia`
  ADD PRIMARY KEY (`id_inventario`);

--
-- Indices de la tabla `laboratorio`
--
ALTER TABLE `laboratorio`
  ADD PRIMARY KEY (`id_laboratorio`),
  ADD KEY `id_paciente` (`id_paciente`);

--
-- Indices de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id_paciente`);

--
-- Indices de la tabla `recetas`
--
ALTER TABLE `recetas`
  ADD PRIMARY KEY (`id_receta`),
  ADD KEY `id_cita` (`id_cita`);

--
-- Indices de la tabla `reporte_enfermeria`
--
ALTER TABLE `reporte_enfermeria`
  ADD PRIMARY KEY (`id_reporte`);

--
-- Indices de la tabla `reporte_enfermeria_final`
--
ALTER TABLE `reporte_enfermeria_final`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `reporte_enfermeria_v2`
--
ALTER TABLE `reporte_enfermeria_v2`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `usuarios_sistema`
--
ALTER TABLE `usuarios_sistema`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD KEY `id_rol` (`id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `bitacora`
--
ALTER TABLE `bitacora`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id_cita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `doctores`
--
ALTER TABLE `doctores`
  MODIFY `id_doctor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de la tabla `habitaciones`
--
ALTER TABLE `habitaciones`
  MODIFY `id_habitacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT de la tabla `inventario_farmacia`
--
ALTER TABLE `inventario_farmacia`
  MODIFY `id_inventario` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `laboratorio`
--
ALTER TABLE `laboratorio`
  MODIFY `id_laboratorio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id_paciente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `recetas`
--
ALTER TABLE `recetas`
  MODIFY `id_receta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `reporte_enfermeria`
--
ALTER TABLE `reporte_enfermeria`
  MODIFY `id_reporte` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `reporte_enfermeria_final`
--
ALTER TABLE `reporte_enfermeria_final`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `reporte_enfermeria_v2`
--
ALTER TABLE `reporte_enfermeria_v2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios_sistema`
--
ALTER TABLE `usuarios_sistema`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `citas_ibfk_1` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id_paciente`),
  ADD CONSTRAINT `citas_ibfk_2` FOREIGN KEY (`id_doctor`) REFERENCES `doctores` (`id_doctor`);

--
-- Filtros para la tabla `laboratorio`
--
ALTER TABLE `laboratorio`
  ADD CONSTRAINT `laboratorio_ibfk_1` FOREIGN KEY (`id_paciente`) REFERENCES `pacientes` (`id_paciente`);

--
-- Filtros para la tabla `recetas`
--
ALTER TABLE `recetas`
  ADD CONSTRAINT `recetas_ibfk_1` FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id_cita`);

--
-- Filtros para la tabla `usuarios_sistema`
--
ALTER TABLE `usuarios_sistema`
  ADD CONSTRAINT `usuarios_sistema_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
