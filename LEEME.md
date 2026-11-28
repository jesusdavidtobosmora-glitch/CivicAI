# CivicAI – PHP + MySQL con APIs, Google y ubicación

## Instalación
1. Copia la carpeta `CivicAI` en `C:\xampp\htdocs\` (reemplaza la anterior).
2. En phpMyAdmin → pestaña SQL, ejecuta en este orden:
   1. `database/CivicAi.V6.sql`             (solo si la base no existe; antes bórrala)
   2. `database/roles_usuarios_prueba.sql`   (usuarios de prueba de los 4 roles)
   3. `database/ubicacion_incidentes.sql`    (NUEVO: columnas Latitud y Longitud)
3. Abre http://localhost/CivicAI/

## Usuarios de prueba
| Rol | Correo | Contraseña |
|---|---|---|
| Ciudadano | laura.rojas@correo.com | Ciudadano2026* |
| Gestor de Reportes | carlos.perez@civicai.co | Gestor2026* |
| Desarrollador | dev@civicai.co | Dev2026* |
| Administrador | admin@civicai.co | Admin2026* |

## APIs (reciben y responden JSON)
| Archivo | Qué hace |
|---|---|
| `api/registro.php` | Valida cada campo, crea la cuenta (rol Ciudadano, clave en hash) e inicia sesión |
| `api/login.php` | Login con correo y clave, o con Google (`google_token`) |

## Iniciar sesión con Google
1. https://console.cloud.google.com → APIs y servicios → Pantalla de consentimiento (Externo).
2. Credenciales → ID de cliente de OAuth → Aplicación web → Orígenes: `http://localhost`.
3. Pega el ID en `includes/config.php` → `const GOOGLE_CLIENT_ID = "....apps.googleusercontent.com";`
4. Recarga el login: aparece el botón de Google.
Si el correo de Google no tiene cuenta, lo lleva al registro con el correo ya escrito.

## Ubicación de los incidentes
- Al crear o editar: "Usar mi ubicación actual" (GPS del navegador, pide permiso),
  "Ver en el mapa" (busca la dirección escrita) y "Quitar punto GPS".
- En el detalle: mapa de Google con el punto exacto (o la dirección) y enlace "Abrir en Google Maps".
- El GPS del navegador solo funciona en `http://localhost` o en `https`.
