CREATE DATABASE  IF NOT EXISTS `db_fortnite` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `db_fortnite`;
-- MySQL dump 10.13  Distrib 8.0.40, for Win64 (x86_64)
--
-- Host: localhost    Database: db_fortnite
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `tb_colaborador`
--

DROP TABLE IF EXISTS `tb_colaborador`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tb_colaborador` (
  `id_colaborador` int(11) NOT NULL AUTO_INCREMENT,
  `nm_colaborador` varchar(100) DEFAULT NULL,
  `cd_cpf` char(11) DEFAULT NULL,
  `cd_cnpj` char(14) DEFAULT NULL,
  `ds_tipo_parceria` varchar(45) DEFAULT NULL,
  `dt_inicio` date DEFAULT NULL,
  `dt_fim` date DEFAULT NULL,
  `vl_contrato` decimal(10,2) DEFAULT NULL,
  `nm_pais` varchar(45) DEFAULT NULL,
  `nm_email` varchar(45) DEFAULT NULL,
  `cd_telefone` varchar(20) DEFAULT NULL,
  `nm_categoria` varchar(45) DEFAULT NULL,
  `ds_observacoes` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_colaborador`),
  UNIQUE KEY `ux_colaborador_cpf` (`cd_cpf`),
  KEY `idx_colaborador_nome` (`nm_colaborador`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_colaborador`
--

LOCK TABLES `tb_colaborador` WRITE;
/*!40000 ALTER TABLE `tb_colaborador` DISABLE KEYS */;
INSERT INTO `tb_colaborador` VALUES (1,'Adidas',NULL,'42274696002561','Cosméticos','2024-04-15','2026-04-15',67000000.00,'Brasil','privacidade@adidas.com','1155463700','Sapatos e Skins','Em caso de renovação de contrato, a data de fim da parceria deve ser alterada');
/*!40000 ALTER TABLE `tb_colaborador` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_funcionario`
--

DROP TABLE IF EXISTS `tb_funcionario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tb_funcionario` (
  `id_funcionario` int(11) NOT NULL AUTO_INCREMENT,
  `nm_funcionario` varchar(100) DEFAULT NULL,
  `cd_cpf` char(11) DEFAULT NULL,
  `nm_cargo` varchar(45) DEFAULT NULL,
  `vl_salario` decimal(10,2) DEFAULT NULL,
  `dt_admissao` date DEFAULT NULL,
  `nm_departamento` varchar(45) DEFAULT NULL,
  `nm_email` varchar(100) DEFAULT NULL,
  `cd_telefone` varchar(20) DEFAULT NULL,
  `ic_status` enum('Ativo','Inativo','Férias','Afastado') DEFAULT 'Ativo',
  `nm_turno` varchar(45) DEFAULT NULL,
  `ds_observacoes` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_funcionario`),
  UNIQUE KEY `ux_funcionario_cpf` (`cd_cpf`),
  UNIQUE KEY `ux_funcionario_email` (`nm_email`),
  KEY `idx_funcionario_nome` (`nm_funcionario`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_funcionario`
--

LOCK TABLES `tb_funcionario` WRITE;
/*!40000 ALTER TABLE `tb_funcionario` DISABLE KEYS */;
INSERT INTO `tb_funcionario` VALUES (1,'Alessandro Wingerter','12142158230','Técnico de Suporte',13250.00,'1986-02-19','TI','alessandro12@gmail.com','1388658442','Ativo','Diurno','Bom profissional, mas meio esquentadinho');
/*!40000 ALTER TABLE `tb_funcionario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_player`
--

DROP TABLE IF EXISTS `tb_player`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tb_player` (
  `id_player` int(11) NOT NULL,
  `nm_nick` varchar(100) DEFAULT NULL,
  `nm_email` varchar(100) DEFAULT NULL,
  `senha_hash` varchar(255) DEFAULT NULL,
  `cd_cpf` char(11) DEFAULT NULL,
  `dt_nascimento` date DEFAULT NULL,
  `qt_vbucks` int(10) unsigned DEFAULT NULL,
  `qt_lvl` mediumint(8) unsigned DEFAULT NULL,
  `nm_plataforma` varchar(30) DEFAULT NULL,
  `nm_pais` varchar(60) DEFAULT NULL,
  `nm_player` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_player`),
  UNIQUE KEY `ux_player_email` (`nm_email`),
  UNIQUE KEY `ux_player_nick` (`nm_nick`),
  UNIQUE KEY `ux_player_cpf` (`cd_cpf`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_player`
--

LOCK TABLES `tb_player` WRITE;
/*!40000 ALTER TABLE `tb_player` DISABLE KEYS */;
INSERT INTO `tb_player` VALUES (1,'Gol D. Kino','afirofilis007@gmail.com','08060930@Af','42884525890','2009-06-08',1650,38,'PC','Brasil','Afonso'),(2,'PlayerNovo','teste@teste.com','12345','11122233344','2005-03-07',500,12,'PC','Brasil','Carlos');
/*!40000 ALTER TABLE `tb_player` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tb_vestiario`
--

DROP TABLE IF EXISTS `tb_vestiario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tb_vestiario` (
  `id_item` int(11) NOT NULL AUTO_INCREMENT,
  `nm_item` varchar(45) DEFAULT NULL,
  `nm_raridade` varchar(25) DEFAULT NULL,
  `nm_tipo` varchar(45) DEFAULT NULL,
  `vl_custo_vbucks` int(11) DEFAULT NULL,
  `dt_lancamento` date DEFAULT NULL,
  `cd_colaborador` int(11) DEFAULT NULL,
  `ds_item` varchar(70) DEFAULT NULL,
  `ic_status` varchar(25) DEFAULT NULL,
  `nm_temporada` varchar(45) DEFAULT NULL,
  `nm_autor` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`id_item`),
  KEY `fk_vest_colaborador` (`cd_colaborador`),
  CONSTRAINT `fk_vest_colaborador` FOREIGN KEY (`cd_colaborador`) REFERENCES `tb_colaborador` (`id_colaborador`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tb_vestiario`
--

LOCK TABLES `tb_vestiario` WRITE;
/*!40000 ALTER TABLE `tb_vestiario` DISABLE KEYS */;
INSERT INTO `tb_vestiario` VALUES (3,'Embananado','Épico','Vestiário',1200,'2019-02-28',1,'Amadurece, mudando de cor ao longo do tempo em uma partida.','Indisponível','Capítulo 1 Temporada 8','Donald Mustard');
/*!40000 ALTER TABLE `tb_vestiario` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=``*/ /*!50003 TRIGGER trg_item_lancamento
BEFORE INSERT ON tb_vestiario
FOR EACH ROW
BEGIN
    IF NEW.dt_lancamento = CURDATE() THEN
        SET NEW.ic_status = 'Disponível';
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Dumping events for database 'db_fortnite'
--

--
-- Dumping routines for database 'db_fortnite'
--
/*!50003 DROP PROCEDURE IF EXISTS `sp_registrar_player` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`` PROCEDURE `sp_registrar_player`(
    IN p_id_player INT,
    IN p_nm_nick VARCHAR(100),
    IN p_nm_email VARCHAR(100),
    IN p_senha_hash VARCHAR(255),
    IN p_cd_cpf CHAR(11),
    IN p_dt_nascimento DATE,
    IN p_qt_vbucks INT,
    IN p_qt_lvl MEDIUMINT,
    IN p_nm_plataforma VARCHAR(30),
    IN p_nm_pais VARCHAR(60),
    IN p_nm_player VARCHAR(100)
)
BEGIN
    -- Verifica email existente
    IF EXISTS (
        SELECT 1 FROM tb_player 
        WHERE nm_email COLLATE utf8mb4_unicode_ci = p_nm_email COLLATE utf8mb4_unicode_ci
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Erro: Email já cadastrado.';
    END IF;

    -- Verifica nick existente
    IF EXISTS (
        SELECT 1 FROM tb_player 
        WHERE nm_nick COLLATE utf8mb4_unicode_ci = p_nm_nick COLLATE utf8mb4_unicode_ci
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Erro: Nick já cadastrado.';
    END IF;

    -- Verifica CPF existente
    IF EXISTS (
        SELECT 1 FROM tb_player 
        WHERE cd_cpf COLLATE utf8mb4_unicode_ci = p_cd_cpf COLLATE utf8mb4_unicode_ci
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Erro: CPF já cadastrado.';
    END IF;

    INSERT INTO tb_player (
        id_player, nm_nick, nm_email, senha_hash, cd_cpf, dt_nascimento,
        qt_vbucks, qt_lvl, nm_plataforma, nm_pais, nm_player
    )
    VALUES (
        p_id_player, p_nm_nick, p_nm_email, p_senha_hash, p_cd_cpf, p_dt_nascimento,
        p_qt_vbucks, p_qt_lvl, p_nm_plataforma, p_nm_pais, p_nm_player
    );
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-11-29 22:02:44
