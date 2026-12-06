# Project 01 – Deploying a LAMP Stack Application on AWS

## 1. Project Overview

This project demonstrates the deployment of a LAMP (Linux, Apache, MySQL, PHP) stack on an AWS EC2 instance.

The objective was to provision an Ubuntu server, install and configure the required services, deploy a PHP application, connect it to a MySQL database, and validate the complete application stack.

## 2. Project Objectives

- Provision an EC2 instance on AWS.
- Configure secure SSH access through an AWS Security Group.
- Install and configure Apache HTTP Server.
- Install and secure MySQL Server.
- Create an application database and a dedicated database user.
- Install PHP and the required extensions.
- Deploy a PHP application integrated with MySQL.
- Validate application functionality and database connectivity.
- Document the implementation with screenshots.

## 3. Architecture

```text
                   Internet
                      |
                      |
             AWS Security Group
              |             |
           SSH (22)      HTTP (80)
              |             |
              +------ EC2 Instance ------+
                     Ubuntu 24.04.5       |
                                          |
                                    Apache HTTP
                                          |
                                      PHP 8.3
                                          |
                                     PDO MySQL
                                          |
                                      MySQL 8.0
                                  (localhost only)
```

## 4. Technologies Used

| Technology | Version / Details | Purpose |
|---|---|---|
| AWS EC2 | t3.micro | Cloud compute |
| Ubuntu Server | 24.04.5 LTS | Operating system |
| Apache | Ubuntu package | Web server |
| MySQL | 8.0.46 | Relational database |
| PHP | 8.3.6 | Application runtime |
| PDO MySQL | PHP extension | PHP database connectivity |
| AWS Security Group | Inbound rules | Network access control |
| SSH | OpenSSH | Remote administration |
| Git | GitHub | Version control |

## 5. AWS Infrastructure

| Setting | Value |
|---|---|
| AWS Region | Frankfurt (eu-central-1) |
| Availability Zone | eu-central-1a |
| Instance Name | lamp-web-server |
| Instance Type | t3.micro |
| Operating System | Ubuntu Server 24.04 LTS |
| Root Volume | 8 GiB gp3 |
| Web Access | HTTP (80) |
| Administration | SSH (22), restricted to administrator IP |

The Security Group was configured to allow HTTP access and restrict SSH access to the administrator's public IP address.

MySQL was kept local to the EC2 instance and was not exposed to the public internet.

## 6. Implementation

### Step 1 – AWS Infrastructure Provisioning

- Selected the Frankfurt AWS Region.
- Launched an Ubuntu Server 24.04 LTS EC2 instance.
- Configured a t3.micro instance with an 8 GiB gp3 root volume.
- Created and configured the Security Group.
- Restricted SSH access to the administrator's IP address.
- Allowed HTTP traffic on port 80.
- Connected to the instance using SSH.

### Step 2 – Linux Server Verification

Verified the operating system, kernel, memory, and disk utilization.

Commands used:

```bash
lsb_release -a
uname -r
free -h
df -h
```

### Step 3 – Apache Installation

Installed Apache and enabled the service:

```bash
sudo apt update
sudo apt install apache2 -y
sudo systemctl enable --now apache2
sudo systemctl status apache2
```

Verified the Apache default page through the EC2 public IP address.

### Step 4 – MySQL Installation and Configuration

Installed and enabled MySQL:

```bash
sudo apt install mysql-server -y
sudo systemctl enable --now mysql
sudo systemctl status mysql
```

Verified the installed version:

```bash
sudo mysql -e "SELECT VERSION();"
```

Executed the MySQL security configuration:

```bash
sudo mysql_secure_installation
```

The configuration included removing anonymous users, disabling remote root login, removing the test database, and reloading privilege tables.

### Step 5 – Database and Application User Creation

Created the application database:

```sql
CREATE DATABASE lamp_db;
```

Created a dedicated application user and granted access to the application database:

```sql
CREATE USER 'lamp_user'@'localhost'
IDENTIFIED BY 'YOUR_STRONG_PASSWORD';

GRANT ALL PRIVILEGES ON lamp_db.*
TO 'lamp_user'@'localhost';

SHOW GRANTS FOR 'lamp_user'@'localhost';
```

The application user was configured for local database access.

### Step 6 – PHP Installation and Configuration

Installed PHP and the required Apache and MySQL extensions:

```bash
sudo apt install php libapache2-mod-php php-mysql -y
```

