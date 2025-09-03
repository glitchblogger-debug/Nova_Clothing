NOVA Clothing Shop - PHP MVC Skeleton
====================================

Quick start
-----------

1. Install dependencies
   - Ensure PHP >= 8.1 and Composer are installed
   - Run: `composer install`
2. Configure environment
   - Copy `.env` and adjust DB credentials
3. Serve the app
   - Point your web server to `public/` or run: `php -S 0.0.0.0:8080 -t public`

Project structure
-----------------
- `public/` front controller and assets entry
- `core/` lightweight framework (Router, Controller, Database)
- `app/Controllers/` app controllers
- `views/` layouts, partials, and pages
- `assets/` css, js, images

Next steps
----------
- Create database schema and models
- Implement auth, products, cart, checkout, admin