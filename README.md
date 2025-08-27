# Empresas API (Laravel)

## Requisitos
- PHP 8.1+
- Composer
- SQL Server
- Node

## Instalación
1. `composer install`
2. Copiar `.env.example` a `.env` y configurar la BD
3. `php artisan key:generate`
4. `php artisan migrate`
5. `php artisan serve`

## Endpoints
- POST `/api/empresas` crear
- PUT `/api/empresas/{nit}` actualizar
- GET `/api/empresas/{nit}` obtener
- GET `/api/empresas` listar
- DELETE `/api/empresas/inactivas` eliminar inactivas

## Tests
`php artisan test`
