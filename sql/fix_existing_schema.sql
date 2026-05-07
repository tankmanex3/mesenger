-- Arreglo rápido si ya tenías tablas creadas con otra estructura.
-- Ejecuta SOLO si te sale error "Unknown column 'display_name'".

USE bd_usuarios;

-- Agrega display_name si no existe (si ya existe, este ALTER dará error; en ese caso ignóralo).
ALTER TABLE users
  ADD COLUMN display_name VARCHAR(60) NOT NULL DEFAULT '' AFTER username;

-- Si tu tabla users no tiene username único, agrega el índice.
ALTER TABLE users
  ADD UNIQUE KEY uq_users_username (username);

