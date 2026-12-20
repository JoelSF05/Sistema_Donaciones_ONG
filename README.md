# Sistema de Donaciones Uj Maya

## Informe breve

Aplicación web para gestionar donaciones económicas directas y donativos físicos de Uj Maya ONGD. Las personas participantes registran sus datos y adjuntan el comprobante de pago por QR o la fotografía del donativo. El equipo administrador revisa cada registro y lo aprueba o rechaza, enviando notificaciones por correo electrónico.

### Tecnologías y herramientas

- **PHP 8.2+ y Laravel 12:** lógica del servidor, rutas, validación, persistencia y correos.
- **Blade:** plantillas de donación, confirmación, administración y correos.
- **CSS y JavaScript:** diseño adaptable.
- **MySQL/MariaDB:** donaciones, donativos y administradores.
- **Composer y Artisan:** dependencias y tareas de Laravel.
- **SMTP:** envío de confirmaciones y avisos.
- **phpMyAdmin y cPanel:** administración de base de datos y despliegue en hosting.
- **PHPUnit:** pruebas automatizadas del flujo.

### Módulos principales

| Módulo | Responsabilidad |
| --- | --- |
| Inicio (`/`) | Presenta la información de la chocolatada, los centros de acopio y las formas de apoyar. Enlaza a la donación económica directa y al registro de donativos. |
| Donación directa (`/donar`) | Permite elegir S/ 5, 10, 15, 20 o 50, registrar los datos del donante y adjuntar el comprobante de pago. |
| Donativos (`/donativo`) | Permite registrar donativos físicos con fotografía. |
| Administración (`/admin`) | Verifica nombre y contraseña contra la tabla `administradores`; muestra métricas separadas para donaciones y donativos, y permite desplegar sus registros para revisar comprobantes/fotografías y aprobar o rechazar cada registro. |
| Correo | Envía agradecimientos o notificaciones de rechazo al procesar donaciones directas y agradecimientos al validar donativos. |
| Almacenamiento | Guarda comprobantes y fotografías en `storage/app/public/` y los sirve desde Laravel mediante enlaces temporales firmados. |

## Requisitos

- PHP 8.2 o superior con extensiones PDO MySQL, Fileinfo, Mbstring y OpenSSL.
- Composer 2.
- MySQL/MariaDB.

## Instalación local

```powershell
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

## Pruebas

```powershell
php artisan test
```
