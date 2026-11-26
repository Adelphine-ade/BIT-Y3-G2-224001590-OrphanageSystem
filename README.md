# CareBridge – Orphanage Management System

**Student:** Nishyirimbere Adelphine  
**Registration Number:** 224001590  
**Group:** 2  
**Project:** Orphanage Management System

## 1. Project overview

CareBridge is a PHP and MySQL web application for managing children, sponsors, donations and system user accounts in an orphanage. It includes authentication, role-based access, dashboard summaries, CRUD workflows, and asynchronous search using Fetch and JSON.

## 2. Technologies

- HTML5 and CSS3 (responsive layouts)
- Vanilla JavaScript (DOM, events and Fetch API)
- PHP (MVC-style controllers, models and views)
- MySQL with PDO and prepared statements
- JSON API endpoints
- Apache through XAMPP

## 3. Requirements

- XAMPP or equivalent PHP/MySQL environment
- PHP 8.0+ with PDO and PDO MySQL extensions
- MySQL 5.7+ or compatible MariaDB
- Modern web browser

## 4. Installation

1. Extract this project into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin/`.
4. Import `database/schema.sql`, then import `database/seed.sql` if demonstration records are wanted. These are intended for a fresh setup; back up existing data before importing into an existing database.
5. Open `config/database.php` and check the host, port, database name, username and password. The default local XAMPP values are host `127.0.0.1`, port `3306`, database `orphanage_system_db`, username `root`, and an empty password (change these if your local setup differs).
6. Visit `http://localhost/BIT-Y3-G2-224001590-OrphanageManagementSystem/public/`. If the extracted folder has a different name, update the URL accordingly.
7. Register the first account. The first registered account becomes the Main Administrator. Then log in.

Do not publish real database credentials or passwords in a public repository.

## 5. Project structure

```text
BIT-Y3-G2-224001590-OrphanageManagementSystem/
├── config/database.php
├── database/schema.sql
├── database/seed.sql
├── demo Video/                 # Place the final 2–3 minute demo video here
├── docs/
│   ├── TEST-PLAN.md
│   ├── PROJECT-REVIEW-GUIDE.md
│   └── evidence/
│       ├── 01-authentication/
│       ├── 02-dashboard/
│       ├── 03-database/
│       ├── 04-3NF/
│       ├── 05-CRUD/
│       ├── 06-api-ajax/
│       └── 07-security/
├── public/
│   ├── index.php
│   └── assets/{css,images,js}/
├── src/
│   ├── Controllers/
│   ├── Core/
│   ├── Models/
│   └── Views/
├── README.md
└── test_db.php
```

## 6. Database design

The database `orphanage_system_db` contains **four domain entities**—`children`, `sponsors`, `donations` and `users` (the authentication/account entity). The database design/evidence materials also distinguish the four operational domain tables from the users authentication table in the project brief; inspect `database/schema.sql` for the exact implemented schema.

| Table | Primary key | Purpose |
|---|---|---|
| `children` | `child_id` | Child details and admission information |
| `sponsors` | `sponsor_id` | Sponsor contact details |
| `donations` | `donation_id` | Donation details and links to sponsors/children |
| `users` | `user_id` | Login accounts, password hashes, roles and account status |

Relationships:

- `donations.sponsor_id` references `sponsors.sponsor_id` (required relationship).
- `donations.child_id` references `children.child_id` (nullable relationship).
- Deleting a sponsor with related donations is restricted (`ON DELETE RESTRICT`).
- Deleting a child sets the related donation's `child_id` to `NULL` (`ON DELETE SET NULL`).
- Foreign-key updates use `ON UPDATE CASCADE`.

The schema uses InnoDB, primary keys, a unique email constraint on users, and foreign keys. The normalization evidence is in `docs/evidence/04-3NF/`; the SQL schema is the authoritative definition of the implemented tables and constraints. The `users` table is not linked by a foreign key to the domain tables in the current schema; it is used for authentication and access control.

## 7. Main functionality

- **Authentication:** first-admin registration, login, logout, password hashing and verification, session handling and role checks.
- **Dashboard:** summary counts, donation totals and visual summaries.
- **Children:** create, list, update, delete and live search.
- **Sponsors:** create, list, update, delete (subject to linked-donation restrictions) and live search.
- **Donations:** create, list, update, delete and live search.
- **User management:** administrator functions for managing staff/admin accounts.

## 8. Routes and JSON endpoints

The front controller is `public/index.php`; routes use the `route` query parameter. Main routes include `home`, `login`, `register`, `logout`, `dashboard`, `children`, `sponsors`, `donations`, `users` and `profile`.

Authenticated JSON search endpoints:

- `api/children-search`
- `api/sponsors-search`
- `api/donations-search`

The browser-side search requests use Fetch and the PHP API returns JSON. The corresponding screenshots are in `docs/evidence/06-api-ajax/`.

## 9. Security controls

The source code includes:

- `password_hash()` for storing password hashes and `password_verify()` for login verification.
- PDO prepared statements for parameterised database queries.
- `htmlspecialchars()` through the shared escaping helper for HTML output.
- CSRF tokens and server-side token verification for protected POST operations.
- Server-side form validation.
- Authentication checks for protected routes and role-based authorisation.
- Session handling, including a 15-minute inactivity timeout.

Supporting screenshots are stored in `docs/evidence/07-security/`. Source code can be inspected in `src/Core/helpers.php`, `src/Controllers/`, and `src/Models/`.

## 10. Test plan and evidence

The test plan is `docs/TEST-PLAN.md`. It contains functional, validation, API, security and responsive test cases. Screenshots are organised by topic under `docs/evidence/`. A screenshot is supporting evidence; the test status should be recorded as passed only after the corresponding behaviour has actually been executed and checked.

See `docs/PROJECT-REVIEW-GUIDE.md` for a guided route through the source code, evidence folders and demonstration video location.

## 11. Demonstration video

The expected demonstration is **2–3 minutes**. Save the recorded video inside the project folder `demo Video/`. Suggested filename: `CareBridge-Demo.mp4`.

The supplied ZIP currently contains the `demo Video/` folder but no video file. After recording, put the video in that folder and confirm it appears in the final ZIP/repository. The project review guide explains what the video should show.

## 12. Possible future improvements

- Donation reports and export to PDF/Excel
- Email notifications
- Online donation payment integration
- Automated backup and recovery
- Deployment to secure production hosting

## 13. Conclusion

CareBridge demonstrates a PHP/MySQL orphanage management application with relational database design, CRUD workflows, asynchronous search, authentication and common web security controls.
