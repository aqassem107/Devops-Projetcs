# Deploying a MERN Stack Todo Application

## Project Overview

This project demonstrates the deployment of a MERN Stack Todo application on AWS EC2.

The application was deployed using a production-oriented setup, with Nginx serving the React frontend and acting as a reverse proxy for the Node.js backend. MongoDB Atlas was used as the managed database service.

The application was tested successfully through its public IP address before the cloud resources were stopped and the MongoDB Atlas cluster was deleted.

## Architecture

```text
                   User Browser
                        |
                        | HTTP :80
                        v
                  AWS EC2 Instance
                  Ubuntu Server 24.04
                        |
                        v
                      Nginx
                 /            \
                /              \
       React Frontend       /api/*
       Static Build            |
                               v
                       Node.js / Express
                       127.0.0.1:5000
                               |
                               v
                        MongoDB Atlas
                        Managed Database
```

## Technologies Used

| Component | Technology |
|---|---|
| Cloud Provider | AWS |
| Compute | Amazon EC2 |
| Operating System | Ubuntu Server 24.04 |
| Frontend | React |
| Frontend Build Tool | Vite |
| Backend | Node.js |
| API Framework | Express |
| Database | MongoDB Atlas |
| Web Server | Nginx |
| Process Management | systemd |
| Networking | AWS Security Groups |
| Testing | curl |

## AWS Infrastructure

The application was deployed on an Amazon EC2 instance with the following configuration:

- Instance type: `t3.micro`
- Operating system: Ubuntu Server 24.04 LTS
- Root volume: 8 GiB gp3
- AWS Region: Frankfurt (`eu-central-1`)
- Security Group: `mern-todo-sg`

### Security Group Configuration

The following inbound access was configured:

| Port | Protocol | Source | Purpose |
|---|---|---|---|
| 22 | TCP | My IP | SSH administration |
| 80 | TCP | 0.0.0.0/0 | HTTP web access |

The Node.js backend was bound to `127.0.0.1:5000`, so it was not directly exposed to the internet.

MongoDB Atlas was accessed by the backend using its connection string. The database port was not opened in the EC2 Security Group.

## MongoDB Atlas

MongoDB Atlas was used as the managed database service.

The application database was:

```text
mern_todo
```

The backend connected successfully to MongoDB Atlas and performed database operations through the MongoDB Node.js driver.

The database connection was configured through environment variables and was not hardcoded into the application.

## Backend API

The Express backend provided the following REST API endpoints:

| Method | Endpoint | Description |
|---|---|---|
| GET | `/api/health` | Check backend and database connectivity |
| GET | `/api/todos` | Retrieve todos |
| POST | `/api/todos` | Create a todo |
| PUT | `/api/todos/:id` | Update a todo |
| DELETE | `/api/todos/:id` | Delete a todo |

The backend was tested using `curl`.

CRUD operations were successfully verified:

- Create a todo
- Retrieve todos
- Update todo details and completion status
- Delete a todo

The health endpoint confirmed that the backend was running and connected to MongoDB Atlas.

## Frontend Deployment

The React frontend was created using Vite.

A production build was generated using:

```bash
npm run build
```

The generated static files were copied to:

```text
/var/www/mern-todo
```

Nginx served the production frontend directly from this directory.

The frontend used relative API requests:

```javascript
const API_URL = '/api/todos';
```

This allowed the frontend to communicate with the backend through Nginx without exposing the backend port to the browser.

## Nginx Configuration

A dedicated Nginx site configuration was created:

```text
/etc/nginx/sites-available/mern-todo
```

The configuration served the React application and forwarded API requests to the backend.

Key configuration:

```nginx
server {
    listen 80;
    listen [::]:80;

    server_name _;

    root /var/www/mern-todo;
    index index.html;

    location / {
        try_files $uri $uri/ /index.html;
    }

    location /api/ {
        proxy_pass http://127.0.0.1:5000;
        proxy_http_version 1.1;

        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
```

The Nginx configuration was validated using:

```bash
sudo nginx -t
```

The configuration test completed successfully, and Nginx was reloaded.

## Backend Process Management with systemd

The backend was configured as a systemd service:

```text
/etc/systemd/system/mern-todo-backend.service
```

The service configuration included:

- Running the application as the `ubuntu` user
- Setting the backend working directory
- Starting the application with Node.js
- Restarting the application automatically if it stops
- Enabling the service at system boot

The service was enabled and started successfully.

The backend status confirmed:

```text
Active: active (running)
Connected to MongoDB Atlas
Backend listening on port 5000
```

## Testing and Validation

The following tests were completed successfully:

- MongoDB Atlas connectivity
- Backend health endpoint
- Backend CRUD operations
- Frontend production build
- Nginx configuration validation
- Frontend delivery through Nginx
- Nginx reverse proxy to the backend
- Application access through the EC2 public IP
- Todo creation, completion, deletion, and persistence
- Backend service running under systemd

## Screenshots

### AWS Infrastructure

![EC2 instance running](screenshots/01-ec2-instance-running.png)

### MongoDB Atlas Cluster

![MongoDB Atlas cluster created](screenshots/02-mongodb-atlas-cluster-created.png)

### Backend Database Connection

![MongoDB Atlas connection](screenshots/03-mongodb-atlas-connection.png)

### Backend CRUD Tests

![Backend CRUD tests](screenshots/04-backend-crud-tests.png)

### Frontend Production Build

![Frontend build](screenshots/05-frontend-build.png)

### Nginx Configuration

![Nginx configuration](screenshots/06-nginx-configuration.png)

### systemd Backend Service

![systemd service](screenshots/07-systemd-service.png)

### Application Running

![Application running](screenshots/08-application-running.png)

## Deployment Status

The application was deployed and tested successfully on AWS EC2.

After completing the deployment and validation, the EC2 instance was stopped and the MongoDB Atlas cluster was deleted to avoid ongoing cloud costs.

The application is not currently running.

## Key Learning Outcomes

- Deploying a MERN application on AWS EC2
- Connecting a Node.js application to MongoDB Atlas
- Building and serving a React production application
- Configuring Nginx as a web server and reverse proxy
- Managing Node.js applications with systemd
- Configuring AWS Security Groups
- Testing REST APIs and application functionality
- Organizing deployment evidence for a DevOps portfolio
