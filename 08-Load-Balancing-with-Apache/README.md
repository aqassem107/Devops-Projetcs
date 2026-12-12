# Project 08 – Load Balancing Solution With Apache

## Project Overview

This project implements an Apache HTTP Server Load Balancer on a separate Ubuntu EC2 instance to distribute incoming HTTP requests across two backend web servers.

The objective is to provide a single public access point for the application while allowing multiple web servers to handle incoming requests.

## Architecture

The solution consists of:

- **Apache Load Balancer:** Ubuntu EC2 instance running Apache 2.4.
- **Web Server 01:** RHEL EC2 instance running Apache HTTP Server and PHP application.
- **Web Server 02:** RHEL EC2 instance running Apache HTTP Server and PHP application.

### Request Flow

Client → Apache Load Balancer → Backend Web Servers

Apache uses the `mod_proxy` and `mod_proxy_balancer` modules to forward HTTP requests to the backend servers.

## Implementation

### 1. AWS Infrastructure

- Created a separate Ubuntu EC2 instance for the Apache Load Balancer.
- Used the existing two RHEL web servers as backend servers.
- Configured Security Groups to allow:
  - HTTP traffic on port 80 from the internet to the Load Balancer.
  - HTTP traffic on port 80 from the Load Balancer Security Group to the backend servers.
  - SSH access from the administrator's public IP.

### 2. Backend Web Server Preparation

- Unmounted the shared NFS log directory from both web servers.
- Verified that each server uses its own local Apache access logs.
- Confirmed that Apache services were running on both servers.

### 3. Apache Load Balancer Installation

Installed Apache and the required dependencies:

- apache2
- libxml2-dev

Enabled the following Apache modules:

- rewrite
- proxy
- proxy_balancer
- proxy_http
- headers
- lbmethod_bytraffic

### 4. Load Balancer Configuration

Configured the Apache default virtual host in:

`/etc/apache2/sites-available/000-default.conf`

Configured both backend servers as members of the same balancer:

- Web Server 01
- Web Server 02

Configured the balancing method:

`ProxySet lbmethod=bytraffic`

Enabled proxy forwarding using:

- ProxyPreserveHost
- ProxyPass
- ProxyPassReverse

### 5. Configuration Validation

Validated the Apache configuration:

`sudo apache2ctl configtest`

Result:

`Syntax OK`

Restarted Apache and verified that the service was active:

`sudo systemctl status apache2`

## Testing and Verification

### Backend Connectivity

Tested both backend servers directly from the Load Balancer using:

`curl -I http://WEB_SERVER_PRIVATE_IP`

Both servers returned:

`HTTP/1.1 302 Found`

The response confirmed that the application was reachable and redirected unauthenticated requests to the login page.

### Application Access

Accessed the application through the Load Balancer public IP:

`http://LOAD_BALANCER_PUBLIC_IP/index.php`

The application login page loaded successfully.

### Load Balancing Verification

Monitored the local Apache access logs on both backend servers:

`sudo tail -f /var/log/httpd/access_log`

Confirmed that both servers received HTTP requests forwarded by the Load Balancer.

The access logs showed the Load Balancer's private IP as the source address.

## Project Result

Successfully deployed an Apache-based Layer 7 Load Balancer with two backend web servers.

Verified:

- Apache Load Balancer service is running.
- Both backend servers are reachable.
- Application is accessible through a single public endpoint.
- Both backend servers receive forwarded HTTP requests.

## AWS Cost Management

After completing the project tests, all EC2 instances were stopped to reduce compute costs while preserving the infrastructure and attached storage for future use.

## Screenshots

The `screenshots/` directory contains the implementation and verification evidence, including:

- Backend local Apache logs.
- AWS Security Group configurations.
- Load Balancer EC2 instance.
- Apache installation and module activation.
- Apache configuration validation.
- Application access through the Load Balancer.
- Requests received by both backend servers.

## Technologies Used

- AWS EC2
- AWS Security Groups
- Ubuntu Server
- Red Hat Enterprise Linux
- Apache HTTP Server
- Apache mod_proxy
- Apache mod_proxy_balancer
- HTTP
- Linux System Administration
