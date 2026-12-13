# Project 09: Continuous Integration Pipeline for Tooling Website

## Project Overview

This project implements a Continuous Integration (CI) pipeline for the Tooling Website using Jenkins and GitHub.

Whenever a developer pushes changes to the GitHub repository, a webhook automatically triggers a Jenkins Freestyle job. Jenkins pulls the latest source code, archives the build artifacts, and publishes the files to an NFS server using SSH.

The web server accesses the deployed website files through the shared NFS storage.

## Architecture

The deployment workflow:

1. Developer pushes code changes to GitHub.
2. GitHub sends a webhook notification to Jenkins.
3. Jenkins automatically triggers the `tooling_github` Freestyle job.
4. Jenkins clones the latest code from the GitHub repository.
5. Jenkins archives the build artifacts.
6. Jenkins transfers the files to the NFS server using Publish Over SSH.
7. The web server accesses the updated files through the NFS mount.

## AWS Infrastructure

| Component | Configuration |
|---|---|
| Jenkins Server | Ubuntu 24.04.5 LTS |
| Jenkins Instance Type | t3.small |
| NFS Server | RHEL |
| Web Server | RHEL 10.3 |
| NFS Shared Directory | `/mnt/apps` |
| Web Server Mount Point | `/var/www` |
| Jenkins Port | 8080 |
| Jenkins Job | `tooling_github` |

## Jenkins Installation

- Installed OpenJDK 21.
- Installed Jenkins using the official Jenkins Debian repository.
- Started and enabled the Jenkins service.
- Completed the initial Jenkins setup and installed the suggested plugins.

## Jenkins Configuration

### Publish Over SSH

Installed and configured the Publish Over SSH plugin.

Configured the NFS server connection with:

- Hostname: `172.31.3.2`
- Username: `ec2-user`
- Remote Directory: `/mnt/apps`

Tested the SSH connection successfully.

### Freestyle Job

Created a Jenkins Freestyle job named `tooling_github`.

**Source Code Management:**
- Git Repository: `https://github.com/aqassem107/tooling.git`
- Branch: `*/master`

**Build Trigger:**
- GitHub hook trigger for GITScm polling.

**Post-build Actions:**
- Archive the artifacts: `**`
- Send build artifacts over SSH to the NFS server.

## GitHub Webhook

Configured a webhook in the GitHub repository:

- Repository: `aqassem107/tooling`
- Payload URL: `http://18.192.6.251:8080/github-webhook/`
- Content type: `application/json`
- Event: Just the push event.

Verified that GitHub successfully delivered the webhook notification and received HTTP response `200`.

## Pipeline Validation

Performed an end-to-end test by updating `html/README.md` in the GitHub repository.

The test confirmed that:

1. GitHub push automatically triggered Jenkins.
2. Jenkins checked out the latest commit from the `master` branch.
3. Jenkins successfully archived the build artifacts.
4. Jenkins transferred 25 files to the NFS server.
5. The updated README file appeared on the NFS server.
6. The web server accessed the updated file through the NFS mount.

**Final Jenkins Build:** #2

**Build Result:** SUCCESS

## Screenshots

The `screenshots/` directory contains the project implementation and validation evidence:

1. Jenkins EC2 instance.
2. Jenkins service running.
3. Jenkins dashboard.
4. NFS shared storage write test.
5. Publish Over SSH configuration.
6. Jenkins Freestyle job created.
7. First successful Jenkins build.
8. Deployed files on NFS server.
9. NFS deployment verified on web server.
10. GitHub webhook delivery success.
11. Jenkins build triggered automatically by GitHub push.
12. Updated deployment verified on web server.

## Conclusion

Successfully implemented and tested an automated CI pipeline using GitHub, Jenkins, and NFS.

The pipeline automatically retrieves source code changes, archives build artifacts, and deploys website files to shared storage, making the updated files available to the web server.
