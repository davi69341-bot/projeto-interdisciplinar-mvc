CREATE DATABASE IF NOT EXISTS meu_mvc
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'meu_mvc_app'@'localhost' IDENTIFIED BY 'senha_do_projeto';

GRANT ALL PRIVILEGES ON meu_mvc.* TO 'meu_mvc_app'@'localhost';

FLUSH PRIVILEGES;