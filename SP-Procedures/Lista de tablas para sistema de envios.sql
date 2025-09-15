CREATE TABLE `envio_departments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `envio_districts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `department_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `envio_districts_department_id_foreign` (`department_id`),
  CONSTRAINT `envio_districts_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `envio_departments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `envio_shipping_agencies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `opening_hours` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `envio_shipping_costs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `department_id` bigint unsigned NOT NULL,
  `district_id` bigint unsigned DEFAULT NULL,
  `shipping_agency_id` bigint unsigned NOT NULL,
  `cost` decimal(8,2) NOT NULL,
  `estimated_days` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `envio_shipping_costs_department_id_foreign` (`department_id`),
  KEY `envio_shipping_costs_district_id_foreign` (`district_id`),
  KEY `envio_shipping_costs_shipping_agency_id_foreign` (`shipping_agency_id`),
  CONSTRAINT `envio_shipping_costs_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `envio_departments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `envio_shipping_costs_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `envio_districts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `envio_shipping_costs_shipping_agency_id_foreign` FOREIGN KEY (`shipping_agency_id`) REFERENCES `envio_shipping_agencies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `envio_shipping_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `free_shipping_threshold` decimal(8,2) NOT NULL DEFAULT '199.00',
  `return_days` int NOT NULL DEFAULT '30',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;