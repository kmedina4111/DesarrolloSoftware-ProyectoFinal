-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Nov 30, 2026 at 02:53 PM
-- Server version: 5.7.24
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sendero_digital`
--

-- --------------------------------------------------------

--
-- Table structure for table `certificados`
--

CREATE TABLE `certificados` (
  `id` int(10) UNSIGNED NOT NULL,
  `codigo` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estudiante_id` int(10) UNSIGNED NOT NULL,
  `curso_id` int(10) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `estado` enum('vigente','regenerado','anulado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'vigente',
  `pdf` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certificados`
--

INSERT INTO `certificados` (`id`, `codigo`, `estudiante_id`, `curso_id`, `fecha`, `estado`, `pdf`) VALUES
(1, 'SD-2026-0001', 1, 1, '2026-10-16', 'vigente', NULL),
(2, 'SD-2026-0002', 2, 1, '2026-10-21', 'regenerado', NULL),
(3, 'SD-2026-0003', 3, 2, '2026-10-29', 'vigente', NULL),
(4, 'SD-2026-0004', 4, 3, '2026-11-05', 'anulado', NULL),
(5, 'SD-2026-0005', 4, 3, '2026-11-12', 'vigente', NULL),
(6, 'SD-2026-0006', 5, 4, '2026-11-18', 'vigente', NULL),
(7, 'SD-2026-0007', 6, 5, '2026-11-23', 'regenerado', NULL),
(8, 'SD-2026-0008', 7, 2, '2026-11-28', 'vigente', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cursos`
--

CREATE TABLE `cursos` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `modalidad` enum('presencial','virtual','hibrido') COLLATE utf8mb4_unicode_ci NOT NULL,
  `semanas` tinyint(3) UNSIGNED NOT NULL,
  `costo` decimal(10,2) NOT NULL,
  `cupo` smallint(5) UNSIGNED NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cursos`
--

INSERT INTO `cursos` (`id`, `nombre`, `descripcion`, `modalidad`, `semanas`, `costo`, `cupo`, `activo`) VALUES
(1, 'Desarrollo Web Full Stack', 'HTML, CSS, JavaScript, PHP y MySQL desde cero', 'virtual', 12, 650.00, 30, 1),
(2, 'Marketing Digital y Redes', 'Estrategias SEO, SEM, Meta Ads y analítica web', 'virtual', 8, 420.00, 25, 1),
(3, 'Diseño Gráfico con Figma', 'Interfaces modernas, branding y prototipado', 'hibrido', 6, 280.00, 20, 1),
(4, 'Excel Empresarial Avanzado', 'Tablas dinámicas, macros y dashboards financieros', 'presencial', 5, 240.00, 20, 1),
(5, 'Análisis de Datos con Python', 'Pandas, visualización de datos y automatización', 'virtual', 10, 490.00, 25, 1),
(6, 'Ciberseguridad Aplicada', 'Fundamentos de seguridad, redes y pruebas básicas', 'hibrido', 14, 780.00, 18, 1),
(7, 'Gestión Ágil de Proyectos', 'Scrum, Kanban y herramientas colaborativas', 'presencial', 6, 300.00, 22, 1),
(8, 'Ofimática Básica 2025', 'Edición anterior archivada', 'presencial', 4, 180.00, 15, 0);

-- --------------------------------------------------------

--
-- Table structure for table `estudiantes`
--

CREATE TABLE `estudiantes` (
  `id` int(10) UNSIGNED NOT NULL,
  `dni` char(8) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `correo` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `celular` char(9) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('matriculado','pendiente','inactivo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
  `registro` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `estudiantes`
--

INSERT INTO `estudiantes` (`id`, `dni`, `nombre`, `correo`, `celular`, `estado`, `registro`) VALUES
(1, '71234561', 'Camila Rojas Paredes', 'camila.rojas@correo.pe', '987654321', 'matriculado', '2026-09-16'),
(2, '72345672', 'Mateo Quispe Huamán', 'mateo.quispe@correo.pe', '984123456', 'matriculado', '2026-09-23'),
(3, '73456783', 'Valeria Mendoza Silva', 'valeria.mendoza@correo.pe', '991234567', 'matriculado', '2026-10-01'),
(4, '74567894', 'Diego Fernández Castro', 'diego.fernandez@correo.pe', '976543210', 'matriculado', '2026-10-09'),
(5, '75678905', 'Lucía Vargas Salazar', 'lucia.vargas@correo.pe', '965432198', 'matriculado', '2026-10-16'),
(6, '76789016', 'Sebastián Torres León', 'sebastian.torres@correo.pe', '954321876', 'matriculado', '2026-10-23'),
(7, '77890127', 'Sofía Castillo Ramírez', 'sofia.castillo@correo.pe', '943218765', 'matriculado', '2026-10-31'),
(8, '78901238', 'Andrés Chávez Morales', 'andres.chavez@correo.pe', '932187654', 'matriculado', '2026-11-06'),
(9, '79012349', 'Paula Herrera Flores', 'paula.herrera@correo.pe', '921876543', 'matriculado', '2026-11-12'),
(10, '70123450', 'Gabriel Navarro Díaz', 'gabriel.navarro@correo.pe', '918765432', 'matriculado', '2026-11-18'),
(11, '71112223', 'Renata Gómez Espinoza', 'renata.gomez@correo.pe', '998877665', 'pendiente', '2026-11-25'),
(12, '72223334', 'Joaquín Paredes Cruz', 'joaquin.paredes@correo.pe', '988776655', 'pendiente', '2026-11-28'),
(13, '73334445', 'Daniela Ortiz Campos', 'daniela.ortiz@correo.pe', '977665544', 'inactivo', '2026-09-01'),
(14, '74445556', 'Rodrigo Peña Gutiérrez', 'rodrigo.pena@correo.pe', '966554433', 'inactivo', '2026-09-06');

-- --------------------------------------------------------

--
-- Table structure for table `matriculas`
--

CREATE TABLE `matriculas` (
  `id` int(10) UNSIGNED NOT NULL,
  `estudiante_id` int(10) UNSIGNED NOT NULL,
  `curso_id` int(10) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `aprobado` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `matriculas`
--

INSERT INTO `matriculas` (`id`, `estudiante_id`, `curso_id`, `fecha`, `aprobado`) VALUES
(1, 1, 1, '2026-09-21', 1),
(2, 2, 1, '2026-09-27', 1),
(3, 3, 2, '2026-10-06', 1),
(4, 4, 3, '2026-10-13', 1),
(5, 5, 4, '2026-10-21', 1),
(6, 6, 5, '2026-10-26', 1),
(7, 7, 2, '2026-11-04', 1),
(8, 8, 6, '2026-11-10', 1),
(9, 1, 5, '2026-11-15', 1),
(10, 2, 3, '2026-11-20', 1),
(11, 9, 1, '2026-11-16', 0),
(12, 10, 2, '2026-11-21', 0),
(13, 3, 7, '2026-11-24', 0),
(14, 4, 5, '2026-11-26', 0);

-- --------------------------------------------------------

--
-- Table structure for table `pagos`
--

CREATE TABLE `pagos` (
  `id` int(10) UNSIGNED NOT NULL,
  `ref` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estudiante_id` int(10) UNSIGNED NOT NULL,
  `curso_id` int(10) UNSIGNED NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `metodo` enum('transferencia','yape','plin','tarjeta','efectivo') COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha` date NOT NULL,
  `comprobante` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('pendiente','validado','anulado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pagos`
--

INSERT INTO `pagos` (`id`, `ref`, `estudiante_id`, `curso_id`, `monto`, `metodo`, `fecha`, `comprobante`, `estado`) VALUES
(1, 'REF-0001', 1, 1, 650.00, 'transferencia', '2026-09-21', NULL, 'validado'),
(2, 'REF-0002', 2, 1, 650.00, 'yape', '2026-09-27', NULL, 'validado'),
(3, 'REF-0003', 3, 2, 420.00, 'plin', '2026-10-06', NULL, 'validado'),
(4, 'REF-0004', 4, 3, 280.00, 'tarjeta', '2026-10-13', NULL, 'validado'),
(5, 'REF-0005', 5, 4, 240.00, 'efectivo', '2026-10-21', NULL, 'validado'),
(6, 'REF-0006', 6, 5, 490.00, 'transferencia', '2026-10-26', NULL, 'validado'),
(7, 'REF-0007', 7, 2, 420.00, 'yape', '2026-11-04', NULL, 'validado'),
(8, 'REF-0008', 8, 6, 780.00, 'tarjeta', '2026-11-10', NULL, 'validado'),
(9, 'REF-0009', 1, 5, 490.00, 'plin', '2026-11-15', NULL, 'validado'),
(10, 'REF-0010', 2, 3, 280.00, 'yape', '2026-11-20', NULL, 'validado'),
(11, 'REF-0011', 9, 1, 650.00, 'transferencia', '2026-11-16', NULL, 'validado'),
(12, 'REF-0012', 10, 2, 420.00, 'yape', '2026-11-21', NULL, 'validado'),
(13, 'REF-0013', 3, 7, 300.00, 'plin', '2026-11-24', NULL, 'validado'),
(14, 'REF-0014', 4, 5, 490.00, 'tarjeta', '2026-11-26', NULL, 'validado'),
(15, 'REF-0015', 11, 3, 280.00, 'yape', '2026-11-27', NULL, 'pendiente'),
(16, 'REF-0016', 12, 4, 240.00, 'efectivo', '2026-11-29', NULL, 'pendiente'),
(17, 'REF-0017', 11, 7, 300.00, 'transferencia', '2026-11-30', NULL, 'pendiente'),
(18, 'REF-0018', 13, 8, 180.00, 'efectivo', '2026-09-11', NULL, 'anulado'),
(19, 'REF-0019', 14, 4, 240.00, 'plin', '2026-10-11', NULL, 'anulado');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `correo` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol` enum('administrador') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'administrador',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `reset_token_hash` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_expira` datetime DEFAULT NULL,
  `creado` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `correo`, `password_hash`, `rol`, `activo`, `reset_token_hash`, `reset_expira`, `creado`) VALUES
