# Project 11: Ansible Automation

## Overview

This project demonstrates Infrastructure Automation and Configuration Management using Ansible, integrated with Jenkins and GitHub Webhooks.

Ansible is used to automate configuration tasks across multiple Linux servers from a centralized control node. Jenkins executes Ansible playbooks automatically whenever changes are pushed to the main branch of the GitHub repository.

## Architecture

The lab consists of:

- **Ansible Control Node:** Ubuntu 24.04 EC2 instance running Jenkins and Ansible.
- **Managed Nodes:** Five AWS EC2 instances.
  - NFS Server – RHEL 10
  - Web Server 01 – RHEL 10
  - Web Server 02 – RHEL 10
  - Database Server – Ubuntu 24.04
  - Nginx Load Balancer – Ubuntu 24.04
- **Source Control:** GitHub.
- **Automation Engine:** Jenkins Freestyle Job.
- **Configuration Management:** Ansible.
- **Communication:** SSH using a dedicated private key.

## Architecture Workflow

1. Developer pushes changes to the GitHub repository.
2. GitHub sends a webhook notification to Jenkins.
3. Jenkins checks out the latest code from the `main` branch.
4. Jenkins executes the Ansible playbook.
5. Ansible connects to the managed nodes through SSH.
6. Configuration tasks are executed on the target servers.
7. Jenkins archives build artifacts and reports the build result.

## Repository Structure

```text
11-Ansible-Automation/
├── config/
├── screenshots/
├── scripts/
└── README.md
```

## Step 1: Prepare Ansible Control Node

The existing Jenkins EC2 instance was reused as the Ansible Control Node.

Environment:

- OS: Ubuntu 24.04 LTS
- Jenkins: 2.580.3
- Ansible Core: 2.16.3
- Python: 3.12.3

Ansible was installed and verified under the Jenkins service account.

## Step 2: Create Ansible Configuration Repository

A separate GitHub repository was created:

`https://github.com/aqassem107/ansible-config-mgt`

The repository contains:

```text
ansible-config-mgt/
├── inventory/
│   ├── dev
│   ├── prod
│   ├── staging
│   └── uat
├── playbooks/
│   └── common.yml
└── README.md
```

The development inventory defines five managed servers grouped by role:

- `[nfs]`
- `[webservers]`
- `[db]`
- `[lb]`

The remaining inventory files are placeholders for future environments.

## Step 3: Configure SSH Connectivity

A dedicated SSH private key was securely installed on the Jenkins server under:

`/var/lib/jenkins/.ssh/project07-key.pem`

The key is owned by the Jenkins user with restricted file permissions.

SSH connectivity was verified from the Jenkins account to all five managed nodes.

## Step 4: Create Ansible Playbook

The playbook `playbooks/common.yml` automates package installation.

### RHEL Servers

- Gather system facts.
- Install the `tree` utility using DNF.

### Ubuntu Servers

- Gather system facts.
- Update the APT package cache.
- Install the `tree` utility.

The playbook syntax was validated successfully before execution.

## Step 5: Configure Jenkins Job

A Jenkins Freestyle job named `ansible` was created.

Configuration:

- GitHub repository: `ansible-config-mgt`
- Branch: `main`
- Build trigger: GitHub hook trigger for GITScm polling
- Build step: Execute shell
- Post-build action: Archive the artifacts (`**`)

Build command:

```bash
ansible-playbook \
-i inventory/dev \
playbooks/common.yml \
--private-key /var/lib/jenkins/.ssh/project07-key.pem
```

## Step 6: Configure GitHub Webhook

A GitHub webhook was configured to notify Jenkins whenever a push event occurs.

Webhook endpoint:

`http://<JENKINS-PUBLIC-IP>:8080/github-webhook/`

Content type: `application/json`

Event: Just the push event.

The webhook was verified successfully, and GitHub push events triggered Jenkins builds automatically.

## Step 7: Validation and Testing

The following tests were completed successfully:

- SSH connectivity to all five managed nodes.
- Ansible ping returned `pong` from all managed nodes.
- Privilege escalation using `become` was verified.
- Playbook syntax validation completed successfully.
- Manual Ansible playbook execution succeeded.
- The `tree` utility was verified on all five servers.
- Jenkins manual build completed successfully.
- GitHub push automatically triggered Jenkins build.
- Automated Ansible execution completed successfully on all five servers.

### Jenkins Build Results

| Build | Trigger | Result |
|---|---|---|
| Build #1 | Manual Jenkins build | SUCCESS |
| Build #2 | GitHub push | SUCCESS |
| Build #3 | Manual Jenkins build with Ansible | SUCCESS |
| Build #4 | GitHub push with Ansible execution | SUCCESS |

All five managed nodes reported zero unreachable hosts and zero failed tasks.

## Technologies Used

- AWS EC2
- Ubuntu 24.04 LTS
- Red Hat Enterprise Linux 10
- Ansible Core 2.16.3
- Jenkins 2.580.3
- Git and GitHub
- GitHub Webhooks
- Python 3.12
- YAML
- SSH

## Conclusion

This project demonstrates centralized configuration management and automated infrastructure operations using Ansible and Jenkins.

GitHub Webhooks provide automatic build triggering, allowing configuration changes to be applied to multiple managed servers through a repeatable automation workflow.
