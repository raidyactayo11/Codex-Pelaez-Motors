# PELAEZ MOTORS S.A.C.

Sistema web para taller mecanico automotriz desarrollado con Laravel 12, PHP 8, MySQL, Bootstrap 5, Blade y JavaScript.

## Instalacion local con XAMPP

1. Crear la base de datos `pelaez_motors` en phpMyAdmin.
2. Copiar `.env.example` como `.env`.
3. Ejecutar:

```bash
composer install
npm install
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve
```

## Usuario inicial

- Email: `admin@pelaezmotors.test`
- Contrasena: `password123`

## Modulos

- Autenticacion y usuarios con roles.
- Clientes.
- Tecnicos.
- Repuestos con control de stock.
- Ordenes de servicio con repuestos utilizados.
- Ventas independientes o asociadas a ordenes.
- Pagos y comprobante interno.
- Informes tecnicos desde ordenes finalizadas.
- Dashboard y reportes.
