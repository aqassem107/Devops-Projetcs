# Project 06: Website Solution with WordPress

## Project Overview

This project demonstrates how to deploy a WordPress website on AWS using a separate web server and database server.

The infrastructure was provisioned using Amazon EC2 with Red Hat Enterprise Linux 10. The web and database tiers communicate through a private network connection.

The project focuses on Linux server administration, storage management with LVM, MySQL configuration, and deploying a WordPress application.

## Architecture

```text
                 Internet
                    |
                 HTTP :80
                    |
          +--------------------+
          |    Web Server      |
          |      EC2           |
          |                    |
          | Apache HTTP Server |
          | PHP 8.3            |
          | WordPress          |
          +--------------------+
                    |
             Private Network
              MySQL :3306
                    |
          +--------------------+
          |   Database Server  |
          |       EC2          |
          |                    |
          |     MySQL 8.4      |
          |                    |
          |  WordPress DB      |
          +--------------------+
```

## AWS Infrastructure

| Component | Configuration |
|---|---|
| Cloud Provider | AWS |
| Region | Frankfurt (`eu-central-1`) |
| Availability Zone | `eu-central-1c` |
| Operating System | Red Hat Enterprise Linux 10 |
| Instance Type | `t3.micro` |
| Web Server | Apache HTTP Server |
| Application | WordPress |
| Database | MySQL 8.4 |
| Storage | Amazon EBS |
| Storage Management | LVM |
| Filesystem | ext4 |

Both EC2 instances were deployed in the same VPC, subnet, and Availability Zone.

### Web Server

- Instance name: `project06-web-server`
- Private IP: `172.31.3.212`
- Apache HTTP Server: `2.4.63`
- PHP: `8.3.37`

### Database Server

- Instance name: `project06-db-server`
- Private IP: `172.31.15.133`
- MySQL Server: `8.4.13`

## 1. Storage Configuration

Three additional 10 GiB EBS volumes were attached to each EC2 instance.

The volumes were partitioned using GPT and prepared for LVM.

### Web Server Storage

The physical volumes were combined into the volume group:

`webdata-vg`

Logical volumes:

| Logical Volume | Size | Mount Point |
|---|---:|---|
| `apps-lv` | 14 GiB | `/var/www/html` |
| `logs-lv` | 14 GiB | `/var/log` |

Filesystem: ext4

### Database Server Storage

The physical volumes were combined into the volume group:

`dbdata-vg`

Logical volumes:

| Logical Volume | Size | Mount Point |
|---|---:|---|
| `db-lv` | 14 GiB | `/db` |
| `logs-lv` | 14 GiB | `/var/log` |

Filesystem: ext4

The remaining space in each volume group was left available for future extension.

### Persistent Mounts

The filesystems were configured in `/etc/fstab` using UUIDs to ensure persistent mounting after reboot.

The mount configuration was validated using:

```bash
sudo mount -a
sudo systemctl daemon-reload
df -hT
```

Existing log files were backed up before mounting the new filesystem over `/var/log`, then restored afterward.

## 2. MySQL Database Server

MySQL Community Server 8.4 was installed on the database EC2 instance.

The MySQL data directory was migrated from the default location:

`/var/lib/mysql`

to the dedicated EBS-backed filesystem:

`/db/mysql`

The MySQL configuration was updated to use the new data directory and socket.

The database server was configured to listen on TCP port `3306`.

### Database Configuration

A database was created for WordPress:

`wordpress`

A dedicated database account was created:

`wordpress_user`

The account was granted privileges on the WordPress database.

The account was restricted to connections from the web server's private IP address.

### Remote Database Connectivity

Remote connectivity was tested from the web server using the MySQL client.

The connection was successful using the database server's private IP address.

The database security group allows inbound MySQL traffic only from the web server security group.

## 3. Web Server Configuration

The following packages were installed on the web server:

- Apache HTTP Server
- PHP
- PHP-FPM
- PHP MySQL driver
- PHP extensions required by WordPress

Apache and PHP-FPM were enabled and started using systemd.

The WordPress application files were deployed to:

`/var/www/html`

File ownership was configured for the Apache service account.

## 4. WordPress Deployment

WordPress was downloaded from the official WordPress website and extracted into the Apache document root.

The configuration file was created from the sample:

```bash
sudo cp wp-config-sample.php wp-config.php
```

The database connection settings were configured in `wp-config.php`:

- Database name: `wordpress`
- Database user: `wordpress_user`
- Database host: `172.31.15.133`

Database credentials are intentionally excluded from this repository.

### SELinux Configuration

SELinux remained enabled in enforcing mode.

The WordPress document root was assigned the appropriate SELinux content context.

The database server's custom data directory was assigned the MySQL data context.

The following SELinux boolean was enabled on the web server to allow PHP/Apache to connect to the remote MySQL server:

```bash
sudo setsebool -P httpd_can_network_connect_db on
```

## 5. WordPress Installation

The WordPress installation wizard was accessed through the web server's public IP address.

The installation process completed successfully, and the WordPress Dashboard was accessible.

The website title was configured as:

`DevOps WordPress Project`

## 6. Validation

The following checks were completed successfully:

- Apache HTTP Server was running.
- PHP was installed and available.
- MySQL Server was running.
- MySQL data directory was located on the dedicated `/db` filesystem.
- The web server successfully connected to MySQL over the private network.
- The WordPress database was accessible using the dedicated database account.
- WordPress installation completed successfully.
- The WordPress Dashboard was accessible through the browser.

The local HTTP request returned a redirect to the WordPress installation page before the installation was completed.

## 7. Screenshots

Project screenshots are stored in the `screenshots/` directory.

| Screenshot | Description |
|---|---|
| `01-web-server-instance.png` | Web server EC2 instance |
| `02-create-ebs-volumes.png` | Creating additional EBS volumes |
| `03-attach-ebs-to-ec2.png` | Attaching EBS volumes to the web server |
| `04-ebs-attached-to-ec2.png` | EBS volumes attached to EC2 |
| `05-web-server-lvm-configuration.png` | Web server LVM configuration |
| `06-web-server-filesystem-mounts.png` | Web server filesystem mounts |
| `07-web-server-fstab-verification.png` | Web server persistent mount verification |
| `08-db-server-instance.png` | Database server EC2 instance |
| `09-db-server-storage-lvm.png` | Database server LVM and filesystem configuration |
| `10-wordpress-web-stack.png` | Web stack installation |
| `11-mysql-server-installation.png` | MySQL server installation |
| `12-mysql-remote-connectivity.png` | Remote MySQL connectivity test |
| `13-wordpress-setup-page.png` | WordPress installation page |
| `14-wordpress-dashboard.png` | WordPress Dashboard |

## 8. Security Notes

- MySQL port `3306` was not exposed to the public internet.
- Database access was restricted to the web server security group.
- SELinux remained in enforcing mode.
- Database credentials were not included in the repository.
- The website was deployed using HTTP; HTTPS was not configured in this project.
- The project was completed as a learning environment and was not intended as a production-ready deployment.

## 9. Cleanup

After completing the project and capturing the required screenshots, AWS resources should be terminated or deleted to avoid ongoing charges.

This includes:

- EC2 instances
- Additional EBS volumes
- Any other project-specific resources

EBS volumes may continue to incur charges even after an EC2 instance is stopped or terminated, depending on their lifecycle and configuration.

## Conclusion

This project demonstrates a basic two-tier WordPress deployment on AWS.

It provides practical experience with EC2 provisioning, EBS storage, LVM, persistent filesystem mounts, Linux service management, MySQL administration, private network connectivity, SELinux configuration, and WordPress installation.
