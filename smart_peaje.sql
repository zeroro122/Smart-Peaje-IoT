-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-12-2026 a las 01:44:01
-- Versión del servidor: 10.11.19-MariaDB
-- Versión de PHP: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `smart_peaje`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `accesos`
--

CREATE TABLE `accesos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `uid` varchar(20) NOT NULL,
  `estado` enum('PERMITIDO','DENEGADO') NOT NULL,
  `fecha_hora` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `accesos`
--

INSERT INTO `accesos` (`id`, `usuario_id`, `uid`, `estado`, `fecha_hora`) VALUES
(1, 1, 'A1B2C3D4', 'PERMITIDO', '2026-12-14 16:45:14'),
(2, 2, 'E5F6A7B8', 'DENEGADO', '2026-12-14 16:45:35'),
(3, NULL, '11223344', 'DENEGADO', '2026-12-14 16:45:50'),
(4, 1, '2471F006', 'PERMITIDO', '2026-12-14 19:04:37'),
(5, 2, '4A2FD835', 'DENEGADO', '2026-12-14 19:04:42'),
(6, 2, '4A2FD835', 'DENEGADO', '2026-12-14 19:09:49'),
(7, 1, '2471F006', 'PERMITIDO', '2026-12-14 19:09:57'),
(8, 2, '4A2FD835', 'DENEGADO', '2026-12-14 19:11:02'),
(9, 1, '2471F006', 'PERMITIDO', '2026-12-14 19:11:04'),
(10, 1, '2471F006', 'PERMITIDO', '2026-12-14 19:11:10'),
(11, 1, '2471F006', 'PERMITIDO', '2026-12-14 19:11:15'),
(12, 1, '2471F006', 'PERMITIDO', '2026-12-14 19:33:08'),
(13, 2, '4A2FD835', 'PERMITIDO', '2026-12-14 19:33:12'),
(14, 1, '2471F006', 'PERMITIDO', '2026-12-14 19:33:29'),
(15, 2, '4A2FD835', 'PERMITIDO', '2026-12-14 19:33:35'),
(16, 2, '4A2FD835', 'DENEGADO', '2026-12-14 19:33:49'),
(17, 1, '2471F006', 'PERMITIDO', '2026-12-14 19:33:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `uid` varchar(20) NOT NULL,
  `autorizado` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `uid`, `autorizado`, `fecha_registro`) VALUES
(1, 'Juan', 'Perez', '2471F006', 1, '2026-12-14 16:25:53'),
(2, 'Carlos', 'Lopez', '4A2FD835', 0, '2026-12-14 16:25:53'),
(3, 'Pedro', 'Ramirez', 'AABBCCDD', 1, '2026-12-14 19:37:51');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `accesos`
--
ALTER TABLE `accesos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uid` (`uid`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `accesos`
--
ALTER TABLE `accesos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `accesos`
--
ALTER TABLE `accesos`
  ADD CONSTRAINT `accesos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
