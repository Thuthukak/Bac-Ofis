# Bac Ofis

**Bac Ofis** (back office) is an all-in-one business management platform built with **Laravel 12** and **Vue 3**. It combines a public-facing marketing website with a secure back-office CRM/ERP, so a small business can run its day-to-day operations (customers, quotations, invoicing, deliveries, enquiries and reviews) from one place.

The repository ships with demo data for a fictional digital agency, **Apex Digital Solutions**, so you can explore every feature without using real business data.

![Website home page](docs/screenshots/website-home.png)

---

## Table of Contents

- [Features](#features)
- [Screenshots](#screenshots)
- [Tech Stack](#tech-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Running the Application](#running-the-application)
- [Queues & Scheduled Tasks](#queues--scheduled-tasks)
- [Project Structure](#project-structure)
- [Useful Commands](#useful-commands)
- [Contributing](#contributing)
- [License](#license)

---

## Features

### Public website
- Responsive home page with hero, about, services, "why choose us", customer reviews and contact sections
- Dedicated About, FAQ and Contact pages
- Service pages (web design, e-commerce, graphic design, identity design, product design, digital marketing)
- Contact / enquiry form that feeds directly into the back office, with email notification to the business
- Quotation (estimate) request form
- Newsletter subscription
- Published customer reviews pulled from the back office
- SEO-ready: meta tags, Open Graph / Twitter cards, JSON-LD structured data, generated `sitemap.xml`
- Server-side rendering (SSR) support via Inertia

### Back office (CRM / ERP)
- **Dashboard**: revenue collected, outstanding balance, overdue invoices, open quotations, pending deliveries and active clients, plus invoice/quotation/delivery status charts, a revenue breakdown and recent activity. Filter by date range.
- **Customers**: create and manage client records
- **Quotations**: create, send and track quotations, then **convert accepted quotations into invoices**
- **Invoices**: create, edit, duplicate, email to clients, export as PDF, record payments, mark as sent, and send payment reminders. Filter by status, client, date range and overdue.
- **Recurring invoices**: automate invoicing on a schedule (frequency, start/end date, max occurrences) with a choice to create as draft, auto-send, or send only if the client has an email address. Includes run logs and pause/resume.
- **Delivery notes**: create, view and export delivery notes
- **Enquiries**: manage website enquiries, including phone-contact logging
- **Services**: maintain the services catalogue shown on the website and used on quotes and invoices
- **Reviews**: moderate and publish customer reviews
- **Users & invitations**: invite team members by email with role-based access
- **Settings**: profile, notification and privacy settings
- **Profile**: update details, profile picture and password
- Mobile-friendly layout with a bottom navigation bar

---

## Screenshots

### Dashboard
![Dashboard](docs/screenshots/dashboard.png)

### Invoices
![Invoices](docs/screenshots/invoices.png)

### Recurring invoices
![Recurring invoices](docs/screenshots/recurring-invoices.png)

### Make an invoice recurring
![Make recurring modal](docs/screenshots/make-recurring.png)

### Invoice PDF document
![Invoice PDF document](docs/screenshots/invoice.png)

---

## Tech Stack

| Layer | Technology |
|-------|------------|
| Backend | PHP, Laravel 12 |
| Frontend | Vue 3, Inertia.js, Vite |
| Routing helper | Ziggy |
| Database | MySQL / MariaDB |
| Auth | Laravel authentication (session based) with email-invitation onboarding |
| Queues | Laravel queues (database driver by default) |
| Mail | Laravel Mail (SMTP) |
| PDF | Blade-based PDF templates for invoices, quotations and delivery notes |

---

## Requirements

- PHP 8.2 or higher (with the usual Laravel extensions: `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `gd`)
- [Composer](https://getcomposer.org/) 2.x
- Node.js 18+ and npm
- MySQL 8+ or MariaDB 10.6+

---

## Installation

Once you have cloned the repository, follow these steps.

```bash
# 1. Clone the repository and enter the project folder
git clone <your-repository-url> bac-ofis
cd bac-ofis

# 2. Install PHP dependencies
composer install

# 3. Install JavaScript dependencies
npm install

# 4. Create your environment file and generate the application key
cp .env.example .env
php artisan key:generate
```

### 5. Configure your `.env`

Create an empty database, then update at least the following values:

```dotenv
APP_NAME="Bac Ofis"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bac_ofis
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

QUEUE_CONNECTION=database

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-username
MAIL_PASSWORD=your-password
MAIL_FROM_ADDRESS="noreply@apexdigitalsolutions.co.za"
MAIL_FROM_NAME="${APP_NAME}"
```

> For local development you can use [Mailpit](https://github.com/axllent/mailpit) or [Mailtrap](https://mailtrap.io/) to capture outgoing email.

### 6. Run the migrations and seeders

```bash
php artisan migrate --seed
```

This creates all the tables and runs the seeders (`UserSeeder`, `ServiceSeeder` and `InvoiceConfigSeeder`) to give you an admin user, the services catalogue and the default invoice configuration.

To rebuild from scratch at any time:

```bash
php artisan migrate:fresh --seed
```

### 7. Link storage

```bash
php artisan storage:link
```

### 8. Build or serve the frontend

```bash
# Development (hot reload)
npm run dev

# Production build
npm run build
```

---

## Running the Application

In one terminal, start the Laravel server:

```bash
php artisan serve
```

In a second terminal, start Vite (development only):

```bash
npm run dev
```

Then open:

| Area | URL |
|------|-----|
| Website | http://localhost:8000 |
| Back office login | http://localhost:8000/login |

Sign in with the admin account created by `database/seeders/UserSeeder.php`. Check that file for the default email and password, and **change them immediately** on any non-local environment.

---

## Queues & Scheduled Tasks

Bac Ofis sends invoices, user invitations and recurring invoices in the background, so a queue worker and the scheduler need to be running.

**Queue worker**

```bash
php artisan queue:work
```

**Scheduler** (runs recurring invoices and other scheduled commands). In production add this cron entry:

```cron
* * * * * cd /path/to/bac-ofis && php artisan schedule:run >> /dev/null 2>&1
```

For local development you can run:

```bash
php artisan schedule:work
```

To process recurring invoices manually:

```bash
php artisan list    # find the recurring invoices command under "app:"
```

A sitemap generator command is also included to refresh `public/sitemap.xml` (see `app/Console/Commands/GenerateSitemap.php`).

---

## Project Structure

```
app/
├── Console/Commands/        # GenerateSitemap, ProcessRecurringInvoices
├── Http/
│   ├── Controllers/         # Home, Invoice, Estimate, DeliveryNote, Client, Contact,
│   │   │                    # Review, Services, Settings, User, Invitation, ...
│   │   ├── Admin/           # Dashboard controller
│   │   └── Auth/            # Authentication controllers
│   ├── Middleware/          # Inertia, Content Security Policy, auth redirects
│   ├── Requests/            # Form request validation
│   └── Resources/           # API resources
├── Jobs/                    # SendInvoiceJob, ProcessRecurringInvoice, SendUserInvitationJob
├── Mail/                    # Invoice, reminder, enquiry, invitation and admin emails
├── Models/                  # Client, Invoice, Estimate, DeliveryNote, RecurringInvoice, ...
└── Services/                # ImageService

config/invoice.php           # Invoice numbering and configuration
database/
├── migrations/
└── seeders/                 # User, Service and InvoiceConfig seeders

resources/
├── js/
│   ├── Layouts/             # HomeLayout, DashboardLayout
│   ├── Pages/               # Home, Admin, AcceptInvitation, InvitationExpired
│   └── components/
│       ├── Home/            # Public website components (Navbar, Footer, Reviews, ...)
│       └── Admin/           # Back-office modules (Dashboard, Invoices, Quotations,
│                            #   Delivery Notes, Clients, Enquiries, Reviews, Settings, ...)
└── views/                   # Blade views: PDFs, emails and SEO pages

routes/
├── web.php
├── auth.php
└── console.php
```

---

## Useful Commands

```bash
php artisan migrate:fresh --seed   # Reset the database with demo data
php artisan optimize:clear         # Clear config, route, view and cache
php artisan route:list             # List all routes
npm run build                      # Production frontend build
```

---

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/my-feature`)
3. Commit your changes (`git commit -m "Add my feature"`)
4. Push the branch (`git push origin feature/my-feature`)
5. Open a pull request

---

## License

MIT License
