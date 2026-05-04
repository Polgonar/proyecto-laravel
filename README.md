# RPG Inventory (API & Web)

---

# PARTE 1: API REST, Seguridad y Base de Datos

## Descripción del proyecto
Este proyecto es una API REST desarrollada en Laravel diseñada para gestionar el sistema de personajes, catálogo de ítems y movimientos de inventario de un juego de rol. La aplicación implementa una arquitectura de seguridad basada en roles (Admin/Player), validación mediante Form Requests y un sistema de persistencia relacional en MySQL para la lógica de juego y registro de logs en MongoDB.

## Vídeo de Demostración
Puedes ver el funcionamiento completo de la API, el proceso de seeding y la persistencia de datos en el siguiente enlace:

[(enlace vídeo demostración)](https://www.youtube.com/watch?v=QlBVHy-LsrA)

## Contenido del vídeo:
- Instalación: Ejecución de la API y entorno mediante Laravel Sail.
- Seeders: Ejecución de ./vendor/bin/sail artisan migrate:fresh --seed (Generación de 60 movimientos, 18 ítems y 40 logs).
- Characters: CRUD completo y validación de propiedad.
- Items: Gestión de catálogo y restricciones de rol (Admin).
- Bonus: Implementación de Soft Deletes y endpoint de restauración.
- MongoDB: Visualización de la colección de logs a través de Mongo Express.

## Uso de IA
Herramientas usadas: Gemini(Pol)/ChatGPT(Jordi).

### Ámbitos de aplicación:
- Infraestructura y Backend (Jordi): Optimización de consultas SQL complejas (DB::raw, SUM, CASE) para el cálculo de inventario, lógica de filtrado en controladores, estados en Factories y configuración de integridad referencial en migraciones.
- Seguridad y Entorno (Pol): Configuración de Laravel Sanctum, depuración de errores de red entre servicios (MongoDB + Mongo Express), sincronización de drivers Eloquent para bases de datos NoSQL y resolución de dependencias en entornos WSL.

### Revisión y adaptación:
Cada cambio de configuración fue validado mediante la consola interactiva con Laravel Tinker y el acceso directo a la interfaz web de Mongo Express. Se verificó manualmente que la lógica de autenticación fuera compatible con Laravel 11 y se reconstruyeron archivos afectados por conflictos de Git siguiendo las directrices de la IA.

## Reparto de Tareas
- **Jordi:** Responsable de la base de datos MySQL, arquitectura del proyecto y desarrollo de los CRUDs de personajes e ítems. Implementó la lógica de movimientos, el equipo del personaje y el sistema completo de Seeders y Factories.
- **Pol:** Encargado de la seguridad mediante autenticación Sanctum, Roles y Policies, además de la validación con Form Requests. También la implementación el sistema de logs en MongoDB, el bonus de Soft Deletes, el inventario y la documentación final.

---

# PARTE 2: Vistas Blade, Gestión de Archivos y Observers

## Cambios realizados respecto a la práctica 1
- **Interfaz de Usuario (Blade):** Transición de una API a una aplicación web con vistas Blade, uso de layouts principales (DRY) y feedback visual mediante mensajes flash.
- **Gestión de Archivos (Imágenes):** Implementación de subida, validación (tipo y tamaño máximo de 2MB), actualización y borrado físico seguro de imágenes para los ítems utilizando el facade `Storage` en el disco público.
- **Arquitectura con Observers:** Refactorización profunda para extraer la lógica de los controladores y usar Observers (`CharacterObserver` e `ItemObserver`). Ahora la asignación de valores por defecto, la generación de logs en MongoDB y el borrado físico de archivos ocurren automáticamente en segundo plano según el ciclo de vida del modelo.

## Vídeo de Demostración (Práctica 2)
Puedes ver el funcionamiento de la nueva interfaz web, la gestión de imágenes, el cumplimiento estricto de las Policies en el frontend y los Observers trabajando en la sombra en el siguiente enlace:

[(enlace vídeo demostración)](https://youtu.be/40jQWkb18nE)

## Uso de IA (Práctica 2)
Herramientas usadas: Gemini (Pol) / ChatGPT (Jordi).

Para esta segunda práctica, el uso de la IA se ha centrado en la depuración de código y resolución de bugs surgidos durante la refactorización a la nueva arquitectura. Ejemplos de bugs solucionados con asistencia de IA:

- **Errores de importación (Namespace / Error 500):** Solución de excepciones fatales como `Class "App\Observers\Log" not found` o `Class "App\Observers\Storage" not found` generadas por omitir las directivas `use` correspondientes al mover la lógica de los controladores a la capa de Observers.
- **Permisos de visualización (Error 403 Forbidden):** Resolución de bloqueos de lectura de imágenes servidas desde Storage en entornos combinados de Docker (Sail) y Windows (WSL), solucionado purgando accesos directos corruptos y recreando el symlink (`artisan storage:link`) desde el interior del contenedor.
- **Bugs lógicos de migración:** Corrección de fallos tipográficos detectados en los Observers, como la asignación accidental de valores numéricos en campos de texto (`$character->name = 1;` en lugar de `$character->level = 1;`) al automatizar los valores por defecto.

## Reparto de Tareas (Práctica 2)
- **Jordi:** Vistas web de Autenticación (Formulario Login y Botón Logout), vistas web del CRUD de Ítems e implementación de la asignación de valores por defecto mediante Observers.
- **Pol:** Vistas web del CRUD de Personajes, implementación completa del sistema de subida y eliminación de ficheros en ítems (gestión de disco), y la refactorización de los logs en MongoDB para automatizarlos mediante Observers.
