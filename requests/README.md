# Colección de requests

Ejemplos listos para ejecutar contra la API v1 con la extensión
[REST Client](https://marketplace.visualstudio.com/items?itemName=humao.rest-client)
de VS Code (también funcionan, con mínimos cambios, en el cliente HTTP de JetBrains).

| Archivo | Recurso |
|---|---|
| `auth.http` | Registro, login, usuario actual y logout |
| `real-estates.http` | Catálogo, filtros, alta con fotos, edición parcial y borrado |
| `photos.http` | Agregar y quitar fotos |
| `rentals.http` | Historial, alta, cierre y borrado de rentas |
| `reviews.http` | Reseñas públicas, crear, editar y borrar |
| `messages.http` | Formulario de contacto y bandeja |
| `users.http` | Administración de usuarios (requiere staff) |

Cada archivo empieza con un request de login que guarda el token en `{{token}}`:
ejecútalo primero (`Send Request`) y después cualquier otro del archivo.
Las cuentas de demostración están en el README principal.

> Antes de 2025 esta carpeta tenía archivos `.rest` con tokens pegados a mano
> y endpoints que ya no existen; se reescribió junto con la API v1.
