# EventPro Backend Notes

## Stack

- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL

## Setup

1. Start Apache and MySQL using XAMPP, WAMP, Laragon, or another local PHP server.
2. Create/import the database using `backend/schema.sql`.
3. Confirm the database settings in `backend/config.php`.
4. Visit `backend/seed_users.php` once in the browser to create demo login accounts.
5. Open `index.html` in the project through your local server.
6. After admin login, use `dashboard.php` and the PHP management pages for working CRUD features.

## Demo Accounts

- Admin email: `admin@eventpro.test`
- User email: `user@eventpro.test`
- Password for both accounts: `password123`

The demo users are created by `backend/seed_users.php` with the plain text password shown above.

## Next Backend Tasks

- Add user registration.
- Add user dashboard and "My bookings" page.
- Add file upload for event/service images.
- Add activity logs for admin actions.
