-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-05-2026 a las 01:41:22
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
-- Base de datos: `mediform`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `exportaciones`
--

CREATE TABLE `exportaciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_medico` int(10) UNSIGNED NOT NULL,
  `nombre_paciente` varchar(200) NOT NULL COMMENT 'Nombre del paciente al momento de exportar',
  `formato` enum('PDF','WORD') NOT NULL,
  `nombre_archivo` varchar(255) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Log de documentos exportados por cada medico';

--
-- Volcado de datos para la tabla `exportaciones`
--

INSERT INTO `exportaciones` (`id`, `id_medico`, `nombre_paciente`, `formato`, `nombre_archivo`, `fecha`) VALUES
(1, 1, 'Maria Elena Torres Vega', 'PDF', 'HC_MariaElena_Torres_20260512.pdf', '2026-05-13 04:39:59'),
(2, 2, 'Pedro Antonio Gomez Ruiz', 'WORD', 'HC_PedroAntonio_Gomez_20260512.docx', '2026-05-13 04:39:59'),
(3, 4, 'qweqwe_qweqweqwe', 'WORD', 'HC_qweqwe_qweqweqwe_15-5-2026.doc', '2026-05-15 22:37:19'),
(4, 4, 'qweqwe_qweqweqwe', 'WORD', 'HC_qweqwe_qweqweqwe_15-5-2026.doc', '2026-05-15 22:37:29'),
(5, 4, 'qweqwe_qweqweqwe', 'WORD', 'HC_qweqwe_qweqweqwe_15-5-2026.doc', '2026-05-15 22:43:06'),
(6, 4, 'qweqwe_qweqweqwe', 'WORD', 'HC_qweqwe_qweqweqwe_15-5-2026.doc', '2026-05-15 22:43:17'),
(7, 4, 'sisisisisis_finaodfnaoefawp', 'WORD', 'HC_sisisisisis_finaodfnaoefawp_15-5-2026.doc', '2026-05-15 22:44:46'),
(8, 4, 'q2e12e_12e12e12e21e_12e21_12e', 'WORD', 'HC_q2e12e_12e12e12e21e_12e21_12e_15-5-2026.doc', '2026-05-16 04:24:14'),
(9, 4, 'qdqdqd_qdqdqwd_qwdqwd_qwdqdqwd', 'WORD', 'HC_qdqdqd_qdqdqwd_qwdqwd_qwdqdqwd_15-5-2026.doc', '2026-05-16 04:30:22'),
(10, 4, 'qdqdqd_qdqdqwd_qwdqwd_qwdqdqwd', 'WORD', 'HC_qdqdqd_qdqdqwd_qwdqwd_qwdqdqwd_15-5-2026.doc', '2026-05-16 04:30:40'),
(11, 4, 'qdqdqd_qdqdqwd_qwdqwd_qwdqdqwd', 'WORD', 'HC_qdqdqd_qdqdqwd_qwdqwd_qwdqdqwd_15-5-2026.doc', '2026-05-16 04:33:18'),
(12, 4, 'Eder_Yessid_Barrera_Cristmat', 'WORD', 'HC_Eder_Yessid_Barrera_Cristmat_15-5-2026.doc', '2026-05-16 04:41:12'),
(13, 4, 'Eder_Yessid_Barrera_Cristmat', 'PDF', 'HC_Eder_Yessid_Barrera_Cristmat_15-5-2026.pdf', '2026-05-16 04:44:07'),
(14, 4, 'qqf_qwfqwf', 'PDF', 'HC_qqf_qwfqwf_17-5-2026.pdf', '2026-05-17 23:16:06'),
(15, 4, 'qqf_qwfqwf', 'PDF', 'HC_qqf_qwfqwf_17-5-2026.pdf', '2026-05-17 23:23:22'),
(16, 4, 'qqf_qwfqwf', 'PDF', 'HC_qqf_qwfqwf_17-5-2026.pdf', '2026-05-17 23:23:54'),
(17, 4, 'qqf_qwfqwf', 'PDF', 'HC_qqf_qwfqwf_17-5-2026.pdf', '2026-05-17 23:24:07'),
(18, 4, 'qqf423424_23424', 'PDF', 'HC_qqf423424_23424_17-5-2026.pdf', '2026-05-17 23:24:43'),
(19, 4, 'qqf423424_23424', 'PDF', 'HC_qqf423424_23424_17-5-2026.pdf', '2026-05-17 23:27:07'),
(20, 4, 'ewrqwf_qwefqwef', 'PDF', 'HC_ewrqwf_qwefqwef_17-5-2026.pdf', '2026-05-17 23:27:39'),
(21, 4, 'ewrqwf_qwefqwef', 'PDF', 'HC_ewrqwf_qwefqwef_17-5-2026.pdf', '2026-05-17 23:28:06'),
(22, 4, 'ewrqwf_qwefqwef', 'PDF', 'HC_ewrqwf_qwefqwef_17-5-2026.pdf', '2026-05-17 23:28:29'),
(23, 4, 'ewrqwf_ho0ho', 'PDF', 'HC_ewrqwf_ho0ho_17-5-2026.pdf', '2026-05-17 23:33:54'),
(24, 4, 'ewrqwf_ho0ho', 'PDF', 'HC_ewrqwf_ho0ho_17-5-2026.pdf', '2026-05-17 23:34:51'),
(25, 4, 'ewrqwf_ho0ho', 'PDF', 'HC_ewrqwf_ho0ho_17-5-2026.pdf', '2026-05-17 23:35:45'),
(26, 4, 'ewrqwf_ho0ho', 'PDF', 'HC_ewrqwf_ho0ho_17-5-2026.pdf', '2026-05-17 23:36:31'),
(27, 4, 'ewrqwf_ho0ho', 'PDF', 'HC_ewrqwf_ho0ho_17-5-2026.pdf', '2026-05-17 23:37:11');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hospitales`
--

CREATE TABLE `hospitales` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `direccion` varchar(250) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono_fijo` varchar(20) NOT NULL,
  `logo_url` varchar(500) DEFAULT NULL COMMENT 'Ruta del logo PNG del hospital',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Hospitales registrados en el sistema';

