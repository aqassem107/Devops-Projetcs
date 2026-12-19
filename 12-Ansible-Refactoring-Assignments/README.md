# Project 12: Ansible Refactoring – Static Assignments and Roles

## Project Overview

This project focuses on refactoring Ansible automation code by organizing playbooks into reusable roles and static assignments.

The implementation extends the Ansible configuration management repository from Project 11 and introduces a structured approach to managing server configurations across different environments.

The project also integrates GitHub with Jenkins to automate build execution and artifact archiving.

## Objectives

- Refactor Ansible playbooks into static assignments.
- Create reusable Ansible roles.
- Organize playbook execution using `import_playbook`.
- Configure a dedicated UAT inventory.
- Deploy the webserver role to UAT servers.
- Implement Git feature branching and Pull Request workflows.
- Integrate GitHub webhooks with Jenkins.
- Automate artifact archiving using Jenkins.

## Architecture and Environment

### Ansible Control Node

- Ubuntu 24.04
- Ansible
- Git
- Jenkins

### UAT Environment

Two Amazon EC2 instances running RHEL 10.3:

| Server | Private IP | Operating System |
|---|---|---|
| UAT Web Server 01 | 172.31.11.222 | RHEL 10.3 |
| UAT Web Server 02 | 172.31.7.47 | RHEL 10.3 |

### Source Code Repository

GitHub repository:

`https://github.com/aqassem107/ansible-config-mgt`

## Implementation

### 1. Jenkins Artifact Management

- Installed the Jenkins Copy Artifact plugin.
- Created a Freestyle job named `save_artifacts`.
- Configured it to copy artifacts from the upstream `ansible` job.
- Configured the destination directory:

`/home/ubuntu/ansible-config-artifact`

- Enabled automatic execution after successful upstream builds.

### 2. Ansible Playbook Refactoring

Moved the common configuration playbook from:

`playbooks/common.yml`

To:

`static-assignments/common.yml`

Created a static assignment for the UAT webservers:

`static-assignments/uat-webservers.yml`

### 3. Ansible Role Creation

Created a reusable webserver role:

`roles/webserver`

The role includes tasks to:

- Install Apache HTTP Server.
- Install Git.
- Clone the Tooling application repository.
- Copy the HTML application content to the web directory.
- Start the Apache service.
- Remove the nested HTML directory.

### 4. UAT Inventory

Created a dedicated inventory file:

`inventory/uat.yml`

The inventory defines both UAT webservers under the `uat-webservers` group.

### 5. Ansible Configuration

Configured `ansible.cfg` to include the project roles directory:

```ini
[defaults]
roles_path = /home/ubuntu/ansible-config-mgt/roles
```

### 6. Site Playbook

Created `playbooks/site.yml` to organize execution using imported playbooks:

- Common configuration assignments.
- UAT webserver role assignment.

### 7. Git Workflow

Implemented a feature-branch workflow:

1. Created the `refactor` branch.
2. Added the Ansible refactoring changes.
3. Committed the changes.
4. Pushed the branch to GitHub.
5. Created Pull Request #2.
6. Merged the Pull Request into `main`.

Commit:

`21c2f51`

Pull Request:

`https://github.com/aqassem107/ansible-config-mgt/pull/2`

### 8. Jenkins CI Integration

Configured GitHub webhook integration with Jenkins.

After merging Pull Request #2:

- Jenkins detected the GitHub push.
- The `ansible` job checked out the updated `main` branch.
- Jenkins archived the build artifacts.
- The `save_artifacts` job was triggered automatically.
- 16 artifacts were copied successfully.

## Validation and Results

| Component | Result |
|---|---|
| Ansible role creation | Successful |
| UAT inventory configuration | Successful |
| UAT role execution | Successful |
| Apache service verification | Successful |
| Git commit and push | Successful |
| Pull Request #2 merge | Successful |
| GitHub webhook trigger | Successful |
| Jenkins `ansible` Build #4 | Successful |
| Jenkins `save_artifacts` Build #3 | Successful |
| Artifact copying | 16 artifacts copied |

## Screenshots

### Jenkins Artifact Management

**1. Copy Artifact Plugin Installation**

![Copy Artifact Plugin](screenshots/01-copy-artifact-plugin-installed.png)

**2. Create save_artifacts Freestyle Job**

![Create save artifacts job](screenshots/02-create-freestyle-job-save_artifacts.png)

**3. Configure Artifact Copying**

![Configure save artifacts job](screenshots/03-configure-save-artifacts-job-01.png)

![Configure artifact source](screenshots/04-configure-save-artifacts-job-02.png)

![Configure artifact destination](screenshots/05-configure-save-artifacts-job-03.png)

**4. Successful Artifact Build**

![Save artifacts build success](screenshots/06-save-artifacts-build-success.png)

**5. Artifacts Copied to Target Directory**

![Artifacts copied](screenshots/07-jenkins-artifacts-copied-to-target-directory.png)

### Ansible Refactoring and UAT Deployment

**6. Refactored Site Playbook Execution**

![Site playbook execution](screenshots/08-refactored-site-playbook-execution-success.png)

**7. UAT Inventory Configuration**

![UAT inventory](screenshots/09-uat-inventory.png)

**8. Webserver Role Tasks**

![Webserver role tasks](screenshots/10-webserver-role-tasks.png)

**9. Ansible Role Structure**

![Webserver role structure](screenshots/11-ansible-uat-webserver-role-structure.png)

**10. UAT Webserver Deployment**

![UAT deployment success](screenshots/12-uat-webservers-ansible-deployment-success.png)

**11. UAT Web Server 01**

![UAT Web Server 01](screenshots/13-uat-web1-websit.png)

**12. UAT Web Server 02**

![UAT Web Server 02](screenshots/14-uat-web2-website.png)

### CI Integration

The final Jenkins build results are documented through the Jenkins build screenshots and the successful build execution recorded in the project implementation.

## Technologies Used

- Ansible
- Ansible Roles
- YAML
- Linux
- Red Hat Enterprise Linux 10.3
- Ubuntu 24.04
- Amazon EC2
- Git and GitHub
- Jenkins
- GitHub Webhooks
- Jenkins Copy Artifact Plugin
- Apache HTTP Server

## Key Learning Outcomes

- Structuring Ansible projects using roles and static assignments.
- Improving automation code reusability and maintainability.
- Managing environment-specific inventories.
- Implementing Git feature-branch and Pull Request workflows.
- Integrating GitHub webhooks with Jenkins.
- Automating artifact archiving between Jenkins jobs.

---

**Project Status:** Ansible refactoring and Jenkins artifact integration completed.
