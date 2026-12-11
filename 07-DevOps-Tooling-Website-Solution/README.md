# Project 07: DevOps Tooling Website Solution

## Project Overview

This project demonstrates the deployment of a DevOps Tooling Website using AWS infrastructure.

The solution consists of three Linux web servers sharing application files and Apache logs through an NFS server, with a centralized MySQL database server.

The application is deployed using Apache and PHP and is accessible through each web server's public IP address.

## Project Objectives

- Configure shared storage using NFS.
- Configure centralized MySQL database services.
- Deploy a PHP-based web application on three web servers.
- Share application files across all web servers.
- Centralize Apache logs using NFS.
- Verify application availability and database connectivity across all web servers.

## Architecture

The project uses the following AWS infrastructure:

| Server | Private IP | Operating System | Role |
|---|---|---|---|
| NFS Server | 172.31.14.46 | RHEL 10.3 | Shared application files and Apache logs |
| Database Server | 172.31.3.61 | Ubuntu 24.04 | MySQL database |
| Web Server 01 | 172.31.6.77 | RHEL 10.3 | Apache, PHP |
| Web Server 02 | 172.31.14.60 | RHEL 10.3 | Apache, PHP |
| Web Server 03 | 172.31.5.107 | RHEL 10.3 | Apache, PHP |

### Application Flow

1. Users access the website through any of the three web servers.
2. Apache serves the PHP application.
3. PHP connects to the centralized MySQL database.
4. All web servers use the shared application files stored on the NFS server.
5. Apache logs from all web servers are stored on the NFS server.
## AWS Infrastructure

The project was deployed using the following AWS resources:

- One NFS EC2 instance.
- One MySQL database EC2 instance.
- Three web server EC2 instances.
- Separate Security Groups for the NFS and database servers.
- All instances are deployed within the same VPC and subnet CIDR range: `172.31.0.0/20`.

### Network Configuration

| Component | Private IP |
|---|---|
| NFS Server | `172.31.14.46` |
| Database Server | `172.31.3.61` |
| Web Server 01 | `172.31.6.77` |
| Web Server 02 | `172.31.14.60` |
| Web Server 03 | `172.31.5.107` |

## NFS Server Configuration

The NFS server provides shared storage for all three web servers.

### Storage Configuration

LVM was configured using three logical volumes formatted with XFS:

| Logical Volume | Mount Point | Purpose |
|---|---|---|
| `lv-apps` | `/mnt/apps` | Shared website files |
| `lv-logs` | `/mnt/logs` | Shared Apache logs |
| `lv-opt` | `/mnt/opt` | Reserved for Jenkins in the next project |

All filesystems are configured in `/etc/fstab` to mount automatically after reboot.

### NFS Exports

The following directories are exported to the web server subnet:

- `/mnt/apps`
- `/mnt/logs`
- `/mnt/opt`

The export permissions allow read and write access from the project subnet.

### NFS Services

The NFS service was enabled and started, and the exported directories were verified using:

```bash
sudo exportfs -v
sudo rpcinfo -p
```

## Database Server Configuration

The database server runs Ubuntu 24.04 with MySQL Server 8.0.

### Database Setup

A database named `tooling` was created to store the application data.

A dedicated MySQL user named `webaccess` was created with permissions limited to the `tooling` database.

### Network Access

MySQL was configured to listen for remote connections.

The database Security Group allows inbound MySQL traffic on TCP port `3306` from the project subnet:

`172.31.0.0/20`

### Database Verification

The database connection was tested from the web server using the MySQL client.

The application database was imported successfully, and the `users` table was verified.

## Web Servers Configuration

Three RHEL 10.3 EC2 instances were configured as web servers.

### NFS Client Configuration

Each web server mounts the shared NFS directories:

| NFS Export | Web Server Mount Point |
|---|---|
| `/mnt/apps` | `/var/www` |
| `/mnt/logs` | `/var/log/httpd` |

The mounts were added to `/etc/fstab` to persist after reboot.

### Apache and PHP

The following packages were installed on all three web servers:

- Apache HTTP Server (`httpd`)
- PHP
- PHP MySQL extension (`php-mysqlnd`)
- NFS client utilities

Apache was enabled and started on all three servers.

### SELinux Configuration

The required SELinux settings were enabled to allow:

- Apache to access website files on NFS.
- Apache to connect to the remote MySQL database.

### Verification

Apache service status and NFS mounts were verified on all three web servers.

## Application Deployment

The application source code was obtained from the following GitHub repository:

[Tooling Repository](https://github.com/aqassem107/tooling)

The repository was cloned on Web Server 01, and the application files from the `html` directory were copied to:

`/var/www/html`

Since `/var/www` is shared through NFS, the application files are automatically available on all three web servers.

### Database Connection

The application's `functions.php` file was updated with the database server's private IP address and the dedicated MySQL credentials.

The database schema was imported from `tooling-db.sql` into the `tooling` database.

### Admin Account

An administrator account was created in the `users` table using the credentials specified in the original project guide.

The application was then tested through the web browser.

## Testing and Verification

The application was tested successfully on all three web servers.

### Web Server Tests

| Web Server | Private IP | Result |
|---|---|---|
| Web Server 01 | `172.31.6.77` | Successful login |
| Web Server 02 | `172.31.14.60` | Successful login |
| Web Server 03 | `172.31.5.107` | Successful login |

### Verified Components

- NFS shared application files.
- Centralized Apache logs.
- Apache and PHP services.
- Remote MySQL database connectivity.
- Application login and administrator dashboard.

The administrator dashboard was accessible through all three web servers.

## Screenshots

### AWS Infrastructure

![EC2 Instances](screenshots/01-project07-ec2-instances-runnig.png)

![Database Security Group](screenshots/03-db-security-group.png)

### NFS Server

![NFS Exports](screenshots/02-nfs-exports.png)

![NFS Directory Permissions](screenshots/07-nfs-directory-permissions.png)

### Web Servers

![Web Server 01 NFS Exports](screenshots/04-web01-nfs-exports.png)

![Web Server 01 NFS Mount](screenshots/05-web01-nfs-mount.png)

![Web Server 01 Apache Logs](screenshots/08-web01-nfs-logs.png)

![Web Server 02 Apache Logs](screenshots/09-web02-nfs-logs.png)

![Web Server 03 Apache Logs](screenshots/10-web03-nfs-logs.png)

### Application Testing

![Tooling Login Page](screenshots/11-tooling-login-page.png)

![Admin Dashboard - Web Server 01](screenshots/12-tooling-admin-dashboard.png)

![Admin Dashboard - Web Server 02](screenshots/13-tooling-admin-dashboard-web02.png)

![Admin Dashboard - Web Server 03](screenshots/14-tooling-admin-dashboard-web03.png)