-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-09-2025 a las 05:38:29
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
-- Base de datos: `modulo_compus`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dis_computo`
--

CREATE TABLE `dis_computo` (
  `serial` varchar(20) NOT NULL,
  `doc` bigint(13) NOT NULL,
  `marca` int(10) NOT NULL,
  `modelo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `dis_computo`
--

INSERT INTO `dis_computo` (`serial`, `doc`, `marca`, `modelo`) VALUES
('1481w', 1030281200, 4, 'x515'),
('SRL001', 123456789, 1, 'Pavilion 15'),
('SRL002', 987654321, 2, 'Inspiron 14'),
('SRL003', 1122334455, 3, 'ThinkPad X1'),
('SRL004', 5566778899, 4, 'VivoBook 15'),
('SRL005', 1010101010, 5, 'Aspire 5'),
('SRL006', 123456789, 6, 'MacBook Air'),
('SRL007', 987654321, 7, 'Surface Pro 7'),
('SRL008', 1122334455, 8, 'Galaxy Book'),
('SRL009', 5566778899, 9, 'Satellite Pro'),
('SRL010', 1010101010, 10, 'Vaio S');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marca`
--

CREATE TABLE `marca` (
  `id_marca` int(13) NOT NULL,
  `marca` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `marca`
--

INSERT INTO `marca` (`id_marca`, `marca`) VALUES
(1, 'HP'),
(2, 'Dell'),
(3, 'Lenovo'),
(4, 'Asus'),
(5, 'Acer'),
(6, 'Apple'),
(7, 'Microsoft'),
(8, 'Samsung'),
(9, 'Toshiba'),
(10, 'Sony'),
(11, 'MSI'),
(12, 'Huawei'),
(13, 'Gateway'),
(14, 'Alienware'),
(15, 'Razer'),
(16, 'Xiaomi'),
(17, 'LG'),
(18, 'Compaq'),
(19, 'Banghó'),
(20, 'Compumax');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registro`
--

CREATE TABLE `registro` (
  `id_registro` int(13) NOT NULL,
  `doc` bigint(13) NOT NULL,
  `serial` varchar(20) NOT NULL,
  `fecha_registro` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `registro`
--

INSERT INTO `registro` (`id_registro`, `doc`, `serial`, `fecha_registro`) VALUES
(1, 1030281200, '1481w', '2025-09-15 22:20:01'),
(2, 123456789, 'SRL001', '2025-09-15 22:27:39'),
(3, 987654321, 'SRL002', '2025-09-15 22:27:39'),
(4, 1122334455, 'SRL003', '2025-09-15 22:27:39'),
(5, 5566778899, 'SRL004', '2025-09-15 22:27:39'),
(6, 1010101010, 'SRL005', '2025-09-15 22:27:39'),
(7, 123456789, 'SRL006', '2025-09-15 22:27:39'),
(8, 987654321, 'SRL007', '2025-09-15 22:27:39'),
(9, 1122334455, 'SRL008', '2025-09-15 22:27:39'),
(10, 5566778899, 'SRL009', '2025-09-15 22:27:39'),
(11, 1010101010, 'SRL010', '2025-09-15 22:27:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `documento` bigint(13) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `telefono` int(10) NOT NULL,
  `correo` varchar(50) NOT NULL,
  `contrasena` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`documento`, `nombre`, `telefono`, `correo`, `contrasena`) VALUES
(123456789, 'Carlos Pérez', 2147483647, 'carlos.perez@gmail.com', '$2y$10$mCOtDgVRM/dcLUKrcdOTcOBjuFeB9pXzkDSYTIHGpkpmksqckNAhO'),
(987654321, 'María López', 2147483647, 'maria.lopez@gmail.com', '$2y$10$6tu.TCmcGYFuZ3yuo6xk.OLROFoO.xjO4JwGWdzttf2ZvvJW4BLOy'),
(1010101010, 'Andrés Gómez', 2147483647, 'andresgomez@gmail.com', '$2y$10$ftc0ZA03GUhj70B3aXpAgOFpW5ksrgU3b5QqhrYpYHI7mbltMYu4S'),
(1030281200, 'Juli', 2147483647, 'cortazarcesar@gmail.com', '$2y$10$ACDTsvg32p8Tqv5VTWpGSejQ8qJ27kh5HTWz7R4f5VYxUJG5Saw4C'),
(1122334455, 'Juan Rodríguez', 2147483647, 'juanrodriguez@gmail.com', '$2y$10$4NKUIPMMhsIpu4EFCg2a8.daFElEjh9/oBAqtFbOcJQBizEQWAdZu'),
(5566778899, 'Laura Martínez', 2147483647, 'lauramartinez@gmail.com', '$2y$10$yEfuuxCKMvaZlzQza7a5ceaVk55bRiMYvlM/TwxI8ZmIlIsgakRJG');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `dis_computo`
--
ALTER TABLE `dis_computo`
  ADD PRIMARY KEY (`serial`),
  ADD KEY `doc` (`doc`),
  ADD KEY `marca` (`marca`);

--
-- Indices de la tabla `marca`
--
ALTER TABLE `marca`
  ADD PRIMARY KEY (`id_marca`);

--
-- Indices de la tabla `registro`
--
ALTER TABLE `registro`
  ADD PRIMARY KEY (`id_registro`),
  ADD KEY `doc` (`doc`),
  ADD KEY `serial` (`serial`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`documento`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `marca`
--
ALTER TABLE `marca`
  MODIFY `id_marca` int(13) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `registro`
--
ALTER TABLE `registro`
  MODIFY `id_registro` int(13) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `dis_computo`
--
ALTER TABLE `dis_computo`
  ADD CONSTRAINT `dis_computo_ibfk_1` FOREIGN KEY (`doc`) REFERENCES `usuarios` (`documento`),
  ADD CONSTRAINT `dis_computo_ibfk_2` FOREIGN KEY (`marca`) REFERENCES `marca` (`id_marca`);

--
-- Filtros para la tabla `registro`
--
ALTER TABLE `registro`
  ADD CONSTRAINT `registro_ibfk_1` FOREIGN KEY (`doc`) REFERENCES `usuarios` (`documento`),
  ADD CONSTRAINT `registro_ibfk_2` FOREIGN KEY (`serial`) REFERENCES `dis_computo` (`serial`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
