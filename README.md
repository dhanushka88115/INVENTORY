# Web-Based Inventory Management System

A complete web-based Inventory Management System built with PHP (MVC), MySQL, HTML5, CSS3, JavaScript, and Bootstrap 5.

## Features Added as Requested
- **Core Modules**: Authentication, Dashboard, Inventory Management, Category Management, Stock Issue / Cart System, Search & Filter, Reports, Database Structure, Security.
- **Bonus Updates Implemented**:
  - **Barcode Support**: Search items by barcode in the Stock Issue module and add barcodes to your items.
  - **Audit Logs**: Automatically tracks user actions such as login/logout, create, update, and delete actions for auditing purposes.
  - **Stock Alerts Dashboard**: A visual module on the main dashboard for low-stock items.
  - **Advanced Search**: Capable of searching by sku, item name, barcode, and applying category filters.
  - **REST API Support**: Added a simple `/api/auth` and `/api/items` endpoint structure for data access from outer interfaces using token authentication.
  - **Mobile Responsive UI**: Customized sidebar and layouts tailored using Bootstrap 5 classes to look and adapt to mobile screens fully.

## Setup Instructions

1. Ensure you have a local server environment capable of running PHP >= 8.0 and MySQL (e.g. XAMPP, WAMP, Laragon).
2. Move this complete directory `INVENTORY` into your web root (e.g. `htdocs` or `www`).
3. If necessary, edit `config/config.php` to match your local database credentials (defaults use `localhost`, `root`, and empty password).
4. Run `setup.php` via browser by visiting `http://localhost/INVENTORY/setup.php`. This will:
   - Create the `inventory_db` database and all required tables.
   - Insert a hashed user based on bcrypt.
5. Visit `http://localhost/INVENTORY/` to access the system index wrapper.

### Default Login
- **Username**: `admin`
- **Password**: `admin123`

## Directory Structure
- `/app`: MVC core classes, Controllers, Models, Views.
- `/config`: Configuration and DB constants.
- `/public/assets`: Static styles, js scripts, and layouts.
- `/api`: (Optional) Can be used via MVC structure like `Controllers\Api`.

## Security Implementations
- Uses PDO Prepared Statements to prevent SQL injection.
- Passwords are encrypted using PHP `password_hash()` (bcrypt variant).
- Input sterilization across forms (filtering and sanitizing string via input filters).
- Basic Session authentication token management.

Developed by your AI Assistant!