Verified the PHP version and required modules:

```bash
php -v
php -m | grep -E 'mysqli|PDO|pdo_mysql'
```

Verified Apache PHP integration and restarted Apache:

```bash
sudo apache2ctl -M | grep -E 'php|mpm'
sudo systemctl restart apache2
```

### Step 7 – Application Deployment

Created a PHP application under the Apache document root.

The application provides:

- A form to submit a user's name and email address.
- Input validation.
- Database insertion using PDO prepared statements.
- A table displaying registered users.
- Duplicate email validation.
- Output escaping using `htmlspecialchars()`.

The database configuration was stored outside the web document root:

```text
/var/www/lamp-config/db.php
```

The application loads this configuration file without exposing database credentials through the web root.

### Step 8 – Application Validation

Accessed the application through the EC2 public IP:

```text
http://YOUR_EC2_PUBLIC_IP/lamp-app/
```

Validated successful database connectivity, user registration, and duplicate email handling.

## 7. Testing and Validation

| Test | Expected Result | Status |
|---|---|---|
| EC2 instance provisioning | Instance launched successfully | Passed |
| SSH connectivity | Remote SSH access successful | Passed |
| Apache service | Active and enabled | Passed |
| Apache web page | Default page accessible | Passed |
| MySQL service | Active and enabled | Passed |
| MySQL database | `lamp_db` created | Passed |
| Application database user | Permissions verified | Passed |
| PHP installation | PHP and required extensions available | Passed |
| Apache PHP integration | PHP module loaded | Passed |
| Database connectivity | PHP connected to MySQL | Passed |
| User registration | User record inserted successfully | Passed |
| Duplicate email validation | Duplicate entry rejected | Passed |

## 8. Screenshots

### AWS Infrastructure and Linux

![EC2 Instance Running](screenshots/01-ec2-instance-running.png)

![EC2 Instance Details](screenshots/02-ec2-instance-details.png)

![SSH Connection](screenshots/03-ssh-connection.png)

![System Information](screenshots/04-system-information.png)

### Apache Installation and Verification

![Apache Installation](screenshots/05-apache-installation.png)

![Apache Default Page](screenshots/06-apache-default-page.png)

### MySQL Installation and Configuration

![MySQL Installation](screenshots/07-mysql-installation.png)

![MySQL Version](screenshots/08-mysql-version.png)

![MySQL Security Configuration](screenshots/09-mysql-security-configuration.png)

![MySQL Database Creation](screenshots/10-mysql-database-creation.png)

![MySQL Application User Permissions](screenshots/11-mysql-application-user-permissions.png)

![MySQL User Connection](screenshots/12-mysql-user-connection.png)

### PHP and Application Deployment

![PHP Installation and Modules](screenshots/13-php-installation-and-modules.png)

![PHP Apache Integration](screenshots/14-php-apache-integration.png)

![MySQL Users Table](screenshots/15-mysql-users-table.png)

![LAMP Application Working](screenshots/16-lamp-application-working.png)

## 9. Security Considerations

- SSH access was restricted to the administrator's public IP address.
- HTTP access was allowed through the AWS Security Group.
- MySQL was not exposed to the public internet.
- A dedicated MySQL application user was created instead of using the root account.
- MySQL anonymous users and the test database were removed.
- Remote root login was disabled.
- Database configuration was stored outside the Apache document root.
- Database credentials and SSH private keys must never be committed to Git.
- The temporary PHP information page was removed after testing.

## 10. Troubleshooting

During implementation, the following areas were verified to ensure the application worked correctly:

- EC2 connectivity and Security Group rules.
- Apache service status and web access.
- MySQL service availability and database permissions.
- PHP module availability and Apache integration.
- PDO database connectivity.
- Duplicate email handling.

## 11. Lessons Learned

- Provisioning and configuring a Linux web server on AWS.
- Managing EC2 access through Security Groups and SSH.
- Installing and securing Apache and MySQL.
- Integrating PHP with MySQL using PDO.
- Applying basic database access controls.
- Deploying and validating a simple three-component web application.
- Documenting cloud infrastructure and implementation evidence.

## 12. Cleanup

After completing the implementation and validation, the EC2 instance was stopped to avoid continued compute usage.

Note: Stopping an EC2 instance does not necessarily eliminate all AWS charges. Attached storage and other allocated resources may continue to incur costs.

---

**Project Status:** Implemented and Tested
**Author:** Ahmed Qassem