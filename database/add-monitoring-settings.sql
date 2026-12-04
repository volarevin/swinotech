CREATE TABLE IF NOT EXISTS `monitoring_settings` (
  `setting_id` tinyint UNSIGNED NOT NULL,
  `refresh_interval_seconds` smallint UNSIGNED NOT NULL DEFAULT '10',
  PRIMARY KEY (`setting_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `monitoring_settings` (`setting_id`, `refresh_interval_seconds`)
VALUES (1, 10);
