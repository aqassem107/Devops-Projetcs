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
- [ ] CI pipeline for the PHP application
- [ ] SonarQube quality analysis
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

## Challenges and Fixes

| Problem | Cause | Fix |
|---|---|---|
| `No route to host` on several servers | The inventory still listed deleted servers | Kept only the existing server in `inventory/dev.yml` |
| A database password was printed in the playbook output | The role does not hide passwords by default | Set `mysql_hide_passwords: true` and changed the password |

## What I Learned

_To be written in my own words._