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
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `assuntos_processo`
--

DROP TABLE IF EXISTS `assuntos_processo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `assuntos_processo` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `processo_id` int(11) unsigned NOT NULL,
  `codigo_cnj` int(10) NOT NULL COMMENT 'C├│digo da tabela de assuntos CNJ',
  `nome` varchar(200) NOT NULL COMMENT 'Ex: Horas Extras, FGTS, Indeniza├º├úo por Dano Moral',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `processo_id` (`processo_id`),
  KEY `codigo_cnj` (`codigo_cnj`),
  CONSTRAINT `assuntos_processo_processo_id_foreign` FOREIGN KEY (`processo_id`) REFERENCES `processos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `clientes`
--

DROP TABLE IF EXISTS `clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clientes` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(200) NOT NULL,
  `tipo` enum('pf','pj') NOT NULL DEFAULT 'pf' COMMENT 'Pessoa F├¡sica ou Jur├¡dica',
  `cpf_cnpj` varchar(20) DEFAULT NULL,
  `rg` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `telefone2` varchar(20) DEFAULT NULL,
  `cep` varchar(10) DEFAULT NULL,
  `logradouro` varchar(200) DEFAULT NULL,
  `numero` varchar(20) DEFAULT NULL,
  `complemento` varchar(100) DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `uf` char(2) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cpf_cnpj` (`cpf_cnpj`),
  KEY `nome` (`nome`),
  KEY `ativo` (`ativo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cnj_sync_log`
--

DROP TABLE IF EXISTS `cnj_sync_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cnj_sync_log` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `processo_id` int(11) unsigned DEFAULT NULL COMMENT 'NULL = sync global/batch',
  `numero_cnj` varchar(25) DEFAULT NULL COMMENT 'N├║mero consultado (para rastrear mesmo sem processo_id)',
  `status` enum('sucesso','erro','sem_novidade','nao_encontrado') NOT NULL,
  `http_status` smallint(5) DEFAULT NULL COMMENT 'HTTP status code da resposta da API',
  `movimentos_novos` smallint(5) NOT NULL DEFAULT 0 COMMENT 'Quantos novos movimentos foram inseridos',
  `erro_mensagem` text DEFAULT NULL COMMENT 'Mensagem de erro se status=erro',
  `origem` enum('manual','job_diario','cadastro') NOT NULL DEFAULT 'manual' COMMENT 'Como foi disparada a sync',
  `usuario_id` int(11) unsigned DEFAULT NULL COMMENT 'Quem disparou (NULL = job autom├ítico)',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cnj_sync_log_usuario_id_foreign` (`usuario_id`),
  KEY `processo_id` (`processo_id`),
  KEY `numero_cnj` (`numero_cnj`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `cnj_sync_log_processo_id_foreign` FOREIGN KEY (`processo_id`) REFERENCES `processos` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `cnj_sync_log_usuario_id_foreign` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `movimentacoes`
--

DROP TABLE IF EXISTS `movimentacoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `movimentacoes` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `processo_id` int(11) unsigned NOT NULL,
  `codigo_cnj` int(10) NOT NULL COMMENT 'C├│digo da tabela de movimentos TPU/CNJ',
  `nome` varchar(300) NOT NULL COMMENT 'Ex: Senten├ºa, Audi├¬ncia designada, Mero expediente',
  `data_hora_cnj` datetime NOT NULL COMMENT 'dataHora do movimento na API',
  `orgao_nome` varchar(200) DEFAULT NULL COMMENT 'orgaoJulgador.nome do movimento',
  `complementos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'complementosTabelados da API (array JSON)' CHECK (json_valid(`complementos`)),
  `lida` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=nova/n├úo lida, 1=advogado j├í visualizou',
  `alerta_gerado` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=sem alerta, 1=notifica├º├úo j├í disparada',
  `observacao_interna` text DEFAULT NULL COMMENT 'Anota├º├úo do advogado sobre este andamento',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_movimento` (`processo_id`,`codigo_cnj`,`data_hora_cnj`),
  KEY `processo_id` (`processo_id`),
  KEY `codigo_cnj` (`codigo_cnj`),
  KEY `data_hora_cnj` (`data_hora_cnj`),
  KEY `lida` (`lida`),
  KEY `alerta_gerado` (`alerta_gerado`),
  CONSTRAINT `movimentacoes_processo_id_foreign` FOREIGN KEY (`processo_id`) REFERENCES `processos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `prazos`
--

DROP TABLE IF EXISTS `prazos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prazos` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `processo_id` int(11) unsigned NOT NULL,
  `advogado_id` int(11) unsigned DEFAULT NULL COMMENT 'FK ÔåÆ usuarios.id (respons├ível pelo prazo)',
  `movimentacao_id` int(11) unsigned DEFAULT NULL COMMENT 'Se gerado a partir de uma movimenta├º├úo CNJ',
  `tipo` enum('contestacao','recurso','apelacao','audiencia','manifestacao','pericia','prazo_fatal','diligencia','outros') NOT NULL DEFAULT 'outros',
  `descricao` varchar(300) NOT NULL COMMENT 'Descri├º├úo livre do prazo',
  `data_inicio` date DEFAULT NULL COMMENT 'Quando come├ºa a contar o prazo',
  `data_limite` date NOT NULL COMMENT 'Data fatal de vencimento',
  `dias_uteis` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=prazo em dias ├║teis, 0=dias corridos',
  `cumprido` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=prazo j├í cumprido pelo advogado',
  `data_cumprimento` datetime DEFAULT NULL,
  `alerta_dias` tinyint(3) NOT NULL DEFAULT 3 COMMENT 'Alertar X dias antes do vencimento',
  `prioridade` enum('baixa','normal','alta','urgente') NOT NULL DEFAULT 'normal',
  `observacoes` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `processo_id` (`processo_id`),
  KEY `advogado_id` (`advogado_id`),
  KEY `movimentacao_id` (`movimentacao_id`),
  KEY `data_limite` (`data_limite`),
  KEY `cumprido` (`cumprido`),
  KEY `prioridade` (`prioridade`),
  CONSTRAINT `prazos_advogado_id_foreign` FOREIGN KEY (`advogado_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `prazos_movimentacao_id_foreign` FOREIGN KEY (`movimentacao_id`) REFERENCES `movimentacoes` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `prazos_processo_id_foreign` FOREIGN KEY (`processo_id`) REFERENCES `processos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `processos`
--

DROP TABLE IF EXISTS `processos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `processos` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `numero_cnj` varchar(25) NOT NULL COMMENT 'N├║mero CNJ sem formata├º├úo. Ex: 10003252620255020381',
  `cnj_tribunal` varchar(20) DEFAULT NULL COMMENT 'Ex: TRT2, TJSP',
  `cnj_grau` varchar(5) DEFAULT NULL COMMENT 'G1=1┬¬ inst├óncia, G2=2┬¬ inst├óncia',
  `cnj_classe_cod` int(6) DEFAULT NULL,
  `cnj_classe_nome` varchar(200) DEFAULT NULL COMMENT 'Ex: A├º├úo Trabalhista - Rito Ordin├írio',
  `cnj_orgao_cod` int(10) DEFAULT NULL,
  `cnj_orgao_nome` varchar(200) DEFAULT NULL COMMENT 'Ex: 1┬¬ Vara do Trabalho de Osasco',
  `cnj_municipio_ibge` int(10) DEFAULT NULL,
  `cnj_sistema` varchar(50) DEFAULT NULL COMMENT 'Ex: PJe',
  `cnj_formato` varchar(50) DEFAULT NULL COMMENT 'Eletr├┤nico ou F├¡sico',
  `cnj_nivel_sigilo` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=p├║blico, 1-5=sigiloso',
  `cnj_data_ajuizamento` datetime DEFAULT NULL,
  `cnj_ultima_atualizacao` datetime DEFAULT NULL COMMENT 'dataHoraUltimaAtualizacao da API',
  `cliente_id` int(11) unsigned DEFAULT NULL COMMENT 'FK ÔåÆ clientes.id (parte que representamos)',
  `advogado_id` int(11) unsigned DEFAULT NULL COMMENT 'FK ÔåÆ usuarios.id (advogado respons├ível)',
  `parte_contraria` varchar(200) DEFAULT NULL COMMENT 'Nome da parte adversa (API n├úo fornece)',
  `polo_cliente` enum('ativo','passivo') NOT NULL DEFAULT 'ativo',
  `fase` enum('conhecimento','recursal','execucao','arquivado') NOT NULL DEFAULT 'conhecimento',
  `valor_causa` decimal(15,2) DEFAULT NULL,
  `status` enum('ativo','suspenso','encerrado','arquivado') NOT NULL DEFAULT 'ativo',
  `observacoes` text DEFAULT NULL COMMENT 'Notas internas do advogado',
  `materia_interna` varchar(500) DEFAULT NULL,
  `ius_numero` varchar(30) DEFAULT NULL,
  `sei_numero` varchar(40) DEFAULT NULL,
  `vara_comarca` varchar(200) DEFAULT NULL,
  `complexidade` varchar(50) DEFAULT NULL,
  `cpf_parte_adversa` varchar(20) DEFAULT NULL,
  `matricula_parte` varchar(30) DEFAULT NULL,
  `funcao_parte` varchar(100) DEFAULT NULL,
  `cnpj_contratada` varchar(20) DEFAULT NULL,
  `origem_planilha` tinyint(1) NOT NULL DEFAULT 0,
  `ultima_sync` datetime DEFAULT NULL COMMENT 'Quando foi a ├║ltima consulta ├á API CNJ',
  `sync_ativa` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0=n├úo monitora mais este processo',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero_cnj` (`numero_cnj`),
  KEY `cliente_id` (`cliente_id`),
  KEY `advogado_id` (`advogado_id`),
  KEY `status` (`status`),
  KEY `fase` (`fase`),
  KEY `cnj_tribunal` (`cnj_tribunal`),
  KEY `sync_ativa` (`sync_ativa`),
  CONSTRAINT `processos_advogado_id_foreign` FOREIGN KEY (`advogado_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `processos_cliente_id_foreign` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=19846 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tribunais_config`
--

DROP TABLE IF EXISTS `tribunais_config`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tribunais_config` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `sigla` varchar(20) NOT NULL COMMENT 'Ex: TRT2, TJSP, STJ, TST',
  `nome` varchar(200) NOT NULL COMMENT 'Ex: Tribunal Regional do Trabalho da 2┬¬ Regi├úo',
  `tipo` enum('trt','tj','tst','stj','stf','tre','trf','outros') NOT NULL DEFAULT 'trt' COMMENT 'Ramo da justi├ºa',
  `uf` char(2) DEFAULT NULL COMMENT 'UF de atua├º├úo. NULL = nacional',
  `api_url` varchar(500) NOT NULL COMMENT 'Endpoint completo. Ex: https://api-publica.datajud.cnj.jus.br/api_publica_trt2/_search',
  `api_key` text DEFAULT NULL COMMENT 'Chave de autentica├º├úo. Armazenada criptografada.',
  `api_auth_tipo` enum('apikey','bearer','basic','nenhuma') NOT NULL DEFAULT 'apikey' COMMENT 'Tipo de autentica├º├úo usada no header',
  `api_auth_header` varchar(100) NOT NULL DEFAULT 'Authorization' COMMENT 'Nome do header de autentica├º├úo',
  `api_versao` varchar(20) DEFAULT NULL COMMENT 'Vers├úo da API, se aplic├ível',
  `ativo` tinyint(1) NOT NULL DEFAULT 1 COMMENT '0 = desabilitado temporariamente',
  `sync_automatica` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = entra no job di├írio de sync',
  `intervalo_sync_horas` tinyint(3) NOT NULL DEFAULT 24 COMMENT 'A cada quantas horas o job deve rodar para este tribunal',
  `timeout_segundos` tinyint(3) NOT NULL DEFAULT 30 COMMENT 'Timeout da requisi├º├úo HTTP em segundos',
  `max_tentativas` tinyint(1) NOT NULL DEFAULT 3 COMMENT 'Quantas vezes tenta em caso de falha',
  `ultima_sync_em` datetime DEFAULT NULL COMMENT 'Quando foi a ├║ltima sincroniza├º├úo bem-sucedida',
  `ultima_sync_status` enum('sucesso','erro','nunca') NOT NULL DEFAULT 'nunca',
  `ultima_sync_erro` text DEFAULT NULL COMMENT 'Mensagem do ├║ltimo erro, se houver',
  `total_processos_monitorados` int(11) NOT NULL DEFAULT 0 COMMENT 'Qtd de processos ativos vinculados a este tribunal',
  `observacoes` text DEFAULT NULL COMMENT 'Notas do admin (ex: renovar chave em 01/2027)',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sigla` (`sigla`),
  KEY `tipo` (`tipo`),
  KEY `ativo` (`ativo`),
  KEY `sync_automatica` (`sync_automatica`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuarios` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `matricula` varchar(20) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `perfil` enum('admin','gestor','advogado','visualizador') NOT NULL DEFAULT 'visualizador',
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  `ultimo_acesso` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `matricula` (`matricula`),
  UNIQUE KEY `email` (`email`),
  KEY `perfil` (`perfil`),
  KEY `ativo` (`ativo`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping routines for database 'adv'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-19 15:42:32
