-- phpMyAdmin SQL Dump
-- version 4.0.4.2
-- http://www.phpmyadmin.net
--
-- Máquina: localhost
-- Data de Criação: 10-Set-2025 às 18:20
-- Versão do servidor: 5.6.13
-- versão do PHP: 5.4.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de Dados: `sistema_provas`
--
CREATE DATABASE IF NOT EXISTS `sistema_provas` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `sistema_provas`;

-- --------------------------------------------------------

--
-- Estrutura da tabela `cursos`
--

CREATE TABLE IF NOT EXISTS `cursos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sigla` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Extraindo dados da tabela `cursos`
--

INSERT INTO `cursos` (`id`, `sigla`) VALUES
(1, 'MIN'),
(2, 'MAD'),
(3, 'MAM');

-- --------------------------------------------------------

--
-- Estrutura da tabela `gabaritos`
--

CREATE TABLE IF NOT EXISTS `gabaritos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome_prova` varchar(100) NOT NULL,
  `turma_id` int(11) NOT NULL,
  `questao` int(11) NOT NULL,
  `resposta` char(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=146 ;

--
-- Extraindo dados da tabela `gabaritos`
--

INSERT INTO `gabaritos` (`id`, `nome_prova`, `turma_id`, `questao`, `resposta`) VALUES
(136, 'Provão 2026 1min', 1, 1, 'A'),
(137, 'Provão 2026 1min', 1, 2, 'E'),
(138, 'Provão 2026 1min', 1, 3, 'C'),
(139, 'Provão 2026 1min', 1, 4, 'A'),
(140, 'Provão 2026 1min', 1, 5, 'E'),
(141, 'Provão 2026 1min', 1, 6, 'E'),
(142, 'Provão 2026 1min', 1, 7, 'C'),
(143, 'Provão 2026 1min', 1, 8, 'A'),
(144, 'Provão 2026 1min', 1, 9, 'B'),
(145, 'Provão 2026 1min', 1, 10, 'D');

-- --------------------------------------------------------

--
-- Estrutura da tabela `respostas`
--

CREATE TABLE IF NOT EXISTS `respostas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `gabarito_id` int(11) NOT NULL,
  `aluno` varchar(100) NOT NULL,
  `questao` int(11) NOT NULL,
  `resposta` char(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=68 ;

--
-- Extraindo dados da tabela `respostas`
--

INSERT INTO `respostas` (`id`, `gabarito_id`, `aluno`, `questao`, `resposta`) VALUES
(1, 1, 'Aluninho 1º ano', 1, 'A'),
(2, 1, 'Aluninho 1º ano', 2, 'B'),
(3, 1, 'Aluninho 1º ano', 3, 'D'),
(4, 1, 'Aluninho 1º ano', 1, 'A'),
(5, 1, 'Aluninho 1º ano', 1, 'A'),
(6, 15, 'Aluninho 1º ano', 3, 'D'),
(7, 50, 'Aluninho 1º ano', 5, 'E'),
(8, 56, 'Aluninho 1º ano', 1, 'A'),
(9, 56, 'Aluninho 1º ano', 2, 'B'),
(10, 56, 'Aluninho 1º ano', 3, 'D'),
(11, 56, 'Aluninho 1º ano', 4, 'A'),
(12, 56, 'Aluninho 1º ano', 5, 'D'),
(13, 56, 'Aluninho 1º ano', 6, 'E'),
(14, 56, 'Aluninho 1º ano', 7, 'C'),
(15, 56, 'Aluninho 1º ano', 8, 'A'),
(16, 56, 'Aluninho 1º ano', 9, 'B'),
(17, 56, 'Aluninho 1º ano', 10, 'D'),
(18, 86, 'Aluninho 2º ano', 1, 'E'),
(19, 86, 'Aluninho 2º ano', 2, 'C'),
(20, 86, 'Aluninho 2º ano', 3, 'D'),
(21, 86, 'Aluninho 2º ano', 4, 'A'),
(22, 86, 'Aluninho 2º ano', 5, 'D'),
(23, 86, 'Aluninho 2º ano', 6, 'E'),
(24, 86, 'Aluninho 2º ano', 7, 'C'),
(25, 86, 'Aluninho 2º ano', 8, 'A'),
(26, 86, 'Aluninho 2º ano', 9, 'B'),
(27, 86, 'Aluninho 2º ano', 10, 'D'),
(28, 96, 'Aluninho 1º ano', 1, 'E'),
(29, 96, 'Aluninho 1º ano', 2, 'C'),
(30, 96, 'Aluninho 1º ano', 3, 'D'),
(31, 96, 'Aluninho 1º ano', 4, 'A'),
(32, 96, 'Aluninho 1º ano', 5, 'D'),
(33, 96, 'Aluninho 1º ano', 6, 'E'),
(34, 96, 'Aluninho 1º ano', 7, 'C'),
(35, 96, 'Aluninho 1º ano', 8, 'A'),
(36, 96, 'Aluninho 1º ano', 9, 'B'),
(37, 96, 'Aluninho 1º ano', 10, 'D'),
(38, 96, 'Aluninho 1º ano', 1, 'E'),
(39, 96, 'Aluninho 1º ano', 2, 'C'),
(40, 96, 'Aluninho 1º ano', 3, 'D'),
(41, 96, 'Aluninho 1º ano', 4, 'A'),
(42, 96, 'Aluninho 1º ano', 5, 'D'),
(43, 96, 'Aluninho 1º ano', 6, 'E'),
(44, 96, 'Aluninho 1º ano', 7, 'C'),
(45, 96, 'Aluninho 1º ano', 8, 'A'),
(46, 96, 'Aluninho 1º ano', 9, 'B'),
(47, 96, 'Aluninho 1º ano', 10, 'D'),
(48, 116, 'Aluninho 1º ano', 1, 'E'),
(49, 116, 'Aluninho 1º ano', 2, 'C'),
(50, 116, 'Aluninho 1º ano', 3, 'D'),
(51, 116, 'Aluninho 1º ano', 4, 'A'),
(52, 116, 'Aluninho 1º ano', 5, 'D'),
(53, 116, 'Aluninho 1º ano', 6, 'E'),
(54, 116, 'Aluninho 1º ano', 7, 'C'),
(55, 116, 'Aluninho 1º ano', 8, 'A'),
(56, 116, 'Aluninho 1º ano', 9, 'B'),
(57, 116, 'Aluninho 1º ano', 10, 'D'),
(58, 136, 'Aluninho 1º ano', 1, 'E'),
(59, 136, 'Aluninho 1º ano', 2, 'C'),
(60, 136, 'Aluninho 1º ano', 3, 'D'),
(61, 136, 'Aluninho 1º ano', 4, 'A'),
(62, 136, 'Aluninho 1º ano', 5, 'D'),
(63, 136, 'Aluninho 1º ano', 6, 'E'),
(64, 136, 'Aluninho 1º ano', 7, 'C'),
(65, 136, 'Aluninho 1º ano', 8, 'A'),
(66, 136, 'Aluninho 1º ano', 9, 'B'),
(67, 136, 'Aluninho 1º ano', 10, 'D');

-- --------------------------------------------------------

--
-- Estrutura da tabela `turmas`
--

CREATE TABLE IF NOT EXISTS `turmas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `curso_id` int(11) NOT NULL,
  `ano` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `curso_id` (`curso_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=10 ;

--
-- Extraindo dados da tabela `turmas`
--

INSERT INTO `turmas` (`id`, `curso_id`, `ano`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(4, 2, 1),
(5, 2, 2),
(6, 2, 3),
(7, 3, 1),
(8, 3, 2),
(9, 3, 3);

--
-- Constraints for dumped tables
--

--
-- Limitadores para a tabela `turmas`
--
ALTER TABLE `turmas`
  ADD CONSTRAINT `turmas_ibfk_1` FOREIGN KEY (`curso_id`) REFERENCES `cursos` (`id`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
