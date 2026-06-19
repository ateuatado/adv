-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: adv
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Dumping data for table `tribunais_config`
--

LOCK TABLES `tribunais_config` WRITE;
/*!40000 ALTER TABLE `tribunais_config` DISABLE KEYS */;
INSERT INTO `tribunais_config` (`id`, `sigla`, `nome`, `tipo`, `uf`, `api_url`, `api_key`, `api_auth_tipo`, `api_auth_header`, `api_versao`, `ativo`, `sync_automatica`, `intervalo_sync_horas`, `timeout_segundos`, `max_tentativas`, `ultima_sync_em`, `ultima_sync_status`, `ultima_sync_erro`, `total_processos_monitorados`, `observacoes`, `created_at`, `updated_at`) VALUES (1,'TRT2','Tribunal Regional do Trabalho da 2┬¬ Regi├úo (SP)','trt','SP','https://api-publica.datajud.cnj.jus.br/api_publica_trt2/_search','APIKey cDZHYzlZa0JadVREZDJCendQbXY6SkJlTzNjLV9TRENyQk1RdnFKZGRQdw==','apikey','Authorization',NULL,1,1,24,30,3,NULL,'nunca',NULL,0,'API p├║blica CNJ. Chave compartilhada ÔÇö renovar se revogar.','2026-06-10 12:20:53','2026-06-10 12:20:53'),(2,'TRT1','Tribunal Regional do Trabalho da 1┬¬ Regi├úo (RJ)','trt','RJ','https://api-publica.datajud.cnj.jus.br/api_publica_trt1/_search',NULL,'apikey','Authorization',NULL,0,0,24,30,3,NULL,'nunca',NULL,0,'Cadastrar api_key para ativar.','2026-06-10 12:20:53','2026-06-10 12:20:53'),(3,'TST','Tribunal Superior do Trabalho','tst',NULL,'https://api-publica.datajud.cnj.jus.br/api_publica_tst/_search',NULL,'apikey','Authorization',NULL,0,0,24,30,3,NULL,'nunca',NULL,0,'Cadastrar api_key para ativar.','2026-06-10 12:20:53','2026-06-10 12:20:53'),(4,'TJSP','Tribunal de Justi├ºa de S├úo Paulo','tj','SP','https://api-publica.datajud.cnj.jus.br/api_publica_tjsp/_search',NULL,'apikey','Authorization',NULL,0,0,24,30,3,NULL,'nunca',NULL,0,'Cadastrar api_key para ativar.','2026-06-10 12:20:53','2026-06-10 12:20:53'),(5,'STJ','Superior Tribunal de Justi├ºa','stj',NULL,'https://api-publica.datajud.cnj.jus.br/api_publica_stj/_search',NULL,'apikey','Authorization',NULL,0,0,24,30,3,NULL,'nunca',NULL,0,'Cadastrar api_key para ativar.','2026-06-10 12:20:53','2026-06-10 12:20:53');
/*!40000 ALTER TABLE `tribunais_config` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` (`id`, `matricula`, `nome`, `email`, `senha`, `perfil`, `ativo`, `ultimo_acesso`, `created_at`, `updated_at`) VALUES (1,'89056582','Administrador','admin@adv.test','$2y$10$recgX6R1EHKEfgDry7l/pOSpEKohYp5O/XXVZF/xvOepC2nBZnaD2','admin',1,'2026-06-10 15:44:44','2026-06-10 11:49:29','2026-06-10 15:44:44');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-10 16:28:35
