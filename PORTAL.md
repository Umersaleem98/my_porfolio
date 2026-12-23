# Portfolio and orders

Serve only public/ through HTTPS. Use PHP 8.2 or later with the Laravel extensions, PDO SQLite, Fileinfo and Zip for Word documents. Set upload_max_filesize to at least 5M and post_max_size above 5M. Keep storage and bootstrap/cache writable by PHP.

## Local installation

1. Install dependencies with `composer install`. Copy .env.example to .env and run `php artisan key:generate`.
2. Create an empty database/database.sqlite and run `php artisan migrate`.
3. Set PORTAL_INITIAL_PASSWORD in the private local .env and run `php artisan db:seed --class=PortalSeeder`. Remove that setting after seeding. Existing accounts are left alone.
4. Start `php artisan serve`. Visit /admin/login with admin@gmail.com and change the initial password. Local mail is logged by default. Treat logs as private.

## Hosting

Use APP_ENV=production, APP_DEBUG=false, a unique APP_KEY, an HTTPS APP_URL, SESSION_SECURE_COOKIE=true, SESSION_DRIVER=file and CACHE_STORE=file. Use MAIL_MAILER=smtp with authenticated server settings or MAIL_MAILER=native for a configured PHP mail relay. For initial production setup, supply PORTAL_INITIAL_PASSWORD through the process environment with at least 20 random characters and run the seeder with --force. Never commit credentials.

For a fresh installation inquiries use database/database.sqlite by default. Set INQUIRY_DATABASE to a separate absolute SQLite path if needed. The existing MWHoster release uses SHARED_INQUIRIES=true to keep using the original portfolio inbox. Preserve the environment, both databases, storage/app/portfolio and storage/app/order-documents on every upgrade. Use incremental migrations and never run migrate:fresh on hosting.

Customers submit /order and check /track using the tracking ID and email. Orders accept a single optional PDF, DOCX or TXT up to 5 MB. Documents stay outside the web root. Only administrators can download them. Scan untrusted documents before opening. Order event history records notification handoff and supports retry for failed messages.
