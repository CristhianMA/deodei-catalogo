# DEODEI Beauty For Life — Catálogo Web Capilar

Aplicación web desarrollada con **Laravel 11**, **Vue 3**, **Tailwind CSS** y **MySQL** para presentar el catálogo de cosmética capilar botánica de **DEODEI Cosmetics** (libre de sulfatos y parabenos, cruelty free) con atención directa por WhatsApp (sin carrito de compras ni pasarela de pagos), junto con un panel de gestión (`/admin`) para administrar productos, datos de contacto y fotografías.

## Características principales

- **Catálogo público (`/`)**:
  - Búsqueda por nombre, subtítulo, necesidad capilar o activos botánicos.
  - Filtro por línea capilar con conteo de productos.
  - Secciones informativas de identidad (**Nosotros**) y propuesta de ingredientes (**Fórmula Botánica**).
  - Modal de detalle por producto con presentaciones, beneficios, activos botánicos y enlaces directos a WhatsApp (consulta personal o para salón/distribuidor).
  - Soporte de imagen real por producto con respaldo automático a vista previa ilustrativa si aún no cuenta con fotografía.
- **Panel de gestión (`/admin`)**:
  - Configuración de marca, número de WhatsApp y canales oficiales de contacto.
  - Creación y edición de productos, carga, reemplazo o eliminación de imágenes, y activación o desactivación de productos en el catálogo.
- **API de catálogo (`/api/catalogo`)**:
  - Entrega configuración, líneas con conteo de productos y listado de productos con su `image_url` resuelta.

## Stack tecnológico

- **Backend**: PHP / Laravel 11
- **Frontend**: Vue 3 + Vite + Tailwind CSS
- **Base de datos**: MySQL (`deodei_catalogo`)

## Estructura principal del proyecto

- `app/Http/Controllers/CatalogController.php`: control de vistas, consulta filtrada del catálogo y endpoints de administración (`settings` y `products`).
- `resources/js/components/DeodeiCatalogApp.vue`: vista pública del catálogo, filtros, búsqueda, secciones informativas, modal de detalle y enlaces a WhatsApp.
- `resources/js/components/DeodeiAdminApp.vue`: panel de gestión de contacto/WhatsApp y formulario/tabla de productos con carga de imagen.
- `storage/app/public/products`: carpeta donde se almacenan las fotografías de productos subidas desde `/admin`, expuestas vía `public/storage` (`/storage/products/...`).

## Modelo de datos general

- **Líneas (`lines`)**: agrupan los productos por necesidad o línea capilar (nombre, slug, color de acento, orden y estado activo).
- **Productos (`products`)**: pertenecen a una línea (`line_id`) e incluyen nombre, subtítulo, presentaciones, ideal para, beneficios, activos botánicos, `image_path`, destacado, estado activo y orden.
- **Configuración del sitio (`site_settings`)**: almacena el nombre de marca, número de WhatsApp y canales oficiales (Instagram, Facebook, correo y teléfono).

## Instalación y ejecución local

1. **Instalar dependencias de PHP y Node**:
   ```bash
   composer install
   npm install
