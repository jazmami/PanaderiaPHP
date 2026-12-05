-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-12-2026 a las 05:29:08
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
-- Base de datos: `panaderia`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `telefono`, `correo`, `direccion`, `fecha_registro`) VALUES
(1, 'Allan Christian Martell Espinoza', '44311223566', 'crisscrosss@gmail.com', 'Colonia Ciudad Peluche 789', '2026-11-30 16:53:08'),
(2, 'Federico Diaz Acuña', '4439876543', 'elfedelobo@gmail.com', 'Calle Virrey de Mendoza #120, Ventura Puente', '2026-11-30 16:53:08'),
(3, 'Ana Sofía Ramíres', '4435566778', 'anasofia.r@gmail.com', 'Blvd. García de León #890, Chapultepec Sur', '2026-11-30 16:53:08'),
(5, 'Edson Sandoval Gomez Herrera', '445698128', 'edsones@hotmail.com', 'Calle Jose Vasconselos #234, Avenida Xbox', '2026-12-05 03:50:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `imagen` varchar(100) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre`, `descripcion`, `precio`, `cantidad`, `imagen`, `fecha_registro`) VALUES
(1, 'Concha', 'Pan dulce tradicional', 12.00, 30, 'concha.jpg', '2026-11-29 18:06:44'),
(2, 'Bolillo', 'Pan blanco salado', 4.00, 50, 'bolillo.jpg', '2026-11-29 18:06:44'),
(3, 'Cuernito', 'Pan de mantequilla con relleno de cajeta', 18.00, 20, 'cuernito.jpg', '2026-11-29 18:06:44'),
(4, 'Dona', 'Dona cubierta de chocolate', 18.00, 15, 'dona.jpg', '2026-11-29 18:06:44'),
(6, 'Puerquito', 'Pan de Puerquito de Piloncillo', 13.00, 8, 'puerquito.jpg', '2026-12-01 17:11:38'),
(7, 'Hojaldre', 'Pan elaborado con masa laminada en capas de harina', 11.00, 17, 'Hojaldre.jpg', '2026-12-01 17:40:43'),
(8, 'Mini Rosca de Reyes', 'Pan dulce de forma circular', 22.00, 14, 'Miniroscadereyes.jpg', '2026-12-01 17:45:36'),
(10, 'Pan de Muerto', 'pan dulce tradicional mexicano', 20.00, 23, 'pandemuerto.jpg', '2026-12-05 03:46:59');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(50) NOT NULL DEFAULT 'Administrador',
  `estado` enum('ACTIVO','INACTIVO') DEFAULT 'ACTIVO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `usuario`, `password`, `rol`, `estado`) VALUES
(1, 'Administrador General', 'dante', '1234', 'Administrador', 'ACTIVO'),
(2, 'Toño Perez Mendez', 'Toñito', '123456789', 'Cajero', 'ACTIVO'),
(4, 'Humberto Taboada', 'Homero', 'abcd1234', 'Administrador', 'INACTIVO');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
