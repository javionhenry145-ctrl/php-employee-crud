-- ---------------------------------------------------------------------------
-- Employee Directory - full database export
-- Generated: 2026-12-05 18:48:29 UTC
-- Source: Aiven MySQL - database `employee_crud`
--
-- Import with:
--   mysql -h <host> -P <port> -u <user> -p employee_crud < sql/employee_crud.sql
-- ---------------------------------------------------------------------------

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `employees`;
CREATE TABLE `employees` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `salary` int unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_employees_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `employees` (`id`, `name`, `address`, `salary`, `created_at`, `updated_at`) VALUES
(1, 'Alicia Joseph', 'St. George\'s, Grenada', 54000, '2026-12-05 17:47:57', '2026-12-05 17:47:57'),
(2, 'Marcus Thomas', 'Grand Anse, St. George\'s, Grenada', 47500, '2026-12-05 17:47:58', '2026-12-05 17:47:58'),
(3, 'Shania Charles', 'Gouyave, St. John\'s, Grenada', 51000, '2026-12-05 17:47:58', '2026-12-05 17:47:58'),
(4, 'Devin Mitchell', 'Grenville, St. Andrew\'s, Grenada', 46000, '2026-12-05 17:47:58', '2026-12-05 17:47:58'),
(5, 'Renee Baptiste', 'Victoria, St. Mark\'s, Grenada', 58500, '2026-12-05 17:47:58', '2026-12-05 17:47:58');

SET FOREIGN_KEY_CHECKS = 1;
