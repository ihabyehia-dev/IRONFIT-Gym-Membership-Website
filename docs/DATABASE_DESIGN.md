# Database design — IRONFIT (`ironfit`)

All data is stored in a MySQL database, using 8 related tables and InnoDB foreign keys.

```text
users (id PK) ───────────────┐
    ├── memberships.user_id  ├── bookings.user_id
    └── messages.user_id     │
plans (id PK) ─────── memberships.plan_id
categories (id PK) ── classes.category_id
trainers (id PK) ──── classes.trainer_id
classes (id PK) ───── bookings.class_id
```

| Table | Primary key | Key columns / purpose |
|---|---|---|
| users | id | email UNIQUE, password_hash, role, full_name |
| categories | id | name UNIQUE, description |
| trainers | id | name, specialty, bio, years, active |
| plans | id | name UNIQUE, monthly_price, perks, allows_classes |
| classes | id | category_id FK, trainer_id FK, title, starts_at, capacity |
| memberships | id | user_id FK, plan_id FK, start/end dates, status |
| bookings | id | user_id FK, class_id FK, UNIQUE(user_id,class_id), status |
| messages | id | user_id FK nullable, sender details, message, is_read |

**Constraints:** `NOT NULL`, `UNIQUE`, `CHECK`, `FOREIGN KEY`, typed `ENUM`, and selected indexes. Deletions of categories/trainers/plans in use are restricted to protect relationships. Bookings are deleted if their class is deleted, because there is no class to attend anymore.

**SQL concepts to explain:** `CREATE TABLE`, `INSERT INTO`, `SELECT`, `JOIN`, `WHERE`, `ORDER BY`, `COUNT(*)`, `UPDATE`, `DELETE`, prepared parameters, foreign keys, and transactions.

**Booking limit:** The booking process locks a single `classes` row and counts active reservations. It refuses a new reservation if current bookings reach the class capacity. A user has at most one booking row per class because of a composite unique key.

**Demo membership:** Plans are not payments. The website simply records that the member chose a plan for one month. The admin can change benefits or cancel it. Plan access to classes is stored in `plans.allows_classes`.
