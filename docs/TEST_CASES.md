# Manual test cases for your XAMPP lab demo

Mark these as you verify them **on your own laptop**, with a running Apache and MySQL server.

## Setup and pages
- [ ] Apache and MySQL both green in XAMPP.
- [ ] `http://localhost/IRONFIT_Gym_Management/` opens (no 404).
- [ ] Home page loads image assets, styles and navigation.
- [ ] Classes, Trainers, Memberships, About, Contact all open.
- [ ] On mobile width (Chrome DevTools), menu opens and closes.
- [ ] Keyboard tab focus is visible and every form field has a label.
- [ ] Browser DevTools Console shows no errors.

## Authentication
- [ ] Register a new member account (real-looking but fictional email).
- [ ] Registration rejects duplicate email / mismatched passwords / too-short password.
- [ ] Login accepts the new account with its password.
- [ ] Wrong password shows friendly error.
- [ ] Logout clears the session and returns to home.
- [ ] Member cannot access `/admin/index.php` (403).

## Memberships and classes
- [ ] Plans are loaded from MySQL.
- [ ] New member has no active membership.
- [ ] Selecting Basic creates a demo membership but does not allow group booking.
- [ ] Upgrading to Plus allows class booking.
- [ ] Class search filters by keyword and training category.
- [ ] Clicking a class shows correct trainer, date, time, spots and level.
- [ ] Member can reserve an open future class.
- [ ] Member cannot book twice into the same class.
- [ ] Booked class appears in My Account.
- [ ] Cancelling a booking updates My Account and frees a space.
- [ ] A full class rejects booking (can test with capacity=1 and one existing booking).
- [ ] Past sessions cannot be booked.
- [ ] Switching membership changes displayed plan, no payment is collected.

## Contact and admin
- [ ] Contact form rejects invalid email and short message.
- [ ] Contact message appears in Admin > Messages.
- [ ] Admin can mark a message read and delete it.
- [ ] Admin statistics match stored records.
- [ ] Admin creates a new class and it appears publicly.
- [ ] Admin edits a class's time, title, category or trainer.
- [ ] Admin deletes a class; it is removed from the class page.
- [ ] Admin adds/edits category, coach and membership plan.
- [ ] Admin cannot delete a category/trainer/plan used in another table (friendly warning).
- [ ] Admin can view bookings, memberships and registered members.
- [ ] Admin can cancel a booking or membership.

## Before submission
- [ ] Add real team names / university IDs to README.
- [ ] Each member knows what code they contributed and can explain it.
- [ ] No broken links, missing images, or console errors.
- [ ] HTML/CSS pages viewed at desktop and mobile sizes.
- [ ] No test passwords are used on a public website.
- [ ] SQL, README, assets and all PHP files are inside the submission ZIP.
- [ ] Team has attended the weekly TA checkpoints.
