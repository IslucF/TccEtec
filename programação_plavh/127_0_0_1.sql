-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3308
-- Tempo de geração: 23-Nov-2024 às 11:36
-- Versão do servidor: 8.0.21
-- versão do PHP: 7.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `barcams`
--
CREATE DATABASE IF NOT EXISTS `barcams` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `barcams`;

-- --------------------------------------------------------

--
-- Estrutura da tabela `agendamento`
--

DROP TABLE IF EXISTS `agendamento`;
CREATE TABLE IF NOT EXISTS `agendamento` (
  `ID_Agend` int NOT NULL AUTO_INCREMENT,
  `NOME_Agend` varchar(50) NOT NULL,
  `DATAEHORA_Agend` timestamp NULL DEFAULT NULL,
  `ID_Servico_fk` int DEFAULT NULL,
  `ID_Perfil_fk` int DEFAULT NULL,
  `ID_Login_fk` int DEFAULT NULL,
  PRIMARY KEY (`ID_Agend`),
  KEY `fk_agendamento_servico` (`ID_Servico_fk`),
  KEY `fk_agendamento_perfil` (`ID_Perfil_fk`),
  KEY `fk_agendamento_login` (`ID_Login_fk`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `agendamento`
--

INSERT INTO `agendamento` (`ID_Agend`, `NOME_Agend`, `DATAEHORA_Agend`, `ID_Servico_fk`, `ID_Perfil_fk`, `ID_Login_fk`) VALUES
(1, 'Paulo Almeida', '2024-10-11 13:30:00', 2, 16, 16),
(2, 'Victor Hugo', '2024-10-12 13:00:00', 2, 16, 16),
(3, 'Pedro Assis', '2024-11-06 19:30:00', 5, 16, 16),
(4, 'Lucas Felix', '2024-10-08 20:37:32', 2, 16, 16),
(5, 'Henry Gonçalves', '2024-10-14 17:30:00', 5, 16, 16);

-- --------------------------------------------------------

--
-- Estrutura da tabela `complemento`
--

DROP TABLE IF EXISTS `complemento`;
CREATE TABLE IF NOT EXISTS `complemento` (
  `ID_Comple` int NOT NULL AUTO_INCREMENT,
  `NOME_Comple` varchar(60) NOT NULL,
  `DESCRICAO_Comple` varchar(100) NOT NULL,
  PRIMARY KEY (`ID_Comple`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `endereco`
--

DROP TABLE IF EXISTS `endereco`;
CREATE TABLE IF NOT EXISTS `endereco` (
  `ID_Ende` int NOT NULL AUTO_INCREMENT,
  `RUA__Ende` varchar(200) NOT NULL,
  `BAIRRO_Ende` varchar(30) NOT NULL,
  `CIDADE_Ende` varchar(40) NOT NULL,
  `ESTADO_Ende` varchar(21) NOT NULL,
  `NUMERO_Ende` varchar(6) NOT NULL,
  `CEP_Ende` varchar(9) NOT NULL,
  `ID_Comple_fk` int DEFAULT NULL,
  PRIMARY KEY (`ID_Ende`),
  KEY `fk_endereco` (`ID_Comple_fk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `lembrete`
--

DROP TABLE IF EXISTS `lembrete`;
CREATE TABLE IF NOT EXISTS `lembrete` (
  `ID_Lembrete` int NOT NULL AUTO_INCREMENT,
  `NOME_Lembrete` varchar(30) DEFAULT NULL,
  `HORARIO_Lembrete` time DEFAULT NULL,
  `HORARIOFI_Lembrete` time DEFAULT NULL,
  `ID_Perfil_fk` int NOT NULL,
  PRIMARY KEY (`ID_Lembrete`),
  KEY `ID_Perfil_fk` (`ID_Perfil_fk`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `lembrete`
--

INSERT INTO `lembrete` (`ID_Lembrete`, `NOME_Lembrete`, `HORARIO_Lembrete`, `HORARIOFI_Lembrete`, `ID_Perfil_fk`) VALUES
(1, 'PLAVH', '10:59:00', '11:42:00', 16),
(2, 'gostei da apresentação', '08:10:00', '11:10:00', 16),
(3, 'vlw pela apresentacao', '10:00:00', '03:04:00', 16),
(4, 'Overwatch', '20:00:00', '01:00:00', 16),
(5, '2º apresentação Karla e Luiza', '09:30:00', '09:40:00', 16),
(6, 'pedro passou aqui ', '04:05:00', '08:05:00', 16),
(7, 'arrasaram Uwu', '10:04:00', '11:04:00', 16),
(8, 'csa.', '01:05:00', '04:05:00', 16),
(9, 'borabill', '06:59:00', '07:00:00', 16),
(10, 'arrasaram Uwu', '10:45:00', '11:00:00', 16),
(11, 'eu sou lindo', '10:45:00', '11:00:00', 16),
(12, 'corte chave', '08:05:00', '06:59:00', 16),
(13, 'picanha', '09:10:00', '15:00:00', 16),
(14, 'Estudar sempre', '04:05:00', '11:00:00', 16);

-- --------------------------------------------------------

--
-- Estrutura da tabela `login`
--

DROP TABLE IF EXISTS `login`;
CREATE TABLE IF NOT EXISTS `login` (
  `ID_Login` int NOT NULL AUTO_INCREMENT,
  `USUARIO_Login` varchar(40) NOT NULL,
  `SENHA_Login` varchar(20) NOT NULL,
  `ID_Permi_fk` int DEFAULT NULL,
  PRIMARY KEY (`ID_Login`),
  KEY `fk_login` (`ID_Permi_fk`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `login`
--

INSERT INTO `login` (`ID_Login`, `USUARIO_Login`, `SENHA_Login`, `ID_Permi_fk`) VALUES
(1, 'paulo.lucas@gmail.com', 'a1234567', NULL),
(6, 'paulo@gmail.com', 'a1234567', NULL),
(16, 'victor@gmail.com', 'a1234567', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `notificacao`
--

DROP TABLE IF EXISTS `notificacao`;
CREATE TABLE IF NOT EXISTS `notificacao` (
  `ID_Notifi` int NOT NULL AUTO_INCREMENT,
  `TITULO_Notifi` varchar(30) DEFAULT NULL,
  `DESCRICAO_Notifi` varchar(40) DEFAULT NULL,
  `ID_Agend_fk` int DEFAULT NULL,
  PRIMARY KEY (`ID_Notifi`),
  KEY `fk_notifi` (`ID_Agend_fk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `perfil`
--

DROP TABLE IF EXISTS `perfil`;
CREATE TABLE IF NOT EXISTS `perfil` (
  `ID_Perfil` int NOT NULL AUTO_INCREMENT,
  `NOME_Perfil` varchar(60) NOT NULL,
  `IMAGEM_Perfil` varchar(40) DEFAULT NULL,
  `DESCRICAO_Perfil` varchar(100) NOT NULL,
  `EMAIL_Perfil` varchar(256) NOT NULL,
  `EMAIL2_Perfil` varchar(256) DEFAULT NULL,
  `CELULAR_Perfil` varchar(15) NOT NULL,
  `CELULAR2_Perfil` varchar(15) DEFAULT NULL,
  `ID_Endereco_fk` int DEFAULT NULL,
  `DESATIVADO_Perfil` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`ID_Perfil`),
  KEY `fk_perfil` (`ID_Endereco_fk`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `perfil`
--

INSERT INTO `perfil` (`ID_Perfil`, `NOME_Perfil`, `IMAGEM_Perfil`, `DESCRICAO_Perfil`, `EMAIL_Perfil`, `EMAIL2_Perfil`, `CELULAR_Perfil`, `CELULAR2_Perfil`, `ID_Endereco_fk`, `DESATIVADO_Perfil`) VALUES
(1, 'Paulo e Lucas', NULL, 'ND', 'paulo.lucas@gmail.com', NULL, '(12) 12121-2121', NULL, NULL, 0),
(6, 'paulo', NULL, 'ND', 'paulo@gmail.com', NULL, '(12) 12121-2121', NULL, NULL, 0),
(16, 'victor', NULL, 'Hello! Estou usando BARCAMS!', 'victor@gmail.com', NULL, '(21) 21212-1212', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Estrutura da tabela `permissao`
--

DROP TABLE IF EXISTS `permissao`;
CREATE TABLE IF NOT EXISTS `permissao` (
  `ID_Permi` int NOT NULL AUTO_INCREMENT,
  `NIVEL_Permi` varchar(12) NOT NULL,
  PRIMARY KEY (`ID_Permi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `servico`
--

DROP TABLE IF EXISTS `servico`;
CREATE TABLE IF NOT EXISTS `servico` (
  `ID_Servico` int NOT NULL AUTO_INCREMENT,
  `NOME_Servico` varchar(50) NOT NULL,
  `VALOR_Servico` decimal(4,2) NOT NULL,
  `IMAGEM_Servico` varchar(40) DEFAULT NULL,
  `ID_Perfil_fk` int NOT NULL,
  PRIMARY KEY (`ID_Servico`),
  KEY `ID_Perfil_fk` (`ID_Perfil_fk`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `servico`
--

INSERT INTO `servico` (`ID_Servico`, `NOME_Servico`, `VALOR_Servico`, `IMAGEM_Servico`, `ID_Perfil_fk`) VALUES
(1, 'alisamento, corte e barba', '90.00', '../imagens/servico/pro_1.png', 16),
(2, 'corte', '30.00', '../imagens/servico/pro_2.png', 16),
(3, 'barba', '20.00', '../imagens/servico/pro_3.png', 16),
(4, 'sobrancelha', '5.00', '../imagens/servico/pro_4.png', 16),
(5, 'completo', '99.99', '../imagens/servico/pro_5.png', 16),
(6, 'as', '2.00', '../imagens/servico673b3d4d9225b.png', 6);

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `agendamento`
--
ALTER TABLE `agendamento`
  ADD CONSTRAINT `fk_agendamento_login` FOREIGN KEY (`ID_Login_fk`) REFERENCES `login` (`ID_Login`),
  ADD CONSTRAINT `fk_agendamento_perfil` FOREIGN KEY (`ID_Perfil_fk`) REFERENCES `perfil` (`ID_Perfil`),
  ADD CONSTRAINT `fk_agendamento_servico` FOREIGN KEY (`ID_Servico_fk`) REFERENCES `servico` (`ID_Servico`);

--
-- Limitadores para a tabela `endereco`
--
ALTER TABLE `endereco`
  ADD CONSTRAINT `fk_endereco` FOREIGN KEY (`ID_Comple_fk`) REFERENCES `complemento` (`ID_Comple`);

--
-- Limitadores para a tabela `login`
--
ALTER TABLE `login`
  ADD CONSTRAINT `fk_login` FOREIGN KEY (`ID_Permi_fk`) REFERENCES `permissao` (`ID_Permi`);

--
-- Limitadores para a tabela `notificacao`
--
ALTER TABLE `notificacao`
  ADD CONSTRAINT `fk_notifi` FOREIGN KEY (`ID_Agend_fk`) REFERENCES `agendamento` (`ID_Agend`);

--
-- Limitadores para a tabela `perfil`
--
ALTER TABLE `perfil`
  ADD CONSTRAINT `fk_perfil` FOREIGN KEY (`ID_Endereco_fk`) REFERENCES `endereco` (`ID_Ende`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
