<div align="center">

<img src="public/img/logo.svg" alt="UrbanInmo" width="280">

**Plataforma web para publicar, encontrar y administrar inmuebles en renta en México.**

Catálogo con filtros, ficha con galería y mapa, historial de rentas con reseñas de inquilinos,
perfil de propietario, panel de administración por roles y una API REST documentada.

![Laravel](https://img.shields.io/badge/Laravel-11.27-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-3.5-4E56A6?logo=livewire&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?logo=tailwindcss&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-13-4169E1?logo=postgresql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)
![Licencia MIT](https://img.shields.io/badge/licencia-MIT-green)

![Catálogo de UrbanInmo](docs/screenshots/01-catalogo.jpg)

</div>

> **Proyecto universitario (ago–dic 2024), acreditado.** Se desarrolló en equipo de tres
> personas en un repositorio de GitLab y se migró a GitHub como parte de mi portafolio.
> En enero–febrero de 2025 lo pulí con lo aprendido después del semestre (API, permisos,
> pruebas, diseño y Docker). Ver [Historia del proyecto](#historia-del-proyecto) y [Créditos](#créditos).

---

## Índice

- [Características](#características)
- [Capturas](#capturas)
- [Inicio rápido con Docker](#inicio-rápido-con-docker)
- [Cuentas de demostración](#cuentas-de-demostración)
- [Instalación sin Docker](#instalación-sin-docker)
- [Stack y versiones](#stack-y-versiones)
- [Arquitectura](#arquitectura)
  - [Modelo de datos](#modelo-de-datos)
  - [Decisiones principales](#decisiones-principales)
- [Roles y permisos](#roles-y-permisos)
- [API REST](#api-rest)
- [Pruebas y calidad](#pruebas-y-calidad)
- [Comandos útiles](#comandos-útiles)
- [Alcances y limitaciones](#alcances-y-limitaciones)
- [Historia del proyecto](#historia-del-proyecto)
- [Créditos](#créditos)
  - [Aportaciones (según el historial de GitLab, oct–dic 2024)](#aportaciones-según-el-historial-de-gitlab-octdic-2024)
  - [Recursos de terceros](#recursos-de-terceros)
- [Licencia](#licencia)

---

## Características

**Para cualquier visitante**
- Catálogo de casas, departamentos y oficinas con filtros (estado, tipo, recámaras, baños, rango de precio), orden y paginación; los filtros viven en la URL y se pueden compartir.
- Búsqueda en vivo desde el encabezado con miniatura y precio.
- Ficha del inmueble: galería con miniaturas, métricas, amenidades, mapa de OpenStreetMap, reseñas, contacto por WhatsApp y formulario.
- **Ficha en PDF** con código QR que lleva a la página del inmueble.
- Historial público: línea de tiempo de ocupación, estancia promedio, distribución de calificaciones y reseñas.
- Modo claro/oscuro y diseño responsive.

**Para usuarios registrados**
- Publicar inmuebles con varias fotos, dirección y coordenadas; editarlos y eliminarlos.
- Registrar a los inquilinos de cada inmueble y su historial; la disponibilidad se actualiza sola.
- Bandeja de mensajes de interesados, con el inmueble por el que preguntan.
- Ver sus rentas como inquilino y reseñarlas al terminar (una vez, de 1 a 5 estrellas).
- Cuenta y seguridad dentro del mismo perfil (y del panel para el staff): nombre, correo, teléfono único, foto, contraseña, verificación en dos pasos, sesiones abiertas y borrado de cuenta.

**Para el staff (admin y moderador)**
- Panel con métricas (usuarios, inmuebles, ocupación, ingreso mensual, calificación promedio) y gráficas por estado y por tipo.
- Administración de usuarios (búsqueda, filtro por rol, edición, cambio de rol) e inmuebles.
- Borrados con confirmación escribiendo el nombre del registro.

**API REST v1** con tokens de Sanctum, policies, rate limiting, [documentación completa](docs/API.md), especificación [OpenAPI 3](docs/openapi.yaml) y Swagger UI en `/docs`.

---

## Capturas

| Ficha del inmueble | Mapa y contacto |
|---|---|
| ![Ficha](docs/screenshots/03-ficha.jpg) | ![Mapa y contacto](docs/screenshots/04-ficha-mapa-contacto.jpg) |

| Historial y reseñas | Perfil — resumen |
|---|---|
| ![Historial](docs/screenshots/05-historial-resenas.jpg) | ![Perfil](docs/screenshots/06-perfil-resumen.jpg) |

| Mis inmuebles | Publicar inmueble |
|---|---|
| ![Mis inmuebles](docs/screenshots/07-perfil-inmuebles.jpg) | ![Publicar](docs/screenshots/09-publicar-inmueble.jpg) |

| Cuenta y seguridad | Historial de rentas |
|---|---|
| ![Cuenta](docs/screenshots/17-perfil-cuenta.jpg) | ![Rentas](docs/screenshots/10-historial-rentas.jpg) |

| Panel de administración | Usuarios |
|---|---|
| ![Admin](docs/screenshots/11-admin-resumen.jpg) | ![Usuarios](docs/screenshots/12-admin-usuarios.jpg) |

| Modo oscuro | Panel en modo oscuro |
|---|---|
| ![Modo oscuro](docs/screenshots/14-modo-oscuro-catalogo.jpg) | ![Admin oscuro](docs/screenshots/15-modo-oscuro-admin.jpg) |

<p align="center"><img src="docs/screenshots/16-movil.jpg" alt="Vistas en móvil" width="820"></p>

<details>
<summary>Más capturas</summary>

![Resultados del catálogo](docs/screenshots/02-catalogo-resultados.jpg)
![Mensajes](docs/screenshots/08-perfil-mensajes.jpg)
![Inmuebles en el panel](docs/screenshots/13-admin-inmuebles.jpg)

</details>

---

## Inicio rápido con Docker

Requisitos: **Docker** con **Docker Compose v2**. No necesitas PHP, Composer ni Node instalados.

```bash
git clone https://github.com/ItsDragon99/urbaninmo.git
cd urbaninmo
docker compose up -d --build
```

| URL | Qué es |
|---|---|
| **http://localhost:8000** | La aplicación |
| **http://localhost:8000/docs** | Documentación interactiva de la API (Swagger UI) |
| **http://localhost:8000/admin** | Panel de administración (con cuenta admin o mod) |

La primera vez el contenedor:

1. Construye la imagen (dependencias de Composer, assets con Vite, PHP 8.2 + Apache).
2. Espera a que PostgreSQL 13 esté listo.
3. Genera `APP_KEY`, ejecuta las migraciones y carga los **datos de demostración** (12 inmuebles con fotos, rentas, reseñas y mensajes).

Para usar otro puerto: `APP_PORT=8080 docker compose up -d`.

| Servicio | Imagen | Puerto |
|---|---|---|
| `app` | `php:8.2-apache` (build multi-stage) | `8000 → 80` |
| `db` | `postgres:13-alpine` | interno |

Los datos persisten en los volúmenes `pgdata` (base de datos) y `storage` (fotos subidas).
Para empezar de cero: `docker compose down -v`.

---

## Cuentas de demostración

Contraseña de todas: **`password123`**

| Rol | Email | Qué probar |
|---|---|---|
| Administrador | `alvaradojose@example.com` | Panel `/admin`, cambiar roles, borrar usuarios |
| Administrador | `oliver@example.com` | Perfil con inmuebles y mensajes |
| Moderador | `emiliano@example.com` | Panel sin poder editar administradores |
| Usuario | `evelio@example.com` | Publicar, registrar rentas, reseñar |
| Usuario | `jorge@example.com`, `rodrigo@example.com` | Inquilinos con historial |

---

## Instalación sin Docker

Requisitos: PHP 8.2 (extensiones `pdo_pgsql`, `gd`, `zip`, `intl`, `bcmath`), Composer 2, Node 20 y PostgreSQL 13+.

```bash
git clone https://github.com/ItsDragon99/urbaninmo.git && cd urbaninmo
composer install
npm ci && npm run build
cp .env.example .env          # ajusta DB_* a tu PostgreSQL
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve             # http://localhost:8000
```

Para desarrollo con recarga de estilos: `npm run dev` en otra terminal.

> La migración `store_procedure_all_real_estate` crea una vista y una función en
> PL/pgSQL, por eso la base de datos objetivo es **PostgreSQL**. En otros motores
> esa migración se omite (así corren las pruebas en SQLite).

---

## Stack y versiones

Se respetaron las versiones con las que se construyó el proyecto (fijadas en `composer.lock` y `package-lock.json`):

| Capa | Herramienta | Versión |
|---|---|---|
| Lenguaje | PHP | 8.2 |
| Framework | Laravel | 11.27 |
| Autenticación web | Jetstream (stack Livewire) + Fortify | 5.2 / 1.24 |
| Autenticación API | Sanctum | 4.0 |
| UI reactiva | Livewire (incluye Alpine.js) | 3.5 |
| PDF | barryvdh/laravel-dompdf | 3.0 |
| Estilos | Tailwind CSS + `@tailwindcss/forms` + Flowbite | 3.4 / 0.5 / 2.5 |
| Gráficas | ApexCharts | 4.0 |
| Build | Vite + laravel-vite-plugin | 5.4 / 1.0 |
| Base de datos | PostgreSQL | 13 |
| Pruebas | PHPUnit | 11.4 |
| Estilo de código | Laravel Pint | 1.18 |
| Infraestructura | Docker Compose, Apache, GitHub Actions | — |
| Servicios externos | OpenStreetMap (mapa), QR Server (QR del PDF) | — |

---

## Arquitectura

```
app/
├── Enums/Role.php                 # admin | mod | user
├── Http/
│   ├── Controllers/
│   │   ├── Api/V1/                # Controladores REST delgados (PHPDoc por endpoint)
│   │   ├── DashboardController    # Página del perfil
│   │   ├── AdminController        # Página del panel
│   │   └── PdfController          # Ficha PDF con QR
│   ├── Requests/Api/V1/           # authorize() con policies + reglas de app/Validation
│   └── Resources/V1/              # Contrato JSON de la API
├── Livewire/                      # Catálogo, ficha, perfil y modales únicos por evento
│   └── Admin/                     # Overview, UserList, RealEstateList, EditUser
├── Models/                        # Address, Comment, Message, Photo, RealEstate, Rental, User
├── Policies/                      # Permisos por recurso (compartidos por API y web)
├── Services/                      # RealEstateService, PhotoStorage
└── Validation/                    # Reglas compartidas por FormRequests y Livewire
resources/views/
├── pages/                         # Páginas: home, property, statistics, dashboard, admin
├── components/ui/                 # Sistema de componentes Blade (button, card, modal, avatar, star…)
├── components/layouts/            # Layouts "site" (público) y "panel" (perfil/admin)
└── livewire/                      # Vistas de componentes (profile/ dividido por pestaña)
database/seeders/images/           # Fotos de los datos de demostración
docs/                              # API.md, openapi.yaml y capturas
requests/                          # Colección .http para probar la API
```

### Modelo de datos

```mermaid
erDiagram
    USERS ||--o{ REAL_ESTATES : publica
    USERS ||--o{ RENTALS : "renta como inquilino"
    USERS ||--o{ COMMENTS : escribe
    USERS ||--o{ MESSAGES : recibe
    ADDRESSES ||--|| REAL_ESTATES : ubica
    REAL_ESTATES ||--o{ PHOTOS : tiene
    REAL_ESTATES ||--o{ RENTALS : historial
    REAL_ESTATES ||--o{ MESSAGES : "sobre"
    RENTALS ||--o| COMMENTS : "reseña (única)"

    USERS {
        bigint id PK
        string role "admin|mod|user"
    }
    REAL_ESTATES {
        bigint id PK
        bigint user_id FK
        bigint address_id FK
        string type
        decimal price
        boolean is_occupied
    }
    ADDRESSES {
        bigint id PK
        string state
        string city
        decimal x "latitud"
        decimal y "longitud"
    }
    PHOTOS {
        bigint id PK
        bigint real_estate_id FK
        string photo
    }
    RENTALS {
        bigint id PK
        bigint user_id FK
        bigint real_estate_id FK
        date rent_start
        date rent_end
    }
    COMMENTS {
        bigint id PK
        bigint rental_id FK "unique"
        bigint user_id FK
        smallint rating "1-5"
    }
    MESSAGES {
        bigint id PK
        bigint user_id FK
        bigint real_estate_id FK
    }
```

**Base de datos.** Las migraciones de 2024 se conservan tal como se escribieron y
en 2025 se agregaron migraciones que llevan el esquema a las convenciones de
Laravel (tablas en plural y llaves `{modelo}_id`), crean índices en todas las
llaves foráneas y en los filtros del catálogo, una restricción `unique` de una
reseña por renta y `CHECK` en PostgreSQL para calificación (1–5), fechas de renta,
precio, superficie y rol. La vista `realestate_view` y la función
`get_all_realestate_details()` (PL/pgSQL) del proyecto original siguen disponibles.

### Decisiones principales

- **Una sola fuente de reglas.** Las policies (`app/Policies`) deciden qué puede hacer cada rol y `app/Validation` define qué datos son válidos; los usan por igual los FormRequests de la API y los componentes Livewire.
- **Servicios transaccionales.** `RealEstateService` crea/edita/borra inmueble + dirección + fotos en una transacción; lo comparten la API y el formulario web.
- **Modales únicos por evento.** El perfil y el panel montan un solo `RealEstateForm`, `RentalHistory`, `ReviewForm`, `EditUser` y `ConfirmDelete`, que se abren con `$dispatch(...)` en vez de un componente por fila.
- **Disponibilidad derivada.** `is_occupied` se sincroniza con las rentas vigentes mediante eventos del modelo `Rental`.
- **Componentes Blade propios** (`x-ui.*`: botón, tarjeta, badge de estado, estrella, avatar, modal…) en lugar de marcado repetido en cada vista, con modo oscuro aplicado antes del primer pintado.
- **Páginas delgadas.** Cada ruta devuelve una vista de `resources/views/pages`; los datos de navegación los prepara un controlador y el contenido interactivo es Livewire.

---

## Roles y permisos

| Acción | Visitante | Usuario | Moderador | Admin |
|---|:-:|:-:|:-:|:-:|
| Ver catálogo, fichas, historial y reseñas | Sí | Sí | Sí | Sí |
| Contactar a un propietario | Sí | Sí | Sí | Sí |
| Publicar inmuebles | | Sí | Sí | Sí |
| Editar/borrar inmuebles | | propios | todos | todos |
| Registrar rentas | | de sus inmuebles | todas | todas |
| Reseñar una renta terminada | | si fue inquilino | si fue inquilino | si fue inquilino |
| Moderar reseñas | | propias | todas | todas |
| Panel de administración | | | Sí | Sí |
| Editar usuarios | | a sí mismo | excepto admins | todos |
| Cambiar roles / borrar usuarios | | | | Sí (nunca a sí mismo) |

---

## API REST

Base: `http://localhost:8000/api/v1` · Autenticación: `Authorization: Bearer {token}`

**Pruébala en el navegador:** con el proyecto levantado abre **http://localhost:8000/docs**,
ejecuta `POST /auth/login`, pega el token en **Authorize** y prueba cualquier endpoint.

```bash
# 1) Obtener token
curl -s -X POST http://localhost:8000/api/v1/auth/login \
  -H "Accept: application/json" \
  -d email=oliver@example.com -d password=password123

# 2) Catálogo filtrado (público)
curl -s "http://localhost:8000/api/v1/real-estates?state=Jalisco&max_price=30000&sort=price"

# 3) Mis rentas como inquilino
curl -s http://localhost:8000/api/v1/me/rentals -H "Authorization: Bearer $TOKEN"
```

| Recurso | Endpoints |
|---|---|
| Auth | `POST /auth/register` · `POST /auth/login` · `GET /auth/me` · `POST /auth/logout` |
| Inmuebles | `GET/POST /real-estates` · `GET/PATCH/DELETE /real-estates/{id}` |
| Fotos | `POST /real-estates/{id}/photos` · `DELETE /photos/{id}` |
| Rentas | `GET/POST /real-estates/{id}/rentals` · `GET/PATCH/DELETE /rentals/{id}` · `GET /me/rentals` |
| Reseñas | `GET /real-estates/{id}/reviews` · `POST /rentals/{id}/review` · `PATCH/DELETE /comments/{id}` |
| Mensajes | `POST /real-estates/{id}/messages` · `GET /me/messages` · `DELETE /messages/{id}` |
| Usuarios | `GET /users` · `GET/PATCH/DELETE /users/{id}` |

- **Referencia completa:** campos, filtros, permisos, ejemplos de respuesta, errores y consumo desde JavaScript: [`docs/API.md`](docs/API.md)
- **Especificación OpenAPI 3:** para Swagger Editor, Postman o Insomnia: [`docs/openapi.yaml`](docs/openapi.yaml)
- **Colección lista para ejecutar** (REST Client de VS Code): [`requests/`](requests)

---

## Pruebas y calidad

```bash
docker compose exec app php artisan test      # con Docker
php artisan test                               # sin Docker
```

Las pruebas usan SQLite en memoria (forzado también dentro del contenedor, para no tocar la base de demostración).

| Suite | Qué cubre |
|---|---|
| `tests/Feature/Api/V1` | Auth, inmuebles (filtros, fotos, propietario forzado), rentas, reseñas, mensajes y usuarios, incluyendo cada permiso por rol |
| `tests/Feature/Livewire` | Catálogo, contacto, formulario de inmuebles, confirmación de borrado, ocupación automática, reseñas y cambio de rol |
| `tests/Feature/Web` | Páginas públicas, 404, acceso al perfil y al panel por rol |
| `tests/Feature/*` | Flujos de Jetstream (login, registro, contraseña, 2FA, sesiones) |
| `tests/Unit` | Enum de roles |

**GitHub Actions** (`.github/workflows/tests.yml`) en cada push: Pint, build de assets, migraciones + seeders sobre **PostgreSQL 13** y la suite completa.

---

## Comandos útiles

```bash
docker compose logs -f app                                             # logs del contenedor
docker compose exec -u www-data app php artisan migrate:fresh --seed   # reiniciar datos demo
docker compose exec app php artisan route:list --path=api              # rutas de la API
docker compose exec app vendor/bin/pint                                # formatear código
docker compose down -v                                                 # borrar contenedores y volúmenes
```

> Usa `-u www-data` en comandos que escriben en `storage/` para no dejar archivos de root.

---

## Alcances y limitaciones

**Dentro del alcance**
- Gestión de inmuebles en renta con fotos, dirección y coordenadas.
- Historial de rentas por inmueble y reseñas de inquilinos.
- Contacto entre interesados y propietarios (mensajes y WhatsApp).
- Roles de usuario, moderador y administrador.
- API REST para clientes externos.

**Fuera del alcance (proyecto académico)**
- Pagos en línea, contratos digitales o calendario de visitas.
- Notificaciones por correo (el mailer está en modo `log`).
- Verificación de identidad de propietarios.
- Selección de ubicación en un mapa interactivo (las coordenadas se capturan a mano).
- Despliegue productivo: la imagen de Docker está pensada para demostración local.

---

## Historia del proyecto

| Periodo | Plataforma | Qué pasó |
|---|---|---|
| **Ago – Dic 2024** | GitLab | Proyecto de la materia de desarrollo web: equipo de tres, ramas por funcionalidad que se integraban a `develop` y `main`, pipeline de GitLab CI con despliegue a un servidor de la escuela. Se construyó una API para un frontend en Next.js y después la interfaz se pasó a Laravel Blade + Livewire. |
| **Ene – Feb 2025** | — | Mejoras de Oliver: API REST v1, policies por rol, FormRequests y Resources, servicios, pruebas, rediseño de la interfaz, traducciones, Docker y CI en GitHub Actions. |
| **Migración** | GitHub | Se movió el proyecto a la raíz del repositorio (antes vivía en `urbaninmo-api/`), se reescribieron los mensajes de commit en Conventional Commits y se quitaron archivos sensibles. |

Como el repositorio original vivía en **GitLab**, aquí el historial aparece en una sola
rama `main` que refleja el avance del proyecto en el orden y las fechas en que se hizo;
el trabajo en ramas (`feature/*`, `fix/*`, `develop`) quedó integrado en esos commits.
Los commits aparecen a nombre de quien hizo la migración; la autoría real de cada parte
se reconoce en la siguiente sección.

---

## Créditos

Desarrollado por:

| Integrante | GitHub | Cuentas en GitLab |
|---|---|---|
| **Oliver Mondragon Reyes** | [@ItsDragon99](https://github.com/ItsDragon99) | `ItsDragon99`, `Oliver Mondragon Reyes` |
| **Evelio Álvarez Garrido** | [@ImEvelioAG](https://github.com/ImEvelioAG) | `Evelio` |
| **Emiliano Flores** | [@Pxnque](https://github.com/Pxnque) | `Pxnque`, `Emiliano Flores`, `Francisco Emiliano Flores Chàvez` |

### Aportaciones (según el historial de GitLab, oct–dic 2024)

**Emiliano Flores — [@Pxnque](https://github.com/Pxnque)**
- Creación del proyecto base en Laravel y primeras migraciones (inmuebles, direcciones, comentarios, fotos y rentas).
- Login y registro: migración de las vistas hechas en React a Blade + Livewire y su modo oscuro.
- Panel de administración original: listado y borrado de usuarios e inmuebles.
- Generación del **PDF con código QR** de cada inmueble.
- Modales de edición y borrado con **confirmación escribiendo el nombre** (se conserva en `ConfirmDelete`).
- Logo, menú desplegable de perfil y ajustes responsivos de estadísticas.

**Evelio Álvarez Garrido — [@ImEvelioAG](https://github.com/ImEvelioAG)**
- API inicial de usuarios (modelo, factory, seeder, migración y controlador).
- Endpoints de inmuebles y direcciones; columnas de coordenadas en direcciones.
- **Vista SQL y función PL/pgSQL** de inmuebles con fotos agregadas.
- Componente de listado de rentas, vista de perfil responsive y modo oscuro.
- **Gráficas** de estadísticas con ApexCharts, **barra de búsqueda**, skeletons de carga y paginación.
- Lista de estados de la República usada en los filtros (se conserva en `Address::STATES`).
- Seeders con los primeros datos de prueba.

**Oliver Mondragon Reyes — [@ItsDragon99](https://github.com/ItsDragon99)**
- Migración de Breeze a **Jetstream**, estilos base, header y footer.
- La mayor parte de la API consumida por el frontend en Next.js (inmuebles, usuarios, fotos, rentas y comentarios).
- Formulario de publicación con subida y **previsualización de imágenes**, edición de inmuebles y perfil.
- **Historial de rentas y comentarios**, estadísticas conectadas a la base de datos.
- Primeras pruebas unitarias y **pipeline de CI/CD** en GitLab con despliegue.
- 2025: rediseño de la API, permisos, pruebas, interfaz, Docker y documentación.

### Recursos de terceros
- Fotos de demostración: [Unsplash](https://unsplash.com/license) (licencia Unsplash).
- Íconos: [Heroicons](https://heroicons.com) (MIT).
- Mapas: © colaboradores de [OpenStreetMap](https://www.openstreetmap.org/copyright).

---

## Licencia

Distribuido bajo la [licencia MIT](LICENSE): puedes usar, copiar, modificar y distribuir
este proyecto libremente, siempre que conserves el aviso de copyright y la licencia.
Si te sirve, se agradece un enlace a este repositorio: **https://github.com/ItsDragon99/urbaninmo**.
