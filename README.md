# API Salud · Laravel

API REST en **Laravel 12** que simula la gestión de datos médicos de un servicio público de salud. Sin sesiones: el acceso se hace con **tokens** propios, con **middlewares** de token y de rol (paciente / médico). Todos los endpoints se prueban con **Postman** (colección incluida en [`postman/`](postman)).

> Proyecto de clase · 2.º ASIR · PuenteEuropa (Algeciras) · Francisco Javier Vallecillo Salvo

## Índice
- [Requisitos e instalación](#requisitos-e-instalación)
- [Usuarios de prueba (seeder)](#usuarios-de-prueba-seeder)
- [Autenticación por token](#autenticación-por-token)
- [Endpoints](#endpoints)
- [Formato de respuesta](#formato-de-respuesta)
- [Probar con Postman](#probar-con-postman)
- [Base de datos](#base-de-datos)
- [Estructura del código](#estructura-del-código)

## Requisitos e instalación

- PHP 8.2 o superior (extensiones `pdo_sqlite`, `mbstring`, `openssl`) y Composer. Con **Laravel Herd** ya está todo.

```bash
git clone https://github.com/kikovallecillosalvo2-spec/api.salud-pablo-jaen.git
cd api.salud-pablo-jaen
composer setup          # composer install + .env + APP_KEY + SQLite + migraciones + seeders
php artisan serve       # http://127.0.0.1:8000
```

`composer setup` equivale a:

```bash
composer install
cp .env.example .env            # en Windows: copy .env.example .env
php artisan key:generate
touch database/database.sqlite  # en Windows: type nul > database\database.sqlite
php artisan migrate:fresh --seed
```

Para volver a dejar los datos de prueba como al principio: `php artisan migrate:fresh --seed`.

> **MySQL en vez de SQLite:** en `.env` cambia `DB_CONNECTION=mysql` y rellena `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

## Usuarios de prueba (seeder)

| Rol | Nombre | Email | Contraseña |
|---|---|---|---|
| Médico | Dra. Laura Martínez Gómez (Medicina Familiar) | `laura.martinez@salud.test` | `Medico1234` |
| Médico | Dr. Carlos Ruiz Sánchez (Cardiología) | `carlos.ruiz@salud.test` | `Medico1234` |
| Paciente | Juan Pérez García · 82,5 kg · 178 cm · alergias: Penicilina, Polen | `juan.perez@salud.test` | `Paciente1234` |
| Paciente | María López Fernández · 64 kg · 160 cm · alergias: Ibuprofeno | `maria.lopez@salud.test` | `Paciente1234` |

Juan tiene 3 entradas en su historial y María 2, firmadas por los dos médicos.

## Autenticación por token

1. `POST /api/login` con email y contraseña devuelve un **token único** de 64 caracteres (válido 24 h, configurable con `API_TOKEN_HORAS`).
2. Las rutas privadas lo aceptan de tres formas:
   - Cabecera `Authorization: Bearer <token>` (recomendada)
   - Cabecera `X-API-Token: <token>`
   - Parámetro `?token=<token>`
3. En la base de datos solo se guarda el **hash SHA-256** del token (tabla `api_tokens`), nunca el token en claro.
4. `POST /api/logout` revoca el token usado.

| Middleware | Alias | Qué hace | Error |
|---|---|---|---|
| `App\Http\Middleware\AutenticarToken` | `token` | Comprueba que llega un token válido y no caducado, y carga el usuario | **401** JSON |
| `App\Http\Middleware\ComprobarRol` | `rol:medico` | Solo deja pasar al rol indicado | **403** JSON |
| `App\Http\Middleware\ForzarJson` | (grupo `api`) | Trata todas las peticiones de la API como JSON | — |

## Endpoints

Base: `http://127.0.0.1:8000/api`

| Acceso | Método | Ruta | Descripción |
|---|---|---|---|
| Público | POST | `/register` | Registro (paciente por defecto; `rol: "medico"` exige `numero_colegiado` y `especialidad`) |
| Público | POST | `/login` | Login: devuelve el token |
| Token | GET | `/me` | Datos del usuario autenticado |
| Token | POST | `/logout` | Revoca el token |
| Token (paciente) | GET | `/paciente/datos` | Sus datos médicos (peso, altura, IMC, alergias) + historial |
| Token (paciente) | GET | `/paciente/historial?desde=&hasta=` | Su historial, con filtro opcional por fechas |
| Token (paciente) | PATCH | `/paciente/biometria` | Actualiza su `peso` (kg) y/o `altura` (cm) |
| Token + médico | GET | `/medico/pacientes?buscar=` | Listado / búsqueda de pacientes |
| Token + médico | GET | `/medico/pacientes/{id}` | Ficha e historial completo de un paciente |
| Token + médico | POST | `/medico/pacientes/{id}/historial` | Añade una entrada al historial (firmada por el médico) |
| Token + médico | PUT | `/medico/pacientes/{id}/alergias` | Modifica (sustituye) la lista de alergias |

<details>
<summary>Ejemplos de cuerpo (JSON)</summary>

```jsonc
// POST /api/register
{ "name": "Ana", "apellidos": "Torres Vidal", "dni": "12345678Z", "email": "ana@salud.test",
  "password": "Paciente1234", "password_confirmation": "Paciente1234",
  "fecha_nacimiento": "1995-05-20", "peso": 58.4, "altura": 165, "alergias": ["Lactosa"] }

// POST /api/login
{ "email": "juan.perez@salud.test", "password": "Paciente1234" }

// PATCH /api/paciente/biometria
{ "peso": 80.2, "altura": 178 }

// POST /api/medico/pacientes/3/historial
{ "fecha": "2026-12-01", "motivo_consulta": "Tos persistente", "diagnostico": "Bronquitis aguda",
  "tratamiento": "Acetilcisteína 600 mg/24 h, 7 días", "observaciones": "Alérgico a penicilina" }

// PUT /api/medico/pacientes/3/alergias
{ "alergias": ["Penicilina", "Polen de gramíneas", "Látex"] }
```
</details>

## Formato de respuesta

Todos los controladores usan `try/catch` y **todas** las respuestas (también los errores de validación, 401, 403, 404, 405, 429 y 500) tienen la misma estructura:

```json
{ "success": true, "message": "Login correcto.", "data": { "token": "…", "tipo": "Bearer", "expira_en": "…", "usuario": { } } }
```

```json
{ "success": false, "message": "Acceso denegado: esta acción requiere rol medico.", "data": null }
```

| Código | Cuándo |
|---|---|
| 200 / 201 | Correcto / recurso creado |
| 401 | Falta el token, no es válido, ha caducado o las credenciales son incorrectas |
| 403 | Un paciente intenta usar una ruta de médico |
| 404 | Paciente o ruta inexistente |
| 422 | Datos no válidos (los errores por campo van en `data`) |
| 429 | Demasiados intentos de login/registro (30 por minuto) |

## Probar con Postman

En [`postman/`](postman):

- `API_Salud.postman_collection.json`: colección con **36 peticiones** en 5 carpetas (públicos, middlewares, paciente, médico y logout). Cada petición tiene **tests** que comprueban el código HTTP y la estructura `{success, message, data}`.
- `API_Salud_Local.postman_environment.json`: entorno con `base_url = http://127.0.0.1:8000/api`.
- `resultado_ejecucion_newman.txt`: ejecución completa de la colección: **36/36 peticiones y 130/130 comprobaciones correctas**.

Pasos:
1. Arranca la API con `php artisan serve`.
2. En Postman: **Import** → arrastra los dos JSON de la carpeta `postman/` → selecciona el entorno **API Salud - Local**.
3. Ejecuta la colección con **Run collection** (Runner), o petición a petición **en orden**. Los logins guardan solos los tokens (`token_paciente`, `token_medico`…) y los ids en variables de la colección.

Desde la terminal también se puede ejecutar con Newman:

```bash
npx newman run postman/API_Salud.postman_collection.json -e postman/API_Salud_Local.postman_environment.json
```

## Base de datos

```text
users                       api_tokens                    historiales_medicos
─────────────────────────   ───────────────────────────   ─────────────────────────────
id                          id                            id
name, apellidos, dni        user_id  → users.id           paciente_id → users.id
email, password (hash)      nombre                        medico_id   → users.id
fecha_nacimiento, telefono  token (SHA-256, único)        fecha
numero_tarjeta_sanitaria    last_used_at                  motivo_consulta
rol (paciente | medico)     expires_at                    diagnostico
numero_colegiado            timestamps                    tratamiento
especialidad                                              observaciones
peso (kg), altura (cm)                                    timestamps
alergias (JSON)
timestamps
```

## Estructura del código

```text
app/
├── Http/Controllers/Api/   ApiController (base), AuthController, PacienteController, MedicoController
├── Http/Middleware/        AutenticarToken, ComprobarRol, ForzarJson
├── Http/Resources/         UsuarioResource, HistorialResource
├── Models/                 User, ApiToken, HistorialMedico
└── Support/ApiResponse.php Respuesta JSON unificada
bootstrap/app.php           Alias de middlewares y errores de /api/* en JSON
config/api.php              Caducidad de los tokens
database/migrations/        users, api_tokens, historiales_medicos
database/seeders/           2 médicos, 2 pacientes y su historial
lang/es/validation.php      Mensajes de validación en español
routes/api.php              Rutas de la API
postman/                    Colección, entorno y resultado de la ejecución
```
