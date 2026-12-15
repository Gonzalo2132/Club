-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-12-2026 a las 08:36:45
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
-- Base de datos: `club`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '20260914190000', 'App\\Database\\Migrations\\NormalizarFechasPagos', 'default', 'App', 1791240199, 1),
(2, '20260914190100', 'App\\Database\\Migrations\\AgregarDestinoMovimientos', 'default', 'App', 1791240199, 1),
(3, '20260928210000', 'App\\Database\\Migrations\\CrearLiquidacionesPlanes', 'default', 'App', 1791240199, 1),
(4, '20260928220000', 'App\\Database\\Migrations\\AgregarMontoPlanes', 'default', 'App', 1791240199, 1),
(5, '20260928230000', 'App\\Database\\Migrations\\AgregarMontoLiquidacionPlan', 'default', 'App', 1791240199, 1),
(6, '20260928235900', 'App\\Database\\Migrations\\QuitarMontoPlanes', 'default', 'App', 1791240199, 1),
(7, '20260928250000', 'App\\Database\\Migrations\\AumentarNombreLiquidacion', 'default', 'App', 1791240199, 1),
(8, '20261005193000', 'App\\Database\\Migrations\\SoftDeleteSociosPlanes', 'default', 'App', 1791240199, 1),
(9, '20261006100000', 'App\\Database\\Migrations\\CrearControlAcceso', 'default', 'App', 1791240199, 1),
(10, '20261019190000', 'App\\Database\\Migrations\\CrearDisciplinasYTutores', 'default', 'App', 1792448684, 2),
(11, '20261019193000', 'App\\Database\\Migrations\\PermitirMultiplesTutores', 'default', 'App', 1792449833, 3),
(12, '20261023190000', 'App\\Database\\Migrations\\CrearPermisosPorAccion', 'default', 'App', 1792792169, 4),
(13, '20261026193000', 'App\\Database\\Migrations\\AsignarRecaudadorASocioYPago', 'default', 'App', 1793057375, 5),
(14, '20261026203500', 'App\\Database\\Migrations\\AmpliarNombreCaja', 'default', 'App', 1793057723, 6),
(15, '20261026210000', 'App\\Database\\Migrations\\CrearRegistroGastosCaja', 'default', 'App', 1793059313, 7),
(16, '20261120001000', 'App\\Database\\Migrations\\CrearAuditoriaFinanciera', 'default', 'App', 1795144369, 8),
(17, '20261120100000', 'App\\Database\\Migrations\\EliminarAuditoriaFinanciera', 'default', 'App', 1795201855, 9);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
