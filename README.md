# Mesenger (HTML/CSS/JS + PHP + MySQL)

## 1) Crear tablas
- Importa `sql/schema.sql` en phpMyAdmin (o consola).
- Si ya tenías tablas creadas y te sale `Unknown column 'display_name'`, ejecuta `sql/fix_existing_schema.sql`.
- Si quieres empezar desde cero (BORRA DATOS), usa `sql/reset.sql`.

## 2) Configurar conexión
- La conexión está en `api/db.php` (basada en tu código).
- Si tu MySQL no está en `localhost`, cambia `$Servidor` en `api/db.php`.

## 3) Probar
- Abre `http://localhost/mesenger/`
- (Opcional) prueba conexión: `http://localhost/mesenger/api/db_test.php`
