-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 04, 2026 at 08:22 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `test_daromc`
--

-- --------------------------------------------------------

--
-- Table structure for table `preguntas`
--

CREATE TABLE `preguntas` (
  `id` int(11) NOT NULL,
  `test_id` int(11) DEFAULT NULL,
  `pregunta` text DEFAULT NULL,
  `opcion_a` varchar(255) DEFAULT NULL,
  `opcion_b` varchar(255) DEFAULT NULL,
  `opcion_c` varchar(255) DEFAULT NULL,
  `opcion_d` varchar(255) DEFAULT NULL,
  `respuesta_correcta` char(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `preguntas`
--

INSERT INTO `preguntas` (`id`, `test_id`, `pregunta`, `opcion_a`, `opcion_b`, `opcion_c`, `opcion_d`, `respuesta_correcta`) VALUES
(1, 1, '¿Cuál es la distancia administrativa por defecto para el protocolo OSPF?', '90', '100', '110', '120', 'c'),
(2, 1, '¿Qué comando se utiliza para verificar la tabla de enrutamiento en un router Cisco?', 'show ip route', 'show interfaces', 'show running-config', 'show ip brief', 'a'),
(3, 1, '¿En qué capa del modelo OSI opera el protocolo IP?', 'Capa 1 (Física)', 'Capa 2 (Enlace de datos)', 'Capa 3 (Red)', 'Capa 4 (Transporte)', 'c'),
(4, 2, 'She ___ a student.', 'are', 'is', 'am', 'be', 'b'),
(7, 2, 'What is the correct translation of “perro”?', 'cat', 'cow', 'dog', 'bird', 'c'),
(8, 2, 'Choose the correct sentence:', 'He go to school.', 'He goes to school.', 'He going to school.', 'He gone to school.', 'b'),
(9, 2, 'I ___ coffee every morning.', 'drink', 'drinks', 'drinking', 'drank', 'a'),
(10, 2, 'Maria is my sister. ___ is 20 years old.', 'They', 'It', 'He', 'She', 'd'),
(11, 2, 'Choose the correct question:', 'Where you live?', 'Where does you live?', 'Where do you live?', 'Where are you live?', 'c'),
(13, 2, 'This is ___ apple.', 'a', 'an', 'the', 'nothing', 'b'),
(14, 2, 'What does “cheap” mean?', 'barato', 'caro', 'rapido', 'despacio', 'a'),
(15, 2, 'They ___ soccer on Sundays.', 'played', 'playing', 'plays', 'play', 'd'),
(16, 3, '¿Cuánto es 8 + 5?', '12', '13', '14', '15', 'b'),
(17, 3, '¿Cuánto es 20 − 7?', '11', '12', '13', '14', 'c'),
(18, 3, '¿Cuánto es 6 × 4?', '18', '20', '22', '24', 'd'),
(19, 3, '¿Cuánto es 15 ÷ 3?', '5', '6', '7', '8', 'a'),
(21, 3, '¿Cuál es la mitad de 50?', '25', '26', '24', '15', 'a'),
(22, 3, '¿Cuál es el resultado de 9² (9 al cuadrado)?...', '12', '36', '81', '91', 'c');

-- --------------------------------------------------------

--
-- Table structure for table `resultados`
--

CREATE TABLE `resultados` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `test_id` int(11) DEFAULT NULL,
  `puntaje` int(11) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resultados`
--

INSERT INTO `resultados` (`id`, `usuario_id`, `test_id`, `puntaje`, `fecha`) VALUES
(1, 2, 1, 67, '2026-02-04 18:23:13'),
(2, 2, 1, 100, '2026-02-04 18:23:45'),
(3, 4, 1, 0, '2026-02-04 18:29:53'),
(4, 4, 2, 100, '2026-02-04 18:59:13'),
(5, 2, 2, 56, '2026-02-04 19:00:20'),
(6, 2, 3, 100, '2026-02-04 19:19:05');

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

CREATE TABLE `tests` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tests`
--

INSERT INTO `tests` (`id`, `nombre`, `descripcion`) VALUES
(1, 'CCNA 200-301', 'Certificación oficial de redes Cisco.'),
(2, 'Inglés', 'Nivelación para lectura de documentación IT.'),
(3, 'Matemáticas', 'Matematicas basicas ');

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `rol` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `password`, `rol`) VALUES
(1, 'admin', '1234', 'admin'),
(2, 'estudiante1', '1234', 'user'),
(3, 'admin_cyber', '$2y$10$mC7p/.Vv7.v8UIsGAbm7u./mFh7vPszV9m.5p6IasLpYtC0F.hA1C', 'user'),
(4, 'estudiante2', '1234', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `preguntas`
--
ALTER TABLE `preguntas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_test_preguntas` (`test_id`);

--
-- Indexes for table `resultados`
--
ALTER TABLE `resultados`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `fk_test_resultados` (`test_id`);

--
-- Indexes for table `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `preguntas`
--
ALTER TABLE `preguntas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `resultados`
--
ALTER TABLE `resultados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `preguntas`
--
ALTER TABLE `preguntas`
  ADD CONSTRAINT `fk_test_preguntas` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `preguntas_ibfk_1` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`);

--
-- Constraints for table `resultados`
--
ALTER TABLE `resultados`
  ADD CONSTRAINT `fk_test_resultados` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `resultados_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `resultados_ibfk_2` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
