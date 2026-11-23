# IRONFIT — Simple presentation guide

## Two-minute introduction

"Our project is called IRONFIT. It is a gym membership and class booking website. We used HTML, CSS and JavaScript for responsive pages, PHP for server-side features, and MySQL to store data. Visitors can browse classes, coaches and plans. Registered members can activate a demo plan and reserve sessions. The admin dashboard manages all the data."

## Suggested 6–8 minute demo

1. **Home (45 seconds).** Show original dark-and-gold design, training categories and class cards.
2. **Search (45 seconds).** Open Classes, type `boxing`, choose a category. Point out that results come from SQL, not hard-coded HTML.
3. **Login (45 seconds).** Log in as `member@ironfit.test` using `Member123!`. Explain the PHP session and password hashing.
4. **Membership (60 seconds).** Visit Plans and show how a plan activates without a real payment. Explain `memberships` and `plans` tables.
5. **Booking (60 seconds).** Book a different future class. Show it in My Account; cancel it to demonstrate updates.
6. **Admin (90 seconds).** Log out. Login as `admin@ironfit.test`, `Admin123!`. Show statistics, create a class, edit it, and optionally delete it. Show other menus (plans/trainers/categories).
7. **Database (60 seconds).** In phpMyAdmin, show `ironfit`, especially `classes`, `users`, `bookings`, and `memberships`. Explain keys and foreign-key relationships.
8. **Contact and validation (45 seconds).** Submit a message; open the admin inbox. Try an invalid email to demonstrate validation.

## Likely TA questions with short answers

**Why PHP?** It processes requests on the server, checks sessions, validates data, and runs SQL queries.

**Why MySQL?** It stores related information in tables, so the website displays changing data.

**What is a primary key?** A unique identifier for a row, such as `classes.id`.

**What is a foreign key?** A column connecting one table to another, like `classes.trainer_id → trainers.id`.

**What is a session?** PHP stores authenticated user information between requests in `$_SESSION`.

**Why hash passwords?** So the database does not contain plaintext passwords; login checks using `password_verify()`.

**Why prepared statements?** They keep submitted values separate from SQL commands to reduce SQL injection risk.

**Why a responsive design?** The same pages rearrange correctly for desktop, tablet, and phone using CSS media queries.

**What happens if two members book the final spot?** The code uses a MySQL transaction and a row lock, then checks capacity before inserting.

**Is payment real?** No. Membership activation is a local demo action and explicitly does not process payment.

**What does JavaScript do?** It toggles the mobile navigation, checks certain form conditions, and confirms destructive actions.

**What were your own contributions?** Explain truthfully the code you worked on, revised, tested and understand.

## Presenting as a team

**Student 1:** [assigned features] — HTML, CSS, responsiveness.

**Student 2:** [assigned features] — PHP login, forms, sessions.

**Student 3 (if any):** [assigned features] — database, admin, bookings.

Update names and assignments to reflect your actual work. Everyone should be able to explain every part of the code.
