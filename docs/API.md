# API REST v1 — UrbanInmo

API JSON para consumir UrbanInmo desde cualquier cliente (SPA, app móvil o el
frontend en Next.js que existió durante el desarrollo del proyecto).

- **Base URL:** `http://localhost:8000/api/v1`
- **Formato:** JSON (las subidas de fotos usan `multipart/form-data`)
- **Autenticación:** tokens personales de [Laravel Sanctum](https://laravel.com/docs/11.x/sanctum)
- **Idioma de los mensajes:** español

> - **Documentación interactiva:** con el proyecto levantado, abre
>   **http://localhost:8000/docs** (Swagger UI). Ahí puedes iniciar sesión con
>   `POST /auth/login`, pegar el token en **Authorize** y probar cualquier endpoint.
> - Especificación **OpenAPI 3**: [`docs/openapi.yaml`](openapi.yaml) — también se puede
>   abrir en [Swagger Editor](https://editor.swagger.io) o importar en Postman/Insomnia.
> - Ejemplos ejecutables en la carpeta [`requests/`](../requests) (REST Client de VS Code).
> - Cada endpoint está documentado también en el PHPDoc de su método en
>   `app/Http/Controllers/Api/V1`.

## Índice

1. [Convenciones](#convenciones)
2. [Autenticación](#autenticación)
3. [Roles y permisos](#roles-y-permisos)
4. [Inmuebles](#inmuebles)
5. [Fotos](#fotos)
6. [Rentas](#rentas)
7. [Reseñas](#reseñas)
8. [Mensajes de contacto](#mensajes-de-contacto)
9. [Usuarios](#usuarios)
10. [Errores](#errores)
11. [Límites de uso](#límites-de-uso)
12. [Consumo desde JavaScript](#consumo-desde-javascript)
13. [Cambios respecto a la API original (2024)](#cambios-respecto-a-la-api-original-2024)

---

## Convenciones

**Encabezados recomendados**

```http
Accept: application/json
Authorization: Bearer {token}     # solo en endpoints protegidos
Content-Type: application/json    # o multipart/form-data al subir fotos
```

La API responde siempre en JSON, incluso si el cliente no envía `Accept`.

**Recursos.** Cada respuesta de un elemento viene envuelta en `data`:

```json
{ "data": { "id": 1, "title": "Casa cerca de la playa" } }
```

**Paginación.** Los listados devuelven `data`, `links` y `meta`:

```json
{
  "data": [ ... ],
  "links": { "first": "...?page=1", "last": "...?page=2", "prev": null, "next": "...?page=2" },
  "meta": { "current_page": 1, "last_page": 2, "per_page": 12, "total": 18, "from": 1, "to": 12, "path": "..." }
}
```

**Fechas.** ISO 8601 en UTC para marcas de tiempo (`2025-02-12T21:58:33+00:00`) y
`YYYY-MM-DD` para fechas de renta.

**Booleanos.** Se aceptan `true`/`false`, `1`/`0` y `"1"`/`"0"` (útil en multipart).

---

## Autenticación

| Método | Endpoint | Auth | Descripción |
|---|---|---|---|
| `POST` | `/auth/register` | — | Crea una cuenta y devuelve un token |
| `POST` | `/auth/login` | — | Inicia sesión y devuelve un token |
| `GET` | `/auth/me` | Sí | Usuario autenticado |
| `POST` | `/auth/logout` | Sí | Revoca el token actual |

### `POST /auth/register`

| Campo | Tipo | Reglas |
|---|---|---|
| `name` | string | obligatorio, máx. 255 |
| `email` | string | obligatorio, email en minúsculas, único |
| `phone` | string | opcional, 10 dígitos |
| `password` | string | obligatorio, mín. 8, confirmado |
| `password_confirmation` | string | igual a `password` |
| `device_name` | string | opcional, nombre del token |

> El rol **no** se acepta: todo registro público crea un usuario con rol `user`.

**201 Created**

```json
{
  "token": "3|Xb9…",
  "token_type": "Bearer",
  "user": {
    "id": 13,
    "name": "Ana Ruiz",
    "photo_url": "http://localhost:8000/img/default.jpg",
    "role": "user",
    "email": "ana.ruiz@example.com",
    "phone": "5512345678",
    "created_at": "2025-02-26T18:20:11+00:00"
  }
}
```

### `POST /auth/login`

```json
{ "email": "oliver@example.com", "password": "password123", "device_name": "mi-app" }
```

Responde `200` con la misma forma que el registro. Con credenciales inválidas
responde `422`:

```json
{
  "message": "Estas credenciales no coinciden con nuestros registros.",
  "errors": { "email": ["Estas credenciales no coinciden con nuestros registros."] }
}
```

### `POST /auth/logout`

Revoca solo el token con el que se hizo la petición. Responde `204 No Content`.

---

## Roles y permisos

| Rol | Valor | Puede |
|---|---|---|
| Usuario | `user` | Publicar y administrar **sus** inmuebles, registrar rentas de sus inmuebles, reseñar sus rentas terminadas, ver su bandeja |
| Moderador | `mod` | Todo lo anterior + administrar inmuebles, rentas y reseñas de cualquiera, listar y editar usuarios que no sean admin |
| Administrador | `admin` | Todo + cambiar roles (excepto el propio) y eliminar usuarios (excepto a sí mismo) |

Los **permisos** viven en `app/Policies` y las **reglas de validación** en
`app/Validation`; ambos se aplican igual en la API y en la interfaz web (Livewire),
así que un cambio de regla no puede desincronizarlas. Una acción no permitida responde `403`.

---

## Inmuebles

| Método | Endpoint | Auth | Permiso |
|---|---|---|---|
| `GET` | `/real-estates` | — | Público |
| `GET` | `/real-estates/{id}` | — | Público |
| `POST` | `/real-estates` | Sí | Cualquier usuario (queda como propietario) |
| `PATCH` | `/real-estates/{id}` | Sí | Propietario o staff |
| `DELETE` | `/real-estates/{id}` | Sí | Propietario o staff |

### Objeto `RealEstate`

```json
{
  "id": 1,
  "title": "Casa cerca de la playa",
  "description": "Casa de dos plantas a unos minutos del malecón…",
  "type": "Casa",
  "size": 200,
  "rooms": 3,
  "bathrooms": 2,
  "price": 18500,
  "has_garage": true,
  "has_garden": true,
  "has_patio": true,
  "is_occupied": false,
  "address": {
    "address": "Barrio San José #111",
    "zipcode": "24040",
    "city": "San Francisco de Campeche",
    "state": "Campeche",
    "country": "México",
    "x": 19.833721,
    "y": -90.538475
  },
  "photos": [
    { "id": 1, "url": "http://localhost:8000/storage/photos/foto-14.jpg" }
  ],
  "owner": {
    "id": 4,
    "name": "Evelio Alvarez",
    "phone": "7936113292",
    "photo_url": "http://localhost:8000/img/default.jpg"
  },
  "pdf_url": "http://localhost:8000/rental/1/pdf",
  "created_at": "2025-02-03T20:26:58+00:00",
  "updated_at": "2025-02-03T20:26:58+00:00"
}
```

- `price` es la renta **mensual** en MXN.
- `x` / `y` son latitud / longitud.
- `is_occupied` se calcula solo: es `true` mientras exista una renta sin fecha de fin (o con fin futuro).
- `pdf_url` descarga la ficha del inmueble en PDF con un código QR hacia su página.

### `GET /real-estates` — filtros

| Parámetro | Ejemplo | Descripción |
|---|---|---|
| `search` | `alberca` | Busca en título y descripción (sin distinguir mayúsculas) |
| `type` | `Casa` | `Casa`, `Departamento` u `Oficina` |
| `state` | `Jalisco` | Estado de la dirección |
| `city` | `Zapopan` | Ciudad |
| `zipcode` | `44630` | Código postal |
| `rooms` | `2` | Recámaras **mínimas** |
| `bathrooms` | `2` | Baños **mínimos** |
| `min_price` / `max_price` | `10000` / `30000` | Rango de renta mensual |
| `is_occupied` | `0` | Solo disponibles (`0`) u ocupados (`1`) |
| `user_id` | `4` | Inmuebles de un propietario |
| `sort` | `-price` | `price`, `-price`, `created_at`, `-created_at` (por defecto) |
| `per_page` | `6` | 1 a 50 (por defecto 12) |

```http
GET /api/v1/real-estates?state=Jalisco&type=Casa&max_price=30000&sort=price
```

### `POST /real-estates`

`multipart/form-data` (por las fotos):

| Campo | Reglas |
|---|---|
| `title` | obligatorio, máx. 255 |
| `description` | opcional, máx. 5000 |
| `type` | obligatorio: `Casa`, `Departamento`, `Oficina` |
| `size` | obligatorio, numérico ≥ 1 (m²) |
| `rooms`, `bathrooms` | obligatorios, enteros 0–50 |
| `price` | obligatorio, numérico ≥ 0 |
| `has_garage`, `has_garden`, `has_patio`, `is_occupied` | booleanos opcionales |
| `address[address]`, `address[zipcode]`, `address[city]`, `address[country]` | obligatorios |
| `address[state]` | obligatorio, uno de los 32 estados de México (`Address::STATES`) |
| `address[x]` | obligatorio, latitud −90 a 90 |
| `address[y]` | obligatorio, longitud −180 a 180 |
| `photos[]` | obligatorio, 1 a 10 imágenes jpg/png/webp de máx. 4 MB |

```bash
curl -X POST http://localhost:8000/api/v1/real-estates \
  -H "Accept: application/json" -H "Authorization: Bearer $TOKEN" \
  -F title="Loft en la Roma Norte" -F type=Departamento -F size=65 \
  -F rooms=1 -F bathrooms=1 -F price=16500 \
  -F "address[address]=Orizaba 101" -F "address[zipcode]=06700" \
  -F "address[city]=Cuauhtémoc" -F "address[state]=Ciudad de México" \
  -F "address[country]=México" -F "address[x]=19.418" -F "address[y]=-99.159" \
  -F "photos[]=@sala.jpg" -F "photos[]=@recamara.jpg"
```

Responde `201` con el inmueble. El propietario **siempre** es el usuario del
token; un `user_id` en el cuerpo se ignora.

### `PATCH /real-estates/{id}`

Actualización parcial en JSON: solo se validan los campos enviados. La dirección
también puede actualizarse parcialmente.

```json
{ "price": 17000, "is_occupied": false, "address": { "city": "Coyoacán" } }
```

### `DELETE /real-estates/{id}`

Elimina el inmueble, su dirección y sus fotos (registros **y archivos**). Las
rentas y reseñas se borran en cascada. Responde `204`.

---

## Fotos

| Método | Endpoint | Auth | Permiso |
|---|---|---|---|
| `POST` | `/real-estates/{id}/photos` | Sí | Propietario o staff |
| `DELETE` | `/photos/{id}` | Sí | Propietario o staff |

`POST` recibe `photos[]` (multipart, mismas reglas que al crear) y responde
`201` con todas las fotos del inmueble:

```json
{ "data": [ { "id": 1, "url": "…/storage/photos/foto-14.jpg" }, { "id": 31, "url": "…/storage/photos/Qm9…jpg" } ] }
```

`DELETE` borra el registro y el archivo. Si es la **última** foto del inmueble
responde `422` (un inmueble siempre conserva al menos una).

---

## Rentas

| Método | Endpoint | Auth | Permiso |
|---|---|---|---|
| `GET` | `/real-estates/{id}/rentals` | Sí | Propietario o staff |
| `POST` | `/real-estates/{id}/rentals` | Sí | Propietario o staff |
| `GET` | `/rentals/{id}` | Sí | Inquilino, propietario o staff |
| `PATCH` | `/rentals/{id}` | Sí | Propietario o staff |
| `DELETE` | `/rentals/{id}` | Sí | Propietario o staff |
| `GET` | `/me/rentals` | Sí | Rentas del usuario como inquilino |

### Objeto `Rental`

```json
{
  "id": 3,
  "real_estate_id": 1,
  "rent_start": "2023-01-01",
  "rent_end": "2023-12-31",
  "reason_end": "Fin de contrato",
  "tenant": { "id": 6, "name": "Rodrigo Salgado", "phone": "5103207425", "photo_url": "…" },
  "real_estate": { "id": 1, "title": "Casa cerca de la playa" },
  "review": { "id": 3, "rating": 4, "comment": "…" },
  "created_at": "…"
}
```

`tenant`, `real_estate` y `review` se incluyen según el endpoint.

### `POST /real-estates/{id}/rentals`

| Campo | Reglas |
|---|---|
| `user_id` | obligatorio, id del inquilino |
| `rent_start` | obligatorio, fecha |
| `rent_end` | opcional, posterior a `rent_start` (vacío = renta vigente) |
| `reason_end` | opcional, máx. 1000 |

Registrar, editar o borrar una renta actualiza `is_occupied` del inmueble.

---

## Reseñas

| Método | Endpoint | Auth | Permiso |
|---|---|---|---|
| `GET` | `/real-estates/{id}/reviews` | — | Público |
| `POST` | `/rentals/{id}/review` | Sí | Inquilino de una renta **terminada** y sin reseña |
| `PATCH` | `/comments/{id}` | Sí | Autor |
| `DELETE` | `/comments/{id}` | Sí | Autor o staff |

`GET` es paginado e incluye el promedio:

```json
{
  "data": [
    {
      "id": 3,
      "rental_id": 3,
      "comment": "Muy buena ubicación, solo el estacionamiento es algo justo.",
      "rating": 4,
      "author": { "id": 6, "name": "Rodrigo Salgado", "photo_url": "…" },
      "created_at": "2024-06-18T00:00:00+00:00"
    }
  ],
  "links": { … },
  "meta": { "current_page": 1, "total": 3, "average_rating": 4.3, … }
}
```

`POST` recibe `comment` (6–1000 caracteres) y `rating` (entero 1–5). Si la
renta sigue vigente, ya tiene reseña o el usuario no es el inquilino, responde `403`.

---

## Mensajes de contacto

| Método | Endpoint | Auth | Permiso |
|---|---|---|---|
| `POST` | `/real-estates/{id}/messages` | — | Público (máx. 5 por minuto por IP) |
| `GET` | `/me/messages` | Sí | Bandeja del propietario |
| `DELETE` | `/messages/{id}` | Sí | Destinatario o admin |

```json
{ "name": "Mariana López", "email": "mariana@example.com", "phone": "5544332211", "message": "¿Sigue disponible?" }
```

El destinatario es siempre el propietario del inmueble. La bandeja incluye el
inmueble por el que se pregunta:

```json
{ "data": [ { "id": 1, "name": "Mariana López", "email": "…", "phone": "…", "message": "…", "real_estate": { "id": 1, "title": "Casa cerca de la playa" }, "created_at": "…" } ] }
```

---

## Usuarios

| Método | Endpoint | Auth | Permiso |
|---|---|---|---|
| `GET` | `/users` | Sí | Staff (admin o mod) |
| `GET` | `/users/{id}` | Sí | El propio usuario o staff |
| `PATCH` | `/users/{id}` | Sí | El propio usuario, admin, o mod sobre no-admins |
| `DELETE` | `/users/{id}` | Sí | Admin (nunca a sí mismo) |

`GET /users` acepta `search` (nombre o email), `role` (`admin`, `mod`, `user`) y `per_page` (1–100).

`PATCH` acepta `name`, `email`, `phone`, `photo` (imagen, multipart) y `role`.
Enviar `role` requiere ser **admin** y no aplica sobre la propia cuenta; en otro caso responde `403`.

El `email` y el `phone` de un usuario solo aparecen en las respuestas para él
mismo o para el staff.

---

## Errores

| Código | Cuándo | Cuerpo |
|---|---|---|
| `401` | Falta el token o es inválido | `{ "message": "Unauthenticated." }` |
| `403` | La policy no permite la acción | `{ "message": "This action is unauthorized." }` |
| `404` | El recurso no existe | `{ "message": "Recurso no encontrado." }` |
| `422` | Validación | `{ "message": "…", "errors": { "campo": ["…"] } }` |
| `429` | Límite de peticiones | `{ "message": "Too Many Attempts." }` + `Retry-After` |

Ejemplo `422`:

```json
{
  "message": "El campo título es obligatorio. (and 14 more errors)",
  "errors": {
    "title": ["El campo título es obligatorio."],
    "size": ["El campo superficie es obligatorio."],
    "address.city": ["El campo ciudad es obligatorio."],
    "photos": ["El campo fotos es obligatorio."]
  }
}
```

---

## Límites de uso

| Limitador | Aplica a | Límite |
|---|---|---|
| `api` | Toda la API | 60 peticiones/min por usuario (o IP sin sesión) |
| `auth` | `register`, `login` | 10 peticiones/min por IP |
| `contact` | `POST /real-estates/{id}/messages` | 5 peticiones/min por IP |

Configurados en `app/Providers/AppServiceProvider.php`.

---

## Consumo desde JavaScript

```js
const API = 'http://localhost:8000/api/v1';

async function api(path, { token, ...options } = {}) {
  const res = await fetch(API + path, {
    ...options,
    headers: {
      Accept: 'application/json',
      ...(options.body && !(options.body instanceof FormData) && { 'Content-Type': 'application/json' }),
      ...(token && { Authorization: `Bearer ${token}` }),
      ...options.headers,
    },
  });
  if (res.status === 204) return null;
  const data = await res.json();
  if (!res.ok) throw Object.assign(new Error(data.message), { status: res.status, errors: data.errors });
  return data;
}

// 1) Login
const { token } = await api('/auth/login', {
  method: 'POST',
  body: JSON.stringify({ email: 'oliver@example.com', password: 'password123' }),
});

// 2) Catálogo filtrado
const { data, meta } = await api('/real-estates?state=Jalisco&max_price=30000');

// 3) Publicar con fotos
const form = new FormData();
form.append('title', 'Loft en la Roma Norte');
form.append('type', 'Departamento');
form.append('size', '65');
form.append('rooms', '1');
form.append('bathrooms', '1');
form.append('price', '16500');
for (const [k, v] of Object.entries({ address: 'Orizaba 101', zipcode: '06700', city: 'Cuauhtémoc', state: 'Ciudad de México', country: 'México', x: '19.418', y: '-99.159' })) {
  form.append(`address[${k}]`, v);
}
form.append('photos[]', fileInput.files[0]);
const created = await api('/real-estates', { method: 'POST', body: form, token });
```

> CORS: Laravel 11 incluye `HandleCors`; para un frontend en otro dominio publica
> `config/cors.php` (`php artisan config:publish cors`) y agrega su origen.

---

## Cambios respecto a la API original (2024)

La primera versión se construyó durante el semestre para alimentar un frontend en
Next.js y fue creciendo endpoint por endpoint. En febrero de 2025 se rediseñó:

| Antes (2024) | Ahora (v1) |
|---|---|
| ~40 rutas estilo RPC, casi todas `POST` (`/getAllUsers`, `/deleteRental`, `/seachEmail`, `/editRents`…) | Recursos REST bajo `/api/v1` con verbos HTTP |
| Respuestas ad hoc (`{status: "successfull"}`, arreglos sueltos, modelos crudos) | API Resources con forma estable y paginación estándar |
| Validación dentro de controladores y controladores llamándose entre sí con `new Request()` | FormRequests + servicios (`RealEstateService`, `PhotoStorage`) en transacción |
| `/register` aceptaba `role` → cualquiera podía crearse admin | El rol nunca se acepta en el registro |
| `/updateUser` y `/deleteUser` permitían modificar a **otros** usuarios | Policies por recurso y rol |
| `/getAllUsers`, `/filterUser`, `/showAllMessages`, `/deleteAllPhotos` sin autenticación | Protegidos o eliminados |
| `user_id` tomado del cuerpo de la petición | Propietario = usuario autenticado |
| Fotos en base64 nombradas `photo-{time()}` (colisiones) | Multipart con nombres únicos; los archivos se borran con su registro |
| Errores 500 con `$e->getMessage()` | Errores JSON consistentes; 404 sin exponer el modelo |
| Sin límites de uso | Rate limiting por grupo |
