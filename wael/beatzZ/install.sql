-- BeatzZ (single table, single primary key)
CREATE DATABASE IF NOT EXISTS `beatzZ` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `beatzZ`;

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `image` VARCHAR(180) NOT NULL DEFAULT 'instrument.svg',
  `price_tnd` DECIMAL(10,2) NOT NULL,
  `stock` INT NOT NULL DEFAULT 0,
  `sold` INT NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`name`, `image`, `price_tnd`, `stock`, `sold`) VALUES
('Electric Guitar (Red B)', 'guitar.svg', 1299.00, 6, 0),
('Digital Piano 88 Keys', 'piano.svg', 1990.00, 4, 0),
('Drum Kit Starter', 'drums.svg', 1490.00, 3, 0),
('Studio Headphones', 'headphones.svg', 210.00, 15, 0),
('USB Audio Interface', 'interface.svg', 260.00, 10, 0),
('Dynamic Microphone', 'mic.svg', 120.00, 20, 0);