--
-- Volcado de datos para la tabla `hospitales`
--

INSERT INTO `hospitales` (`id`, `nombre`, `direccion`, `email`, `telefono_fijo`, `logo_url`, `fecha_registro`) VALUES
(1, 'Hospital Universitario de Barranquilla', 'Calle 30 # 41-30, Barranquilla', 'contacto@hub.edu.co', '6053210000', NULL, '2026-05-13 04:39:59'),
(2, 'Clinica General del Norte', 'Cra 52 # 80-50, Barranquilla', 'info@clinicadelnorte.co', '6053219999', NULL, '2026-05-13 04:39:59'),
(3, 'sanitas', 'fjnpwfnmwpmf', 'esteban@hotmail.com', '21312313123', '../img/logo_6a04c05c2218b.png', '2026-05-13 18:18:04'),
(4, 'prueba2', 'calle 11#14-21', 'prueba@hotmail.com', '676767679', '../img/logo_6a0a51c40e8db.png', '2026-05-17 23:39:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medicos`
--

CREATE TABLE `medicos` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_hospital` int(10) UNSIGNED NOT NULL,
  `nombre_completo` varchar(150) NOT NULL,
  `numero_profesional` varchar(50) NOT NULL COMMENT 'Numero de tarjeta profesional',
  `especializacion` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL COMMENT 'Contrasena en hash bcrypt',
  `firma_url` varchar(500) DEFAULT NULL COMMENT 'Ruta de la firma digital PNG sin fondo',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Cuentas de medicos que usan MediForm';

--
-- Volcado de datos para la tabla `medicos`
--

INSERT INTO `medicos` (`id`, `id_hospital`, `nombre_completo`, `numero_profesional`, `especializacion`, `email`, `password_hash`, `firma_url`, `activo`, `fecha_registro`, `fecha_actualizacion`) VALUES
(1, 1, 'Dr. Juan Perez Gomez', 'MED-001001', 'Medicina de Urgencias', 'juan.perez@hub.edu.co', '$2b$12$KIXoR7KPWxh4P1j2nQwCIe4X1p7yH3mBvLqNsO8dZtAcFgJkLmNpO', NULL, 1, '2026-05-13 04:39:59', '2026-05-13 04:39:59'),
(2, 1, 'Dra. Laura Rios Mendez', 'MED-001002', 'Medicina Interna', 'laura.rios@hub.edu.co', '$2b$12$KIXoR7KPWxh4P1j2nQwCIe4X1p7yH3mBvLqNsO8dZtAcFgJkLmNpO', NULL, 1, '2026-05-13 04:39:59', '2026-05-13 04:39:59'),
(3, 2, 'Dr. Carlos Suarez Diaz', 'MED-002001', 'Medicina de Urgencias', 'carlos.suarez@clinica.co', '$2b$12$KIXoR7KPWxh4P1j2nQwCIe4X1p7yH3mBvLqNsO8dZtAcFgJkLmNpO', NULL, 1, '2026-05-13 04:39:59', '2026-05-13 04:39:59'),
(4, 3, 'esteban javier gonzalez mercado', '3123123123123', 'general', 'esteban@hotmail.com', '$2y$12$9PheEfVULtsOKumYi8e9Xur72EZLCRKgadHnTph/eUirUxkLGnT3K', '../img/firma_6a04c05c21cfa.png', 1, '2026-05-13 18:18:04', '2026-05-15 22:45:36'),
(5, 4, 'medico Prueba', '676767676767', 'Prueba1', 'prueba@hotmail.com', '$2y$12$67FYxbeD5YpxLBKsT2FPeermlh/YzWpoahfeKdh4bECUC9jEcqsU2', '../img/firma_6a0a51c40e228.png', 1, '2026-05-17 23:39:48', '2026-05-17 23:39:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sesiones`
--

CREATE TABLE `sesiones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_medico` int(10) UNSIGNED NOT NULL,
  `token` varchar(512) DEFAULT NULL COMMENT 'JWT o token de sesion',
  `ip_origen` varchar(45) DEFAULT NULL,
  `fecha_inicio` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_cierre` timestamp NULL DEFAULT NULL,
  `activa` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Control de sesiones por medico';

--
-- Volcado de datos para la tabla `sesiones`
--

INSERT INTO `sesiones` (`id`, `id_medico`, `token`, `ip_origen`, `fecha_inicio`, `fecha_cierre`, `activa`) VALUES
(1, 1, 'token-medico1-abc123', '192.168.1.10', '2026-05-13 04:39:59', NULL, 1),
(2, 2, 'token-medico2-def456', '192.168.1.11', '2026-05-13 04:39:59', NULL, 0),
(3, 4, '3a0a06c6e0a8cf7443ae0701a4435bd7cb0238b58ab2db22ceb16864dd6d99f4', '::1', '2026-05-13 18:20:37', '2026-05-14 01:57:22', 0),
(4, 4, 'd36eb8b3624b01b33a5c32e17f619290b5b4655c9259df472edf181f123a179b', '::1', '2026-05-14 01:59:38', '2026-05-15 20:56:18', 0),
(5, 4, '625eb09cc49a40a907ff2ed7af799e7e7d447907e79c7b62c82fd91e53480338', '::1', '2026-05-15 20:56:56', '2026-05-15 20:57:01', 0),
(6, 4, 'd2e9a9ec6bb1a0e070a49a62453c33983a68df9a11276bb81cf3bf0964649fd3', '::1', '2026-05-15 20:57:08', '2026-05-15 21:27:50', 0),
(7, 4, 'cc9dde84b67bdc1063cd40ca3ef6df518f9a613089bcc5128afaa879e3441a33', '::1', '2026-05-15 21:27:57', '2026-05-15 21:34:32', 0),
(8, 4, '81125645b4f2b2b21102b4fa1ae36c1ad89408f9751bc40647634bb28a514f19', '::1', '2026-05-15 21:35:03', '2026-05-15 21:56:44', 0),
(9, 4, 'b7688254e06080edcb617c042b9c2455e016cac1b5ae7a999bcf110a7a4f2e4b', '::1', '2026-05-15 21:57:00', '2026-05-15 22:45:24', 0),
(10, 4, '20ada871415c43056e2182ecb2b5acb219c91ca530ae026de8a78fabe66bdc3e', '::1', '2026-05-15 22:45:29', '2026-05-15 22:45:39', 0),
(11, 4, 'e023cb8615accd5da2575da35af3f20a9ed9717ed593a278c1e01fce54c74b1d', '::1', '2026-05-15 22:45:49', '2026-05-16 04:48:08', 0),
(12, 4, 'f75bed94ec7a3eba7b36df6002a5e31bdf124551f16f77a2290688c4956c9169', '::1', '2026-05-16 05:53:40', '2026-05-17 23:27:22', 0),
(13, 4, '5928238c6fa8012892f37400b0cb3736d793794ee050aef548f4a6e420329363', '::1', '2026-05-17 23:27:27', '2026-05-17 23:38:07', 0),
(14, 5, 'c8cfc140fd25fd0e97fb993fe7d5269d14094627d4b031580ea4b0cb03db0b80', '::1', '2026-05-17 23:39:59', '2026-05-17 23:40:04', 0);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_historial_exportaciones`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_historial_exportaciones` (
`exportacion_id` bigint(20) unsigned
,`medico` varchar(150)
,`nombre_paciente` varchar(200)
,`formato` enum('PDF','WORD')
,`nombre_archivo` varchar(255)
,`fecha` timestamp
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_perfil_medico`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_perfil_medico` (
`medico_id` int(10) unsigned
,`medico_nombre` varchar(150)
,`medico_matricula` varchar(50)
,`medico_especializacion` varchar(100)
,`medico_email` varchar(100)
,`medico_firma` varchar(500)
,`hospital_nombre` varchar(150)
,`hospital_direccion` varchar(250)
,`hospital_telefono` varchar(20)
,`hospital_logo` varchar(500)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_sesiones_activas`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_sesiones_activas` (
`sesion_id` bigint(20) unsigned
,`medico` varchar(150)
,`email` varchar(100)
,`hospital` varchar(150)
,`ip_origen` varchar(45)
,`fecha_inicio` timestamp
);

-- --------------------------------------------------------

--
-- Estructura para la vista `v_historial_exportaciones`
--
DROP TABLE IF EXISTS `v_historial_exportaciones`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_historial_exportaciones`  AS SELECT `e`.`id` AS `exportacion_id`, `m`.`nombre_completo` AS `medico`, `e`.`nombre_paciente` AS `nombre_paciente`, `e`.`formato` AS `formato`, `e`.`nombre_archivo` AS `nombre_archivo`, `e`.`fecha` AS `fecha` FROM (`exportaciones` `e` join `medicos` `m` on(`m`.`id` = `e`.`id_medico`)) ORDER BY `e`.`fecha` DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_perfil_medico`
--
DROP TABLE IF EXISTS `v_perfil_medico`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_perfil_medico`  AS SELECT `m`.`id` AS `medico_id`, `m`.`nombre_completo` AS `medico_nombre`, `m`.`numero_profesional` AS `medico_matricula`, `m`.`especializacion` AS `medico_especializacion`, `m`.`email` AS `medico_email`, `m`.`firma_url` AS `medico_firma`, `h`.`nombre` AS `hospital_nombre`, `h`.`direccion` AS `hospital_direccion`, `h`.`telefono_fijo` AS `hospital_telefono`, `h`.`logo_url` AS `hospital_logo` FROM (`medicos` `m` join `hospitales` `h` on(`h`.`id` = `m`.`id_hospital`)) WHERE `m`.`activo` = 1 ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_sesiones_activas`
--
DROP TABLE IF EXISTS `v_sesiones_activas`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_sesiones_activas`  AS SELECT `s`.`id` AS `sesion_id`, `m`.`nombre_completo` AS `medico`, `m`.`email` AS `email`, `h`.`nombre` AS `hospital`, `s`.`ip_origen` AS `ip_origen`, `s`.`fecha_inicio` AS `fecha_inicio` FROM ((`sesiones` `s` join `medicos` `m` on(`m`.`id` = `s`.`id_medico`)) join `hospitales` `h` on(`h`.`id` = `m`.`id_hospital`)) WHERE `s`.`activa` = 1 ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `exportaciones`
--
ALTER TABLE `exportaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_exp_medico` (`id_medico`);

--
-- Indices de la tabla `hospitales`
--
ALTER TABLE `hospitales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_hospital_email` (`email`);

--
-- Indices de la tabla `medicos`
--
ALTER TABLE `medicos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_medico_email` (`email`),
  ADD UNIQUE KEY `uq_medico_num_profesional` (`numero_profesional`),
  ADD KEY `fk_medico_hospital` (`id_hospital`);

--
-- Indices de la tabla `sesiones`
--
ALTER TABLE `sesiones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sesiones_medico` (`id_medico`),
  ADD KEY `idx_sesiones_activa` (`activa`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `exportaciones`
--
ALTER TABLE `exportaciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `hospitales`
--
ALTER TABLE `hospitales`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `medicos`
--
ALTER TABLE `medicos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `sesiones`
--
ALTER TABLE `sesiones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `exportaciones`
--
ALTER TABLE `exportaciones`
  ADD CONSTRAINT `fk_exp_medico` FOREIGN KEY (`id_medico`) REFERENCES `medicos` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `medicos`
--
ALTER TABLE `medicos`
  ADD CONSTRAINT `fk_medico_hospital` FOREIGN KEY (`id_hospital`) REFERENCES `hospitales` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `sesiones`
--
ALTER TABLE `sesiones`
  ADD CONSTRAINT `fk_sesion_medico` FOREIGN KEY (`id_medico`) REFERENCES `medicos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
