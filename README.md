# Expense Tracker

A PHP-based Expense Tracker web application that helps users manage and monitor their daily expenses.

## About the Project

Expense Tracker is a learning project built using PHP, MySQL, PDO, HTML, CSS, and JavaScript.

Users can register, log in, record expenses, edit or delete their expenses, and view spending summaries through a dashboard.

The application uses session-based authentication, prepared SQL statements, and CSRF protection to improve security.

## Features

- User registration and login
- Secure password hashing and verification
- Session-based authentication
- Automatic session timeout after inactivity
- Add new expenses
- View all personal expenses
- Edit and delete expenses
- Search and filter expenses
- Sort and paginate expense records
- Export expenses to CSV
- Dashboard with spending summaries
- Monthly expense overview
- Category-wise expense breakdown
- Responsive user interface
- CSRF protection
- Input validation and output escaping
- PDO prepared statements for database operations

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP 8.2 | Backend development |
| MySQL | Database management |
| PDO | Database connectivity |
| HTML5 | Page structure |
| CSS3 | Styling and responsive design |
| JavaScript | Interactive features |
| Chart.js | Dashboard charts |
| Composer | PHP dependency management |
| PHPUnit | Existing project test suite |
| Git and GitHub | Version control |

## Requirements

To run this project locally, you need:

- PHP 8.2 or later
- MySQL
- Apache server (XAMPP recommended)
- Composer
- Git
- A web browser

## Installation and Setup

Follow these steps to run the project on your local machine.

### 1. Clone the Repository

```bash
git clone https://github.com/Ajay-sah18/expense-tracker.git
cd expense-tracker
```

### 2. Install Dependencies

Install the required PHP packages using Composer:

```bash
composer install
```

### 3. Create the Database

1. Start Apache and MySQL using XAMPP.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Create a new database named `expense_tracker`.
4. Select the database and open the **Import** tab.
5. Import the `database/schema.sql` file from the project folder.

### 4. Configure Environment Variables

Create your own `.env` file by copying `.env.example`.

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

**Linux/macOS:**

```bash
cp .env.example .env
```

Open `.env` and update the database credentials according to your local MySQL configuration:

```env
DB_HOST=localhost
DB_NAME=expense_tracker
DB_USER=root
DB_PASS=
```

**Important:** Never commit your `.env` file or share your database credentials publicly. The `.env` file is excluded from Git through `.gitignore`.

### 5. Configure Apache and Run the Application

For security, Apache should serve the project's `public/` directory rather than the project root.

If you are using XAMPP:

1. Open `C:\xampp\apache\conf\extra\httpd-vhosts.conf`.
2. Add a virtual host configuration. Replace the example project path with your actual project path.

```apache
<VirtualHost *:80>
    ServerName expense-tracker.test
    DocumentRoot "C:/path/to/expense-tracker/public"

    <Directory "C:/path/to/expense-tracker/public">
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

3. Make sure Apache's virtual-host configuration is enabled in `httpd.conf`.
4. Open the Windows hosts file as Administrator:

   `C:\Windows\System32\drivers\etc\hosts`

5. Add this line:

```text
127.0.0.1 expense-tracker.test
```

6. Restart Apache from the XAMPP Control Panel.

Open the application in your browser:

```text
http://expense-tracker.test
```

You will be redirected to the login page. Register a new account to start using the application.

## Code Quality

This project uses PHP_CodeSniffer (PHPCS) to check PHP code against the PSR-12 coding standard.

Run the following Composer scripts from the project root:

**Check coding style:**

```bash
composer check-style
```

**Automatically fix coding-style issues where possible:**

```bash
composer fix-style
```

Review any automatically modified files before committing changes.

## Screenshots

### Dashboard

![Expense Tracker Dashboard](screenshots/dashboard.png)

### View Expenses

![View Expenses](screenshots/view-expenses.png)

### Login

![Login Page](screenshots/login.png)

## Project Structure

```text
expense-tracker/
|-- public/              # Publicly accessible application files
|   |-- assets/          # CSS and other public assets
|   |-- auth/            # Login and registration pages
|   |-- index.php        # Application entry point
|   |-- dashboard.php    # Dashboard
|   |-- add-expense.php  # Add expenses
|   |-- edit-expense.php # Edit expenses
|   |-- view-expenses.php
|   |-- export.php       # CSV export
|   |-- logout.php
|   |-- .htaccess        # Public directory security rules
|
|-- config/              # Database and authentication configuration
|-- database/            # Database schema
|-- src/                 # Reusable PHP classes and services
|-- tests/               # Existing project tests
|-- vendor/              # Composer dependencies (generated)
|-- .env                 # Private environment configuration (not committed)
|-- .env.example         # Environment configuration template
|-- .gitignore           # Git ignore rules
|-- composer.json        # Composer configuration
|-- composer.lock        # Locked dependency versions
|-- phpcs.xml            # PHP CodeSniffer configuration
|-- phpunit.xml          # PHPUnit configuration
|-- LICENSE              # Project license
|-- README.md            # Project documentation
```

**Note:** `test-connection.php` is a local PDO learning file. It is excluded from Git and is not required to run the application.

**Security note:** The `public/` directory is the web server's document root. Configuration files, environment variables, Composer files, database files, tests, and other private project resources remain outside it.
