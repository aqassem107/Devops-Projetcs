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
- [ ] Jenkins initial setup
- [ ] Ansible inventory, Vault and Jenkins credentials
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

## Challenges and Fixes

_To be filled in as they happen._

## What I Learned

_To be written in my own words._
