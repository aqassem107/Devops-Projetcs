# Project 02: Deploying a LEMP Stack Application on AWS EC2

## Project Overview

This project demonstrates deploying a simple PHP-based web application on an AWS EC2 instance using the LEMP stack.

The infrastructure consists of Linux (Ubuntu), Nginx, MySQL, and PHP-FPM. The application connects to MySQL using PHP Data Objects (PDO), allowing users to be added and displayed through a web interface.

The main objective is to gain practical experience with Linux administration, AWS infrastructure, web server configuration, database administration, and application deployment.

## Architecture

```text
                  Internet
                     |
                     | HTTP (Port 80)
                     |
              AWS Security Group
                     |
                     |
                Nginx Server
                     |
                     | FastCGI
                     |
                  PHP-FPM
                     |
                     | PDO
                     |
                MySQL Server
                     |
                     |
                  lemp_db
                     |
                   users
```

### Technology Stack

| Component | Technology |
|---|---|
| Cloud Provider | AWS |
| Compute | Amazon EC2 |
| Operating System | Ubuntu Server 24.04 LTS |
| Web Server | Nginx 1.24 |
| Application Runtime | PHP 8.3 |
| PHP Process Manager | PHP-FPM |
| Database | MySQL 8.0 |
| Database Interface | PDO |
| Database Character Set | UTF8MB4 |

## AWS Infrastructure

The application was deployed on a new EC2 instance with the following configuration:

| Setting | Value |
|---|---|
| Instance Name | lemp-web-server |
| Instance Type | t3.micro |
| vCPU | 2 |
| Memory | Approximately 1 GiB |
| Operating System | Ubuntu Server 24.04 LTS |
| Region | Frankfurt (eu-central-1) |
| Root Volume | 8 GiB |
| Storage Type | EBS |

### Security Group

The following inbound rules were configured:

| Protocol | Port | Source | Purpose |
|---|---:|---|---|
| TCP | 22 | My IP | SSH administration |
| TCP | 80 | 0.0.0.0/0 | HTTP web access |

MySQL port 3306 was not exposed to the internet because the application and database run on the same EC2 instance.

## Implementation Steps

### 1. EC2 Instance Provisioning

- Created a new EC2 instance.
- Selected Ubuntu Server 24.04 LTS.
- Configured instance networking and security group.
- Created and downloaded an SSH key pair.
- Connected to the instance using SSH.

![EC2 Instance Running](screenshots/01-ec2-instance-running.png)

![EC2 Instance Details](screenshots/02-ec2-instance-details.png)

### 2. System Preparation

Updated the Ubuntu package repositories and installed available updates.

```bash
sudo apt update
sudo apt upgrade -y
```

Verified the operating system and available resources.

![System Information](screenshots/03-system-information.png)

### 3. Nginx Installation

Installed Nginx:

```bash
sudo apt install nginx -y
```

Enabled and verified the service:

```bash
sudo systemctl enable nginx
sudo systemctl status nginx
```

Tested the web server locally:

```bash
curl -I http://localhost
```

Configured the default web root:

```text
/var/www/html
```

Created a custom HTML page to verify Nginx functionality.

![Nginx Installation](screenshots/04-nginx-installation.png)

![Nginx Default Page](screenshots/05-nginx-default-page.png)

### 4. PHP and PHP-FPM Installation

Installed PHP-FPM and the MySQL PHP extension:

```bash
sudo apt install php-fpm php-mysql -y
```

Verified the PHP version:

```bash
php -v
```

Checked the PHP-FPM service:

```bash
sudo systemctl status php8.3-fpm
```

PHP-FPM was configured to listen on the Unix socket:

```text
/run/php/php8.3-fpm.sock
```

![PHP-FPM Running](screenshots/06-php-fpm-running.png)

### 5. Nginx and PHP-FPM Integration

Configured the Nginx default server block to process PHP files through PHP-FPM.

Configuration:

```nginx
index index.php index.html index.htm;

location ~ \.php$ {
    include snippets/fastcgi-php.conf;
    fastcgi_pass unix:/run/php/php8.3-fpm.sock;
}
```

Validated and reloaded the Nginx configuration:

```bash
sudo nginx -t
sudo systemctl reload nginx
```

Created a temporary PHP test page and verified PHP execution through Nginx.

![Nginx PHP Integration](screenshots/07-nginx-php-integration.png)

### 6. MySQL Server Installation

Installed MySQL Server:

```bash
sudo apt install mysql-server -y
```

Verified the service:

```bash
sudo systemctl status mysql
```

Connected to MySQL using the Ubuntu root account:

```bash
sudo mysql
```

Verified the installed MySQL version:

```sql
SELECT VERSION();
```

![MySQL Server Running](screenshots/08-mysql-server-running.png)

### 7. Database and User Configuration

Created the application database:

