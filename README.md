# RPG Inventory API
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

##  Uso de IA
Herramientas usadas: Gemini(Pol)/ChatGPT(Jordi).

### Ámbitos de aplicación:

- Infraestructura y Backend (Jordi): Optimización de consultas SQL complejas (DB::raw, SUM, CASE) para el cálculo de inventario, lógica de filtrado en controladores, estados en Factories y configuración de integridad referencial en migraciones.
- Seguridad y Entorno (Pol): Configuración de Laravel Sanctum, depuración de errores de red entre servicios (MongoDB + Mongo Express), sincronización de drivers Eloquent para bases de datos NoSQL y resolución de dependencias en entornos WSL.

### Revisión y adaptación:
Cada cambio de configuración fue validado mediante la consola interactiva con Laravel Tinker y el acceso directo a la interfaz web de Mongo Express. Se verificó manualmente que la lógica de autenticación fuera compatible con Laravel 11 y se reconstruyeron archivos afectados por conflictos de Git siguiendo las directrices de la IA.

## Reparto de Tareas
Jordi: Responsable de la base de datos MySQL, arquitectura del proyecto y desarrollo de los CRUDs de personajes e ítems. Implementó la lógica de movimientos, el equipo del personaje y el sistema completo de Seeders y Factories.

Pol: Encargado de la seguridad mediante autenticación Sanctum, Roles y Policies, además de la validación con Form Requests. También la implementación el sistema de logs en MongoDB, el bonus de Soft Deletes, el inventario y la documentación final.
