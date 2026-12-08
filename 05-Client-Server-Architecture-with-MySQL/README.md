# Client–Server Architecture with MySQL Relational Database

## Project Overview

This project demonstrates a basic **Client–Server Architecture** using two separate AWS EC2 instances running Ubuntu Server 24.04 LTS.

The MySQL database engine is installed on a dedicated database server, while a separate client instance connects to it remotely over the private network using the MySQL command-line client.

The project focuses on understanding network communication, database connectivity, access control, and basic SQL operations in a cloud environment.

## Architecture

The environment consists of two EC2 instances deployed in the same AWS VPC and subnet.

```mermaid
flowchart LR
    C["MySQL Client<br/>Ubuntu 24.04<br/>172.31.4.35"]
    S["MySQL Server<br/>Ubuntu 24.04<br/>172.31.2.190"]
    DB[("MySQL 8.0<br/>client_server_db")]

    C -->|"Private IP<br/>TCP 3306"| S
    S --> DB
```

### Infrastructure Details

| Component | Configuration |
|---|---|
| Cloud Provider | AWS |
| AWS Region | Europe (Frankfurt) - eu-central-1 |
| Operating System | Ubuntu Server 24.04 LTS |
| Instance Type | t3.micro |
| Database Engine | MySQL Community Server 8.0.46 |
| MySQL Client | MySQL Client 8.0.46 |
| Network | Same VPC and subnet |
| Database Server Private IP | 172.31.2.190 |
| Database Client Private IP | 172.31.4.35 |
| MySQL Port | TCP 3306 |

## 1. Create EC2 Instances

Two Ubuntu EC2 instances were provisioned:

- **mysql-server:** Hosts the MySQL database engine.
- **mysql-client:** Connects remotely to the database server.

Both instances were deployed in the same VPC and subnet to enable private network communication.

### MySQL Server Instance

![MySQL Server Instance](screenshots/01-mysql-server-instance.png)

### MySQL Server Installation