```sql
CREATE DATABASE lemp_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Created a dedicated database user:

```sql
CREATE USER 'lemp_user'@'localhost'
IDENTIFIED BY 'YOUR_STRONG_PASSWORD';
```

Granted permissions only on the application database:

```sql
GRANT ALL PRIVILEGES ON lemp_db.*
TO 'lemp_user'@'localhost';
```

Verified the assigned privileges:

```sql
SHOW GRANTS FOR 'lemp_user'@'localhost';
```

Tested the connection using the dedicated database account:

```bash
mysql -u lemp_user -p lemp_db
```

![MySQL Database User Test](screenshots/09-mysql-database-user-test.png)

### 8. Database Table Creation

Created a `users` table:

```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Verified the table structure:

```sql
SHOW TABLES;
DESCRIBE users;
```

![MySQL Users Table](screenshots/10-mysql-users-table.png)

### 9. Secure Database Configuration

Created a configuration directory outside the Nginx document root:

```text
/var/www/lemp-config/
```

Created the database connection file:

```text
/var/www/lemp-config/db.php
```

Configured the directory and file permissions:

```bash
sudo chown root:www-data /var/www/lemp-config
sudo chmod 750 /var/www/lemp-config

sudo chown root:www-data /var/www/lemp-config/db.php
sudo chmod 640 /var/www/lemp-config/db.php
```

The PHP application uses PDO to establish a connection with MySQL.

Database configuration is stored outside the public web directory to prevent direct HTTP access to database credentials.

### 10. PHP and MySQL Connectivity Test

Created a temporary PHP test script that:

- Loads the database configuration.
- Establishes a PDO connection.
- Executes a database query.
- Retrieves the current database and MySQL user.

Verified the successful connection:

```text
Database connection successful!
Database: lemp_db
MySQL User: lemp_user@localhost
```

The temporary test file was removed after verification.

![PHP MySQL Connection](screenshots/11-php-mysql-connection.png)

### 11. PHP Application Deployment

Created a simple PHP User Management application in:

```text
/var/www/html/index.php
```

The application provides:

- A web form to add new users.
- Input validation for names and email addresses.
- PDO prepared statements for database operations.
- Duplicate email handling.
- Display of registered users from MySQL.

The application retrieves records from the `users` table and displays them through the web interface.

PHP syntax was validated:

```bash
sudo php -l /var/www/html/index.php
```

Tested the application locally:

```bash
curl http://localhost/
curl -I http://localhost/
```

The application returned HTTP 200 OK.

![Application Running CLI](screenshots/12-lemp-application-running-cli.png)

![Application Running GUI](screenshots/13-lemp-application-running-gui.png)

### 12. Application Functional Testing

Tested adding a new user through the web interface.

Verified that:

- The application accepted the submitted user information.
- PHP processed the form submission.
- PDO executed the INSERT query.
- MySQL stored the new user record.
- The application displayed the success message and the added user.

![Application Add User](screenshots/14-lemp-application-add-user.png)

## Security Considerations

The following security practices were implemented:

- SSH access restricted to the administrator's public IP.
- MySQL port 3306 not exposed to the internet.
- Dedicated MySQL application account instead of using root.
- Database privileges restricted to `lemp_db`.
- Database configuration stored outside the web root.
- File permissions configured to restrict access to database credentials.
- PDO prepared statements used for database insertion.
- User input validated before database operations.
- HTML output escaped using `htmlspecialchars()`.

## Troubleshooting and Verification Commands

| Task | Command |
|---|---|
| Check Nginx | `sudo systemctl status nginx` |
| Check PHP-FPM | `sudo systemctl status php8.3-fpm` |
| Check MySQL | `sudo systemctl status mysql` |
| Test Nginx configuration | `sudo nginx -t` |
| Reload Nginx | `sudo systemctl reload nginx` |
| Check PHP version | `php -v` |
| Check PHP syntax | `sudo php -l /var/www/html/index.php` |
| Test HTTP response | `curl -I http://localhost/` |
| Check Nginx errors | `sudo tail -f /var/log/nginx/error.log` |
| Check MySQL logs | `sudo journalctl -u mysql -n 50` |
| Check memory | `free -h` |

## Project Outcome

Successfully deployed and tested a PHP-based web application using the LEMP stack on AWS EC2.

The project provided practical experience with:

- AWS EC2 provisioning and networking.
- Linux server administration.
- Nginx configuration and PHP-FPM integration.
- MySQL installation and database administration.
- Database users and permission management.
- PHP and MySQL connectivity using PDO.
- Basic web application deployment.
- Application testing and troubleshooting.
- Linux file permissions and basic security practices.

## Future Improvements

Potential improvements for future iterations:

- Configure HTTPS using Let's Encrypt.
- Configure a custom domain name.
- Implement stronger application authentication and session management.
- Add automated database backups.
- Introduce monitoring and centralized logging.
- Separate the database tier from the web server.
- Automate deployment using Bash scripts or Ansible.
- Introduce CI/CD pipelines.

---

**Project:** 02 - Deploying a LEMP Stack Application

**Environment:** AWS EC2 / Ubuntu 24.04 LTS

**Stack:** Linux, Nginx, MySQL, PHP-FPM

**Status:** Successfully deployed and tested.
