# Project 10: Load Balancing Solution with Nginx and SSL/TLS

## Project Overview

This project implements an Nginx reverse proxy and load balancer in front of two Apache/PHP web servers hosting the DevOps Tooling Website.

The solution uses a DuckDNS subdomain for DNS resolution and Let's Encrypt certificates managed by Certbot to enable secure HTTPS communication.

The project also configures automatic HTTP-to-HTTPS redirection and validates certificate renewal.

## Architecture

```text
                       Internet
                           |
                           |
                 DuckDNS Subdomain
          aqassem-tooling.duckdns.org
                           |
                           |
                    Elastic IP
                    63.179.47.158
                           |
                           |
                  Nginx Load Balancer
                    Ubuntu 24.04
                     HTTP / HTTPS
                           |
                    Nginx Reverse Proxy
                           |
                    Upstream: myproject
                      /          \
                     /            \
                    /              \
             Web Server 1       Web Server 2
              172.31.9.208      172.31.12.132
                 Apache             Apache
                  PHP                PHP
                    \                /
                     \              /
                      \            /
                       MySQL Database
                        172.31.12.107
```

## AWS Infrastructure

| Component | Configuration |
|---|---|
| Load Balancer | Ubuntu 24.04.5 LTS |
| Load Balancer Software | Nginx |
| Web Servers | RHEL 10.3 |
| Web Server Software | Apache and PHP |
| Database Server | Ubuntu 24.04 |
| Database | MySQL |
| Load Balancer Instance Type | t3.micro |
| AWS Region | eu-central-1 |
| DNS Provider | DuckDNS |
| SSL Certificate Provider | Let's Encrypt |
| Certificate Management | Certbot |

## Implementation Steps

### 1. Provision Nginx Load Balancer

- Launched an Ubuntu 24.04 EC2 instance.
- Configured the instance hostname as `nginx-lb`.
- Updated package repositories.
- Installed Nginx.
- Enabled and started the Nginx service.
- Verified the default Nginx welcome page.

### 2. Configure Backend Web Servers

Added the private IP addresses of the two backend servers to `/etc/hosts` on the Nginx instance:

```text
172.31.9.208    Web1
172.31.12.132   Web2
```

Verified backend connectivity using:

```bash
getent hosts Web1 Web2
curl -I http://Web1
curl -I http://Web2
```

### 3. Configure Nginx Reverse Proxy

Configured an upstream group named `myproject` containing both backend web servers.

The Nginx configuration is available in:

`config/load-balancer.conf`

Validated the configuration and reloaded Nginx:

```bash
sudo nginx -t
sudo systemctl reload nginx
```

### 4. Configure Backend Database Connectivity

Updated the Tooling Website database connection to use the MySQL database server's private IP address instead of the Kubernetes service hostname.

The application successfully connected to the existing `tooling` database using the `webaccess` account.

Database credentials are intentionally excluded from this repository.

### 5. Allocate and Associate an Elastic IP

Allocated an AWS Elastic IP and associated it with the Nginx load balancer instance.

This provides a stable public IPv4 address for DNS configuration.

### 6. Configure DuckDNS

Created the free subdomain:

`aqassem-tooling.duckdns.org`

Updated the DuckDNS DNS record to point to the Nginx load balancer Elastic IP.

Verified DNS resolution:

```bash
dig +short aqassem-tooling.duckdns.org
```

The returned address matched the Elastic IP.

The repository includes a secure update script:

`scripts/update-duckdns.sh`

The script reads the token from the `DUCKDNS_TOKEN` environment variable. The token itself is not stored in the repository.

### 7. Configure HTTPS with Let's Encrypt

Installed Certbot using Snap:

```bash
sudo snap install --classic certbot
sudo ln -s /snap/bin/certbot /usr/bin/certbot
```

Requested and deployed the certificate:

```bash
sudo certbot --nginx -d aqassem-tooling.duckdns.org
```

Certbot successfully configured HTTPS for the domain.

Certificate files are managed on the server under:

```text
/etc/letsencrypt/live/aqassem-tooling.duckdns.org/
```

### 8. Configure HTTP-to-HTTPS Redirection

Configured HTTP requests to redirect automatically to HTTPS.

Verified the redirection:

```bash
curl -I http://aqassem-tooling.duckdns.org
```

Expected response:

```text
HTTP/1.1 301 Moved Permanently
```

Verified HTTPS access:

```bash
curl -I https://aqassem-tooling.duckdns.org
```

The application returned an HTTP redirect to its login page, confirming successful HTTPS access.

### 9. Validate Automatic Certificate Renewal

Verified the Certbot renewal timer:

```bash
sudo systemctl list-timers --all | grep certbot
```

Tested certificate renewal without replacing the live certificate:

```bash
sudo certbot renew --dry-run
```

The simulated renewal completed successfully.

Certbot Snap provides the scheduled renewal timer automatically.

## Security Considerations

- HTTPS is enabled using a trusted Let's Encrypt certificate.
- HTTP traffic is redirected to HTTPS.
- Backend communication uses private IP addresses.
- Database credentials are not committed to Git.
- DuckDNS tokens are supplied through environment variables.
- SSH access is restricted through the AWS Security Group.
- The load balancer accepts public HTTP and HTTPS traffic.

## Repository Structure

```text
10-Load-Balancing-Solution-with-Nginx/
├── config/
│   └── load-balancer.conf
├── scripts/
│   └── update-duckdns.sh
├── screenshots/
│   ├── 01-project10-nginx-default-page.png
│   ├── 02-project10-backend-servers-response.png
│   ├── 03-Associate-EIP-to-Nginx-instance.png
│   ├── 04-verify-Association-to-nginx-lb.png
│   ├── 05-project10-duckdns-http-validation.png
│   ├── 06-project10-duckdns-domain-ip-mapping.png
│   ├── 07-project10-lets-encrypt-certificate-success.png
│   ├── 08-project10-https-secure-website.png
│   ├── 09-project10-http-to-https-redirect.png
│   └── 10-project10-certbot-auto-renewal-success.png
├── .gitignore
└── README.md
```

## Screenshots

### Nginx Installation and Backend Configuration

![Nginx Default Page](screenshots/01-project10-nginx-default-page.png)

### Backend Web Servers

![Backend Responses](screenshots/02-project10-backend-servers-response.png)

### Elastic IP Configuration

![Elastic IP Association](screenshots/03-Associate-EIP-to-Nginx-instance.png)

![Elastic IP Verification](screenshots/04-verify-Association-to-nginx-lb.png)

### DuckDNS Configuration

![DuckDNS HTTP Validation](screenshots/05-project10-duckdns-http-validation.png)

![DuckDNS Domain Mapping](screenshots/06-project10-duckdns-domain-ip-mapping.png)

### SSL/TLS Certificate

![Let's Encrypt Certificate](screenshots/07-project10-lets-encrypt-certificate-success.png)

### HTTPS Validation

![HTTPS Secure Website](screenshots/08-project10-https-secure-website.png)

![HTTP to HTTPS Redirect](screenshots/09-project10-http-to-https-redirect.png)

### Automatic Certificate Renewal

![Certbot Automatic Renewal](screenshots/10-project10-certbot-auto-renewal-success.png)

## Final Result

Successfully deployed an Nginx reverse proxy/load balancing solution in front of two backend web servers, configured DuckDNS, enabled HTTPS using Let's Encrypt, enforced HTTP-to-HTTPS redirection, and verified automatic certificate renewal.
