# Project 14: CI/CD Pipeline for a PHP Application

> **Status:** In progress

## Project Overview

Build an end-to-end CI/CD pipeline for a PHP application on AWS using Jenkins, Ansible, SonarQube and Artifactory.

The Ansible code lives in [ansible-config-mgt](https://github.com/aqassem107/ansible-config-mgt).

## Tools and Their Roles

| Tool | Role |
|---|---|
| GitHub | Stores the source code |
| Jenkins | Runs the pipeline stages in order |
| Ansible | Configures servers and deploys |
| SonarQube | Checks code quality |
| Artifactory | Stores build artifacts |

## Progress

- [x] Jenkins and Ansible server
- [x] Jenkins initial setup
- [x] Ansible inventory, Vault and Jenkins credentials
- [x] MySQL database server with Ansible
- [x] CI pipeline for the PHP application
- [x] SonarQube quality analysis
- [ ] Artifactory and deployment

## Step 1: Jenkins and Ansible Server

### Why

Jenkins needs a server that is always available to run the pipeline. Ansible is installed on the same server so that Jenkins can run playbooks directly.

### Server

| Setting | Value |
|---|---|
| Name | jenkins-ansible |
| OS | Ubuntu 24.04 LTS |
| Instance type | t3.small |
| Disk | 20 GB gp3 |
| Inbound rules | 22 and 8080, from my IP only |

### Installation

Java is installed first because Jenkins runs on it.

```bash
sudo apt update
sudo apt install -y fontconfig openjdk-21-jre git ansible
```

Add the official Jenkins repository. The key lets `apt` verify that the packages are authentic.

```bash
sudo mkdir -p /etc/apt/keyrings
sudo wget -O /etc/apt/keyrings/jenkins-keyring.asc \
  https://pkg.jenkins.io/debian-stable/jenkins.io-2026.key

echo "deb [signed-by=/etc/apt/keyrings/jenkins-keyring.asc] https://pkg.jenkins.io/debian-stable binary/" \
  | sudo tee /etc/apt/sources.list.d/jenkins.list > /dev/null

sudo apt update
sudo apt install -y jenkins
```

### Verification

```bash
systemctl status jenkins --no-pager
ansible --version
```

- `active (running)`: the service is running now.
- `enabled`: the service starts automatically when the server boots.

![Jenkins service status](screenshots/01-jenkins-service-running.png)

![Ansible version](screenshots/02-ansible-version.png)

## Step 2: Secrets and Jenkins Credentials

Database passwords are stored in `env-vars/dev.vault`, encrypted with Ansible Vault and excluded from Git by `.gitignore`. Because the file is not in the repository, Jenkins keeps its own copy as a credential.

```bash
EDITOR=nano ansible-vault create env-vars/dev.vault
git check-ignore -v env-vars/dev.vault
```

| Credential ID | Type |
|---|---|
| ansible-vault-password | Secret text |
| ansible-dev-vault-file | Secret file |
| project07-ssh-key | SSH username with private key |

![Jenkins credentials](screenshots/03-jenkins-credentials.png)

## Step 3: MySQL Server with Ansible

A `t3.micro` Ubuntu 24.04 server is configured with the `geerlingguy.mysql` community role. Its SSH port accepts connections from the Jenkins security group only.

`inventory/dev.yml`:

```ini
[db]
<db-private-ip> ansible_user=ubuntu
```

`static-assignments/db.yml`, imported by `playbooks/site.yml`:

```yaml
---
- name: Configure database server
  hosts: db
  become: true
  roles:
    - mysql
```

Run from the Jenkins server:

```bash
ansible -i inventory/dev.yml db -m ping
ansible-playbook -i inventory/dev.yml playbooks/site.yml --ask-vault-pass
```

A repeated run finished with `failed=0` and `changed=1`.

![EC2 instances](screenshots/04-ec2-instances.png)

![Ansible ping](screenshots/05-ansible-ping.png)

![MySQL database and user](screenshots/06-mysql-database-user.png)

## Step 4: CI Pipeline for the PHP Application

The application is [php-todo](https://github.com/aqassem107/php-todo), built by a Jenkins Multibranch Pipeline from the `Jenkinsfile` in the repository. It is a Laravel 5.2 project, so the Jenkins server runs PHP 7.4 and Composer. PHP 7.4 is end of life and is used here for practice only.

The `homestead` database and user are created by the `mysql` role, and the database security group allows port 3306 from the Jenkins security group. The database password is read from the `todo-db-password` Jenkins credential and is not stored in the repository.

| Stage | What it does |
|---|---|
| Initial Cleanup | Empties the workspace |
| Checkout SCM | Gets the source code |
| Prepare Dependencies | Creates `.env`, installs packages, migrates and seeds the database |
| Execute Unit Tests | Runs PHPUnit (3 tests, 14 assertions) |
| Code Analysis | Measures size and complexity with phploc |
| Plot Code Report | Charts lines of code per build with the Plot plugin |

![Pipeline build](screenshots/07-pipeline-dependencies.png)

![Code report plot](screenshots/08-pipeline-plots.png)

## Step 5: SonarQube Quality Analysis

SonarQube Community Build 26.11 runs on a `c7i-flex.large` Ubuntu 24.04 server, installed from the ZIP file with Java 21 and PostgreSQL, as a systemd service under its own `sonarqube` user. Port 9000 is open to my IP and the Jenkins security group.

Jenkins connects to it with the SonarQube Scanner plugin and the `sonar-token` credential. A webhook sends the result back to Jenkins.

| Stage | What it does |
|---|---|
| SonarQube Analysis | Scans the `app` directory with sonar-scanner |
| Quality Gate | Waits for the result and stops the pipeline if the gate fails |

The first analysis passed the quality gate.

![SonarQube dashboard](screenshots/09-sonarqube-dashboard.png)

![SonarQube analysis](screenshots/10-sonarqube-analysis.png)

## Challenges and Fixes

| Problem | Cause | Fix |
|---|---|---|
| `No route to host` on several servers | The inventory still listed deleted servers | Kept only the existing server in `inventory/dev.yml` |
| A database password was printed in the playbook output | The role does not hide passwords by default | Set `mysql_hide_passwords: true` and changed the password |
| Creating the `homestead` user failed | Mistake in the `priv` value | Set it to `homestead.*:ALL` |
| `Unknown stage section` in the pipeline | A stage was nested inside another stage | Fixed the closing braces |
| `phploc: Permission denied` | The file had no execute permission | `chmod +x` |
| Webhook rejected with `Invalid URL` | SonarQube blocks private addresses by default | Disabled local webhooks validation (lab only) |

## What I Learned

_To be written in my own words._