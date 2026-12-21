# Math IA API

Backend Laravel 12 para Math IA, con MySQL y Gemini. Esta API se desarrolla dentro de este repositorio para reutilizarlo como backend en StackCP.

## Estado de esta rama

Base inicial en construcción: rutas versionadas, Sanctum, autenticación, perfil, dashboard, progreso, ejercicios aritméticos y chat con historial persistido. Todavía no está certificada para producción ni conectada a la aplicación móvil.

## Requisitos

- PHP 8.2 o superior y extensiones Laravel habituales (curl, mbstring, openssl, pdo_mysql, tokenizer, xml, fileinfo).
- Composer 2.
- MySQL 8 o compatible.
- Clave de Gemini AI Studio.

## Instalación en StackCP

1. Subir/clonar el repositorio y trabajar dentro de `backend`.
2. Instalar dependencias con `composer install --no-dev --optimize-autoloader`.
3. Copiar `.env.example` a `.env` y configurar credenciales MySQL, `APP_URL`, `FRONTEND_URL` y `GEMINI_API_KEY`.
4. Ejecutar `php artisan key:generate`.
5. Ejecutar `php artisan migrate --force` contra una base de datos nueva.
6. Configurar el document root del dominio/subdominio hacia `backend/public`. Nunca exponer la carpeta backend completa.
7. Ejecutar `php artisan config:cache` y `php artisan route:cache`.

## Endpoints

Prefijo: `/api/v1`.

- `POST /register`, `POST /login`, `POST /logout`
- `GET /profile`, `PUT /profile`
- `GET /dashboard`
- `POST /exercises/generate`, `POST /practices/complete`
- `GET|POST /chat/conversations`
- `GET /chat/conversations/{id}/messages`
- `POST /chat/conversations/{id}/messages`

Las rutas protegidas usan tokens Bearer de Sanctum. La clave Gemini vive únicamente en el entorno del servidor.

## Alcance pendiente

La integración móvil, pruebas automatizadas, recuperación de contraseña, generación basada en PDFs, validación de ejercicios por tipo, límites de vidas/sesiones y pruebas de despliegue deben completarse antes de declarar la migración terminada. No se importan datos de Supabase porque se acordó iniciar con una base limpia.
