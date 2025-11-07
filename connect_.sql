-- phpMyAdmin SQL Dump
-- version 4.0.4.2
-- http://www.phpmyadmin.net
--
-- Máquina: localhost
-- Data de Criação: 07-Nov-2025 às 17:45
-- Versão do servidor: 5.6.13
-- versão do PHP: 5.4.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Base de Dados: `connect+`
--
CREATE DATABASE IF NOT EXISTS `connect+` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `connect+`;

-- --------------------------------------------------------

--
-- Estrutura da tabela `case`
--

CREATE TABLE IF NOT EXISTS `case` (
  `ID` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `IDClient` int(11) unsigned NOT NULL,
  `Blueprint` varchar(255) NOT NULL,
  `CustomBlueprint` varchar(255) NOT NULL,
  PRIMARY KEY (`ID`),
  KEY `IDClient` (`IDClient`),
  KEY `IDClient_2` (`IDClient`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Extraindo dados da tabela `case`
--

INSERT INTO `case` (`ID`, `IDClient`, `Blueprint`, `CustomBlueprint`) VALUES
(1, 1, 'explantabaixa.jpg', 'excustomplanta.png');

-- --------------------------------------------------------

--
-- Estrutura da tabela `client`
--

CREATE TABLE IF NOT EXISTS `client` (
  `ID` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `Name` varchar(255) NOT NULL,
  `Enterprise` varchar(255) NOT NULL,
  `Role` varchar(255) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Extraindo dados da tabela `client`
--

INSERT INTO `client` (`ID`, `Name`, `Enterprise`, `Role`) VALUES
(1, 'Agatha', 'Connect+', 'Dev');

-- --------------------------------------------------------

--
-- Estrutura da tabela `images`
--

CREATE TABLE IF NOT EXISTS `images` (
  `ID` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `IDPlace` int(11) unsigned NOT NULL,
  `ImgPath` varchar(255) NOT NULL,
  PRIMARY KEY (`ID`),
  KEY `IDPlace` (`IDPlace`),
  KEY `IDPlace_2` (`IDPlace`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Extraindo dados da tabela `images`
--

INSERT INTO `images` (`ID`, `IDPlace`, `ImgPath`) VALUES
(1, 1, 'salaestar.jpg'),
(2, 2, 'cozinha.jpeg'),
(3, 3, 'quarto.jpg');

-- --------------------------------------------------------

--
-- Estrutura da tabela `measures`
--

CREATE TABLE IF NOT EXISTS `measures` (
  `ID` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `IDPlace` int(11) unsigned NOT NULL,
  `Width` decimal(3,2) DEFAULT NULL,
  `Lenght` decimal(3,2) DEFAULT NULL,
  `Area` decimal(3,2) DEFAULT NULL,
  `Height` decimal(3,2) NOT NULL,
  PRIMARY KEY (`ID`),
  KEY `IDPlace` (`IDPlace`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Extraindo dados da tabela `measures`
--

INSERT INTO `measures` (`ID`, `IDPlace`, `Width`, `Lenght`, `Area`, `Height`) VALUES
(1, 1, NULL, NULL, NULL, '2.55'),
(2, 2, NULL, NULL, NULL, '2.75'),
(3, 3, NULL, NULL, NULL, '2.55');

-- --------------------------------------------------------

--
-- Estrutura da tabela `place`
--

CREATE TABLE IF NOT EXISTS `place` (
  `ID` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `IDCase` int(11) unsigned NOT NULL,
  `PinNum` int(11) NOT NULL,
  `Risk` enum('ExtremeHeat','ExtremeCold','Humidity','WaterExposure','ChemicalRisk','Pests','NatureExposure','MagneticInterference','InfrastructureFailures') DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `IDCase` (`IDCase`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Extraindo dados da tabela `place`
--

INSERT INTO `place` (`ID`, `IDCase`, `PinNum`, `Risk`) VALUES
(1, 1, 1, NULL),
(2, 1, 2, 'ExtremeHeat'),
(3, 1, 3, NULL);

--
-- Constraints for dumped tables
--

--
-- Limitadores para a tabela `case`
--
ALTER TABLE `case`
  ADD CONSTRAINT `FK_case_client` FOREIGN KEY (`IDClient`) REFERENCES `client` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `images`
--
ALTER TABLE `images`
  ADD CONSTRAINT `FK_images_place` FOREIGN KEY (`IDPlace`) REFERENCES `place` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `measures`
--
ALTER TABLE `measures`
  ADD CONSTRAINT `FK_measures_place` FOREIGN KEY (`IDPlace`) REFERENCES `place` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Limitadores para a tabela `place`
--
ALTER TABLE `place`
  ADD CONSTRAINT `FK_place_case` FOREIGN KEY (`IDCase`) REFERENCES `case` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
