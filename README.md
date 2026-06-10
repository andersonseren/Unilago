# Unilago Reseñas

Este proyecto PHP permite registrar reseñas de equipos y verlas en una lista. Está preparado para ejecutarse localmente con SQLite y también para desplegarse en Render.com con PostgreSQL.

## Local

1. Abre el proyecto en tu terminal.
2. Ejecuta `php -S localhost:8000 -t .`
3. Abre `http://localhost:8000` en tu navegador.

## Despliegue en Render

1. Sube el repositorio a GitHub o GitLab.
2. Crea un nuevo servicio Web en Render.
3. Selecciona el repositorio y usa `render.yaml` para la configuración.
4. Render creará automáticamente una base de datos PostgreSQL llamada `unilago-db`.
5. El servicio web se ejecutará con `php -S 0.0.0.0:10000 -t .`

## Variables de entorno

- `DATABASE_URL`: proporcionada automáticamente por Render cuando usas la base de datos PostgreSQL.

## Notas

- Si Render no asigna `DATABASE_URL`, define `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASS` manualmente.
- El proyecto usa SQLite localmente si no encuentra configuración de PostgreSQL.
