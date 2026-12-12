-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 11/12/2026 às 22:02
-- Versão do servidor: 9.7.4
-- Versão do PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `automotors_db`
--
CREATE DATABASE IF NOT EXISTS `automotors_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `automotors_db`;

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

DROP TABLE IF EXISTS `categorias`;
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`id`, `nome`) VALUES
(1, 'Hatch'),
(2, 'Sedã'),
(3, 'SUV'),
(4, 'Picape'),
(5, 'Perua Média');

-- --------------------------------------------------------

--
-- Estrutura para tabela `marcas`
--

DROP TABLE IF EXISTS `marcas`;
CREATE TABLE IF NOT EXISTS `marcas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `marcas`
--

INSERT INTO `marcas` (`id`, `nome`) VALUES
(1, 'Volkswagen'),
(2, 'Chevrolet'),
(3, 'Toyota'),
(4, 'Honda'),
(5, 'Hyundai'),
(6, 'Jeep'),
(7, 'Fiat');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `usuario` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `senha` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `veiculos`
--

DROP TABLE IF EXISTS `veiculos`;
CREATE TABLE IF NOT EXISTS `veiculos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `marca_id` int NOT NULL,
  `categoria_id` int NOT NULL,
  `modelo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ano` int NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  `quilometragem` int NOT NULL DEFAULT '0',
  `combustivel` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cambio` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cor` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `imagem` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_veiculos_marca` (`marca_id`),
  KEY `fk_veiculos_categoria` (`categoria_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `veiculos`
--

INSERT INTO `veiculos` (`id`, `marca_id`, `categoria_id`, `modelo`, `ano`, `preco`, `quilometragem`, `combustivel`, `cambio`, `cor`, `descricao`, `imagem`) VALUES
(1, 1, 1, 'Golf 1.6 SR', 2001, 24900.00, 148000, 'Gasolina', 'Manual', 'Prata', 'Veículo revisado, ar-condicionado gelando, direção hidráulica, vidros e travas elétricas.', 'uploads/veiculos/1796783772_75ebd5b6674429b4392b.png'),
(2, 3, 2, 'Corolla XEi 2.0', 2022, 128900.00, 34500, 'Flex', 'Automático', 'Branco', 'Único dono, todas as revisões feitas em concessionária, central multimídia e câmera de ré.', 'uploads/veiculos/1796783795_cbb2854459e2a34333c9.webp'),
(3, 6, 3, 'Compass Longitude 1.3 Turbo', 2023, 149500.00, 21000, 'Flex', 'Automático', 'Cinza', 'Bancos em couro, painel digital, sensores de estacionamento e excelente estado de conservação.', 'uploads/veiculos/1796783732_b5080ba7ae6910fcd726.webp'),
(4, 2, 4, 'S10 2.8 Diesel 4x4', 2021, 189000.00, 58000, 'Diesel', 'Automático', 'Preto', 'Tração 4x4, capota marítima, santo antônio, multimídia MyLink e pneus novos.', 'uploads/veiculos/1796783708_55a083f240a0c8061180.jpg'),
(6, 5, 1, 'Hyundai HB20 1.0 TGDI Flex Platinum Safety', 2024, 99000.00, 12000, 'Flex', 'Manual', 'Cinza', 'Veículo em excelente estado de conservação, versão topo de linha com motor 1.0 turbo flex de 120 cv e câmbio automático de 6 marchas.', 'uploads/veiculos/1796784048_f9e2d4d587a1c9280d49.jpg'),
(8, 3, 5, 'Corolla Fielder', 2008, 49000.00, 123000, 'Flex', 'Automático', 'Prata', 'Pneus em ótimo estado (estado de São Paulo)', 'uploads/veiculos/1797037088_d142624df8a0dd2107f2.webp');

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `veiculos`
--
ALTER TABLE `veiculos`
  ADD CONSTRAINT `fk_veiculos_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`),
  ADD CONSTRAINT `fk_veiculos_marca` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
