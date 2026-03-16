# Common Ground Website

A PHP/MySQL website for "Common Ground" coffee cart, featuring event packages and a full menu.

## Features
- **Landing Page**: Displays event packages and menu items.
- **Online Shopping**: Users can add packages and menu items to a cart and place orders.
- **User Authentication**: Separate login/registration for Users and Admins.
- **User Dashboard**: View order history and status.
- **Admin Panel**: Manage packages, menu items, users, and orders.
- **Responsive Design**: Clean, coffee-themed UI.

## Setup Instructions
1.  **Database**:
    -   Create a database named `common_ground`.
    -   Import the `database.sql` file into your MySQL server.
2.  **Configuration**:
    -   Check `config/db.php` and update the database credentials (host, username, password) if necessary.
3.  **Run**:
    -   Place the project folder in your web server's root (e.g., `htdocs` for XAMPP).
    -   Access the site via `http://localhost/CommonGround`.
4.  **Admin Login**:
    -   Username: `admin`
    -   Password: `admin123`

## Directory Structure
- `/admin`: Admin-specific pages.
- `/assets`: CSS, JS, and Images.
- `/config`: Database connection.
- `/includes`: Helper functions and shared logic.
- `index.php`: Landing page.
- `login.php`/`register.php`: Authentication.
- `database.sql`: SQL schema and initial data.
