-- Backup inicial para el laboratorio WordPress PUCP Clone.
-- Importar con: docker exec -i wordpress_db mysql -u wordpress -pwordpress wordpress < backup-pucp.sql

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

DROP TABLE IF EXISTS `wp_commentmeta`;
DROP TABLE IF EXISTS `wp_comments`;
DROP TABLE IF EXISTS `wp_links`;
DROP TABLE IF EXISTS `wp_options`;
DROP TABLE IF EXISTS `wp_postmeta`;
DROP TABLE IF EXISTS `wp_posts`;
DROP TABLE IF EXISTS `wp_term_relationships`;
DROP TABLE IF EXISTS `wp_term_taxonomy`;
DROP TABLE IF EXISTS `wp_termmeta`;
DROP TABLE IF EXISTS `wp_terms`;
DROP TABLE IF EXISTS `wp_usermeta`;
DROP TABLE IF EXISTS `wp_users`;

CREATE TABLE `wp_commentmeta` (
  `meta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `comment_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL,
  PRIMARY KEY (`meta_id`),
  KEY `comment_id` (`comment_id`),
  KEY `meta_key` (`meta_key`(191))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wp_comments` (
  `comment_ID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `comment_post_ID` bigint(20) unsigned NOT NULL DEFAULT 0,
  `comment_author` tinytext NOT NULL,
  `comment_author_email` varchar(100) NOT NULL DEFAULT '',
  `comment_author_url` varchar(200) NOT NULL DEFAULT '',
  `comment_author_IP` varchar(100) NOT NULL DEFAULT '',
  `comment_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `comment_date_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `comment_content` text NOT NULL,
  `comment_karma` int(11) NOT NULL DEFAULT 0,
  `comment_approved` varchar(20) NOT NULL DEFAULT '1',
  `comment_agent` varchar(255) NOT NULL DEFAULT '',
  `comment_type` varchar(20) NOT NULL DEFAULT 'comment',
  `comment_parent` bigint(20) unsigned NOT NULL DEFAULT 0,
  `user_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`comment_ID`),
  KEY `comment_post_ID` (`comment_post_ID`),
  KEY `comment_approved_date_gmt` (`comment_approved`,`comment_date_gmt`),
  KEY `comment_date_gmt` (`comment_date_gmt`),
  KEY `comment_parent` (`comment_parent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wp_links` (
  `link_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `link_url` varchar(255) NOT NULL DEFAULT '',
  `link_name` varchar(255) NOT NULL DEFAULT '',
  `link_image` varchar(255) NOT NULL DEFAULT '',
  `link_target` varchar(25) NOT NULL DEFAULT '',
  `link_description` varchar(255) NOT NULL DEFAULT '',
  `link_visible` varchar(20) NOT NULL DEFAULT 'Y',
  `link_owner` bigint(20) unsigned NOT NULL DEFAULT 1,
  `link_rating` int(11) NOT NULL DEFAULT 0,
  `link_updated` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `link_rel` varchar(255) NOT NULL DEFAULT '',
  `link_notes` mediumtext NOT NULL,
  `link_rss` varchar(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`link_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wp_options` (
  `option_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `option_name` varchar(191) NOT NULL DEFAULT '',
  `option_value` longtext NOT NULL,
  `autoload` varchar(20) NOT NULL DEFAULT 'yes',
  PRIMARY KEY (`option_id`),
  UNIQUE KEY `option_name` (`option_name`),
  KEY `autoload` (`autoload`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wp_postmeta` (
  `meta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL,
  PRIMARY KEY (`meta_id`),
  KEY `post_id` (`post_id`),
  KEY `meta_key` (`meta_key`(191))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wp_posts` (
  `ID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `post_author` bigint(20) unsigned NOT NULL DEFAULT 0,
  `post_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_date_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_content` longtext NOT NULL,
  `post_title` text NOT NULL,
  `post_excerpt` text NOT NULL,
  `post_status` varchar(20) NOT NULL DEFAULT 'publish',
  `comment_status` varchar(20) NOT NULL DEFAULT 'open',
  `ping_status` varchar(20) NOT NULL DEFAULT 'open',
  `post_password` varchar(255) NOT NULL DEFAULT '',
  `post_name` varchar(200) NOT NULL DEFAULT '',
  `to_ping` text NOT NULL,
  `pinged` text NOT NULL,
  `post_modified` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_modified_gmt` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_content_filtered` longtext NOT NULL,
  `post_parent` bigint(20) unsigned NOT NULL DEFAULT 0,
  `guid` varchar(255) NOT NULL DEFAULT '',
  `menu_order` int(11) NOT NULL DEFAULT 0,
  `post_type` varchar(20) NOT NULL DEFAULT 'post',
  `post_mime_type` varchar(100) NOT NULL DEFAULT '',
  `comment_count` bigint(20) NOT NULL DEFAULT 0,
  PRIMARY KEY (`ID`),
  KEY `post_name` (`post_name`(191)),
  KEY `type_status_date` (`post_type`,`post_status`,`post_date`,`ID`),
  KEY `post_parent` (`post_parent`),
  KEY `post_author` (`post_author`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wp_terms` (
  `term_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL DEFAULT '',
  `slug` varchar(200) NOT NULL DEFAULT '',
  `term_group` bigint(10) NOT NULL DEFAULT 0,
  PRIMARY KEY (`term_id`),
  KEY `slug` (`slug`(191)),
  KEY `name` (`name`(191))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wp_term_taxonomy` (
  `term_taxonomy_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `term_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `taxonomy` varchar(32) NOT NULL DEFAULT '',
  `description` longtext NOT NULL,
  `parent` bigint(20) unsigned NOT NULL DEFAULT 0,
  `count` bigint(20) NOT NULL DEFAULT 0,
  PRIMARY KEY (`term_taxonomy_id`),
  UNIQUE KEY `term_id_taxonomy` (`term_id`,`taxonomy`),
  KEY `taxonomy` (`taxonomy`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wp_term_relationships` (
  `object_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `term_taxonomy_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `term_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`object_id`,`term_taxonomy_id`),
  KEY `term_taxonomy_id` (`term_taxonomy_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wp_termmeta` (
  `meta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `term_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL,
  PRIMARY KEY (`meta_id`),
  KEY `term_id` (`term_id`),
  KEY `meta_key` (`meta_key`(191))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wp_users` (
  `ID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_login` varchar(60) NOT NULL DEFAULT '',
  `user_pass` varchar(255) NOT NULL DEFAULT '',
  `user_nicename` varchar(50) NOT NULL DEFAULT '',
  `user_email` varchar(100) NOT NULL DEFAULT '',
  `user_url` varchar(100) NOT NULL DEFAULT '',
  `user_registered` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `user_activation_key` varchar(255) NOT NULL DEFAULT '',
  `user_status` int(11) NOT NULL DEFAULT 0,
  `display_name` varchar(250) NOT NULL DEFAULT '',
  PRIMARY KEY (`ID`),
  KEY `user_login_key` (`user_login`),
  KEY `user_nicename` (`user_nicename`),
  KEY `user_email` (`user_email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `wp_usermeta` (
  `umeta_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL DEFAULT 0,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_value` longtext DEFAULT NULL,
  PRIMARY KEY (`umeta_id`),
  KEY `user_id` (`user_id`),
  KEY `meta_key` (`meta_key`(191))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `wp_options` (`option_id`, `option_name`, `option_value`, `autoload`) VALUES
(1,'siteurl','http://localhost:8085','yes'),
(2,'home','http://localhost:8085','yes'),
(3,'blogname','PUCP Clone','yes'),
(4,'blogdescription','Replica academica de la Pontificia Universidad Catolica del Peru','yes'),
(5,'users_can_register','0','yes'),
(6,'admin_email','admin@pucp-clone.local','yes'),
(7,'start_of_week','1','yes'),
(8,'use_balanceTags','0','yes'),
(9,'use_smilies','1','yes'),
(10,'require_name_email','1','yes'),
(11,'comments_notify','1','yes'),
(12,'posts_per_rss','10','yes'),
(13,'rss_use_excerpt','0','yes'),
(14,'mailserver_url','mail.example.com','yes'),
(15,'mailserver_login','login@example.com','yes'),
(16,'mailserver_pass','password','yes'),
(17,'mailserver_port','110','yes'),
(18,'default_category','1','yes'),
(19,'default_comment_status','open','yes'),
(20,'default_ping_status','open','yes'),
(21,'default_pingback_flag','1','yes'),
(22,'posts_per_page','10','yes'),
(23,'date_format','j F, Y','yes'),
(24,'time_format','g:i a','yes'),
(25,'links_updated_date_format','j F, Y g:i a','yes'),
(26,'comment_moderation','0','yes'),
(27,'moderation_notify','1','yes'),
(28,'permalink_structure','/%postname%/','yes'),
(29,'rewrite_rules','','yes'),
(30,'template','pucp-clone','yes'),
(31,'stylesheet','pucp-clone','yes'),
(32,'current_theme','PUCP Clone','yes'),
(33,'active_plugins','a:1:{i:0;s:39:"pucp-campus-tools/pucp-campus-tools.php";}','yes'),
(34,'show_on_front','posts','yes'),
(35,'WPLANG','es_ES','yes'),
(36,'timezone_string','America/Lima','yes'),
(37,'pucp_fundada','1917','yes'),
(38,'pucp_ranking_peru','#1','yes'),
(39,'pucp_ranking_peru_desc','segun el ranking QS Mundial 2026','yes'),
(40,'pucp_ranking_latam','#11','yes'),
(41,'pucp_ranking_latam_desc','segun el ranking QS Mundial 2026','yes'),
(42,'pucp_estudiantes','31,516','yes'),
(43,'pucp_estudiantes_periodo','al 2025-2','yes'),
(44,'pucp_carreras','66','yes'),
(45,'pucp_posgrado','175','yes'),
(46,'pucp_investigadores','535','yes');

INSERT INTO `wp_users` (`ID`, `user_login`, `user_pass`, `user_nicename`, `user_email`, `user_url`, `user_registered`, `user_activation_key`, `user_status`, `display_name`) VALUES
(1,'admin','21232f297a57a5a743894a0e4a801fc3','admin','admin@pucp-clone.local','http://localhost:8085','2026-05-27 20:30:00','',0,'Administrador');

INSERT INTO `wp_usermeta` (`umeta_id`, `user_id`, `meta_key`, `meta_value`) VALUES
(1,1,'nickname','admin'),
(2,1,'first_name','Administrador'),
(3,1,'last_name','PUCP Clone'),
(4,1,'description','Cuenta administradora del laboratorio.'),
(5,1,'rich_editing','true'),
(6,1,'syntax_highlighting','true'),
(7,1,'comment_shortcuts','false'),
(8,1,'admin_color','fresh'),
(9,1,'use_ssl','0'),
(10,1,'show_admin_bar_front','true'),
(11,1,'locale',''),
(12,1,'wp_capabilities','a:17:{s:13:"administrator";b:1;s:4:"read";b:1;s:10:"edit_posts";b:1;s:13:"publish_posts";b:1;s:12:"upload_files";b:1;s:14:"manage_options";b:1;s:16:"activate_plugins";b:1;s:13:"switch_themes";b:1;s:11:"edit_themes";b:1;s:10:"edit_users";b:1;s:12:"create_users";b:1;s:12:"delete_users";b:1;s:10:"list_users";b:1;s:18:"edit_theme_options";b:1;s:12:"edit_plugins";b:1;s:15:"install_plugins";b:1;s:14:"update_plugins";b:1;}'),
(13,1,'wp_user_level','10');

INSERT INTO `wp_terms` (`term_id`, `name`, `slug`, `term_group`) VALUES
(1,'Actualidad','actualidad',0),
(2,'Campus y comunidad','campus-y-comunidad',0),
(3,'Institucional','institucional',0),
(4,'Agenda','agenda',0),
(5,'Admision','admision',0);

INSERT INTO `wp_term_taxonomy` (`term_taxonomy_id`, `term_id`, `taxonomy`, `description`, `parent`, `count`) VALUES
(1,1,'category','Noticias generales de la universidad.',0,1),
(2,2,'category','Vida universitaria, estudiantes y comunidad PUCP.',0,1),
(3,3,'category','Comunicados y avances institucionales.',0,1),
(4,4,'category','Eventos publicados en la agenda universitaria.',0,2),
(5,5,'category','Contenido para postulantes.',0,1);

INSERT INTO `wp_posts` (`ID`, `post_author`, `post_date`, `post_date_gmt`, `post_content`, `post_title`, `post_excerpt`, `post_status`, `comment_status`, `ping_status`, `post_password`, `post_name`, `to_ping`, `pinged`, `post_modified`, `post_modified_gmt`, `post_content_filtered`, `post_parent`, `guid`, `menu_order`, `post_type`, `post_mime_type`, `comment_count`) VALUES
(1,1,'2026-05-25 10:04:47','2026-05-25 15:04:47','La comunidad universitaria participa en una nueva edicion de los Juegos Interfacultades, una celebracion que integra deporte, identidad y vida en el campus.','Juegos Interfacultades 2026: deporte, tradicion y un sentimiento que nos une','Noticia destacada de la portada PUCP Clone.','publish','open','open','','juegos-interfacultades-2026','','','2026-05-25 10:04:47','2026-05-25 15:04:47','',0,'http://localhost:8085/?p=1',0,'post','',0),
(2,1,'2026-05-25 13:19:50','2026-05-25 18:19:50','La reflexion universitaria sobre humanismo, cultura y compromiso publico se presenta como parte de la agenda academica.','Magnifica humanitas: el llamado del Papa Leon XIV','Reflexion academica y actualidad universitaria.','publish','open','open','','magnifica-humanitas','','','2026-05-25 13:19:50','2026-05-25 18:19:50','',0,'http://localhost:8085/?p=2',0,'post','',0),
(3,1,'2026-05-21 15:43:10','2026-05-21 20:43:10','Autoridades y estudiantes sostuvieron una reunion orientada al dialogo, la transparencia y la mejora continua de la experiencia universitaria.','Estudiantes y autoridades consiguen un acuerdo basado en el dialogo','Comunicado institucional para la portada.','publish','open','open','','acuerdo-dialogo-estudiantes-autoridades','','','2026-05-21 15:43:10','2026-05-21 20:43:10','',0,'http://localhost:8085/?p=3',0,'post','',0),
(4,1,'2026-05-26 09:00:00','2026-05-26 14:00:00','Encuentro institucional dedicado a discutir responsabilidad ciudadana, democracia y participacion publica.','Peru democratico: responsabilidad comun','Evento de agenda PUCP.','publish','open','open','','peru-democratico-responsabilidad-comun','','','2026-05-26 09:00:00','2026-05-26 14:00:00','',0,'http://localhost:8085/?p=4',0,'post','',0),
(5,1,'2026-05-28 19:00:00','2026-05-29 00:00:00','Presentacion artistica del Coro Femenino PUCP como parte de la temporada de conciertos Vox Laudis.','Coro Femenino PUCP | Temporada de conciertos Vox Laudis','Evento cultural de agenda.','publish','open','open','','coro-femenino-pucp-vox-laudis','','','2026-05-28 19:00:00','2026-05-29 00:00:00','',0,'http://localhost:8085/?p=5',0,'post','',0),
(6,1,'2026-05-27 12:00:00','2026-05-27 17:00:00','Informacion para postulantes sobre carreras, modalidades de ingreso y servicios de orientacion vocacional.','Admision PUCP: carreras y modalidades de ingreso','Contenido orientado a postulantes.','publish','open','open','','admision-pucp-carreras-modalidades','','','2026-05-27 12:00:00','2026-05-27 17:00:00','',0,'http://localhost:8085/?p=6',0,'post','',0),
(20,1,'2026-05-27 12:10:00','2026-05-27 17:10:00','Biblioteca, recursos electronicos, salas de estudio y acompanamiento para investigacion.','Biblioteca PUCP','Recursos academicos y bases de datos.','publish','closed','closed','','biblioteca-pucp','','','2026-05-27 12:10:00','2026-05-27 17:10:00','',0,'http://localhost:8085/?post_type=pucp_servicio&p=20',0,'pucp_servicio','',0),
(21,1,'2026-05-27 12:11:00','2026-05-27 17:11:00','Plataforma de tramites, cursos, evaluaciones y servicios digitales para la comunidad universitaria.','Campus Virtual','Servicios digitales para estudiantes y docentes.','publish','closed','closed','','campus-virtual','','','2026-05-27 12:11:00','2026-05-27 17:11:00','',0,'http://localhost:8085/?post_type=pucp_servicio&p=21',0,'pucp_servicio','',0),
(22,1,'2026-05-27 12:12:00','2026-05-27 17:12:00','Acompanamiento psicopedagogico, bienestar, empleabilidad y vida universitaria.','Servicios al estudiante','Bienestar y acompanamiento universitario.','publish','closed','closed','','servicios-al-estudiante','','','2026-05-27 12:12:00','2026-05-27 17:12:00','',0,'http://localhost:8085/?post_type=pucp_servicio&p=22',0,'pucp_servicio','',0);

INSERT INTO `wp_postmeta` (`meta_id`, `post_id`, `meta_key`, `meta_value`) VALUES
(1,1,'_is_featured','1');

INSERT INTO `wp_term_relationships` (`object_id`, `term_taxonomy_id`, `term_order`) VALUES
(1,2,0),
(2,1,0),
(3,3,0),
(4,4,0),
(5,4,0),
(6,5,0);

COMMIT;
