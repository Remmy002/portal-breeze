# Portal Breeze — INF560 Desarrollo Web Backend

Portal académico con autenticación basada en Laravel Breeze, personalizado con branding, localización al español, sistema de roles y control de acceso.

---

## Información del estudiante

| Campo           |                              Detalle                                      |
|-----------------|---------------------------------------------------------------------------|
| **Nombre**      | Clyder Remmy Moreira Quispe                                               |
| **GitHub**      | https://github.com/Remmy002/portal-breeze.git                             |
| **Materia**     | INF560 - Desarrollo Web Backend                                           |
| **Docente**     | M. Sc. Huáscar Fedor Gonzales Guzmán                                      |
| **Guía**        | Nº 8 - Autenticación con Laravel Breeze y Personalización del Starter Kit |

---

## Tecnologías utilizadas

- Laravel 13
- Laravel Breeze (Blade)
- PostgreSQL
- Tailwind CSS v4
- PHP 8.3

---

## Personalizaciones implementadas

- **Branding**: Logo personalizado (birrete de graduación), paleta de colores azul (`brand`, `brand-light`, `brand-dark`, `brand-accent`) aplicada a botones, fondos y navegación.
- **Localización**: Interfaz completa traducida al español, incluyendo mensajes de validación.
- **Sistema de roles**: Campo `role` en usuarios (`admin`, `docente`, `estudiante`), seleccionable en el registro (excepto `admin`).
- **Navbar dinámico**: Enlaces de navegación condicionados según el rol del usuario autenticado.
- **Middleware de autorización**: Protección de rutas por rol (`role:admin`, `role:admin,docente`, etc.) con respuesta 403 ante accesos no autorizados.
- **Redirección por rol**: Tras el login, cada usuario es dirigido automáticamente a su panel correspondiente.

---

## Credenciales del administrador (seeder)

- **Email:** `admin@uatf.edu.bo`
- **Password:** `password`

---

## Capturas de pantalla

### Panel de Administrador
![Panel Admin](docs/screenshots/panel-admin.png)

### Panel de Docente
![Panel Docente](docs/screenshots/panel-docente.png)

### Panel de Estudiante
![Panel Estudiante](docs/screenshots/panel-estudiante.png)

---

## Instalación local

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
npm run build
php artisan serve
```

> Configura las variables de PostgreSQL en `.env` antes de ejecutar `php artisan migrate`.

---

## Versión

**v1.0.0** — Primera versión funcional del portal con autenticación Breeze personalizada.