The package lists were updated before installing MySQL Server.

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install mysql-server -y
```

Verify the installed version:

```bash
mysql --version
```

Check the service status:

```bash
sudo systemctl status mysql
```

![MySQL Server Installation](screenshots/02-mysql-server-installation.png)

### MySQL Client Instance

![MySQL Client Instance](screenshots/03-mysql-client-instance.png)

### MySQL Client Installation

Install the MySQL command-line client:

```bash
sudo apt update
sudo apt install mysql-client -y
```

Verify the installation:

```bash
mysql --version
```

![MySQL Client Installation](screenshots/04-mysql-client-installation.png)

## 2. Configure MySQL for Remote Connections

By default, MySQL listens only on the local loopback interface.

The MySQL server configuration file was edited:

```bash
sudo nano /etc/mysql/mysql.conf.d/mysqld.cnf
```

The original configuration:

```ini
bind-address = 127.0.0.1
```

Was changed to:

```ini
bind-address = 0.0.0.0
```

The MySQL X Protocol binding was left unchanged:

```ini
mysqlx-bind-address = 127.0.0.1
```

Restart MySQL to apply the changes:

```bash
sudo systemctl restart mysql
```

Verify the service:

```bash
sudo systemctl status mysql
```

Verify that MySQL is listening on TCP port 3306:

```bash
sudo ss -lntp | grep 3306
```

Expected listening address:

```text
0.0.0.0:3306
```

**Security note:** Binding to `0.0.0.0` allows MySQL to listen on all network interfaces. Access is restricted through the AWS Security Group rules, rather than exposing port 3306 to the public internet.

![MySQL Remote Binding Configuration](screenshots/05-mysql-server-bind-address.png)

## 3. Configure AWS Security Groups

The database server Security Group was configured to allow MySQL traffic only from the client instance's Security Group.

### MySQL Server Security Group

| Type | Protocol | Port | Source |
|---|---|---|---|
| SSH | TCP | 22 | Administrator public IP (/32) |
| MySQL/Aurora | TCP | 3306 | mysql-client-SG |

The MySQL rule uses the client Security Group as its source:

```text
sg-08ff05f9bb5ea4fb4
```

This avoids exposing the database port to all internet addresses.

The client Security Group allows SSH access from the administrator's public IP.

![AWS Security Group Configuration](screenshots/06-mysql-security-group.png)

## 4. Test Network Connectivity

Before attempting database authentication, TCP connectivity was tested from the MySQL client instance.

```bash
nc -zv 172.31.2.190 3306
```

Expected output:

```text
Connection to 172.31.2.190 3306 port [tcp/mysql] succeeded!
```

This confirms that the client can reach the MySQL server over the private network.

## 5. Create a Database and Remote User

On the MySQL server, access the local MySQL console:

```bash
sudo mysql
```

Create a dedicated database:

```sql
CREATE DATABASE client_server_db;
```

Create a database user restricted to the client instance's private IP:

```sql
CREATE USER 'remote_user'@'172.31.4.35'
IDENTIFIED BY 'YOUR_STRONG_PASSWORD';
```

Grant the user privileges on the project database only:

```sql
GRANT ALL PRIVILEGES ON client_server_db.*
TO 'remote_user'@'172.31.4.35';
```

Exit the MySQL console:

```sql
EXIT;
```

**Security considerations:**

- A dedicated database user was created instead of enabling remote root access.
- The account is restricted to the client's private IP address.
- Database privileges are limited to `client_server_db`.
- The actual password is not included in this repository.

## 6. Connect to MySQL Remotely

From the MySQL client instance, connect to the database server using its private IP address:

```bash
mysql -u remote_user -p -h 172.31.2.190 -P 3306
```

Enter the database user's password when prompted.

After successful authentication, list the available databases:

```sql
SHOW DATABASES;
```

Expected output includes:

```text
client_server_db
information_schema
performance_schema
```

![Successful Remote MySQL Connection](screenshots/07-mysql-remote-connection.png)

## 7. Perform SQL Operations from the Client

After connecting remotely, select the project database:

```sql
USE client_server_db;
```

Create a sample employees table:

```sql
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    job_title VARCHAR(100)
);
```

Insert a sample record:

```sql
INSERT INTO employees (name, job_title)
VALUES ('Ahmed', 'DevOps Engineer');
```

Retrieve the inserted data:

```sql
SELECT * FROM employees;
```

Expected output:

```text
+----+-------+-----------------+
| id | name  | job_title       |
+----+-------+-----------------+
|  1 | Ahmed | DevOps Engineer |
+----+-------+-----------------+
```

![SQL Table Creation, Insertion, and Retrieval from MySQL Client](screenshots/08-mysql-crud-operations.png)

## 8. Verify Data on the MySQL Server

To confirm that the data was stored on the remote database server, the MySQL server was accessed locally:

```bash
sudo mysql
```

Then:

```sql
USE client_server_db;
SELECT * FROM employees;
```

The same record was returned directly from the server, confirming that the client successfully performed database operations on the remote MySQL instance.

![SQL Verification on MySQL Server](screenshots/09-mysql-server-test-crud-operations.png)

## 9. Troubleshooting

| Issue | Possible Cause | Resolution |
|---|---|---|
| Connection timed out | Security Group does not allow port 3306 | Verify the MySQL inbound rule and its source |
| Connection refused | MySQL service is stopped or not listening remotely | Check the service and bind-address |
| Access denied | Incorrect credentials or MySQL host restriction | Verify the username, password, and allowed client IP |
| Unknown database | Database does not exist | Create the database on the server |
| SQL syntax error | Incorrect SQL statement syntax | Review the command and required spaces/semicolons |

Useful diagnostic commands:

```bash
sudo systemctl status mysql
```

```bash
sudo ss -lntp | grep 3306
```

```bash
nc -zv 172.31.2.190 3306
```

## 10. Cleanup and Cost Management

After completing the project:

- Stop both EC2 instances if they are not needed.
- If the lab is permanently finished, terminate both instances to avoid ongoing compute charges.
- Review and delete associated EBS volumes and other resources if they are no longer required.
- Remove unused Security Groups after confirming that no other resources depend on them.

**Note:** Stopping an EC2 instance does not automatically remove EBS storage charges. Public IPv4 address billing may also apply while an address is allocated.

## 11. Key Learnings

Through this project, I gained practical experience with:

- Understanding client–server architecture.
- Deploying Linux EC2 instances on AWS.
- Installing and managing MySQL Server and Client.
- Configuring MySQL to accept remote connections.
- Understanding private IP communication within a VPC.
- Configuring AWS Security Groups to restrict database access.
- Creating dedicated MySQL users and assigning database privileges.
- Connecting remotely to a MySQL database.
- Performing SQL database and table operations.
- Troubleshooting network connectivity and database authentication.

---

**Project Status:** Completed and Tested

**Technologies:** AWS EC2 | Ubuntu Server 24.04 | MySQL 8.0 | SQL | AWS VPC | Security Groups
