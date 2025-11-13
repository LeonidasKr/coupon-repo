-- Создание базы
CREATE DATABASE IF NOT EXISTS api_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE api_db;

-- Таблица ключей API
CREATE TABLE api_keys (
    id INT AUTO_INCREMENT PRIMARY KEY,
    api_key_hash VARCHAR(255) NOT NULL,
    user_id INT DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (id)
);

-- Таблица купонов (coupons)
CREATE TABLE coupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(100) NOT NULL UNIQUE,
    discount_percent TINYINT NOT NULL CHECK (
        discount_percent >= 0
        AND discount_percent <= 100
    ),
    valid_until DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO
    api_keys (
        api_key_hash,
        user_id,
        is_active
    )
VALUES (
        '$2y$10$KGfW3jSkybZwau5a2qBUFuVuQoAdJ32GBwek6FBi.JPJSftFYq8cm',
        1,
        1
    );
-- Пример: вставка API-ключа (хеш генерируется в PHP, см. ниже)
-- Пример (заполните сгенерированным хешем из PHP):
-- INSERT INTO api_keys (api_key_hash, user_id, is_active) VALUES ('$2y$...phphash...', 1, 1);