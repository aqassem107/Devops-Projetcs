# LAMP Application

A simple PHP and MySQL application deployed on AWS EC2 as part of a LAMP stack implementation.

## 1. Application Overview

This application demonstrates PHP integration with a MySQL database using PDO.

It allows users to register their names and email addresses and displays the registered records.

## 2. Application Files

| File | Description |
|---|---|
| `index.php` | Main PHP application and user interface |
| `db.php.example` | Sample database connection configuration |
| `database.sql` | Database and table creation script |

## 3. Requirements

- Ubuntu Server 24.04 LTS
- Apache HTTP Server
- MySQL Server 8.0
- PHP 8.3
- PHP PDO MySQL extension

## 4. Database Setup

From the project root directory, create the database and users table:

```bash
sudo mysql < src/database.sql
```

The SQL script creates:

- Database: `lamp_db`
- Table: `users`
- Primary key: `id`
- Unique email constraint
- Automatic creation timestamp

## 5. Database User Configuration

Create a dedicated MySQL application user and grant the required permissions:

```sql
CREATE USER 'lamp_user'@'localhost'
IDENTIFIED BY 'YOUR_STRONG_PASSWORD';

GRANT ALL PRIVILEGES ON lamp_db.*
TO 'lamp_user'@'localhost';

SHOW GRANTS FOR 'lamp_user'@'localhost';
```

Use a strong password and never use the MySQL root account in the PHP application.

## 6. Database Connection Configuration

Create a directory outside Apache's public document root:

```bash
sudo mkdir -p /var/www/lamp-config
```

Copy the example configuration file:

```bash
sudo cp src/db.php.example /var/www/lamp-config/db.php
```

Edit the configuration file and set the database credentials:

```bash
sudo nano /var/www/lamp-config/db.php
```

Set appropriate ownership and permissions:

```bash
sudo chown ubuntu:www-data /var/www/lamp-config
sudo chmod 750 /var/www/lamp-config

sudo chown ubuntu:www-data /var/www/lamp-config/db.php
sudo chmod 640 /var/www/lamp-config/db.php
```

The application loads the configuration using:

```php
require_once '/var/www/lamp-config/db.php';
```

**Security:** The actual `db.php` file contains credentials and must never be committed to Git or stored inside the public web document root.

## 7. Application Deployment

Create the application directory:

```bash
sudo mkdir -p /var/www/html/lamp-app
```

Copy the application source files:

```bash
sudo cp src/index.php /var/www/html/lamp-app/
```

Ensure Apache has the required permissions to read the application files.

The database configuration remains outside the public web document root.

## 8. Application Features

- User registration through an HTML form.
- Name and email input validation.
- Email format validation.
- Database insertion using PDO prepared statements.
- Display of registered users.
- Duplicate email detection.
- HTML output escaping using `htmlspecialchars()`.
- Error logging without exposing database exception details to users.

## 9. Accessing the Application

Open the application using the EC2 public IP address:

```text
http://YOUR_EC2_PUBLIC_IP/lamp-app/
```

Replace `YOUR_EC2_PUBLIC_IP` with the actual EC2 public IP address.

## 10. Security Considerations

- Use a dedicated database application account.
- Restrict database access to localhost.
- Never expose MySQL port 3306 to the public internet.
- Keep database credentials outside the public web root.
- Never commit passwords or private credentials.
- Use prepared statements to protect against SQL injection.
- Escape user-generated content before displaying it.

## 11. Future Improvements

- Add CSRF protection.
- Implement stronger server-side input validation.
- Add user authentication and session management.
- Configure HTTPS using TLS certificates.
- Introduce automated application deployment.
- Add application monitoring and centralized logging.