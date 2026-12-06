<<<<<<< HEAD
# CRM System (Laravel 12)

A complete CRM web application built with Laravel 12, MySQL (WAMP), Blade, Bootstrap 5, jQuery/AJAX, Chart.js, Spatie Roles & Permissions, and DomPDF.

## Modules
- Authentication (login, forgot/reset password, profile, change password, forced password change on first login)
- Dashboard with real metrics and charts
- Leads (CRUD, filters, CSV import/export, convert to customer/contact)
- Contacts, Customers, Companies
- Deals pipeline (Kanban drag/drop stage update) + deal CRUD
- Pipeline stages, opportunities
- Tasks, activities, calendar (FullCalendar)
- Products/categories
- Quotations & invoices (line items, totals, tax/discount, PDF export, status updates)
- Support tickets (comments/internal notes)
- Email templates + email activity log (real sending requires SMTP config in `.env`)
- Reports & CSV exports
- Users, roles/permissions, departments, teams
- Settings, notifications, audit logs

## Requirements (Windows / WAMP)
- WAMP Server (MySQL/MariaDB running)
- PHP 8.2+ (project tested with WAMP PHP 8.2.26)
- Composer
- Node.js/NPM (optional, for asset build; CDN assets are used by default)
- MySQL database: `crm_system`

## Quick Setup (WAMP)

1. **Start WAMP** and ensure MySQL/MariaDB is running.
2. Create database `crm_system` in phpMyAdmin (`http://localhost/phpmyadmin`), collation `utf8mb4_unicode_ci`.
3. Open PowerShell in the project folder:
   ```powershell
   cd "F:\Creative Brights Technology\CRM System"
   ```
4. Use WAMP PHP for commands (adjust path if needed):
   ```powershell
   $php = "C:\wamp64\bin\php\php8.2.26\php.exe"
   ```
5. Install dependencies (if not already installed):
   ```powershell
   & $php C:\path\to\composer.phar install
   ```
6. Environment:
   ```powershell
   Copy-Item .env.example .env   # only if .env does not exist
   & $php artisan key:generate
   ```
7. Configure `.env` (defaults for WAMP):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=crm_system
   DB_USERNAME=root
   DB_PASSWORD=
   ```
8. Run migrations and seed demo data:
   ```powershell
   & $php artisan migrate:fresh --seed
   & $php artisan storage:link
   ```
9. Serve the app:
   - **Option A (recommended for WAMP):** place project under `C:\wamp64\www` or configure a VirtualHost pointing document root to `public/`.
   - **Option B (Artisan dev server):**
     ```powershell
     & $php artisan serve
     ```
     Then open `http://127.0.0.1:8000`.

## Demo Credentials
- **Super Admin:** `admin@crm.test`
- **Password:** `Password@123`
- You will be required to change the password on first login.

Other seeded demo users (same password, must change on first login):
- `sales.manager@crm.test`
- `sales.rep@crm.test`
- `support@crm.test`
- `accountant@crm.test`

## Email (Optional)
Email logging works without SMTP. To send real emails, configure SMTP values in `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@example.com"
MAIL_FROM_NAME="CRM System"
```

## Useful Commands
```powershell
$php = "C:\wamp64\bin\php\php8.2.26\php.exe"
& $php artisan migrate:fresh --seed
& $php artisan route:list
& $php artisan test
& $php artisan storage:link
```

## Notes / Troubleshooting
- If you get MySQL connection errors, confirm WAMP MySQL/MariaDB is started and `.env` DB settings match.
- For permission issues on Windows, run terminal as Administrator if needed.
- The app uses DB-backed sessions/cache/queues by default (`SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`). Migrations create required tables.
- Uploaded avatars are stored in `storage/app/public` and exposed via `public/storage` (run `php artisan storage:link`).
- PDF export uses DomPDF. CSV import/export uses native PHP streams.

## Security
- CSRF protection enabled (Laravel default)
- Passwords hashed with bcrypt
- Role/permission-based access control (Spatie)
- Server-side validation and authorization checks
- Audit logs for key actions
=======
# Professional-CRM-System
A modern Professional CRM System built with Laravel, PHP, MySQL, Bootstrap 5, and JavaScript. Manage leads, customers, contacts, sales pipelines, tasks, quotations, invoices, support tickets, employees, and business analytics through a secure, responsive, and user-friendly dashboard.
>>>>>>> 755aff1e54e3d1297d83aa677841cfdeebaf0d74
