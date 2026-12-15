# FindAGovtJob

Dynamic government-jobs portal + Filament admin panel, built from the FindAGovtJob HTML prototypes and Amroha News admin patterns.

## Quick start

```bash
cd findagovtjob
composer install
cp .env.example .env   # if needed
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

- **Public site:** http://127.0.0.1:8000  
- **Admin panel:** http://127.0.0.1:8000/admin  
- **Login:** `admin@findagovtjob.com` / `password`

## What you get

**Public**
- Home, Jobs (filterable), Results, Admit Cards, Answer Keys, News, Syllabus
- Detail pages with facts, dates, tables, steps, official links, FAQs, lifecycle stepper
- Email subscribe + error-report intake

**Admin (Filament)**
- Dashboard stats
- CRUD for Posts (all types), Exam Hubs, Departments, Qualifications, States
- Subscribers + Error Reports inbox

## Stack

Laravel 13 · Filament 5 · SQLite (default) · Blade public templates matching the HTML design system
