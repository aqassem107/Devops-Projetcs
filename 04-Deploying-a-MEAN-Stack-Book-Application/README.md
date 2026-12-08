# Project 04: Deploying a MEAN Stack Book Application on AWS

## Overview

This project demonstrates deploying a MEAN Stack Book Register application on an AWS EC2 instance.

The application allows users to add, view, and delete books through a web interface.

The MEAN Stack consists of:

- **MongoDB** - NoSQL database for storing book records.
- **Express.js** - Backend web framework and REST API.
- **AngularJS** - Frontend framework for the browser interface.
- **Node.js** - JavaScript runtime for the backend.

The main focus of this project is cloud infrastructure preparation, application deployment, service configuration, and end-to-end testing.

## Architecture

```mermaid
flowchart TD
    A[Web Browser] <-->|HTTP :3300| B[AngularJS Frontend]
    B <-->|REST API| C[Node.js + Express]
    C <-->|Mongoose| D[(MongoDB)]
```

The frontend and backend are served from the same Express application on port `3300`.

MongoDB runs locally on the EC2 instance and uses its default port `27017`.

## AWS Infrastructure

| Component | Configuration |
|---|---|
| Cloud Provider | AWS |
| Service | Amazon EC2 |
| Region | eu-central-1 - Frankfurt |
| Instance Type | t3.small |
| Operating System | Ubuntu Server 24.04 LTS |
| Root Volume | 12 GiB gp3 |
| Application Port | TCP 3300 |
| SSH Port | TCP 22 |

The EC2 instance was stopped when not in use to reduce compute charges.

The public IPv4 address may change after stopping and starting the instance because an Elastic IP was not assigned.

## Software Stack

| Software | Version |
|---|---|
| Ubuntu Server | 24.04 LTS |
| Node.js | 26.14.0 |
| npm | 11.21.3 |
| Express.js | 5.3.0 |
| Mongoose | 9.13.2 |
| MongoDB Community Server | 8.0.38 |
| MongoDB Shell | 2.14.3 |
| AngularJS | 1.8.3 |

## Implementation Steps

### 1. Prepare the EC2 Instance

- Launch an Ubuntu Server 24.04 LTS EC2 instance.
- Configure SSH access through the Security Group.
- Connect to the instance using the SSH private key.
- Update the operating system and install required packages.

### 2. Install Node.js

Node.js was installed using the NodeSource repository.

Verify the installation:

```bash
node --version
npm --version
```

### 3. Install MongoDB

MongoDB Community Server 8.0 was installed from the official MongoDB repository.

Start and enable the service:

```bash
sudo systemctl start mongod
sudo systemctl enable mongod
```

Verify the service:

```bash
systemctl status mongod
systemctl is-enabled mongod
```

Test the database connection:

```bash
mongosh --eval 'db.runCommand({ ping: 1 })'
```

The expected result contains:

```json
{ "ok": 1 }
```

### 4. Initialize the Node.js Application

Create the application directory and initialize npm:

```bash
mkdir -p ~/Books
cd ~/Books
npm init -y
npm install express mongoose
```

Create the application directories:

```bash
mkdir -p apps/models public
```

### 5. Create the Book Model

The Mongoose model defines the book document structure:

- `name` - Book name
- `isbn` - Unique book identifier
- `author` - Author name
- `pages` - Number of pages

The model is stored in:

```text
apps/models/book.js
```

### 6. Create the REST API

The Express routes are defined in:

```text
apps/routes.js
```

| Method | Endpoint | Description |
|---|---|---|
| GET | `/book` | Retrieve all books |
| POST | `/book` | Add a new book |
| DELETE | `/book/:isbn` | Delete a book by ISBN |

The API uses async/await with modern Mongoose methods.

### 7. Configure the Express Server

The main application file is:

```text
server.js
```

The server:

- Parses JSON request bodies.
- Registers the book API routes.
- Serves static frontend files from the `public` directory.
- Connects to MongoDB at `mongodb://127.0.0.1:27017/test`.
- Listens on port `3300`.

Start the application:

```bash
node server.js
```

Expected output:

```text
Connected to MongoDB
Server running on port 3300
```

### 8. Deploy the Frontend

The AngularJS frontend is located at:

```text
public/index.html
```

The interface provides:

- A form to add a book.
- A table displaying available books.
- A delete button for each book.
- HTTP requests to the Express REST API using AngularJS `$http`.

Express serves the frontend from the same application and port.

## Testing and Validation

### Backend API Tests

The backend API was tested using `curl`.

#### Retrieve books

```bash
curl -i http://localhost:3300/book
```

Expected response:

```text
HTTP/1.1 200 OK
```

An empty database returns:

```json
[]
```

#### Add a book

```bash
curl -i -X POST http://localhost:3300/book \
-H "Content-Type: application/json" \
-d '{
  "name": "Test Book",
  "isbn": "TEST-001",
  "author": "Test Author",
  "pages": 100
}'
```

Expected response:

```text
HTTP/1.1 201 Created
```

#### Delete a book

```bash
curl -i -X DELETE http://localhost:3300/book/TEST-001
```

Expected response:

```text
HTTP/1.1 200 OK
```

After deletion, retrieving the book list returned an empty array.

### Frontend Test

The application was accessed through the EC2 public IPv4 address:

```text
http://<EC2-PUBLIC-IP>:3300
```

The following operations were tested through the browser:

- Opening the Book Register interface.
- Adding a book through the frontend form.
- Displaying the added book in the table.

## Security Group

The EC2 Security Group was configured to allow:

| Type | Protocol | Port | Purpose |
|---|---|---|---|
| SSH | TCP | 22 | Remote administration |
| Custom TCP | TCP | 3300 | Web application testing |

SSH access should be restricted to the administrator's IP address.

The application port should be restricted to required client IP addresses or closed when the application is not being tested.

MongoDB port `27017` was not opened to the public internet.

## Screenshots

### EC2 Instance

![EC2 instance running](screenshots/01-ec2-instance-running.png)

### Node.js and MongoDB Installation

![Certificate installation](screenshots/02-install-certificates.png)

![Node.js installation](screenshots/03-nodejs-installation.png)

![MongoDB installation](screenshots/04-mongodb-installation.png)

### Backend API Testing

![Backend API testing](screenshots/05-backend-api-testing.png)

### AWS Security Group

![Allow application port in EC2 Security Group](screenshots/06-allow-port-to-ec2.png)

### MEAN Stack Application

![MEAN Stack Book Register application](screenshots/07-mean-book-application.png)

## Troubleshooting

### Application is not accessible from the browser

- Verify that the EC2 instance is running.
- Confirm the current public IPv4 address.
- Verify that the Node.js application is running.
- Check the Security Group inbound rule for TCP `3300`.

### MongoDB connection failure

Check the MongoDB service:

```bash
sudo systemctl status mongod
```

Test the database connection:

```bash
mongosh --eval 'db.runCommand({ ping: 1 })'
```

### API returns an error

Check the Node.js terminal output and verify the API endpoint and request data.

## Lessons Learned

- Deploying a full-stack application on AWS EC2.
- Installing and managing Node.js and MongoDB services.
- Building REST API endpoints with Express.js and Mongoose.
- Serving an AngularJS frontend through Express.
- Testing API operations using `curl`.
- Configuring AWS Security Group rules.
- Verifying application functionality from the browser.
- Managing EC2 lifecycle to reduce compute costs.

## Cleanup

When the application is not in use:

- Stop the EC2 instance to avoid ongoing compute charges.
- Remember that EBS storage charges may continue while the instance is stopped.
- Review and remove unnecessary inbound Security Group rules.
