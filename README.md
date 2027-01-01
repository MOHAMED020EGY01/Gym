# Gym Management System

A multi-branch gym management dashboard built with **Laravel 10** and Blade. It covers the daily work of running a gym: members, subscription plans, attendance, branches, employees, payroll, and printable payroll reports — with an Arabic/English interface.

![Laravel](https://img.shields.io/badge/Laravel-10.48-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-%5E8.1-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)

## Features

### Members and subscriptions
- Member records with a unique code, phone, gender, and branch assignment
- Search and filtering by name, phone, branch, gender, and member code
- Subscription plans with price, lesson count, and duration in days, weeks, months, or years
- Assigning a plan to a member with start/end dates, paid amount (validated against the plan price), remaining attendance lessons, and an active flag
- Overlap checks so a member cannot hold conflicting subscriptions in the same period
- Soft deletes with a trash view for restoring or permanently deleting records

### Attendance
- Attendance records per member and branch, browsable by date
- Member lookup by code, name, or phone when recording attendance
- AJAX-powered listing that returns JSON for the dashboard UI

### Branches
- Multiple branches, each with name, address, and phone
- Members, employees, and attendance records are all tied to a branch

### Employees, roles, and payroll
- Employees are the system's users: they sign in through Laravel Fortify, with profile image, branch, role, active/inactive status, and last-activity tracking
- Roles carry an abilities list (create/index/update/delete/restore and more per module, defined in `config/abilities.php`)
- Salary types: daily, weekly, or monthly, with an amount-due balance per employee
- Payroll records with UUID identifiers, paid salary, amount due, and date
- Printable payroll reports as PDF (all payrolls or filtered by date) generated with mPDF
- Employee, payroll, and settings screens sit behind a password-confirmation step

### Dashboard and charts
- Home dashboard with total members and total branches, plus counts of trashed records
- JSON chart endpoints for monthly member growth and subscription-plan usage

### Interface
- Arabic and English language files with a session-based locale switcher
- Blade views organized per module (members, branches, employees, plans, attendance, payrolls, roles)

## Tech stack

Versions below are taken from `composer.lock` / `composer.json` in this repository.

| Layer | Technology | Version |
| --- | --- | --- |
| Framework | Laravel | 10.48.29 |
| Language | PHP | ^8.1 (required) |
| Database | MySQL | configured in `.env.example` |
| Authentication | Laravel Fortify | 1.33.0 |
| API tokens | Laravel Sanctum | 3.3.3 |
| PDF generation | mPDF | 8.2.5 |
| Views | Blade | — |
| Asset bundling | Vite (Laravel plugin) | see `vite.config.js` |

## Project structure

```text
app/
├── Http/Controllers/
│   ├── Chart/          Monthly members and plan-usage JSON endpoints
│   ├── Dashboard/      Members, branches, employees, plans, attendance, payroll
│   └── PDF/            Payroll PDF reports
├── Models/             Subscriber, Branche, Employee, Role,
│                       StandardSubscription, AttendanceRecord, Payroll
├── Observers/          Model observers for branch/employee/payroll/subscriber
└── Repositories/       Employee and subscriber repositories
database/
├── factories/          Branch, employee, payroll, plan, and subscriber factories
├── migrations/         Schema for branches, members, plans, attendance,
│                       payrolls, and roles
└── seeders/            DatabaseSeeder (creates sample employees)
lang/                   Arabic (ar) and English (en) translations
resources/views/        Blade dashboard, auth, and error views
routes/
├── web.php             Locale switch and the authenticated dashboard group
├── mainDashboard.php   Dashboard module routes
├── dashboard/          Per-module route files
├── PDF/                Payroll PDF routes
└── api.php             Sanctum /user and chart endpoints
```

## Getting started

Requirements: PHP 8.1+, Composer, and MySQL.

```bash
git clone https://github.com/MOHAMED020EGY01/Gym.git
cd Gym
composer install
cp .env.example .env
php artisan key:generate
```

Set your MySQL connection in `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), then run the migrations:

```bash
php artisan migrate
php artisan serve
```

Optionally, seed sample data (the seeder creates 20 factory employees; other factories are available but commented out):

```bash
php artisan db:seed
```

Then open the app in your browser — the root path redirects to the dashboard, and unauthenticated visitors are sent to sign in.

> Note: `vite.config.js` is present, but no `package.json` is committed, so the frontend assets are used as shipped in `public/` rather than built with npm.

## API

The API surface is intentionally small:

| Endpoint | Description |
| --- | --- |
| `GET /api/user` | Authenticated user (Sanctum) |
| `GET /api/chart/subscribers` | Member sign-ups grouped by month |
| `GET /api/chart/subscription-usage` | How many members use each subscription plan |

## Project status

This is a working internal dashboard rather than a packaged product. The test suite currently contains the default Laravel example/profile/auth tests, so module-level test coverage is still to be added. There is no license file in the repository yet.
