-- Base de datos: `ujmaya_donaciones_db`

CREATE DATABASE IF NOT EXISTS `ujmaya_donaciones_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `ujmaya_donaciones_db`;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- 1. Estructura de la tabla `administradores` (necesaria para iniciar sesión en /admin)
CREATE TABLE `administradores` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_administradores_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `administradores` (`id`, `nombre`, `password`) VALUES
(1, 'ujmaya', '$2y$10$J3yTVA7nzFktpKC0Ugc2a.Fwvcm.8lG.jFb2mdhBkYHZDFRpup4gu');

-- 2. Estructura de la tabla `donaciones`
CREATE TABLE `donaciones` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `dni` varchar(15) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `comprobante_path` varchar(255) NOT NULL,
  `estado` enum('pendiente','validada','rechazada') NOT NULL DEFAULT 'pendiente',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `donaciones_correo_index` (`correo`),
  KEY `donaciones_dni_index` (`dni`),
  KEY `donaciones_estado_index` (`estado`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Datos actuales de `donaciones`
INSERT INTO `donaciones` (`id`, `nombre`, `correo`, `telefono`, `dni`, `monto`, `comprobante_path`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Sandra Cornejo Martínez', 'sandycornejo78@gmail.com', '940649398', '25863153', 5.00, 'donaciones/comprobantes/SboCyEHpHMgh1LttELckNVnalq4LEjHh1sOTkAa7.png', 'validada', '2026-12-11 02:54:55', '2026-12-11 02:58:16'),
(2, 'Jonathan Alonso Vicente Pari', 'Txusvp@gmail.com', '930986440', '44657686', 20.00, 'donaciones/comprobantes/FvgKJCHbnMv8x98KAkbKwVpSFL2UFiX0xbHCQIuB.jpg', 'validada', '2026-12-11 15:34:14', '2026-12-11 16:59:23'),
(3, 'Margarita Herrera Bendezú', 'magynik25@gmail.com', '944493189', '08023734', 50.00, 'donaciones/comprobantes/UfSRbRlTjoJtbjn3gi6jWViCStjpYATaIlTXzJwU.jpg', 'pendiente', '2026-12-16 01:59:02', '2026-12-16 01:59:02'),
(4, 'Walter Espinoza Donayre', 'magynik25@gmail.com', '952672615', '25429082', 50.00, 'donaciones/comprobantes/xfTWfbd9NNIW6TQfWODMuR5VnEG2z0qAFgyj47NX.jpg', 'pendiente', '2026-12-16 14:31:11', '2026-12-16 14:31:11');

-- 4. Estructura de la tabla `donativos`
CREATE TABLE `donativos` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `dni` varchar(15) NOT NULL,
  `tipo_producto` varchar(50) NOT NULL,
  `cantidad` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `foto_path` varchar(255) NOT NULL,
  `estado` enum('pendiente','validada','rechazada') NOT NULL DEFAULT 'pendiente',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `donativos_correo_index` (`correo`),
  KEY `donativos_dni_index` (`dni`),
  KEY `donativos_estado_index` (`estado`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
