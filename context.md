# Event Management System - Project Context

## Project Goal

Build a final year project for an Event Management System. The system should support two main access levels:

- User: can log in, view events/services, make bookings, track booking status, and view their booking history.
- Admin: can log in, manage dashboard data, events, services, bookings, users, and generate reports.

The project should look polished enough for a final year defense, with a clear concept, structured modules, clean UI, and realistic workflows.

## Core Modules Requested

1. User login page
2. Admin login page
3. Dashboard
4. Event management
5. Service management
6. Booking management
7. User management
8. Generate report

## Suggested System Concept

The system can be presented as a complete event planning and booking platform where users can discover event packages and services, request bookings, and track their status, while administrators manage the operational side.

Recommended project title:

> EventPro: A Web-Based Event Management and Booking System

Alternative titles:

- Smart Event Management and Booking System
- Web-Based Event Planning and Reservation System
- EventHub: An Integrated Event Management Platform

## Recommended User Roles

### User

Users should be able to:

- Create an account or log in.
- View available events or event categories.
- View available services such as catering, decoration, photography, venue setup, sound system, and ushering.
- Book an event or request services.
- Select event date, location, number of guests, and preferred services.
- Track booking status: Pending, Approved, Completed, Cancelled.
- View booking history.
- Update profile details.

### Admin

Admins should be able to:

- Log in through a separate admin login page.
- View dashboard statistics.
- Add, edit, delete, and view events.
- Add, edit, delete, and view services.
- Approve, reject, update, and view bookings.
- Manage users.
- Generate reports by date range, event type, service type, booking status, or revenue.

## Design Ideas To Make It Look Better

### 1. Strong Dashboard

The admin dashboard should show:

- Total users
- Total events
- Total services
- Total bookings
- Pending bookings
- Approved bookings
- Completed bookings
- Cancelled bookings
- Recent bookings table
- Revenue or estimated booking value

Use charts for:

- Monthly bookings
- Booking status distribution
- Popular services
- Events by category

### 2. Modern UI Structure

Use a clean admin layout:

- Sidebar navigation
- Top bar with admin name/profile icon
- Dashboard cards
- Tables with action buttons
- Search and filter inputs
- Status badges
- Modal forms for create/edit actions, if suitable

Suggested navigation:

- Dashboard
- Events
- Services
- Bookings
- Users
- Reports
- Settings / Profile
- Logout

### 3. Better User Experience

For normal users:

- A simple landing or home page showing available event services.
- Event/service cards with images, prices, and descriptions.
- Booking form with clear fields.
- Booking status page.
- Profile page.

### 4. Professional Features For Final Year Defense

Add features that demonstrate real system thinking:

- Role-based authentication.
- Booking status workflow.
- Search and filtering.
- Report generation.
- Printable or downloadable reports.
- Form validation.
- Responsive design for mobile and desktop.
- Activity log for admin actions.
- Notification messages after actions.

### 5. Report Ideas

Reports can include:

- All bookings report
- Bookings by date range
- Bookings by status
- User activity report
- Revenue report
- Popular services report
- Event category report

Each report should show:

- Report title
- Date generated
- Filters used
- Summary cards
- Detailed table
- Print/download button

## Suggested Pages

### Public/User Pages

- Home page
- User login
- User register
- User dashboard
- Events/services listing
- Booking form
- My bookings
- User profile

### Admin Pages

- Admin login
- Admin dashboard
- Manage events
- Manage services
- Manage bookings
- Manage users
- Generate reports
- Admin profile/settings

## Suggested Database Tables

Possible database structure:

### users

- id
- full_name
- email
- phone
- password
- role
- status
- created_at

### events

- id
- title
- category
- description
- location
- price
- image
- status
- created_at

### services

- id
- name
- category
- description
- price
- image
- status
- created_at

### bookings

- id
- user_id
- event_id
- service_id
- event_date
- location
- guest_count
- total_amount
- status
- notes
- created_at

### reports

- id
- report_type
- generated_by
- date_from
- date_to
- created_at

### activity_logs

- id
- admin_id
- action
- description
- created_at

## UI Style Direction

Recommended style:

- Clean, professional, and modern.
- Use a restrained color palette such as navy, white, soft gray, teal, and amber accents.
- Avoid an overly colorful or childish look.
- Use clear icons for dashboard navigation.
- Use status badges:
  - Pending: amber
  - Approved: blue/green
  - Completed: green
  - Cancelled: red

Possible fonts:

- Inter
- Poppins
- Nunito Sans

## Selected Tech Stack

The user selected this stack on 2026-05-14:

- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Database: MySQL

The project should be built as a traditional PHP/MySQL web application with clean static frontend pages first, then PHP handlers connected to MySQL.

## Development Notes

- The project folder checked by Codex was: `C:\Users\USER\Desktop\Final year project`
- At the start of this conversation, the folder appeared empty.
- Current request from user: create a final year project concept for an Event Management System and create this `context.md` file to store prompt changes/history for continuation in another model.

## Conversation / Change History

### 2026-05-13

- User requested a final year project on an Event Management System.
- Required features listed by user:
  - User login page
  - Admin login page
  - Dashboard
  - Event management
  - Service management
  - Booking management
  - User management
  - Generate report
- User also requested ideas to improve the project concept and appearance.
- Codex inspected `C:\Users\USER\Desktop\Final year project`; the folder appeared empty.
- Codex created this `context.md` file to preserve project concept, feature scope, design ideas, and continuation notes.

### 2026-05-14

- User selected the technology stack:
  - Frontend: HTML, CSS, JavaScript
  - Backend: PHP
  - Database: MySQL
- Codex updated this context file to reflect the selected stack.
- Codex started scaffolding the project as a traditional PHP/MySQL web application.
- Codex added initial frontend pages:
  - `index.html`
  - `login.html`
  - `admin-login.html`
  - `dashboard.html`
  - `events.html`
  - `services.html`
  - `bookings.html`
  - `users.html`
  - `reports.html`
- Codex added shared assets:
  - `assets/css/style.css`
  - `assets/js/app.js`
- Codex added backend starter files:
  - `backend/config.php`
  - `backend/login.php`
  - `backend/schema.sql`
  - `backend/seed_users.php`
  - `backend/README.md`
- PHP was not available on the current PATH during Codex verification, so PHP syntax checks could not be run in this environment.
- User requested CRUD functions.
- Codex added working PHP CRUD pages:
  - `dashboard.php`
  - `events.php`
  - `services.php`
  - `bookings.php`
  - `users.php`
  - `reports.php`
  - `admin-layout.php`
- Codex added backend session/helper files:
  - `backend/auth.php`
  - `backend/logout.php`
- Codex updated `backend/login.php` so successful admin login redirects to `dashboard.php`.
- CRUD features now include create, read, update, and delete for events, services, bookings, and users.
- Reports page now supports booking status/date filtering, summary totals, revenue, and print view.

## Next Recommended Steps

1. Complete the HTML/CSS/JavaScript frontend screens.
2. Connect login/register forms to PHP authentication.
3. Import the MySQL schema.
4. Build PHP CRUD handlers for events, services, bookings, and users.
5. Add reports page logic.
6. Polish the UI and add sample data for demonstration.
