-- Crea la base y la tabla de la API de Tareas.
-- Uso: mysql -u root -p < database.sql   (o importalo desde phpMyAdmin)

CREATE DATABASE IF NOT EXISTS api_tareas
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE api_tareas;

CREATE TABLE IF NOT EXISTS tareas (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  titulo         VARCHAR(200) NOT NULL,
  descripcion    TEXT         NOT NULL,
  completada     TINYINT(1)   NOT NULL DEFAULT 0,
  creada_en      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizada_en DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_completada (completada)
) ENGINE=InnoDB;

-- Datos de ejemplo (opcional)
INSERT INTO tareas (titulo, descripcion) VALUES
  ('Instalar la API', 'Importar database.sql y configurar config.php'),
  ('Probar los endpoints', 'Usar curl o Postman');
