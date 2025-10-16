
CREATE TABLE IF NOT EXISTS `auditorias` (
  `au_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `au_data` datetime NOT NULL,
  `au_local` varchar(50) NOT NULL,
  `usu_id` int(10) unsigned NOT NULL,
  `au_text` text,
  `usua_nome` varchar(80) DEFAULT NULL,
  PRIMARY KEY (`au_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=23 ;

CREATE TABLE IF NOT EXISTS `coletas` (
  `col_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `col_img` text NOT NULL,
  `col_nome` varchar(255) NOT NULL,
  `col_data_cad` datetime NOT NULL,
  `usu_id` int(10) unsigned DEFAULT NULL,
  `pes_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`col_id`),
  KEY `FK_coletas_1` (`pes_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=25 ;

CREATE TABLE IF NOT EXISTS `concursos` (
  `con_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `con_nome` varchar(255) DEFAULT NULL,
  `con_ano` int(4) unsigned NOT NULL,
  `con_data_cad` datetime NOT NULL,
  `est_isn` int(11) unsigned NOT NULL,
  `loc_isn` int(11) unsigned DEFAULT NULL,
  PRIMARY KEY (`con_id`) USING BTREE
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

CREATE TABLE IF NOT EXISTS `concurso_usuario` (
  `cosu_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `usu_id` int(10) unsigned NOT NULL,
  `con_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`cosu_id`),
  KEY `FK_concurso_usuario_1` (`usu_id`),
  KEY `FK_concurso_usuario_2` (`con_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

CREATE TABLE IF NOT EXISTS `grupos` (
  `gru_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `con_id` int(10) unsigned NOT NULL,
  `gru_nome` varchar(80) NOT NULL,
  `gru_data_cad` datetime NOT NULL,
  PRIMARY KEY (`gru_id`),
  KEY `FK_grupos_1` (`con_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

CREATE TABLE IF NOT EXISTS `locais` (
  `loca_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `loca_end` varchar(255) NOT NULL,
  `est_isn` int(11) unsigned NOT NULL,
  `loc_isn` int(11) unsigned NOT NULL,
  `bai_isn` int(11) unsigned NOT NULL,
  `loca_ini` int(4) unsigned NOT NULL,
  `loca_fim` int(4) unsigned NOT NULL,
  `loca_nome` varchar(80) DEFAULT NULL,
  `loca_tipo` tinyint(1) unsigned DEFAULT '1' COMMENT '1=residencia 2=trabalho 3=estudos',
  `pes_id` int(10) unsigned NOT NULL,
  `usu_id` int(10) unsigned NOT NULL,
  `loca_data_cad` datetime NOT NULL,
  PRIMARY KEY (`loca_id`) USING BTREE,
  KEY `FK_locais_3` (`pes_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

CREATE TABLE IF NOT EXISTS `perguntas` (
  `per_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `per_pergunta` text NOT NULL,
  `per_opcoes` tinyint(1) unsigned DEFAULT '0' COMMENT '0=sem opcoes 1=opcoes',
  `per_quant_resp` tinyint(2) unsigned DEFAULT '3',
  `con_id` int(10) unsigned NOT NULL,
  `loca_tipo` tinyint(1) unsigned DEFAULT '1' COMMENT '1=residencia 2=trabalho 3=estudos',
  PRIMARY KEY (`per_id`) USING BTREE,
  KEY `FK_perguntas_1` (`con_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=10 ;


CREATE TABLE IF NOT EXISTS `perguntas_opcoes` (
  `pero_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `per_id` int(10) unsigned NOT NULL,
  `pero_op` varchar(255) NOT NULL,
  PRIMARY KEY (`pero_id`),
  KEY `FK_perguntas_opcoes_1` (`per_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=17 ;


CREATE TABLE IF NOT EXISTS `pessoas` (
  `pes_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pes_nome` varchar(80) NOT NULL,
  `pes_cpf` varchar(20) NOT NULL,
  `pes_mae` varchar(80) NOT NULL,
  `pes_pai` varchar(80) DEFAULT NULL,
  `pes_data_cad` datetime NOT NULL,
  `est_isn` int(11) unsigned DEFAULT NULL,
  `loc_isn` int(11) unsigned DEFAULT NULL,
  `gru_id` int(10) unsigned DEFAULT NULL,
  `pes_nasc` date DEFAULT NULL,
  `pes_envelope` varchar(45) DEFAULT NULL,
  `pes_matricula` varchar(45) DEFAULT NULL,
  `usu_id` int(10) unsigned DEFAULT NULL,
  `con_id` int(10) unsigned NOT NULL,
  `pes_rela` text,
  `pes_foto` text,
  `usu_id_ocupa` int(10) unsigned DEFAULT NULL,
  `pes_rela_final` tinyint(1) unsigned DEFAULT '0' COMMENT '0 = nao 1 = sim',
  PRIMARY KEY (`pes_id`),
  KEY `FK_pessoas_1` (`gru_id`),
  KEY `FK_pessoas_2` (`con_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=22 ;


CREATE TABLE IF NOT EXISTS `respostas` (
  `resp_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `pes_id` int(10) unsigned NOT NULL,
  `per_id` int(10) unsigned NOT NULL,
  `resp_resp` text,
  `resp_ordem` tinyint(2) unsigned DEFAULT '1',
  `pero_id` int(10) unsigned DEFAULT NULL COMMENT 'caso seja escolhida uma opcao',
  `loca_id` int(10) unsigned NOT NULL,
  `usu_id` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`resp_id`),
  KEY `FK_respostas_1` (`pes_id`),
  KEY `FK_respostas_2` (`per_id`),
  KEY `FK_respostas_3` (`loca_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=73 ;


CREATE TABLE IF NOT EXISTS `tab_bai` (
  `BAI_ISN` int(11) NOT NULL,
  `LOC_ISN` int(11) NOT NULL,
  `BAI_NOM_ABR` char(30) COLLATE latin1_general_ci NOT NULL,
  `BAI_NOM_EXT` char(60) COLLATE latin1_general_ci NOT NULL,
  PRIMARY KEY (`BAI_ISN`),
  KEY `FK_tab_bai_1` (`LOC_ISN`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci ROW_FORMAT=FIXED;


CREATE TABLE IF NOT EXISTS `tab_est` (
  `EST_ISN` int(11) NOT NULL,
  `EST_SIG` char(2) COLLATE latin1_general_ci NOT NULL,
  `EST_NOM` char(64) COLLATE latin1_general_ci NOT NULL,
  PRIMARY KEY (`EST_ISN`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci ROW_FORMAT=FIXED;


CREATE TABLE IF NOT EXISTS `tab_loc` (
  `LOC_ISN` int(11) NOT NULL,
  `EST_ISN` int(11) NOT NULL,
  `LOC_NOM` char(64) COLLATE latin1_general_ci NOT NULL,
  `LOC_NUM_CEP` int(11) NOT NULL,
  `LOC_TIP_CEP` smallint(6) NOT NULL,
  PRIMARY KEY (`LOC_ISN`),
  KEY `FK_tab_loc_1` (`EST_ISN`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci ROW_FORMAT=FIXED;


CREATE TABLE IF NOT EXISTS `usuarios` (
  `usu_id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `usu_nome` varchar(80) NOT NULL,
  `usu_login` varchar(45) NOT NULL,
  `usu_senha` text NOT NULL,
  `usu_nivel` tinyint(1) unsigned DEFAULT '0',
  `usu_cargo` varchar(45) DEFAULT NULL,
  `usu_mat` varchar(45) DEFAULT NULL,
  `usu_token` text,
  PRIMARY KEY (`usu_id`),
  KEY `Index_2` (`usu_nome`) USING BTREE
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

ALTER TABLE `coletas`
  ADD CONSTRAINT `FK_coletas_1` FOREIGN KEY (`pes_id`) REFERENCES `pessoas` (`pes_id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `concurso_usuario`
  ADD CONSTRAINT `FK_concurso_usuario_1` FOREIGN KEY (`usu_id`) REFERENCES `usuarios` (`usu_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_concurso_usuario_2` FOREIGN KEY (`con_id`) REFERENCES `concursos` (`con_id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `grupos`
  ADD CONSTRAINT `FK_grupos_1` FOREIGN KEY (`con_id`) REFERENCES `concursos` (`con_id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `locais`
  ADD CONSTRAINT `FK_locais_3` FOREIGN KEY (`pes_id`) REFERENCES `pessoas` (`pes_id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `perguntas`
  ADD CONSTRAINT `FK_perguntas_1` FOREIGN KEY (`con_id`) REFERENCES `concursos` (`con_id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `perguntas_opcoes`
  ADD CONSTRAINT `FK_perguntas_opcoes_1` FOREIGN KEY (`per_id`) REFERENCES `perguntas` (`per_id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `pessoas`
  ADD CONSTRAINT `FK_pessoas_1` FOREIGN KEY (`gru_id`) REFERENCES `grupos` (`gru_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_pessoas_2` FOREIGN KEY (`con_id`) REFERENCES `concursos` (`con_id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `respostas`
  ADD CONSTRAINT `FK_respostas_1` FOREIGN KEY (`pes_id`) REFERENCES `pessoas` (`pes_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_respostas_2` FOREIGN KEY (`per_id`) REFERENCES `perguntas` (`per_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_respostas_3` FOREIGN KEY (`loca_id`) REFERENCES `locais` (`loca_id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `tab_bai`
  ADD CONSTRAINT `FK_tab_bai_1` FOREIGN KEY (`LOC_ISN`) REFERENCES `tab_loc` (`LOC_ISN`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `tab_loc`
  ADD CONSTRAINT `FK_tab_loc_1` FOREIGN KEY (`EST_ISN`) REFERENCES `tab_est` (`EST_ISN`) ON DELETE CASCADE ON UPDATE CASCADE;
