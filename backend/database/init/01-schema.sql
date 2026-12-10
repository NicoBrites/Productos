SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS productos (
    id          INT            NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(255)   NOT NULL,
    descripcion TEXT           NULL,
    precio      DECIMAL(10, 2) NOT NULL COMMENT 'Precio en pesos argentinos',
    created_at  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
