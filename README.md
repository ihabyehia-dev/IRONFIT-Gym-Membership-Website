# IRONFIT — Gym Membership & Class Booking Website

A full-stack gym management website developed as a **CMPS246 Web Programming** university project. IRONFIT combines a responsive dark-and-gold interface with a PHP backend and MySQL database, allowing members to explore memberships and book training sessions.

![IRONFIT homepage preview](docs/screenshots/homepage.jpg)

[Watch the project walkthrough (MP4)](WhatsApp%20Video%202026-11-23%20at%204.25.52%20PM.mp4)

## Project overview

Members can register, sign in, select a demo membership plan, reserve available classes, and view their upcoming bookings. Visitors can explore training categories and trainers or send a message through the contact form. Administrators have their own dashboard to manage the gym's data.

### Features

**Visitors and members**
- Responsive home, about, trainers, classes, plans and contact pages
- Account registration and login with PHP sessions
- Classes loaded from the database, with category and keyword filters
- Membership plans loaded from MySQL (Basic, Plus and Elite)
- Class booking and cancellation with capacity checks
- Member dashboard showing the current plan and bookings

**Admin dashboard**
- Overview of memberships, bookings, classes and messages
- Add/edit training classes, categories, trainers and plans
- Review member accounts, class bookings and contact messages

## Technologies used

| Area | Stack |
| --- | --- |
| Frontend | HTML5, CSS3, vanilla JavaScript |
| Backend | PHP 8.1+ with PDO MySQL |
| Database | MySQL / MariaDB |
| Local environment | XAMPP (Apache and MySQL) |

The website uses PHP and MySQL; **GitHub Pages cannot run it**. To use the full application, run it with XAMPP or another PHP/MySQL environment.

## Screenshots

| Desktop home | Mobile layout |
| --- | --- |
| ![Desktop home](docs/screenshots/homepage.jpg) | ![Mobile home](docs/screenshots/mobile.jpg) |

The gym, trainers, photos, class schedules and prices are fictional demonstration content. The gym imagery is generated for this project and stored locally in the repository.

## Run the website locally (Windows / XAMPP)

1. Download the repository using **Code → Download ZIP** and extract it.
2. Rename the extracted folder to **`IRONFIT_Gym_Management`**.
3. Copy it to `C:\xampp\htdocs\IRONFIT_Gym_Management`.
4. Start **Apache** and **MySQL** in the XAMPP Control Panel.
5. Open [phpMyAdmin](http://localhost/phpmyadmin/), choose **Import**, and select `database/ironfit.sql`.
6. Open **http://localhost/IRONFIT_Gym_Management/** in your browser.

The SQL script creates the database called **`ironfit`**, along with its tables and demonstration data. If your MySQL account differs from the default XAMPP setup, edit `includes/config.php` or set the database environment variables.

> **Important:** Importing `database/ironfit.sql` again drops and recreates the demo tables. If you've already installed IRONFIT and have data you want to keep, **do not re-import** the SQL file.

### Demo accounts (localhost only)

| Account | Email | Password |
| --- | --- | --- |
| Administrator | `admin@ironfit.test` | `Admin123!` |
| Member | `member@ironfit.test` | `Member123!` |

These credentials are included only for a local university demonstration. Do not deploy the seeded accounts publicly or use this project to handle actual payments or personal memberships.

## Project structure

```text
IRONFIT_Gym_Management/
├── index.php                Homepage
├── classes.php / class.php  Class browser and details
├── plans.php / membership.php  Membership selection
├── booking.php              Booking and cancellation
├── trainers.php             Trainer directory
├── register.php / login.php Member authentication
├── dashboard.php            Member dashboard
├── contact.php              Contact form
├── admin/                   Admin dashboard and management pages
├── assets/
│   ├── css/                 Main stylesheet and premium theme
│   ├── js/                  Frontend interactions
│   └── img/                 Gym photos and illustrations
├── database/ironfit.sql     SQL schema and sample data
├── includes/                Reusable PHP functions, layout and config
├── tests/                   Basic static project checks
└── docs/                    Database design and test notes
```

## How the booking system works

1. A member registers or logs in and chooses a demo plan.
2. The member selects a future class on the classes page.
3. The booking request is sent to `booking.php` using a POST form.
4. PHP checks the member's plan, remaining spaces and existing booking.
5. A MySQL transaction protects class capacity while the reservation is saved.
6. The member can see or cancel the reservation from the dashboard.

The database contains eight related tables: `users`, `categories`, `trainers`, `plans`, `classes`, `memberships`, `bookings`, and `messages`. See [database design](docs/DATABASE_DESIGN.md) for more details.

## Testing

To check file structure, database table declarations and PHP syntax (requires PHP CLI):

```bash
python tests/check_project.py
```

For practical test scenarios, see [TEST_CASES.md](docs/TEST_CASES.md). These automated checks do not replace running the website locally with Apache and MySQL.

## Notes

- Membership selection is a **demo action**; there is no payment gateway.
- Emails from the contact page are stored in the database, not sent to inboxes.
- The starter SQL data resets on import, so back up any changes before importing again.
- This is a university learning project rather than a production gym service.
