# Online Pharmacy Inventory System

Individual Web Programming project — Assignment No. 14.

**Student:** DUSABIMANA THEOPHILLE  
**Registration number:** 224010076

## Project scope
The system tracks medicines, stock, expiry dates and sales. It uses the four assigned entities: `users`, `medicines`, `suppliers` and `sales`.

## Technology and course alignment
- HTML5, CSS3 and responsive design
- Vanilla JavaScript and DOM events
- PHP sessions, includes, validation and MVC-style separation
- MySQL with primary keys, foreign keys and a normalized relational schema
- PDO prepared statements
- JSON endpoint for medicine search (`?route=api-medicines&q=...`)
- CSRF checks, `htmlspecialchars()`, password hashing and server-side validation

No Laravel, React, Vue, Bootstrap or other framework is used.

## Requirements
- PHP 8.1+ with PDO MySQL enabled
- MySQL 8+ or MariaDB
- Apache (XAMPP is suitable)

## Installation (XAMPP / Windows)
1. Copy the `pharmacy-inventory-system` folder into `C:\\xampp2\\htdocs\\` (or your XAMPP `htdocs` folder).
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open phpMyAdmin and import `database/schema.sql`.
4. Select the `pharmacy_inventory` database and import `database/seed.sql`.
5. Open `config/config.php` and set the database host, port, database name, username and password to match your MySQL setup.
6. Visit `http://localhost/pharmacy-inventory-system/public/`.
7. Create the first account. The first account becomes `admin`; later accounts are `staff`.
8. Sign in and test medicines, suppliers and sales.

If MySQL uses a non-default port, change the `port` value in `config/config.php`.

## Main routes
- `index.php?route=login` — sign in
- `index.php?route=register` — create an account
- `index.php?route=dashboard` — dashboard
- `index.php?route=medicines` — medicine list and search
- `index.php?route=medicine-form` — add medicine (admin)
- `index.php?route=suppliers` — supplier list
- `index.php?route=sales` — record sales and view history
- `index.php?route=api-medicines&q=para` — JSON medicine search (requires sign-in)

## Roles and CRUD scope
- Admin: create, read, update and delete medicines and suppliers; view sales; record sales.
- Staff: view inventory and suppliers; record sales; view sales history.
- Users can register and sign in; passwords are stored using `password_hash()`.
- Sales are recorded transactionally: stock is checked and reduced in the same transaction. Sale rows are retained as history and protected by foreign keys.

The assignment requires full CRUD on at least two domain entities; medicines and suppliers provide full CRUD. Users provide registration/login, while sales provide create/read workflows.

## Security notes
- All state-changing forms use POST and a CSRF token.
- SQL values are bound through PDO prepared statements.
- Output is escaped with `htmlspecialchars()` through the `e()` helper.
- Server-side validation is applied before database writes.
- Passwords use `password_hash()` and `password_verify()`.
- Database exceptions are logged server-side; generic errors are shown to users.

## Test evidence
Use `docs/test-plan.md` to execute and record at least 10 test cases. Capture screenshots of successful and failed cases, plus relevant database rows, for the final submission. Do not claim a test passed until you have run it in your environment.
