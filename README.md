# SIES2027

Sistema para el registro y la consulta de delegados y agremiados del SNTE, Sección 56.

## Tecnologías

- Laravel 13 (PHP 8.3)
- Filament 5 (panel `/admin`)
- Livewire 4 y Flux UI
- Tailwind CSS 4
- Spatie Laravel Permission
- DomPDF y Laravel Excel

## Instalación local (Laragon y PowerShell)

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Configura en `.env` la base de datos y `APP_URL`. Después:

```powershell
php artisan migrate
php artisan db:seed --class=RolesSeeder
npm run dev
```

Para crear el primer administrador, abre `php artisan tinker` y ejecuta:

```php
$u = App\Models\User::create(['name' => 'Administrador', 'email' => 'tu@correo.mx', 'password' => 'una-clave-segura']);
$u->assignRole('admin');
```

## Roles y accesos

| Rol | Acceso | Estado |
|---|---|---|
| `admin` | `/admin`, control total | Disponible |
| `supervisor` | `/admin`, solo lectura por región | Falta limitar permisos antes de crear usuarios |
| `coordinador` | `/portal/coordinador` | Pendiente |
| `delegado` | `/portal/delegado` | Pendiente |
| `agremiado` | `/mi-perfil` | Pendiente |

## Avance

### Hecho

- Tablas de permisos y cinco roles (`RolesSeeder`).
- Acceso al panel permitido solo a `admin` y `supervisor`.
- Login único en `/login` (componente Livewire `pages::auth.login`).
- `/` redirige a `/login`; el panel de Filament usa ese mismo login.
- Vista que cambia en el navegador entre delegados (correo y código) y administración (correo y contraseña).
- Validación de campos, mensajes en español y regeneración de sesión al entrar.

### Plan

1. Login único: falta el límite de intentos.
2. Redirección por rol y portales con rutas protegidas.
3. Recurso Delegados en Filament, reenvío de código y correo.
4. Regiones, delegaciones y periodos.
5. Agremiados, importación y exportación.

### Pendientes de limpieza

- Quitar la ruta pública `/pdf-prueba`.
- Proteger `/delegados`.
- Eliminar duplicados en `app.css` y la fuente sobrante en `vite.config.js`.
- Usar el naranja como color primario de Filament.

## Login único

Se quitó `->login()` de `app/Providers/Filament/AdminPanelProvider.php`. Con esto, Filament ya no registra `/admin/login` y todos los usuarios entran por `/login`.

### Cómo funciona

1. Un visitante intenta entrar a `/admin`.
2. El panel no tiene URL de login propia, así que Laravel usa la ruta llamada `login`.
3. Esa ruta, definida en `routes/web.php`, muestra el componente `pages::auth.login`:

   `Route::livewire('/login', 'pages::auth.login')->name('login');`

4. Al iniciar sesión, el usuario va a la página que intentaba visitar o, si no había ninguna, a `/admin`.

### A considerar

- No quites `->name('login')`: sin una ruta con ese nombre, `/admin` responde con error 500 a los visitantes.
- Iniciar sesión no da acceso al panel. `canAccessPanel()`, en el modelo `User`, solo permite los roles `admin` y `supervisor`; los demás reciben un 403.
- Al cerrar sesión en el panel, Filament manda a `/admin`, que a su vez redirige a `/login`.


