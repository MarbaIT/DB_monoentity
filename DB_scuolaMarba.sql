-- phpMyAdmin SQL Dump
-- version 5.0.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Creato il: Dic 02, 2026 alle 07:40

-- Versione del server: 10.4.14-MariaDB
-- Versione PHP: 7.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `scuola_marba`
--

-- --------------------------------------------------------

--
-- Struttura della tabella `studente`
--

CREATE TABLE `studente` (
  `ids` int(2) NOT NULL,
  `cognome` varchar(20) DEFAULT NULL,
  `nome` varchar(20) DEFAULT NULL,
  `residenza` varchar(20) DEFAULT NULL,
  `data_di_nascita` date DEFAULT NULL,
  `sesso` char(1) DEFAULT NULL,
  `email` varchar(30) DEFAULT NULL,
  `telefono` char(13) DEFAULT NULL,
  `codice_fiscale` char(16) DEFAULT NULL,
  `classe` varchar(10) DEFAULT NULL,
  `indirizzo` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dump dei dati per la tabella `studente`
--

INSERT INTO `studente` (`ids`, `cognome`, `nome`, `residenza`, `data_di_nascita`, `sesso`, `email`, `telefono`, `codice_fiscale`, `classe`, `indirizzo`) VALUES
(1, 'Rossi', 'Matteo', 'Roma', '2012-03-14', 'M', 'matteo.rossi@example.com', '3200000001', 'rssmtt11c14h501x', '2a', 'ITT'),
(2, 'Bianchini', 'Giulia', 'Viterbo', '2010-07-27', 'F', 'giulia.bianchi@example.com', '3200000002', 'bncgli10l67m082x', '3b', 'ITT'),
(3, 'Esposito', 'Luca', 'Sutri', '2011-11-05', 'M', 'luca.esposito@example. com', '3200000003', 'spslcu11s05f839x', '2b', 'ITT'),
(4, 'Romano', 'Sofia', 'Trevignano Romano', '2012-01-19', 'F', 'sofia.romano@example.com', '3200000 004', 'rmnsfo12a59e472x', '1a', 'LES'),
(5, 'Ferri', 'Alessandro', 'Anguillara', '2010-09-08', 'M', 'alessandro.ferri@example.com', '3200000005', 'frrlsn10p08d612x', '3a', 'LES'),
(6, 'Conti', 'Aurora', 'Bassano Romano', '2011-05-22', 'F', 'aurora.conti@example.c  om', '3200000006', 'cntrra11e62g478x', '2c', 'SU'),
(7, 'Moretti', 'Andrea', 'Bassano Romano', '2012-12-11', 'M', 'andrea.moretti@example.com', '3200000007', 'mrtndr12t11f205x', '1b', 'SU'),
(8, 'Ricci', 'Martina', 'Nepi', '2011-02-03', 'F', 'martina.ricci@example.c om', '3200000008', 'rccmtn11b43a944', '2a', 'Linguistico'),
(9, 'De angelis', 'Federico', 'Viterbo', '2010-06-30', 'M', 'federico.deangelis@example.com', '3200000009', 'dnglfr10h30l219x', '3c', 'ITT'),
(10, 'Mariani ', 'Chiara', 'Bassano Romano', '2012-10-16', 'F', 'chiara.marini@example.com', '3200000010', 'mrnchr12r56i726x', '1a', 'SU'),
(11, 'Livi', 'Cristian', 'Acquapendente', '2008-10-13', 'F', 'livicri@gmail.com', '3345678600', 'lvdcrt07L23h501b', '5B', 'ITT'),
(12, 'Bove', 'Luca', 'Bracciano', '1998-01-24', 'M', 'luca.bove@gmail.com', '3306200198', 'bvolca98a24g082h', '5B', 'ITT');

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `studente`
--
ALTER TABLE `studente`
  ADD PRIMARY KEY (`ids`);

--
-- AUTO_INCREMENT per le tabelle scaricate
--

--
-- AUTO_INCREMENT per la tabella `studente`
--
ALTER TABLE `studente`
  MODIFY `ids` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
