# 🌉 CareBridge – Orphanage Management System

<p align="center">
  **A Web-Based Orphanage Management Solution**
  
  Built with PHP, MySQL, HTML, CSS and JavaScript
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
  <img src="https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript">
  <img src="https://img.shields.io/badge/HTML5-Markup-E34F26?style=for-the-badge&logo=html5&logoColor=white" alt="HTML5">
  <img src="https://img.shields.io/badge/CSS3-Styling-1572B6?style=for-the-badge&logo=css3&logoColor=white" alt="CSS3">
</p>

---

## 📌 1. Project Information

| Detail | Description |
|---|---|
| **Project Name** | CareBridge – Orphanage Management System |
| **Student** | Nishyirimbere Adelphine |
| **Registration Number** | 224001590 |
| **Group** | 2 |
| **Project Type** | Web-Based Application |
| **Backend** | PHP |
| **Database** | MySQL |

## 📖 2. Project Overview

CareBridge is a web-based Orphanage Management System developed to help simplify and improve the management of orphanage activities.

The application provides a centralised platform for managing children, sponsors, donations, and system user accounts. It includes authentication, role-based access control, dashboard summaries, and management workflows.

The system also uses asynchronous search functionality through the JavaScript Fetch API and PHP JSON endpoints, allowing users to search records without reloading the entire page.

**The main goal** is to provide an organised, efficient, and secure way to manage important orphanage information.

## ✨ 3. Key Features

### 🔐 Authentication and User Management
- User registration and login.
- First registered account becomes the Main Administrator.
- Secure password hashing and verification.
- Session management and logout.
- Role-based access control.
- Administrator management of system accounts.

### 📊 Dashboard
- Overview of registered children.
- Sponsor and donation summaries.
- Donation totals and visual summaries.
- Centralised access to system features.

### 👧 Children Management
- Register new children.
- View children records.
- Update existing information.
- Delete records.
- Search records dynamically.

### 🤝 Sponsor Management
- Register sponsors.
- View and update sponsor information.
- Delete sponsors subject to related-donation restrictions.
- Search sponsors dynamically.

### 💰 Donation Management
- Record donations.
- View donation records.
- Update and delete donations.
- Associate donations with sponsors and, where applicable, children.
- Search donations dynamically.

### ⚡ Asynchronous Search
- Uses JavaScript Fetch API.
- Communicates with PHP JSON endpoints.
- Updates search results without a full page reload.

## 🛠️ 4. Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Application structure |
| CSS3 | Styling and responsive layouts |
| JavaScript | DOM manipulation, events and asynchronous requests |
| PHP | Backend application logic |
| MySQL | Relational database management |
| PDO | Secure database interaction |
| JSON | Communication between frontend and backend |
| Apache | Local web server |
| XAMPP | Local development environment |
| Git & GitHub | Version control and project hosting |

## ⚙️ 5. System Requirements

Before installing the application, ensure that you have:

- XAMPP or an equivalent PHP/MySQL development environment.
- PHP 8.0 or later.
- PDO and PDO MySQL extensions enabled.
- MySQL 5.7+ or compatible MariaDB.
- A modern web browser.

## 🚀 6. Installation and Setup

Follow these steps to run CareBridge locally.

**Step 1: Clone or download the repository**

Open your terminal and run:

```bash
git clone https://github.com/Adelphine-ade/BIT-Y3-G2-224001590-OrphanageSystem.git
```

Alternatively, download the repository as a ZIP file and extract it.

**Step 2: Move the project**

Place the extracted project folder inside:

```text
C:\xampp\htdocs\
```

**Step 3: Start XAMPP**

Open the XAMPP Control Panel and start:

- Apache
- MySQL

**Step 4: Create and import the database**

1. Open `http://localhost/phpmyadmin/`.
2. Select the Import option.
3. Import `database/schema.sql`.
4. Optionally import `database/seed.sql` to insert demonstration records.

> **Note:** These SQL files are intended for a fresh setup. Back up existing data before importing into an existing database.

**Step 5: Configure the database connection**

Open:

```text
config/database.php
```

Check the database connection settings.

Default local XAMPP configuration:

| Setting | Default value |
|---|---|
| Host | `127.0.0.1` |
| Port | `3306` |
| Database | `orphanage_system_db` |
| Username | `root` |
| Password | Empty |

Change these values if your local environment uses different settings.

**Step 6: Open the application**

Visit:

```text
http://localhost/BIT-Y3-G2-224001590-OrphanageSystem/public/
```

**Step 7: Register and log in**

- Register the first account.
- The first registered account becomes the Main Administrator.
- Log in to access the application dashboard and available features.

## 🗂️ 7. Project Structure

The project follows an MVC-style organisation, separating application configuration, controllers, models, views, and public assets.

```text
BIT-Y3-G2-224001590-OrphanageSystem/
│
├── config/
│   └── database.php
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── demo_Video/
│   └── CareBridge-Demo.mp4
│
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
│
├── public/
│   ├── index.php
│   └── assets/
│       ├── css/
│       ├── images/
│       └── js/
│
├── src/
│   ├── Controllers/
│   ├── Core/
│   ├── Models/
│   └── Views/
│
├── README.md
└── test_db.php
```

