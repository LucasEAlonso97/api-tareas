# API de Tareas — PHP puro + MySQL

API REST con CRUD de tareas, sin frameworks ni dependencias. Usa PHP 8.1+ y MySQL/MariaDB vía PDO.

## Estructura

```
api-tareas/
├── config.php           # Datos de conexión a MySQL
├── database.sql         # Script que crea la base y la tabla
├── public/
│   ├── index.php        # Punto de entrada: rutas, CORS y manejo de errores
│   └── .htaccess        # Reescritura de URLs para Apache
└── src/
    ├── Database.php     # Conexión PDO a MySQL
    ├── Http.php         # Respuestas JSON, lectura del body, HttpException
    ├── Router.php       # Router mínimo con parámetros {id}
    └── TareaController.php  # Lógica del CRUD y validaciones
```

## Instalación

1. **Crear la base**: importá `database.sql` desde phpMyAdmin, o por consola:
   ```bash
   mysql -u root -p < database.sql
   ```
   Crea la base `api_tareas`, la tabla `tareas` y dos filas de ejemplo.

2. **Configurar la conexión**: por defecto usa `root` sin contraseña en `127.0.0.1:3306`, que es lo típico en XAMPP.
   Si tu MySQL es distinto, creá un `config.local.php` (git lo ignora, así tus contraseñas no se suben):
   ```php
   <?php
   return ['user' => 'mi_usuario', 'password' => 'mi_clave'];
   ```
   También podés usar variables de entorno: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`.

3. **Levantar el servidor**:
   ```bash
   php -S localhost:8080 -t public public/index.php
   ```
   En Apache/XAMPP, apuntá el DocumentRoot a `public/` y activá `mod_rewrite`.

Requiere las extensiones `pdo_mysql` y `mbstring` (vienen activadas en XAMPP y casi todas las instalaciones).

## Endpoints

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/tareas` | Lista. Filtros: `?completada=true`, `?q=texto` |
| GET | `/tareas/{id}` | Una tarea |
| POST | `/tareas` | Crea (`titulo` obligatorio) |
| PUT / PATCH | `/tareas/{id}` | Actualiza los campos enviados |
| DELETE | `/tareas/{id}` | Borra (responde 204) |

Campos: `titulo` (string, 1–200), `descripcion` (string, hasta 2000), `completada` (boolean).

## Ejemplos

```bash
curl -X POST localhost:8080/tareas -H 'Content-Type: application/json' \
     -d '{"titulo":"Comprar pan","descripcion":"Integral"}'

curl -X PATCH localhost:8080/tareas/1 -H 'Content-Type: application/json' \
     -d '{"completada":true}'

curl "localhost:8080/tareas?completada=false&q=pan"

curl -X DELETE localhost:8080/tareas/1
```

## Errores

Siempre en JSON: `{"error": "...", "detalles": {...}}`

- `400` JSON mal formado o id no numérico
- `404` tarea o ruta inexistente
- `405` método no permitido en esa ruta
- `422` validación fallida (con detalle por campo)
- `500` error interno, incluida una conexión fallida a MySQL (el detalle queda en el log de PHP, no se expone)

## Notas

- CORS está abierto (`*`); restringilo en `public/index.php` para producción.
- Las credenciales reales van en `config.local.php` o en variables de entorno, nunca en `config.php`.
