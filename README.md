# Everlace Bridal — Online Bridal Shop System

A web-based bridal shop management system that simplifies wedding dress rentals and fitting appointments. Customers can explore available dresses, make rental bookings, schedule fittings, and manage their reservations, while administrators manage inventory, customers, rentals, and appointments through a dedicated dashboard.

---

## Table of Contents

- [Overview](#overview)
- [Key Features](#key-features)
- [Technology Stack](#technology-stack)
- [System Architecture](#system-architecture)
- [Database Design](#database-design)
- [Security](#security)
- [Installation and Setup](#installation-and-setup)
- [Demo Accounts](#demo-accounts)
- [Application Routes](#application-routes)
- [Testing and Validation](#testing-and-validation)
- [Project Structure](#project-structure)

---

## Overview

Everlace Bridal provides a centralized platform for managing bridal dress rentals and fitting appointments.

The system supports two user roles:

- **Customers:** Browse dresses, search the catalogue, book rentals, schedule fittings, and manage reservations.
- **Administrators:** Manage dress inventory, customer accounts, rental requests, and fitting appointments through an administration dashboard.

The application follows the Model-View-Controller (MVC) architectural pattern, using PHP and PDO for backend development and secure database operations.

## Key Features

### Customer Features

- User registration and authentication.
- Browse wedding dresses with photographs and descriptions.
- Search dresses dynamically using Fetch API and JSON.
- Filter dresses by size, colour, and availability.
- Book dresses for selected rental periods.
- View automatically calculated rental prices.
- Prevent overlapping rental bookings.
- View personal rental history and booking status.
- Cancel pending rental requests.
- Schedule fitting appointments for personal rentals.
- Track fitting appointment status.

### Administrator Features

- Dedicated administrative dashboard.
- Overview of dresses, customers, rentals, upcoming fittings, and booked revenue.
- Add, edit, delete, and manage dress inventory.
- Upload and manage dress photographs.
- Toggle dress availability without reloading the page.
- Confirm or reject rental requests.
- Manage customer rentals and fitting appointments.
- Mark fitting appointments as completed.
- Create, update, and delete customer accounts.

### Complete CRUD Operations

| Entity | Supported Operations |
|---|---|
| Users | Create, Read, Update, Delete |
| Dresses | Create, Read, Update, Delete |
| Rentals | Create, Read, Update, Delete |
| Fittings | Create, Read, Update, Delete |

---

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.1+ | Backend application logic |
| MySQL / MariaDB | Relational database |
| PDO | Secure database connectivity |
| HTML5 | Application structure |
| CSS3 | Styling and responsive layouts |
| JavaScript | DOM manipulation and client-side validation |
| Fetch API | Asynchronous communication |
| JSON | Frontend and backend data exchange |
| Git & GitHub | Version control |

**Development approach:** Core PHP with MVC architecture. No PHP frameworks or CSS frameworks such as Bootstrap are used.

---

## System Architecture

Everlace Bridal follows the Model-View-Controller (MVC) design pattern to separate application responsibilities and improve maintainability.

- **Models:** Handle database queries and data operations.
- **Views:** Present application pages and user interfaces.
- **Controllers:** Process requests, validate input, and coordinate application logic.
- **Core:** Provides shared components such as routing, database connections, authentication, validation, and CSRF protection.
- **Public:** Contains the front controller and publicly accessible assets.

This separation makes the application easier to maintain, extend, and troubleshoot.

---

## Database Design

The system uses a relational database designed around Third Normal Form (3NF).

### Main Database Tables

**Users**

| Column | Description |
|---|---|
| user_id | Primary key |
| username | User's username |
| email | Email address |
| password_hash | Securely hashed password |
| role | Admin or customer |
| created_at | Account creation timestamp |

**Dresses**

| Column | Description |
|---|---|
| dress_id | Primary key |
| name | Dress name |
| size | Available dress size |
| color | Dress colour |
| rental_price | Rental price per day |
| available | Availability status |
| description | Dress description |
| image | Uploaded image filename |

**Rentals**

| Column | Description |
|---|---|
| rental_id | Primary key |
| dress_id | Foreign key referencing dresses |
| customer_id | Foreign key referencing users |
| start_date | Rental start date |
| end_date | Rental end date |
| total | Total rental cost at booking time |
| status | Rental booking status |

**Fittings**

| Column | Description |
|---|---|
| fitting_id | Primary key |
| rental_id | Foreign key referencing rentals |
| fitting_date | Scheduled fitting date |
| notes | Additional fitting information |
| completed | Fitting completion status |

### Database Relationships

- One user can make multiple rental bookings.
- One dress can have multiple rental records over time.
- Each rental belongs to one customer and one dress.
- Each fitting belongs to one rental.
- Foreign key constraints maintain referential integrity.

The rental total is calculated and stored at booking time, preserving historical booking prices when dress prices change.

---

## Security

Security is implemented throughout the application, covering database operations, authentication, authorization, and file uploads.

| Security Area | Implementation |
|---|---|
| SQL Injection | PDO prepared statements with emulated prepares disabled |
| Password Protection | `password_hash()` and `password_verify()` |
| Cross-Site Scripting (XSS) | Output escaping using `htmlspecialchars()` |
| CSRF Protection | Random session tokens validated with `hash_equals()` |
| Session Security | Session ID regeneration and secure cookie settings |
| Access Control | Role-based route protection |
| File Upload Security | Image content validation, restricted formats, and 2 MB limit |
| Server-Side Validation | Centralized PHP Validator class |
| Security Headers | CSP, X-Frame-Options, and X-Content-Type-Options |

Additional protections include:

- Customers can only access their own rental and fitting records.
- Customers cannot assign themselves administrator privileges.
- Rental conflicts and invalid booking dates are rejected.
- Uploaded directories have PHP script execution disabled.

---

## Installation and Setup

### Prerequisites

- PHP 8.1 or later.
- MySQL 8 or MariaDB 10.5 or later.
- PHP PDO MySQL extension.
- XAMPP, WAMP, or a compatible local development environment.

### 1. Clone the Repository

```bash
git clone https://github.com/uwanzigafabiola/BIT-Y3-G1--224012948---Everlace-bridal-shop-.git
```

Navigate into the project directory:

```bash
cd BridalShop
```

### 2. Create the Database

Import the database schema:

```bash
mysql -u root -p < database/schema.sql
```

Import the sample data:

```bash
mysql -u root -p bridal_shop < database/seed.sql
```

### 3. Configure Database Credentials

Database configuration is located in:

```text
app/config/config.php
```

The application supports these environment variables:

| Variable | Default |
|---|---|
| DB_HOST | 127.0.0.1 |
| DB_PORT | 3306 |
| DB_NAME | bridal_shop |
| DB_USER | bridal_user |


Update the credentials to match your local MySQL configuration.

### 4. Start the Application

Using PHP's built-in development server:

```bash
php -S localhost:8000 -t public
```

Open:

```text
http://localhost:8000
```

**Using XAMPP:** Place the project inside the `htdocs` directory and visit:

```text
http://localhost/BridalShop/public/
```

---

## Demo Accounts

The following accounts are provided through the sample database seed file.

| Role | Username | Password |
|---|---|---|
| Administrator | `admin` | `Admin@123` |
| Customer | `aline` | `Bride@123` |

These are development demonstration credentials. Change them before deploying the application in a real environment.

---

## Application Routes

The application uses a centralized routing system through the public front controller.

| Route | Access | Description |
|---|---|---|
| `home` | Public | Homepage |
| `auth/login` | Guest | User login |
| `auth/register` | Guest | Customer registration |
| `auth/logout` | Authenticated | Logout |
| `dresses` | Public | Browse dresses |
| `admin` | Admin | Administration dashboard |
| `admin/dresses` | Admin | Manage dress inventory |
| `rentals` | Authenticated | View rental bookings |
| `rentals/create` | Authenticated | Create rental booking |
| `fittings` | Authenticated | View fitting appointments |
| `fittings/create` | Authenticated | Schedule a fitting |
| `users` | Admin | Manage users |

Additional JSON API endpoints support live dress search, availability updates, and rental price quotations.

---

## Testing and Validation

The application was tested using PHP 8.3 and MariaDB 10.11.

Testing covered:

- Authentication and session management.
- User registration and login validation.
- Role-based access restrictions.
- CRUD operations for all four database entities.
- Rental price calculations.
- Booking date validation and overlapping rental prevention.
- Fitting appointment management.
- Database constraint enforcement.
- SQL injection and XSS protection.
- CSRF validation for standard and asynchronous requests.
- Secure image uploads.
- Dynamic catalogue search.
- Responsive layouts on mobile screens.

The documented test cases passed in the tested environment.

---

## Project Structure

```text
BridalShop/
│
├── app/
│   ├── config/
│   │   └── config.php
│   ├── core/
│   │   ├── Router.php
│   │   ├── Database.php
│   │   ├── Auth.php
│   │   ├── Csrf.php
│   │   ├── Validator.php
│   │   ├── Controller.php
│   │   └── helpers.php
│   ├── controllers/
│   ├── models/
│   └── views/
│
├── database/
│   ├── schema.sql
│   └── seed.sql
│
├── public/
│   ├── index.php
│   ├── css/
│   ├── js/
│   └── uploads/
│
└── README.md
```

---

## Future Improvements

Potential areas for future development include:

- Integration with online payment providers.
- Email notifications for rental confirmations and fitting appointments.
- Advanced dress filtering and catalogue features.
- Improved booking and appointment management.

---

**Everlace Bridal — Making every bridal experience easier to manage.**