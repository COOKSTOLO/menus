# Actividad 11 — Sistema de Plantillas Blade (Laravel)

**Curso:** Diseño de Aplicaciones Web  
**Alumno:** Aleksei Habid Torruco Montesino  
**Fecha:** Abril 2026

---

## Descripción

Proyecto Laravel llamado **menus** desarrollado para la Actividad 11 de la materia Diseño de Aplicaciones Web.  
El objetivo es comprender y aplicar el sistema de plantillas **Blade** de Laravel, creando una vista principal (layout) de la cual heredan todas las vistas secundarias.

---

## Características implementadas

| Requisito | Estado |
|---|---|
| Vista principal (layout) con menú de navegación | ✅ |
| Mínimo 3 vistas secundarias con contenido descriptivo | ✅ (4 vistas) |
| Opción activa resaltada en el menú | ✅ |
| Footer visible en todas las vistas | ✅ |
| Rutas y controlador para cada sección | ✅ |
| Proyecto en Git con README | ✅ |

---

## Secciones del menú

- **Inicio** (`/`) — Bienvenida y resumen de la aplicación.
- **Ingresos** (`/income`) — Tabla con el detalle de ingresos del mes.
- **Gastos** (`/expenses`) — Tabla con el detalle de gastos y egresos.
- **Reportes** (`/reports`) — Balance neto, gráficas de barras e historial mensual.

---

## Estructura principal

```
menus/
├── app/Http/Controllers/MenuController.php   ← Controlador con los 4 métodos
├── resources/views/
│   ├── layouts/app.blade.php                 ← Vista principal (layout)
│   ├── home.blade.php
│   ├── income.blade.php
│   ├── expenses.blade.php
│   └── reports.blade.php
└── routes/web.php                            ← Rutas nombradas
```

---

## Instalación y ejecución local

```bash
# 1. Clonar el repositorio
git clone <URL_DEL_REPOSITORIO>
cd menus

# 2. Instalar dependencias
composer install

# 3. Copiar y configurar entorno
cp .env.example .env
php artisan key:generate

# 4. Iniciar servidor de desarrollo
php artisan serve
```

Abre `http://localhost:8000` en tu navegador.

---

## Tecnologías

- PHP 8.2 / Laravel 12
- Blade Templating Engine
- CSS (estilos propios en línea por sección)
- SQLite (base de datos por defecto de Laravel)
