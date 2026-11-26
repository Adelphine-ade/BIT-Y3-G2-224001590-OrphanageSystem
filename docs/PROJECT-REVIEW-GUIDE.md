# CareBridge – Project Review Guide

This guide shows where to find the main project files, how to start the application, where the testing evidence is stored, and where to find the demonstration recording.

## 1. Start the system

1. Extract the project folder into the XAMPP `htdocs` directory.
2. Start Apache and MySQL.
3. Import `database/schema.sql` into phpMyAdmin. Import `database/seed.sql` if sample records are required.
4. Check the local database settings in `config/database.php`.
5. Open `http://localhost/BIT-Y3-G2-224001590-OrphanageManagementSystem/public/` (adjust the folder name in the URL if it was renamed).
6. Register the first Main Administrator account, then sign in.

Detailed setup instructions are in the root `README.md`.

## 2. Source code guide

| What to inspect | Location |
|---|---|
| Database tables and relationships | `database/schema.sql` |
| Sample database records | `database/seed.sql` |
| Database connection | `config/database.php` |
| Front controller and route handling | `public/index.php` |
| Authentication and login verification | `src/Controllers/AuthController.php` |
| Shared escaping and CSRF helpers | `src/Core/helpers.php` |
| Child, sponsor and donation logic | `src/Controllers/` and `src/Models/` |
| JSON search endpoints | `src/Controllers/ApiController.php` and `public/index.php` |
| HTML/PHP pages | `src/Views/` |
| JavaScript and CSS assets | `public/assets/js/` and `public/assets/css/` |

## 3. Evidence folder guide

All captured screenshots are under `docs/evidence/`:

| Folder | Evidence topic |
|---|---|
| `01-authentication/` | Registration, successful/invalid login, password hash storage and logout |
| `02-dashboard/` | Dashboard, charts and responsive layout |
| `03-database/` | Four domain entities, primary keys, foreign keys, relationships and users table |
| `04-3NF/` | Normalisation explanation/evidence for 1NF, 2NF and 3NF |
| `05-CRUD/` | Children read/update/delete and sponsor create/read/delete restriction evidence |
| `06-api-ajax/` | Live search, Fetch Network request and JSON response; additional entity search captures |
| `07-security/` | CSRF rejection, XSS escaping, prepared statements, session protection/timeout and password hashing/verification |

The test cases and evidence mapping are in `docs/TEST-PLAN.md`. Screenshots support the review; where a test requires observing behaviour, run the application and verify it directly.

## 4. Demonstration video location

The required 2–3 minute system demonstration video should be placed in the project-root folder:

`demo Video/`

Recommended filename:

`CareBridge-Demo.mp4`

**Important:** The project ZIP supplied for this update contains the `demo Video/` folder, but it is currently empty. After recording the video, copy it into that folder and include it in the final ZIP/repository. Do not leave only a shortcut or a link to a video stored elsewhere.

## 5. Suggested 2–3 minute demonstration sequence

- **0:00–0:20** – Show the public home page and introduce CareBridge.
- **0:20–0:40** – Sign in and show the dashboard summary.
- **0:40–1:10** – Demonstrate child and sponsor records, including one create or update action.
- **1:10–1:35** – Show a donation record and its sponsor/child association.
- **1:35–1:55** – Demonstrate live search; show that results update without a full page reload.
- **1:55–2:20** – Briefly show a security example, such as invalid CSRF rejection or escaped XSS input, and mention password hashing/session protection.
- **2:20–2:40** – Show the database/evidence folder and conclude.

Keep the recording within the required 2–3 minute duration. Use fictional demonstration data and avoid showing real passwords or private information.
