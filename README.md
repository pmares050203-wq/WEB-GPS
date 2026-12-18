# Web del grupo GPS (UPV)

Sitio web bilingüe (español / inglés) del grupo de investigación **GPS** (planificación y scheduling) del Departamento de Sistemas Informáticos y Computación (DSIC) de la Universitat Politècnica de València.

Es mi **Trabajo Fin de Grado** en Ingeniería Informática (Universitat de València, nota: 8,5), desarrollado durante mis prácticas en el DSIC (febrero–julio de 2026). Incluye el generador de instancias del Job Shop Scheduling Problem.

🔗 **Demo:** https://gps.webs.upv.es/tfg/

---

## Qué incluye

| Sección | Ruta | Contenido |
| --- | --- | --- |
| Inicio | `/` | Slider y las 3 últimas novedades del grupo |
| Sobre el grupo | `/sobre` | Presentación y líneas de investigación |
| Proyectos | `/proyectos` | Proyectos de investigación |
| Miembros | `/miembros` | Equipo del grupo |
| Software | `/software-id`, `/software-desarrollado` | Herramientas desarrolladas por el grupo |
| Benchmarks | `/benchmarks` | Conjuntos de datos de referencia |
| Transferencia | `/transferencia/*` | Áreas, proyectos y software de transferencia tecnológica |
| Reconocimientos | `/informacion/reconocimientos` | Premios del grupo |
| Búsqueda | `/buscar?q=` | Búsqueda en el contenido del sitio |
| Contacto | `/contacto` | Datos de contacto |

## Características técnicas

- **Laravel 12** (PHP 8.2) con vistas **Blade** y un layout común (`resources/views/layouts/app.blade.php`).
- **Internacionalización ES/EN**: textos en `lang/es` y `lang/en`, cambio de idioma con `/lang/{locale}` y un middleware propio (`SetLocale`) que guarda el idioma en sesión.
- **Contenido centralizado** en `app/Support/SiteData.php` (novedades, premios…), así se actualiza sin tocar las vistas.
- **Modo claro/oscuro** que respeta la preferencia del sistema y se recuerda en `localStorage`.
- Frontend con **Vite** y **Tailwind CSS 4**.

## Cómo ejecutarlo en local

Requisitos: PHP 8.2+, Composer y Node.js.

```bash
git clone https://github.com/pmares050203-wq/WEB-GPS.git
cd WEB-GPS
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Abre http://localhost:8000.

## Estructura

```
app/
  Http/Middleware/SetLocale.php   # idioma por sesión
  Support/SiteData.php            # datos del sitio
lang/{es,en}/                     # traducciones
resources/views/                  # vistas Blade
routes/web.php                    # rutas
public/css, public/images         # estilos e imágenes
```

## Autor

**Pablo Martínez** · Ingeniero Informático (Universitat de València)
[LinkedIn](https://www.linkedin.com/in/pablo-martinez-6a6791267/)
