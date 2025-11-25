# 🏋️ GYM Management System

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)

**A comprehensive, enterprise-level gym management system built with Laravel 10**

[Features](#-features) • [Architecture](#-architecture-overview) • [Installation](#-installation) • [API Docs](#-api-documentation) • [Database](#-database-schema)

</div>

---

## 📋 Table of Contents

-   [Project Overview](#-project-overview)
-   [Features](#-features)
-   [Architecture Overview](#-architecture-overview)
-   [Technology Stack](#-technology-stack)
-   [Project Structure](#-project-structure)
-   [Installation](#-installation)
-   [Database Schema](#-database-schema)
-   [API Documentation](#-api-documentation)
-   [Configuration](#-configuration)
-   [Usage Guide](#-usage-guide)
-   [Security](#-security)
-   [Performance Optimization](#-performance-optimization)
-   [Recommendations](#-recommendations--best-practices)
-   [Contributing](#-contributing)
-   [License](#-license)

---

## 🎯 Project Overview

### Purpose

The **GYM Management System** is a full-featured enterprise application designed to streamline gym operations, including member management, subscription tracking, attendance monitoring, employee payroll, and multi-branch administration.

### Target Users

-   **Gym Owners**: Manage multiple branches and track business metrics
-   **Gym Managers**: Oversee daily operations, staff, and members
-   **Gym Employees**: Handle member check-ins and subscriptions
-   **System Administrators**: Configure and maintain the platform

### Core Capabilities

-   Multi-branch gym management
-   Member subscription & attendance tracking
-   Employee management & payroll system
-   Real-time analytics & reporting
-   Multi-language support (EN/AR)
-   PDF report generation
-   RESTful API for integrations

---

## ✨ Features

### Member Management

-   ✅ Complete member CRUD operations
-   ✅ Unique member code generation (UUID)
-   ✅ Advanced search & filtering (name, phone, branch, gender, code)
-   ✅ Member profile management
-   ✅ Branch assignment

### Subscription System

-   ✅ Flexible subscription plans (daily, weekly, monthly, yearly)
-   ✅ Active/inactive subscription tracking
-   ✅ Lesson-based subscriptions with attendance limits
-   ✅ Subscription renewal management
-   ✅ Payment tracking
-   ✅ Start/end date management

### Attendance Tracking

-   ✅ Real-time attendance recording
-   ✅ Date-based attendance logs
-   ✅ Branch-specific attendance
-   ✅ Member subscription validation

### Employee Management

-   ✅ Employee authentication system
-   ✅ Role-based access control
-   ✅ Profile with image upload
-   ✅ Branch assignment
-   ✅ Salary type configuration (daily/weekly/monthly)

### Payroll System

-   ✅ Employee salary tracking
-   ✅ Payment history (UUID-based records)
-   ✅ Flexible salary schedules
-   ✅ Amount due tracking

### Branch Management

-   ✅ Multi-branch support
-   ✅ Branch-specific member & employee assignment
-   ✅ Branch contact information

### Analytics & Reporting

-   ✅ Monthly subscriber growth charts
-   ✅ Subscription usage analytics
-   ✅ Dashboard with KPIs
-   ✅ PDF report generation (mPDF)

### Additional Features

-   ✅ Multi-language support (Laravel Localization)
-   ✅ Responsive Blade UI with jQuery
-   ✅ AJAX-powered modals
-   ✅ RESTful API endpoints
-   ✅ Database factories & seeders
-   ✅ Model observers for business logic

---

## 🏗 Architecture Overview

### Design Pattern: **Enterprise MVC + Repository-Service Pattern**

```
┌─────────────────────────────────────────────────────────────┐
│                        PRESENTATION LAYER                    │
│  ┌────────────┐  ┌────────────┐  ┌────────────┐            │
│  │   Blade    │  │   jQuery   │  │    AJAX    │            │
│  │   Views    │  │   Frontend │  │   Modals   │            │
│  └────────────┘  └────────────┘  └────────────┘            │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                      APPLICATION LAYER                       │
│  ┌───────────────────────────────────────────────────────┐  │
│  │               Controllers (Routes)                     │  │
│  │  • Dashboard Controllers  • API Controllers           │  │
│  │  • Auth Controllers       • Chart Controllers         │  │
│  └───────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                       BUSINESS LAYER                         │
│  ┌───────────────────────────────────────────────────────┐  │
│  │                    Services                            │  │
│  │  • EmployeeService     • SubscriberService            │  │
│  │  • Validation Logic    • Business Rules               │  │
│  └───────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                     DATA ACCESS LAYER                        │
│  ┌───────────────────────────────────────────────────────┐  │
│  │                  Repositories                          │  │
│  │  • EmployeeRepository  • SubscriberRepository         │  │
│  │  • Database Operations • Query Optimization           │  │
│  └───────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
                            ↓
┌─────────────────────────────────────────────────────────────┐
│                        DATABASE LAYER                        │
│  ┌────────────┐  ┌────────────┐  ┌────────────┐            │
│  │   Eloquent │  │  Observers │  │   Models   │            │
│  │    ORM     │  │   Events   │  │  Relations │            │
│  └────────────┘  └────────────┘  └────────────┘            │
└─────────────────────────────────────────────────────────────┘
```

### Architecture Layers

#### 1. **Presentation Layer**

-   **Blade Templates**: Server-side rendering
-   **jQuery/AJAX**: Dynamic UI interactions
-   **Bootstrap/RTL**: Responsive design with multi-language support

#### 2. **Controller Layer**

-   **Dashboard Controllers**: Web UI management
-   **API Controllers**: RESTful endpoints
-   **Auth Controllers**: Authentication/Authorization

#### 3. **Service Layer**

-   Business logic encapsulation
-   Validation rules
-   Complex operations coordination
-   Transaction management

#### 4. **Repository Layer**

-   Database abstraction
-   Query optimization
-   Data persistence
-   CRUD operations

#### 5. **Model Layer**

-   Eloquent ORM models
-   Relationships
-   Scopes & Accessors
-   Observers for lifecycle events

---

## 🛠 Technology Stack

### Backend

| Technology               | Version | Purpose                |
| ------------------------ | ------- | ---------------------- |
| **Laravel**              | 10.x    | PHP Framework          |
| **PHP**                  | 8.1+    | Programming Language   |
| **MySQL**                | 8.0+    | Relational Database    |
| **Laravel Sanctum**      | 3.2     | API Authentication     |
| **Guzzle**               | 7.2     | HTTP Client            |
| **mPDF**                 | 8.2     | PDF Generation         |
| **Laravel Localization** | 2.0     | Multi-language Support |

### Frontend

| Technology    | Purpose               |
| ------------- | --------------------- |
| **Blade**     | Templating Engine     |
| **jQuery**    | JavaScript Framework  |
| **Bootstrap** | CSS Framework         |
| **AJAX**      | Asynchronous Requests |
| **Chart.js**  | Data Visualization    |
| **Vite**      | Asset Bundling        |

### DevOps & Tools

-   **Composer**: PHP Dependency Manager
-   **NPM**: Node Package Manager
-   **Artisan**: Laravel CLI
-   **Git**: Version Control

---

## 📁 Project Structure

```
GYM_laravel/
├── app/
│   ├── Actions/
│   │   └── File/
│   │       └── Fileload.php              # File upload handler
│   ├── Console/                          # Artisan commands
│   ├── Exceptions/                       # Exception handlers
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                     # Authentication controllers
│   │   │   │   ├── AuthenticatedSessionController.php
│   │   │   │   └── RegisteredUserController.php
│   │   │   ├── Chart/                    # Analytics controllers
│   │   │   │   └── ChartController.php
│   │   │   ├── Dashboard/                # Main app controllers
│   │   │   │   ├── AttendanceRecordController.php
│   │   │   │   ├── BrancheController.php
│   │   │   │   ├── EmployeeController.php
│   │   │   │   ├── PayController.php
│   │   │   │   ├── PayrollController.php
│   │   │   │   ├── StandardSubscriptionController.php
│   │   │   │   ├── Subscriber.php
│   │   │   │   └── dashboard/
│   │   │   │       └── HomeController.php
│   │   │   └── PDF/                      # PDF generation
│   │   ├── Middleware/                   # HTTP middleware
│   │   │   ├── Authenticate.php
│   │   │   ├── RedirectIfAuthenticated.php
│   │   │   └── ...
│   │   ├── Requests/                     # Form requests
│   │   └── Kernel.php                    # HTTP kernel
│   ├── Models/
│   │   ├── AttendanceRecord.php
│   │   ├── Branche.php
│   │   ├── Employee.php
│   │   ├── Payroll.php
│   │   ├── StandardSubscription.php
│   │   └── Subscriber.php
│   ├── Observers/
│   │   ├── EmployeeObserver.php
│   │   ├── PayrollObserver.php
│   │   └── SubscriberObserver.php
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   ├── AuthServiceProvider.php
│   │   ├── EventServiceProvider.php
│   │   └── RouteServiceProvider.php
│   ├── Repositories/
│   │   ├── EmployeeRepository.php
│   │   └── SubscriberRepository.php
│   └── Service/
│       ├── EmployeeService.php
│       └── SubscriberService.php
├── bootstrap/                            # Application bootstrap
├── config/                               # Configuration files
│   ├── app.php
│   ├── database.php
│   ├── auth.php
│   └── ...
├── database/
│   ├── factories/                        # Model factories
│   │   ├── BrancheFactory.php
│   │   ├── EmployeeFactory.php
│   │   ├── PayrollFactory.php
│   │   ├── StandardSubscriptionFactory.php
│   │   └── SubscriberFactory.php
│   ├── migrations/                       # Database migrations
│   │   ├── 2014_10_12_000000_create_employees_table.php
│   │   ├── 2025_03_26_084458_create_branches_table.php
│   │   ├── 2025_03_26_110216_create_subscribers_table.php
│   │   ├── 2025_03_26_131822_create_attendance_records_table.php
│   │   ├── 2025_03_29_132722_create_standard_subscriptions_table.php
│   │   ├── 2025_03_31_050318_create_standard_subscribtions_has_subscribers_table.php
│   │   └── 2025_07_13_135808_create_payrolls_table.php
│   └── seeders/
│       └── DatabaseSeeder.php
├── lang/                                 # Language files (30 languages)
├── public/                               # Public assets
│   ├── css/                              # Stylesheets
│   ├── js/                               # JavaScript files
│   ├── assets/                           # Images, fonts
│   ├── imagesDefault/                    # Default images
│   └── index.php                         # Entry point
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── auth/                         # Login/Register views
│       ├── components/                   # Reusable components
│       ├── dashboard/
│       │   ├── Home.blade.php
│       │   ├── branches/
│       │   ├── employee/
│       │   ├── subscriber/
│       │   ├── attendanceRecord/
│       │   ├── Payrolls/
│       │   ├── StandardSubscription/
│       │   ├── PDF/
│       │   └── layouts/
│       └── vendor/                       # Third-party views
├── routes/
│   ├── api.php                           # API routes
│   ├── auth.php                          # Auth routes
│   ├── web.php                           # Web routes
│   ├── dashboard/
│   │   ├── mainDashboard.php
│   │   ├── Employee/Employee.php
│   │   ├── Subscriber/subscriber.php
│   │   ├── AttendanceRecord/attendanceRecord.php
│   │   ├── Branches/branches.php
│   │   ├── StandardSubscription/standardSubscription.php
│   │   ├── Payrolls/payrolls.php
│   │   └── AllSubscriber/allSubscriber.php
│   └── PDF/pdf.php
├── storage/                              # Storage folder
│   ├── app/
│   ├── framework/
│   └── logs/
├── tests/                                # PHPUnit tests
├── vendor/                               # Composer dependencies
├── .env.example                          # Environment template
├── composer.json                         # PHP dependencies
├── package.json                          # Node dependencies
├── vite.config.js                        # Vite configuration
└── artisan                               # Laravel CLI
```

---

## 🚀 Installation

### Prerequisites

-   **PHP** >= 8.1
-   **Composer** >= 2.0
-   **MySQL** >= 8.0
-   **Node.js** >= 16.x
-   **NPM** >= 8.x

### Step-by-Step Installation

#### 1. Clone the Repository

```bash
git clone https://github.com/MOHAMED020EGY01/Gym.git gym-laravel
cd gym-laravel
```

#### 2. Install PHP Dependencies

```bash
composer install
```

#### 3. Install Node Dependencies

```bash
npm install
```

#### 4. Configure Environment

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

#### 5. Configure Database

Edit `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gym_laravel
DB_USERNAME=root
DB_PASSWORD=your_password
```

#### 6. Run Migrations

```bash
php artisan migrate
```

#### 7. Seed Database (Optional)

```bash
php artisan db:seed
```

This will create:

-   5 Branches
-   20 Employees
-   20 Standard Subscriptions
-   1000 Subscribers

#### 8. Create Storage Link

```bash
php artisan storage:link
```

#### 9. Build Frontend Assets

```bash
# Development
npm run dev

# Production
npm run build
```

#### 10. Start Development Server

```bash
php artisan serve
```

Visit: `http://localhost:8000`

---

## 💾 Database Schema

### Entity Relationship Diagram

```
┌─────────────────┐         ┌─────────────────┐
│    branches     │◄────────│   employees     │
│─────────────────│  1:N    │─────────────────│
│ • id (PK)       │         │ • id (PK)       │
│ • name          │         │ • branche_id(FK)│
│ • address       │         │ • name          │
│ • phone         │         │ • phone (UNIQUE)│
│ • created_at    │         │ • password      │
└─────────────────┘         │ • image         │
       │                    │ • status        │
       │                    │ • type_salary   │
       │                    │ • amount_due    │
       │                    └─────────────────┘
       │                           │
       │ 1:N                       │ 1:N
       │                           ▼
       │                    ┌─────────────────┐
       │                    │    payrolls     │
       │                    │─────────────────│
       │                    │ • id (PK-UUID)  │
       │                    │ • employee_id(FK)
       │                    │ • paid_salary   │
       │                    │ • amount_due    │
       │                    │ • date          │
       │                    └─────────────────┘
       │
       │ 1:N
       ▼
┌─────────────────┐         ┌─────────────────────────┐
│  subscribers    │         │ std_sb_fkeys (Pivot)    │
│─────────────────│         │─────────────────────────│
│ • id (PK)       │◄───────►│ • id (PK)               │
│ • code (UUID)   │   N:M   │ • subscriber_id (FK)    │
│ • name          │         │ • standard_subscription_id (FK)
│ • phone (UNIQUE)│         │ • AttendanceLessons     │
│ • Gender        │         │ • is_active             │
│ • branche_id(FK)│         │ • start_date            │
│ • created_at    │         │ • end_date              │
│ • updated_at    │         │ • paid                  │
└─────────────────┘         └─────────────────────────┘
       │                              │
       │                              │
       │ 1:N                          │
       ▼                              ▼
┌──────────────────┐         ┌────────────────────────┐
│attendance_records│         │standard_subscriptions  │
│──────────────────│         │────────────────────────│
│ • id (PK)        │         │ • id (PK)              │
│ • date_time      │         │ • name                 │
│ • subscriber_id  │         │ • price                │
│ • branches_id(FK)│         │ • lessons              │
└──────────────────┘         │ • duration             │
                             │ • duration_unit        │
                             └────────────────────────┘
```

### Table Definitions

#### **branches**

| Column       | Type            | Constraints        | Description        |
| ------------ | --------------- | ------------------ | ------------------ |
| `id`         | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key        |
| `name`       | VARCHAR(255)    | NOT NULL           | Branch name        |
| `address`    | VARCHAR(255)    | NULLABLE           | Branch address     |
| `phone`      | VARCHAR(255)    | UNIQUE, NULLABLE   | Contact phone      |
| `created_at` | TIMESTAMP       | NOT NULL           | Creation timestamp |

**Relationships:**

-   `hasMany` → employees
-   `hasMany` → subscribers
-   `hasMany` → attendance_records

---

#### **employees**

| Column           | Type                             | Constraints        | Description             |
| ---------------- | -------------------------------- | ------------------ | ----------------------- |
| `id`             | BIGINT UNSIGNED                  | PK, AUTO_INCREMENT | Primary key             |
| `name`           | VARCHAR(100)                     | NOT NULL           | Employee name           |
| `phone`          | VARCHAR(15)                      | UNIQUE, NOT NULL   | Contact phone           |
| `password`       | VARCHAR(255)                     | NOT NULL           | Hashed password         |
| `image`          | VARCHAR(255)                     | NULLABLE           | Profile image path      |
| `branche_id`     | BIGINT UNSIGNED                  | FK, NULLABLE       | Foreign key to branches |
| `status`         | ENUM('active','inactive')        | NOT NULL           | Employment status       |
| `type_salary`    | ENUM('daily','weekly','monthly') | NOT NULL           | Salary type             |
| `amount_due`     | FLOAT UNSIGNED                   | NULLABLE           | Outstanding amount      |
| `remember_token` | VARCHAR(100)                     | NULLABLE           | Auth token              |
| `created_at`     | TIMESTAMP                        | NOT NULL           | Creation timestamp      |
| `updated_at`     | TIMESTAMP                        | NOT NULL           | Update timestamp        |

**Relationships:**

-   `belongsTo` → branche
-   `hasMany` → payrolls

**Indexes:**

-   UNIQUE: `phone`
-   FOREIGN KEY: `branche_id` → `branches(id)` ON DELETE SET NULL

---

#### **subscribers**

| Column       | Type                  | Constraints            | Description             |
| ------------ | --------------------- | ---------------------- | ----------------------- |
| `id`         | BIGINT UNSIGNED       | PK, AUTO_INCREMENT     | Primary key             |
| `code`       | UUID                  | UNIQUE, AUTO_INCREMENT | Unique member code      |
| `name`       | VARCHAR(255)          | NOT NULL               | Member name             |
| `phone`      | VARCHAR(255)          | UNIQUE, NOT NULL       | Contact phone           |
| `Gender`     | ENUM('male','female') | DEFAULT 'male'         | Member gender           |
| `branche_id` | BIGINT UNSIGNED       | FK, NULLABLE           | Foreign key to branches |
| `created_at` | TIMESTAMP             | NOT NULL               | Registration date       |
| `updated_at` | TIMESTAMP             | NOT NULL               | Update timestamp        |

**Relationships:**

-   `belongsTo` → branche
-   `belongsToMany` → standardSubscriptions (via std_sb_fkeys)
-   `hasMany` → attendanceRecords

**Indexes:**

-   UNIQUE: `code`, `phone`
-   FOREIGN KEY: `branche_id` → `branches(id)` ON DELETE SET NULL

---

#### **standard_subscriptions**

| Column          | Type                              | Constraints        | Description        |
| --------------- | --------------------------------- | ------------------ | ------------------ |
| `id`            | BIGINT UNSIGNED                   | PK, AUTO_INCREMENT | Primary key        |
| `name`          | VARCHAR(100)                      | NOT NULL           | Plan name          |
| `price`         | DECIMAL(15,2)                     | NOT NULL           | Subscription price |
| `lessons`       | INTEGER                           | NOT NULL           | Number of lessons  |
| `duration`      | INTEGER                           | NOT NULL           | Duration value     |
| `duration_unit` | ENUM('day','week','month','year') | DEFAULT 'day'      | Duration unit      |
| `created_at`    | TIMESTAMP                         | NOT NULL           | Creation timestamp |
| `updated_at`    | TIMESTAMP                         | NOT NULL           | Update timestamp   |

**Relationships:**

-   `belongsToMany` → subscribers (via std_sb_fkeys)

---

#### **std_sb_fkeys** (Pivot Table)

| Column                     | Type            | Constraints        | Description                           |
| -------------------------- | --------------- | ------------------ | ------------------------------------- |
| `id`                       | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key                           |
| `subscriber_id`            | BIGINT UNSIGNED | FK, NOT NULL       | Foreign key to subscribers            |
| `standard_subscription_id` | BIGINT UNSIGNED | FK, NOT NULL       | Foreign key to standard_subscriptions |
| `AttendanceLessons`        | VARCHAR(255)    | DEFAULT 0          | Attended lessons count                |
| `is_active`                | BOOLEAN         | DEFAULT false      | Subscription status                   |
| `start_date`               | DATE            | NULLABLE           | Subscription start date               |
| `end_date`                 | DATE            | NULLABLE           | Subscription end date                 |
| `paid`                     | DECIMAL(15,2)   | DEFAULT 0          | Amount paid                           |
| `created_at`               | TIMESTAMP       | NOT NULL           | Creation timestamp                    |
| `updated_at`               | TIMESTAMP       | NOT NULL           | Update timestamp                      |

**Indexes:**

-   INDEX: `subscriber_id`, `standard_subscription_id`
-   FOREIGN KEY: `subscriber_id` → `subscribers(id)` ON DELETE CASCADE
-   FOREIGN KEY: `standard_subscription_id` → `standard_subscriptions(id)` ON DELETE CASCADE

---

#### **attendance_records**

| Column          | Type            | Constraints        | Description                |
| --------------- | --------------- | ------------------ | -------------------------- |
| `id`            | BIGINT UNSIGNED | PK, AUTO_INCREMENT | Primary key                |
| `date_time`     | DATE            | NOT NULL           | Attendance date            |
| `subscriber_id` | BIGINT UNSIGNED | FK, NOT NULL       | Foreign key to subscribers |
| `branches_id`   | BIGINT UNSIGNED | FK, NULLABLE       | Foreign key to branches    |

**Relationships:**

-   `belongsTo` → subscriber
-   `belongsTo` → branche

**Indexes:**

-   FOREIGN KEY: `subscriber_id` → `subscribers(id)` ON DELETE CASCADE
-   FOREIGN KEY: `branches_id` → `branches(id)` ON DELETE SET NULL

---

#### **payrolls**

| Column        | Type            | Constraints  | Description              |
| ------------- | --------------- | ------------ | ------------------------ |
| `id`          | UUID            | PK           | Unique identifier        |
| `employee_id` | BIGINT UNSIGNED | FK, NOT NULL | Foreign key to employees |
| `paid_salary` | FLOAT UNSIGNED  | NULLABLE     | Amount paid              |
| `amount_due`  | FLOAT UNSIGNED  | NULLABLE     | Amount due               |
| `date`        | DATE            | NOT NULL     | Payment date             |

**Relationships:**

-   `belongsTo` → employee

**Indexes:**

-   UNIQUE: `employee_id`, `date` (composite)
-   FOREIGN KEY: `employee_id` → `employees(id)` ON DELETE CASCADE

---

## 🔌 API Documentation

### Base URL

```
http://localhost:8000/api
```

### Authentication

Uses Laravel Sanctum for API token authentication.

### Endpoints

#### **Analytics Endpoints**

##### 1. Get Monthly Subscribers

```http
GET /api/chart/subscribers
```

**Response:**

```json
[
    {
        "month": "2025-01",
        "total": 150
    },
    {
        "month": "2025-02",
        "total": 200
    }
]
```

**Usage:**

```javascript
fetch("/api/chart/subscribers")
    .then((res) => res.json())
    .then((data) => console.log(data));
```

---

##### 2. Get Subscription Usage

```http
GET /api/chart/subscription-usage
```

**Response:**

```json
{
    "labels": ["Gold Plan", "Silver Plan", "Bronze Plan"],
    "data": [120, 85, 45]
}
```

**Usage:**

```javascript
fetch("/api/chart/subscription-usage")
    .then((res) => res.json())
    .then((data) => {
        // Use with Chart.js
        new Chart(ctx, {
            type: "pie",
            data: {
                labels: data.labels,
                datasets: [{ data: data.data }],
            },
        });
    });
```

---

### Web API Endpoints (AJAX)

All dashboard endpoints support AJAX requests and return JSON responses.

#### **Employee Management**

##### Create Employee

```http
POST /employee
Content-Type: multipart/form-data
X-Requested-With: XMLHttpRequest
```

**Request Body:**

```json
{
  "name": "John Doe",
  "phone": "1234567890",
  "password": "secret123",
  "password_confirmation": "secret123",
  "branche_id": 1,
  "type_salary": "monthly",
  "amount_due": 5000,
  "image": <file>
}
```

**Success Response (201):**

```json
{
    "status": 201,
    "message": "Employee created successfully"
}
```

**Validation Error (422):**

```json
{
    "status": 422,
    "errors": {
        "phone": ["The phone has already been taken."],
        "password": ["The password confirmation does not match."]
    }
}
```

---

##### Update Employee

```http
PATCH /employee/{id}
Content-Type: multipart/form-data
X-Requested-With: XMLHttpRequest
```

**Request Body:**

```json
{
    "name": "John Doe Updated",
    "phone": "9876543210",
    "branche_id": 2,
    "type_salary": "weekly",
    "amount_due": 1500
}
```

**Success Response (201):**

```json
{
    "status": 201,
    "message": "Employee updated successfully",
    "location": "/employee"
}
```

---

##### Delete Employee

```http
DELETE /employee/{id}
X-Requested-With: XMLHttpRequest
```

**Success Response (202):**

```json
{
    "status": 202,
    "message": "Employee deleted successfully",
    "location": "/employee"
}
```

---

#### **Subscriber Management**

##### Create Subscriber

```http
POST /branch/subscriber/store/{branche_id}
Content-Type: application/json
X-Requested-With: XMLHttpRequest
```

**Request Body:**

```json
{
    "name": "Jane Smith",
    "phone": "5551234567",
    "Gender": "female"
}
```

**Success Response (201):**

```json
{
    "status": 201,
    "message": "Subscriber created successfully",
    "location": "/branch/subscriber/1"
}
```

---

##### Update Subscriber

```http
PATCH /branch/subscriber/update/{id}
Content-Type: application/json
X-Requested-With: XMLHttpRequest
```

**Request Body:**

```json
{
    "name": "Jane Smith Updated",
    "phone": "5559876543",
    "Gender": "female"
}
```

**Success Response (202):**

```json
{
    "status": 202,
    "message": "Subscriber updated successfully",
    "location": "/branch/subscriber/1"
}
```

---

##### Delete Subscriber

```http
DELETE /branch/subscriber/delete/{id}
X-Requested-With: XMLHttpRequest
```

**Success Response (203):**

```json
{
    "status": 203,
    "message": "Subscriber deleted successfully",
    "location": "/branch/subscriber/1"
}
```

---

## ⚙ Configuration

### Environment Variables

```env
# Application
APP_NAME=GymManagement
APP_ENV=local
APP_KEY=base64:your-key-here
APP_DEBUG=true
APP_URL=http://localhost
APP_TIMEZONE=Africa/Cairo

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gym_laravel
DB_USERNAME=root
DB_PASSWORD=

# Mail (Optional)
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

# Cache/Session
CACHE_DRIVER=file
SESSION_DRIVER=file
SESSION_LIFETIME=120
QUEUE_CONNECTION=sync
```

### Localization Setup

Supported languages are configured in Laravel Localization package. Current setup supports EN and AR (30 language files available).

To add routes with localization:

```php
Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
], function() {
    // Your routes here
});
```

---

## 📖 Usage Guide

### Running the Application

#### Development Mode

```bash
# Start Laravel server
php artisan serve

# In another terminal, watch frontend assets
npm run dev
```

#### Production Mode

```bash
# Build assets
npm run build

# Optimize application
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Common Tasks

#### Create Admin User

```bash
php artisan tinker
```

```php
App\Models\Employee::create([
    'name' => 'Admin',
    'phone' => '1234567890',
    'password' => Hash::make('admin123'),
    'status' => 'active',
    'type_salary' => 'monthly',
    'amount_due' => 0
]);
```

#### Clear Caches

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

#### Run Migrations

```bash
# Fresh migration (WARNING: Deletes all data)
php artisan migrate:fresh --seed

# Step-by-step migration
php artisan migrate --step
```

---

## 🔒 Security

### Current Security Features

✅ **Authentication**

-   Password hashing using bcrypt
-   Remember token for session persistence
-   CSRF protection on all forms
-   Session-based authentication

✅ **Authorization**

-   Employee-based authentication
-   Branch-level access control
-   Route protection via middleware

✅ **Input Validation**

-   Server-side validation in Service layer
-   SQL injection protection (Eloquent ORM)
-   XSS protection (Blade escaping)
-   File upload validation (type, size)

✅ **Data Security**

-   Unique constraints on critical fields
-   Foreign key constraints
-   Cascade deletions for data integrity

### Security Recommendations

⚠️ **Critical Issues to Address:**

1. **Missing Role-Based Access Control (RBAC)**

    - Currently no admin/manager/staff roles
    - **Recommendation**: Implement Spatie Permission package

    ```bash
    composer require spatie/laravel-permission
    ```

2. **No API Rate Limiting**

    - API endpoints are unprotected
    - **Recommendation**: Add throttling

    ```php
    Route::middleware('throttle:60,1')->group(function() {
        // API routes
    });
    ```

3. **Password Policy**

    - No minimum password requirements
    - **Recommendation**: Add password rules

    ```php
    'password' => 'required|min:8|regex:/[a-z]/|regex:/[A-Z]/|regex:/[0-9]/'
    ```

4. **File Upload Security**

    - Limited file type validation
    - **Recommendation**: Add MIME type checking and max size limits

5. **Soft Deletes**

    - Permanent deletion of records
    - **Recommendation**: Implement soft deletes for audit trail

    ```php
    use Illuminate\Database\Eloquent\SoftDeletes;
    ```

6. **Audit Logging**
    - No activity logs
    - **Recommendation**: Implement Spatie Laravel Activity Log

---

## ⚡ Performance Optimization

### Current Performance Features

✅ Eager loading with `with()` in queries
✅ Pagination for large datasets
✅ Database indexing on foreign keys
✅ Scope methods for reusable queries

### Recommended Optimizations

#### 1. **Query Optimization**

```php
// Current
$employees = Employee::all();

// Optimized
$employees = Employee::select('id', 'name', 'phone')
    ->with('branche:id,name')
    ->paginate(15);
```

#### 2. **Caching**

```php
// Cache expensive queries
$subscriptions = Cache::remember('subscriptions', 3600, function() {
    return StandardSubscription::all();
});
```

#### 3. **Database Indexing**

```php
Schema::table('subscribers', function (Blueprint $table) {
    $table->index('branche_id');
    $table->index('created_at');
    $table->index(['branche_id', 'created_at']); // Composite index
});
```

#### 4. **Asset Optimization**

```bash
# Production build with optimization
npm run build

# Enable Laravel asset caching
php artisan optimize
```

#### 5. **Queue Long-Running Tasks**

```php
// For PDF generation, emails, etc.
dispatch(new GeneratePayrollPdf($employee));
```

---

## 💡 Recommendations & Best Practices

### Architecture Improvements

#### 1. **Complete Repository Pattern**

Currently only Employee and Subscriber have repositories. Extend to all models:

```
app/Repositories/
├── EmployeeRepository.php ✅
├── SubscriberRepository.php ✅
├── BranchRepository.php ❌
├── PayrollRepository.php ❌
├── StandardSubscriptionRepository.php ❌
└── AttendanceRecordRepository.php ❌
```

#### 2. **Implement Form Requests**

Move validation from Services to Form Request classes:

```php
php artisan make:request StoreEmployeeRequest
```

#### 3. **Use API Resources**

For consistent API responses:

```php
php artisan make:resource EmployeeResource
```

#### 4. **Add Interfaces**

Implement repository interfaces for better abstraction:

```php
interface EmployeeRepositoryInterface {
    public function getAll();
    public function store(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
}
```

### Code Quality Improvements

#### 1. **Type Hinting**

Add strict types and return type declarations:

```php
declare(strict_types=1);

public function store(array $data): Employee
{
    return $this->employee->create($data);
}
```

#### 2. **Error Handling**

Implement global exception handling:

```php
// app/Exceptions/Handler.php
public function render($request, Throwable $exception)
{
    if ($request->ajax()) {
        return response()->json([
            'status' => 500,
            'message' => 'Internal Server Error'
        ], 500);
    }
    return parent::render($request, $exception);
}
```

#### 3. **Unit Testing**

Add PHPUnit tests:

```php
// tests/Feature/EmployeeTest.php
public function test_can_create_employee()
{
    $response = $this->post('/employee', [
        'name' => 'Test Employee',
        'phone' => '1234567890',
        'password' => 'secret123'
    ]);

    $response->assertStatus(201);
}
```

### Feature Enhancements

#### 1. **Email Notifications**

-   Subscription expiration reminders
-   Payment confirmations
-   Welcome emails for new members

#### 2. **Advanced Analytics**

-   Revenue tracking
-   Member retention rates
-   Peak hours analysis
-   Employee performance metrics

#### 3. **Mobile App API**

-   RESTful API for mobile apps
-   JWT authentication
-   Push notifications

#### 4. **Payment Integration**

-   Stripe/PayPal integration
-   Automated invoice generation
-   Payment history tracking

#### 5. **QR Code Check-in**

-   Generate QR codes for members
-   Mobile scanning for attendance
-   Faster check-in process

### Database Improvements

#### 1. **Add Missing Constraints**

```php
// Add check constraints
$table->unsignedFloat('price')->check('price > 0');
$table->date('end_date')->check('end_date > start_date');
```

#### 2. **Optimize Queries**

Add database indexes:

```php
$table->index('created_at');
$table->index(['branche_id', 'created_at']);
```

#### 3. **Use Database Transactions**

```php
DB::transaction(function() {
    $subscriber->update($data);
    $subscriber->subscriptions()->attach($planId);
});
```

---

## 🤝 Contributing

### Development Workflow

1. **Fork the Repository**
2. **Create Feature Branch**
    ```bash
    git checkout -b feature/amazing-feature
    ```
3. **Make Changes**
4. **Run Tests**
    ```bash
    php artisan test
    ```
5. **Commit Changes**
    ```bash
    git commit -m "Add amazing feature"
    ```
6. **Push to Branch**
    ```bash
    git push origin feature/amazing-feature
    ```
7. **Open Pull Request**

### Code Style

Follow PSR-12 coding standards:

```bash
composer require --dev laravel/pint
./vendor/bin/pint
```

---

## 📄 License

This project is licensed under the **MIT License**.

```
MIT License

Copyright (c) 2025 GYM Management System

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

## 📞 Support & Contact

For support, issues, or feature requests, please open an issue on the repository.

---

<div align="center">

**⭐ If you find this project helpful, please give it a star! ⭐**

Made with ❤️ using Laravel 10

</div>
