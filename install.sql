-- ============================================================
-- СОЗДАНИЕ БАЗЫ ДАННЫХ
-- ============================================================
CREATE DATABASE IF NOT EXISTS hikkikomori;
USE hikkikomori;

-- ============================================================
-- СОЗДАНИЕ ТАБЛИЦЫ ДЛЯ СООБЩЕНИЙ
-- ============================================================
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);