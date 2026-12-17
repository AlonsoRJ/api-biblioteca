# API Biblioteca

Actividad de Desarrollo Web en Entorno Servidor — 2.º DAW.

API REST desarrollada con Laravel y PHP para gestionar los libros de una biblioteca. Permite consultar, añadir, modificar y eliminar libros, además de buscarlos por autor, filtrarlos por género y consultar los disponibles.

## Requisitos

- PHP 8.2 o superior con las extensiones habituales de Laravel y `pdo_mysql`.
- Composer.
- MySQL (también es compatible con MariaDB).
- Postman o Thunder Client para las pruebas.

## Instalación

1. Descomprimir el proyecto y abrir la carpeta `api-biblioteca` en la terminal.
2. Iniciar MySQL. Desde phpMyAdmin (pestaña SQL) o el cliente de MySQL, crear la base de datos:

   ```sql
   CREATE DATABASE IF NOT EXISTS api_biblioteca
     CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Instalar las dependencias:

   ```powershell
   composer install
   Copy-Item .env.example .env
   ```

   En Linux o macOS, utilizar `cp .env.example .env` en lugar de `Copy-Item`.

4. Comprobar la conexión en el archivo `.env`. Los datos iniciales corresponden a una instalación local típica. Si MySQL tiene otra contraseña, usuario o puerto, modificar estos valores.

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=api_biblioteca
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Generar la clave de la aplicación, crear la tabla y levantar el servidor:

   ```powershell
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```

La API se puede consultar desde `http://127.0.0.1:8000/api/books`. No es necesario instalar npm para ejecutar la API.

## Endpoints

| Método | URL | Operación | HTTP correcto |
|---|---|---|---|
| GET | /api/books | Listar todos los libros | 200 |
| GET | /api/books/{id} | Consultar un libro | 200 |
| POST | /api/books | Crear un libro | 201 |
| PUT | /api/books/{id} | Actualizar un libro (campos obligatorios) | 200 |
| PATCH | /api/books/{id} | Actualizar solo los campos enviados | 200 |
| DELETE | /api/books/{id} | Eliminar un libro | 200 |
| GET | /api/books/search?author=J.K.%20Rowling | Buscar por autor | 200 |
| GET | /api/books/genre?name=Novela | Filtrar por género | 200 |
| GET | /api/books/available | Consultar libros con stock mayor que 0 | 200 |

La respuesta es JSON. Si el libro no existe, la API devuelve un error 404; si los datos no son válidos, devuelve 422 con los campos que deben corregirse.

Ejemplo de cuerpo para POST:

```json
{
  "title": "Harry Potter y la piedra filosofal",
  "author": "J.K. Rowling",
  "description": "Un alumno descubre un mundo de magia.",
  "price": 19.95,
  "stock": 5,
  "genre": "Fantasía"
}
```

El título, el autor, el precio, el stock y el género son obligatorios al crear un libro. El precio no puede ser negativo y admite hasta dos decimales; el stock debe ser un entero no negativo. La descripción es opcional.

## Archivos principales

- `database/migrations/2026_12_17_000000_create_books_table.php`: migración de la tabla.
- `app/Models/Book.php`: modelo Eloquent.
- `app/Http/Controllers/BookController.php`: operaciones CRUD, validaciones y ampliaciones.
- `routes/api.php`: rutas HTTP.
- `bootstrap/app.php`: registro de las rutas y gestión de los errores JSON.
- `postman/Biblioteca.postman_collection.json`: colección importable con 14 peticiones.

## Pruebas mediante Postman

1. Abrir Postman, seleccionar **Import** y elegir el archivo de la carpeta `postman`.
2. Abrir la colección **API Biblioteca - CRUD y ampliaciones**.
3. Verificar que la variable de colección `baseUrl` es `http://127.0.0.1:8000`.
4. Ejecutar las peticiones de la 01 a la 14 en orden, o usar **Run collection**. Los tres POST guardan los identificadores automáticamente en la colección para utilizarlos después. Cada petición incluye comprobaciones del código HTTP, el formato JSON y el resultado esperado.
5. Para volver a comenzar desde cero, usar `php artisan migrate:fresh` **solo si se trata de la base de datos de prácticas y se pueden borrar todos sus libros**, ya que elimina las tablas. No usarlo en una base con datos reales.

El informe de `evidencias/` recoge una ejecución real de esta colección con Newman (ejecutor por línea de comandos de Postman) contra Laravel y MariaDB, usando la conexión MySQL. Las capturas son del informe de resultados, no de la interfaz gráfica de Postman. Si el profesor exige capturas de la aplicación Postman o Thunder Client, se pueden obtener repitiendo estas mismas peticiones y capturando cada respuesta.

También se incluyen pruebas de integración mediante PHPUnit. Para ejecutarlas con SQLite en memoria (sin modificar la base MySQL), activar `pdo_sqlite` y ejecutar:

```powershell
php artisan test
```

## Subir a GitHub

Crear un repositorio vacío en GitHub con el nombre `api-biblioteca`, sin seleccionar la opción de crear un README. Desde la carpeta del proyecto:

```bash
git init
git add .
git commit -m "Actividad API REST CRUD con Laravel"
git branch -M main
git remote add origin https://github.com/TU_USUARIO/api-biblioteca.git
git push -u origin main
```

Sustituir `TU_USUARIO` por el usuario de GitHub. Si ya existe un repositorio local, utilizar su remoto en lugar de volver a inicializarlo. Entregar el enlace del repositorio al profesor junto con las evidencias requeridas.

Las dependencias de Composer se restauran con `composer install`; no se suben `vendor/` ni `.env` al repositorio. El proyecto conserva `composer.lock` y `.env.example`.

## Documentación de referencia

- [Laravel 12: rutas](https://laravel.com/docs/12.x/routing)
- [Laravel 12: validación](https://laravel.com/docs/12.x/validation)
- [Laravel 12: Eloquent](https://laravel.com/docs/12.x/eloquent)