## 🗄️ 8. Database Design

The application uses a MySQL database named:

```text
orphanage_system_db
```

The database contains four main operational domain tables and one authentication/account table.

| Table | Primary Key | Description |
|---|---|---|
| `children` | `child_id` | Stores children's details and admission information. |
| `sponsors` | `sponsor_id` | Stores sponsor contact information. |
| `donations` | `donation_id` | Stores donation records and related references. |
| `users` | `user_id` | Stores user accounts, password hashes, roles and account status. |

### Database Relationships

- Each donation references a sponsor through `donations.sponsor_id`.
- A donation can optionally reference a child through `donations.child_id`.
- Deleting a sponsor with related donations is restricted using `ON DELETE RESTRICT`.
- Deleting a child sets the related donation's `child_id` to `NULL` using `ON DELETE SET NULL`.
- Foreign-key updates use `ON UPDATE CASCADE`.

### Database Design Considerations

The database implementation includes:

- Primary key constraints.
- Foreign key relationships.
- A unique email constraint for user accounts.
- InnoDB storage engine.
- Referential integrity.
- Database normalisation evidence.

The `users` table supports authentication and access control and is not directly linked to the operational domain tables through foreign keys in the current schema.

For the exact implemented database structure and constraints, refer to:

```text
database/schema.sql
```

Normalisation documentation and supporting evidence are available in:

```text
docs/evidence/04-3NF/
```

## 🔗 9. Application Routes and API Endpoints

The application uses `public/index.php` as its front controller. Routes are handled through the `route` query parameter.

### Main Application Routes

| Route | Function |
|---|---|
| `home` | Application home page |
| `login` | User login |
| `register` | User registration |
| `logout` | User logout |
| `dashboard` | Main dashboard |
| `children` | Children management |
| `sponsors` | Sponsor management |
| `donations` | Donation management |
| `users` | User management |
| `profile` | User profile |

### JSON Search Endpoints

The application provides authenticated search endpoints:

```text
api/children-search
api/sponsors-search
api/donations-search
```

These endpoints receive search requests from the frontend using JavaScript Fetch API and return matching results in JSON format.

Supporting screenshots are available in:

```text
docs/evidence/06-api-ajax/
```

## 🔒 10. Security Implementation

Security is an important part of the CareBridge application.

The source code includes the following security controls:

| Security Control | Implementation |
|---|---|
| Password Security | `password_hash()` and `password_verify()` |
| SQL Injection Prevention | PDO prepared statements |
| Output Protection | `htmlspecialchars()` through a shared escaping helper |
| CSRF Protection | CSRF tokens and server-side verification |
| Input Validation | Server-side form validation |
| Authentication | Session-based authentication |
| Authorisation | Role-based access checks |
| Session Security | 15-minute inactivity timeout |

Relevant implementation files include:

```text
src/Core/helpers.php
src/Controllers/
src/Models/
```

Security screenshots and supporting evidence are available in:

```text
docs/evidence/07-security/
```

## 🧪 11. Testing and Project Evidence

The project includes a test plan covering important application functionalities and security requirements.

The test plan is available at:

```text
docs/TEST-PLAN.md
```

It covers:

- Functional testing.
- Form validation.
- CRUD operations.
- API and asynchronous search testing.
- Authentication and authorisation.
- Security testing.
- Responsive interface testing.

Supporting screenshots are organised in:

```text
docs/evidence/
```

For a guided explanation of the source code, project evidence, and demonstration, refer to:

```text
docs/PROJECT-REVIEW-GUIDE.md
```

Test cases should only be marked as passed after the corresponding functionality has actually been executed and verified.

## 🎥 12. Project Demonstration

A demonstration video is included in the repository.

**Video location:**

```text
demo_Video/CareBridge-Demo.mp4
```

The demonstration presents the application and its main functionalities, including authentication, dashboard navigation, and management operations.

## 🔮 13. Future Improvements

Possible enhancements for future versions include:

- Generation of detailed donation reports.
- Exporting reports to PDF and Excel.
- Email notifications for important activities.
- Online donation payment integration.
- Automated database backup and recovery.
- Deployment to secure production hosting.
- Additional reporting and analytics features.

## 🎯 14. Project Conclusion

CareBridge demonstrates the development of a web-based Orphanage Management System using PHP and MySQL.

The project brings together relational database design, authentication, role-based access control, CRUD operations, asynchronous search, and common web security practices in one application.

It provides practical experience in backend development, database management, frontend development, application architecture, and software engineering.

---

## 👩‍💻 15. Developer

**Nishyirimbere Adelphine**

Business Information Technology Student  
University of Rwanda

**GitHub:** [Adelphine-ade](https://github.com/Adelphine-ade)

**Project Repository:** [CareBridge – Orphanage Management System](https://github.com/Adelphine-ade/BIT-Y3-G2-224001590-OrphanageSystem)

---

<p align="center">
  **CareBridge – Connecting Care, Building Hope.** 🌉
</p>
