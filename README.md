# Integrated Detainee Justice Tracking System (IDJTS)

**A Laravel web application for tracking detainees and their justice-process records at the Luzira Prison Complex, Uganda.**

[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![Database](https://img.shields.io/badge/Database-MySQL%20%7C%20SQLite-4479A1?logo=mysql&logoColor=white)](#5-database-design)
[![Tests](https://img.shields.io/badge/PHPUnit-69%20tests-brightgreen)](#13-testing)
[![Status](https://img.shields.io/badge/Status-Academic%20prototype-orange)](#14-project-status)

> **Academic project.** Developed for the *Information Technology Project Development (ITPD)* course unit, Bachelor of Business Computing (Year Three), Makerere University Business School (MUBS). The system runs on demonstration data. The exchange with the external justice systems is **simulated** (see [Section 7](#7-interoperability-pmis-eccmis-procamis)).

---

## Table of Contents

1. [Introduction](#1-introduction)
2. [Implemented Features](#2-implemented-features)
3. [Technology Stack](#3-technology-stack)
4. [System Architecture](#4-system-architecture)
5. [Database Design](#5-database-design)
6. [User Roles, Permissions and Authentication](#6-user-roles-permissions-and-authentication)
7. [Interoperability (PMIS, ECCMIS, PROCAMIS)](#7-interoperability-pmis-eccmis-procamis)
8. [System Requirements](#8-system-requirements)
9. [Installation and Configuration](#9-installation-and-configuration)
10. [Environment Variables](#10-environment-variables)
11. [Using the System](#11-using-the-system)
12. [Scheduled Jobs and Artisan Commands](#12-scheduled-jobs-and-artisan-commands)
13. [Testing](#13-testing)
14. [Project Status](#14-project-status)
15. [Project Structure](#15-project-structure)
16. [Troubleshooting](#16-troubleshooting)
17. [Contributing](#17-contributing)
18. [Project Team and Credits](#18-project-team-and-credits)
19. [License](#19-license)

---

## 1. Introduction

### Purpose

The IDJTS gives Luzira Prison staff, court registry staff, prosecutors and legal aid providers one shared, role-controlled application for following a detainee from admission, through court appearances and transfers, to release. It is designed to **complement** the existing PMIS, ECCMIS and PROCAMIS systems, not replace them.

### Problem addressed

Detainee, case, court and release information is held in separate institutional systems and paper registers. This leads to repeated data entry, inconsistent records, missed court dates and weak monitoring of how long people stay on remand. Uganda's prison population is well above official capacity, and a large share of inmates are on remand, so timely tracking of the justice process matters.

### Objectives

1. Study and analyse how detainee and justice information is currently recorded and the challenges involved.
2. Design an integrated system for detainee records, court cases, appearances, transfers, notifications and releases.
3. Develop a working prototype with custody tracking, role-based access control and an audit trail.
4. Test and evaluate the prototype.

---

## 2. Implemented Features

Everything below exists in the source code (routes, controllers, models, views and migrations).

| Module | What it does |
|---|---|
| **Authentication** | Email and password login, optional "remember me", session regeneration, logout. Deactivated accounts cannot log in and are signed out on their next request. Logins and logouts are written to the audit trail. |
| **User administration** | Administrators create, edit, activate, deactivate and reset passwords for accounts. Accounts are deactivated, never deleted. An administrator cannot deactivate themselves, change their own role, or remove the last active administrator. |
| **Dashboard** | Custody counts, remand percentage, remand alerts, hearings in the next 7 days and station occupancy, filtered by role. |
| **Detainee register** | Admission form, search by prison number, NIN or name, filters by station, custody status and gender, paginated list (15 per page), detainee profile, edit, soft delete, and linking a detainee to a court case. |
| **Court cases** | Register and edit cases (Capital or Non-Capital, charge, prosecution and defence details, case status) and assign a legal aid provider. |
| **Court appearances** | Schedule appearances, view the court calendar, record outcomes (produced, not produced for several reasons, or adjourned) and automatically create the next appearance when a next date is entered. Printable production sheet (browser print). |
| **Remand Watch (Article 23(6))** | Classifies remand detainees as within limits, warning, critical or overdue (see [Remand rules](#remand-rules)). Administrators can resend overdue alerts. |
| **Transfers** | Request a transfer between stations and update its status (Pending Approval, In Transit, Completed, Cancelled). Completing a transfer moves the detainee to the new station. |
| **Releases** | Execute a discharge with release type, warrant details and notes. The detainee is marked *Discharged*. |
| **Notifications** | In-app notifications addressed to a user or a role, with an inbox, mark as read and mark all as read. |
| **Audit trail** | Records who did what, in which module and when. Entries cannot be edited or deleted by any user. |
| **Interoperability hub (simulated)** | Simulated exchange with ECCMIS, PROCAMIS and PMIS, logged in `interop_logs`. |
| **Access control** | Seven roles with permissions enforced on every route by the server. Legal aid providers see only their own clients. |

### Remand rules

Implemented in `app/Models/Detainee.php`. Days are counted from `remand_start_date` for detainees in *Remand* status.

| Case category | Limit | Warning or critical from | Overdue from |
|---|---|---|---|
| Non-Capital | 60 days | Warning at day 45 | Day 60 |
| Capital | 180 days | Critical at day 120 | Day 180 |

These rules are a simplification used to **flag cases for officer review**. They do not decide bail or entitlement to release, and should be validated by legal professionals before real use.

---

## 3. Technology Stack

Taken from `composer.json`, `package.json`, `vite.config.js` and `phpunit.xml`.

| Layer | Technology |
|---|---|
| Language | PHP 8.3 or higher (`"php": "^8.3"`) |
| Framework | Laravel 13 (`laravel/framework ^13.17`) |
| Templating | Laravel Blade views |
| Frontend assets | Plain CSS and JavaScript served from `public/css/app.css` and `public/js/app.js` |
| Build tooling (configured) | Vite 8, Tailwind CSS 4 and `laravel-vite-plugin`. The Blade views do **not** load Vite output, so a build step is not needed to run the system. |
| Database | MySQL (used in development) or SQLite. Switch with `DB_CONNECTION`. |
| Sessions, cache, queue | Database drivers (`SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` = `database` in `.env.example`) |
| Testing | PHPUnit 12 with Laravel's test tools (in-memory SQLite) |
| Dev packages | `laravel/tinker`, `laravel/pint` (code style), `laravel/pail`, `laravel/boost`, `laravel/pao`, `fakerphp/faker`, `mockery/mockery`, `nunomaduro/collision` |

---

## 4. System Architecture

The system is a **server-rendered monolith** using the Laravel MVC pattern. There is no separate API or single-page frontend.

```
Browser
   |  HTTP (forms, links)
   v
routes/web.php ──> middleware: auth, active, can:<ability>
   |
   v
Controllers (app/Http/Controllers)  ──>  Services (app/Services/JusticeNotifier.php)
   |                                          |
   v                                          v
Models (app/Models)  <────────────  Notifications, audit logging
   |   business rules: remand status, legal-aid scoping, audit immutability
   v
Database (MySQL or SQLite) via migrations
   ^
   |
Blade views (resources/views) + public/css/app.css + public/js/app.js
```

How the parts work together:

- **Routing and middleware.** Every route except login sits behind `auth` and `active`. Each module route also has `can:<ability>`. A user without the ability receives a 403 page, even if they type the address by hand.
- **Single permission map.** `AppServiceProvider::ABILITIES` lists each ability and the roles allowed. Routes use it through `can:` middleware and views through `@can`.
- **Models hold the business rules.** The remand classification lives in `Detainee`, the legal aid "own clients only" filters are `visibleTo($user)` scopes on the models, and `AuditLog` refuses updates and deletes.
- **Services.** `JusticeNotifier` creates all notifications and runs the remand checks.
- **Scheduled commands.** `remand:notify` (daily 06:00) and `audit:purge` (daily 02:00), declared in `routes/console.php`.
- **Views.** Blade templates in `resources/views`, using one layout (`layouts/app.blade.php`) and a standalone login page.

---

## 5. Database Design

Defined by the migrations in `database/migrations`. The application's own tables:

| Table | Purpose | Key columns |
|---|---|---|
| `users` | System accounts | `name`, `email` (unique), `password` (hashed), `role`, `station_id`, `badge_number`, `phone_number`, `institution`, `is_active` |
| `stations` | Luzira stations | `name`, `code` (unique), `capacity`, `security_level`, `officer_in_charge` |
| `detainees` | Detainee register | `prison_number` (unique), `national_id_nin`, names, `gender`, `date_of_birth`, `admission_date`, `remand_start_date`, `station_id`, `cell_block`, `custody_status` (Remand, Convicted, Transferred, Discharged), soft deletes |
| `court_cases` | Court cases | `case_number` (unique), `court_name`, `offense_category` (Capital, Non-Capital), `charge_title`, `case_status`, `has_legal_aid`, `legal_aid_user_id` |
| `case_detainees` | Links detainees and cases (many to many) | `court_case_id`, `detainee_id`, `plea`, `remand_warrant_number`, `remand_date` |
| `court_appearances` | Hearings and production | `appearance_date`, `hearing_type`, `appearance_status`, `adjournment_reason`, `next_appearance_date`, `outcome_notes` |
| `transfers` | Station transfers | `detainee_id`, `from_station_id`, `to_station_id`, `transfer_date`, `status` |
| `releases` | Discharges | `detainee_id`, `court_case_id`, `release_date`, `release_type`, `release_warrant_number` |
| `notifications` | In-app notifications | `user_id` or `target_role`, `title`, `message`, `category`, `priority`, `is_read` |
| `audit_logs` | Immutable audit trail | `user_id`, `user_name`, `user_role`, `action`, `module`, `record_id`, `description`, `ip_address`, `legal_hold` |
| `interop_logs` | Simulated external exchanges | `external_system`, `direction`, `event_type`, `reference_number`, `payload`, `status` |
| `remand_alert_dispatches` | Ensures each alert stage is sent once per remand period | `detainee_id`, `level` (warning, critical, overdue), `remand_start_date` |

Laravel framework tables are also created: `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches` and `failed_jobs`.

---

## 6. User Roles, Permissions and Authentication

### Authentication

- Email and password login through `AuthController`. Passwords are hashed.
- Only accounts with `is_active = true` can log in. The `EnsureUserIsActive` middleware signs out a deactivated user on their next request.
- The session is regenerated at login and invalidated at logout. Login and logout are audited.
- There is no self-registration. Accounts are created by an administrator. There is no password-reset email feature (see [Project Status](#14-project-status)).

### Roles

| Role key | Display name |
|---|---|
| `admin` | Prison Administrator |
| `records_officer` | Records & Admission Officer |
| `court_liaison` | Court Liaison & Escort Officer |
| `it_officer` | ICT & PMIS Officer |
| `court_registry` | Judiciary / Court Registry |
| `state_attorney` | ODPP / State Attorney |
| `legal_aid` | Legal Aid Provider |

### Permission matrix

Source: `AppServiceProvider::ABILITIES`. A dash means no access. Legal aid providers see only their own clients where marked.

| Action | Admin | Records | Court liaison | ICT | Court registry | State attorney | Legal aid |
|---|:-:|:-:|:-:|:-:|:-:|:-:|:-:|
| Manage user accounts | Yes | - | - | - | - | - | - |
| View detainees | Yes | Yes | Yes | Yes | - | Yes | Own clients |
| Admit / edit detainee, link case | Yes | Yes | - | - | - | - | - |
| Delete detainee (soft delete) | Yes | - | - | - | - | - | - |
| View cases | Yes | Yes | Yes | - | Yes | Yes | Own clients |
| Create / edit cases | Yes | - | - | - | Yes | - | - |
| View court appearances | Yes | - | Yes | - | Yes | Yes | Own clients |
| Schedule appearances | Yes | - | Yes | - | - | - | - |
| Record hearing outcome | Yes | - | Yes | - | Yes | - | - |
| View transfers | Yes | Yes | Yes | - | - | - | - |
| Request transfer | Yes | Yes | - | - | - | - | - |
| Update transfer status | Yes | - | Yes | - | - | - | - |
| View releases | Yes | Yes | - | - | - | - | Own clients |
| Execute release | Yes | Yes | - | - | - | - | - |
| View Remand Watch | Yes | Yes | Yes | Yes | Yes | Yes | Own clients |
| Resend remand alerts | Yes | - | - | - | - | - | - |
| View interoperability hub | Yes | - | - | Yes | Yes | - | - |
| Run interoperability sync | Yes | - | - | Yes | - | - | - |
| View audit trail | Yes | - | - | Yes | - | - | - |
| Edit or delete audit entries | Nobody | | | | | | |

More detail is in [`ACCESS_CONTROL.md`](ACCESS_CONTROL.md).

---

## 7. Interoperability (PMIS, ECCMIS, PROCAMIS)

> **Status: simulated only.** The system does **not** call any real PMIS, ECCMIS or PROCAMIS interface. No external endpoints, credentials or API clients exist in the project. The hub demonstrates the intended data flow.

Implemented in `InteroperabilityController`. Each action writes a record to `interop_logs` and an `INTEROP_SYNC` entry to the audit trail.

| System | Simulated action | What actually happens |
|---|---|---|
| **ECCMIS** (Judiciary) | Pull hearing cause list | Creates up to 3 court appearances on open cases with a random date 2 to 10 days ahead, labelled *ECCMIS Synchronized Hearing*. |
| **PROCAMIS** (ODPP) | Pull prosecution data | Writes a log entry with fixed sample data. No case data is changed. |
| **PMIS** (Prisons Headquarters) | Push custody roll | Counts detainees in Remand or Convicted status and logs the count as a simulated push. |

**Not implemented:** real API connections, authentication to external systems, scheduled synchronisation, data mapping from real systems, and error handling for network failures. The `detainees.biometric_reference` column is a placeholder for a simulated PMIS biometric token and is not used by any feature.

Note: in this project PMIS refers to the Uganda Prisons Service's information system, as named in the source code.

---

## 8. System Requirements

| Requirement | Details |
|---|---|
| PHP | 8.3 or higher, with the usual Laravel extensions: `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pcre`, `pdo`, `session`, `tokenizer`, `xml`, plus `pdo_mysql` (MySQL) or `pdo_sqlite` (SQLite and running the tests) |
| Composer | Version 2 |
| Database | MySQL 8 (or MariaDB equivalent), **or** SQLite |
| Web server | PHP's built-in server (`php artisan serve`) is enough for development |
| Node.js and npm | **Optional.** Only needed to rebuild the Vite/Tailwind assets, which the Blade views do not use |
| Operating system | Windows, macOS or Linux. Local stacks such as XAMPP or Laragon work well on Windows. |
| Browser | A current version of Chrome, Edge, Firefox or Safari |

Check your versions:

```bash
php -v
composer -V
mysql --version
```

---

## 9. Installation and Configuration

All commands are run in a terminal inside the project folder.

### Step 1: Get the project

```bash
# If you have the repository URL
git clone <repository-url>
cd <project-folder>

# Or unzip the submitted archive and open a terminal in the extracted folder
```

### Step 2: Install PHP dependencies

```bash
composer install
```

### Step 3: Create the environment file

```bash
# macOS / Linux / Git Bash
cp .env.example .env

# Windows PowerShell or Command Prompt
copy .env.example .env
```

### Step 4: Generate the application key

```bash
php artisan key:generate
```

### Step 5: Configure the database

Choose **one** option.

#### Option A: MySQL (recommended, used in development)

1. Start MySQL (XAMPP, Laragon, or a MySQL service).
2. Create an empty database. Database names are case-sensitive on Linux, so use the same spelling in `.env`.

   ```sql
   CREATE DATABASE idjts-luzira-db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. Open `.env` and set the database block (remove the `#` from the commented lines):

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=idjts-luzira-db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

#### Option B: SQLite (no database server needed)

`.env.example` already uses `DB_CONNECTION=sqlite`. Create the database file if it does not exist:

```bash
# macOS / Linux / Git Bash
touch database/database.sqlite

# Windows PowerShell
New-Item -ItemType File database/database.sqlite
```

### Step 6: Create the tables and load demonstration data

```bash
php artisan migrate --seed
```

This creates all tables and runs `database/seeders/DatabaseSeeder.php`, which adds three stations, seven demonstration user accounts, and sample detainees, cases, appearances, transfers, releases and notifications.

> **Warning:** `php artisan migrate:fresh --seed` drops **all** tables and reloads the demonstration data. Use it only when you want a clean reset. Remand days are calculated relative to the day you seed, so re-seed on the day of a demonstration.

*Alternative:* if a database dump (`.sql` file) was supplied with the project, you can import it instead of running the seeder:

```bash
mysql -u your_mysql_username -p idjts-luzira-db < idjts_database.sql
```

### Step 7: Start the application

```bash
php artisan serve
```

Open **http://localhost:8000** in your browser. If the port is busy, use `php artisan serve --port=8001`.

### Step 8 (optional): Start the scheduler

Remand alerts and audit retention run as scheduled jobs. For local use, keep this running in a second terminal:

```bash
php artisan schedule:work
```

On a server, add the standard cron entry instead:

```cron
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

### Step 9 (optional): Rebuild frontend assets

Not required to run the system. The pages load `public/css/app.css` and `public/js/app.js` directly. If you change the Vite/Tailwind sources in `resources/css` and `resources/js`:

```bash
npm install
npm run build
```

### Quick start summary

```bash
composer install
cp .env.example .env            # Windows: copy .env.example .env
php artisan key:generate
# edit .env: set the database (see Step 5)
php artisan migrate --seed
php artisan serve
```

---

## 10. Environment Variables

All variables are listed in `.env.example`. The ones you will most likely change:

| Variable | Default in `.env.example` | Notes |
|---|---|---|
| `APP_NAME` | `Laravel` | Application name. |
| `APP_ENV` | `local` | Use `production` only for a real deployment. |
| `APP_KEY` | empty | Filled by `php artisan key:generate`. Never commit or share it. |
| `APP_DEBUG` | `true` | Set to `false` outside development. |
| `APP_URL` | `http://localhost:8000` | Match the address you serve from. |
| `DB_CONNECTION` | `sqlite` | Set to `mysql` for MySQL. |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | commented out | Needed for MySQL. |
| `SESSION_DRIVER` | `database` | Requires the `sessions` table (created by migrations). |
| `CACHE_STORE` | `database` | Requires the `cache` table (created by migrations). |
| `QUEUE_CONNECTION` | `database` | No queued jobs are used by the application features. |
| `MAIL_MAILER` | `log` | Mail is not used by any feature. |
| `AUDIT_RETENTION_YEARS` | not in `.env.example` (defaults to `7` in `config/idjts.php`) | Add it to `.env` to change how long audit entries are kept. |

Never commit your real `.env` file or share its values.

---

## 11. Using the System

### Sign in

Open `http://localhost:8000`. You are redirected to the login page. After the seeder has run, these demonstration accounts exist:

| Role | Email |
|---|---|
| Prison Administrator | `admin@luzira.go.ug` |
| Records & Admission Officer | `records@luzira.go.ug` |
| Court Liaison & Escort Officer | `escort@luzira.go.ug` |
| ICT & PMIS Officer | `it@luzira.go.ug` |
| Judiciary / Court Registry | `court@judiciary.go.ug` |
| ODPP / State Attorney | `prosecutor@dpp.go.ug` |
| Legal Aid Provider | `defense@legalaid.ug` |

The demonstration password is set in `database/seeders/DatabaseSeeder.php`. These are demonstration accounts with invented data. **Change or remove them before any real use.**

### Suggested walkthrough

1. **Dashboard** (any role): review custody counts, remand alerts and upcoming hearings.
2. **Admit a detainee** (Records Officer): *Detainees* > *Admit*, fill the form, save, then open the profile and link a case.
3. **Court cases and appearances** (Court Liaison or Registry): schedule an appearance, then record its outcome. Entering a next date creates the next appearance automatically.
4. **Remand Watch**: see who is within limits, in warning, critical or overdue. The administrator can resend overdue alerts.
5. **Transfers and releases**: request a transfer and move it through its statuses. Execute a discharge to mark a detainee as discharged.
6. **Notifications**: open the bell or the notifications page to read and clear alerts.
7. **Interoperability** (ICT Officer or Administrator): run the simulated ECCMIS, PROCAMIS and PMIS exchanges and view the log.
8. **Audit trail** (Administrator or ICT Officer): review the record of actions. There is no edit or delete option.
9. **Access control**: sign in as the Legal Aid Provider and try an address such as `/users`. The system returns the *Access Denied* page.

---

## 12. Scheduled Jobs and Artisan Commands

| Command | Schedule | Purpose |
|---|---|---|
| `php artisan remand:notify` | Daily at 06:00 | Sends remand warning, critical and overdue notifications, once per stage per remand period. |
| `php artisan audit:purge` | Daily at 02:00 | Removes audit entries older than the retention period (default 7 years), skipping entries under legal hold. Writes an `AUDIT_PURGE` entry. |
| `php artisan audit:purge --dry-run` | Manual | Shows how many entries would be removed, without deleting anything. |

Remand alerts are also checked immediately when a detainee is admitted or updated, or when a case is linked.

---

## 13. Testing

The suite has **69 tests**: 67 feature tests written for the project plus 2 default Laravel example tests.

```bash
php artisan test
# or
composer test
```

For a readable list of every test by name:

```bash
php artisan test --testdox
```

| Test class | Focus |
|---|---|
| `AccessControlTest` | Role permissions on routes |
| `LegalAidScopingTest` | Legal aid providers see only their own clients |
| `UserManagementTest` | Account creation, deactivation, reactivation, password reset by an admin |
| `AuditLogRetentionTest` | Audit immutability, retention purge and legal hold |
| `AutomaticNotificationsTest` | Automatic remand, transfer, discharge and appearance notifications |
| `DetaineeJusticeTrackingTest` | Core detainee, case, appearance, transfer and release workflows |

The tests use an **in-memory SQLite database** (see `phpunit.xml`), so they do not read or change your MySQL data. They need the PHP `pdo_sqlite` extension.

---

## 14. Project Status

**Overall: working academic prototype.**

| Area | Status |
|---|---|
| Authentication, roles and permissions | Implemented |
| User administration | Implemented |
| Detainee, case, appearance, transfer and release modules | Implemented |
| Remand Watch and automatic remand alerts | Implemented (rules need legal validation) |
| In-app notifications | Implemented |
| Immutable audit trail with retention | Implemented |
| Automated tests | Implemented (69 passing) |
| PMIS, ECCMIS and PROCAMIS interoperability | **Simulated only** |
| Real API integration with external systems | Not implemented (planned future work) |
| Email or SMS notifications | Not implemented |
| Detainee photo upload | Not implemented (a `photo_path` column exists but no feature uses it) |
| Password reset by email, two-factor authentication | Not implemented |
| REST API | Not implemented |
| Report export to PDF or Excel | Not implemented (the production sheet is printed from the browser) |
| User evaluation with prison and justice officers | Designed but not conducted |
| Production hardening (secure hosting, data protection review, stronger credentials) | Not done |

### Known limitations

- Data is demonstration data. No real detainee records are included.
- The demonstration accounts share a seeded password and must not be used in production.
- The remand rule is a simplified reading of Article 23(6) intended to flag cases for review.

---

## 15. Project Structure

```
.
├── app/
│   ├── Console/Commands/        # SendRemandAlerts (remand:notify), PurgeExpiredAuditLogs (audit:purge)
│   ├── Http/
│   │   ├── Controllers/         # Auth, Dashboard, Detainee, CourtCase, CourtAppearance,
│   │   │                        # RemandWatch, Transfer, Release, Interoperability,
│   │   │                        # AuditLog, Notification, User
│   │   └── Middleware/          # EnsureUserIsActive
│   ├── Models/                  # User, Station, Detainee, CourtCase, CourtAppearance, Transfer,
│   │   │                        # Release, Notification, AuditLog, InteropLog
│   │   └── Builders/            # AuditLogBuilder (blocks bulk updates and deletes)
│   ├── Providers/               # AppServiceProvider (role and permission map)
│   └── Services/                # JusticeNotifier
├── bootstrap/app.php            # Routing and middleware alias setup
├── config/
│   └── idjts.php                # Audit retention setting
├── database/
│   ├── migrations/              # Table definitions
│   ├── seeders/DatabaseSeeder.php   # Demonstration data
│   └── factories/
├── public/                      # Web root: css/app.css, js/app.js, images/, index.php
├── resources/
│   ├── views/                   # Blade views by module (+ layouts, auth, errors)
│   ├── css/  js/                # Vite/Tailwind sources (not loaded by the views)
├── routes/
│   ├── web.php                  # All application routes
│   └── console.php              # Scheduled commands
├── tests/Feature/               # Automated tests
├── ACCESS_CONTROL.md            # Access control, notification and audit documentation
├── composer.json  package.json  vite.config.js  phpunit.xml
├── .env.example                 # Environment template
├── AGENTS.md  CLAUDE.md  boost.json   # AI assistant guideline files (development tooling)
└── README.md
```

---

## 16. Troubleshooting

| Problem | Likely cause and fix |
|---|---|
| `composer install` fails or says the PHP version is too low | The project needs PHP 8.3 or higher. Check with `php -v` and use a newer PHP. |
| `No application encryption key has been specified` | Run `php artisan key:generate`. |
| `SQLSTATE[HY000] [1049] Unknown database` | The database does not exist. Create it (Step 5) and check `DB_DATABASE` in `.env`. |
| `SQLSTATE[HY000] [1045] Access denied` | Wrong `DB_USERNAME` or `DB_PASSWORD` in `.env`. |
| `could not find driver` | Enable `pdo_mysql` (MySQL) or `pdo_sqlite` (SQLite) in `php.ini`, then restart the terminal. |
| `Connection refused` to MySQL | MySQL is not running, or `DB_HOST` and `DB_PORT` are wrong. Start MySQL. |
| `Base table or view not found: sessions` (or `cache`) | Migrations have not run. Run `php artisan migrate`. |
| Cannot log in with a demonstration account | The seeder has not run. Run `php artisan migrate --seed`. For a clean reset use `php artisan migrate:fresh --seed`. |
| Changes to `.env` do not take effect | Run `php artisan config:clear`, then restart `php artisan serve`. |
| Remand statuses look different from the documentation | Remand days are counted from the day of seeding. Re-seed on the day you need them. |
| Port 8000 already in use | `php artisan serve --port=8001` |
| Pages look unstyled or images are missing | Check that `public/css/app.css`, `public/js/app.js` and `public/images/` exist, and that you are opening the site through `php artisan serve`. No npm build is needed. |
| Permission error writing to `storage` or `bootstrap/cache` (Linux or macOS) | `chmod -R 775 storage bootstrap/cache` |
| `Access Denied` page after login | The signed-in role does not have that ability. This is expected. See the permission matrix. |
| Notifications from the daily job never appear | The scheduler is not running. Use `php artisan schedule:work`, or run `php artisan remand:notify` manually. |
| Tests fail with a database driver error | The tests need `pdo_sqlite`. Enable it in `php.ini`. |

To see detailed errors, check `storage/logs/laravel.log`.

---

## 17. Contributing

This is an academic project, but improvements are welcome from the team and later developers.

1. Create a branch for your change: `git checkout -b feature/short-description`
2. Follow Laravel conventions and keep business rules in models or services, not in views.
3. Keep every new route behind `auth`, `active` and a `can:` ability, and add the ability to `AppServiceProvider::ABILITIES`.
4. Format code before committing: `./vendor/bin/pint` (Windows: `vendor\bin\pint`).
5. Add or update tests in `tests/Feature` and make sure `php artisan test` passes.
6. Never commit `.env`, real detainee data, passwords or keys.
7. Describe your change clearly in the commit message and open a pull request.

---

## 18. Project Team and Credits

### Group Dunamis

| Name | Role |
|---|---|
| Mukaga Kevin Wanyama | Developer |
| Ainebyoona Mary Bridget | Developer |
| Mutesi Susan | Developer |
| Ishimwe Patience Allen | Developer |
| Byamukama Kagame Tom | Developer |

*Names are as listed in the project report. Add specific responsibilities and registration numbers if required.*

**Supervisor:** Ms. Aisha Mwesigye

**Institution:** Makerere University Business School (MUBS), Faculty of Computing and Informatics, Bachelor of Business Computing.

### Acknowledgements

- The [Laravel](https://laravel.com/) framework and its open-source community.
- The Uganda Prisons Service, the Judiciary of Uganda and the Office of the Director of Public Prosecutions, whose systems (PMIS, ECCMIS and PROCAMIS) this project is designed to complement.

---

## 19. License

`composer.json` declares the MIT license, which is the default for the Laravel skeleton. The project does not include a separate `LICENSE` file. It was developed for academic assessment, and the demonstration data is invented.
