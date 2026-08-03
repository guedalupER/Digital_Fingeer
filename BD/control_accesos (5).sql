-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 22, 2025 at 09:22 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `control_accesos`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrador`
--

CREATE TABLE `administrador` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `contrasena` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `administrador`
--

INSERT INTO `administrador` (`id`, `usuario`, `contrasena`) VALUES
(1, 'admin', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `adscripcion`
--

CREATE TABLE `adscripcion` (
  `id` int(11) NOT NULL,
  `nombre_carrera` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adscripcion`
--

INSERT INTO `adscripcion` (`id`, `nombre_carrera`) VALUES
(1, 'Ingeniería Química'),
(2, 'Ingeniería en Computación'),
(3, 'Ingeniería en Matemáticas'),
(4, 'Ingeniería Mecánica'),
(5, 'Ingeniería en Sistemas Inteligencia Artificial'),
(6, 'Matemáticas Aplicadas'),
(7, 'Ingeniería Química Industrial');

-- --------------------------------------------------------

--
-- Table structure for table `area_destino`
--

CREATE TABLE `area_destino` (
  `id_area_destino` int(11) NOT NULL,
  `id_visitante` int(11) DEFAULT NULL,
  `nombre_area` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `area_destino`
--

INSERT INTO `area_destino` (`id_area_destino`, `id_visitante`, `nombre_area`) VALUES
(1, 1, 'Sala de conferencias'),
(2, 2, 'Auditorio'),
(3, 1, 'Recursos Humanos'),
(4, 2, 'Auditorio Principal'),
(5, 3, 'Sala de Juntas'),
(6, 4, 'Centro de Convenciones'),
(7, 5, 'Laboratorio de Electrónica'),
(8, 6, 'Oficinas Administrativas'),
(9, 7, 'Sala de Reuniones'),
(10, 8, 'Departamento de Ingeniería'),
(11, 9, 'Área Académica');

-- --------------------------------------------------------

--
-- Table structure for table `entradasalidas`
--

CREATE TABLE `entradasalidas` (
  `id_registro` int(11) NOT NULL,
  `fecha` date DEFAULT NULL,
  `hora_entrada` time DEFAULT NULL,
  `hora_salida` time DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `id_visitante` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `entradasalidas`
--

INSERT INTO `entradasalidas` (`id_registro`, `fecha`, `hora_entrada`, `hora_salida`, `id_usuario`, `id_visitante`) VALUES
(171, '2025-09-09', '11:42:00', '11:41:11', NULL, NULL),
(175, '2025-09-20', '12:33:00', '12:33:46', NULL, NULL),
(177, '2025-09-04', '15:35:00', '12:43:39', NULL, 0),
(178, '2025-09-05', '15:45:00', '12:49:24', NULL, 2),
(179, '2025-09-01', '09:15:00', '11:45:00', NULL, 1),
(180, '2025-09-01', '10:30:00', '13:00:00', NULL, 2),
(181, '2025-09-02', '08:50:00', '10:10:00', NULL, 11),
(182, '2025-09-02', '09:05:00', '12:30:00', NULL, 15),
(183, '2025-09-03', '11:00:00', '13:20:00', NULL, 17),
(184, '2025-09-03', '12:15:00', '14:00:00', NULL, 23),
(185, '2025-09-04', '09:45:00', '12:10:00', NULL, 25),
(186, '2025-09-04', '10:20:00', '12:45:00', NULL, 26),
(187, '2025-09-05', '08:35:00', '11:00:00', NULL, 27),
(188, '2025-09-05', '09:10:00', '11:50:00', NULL, 28),
(189, '2025-09-06', '13:00:00', '15:30:00', NULL, 29),
(190, '2025-09-06', '09:25:00', '11:15:00', NULL, 30),
(191, '2025-09-07', '10:40:00', '13:10:00', NULL, 31),
(192, '2025-09-07', '11:50:00', '14:05:00', NULL, 32),
(193, '2025-09-08', '08:10:00', '10:50:00', NULL, 33),
(194, '2025-09-08', '09:15:00', '11:40:00', NULL, 34),
(195, '2025-09-09', '10:00:00', '12:20:00', NULL, 35),
(196, '2025-09-09', '08:50:00', '11:30:00', NULL, 36),
(197, '2025-09-10', '09:30:00', '12:00:00', NULL, 37),
(198, '2025-09-10', '11:10:00', '13:45:00', NULL, 38),
(199, '2025-09-11', '09:05:00', '11:55:00', NULL, 46),
(200, '2025-09-11', '10:50:00', '13:25:00', NULL, 47),
(201, '2025-09-12', '08:30:00', '10:50:00', NULL, 48),
(202, '2025-09-12', '09:15:00', '12:15:00', NULL, 49),
(203, '2025-09-13', '10:00:00', '13:10:00', NULL, 50),
(204, '2025-09-13', '11:20:00', '14:00:00', NULL, 51),
(205, '2025-09-14', '08:40:00', '11:30:00', NULL, 52),
(206, '2025-09-14', '09:55:00', '12:25:00', NULL, 53),
(207, '2025-09-15', '10:15:00', '13:30:00', NULL, 58),
(208, '2025-09-15', '11:05:00', '14:10:00', NULL, 59),
(209, '2025-09-16', '08:50:00', '11:00:00', NULL, 60),
(210, '2025-09-16', '09:35:00', '12:05:00', NULL, 61),
(211, '2025-09-17', '10:25:00', '13:40:00', NULL, 62),
(212, '2025-09-17', '11:15:00', '14:20:00', NULL, 63),
(213, '2025-09-18', '09:00:00', '11:45:00', NULL, 65),
(214, '2025-09-18', '10:30:00', '12:55:00', NULL, 68),
(215, '2025-09-19', '08:45:00', '11:10:00', NULL, 69),
(216, '2025-09-19', '09:50:00', '12:15:00', NULL, 70),
(217, '2025-09-20', '10:40:00', '13:25:00', NULL, 71),
(218, '2025-09-20', '11:30:00', '14:05:00', NULL, 72),
(219, '2025-09-21', '09:20:00', '12:00:00', NULL, 73),
(220, '2025-09-21', '08:55:00', '11:35:00', NULL, 74),
(221, '2025-09-22', '10:15:00', '12:45:00', NULL, 75),
(222, '2025-09-22', '12:23:00', NULL, NULL, 76),
(223, '2025-09-10', '12:29:00', NULL, NULL, 77),
(224, '2025-09-16', '12:29:00', '12:32:13', NULL, 78),
(225, '2025-09-27', '12:41:00', '12:38:22', NULL, 79),
(226, '2025-09-09', '12:41:00', '12:40:26', NULL, 80),
(227, '2025-09-21', '16:44:00', '12:45:01', NULL, 81),
(228, '2025-09-25', '12:53:00', NULL, NULL, 82),
(229, '2025-09-09', '12:55:00', NULL, NULL, 83),
(230, '2025-09-11', '12:56:00', '13:00:23', NULL, 84),
(231, '2025-09-11', '12:56:00', '12:59:31', NULL, 85);

-- --------------------------------------------------------

--
-- Table structure for table `huellasdactilares`
--

CREATE TABLE `huellasdactilares` (
  `id_huella` int(11) NOT NULL,
  `minucias` blob DEFAULT NULL,
  `distancia_minucias` float DEFAULT NULL,
  `orientacion` float DEFAULT NULL,
  `plantilla_biometrica` blob DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `huellasdactilares`
--

INSERT INTO `huellasdactilares` (`id_huella`, `minucias`, `distancia_minucias`, `orientacion`, `plantilla_biometrica`, `id_usuario`) VALUES
(1, 0x4d696e756369617331, 0.5, 30, 0x506c616e74696c6c6131, 1),
(2, 0x4d696e756369617332, 0.6, 35, 0x506c616e74696c6c6132, 2),
(3, 0x4d696e756369617333, 0.7, 40, 0x506c616e74696c6c6133, 3),
(4, 0x4d696e756369617334, 0.5, 50, 0x506c616e74696c6c6134, 4),
(5, 0x4d696e756369617335, 0.8, 45, 0x506c616e74696c6c6135, 5),
(6, 0x4d696e756369617336, 0.6, 38, 0x506c616e74696c6c6136, 6),
(7, 0x4d696e756369617337, 0.4, 60, 0x506c616e74696c6c6137, 7),
(8, 0x4d696e756369617338, 0.5, 70, 0x506c616e74696c6c6138, 8),
(9, 0x4d696e756369617339, 0.7, 55, 0x506c616e74696c6c6139, 9),
(10, 0xde7e981193d402137294bbe113bc33fb, 0, 115, 0x30, 1),
(11, 0xe23468ea41ad929453ad9ef082081183, 0, 63, 0x30, 1),
(12, 0x25e50512611e8262785e8935a6e2794e, 0, 237, 0x30, 6),
(13, 0x9dcd6132ff12e6168b11fb73249d1247, 0, 298, 0x30, 1),
(14, 0x2e0b7299923f4a2c9eb095cc20f57e16, 0, 92, 0x30, 1),
(55, 0x6d696e75636961735f7573756172696f5f31315f6875656c6c615f31, 0.67, 80, 0x706c616e74696c6c615f365f312e62696e, 11),
(56, 0x6d696e75636961735f7573756172696f5f31315f6875656c6c615f32, 0.671, 81, 0x706c616e74696c6c615f365f322e62696e, 11),
(57, 0x6d696e75636961735f7573756172696f5f31325f6875656c6c615f31, 0.78, 120, 0x706c616e74696c6c615f375f312e62696e, 12),
(58, 0x6d696e75636961735f7573756172696f5f31325f6875656c6c615f32, 0.781, 121, 0x706c616e74696c6c615f375f322e62696e, 12),
(59, 0x6d696e75636961735f7573756172696f5f31335f6875656c6c615f31, 0.89, 150, 0x706c616e74696c6c615f385f312e62696e, 13),
(60, 0x6d696e75636961735f7573756172696f5f31335f6875656c6c615f32, 0.891, 151, 0x706c616e74696c6c615f385f322e62696e, 13),
(61, 0x6d696e75636961735f7573756172696f5f31345f6875656c6c615f31, 0.98, 180, 0x706c616e74696c6c615f395f312e62696e, 14),
(62, 0x6d696e75636961735f7573756172696f5f31345f6875656c6c615f32, 0.981, 181, 0x706c616e74696c6c615f395f322e62696e, 14),
(63, 0x6d696e75636961735f7573756172696f5f31355f6875656c6c615f31, 1.09, 210, 0x706c616e74696c6c615f31305f312e62696e, 15),
(64, 0x6d696e75636961735f7573756172696f5f31355f6875656c6c615f32, 1.091, 211, 0x706c616e74696c6c615f31305f322e62696e, 15),
(65, 0x6d696e75636961735f7573756172696f5f31365f6875656c6c615f31, 0.67, 80, 0x706c616e74696c6c615f365f312e62696e, 16),
(66, 0x6d696e75636961735f7573756172696f5f31365f6875656c6c615f32, 0.671, 81, 0x706c616e74696c6c615f365f322e62696e, 16),
(67, 0x6d696e75636961735f7573756172696f5f31375f6875656c6c615f31, 0.78, 120, 0x706c616e74696c6c615f375f312e62696e, 17),
(68, 0x6d696e75636961735f7573756172696f5f31375f6875656c6c615f32, 0.781, 121, 0x706c616e74696c6c615f375f322e62696e, 17),
(69, 0x6d696e75636961735f7573756172696f5f31385f6875656c6c615f31, 0.89, 150, 0x706c616e74696c6c615f385f312e62696e, 18),
(70, 0x6d696e75636961735f7573756172696f5f31385f6875656c6c615f32, 0.891, 151, 0x706c616e74696c6c615f385f322e62696e, 18),
(71, 0x6d696e75636961735f7573756172696f5f31395f6875656c6c615f31, 0.98, 180, 0x706c616e74696c6c615f395f312e62696e, 19),
(72, 0x6d696e75636961735f7573756172696f5f31395f6875656c6c615f32, 0.981, 181, 0x706c616e74696c6c615f395f322e62696e, 19),
(73, 0x6d696e75636961735f7573756172696f5f32305f6875656c6c615f31, 1.09, 210, 0x706c616e74696c6c615f31305f312e62696e, 20),
(74, 0x6d696e75636961735f7573756172696f5f32305f6875656c6c615f32, 1.091, 211, 0x706c616e74696c6c615f31305f322e62696e, 20),
(75, 0x5aed76a428452a3804341dc453a49fda, 0, 240, 0x30, 1),
(76, 0xb2e605f12e4e64d1498e0b472ddd2f0f, 0, 39, 0x30, 6),
(77, 0x6ad39a95090f562e00c6df7479dbfc39, 0, 113, 0x30, 12),
(78, 0x1ef3d22e5ce4f573841762bd8d7274be, 0, 61, 0x30, 1),
(79, NULL, 0, 320, NULL, 1),
(80, NULL, 0, 158, NULL, 1),
(81, NULL, 0, 156, NULL, 6),
(82, NULL, 0, 129, NULL, 19);

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `matricula_o_numero_empleado` varchar(50) DEFAULT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `apellido_paterno` varchar(100) DEFAULT NULL,
  `apellido_materno` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo_electronico` varchar(100) DEFAULT NULL,
  `rol` enum('alumno','maestro','personal_administrativo') DEFAULT NULL,
  `id_adscripcion` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `matricula_o_numero_empleado`, `nombre`, `apellido_paterno`, `apellido_materno`, `telefono`, `correo_electronico`, `rol`, `id_adscripcion`) VALUES
(1, '20222189', 'Juan', 'Pérez', 'González', '1234567890', 'juan.perez@correo.com', 'alumno', 1),
(2, '2102', 'María', 'Gómez', 'Rodríguez', '1234567891', 'maria.gomez@correo.com', 'maestro', 2),
(3, '2123', 'Carlos', 'Martínez', 'López', '1234567892', 'carlos.martinez@correo.com', 'maestro', 3),
(4, '20221104', 'Ana', 'Hernández', 'Sánchez', '1234567893', 'ana.hernandez@correo.com', 'alumno', 4),
(5, '20221105', 'Luis', 'Vega', 'Ramírez', '1234567894', 'luis.vega@correo.com', 'alumno', 5),
(6, '20221106', 'Elena', 'Ruiz', 'Morales', '1234567895', 'elena.ruiz@correo.com', 'personal_administrativo', 6),
(7, '20221107', 'David', 'Díaz', 'Castillo', '1234567896', 'david.diaz@correo.com', 'alumno', 7),
(8, '20221108', 'José', 'García', 'Fernández', '1234567897', 'jose.garcia@correo.com', 'alumno', 1),
(9, '20221109', 'Laura', 'López', 'Torres', '1234567898', 'laura.lopez@correo.com', 'alumno', 2),
(11, '20222194', 'Melani Guadalupe', 'Espina', 'Rodriguez', '2411009876', '20222194@gmail.com', 'alumno', 2),
(12, '20221212', 'Melani', 'Rodríguez', 'Gutiérrez', '1234567890', 'melani.rodriguez@correo.com', 'alumno', 2),
(13, '20210005', 'Ricardo', 'Jiménez', 'Cruz', '2465671234', 'ricardo.jimenez@example.com', 'alumno', 1),
(14, '20210006', 'Lucía', 'Sánchez', 'Morales', '2466782345', 'lucia.sanchez@example.com', 'personal_administrativo', 2),
(15, '', 'Jorge', 'Ríos', 'González', '2467893456', 'jorge.rios@example.com', 'alumno', 3),
(16, '20210008', 'Verónica', 'Lozano', 'Paredes', '2468904567', 'veronica.lozano@example.com', 'alumno', 4),
(17, '1005', 'Raúl', 'García', 'Fernández', '2469015678', 'raul.garcia@example.com', 'alumno', 5),
(18, '1006', 'Patricia', 'Salazar', 'Hernández', '2469126789', 'patricia.salazar@example.com', 'alumno', 6),
(19, '1007', 'Marco', 'Vidal', 'Ruíz', '2469237890', 'marco.vidal@example.com', 'alumno', 2),
(20, '1008', 'Renata', 'Morales', 'Cordero', '2469348901', 'renata.morales@example.com', 'alumno', 3),
(21, '2003', 'Fernando', 'Reyes', 'Hernández', '2469459012', 'fernando.reyes@example.com', 'alumno', 1),
(22, '2004', 'Beatriz', 'Ramírez', 'Blanco', '2469560123', 'beatriz.ramirez@example.com', 'alumno', 5),
(42, '20257878', 'Julian', 'Sanchez', 'Herrera', '2441009234', '20257878@utax.mx', 'alumno', 2),
(61, '20220234', 'Ricardo', 'Muñoz', 'Hernandez', '2411008245', 'rixard9nan8z@gmail.com', 'alumno', 2);

-- --------------------------------------------------------

--
-- Table structure for table `vehiculos`
--

CREATE TABLE `vehiculos` (
  `id_vehiculo` int(11) NOT NULL,
  `placa` varchar(20) DEFAULT NULL,
  `marca` varchar(50) DEFAULT NULL,
  `modelo` varchar(50) DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehiculos`
--

INSERT INTO `vehiculos` (`id_vehiculo`, `placa`, `marca`, `modelo`, `id_usuario`) VALUES
(1, 'ABC1234', 'Toyota', 'Corolla', 1),
(2, 'XYZ5678', 'Honda', 'Civic', 2),
(3, 'LMN9876', 'Ford', 'Focus', 3),
(4, 'PQR5432', 'Chevrolet', 'Aveo', 4),
(5, 'DEF1122', 'Nissan', 'Sentra', 5),
(86, 'JKL1234', 'Mazda', '3', 11),
(87, 'MNO5678', 'Subaru', 'Impreza', 12),
(88, 'PQR9101', 'Kia', 'Rio', 13),
(89, 'STU1122', 'Mitsubishi', 'Lancer', 14),
(90, 'VWX2233', 'Honda', 'Accord', 15),
(91, 'YZA3344', 'Nissan', 'Altima', 16),
(92, 'BCD4455', 'Chevrolet', 'Malibu', 17),
(93, 'EFG5566', 'Toyota', 'Yaris', 18),
(94, 'HIJ6677', 'Ford', 'Focus', 14),
(95, 'KLM7788', 'Hyundai', 'Tucson', 12);

-- --------------------------------------------------------

--
-- Table structure for table `visitantes`
--

CREATE TABLE `visitantes` (
  `id_visitante` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `lugar_procedencia` varchar(100) DEFAULT NULL,
  `motivo_visita` varchar(255) DEFAULT NULL,
  `correo_electronico` varchar(100) DEFAULT NULL,
  `tipo_visitante` enum('frecuente','temporal') DEFAULT NULL,
  `codigo_qr` varchar(255) DEFAULT NULL,
  `apellido_paterno` varchar(45) DEFAULT NULL,
  `apellido_materno` varchar(45) DEFAULT NULL,
  `placa_vehiculo` varchar(45) DEFAULT NULL,
  `id_area_destino` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visitantes`
--

INSERT INTO `visitantes` (`id_visitante`, `nombre`, `lugar_procedencia`, `motivo_visita`, `correo_electronico`, `tipo_visitante`, `codigo_qr`, `apellido_paterno`, `apellido_materno`, `placa_vehiculo`, `id_area_destino`) VALUES
(1, 'Ricardo', 'Mexico', 'Conferencias', 'rixard9nan8z@gmail.com', 'frecuente', 'QR_68d04718f0ce9', 'Muñoz', 'Hernandez', 'QWEEO-1223', 9),
(2, 'Ricardo', 'Tlaxco', 'Conferencia de Seminari', 'rixard9nan8z@gmail.com', 'frecuente', 'QR_68d04880e0d3c', 'Muñoz', 'Hernandez', 'ACIE-1345', 8),
(11, 'Carlos', 'Puebla', 'Reunión académica', 'carlos.hernandez11@mail.com', 'temporal', 'QR_11', 'Hernández', 'López', 'ABC123', 1),
(15, 'María', 'Tlaxcala', 'Visita familiar', 'maria.garcia15@mail.com', 'frecuente', 'QR_15', 'García', 'Martínez', 'XYZ789', 2),
(17, 'José', 'CDMX', 'Entrega de documentos', 'jose.ramirez17@mail.com', 'temporal', 'QR_17', 'Ramírez', 'Torres', NULL, 3),
(23, 'Ana', 'Hidalgo', 'Trámite escolar', 'ana.perez23@mail.com', 'temporal', 'QR_23', 'Pérez', 'Santos', 'LMN456', 1),
(25, 'Luis', 'Veracruz', 'Proveedor de servicios', 'luis.morales25@mail.com', 'frecuente', 'QR_25', 'Morales', 'Cruz', NULL, 4),
(26, 'Fernanda', 'Oaxaca', 'Conferencia invitada', 'fernanda.gomez26@mail.com', 'temporal', 'QR_26', 'Gómez', 'Rojas', 'JKL321', 5),
(27, 'Ricardo', 'Morelos', 'Mantenimiento', 'ricardo.diaz27@mail.com', 'temporal', 'QR_27', 'Díaz', 'Hernández', NULL, 2),
(28, 'Valeria', 'Querétaro', 'Seminario', 'valeria.torres28@mail.com', 'frecuente', 'QR_28', 'Torres', 'García', 'TRS876', 3),
(29, 'Javier', 'Puebla', 'Entrega de equipo', 'javier.cortes29@mail.com', 'temporal', 'QR_29', 'Cortés', 'Luna', NULL, 1),
(30, 'Sofía', 'Tlaxcala', 'Orientación escolar', 'sofia.mendoza30@mail.com', 'temporal', 'QR_30', 'Mendoza', 'Flores', 'QWE987', 2),
(31, 'Daniel', 'CDMX', 'Visita administrativa', 'daniel.martinez31@mail.com', 'frecuente', 'QR_31', 'Martínez', 'Reyes', 'RTY654', 3),
(32, 'Lucía', 'Guerrero', 'Exposición cultural', 'lucia.salazar32@mail.com', 'temporal', 'QR_32', 'Salazar', 'Moreno', NULL, 1),
(33, 'Eduardo', 'Puebla', 'Revisión de proyecto', 'eduardo.vargas33@mail.com', 'temporal', 'QR_33', 'Vargas', 'Jiménez', 'ZXC741', 4),
(34, 'Patricia', 'CDMX', 'Asesoría legal', 'patricia.navarro34@mail.com', 'frecuente', 'QR_34', 'Navarro', 'Castro', NULL, 5),
(35, 'Hugo', 'Tlaxcala', 'Inscripción escolar', 'hugo.serrano35@mail.com', 'temporal', 'QR_35', 'Serrano', 'Pérez', 'MNB852', 2),
(36, 'Alejandra', 'Hidalgo', 'Entrega de papelería', 'alejandra.campos36@mail.com', 'temporal', 'QR_36', 'Campos', 'Suárez', NULL, 3),
(37, 'Miguel', 'Puebla', 'Reparación técnica', 'miguel.rojas37@mail.com', 'temporal', 'QR_37', 'Rojas', 'Delgado', 'TYU963', 4),
(38, 'Laura', 'CDMX', 'Capacitación', 'laura.jimenez38@mail.com', 'frecuente', 'QR_38', 'Jiménez', 'Ortega', NULL, 1),
(46, 'Andrés', 'Puebla', 'Seminario académico', 'andres.gonzalez46@mail.com', 'temporal', 'QR_46', 'González', 'López', 'POI741', 3),
(47, 'Isabel', 'Oaxaca', 'Asesoría académica', 'isabel.cruz47@mail.com', 'temporal', 'QR_47', 'Cruz', 'Fernández', NULL, 2),
(48, 'Roberto', 'Veracruz', 'Charla motivacional', 'roberto.ortiz48@mail.com', 'temporal', 'QR_48', 'Ortiz', 'Paredes', 'LKJ852', 4),
(49, 'Claudia', 'Tlaxcala', 'Trámite administrativo', 'claudia.reyes49@mail.com', 'frecuente', 'QR_49', 'Reyes', 'Gómez', NULL, 5),
(50, 'Emilio', 'CDMX', 'Entrega de papelería', 'emilio.hernandez50@mail.com', 'temporal', 'QR_50', 'Hernández', 'Mora', 'BNM963', 2),
(51, 'Visitante51', 'Tlaxcala', 'Motivo demo', 'visitante51@demo.com', 'temporal', 'QR_demo_51', 'Demo', 'Prueba', NULL, NULL),
(52, 'Felipe', 'Tlaxcala', 'Entrega de tesis', 'felipe.aguilar52@mail.com', 'temporal', 'QR_52', 'Aguilar', 'Cano', 'WER159', 3),
(53, 'Montserrat', 'Hidalgo', 'Evento escolar', 'montserrat.flores53@mail.com', 'frecuente', 'QR_53', 'Flores', 'Ramírez', NULL, 4),
(58, 'Raúl', 'Puebla', 'Exposición académica', 'raul.castillo58@mail.com', 'temporal', 'QR_58', 'Castillo', 'Hernández', 'UIO357', 2),
(59, 'Teresa', 'CDMX', 'Entrega de material', 'teresa.lopez59@mail.com', 'temporal', 'QR_59', 'López', 'Romero', NULL, 5),
(60, 'César', 'Oaxaca', 'Visita escolar', 'cesar.molina60@mail.com', 'temporal', 'QR_60', 'Molina', 'Campos', 'ASD468', 3),
(61, 'Paola', 'Tlaxcala', 'Revisión de beca', 'paola.santos61@mail.com', 'frecuente', 'QR_61', 'Santos', 'Jiménez', NULL, 2),
(62, 'Martín', 'Puebla', 'Revisión técnica', 'martin.fuentes62@mail.com', 'temporal', 'QR_62', 'Fuentes', 'Pérez', 'DFG579', 1),
(63, 'Adriana', 'CDMX', 'Conferencia cultural', 'adriana.rios63@mail.com', 'temporal', 'QR_63', 'Ríos', 'García', NULL, 4),
(65, 'Óscar', 'Hidalgo', 'Entrega de constancia', 'oscar.palacios65@mail.com', 'temporal', 'QR_65', 'Palacios', 'Torres', 'HJK258', 3),
(68, 'Silvia', 'Veracruz', 'Charla informativa', 'silvia.luna68@mail.com', 'temporal', 'QR_68', 'Luna', 'Morales', NULL, 2),
(69, 'Jorge', 'CDMX', 'Inscripción de curso', 'jorge.carrillo69@mail.com', 'frecuente', 'QR_69', 'Carrillo', 'Navarro', 'BNV753', 1),
(70, 'Liliana', 'Oaxaca', 'Entrega de proyecto', 'liliana.pena70@mail.com', 'temporal', 'QR_70', 'Peña', 'Serrano', NULL, 5),
(71, 'Francisco', 'Puebla', 'Trámite administrativo', 'francisco.suarez71@mail.com', 'temporal', 'QR_71', 'Suárez', 'Hernández', 'GHJ456', 3),
(72, 'Diana', 'Tlaxcala', 'Orientación académica', 'diana.ortiz72@mail.com', 'temporal', 'QR_72', 'Ortiz', 'Cruz', NULL, 4),
(73, 'Santiago', 'CDMX', 'Asesoría personal', 'santiago.reyes73@mail.com', 'temporal', 'QR_73', 'Reyes', 'Jiménez', 'NMB951', 2),
(74, 'Mónica', 'Guerrero', 'Entrega de documentos', 'monica.ramirez74@mail.com', 'temporal', 'QR_74', 'Ramírez', 'Del Valle', NULL, 1),
(75, 'Iván', 'Puebla', 'Reunión administrativa', 'ivan.lopez75@mail.com', 'frecuente', 'QR_75', 'López', 'Castillo', 'KLO852', 5),
(76, 'Ricardo', 'Mexico', 'Conferencia de Seminario', 'rixard9nan8z@gmail.com', 'temporal', 'QR_68d194265851e', 'Muñoz', 'Hernandez', 'ACIE-1345', 10),
(77, 'Ricardo', 'Nuevo Leon', 'Ventas', 'rixard9nan8z@gmail.com', 'temporal', 'QR_68d194e0847d5', 'Muñoz', 'Hernandez', 'ACIE-1345', 2),
(78, 'Francisco Javier', 'Tetla', 'Cofenrecia de Metodos numericos y Optimizacion Avanzada', 'rixard9nan8z@gmail.com', 'frecuente', 'QR_68d195942f353', 'Albores', 'Arenas', '', 6),
(79, 'Ricardo', 'Tlaxco', 'Conferencia de Seminari', 'rixard9nan8z@gmail.com', 'temporal', 'QR_68d1977e3477c', 'Muñoz', 'Hernandez', 'ACIE-1345', 9),
(80, 'Maria Lucía', 'Tlaxco', 'Conferencias', 'rixard9nan8z@gmail.com', 'frecuente', 'QR_68d1980156194', 'Sanchez', 'Hernandez', 'QWEEO-1223', 10),
(81, 'Ricardo', 'Mexico', 'Reuninon docente', 'rixard9nan8z@gmail.com', 'temporal', 'QR_68d199169dc44', 'Muñoz', 'Hernandez', 'ACIE-1345', 10),
(82, 'Ricardo', 'Mexico', 'Conferencia de Seminario', 'rixard9nan8z@gmail.com', 'frecuente', 'QR_68d19a9c08425', 'Muñoz', 'Hernandez', 'QWEEO-1223', 11),
(83, 'Ricardo', 'Tlaxco', 'Ventas', 'rixard9nan8z@gmail.com', 'frecuente', 'QR_68d19ad4850e9', 'Muñoz', 'Hernandez', 'ACIE-1345', 9),
(84, 'Silvina', 'Tlaxco', 'Conferencia de Seminari', 'rixard9nan8z@gmail.com', 'frecuente', 'QR_68d19b2ff1710', 'Sombra', 'Hernandez', '', 9),
(85, 'Silvina', 'Tlaxco', 'Conferencia de Seminari', 'rixard9nan8z@gmail.com', 'frecuente', 'QR_68d19b760828d', 'Sombra', 'Hernandez', '', 9);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrador`
--
ALTER TABLE `administrador`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `adscripcion`
--
ALTER TABLE `adscripcion`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `area_destino`
--
ALTER TABLE `area_destino`
  ADD PRIMARY KEY (`id_area_destino`),
  ADD KEY `id_visitante` (`id_visitante`);

--
-- Indexes for table `entradasalidas`
--
ALTER TABLE `entradasalidas`
  ADD PRIMARY KEY (`id_registro`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_visitante` (`id_visitante`);

--
-- Indexes for table `huellasdactilares`
--
ALTER TABLE `huellasdactilares`
  ADD PRIMARY KEY (`id_huella`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD KEY `id_adscripcion` (`id_adscripcion`);

--
-- Indexes for table `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD PRIMARY KEY (`id_vehiculo`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indexes for table `visitantes`
--
ALTER TABLE `visitantes`
  ADD PRIMARY KEY (`id_visitante`),
  ADD KEY `id_area_destino` (`id_area_destino`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `administrador`
--
ALTER TABLE `administrador`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `adscripcion`
--
ALTER TABLE `adscripcion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `area_destino`
--
ALTER TABLE `area_destino`
  MODIFY `id_area_destino` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `entradasalidas`
--
ALTER TABLE `entradasalidas`
  MODIFY `id_registro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=232;

--
-- AUTO_INCREMENT for table `huellasdactilares`
--
ALTER TABLE `huellasdactilares`
  MODIFY `id_huella` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `vehiculos`
--
ALTER TABLE `vehiculos`
  MODIFY `id_vehiculo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `visitantes`
--
ALTER TABLE `visitantes`
  MODIFY `id_visitante` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `area_destino`
--
ALTER TABLE `area_destino`
  ADD CONSTRAINT `area_destino_ibfk_1` FOREIGN KEY (`id_visitante`) REFERENCES `visitantes` (`id_visitante`);

--
-- Constraints for table `entradasalidas`
--
ALTER TABLE `entradasalidas`
  ADD CONSTRAINT `entradasalidas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE SET NULL,
  ADD CONSTRAINT `entradasalidas_ibfk_2` FOREIGN KEY (`id_visitante`) REFERENCES `visitantes` (`id_visitante`) ON DELETE SET NULL;

--
-- Constraints for table `huellasdactilares`
--
ALTER TABLE `huellasdactilares`
  ADD CONSTRAINT `huellasdactilares_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Constraints for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_adscripcion`) REFERENCES `adscripcion` (`id`);

--
-- Constraints for table `vehiculos`
--
ALTER TABLE `vehiculos`
  ADD CONSTRAINT `vehiculos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Constraints for table `visitantes`
--
ALTER TABLE `visitantes`
  ADD CONSTRAINT `visitantes_ibfk_1` FOREIGN KEY (`id_area_destino`) REFERENCES `area_destino` (`id_area_destino`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