(1, 'Kevin Medina', 'kmedina@gmail.com', '$2y$12$E2IllF2ia3o1QTom.91LbOc9wrbjLRA7p2Y4jkjJ0DkO0kLkhhmUy', 'administrador', 1, NULL, NULL, '2026-11-30 01:33:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `certificados`
--
ALTER TABLE `certificados`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_certificados_codigo` (`codigo`),
  ADD KEY `fk_certificados_estudiante` (`estudiante_id`),
  ADD KEY `fk_certificados_curso` (`curso_id`);

--
-- Indexes for table `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_cursos_nombre` (`nombre`);

--
-- Indexes for table `estudiantes`
--
ALTER TABLE `estudiantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_estudiantes_dni` (`dni`),
  ADD UNIQUE KEY `uq_estudiantes_correo` (`correo`);

--
-- Indexes for table `matriculas`
--
ALTER TABLE `matriculas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_matriculas_estudiante_curso` (`estudiante_id`,`curso_id`),
  ADD KEY `fk_matriculas_curso` (`curso_id`);

--
-- Indexes for table `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_pagos_ref` (`ref`),
  ADD KEY `fk_pagos_estudiante` (`estudiante_id`),
  ADD KEY `fk_pagos_curso` (`curso_id`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_usuarios_correo` (`correo`),
  ADD UNIQUE KEY `uq_usuarios_reset_token` (`reset_token_hash`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `certificados`
--
ALTER TABLE `certificados`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cursos`
--
ALTER TABLE `cursos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `estudiantes`
--
ALTER TABLE `estudiantes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `matriculas`
--
ALTER TABLE `matriculas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `certificados`
--
ALTER TABLE `certificados`
  ADD CONSTRAINT `fk_certificados_curso` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_certificados_estudiante` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `matriculas`
--
ALTER TABLE `matriculas`
  ADD CONSTRAINT `fk_matriculas_curso` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_matriculas_estudiante` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `pagos`
--
ALTER TABLE `pagos`
  ADD CONSTRAINT `fk_pagos_curso` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pagos_estudiante` FOREIGN KEY (`estudiante_id`) REFERENCES `estudiantes` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
