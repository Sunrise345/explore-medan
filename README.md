# Explore Medan

**Discover the Beauty of Medan.**

Explore Medan is a tourism information website designed to introduce and promote tourist destinations across Medan, North Sumatra, Indonesia. The platform provides visitors with access to destination information, tourism articles, and photo galleries in one accessible web application.

The project also includes an administrator dashboard for managing tourism content and maintaining website information.

---

## About the Project

Explore Medan aims to make tourism information more accessible through a centralized digital platform.

The website provides information about tourist destinations, detailed destination descriptions, galleries, and articles related to tourism in Medan.

It is developed as a PHP-based web application with a MySQL database.

## Features

### Visitor Features

- **Destination Discovery** — Explore various tourist destinations in Medan.
- **Destination Details** — Access detailed information about tourist locations.
- **Tourism Gallery** — Browse destination photo collections.
- **Tourism Articles** — Read articles and tourism-related information.
- **User Authentication** — User registration and login functionality.
- **Responsive Interface** — Designed to support desktop and mobile devices.

### Administrator Features

- **Admin Dashboard** — Centralized website management.
- **Category Management** — Manage tourism destination categories.
- **Destination Management** — Add, edit, and manage destination information.
- **Article Management** — Manage tourism articles.
- **Gallery Management** — Manage destination images and galleries.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| MySQL | Database management |
| PDO | Database connectivity |
| HTML5 | Website structure |
| CSS3 | User interface styling |
| JavaScript | Frontend interactions |
| Apache | Web server |
| XAMPP | Local development environment |

## Project Structure

```text
explore-medan/
│
├── assets/
│   ├── css/
│   ├── images/
│   └── js/
│
├── config/
│   └── database.example.php
│
├── database/
│   ├── explore_medan.sql
│   ├── admin.php
│   └── cek.php
│
├── includes/
│   ├── auth.php
│   └── functions.php
│
├── screenshots/
│
├── uploads/
│   └── admin/
│
├── visitor/
│   ├── destinasi.php
│   ├── detail.php
│   └── galeri.php
│
├── index.php
├── login.php
├── logout.php
├── register.php
├── README.md
├── INSTALLATION.md
└── .gitignore
```

## Installation

### Requirements

Before running the application, make sure the following software is installed:

- PHP
- MySQL
- Apache Web Server
- XAMPP
- Web Browser

### 1. Clone the Repository

```bash
git clone https://github.com/Sunrise345/explore-medan.git
```

### 2. Move the Project

Place the project folder inside the XAMPP `htdocs` directory.

```text
C:\xampp\htdocs\explore-medan
```

### 3. Start the Local Server

Open XAMPP Control Panel and start:

- Apache
- MySQL

### 4. Create the Database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Create a new database named:

```text
explore_medan
```

Import the SQL file:

```text
database/explore_medan.sql
```

### 5. Configure Database Connection

Copy:

```text
config/database.example.php
```

Rename the copied file to:

```text
config/database.php
```

Configure the database credentials according to your local MySQL environment.

Default local XAMPP configuration:

```php
const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'explore_medan';
const DB_USER = 'root';
const DB_PASS = '';
```

### 6. Run the Application

Open your browser and visit:

```text
http://localhost/explore-medan/
```

For additional installation instructions, refer to [INSTALLATION.md](INSTALLATION.md).

## Security

Security considerations for this project:

- Database credentials must remain private.
- The original `config/database.php` file must not be committed to the repository.
- Do not upload passwords, API keys, or sensitive credentials.
- Use strong passwords for administrator accounts.
- Use HTTPS when deploying the application to a production server.

## Project Information

| Information | Details |
|---|---|
| Project Name | Explore Medan |
| Project Type | Tourism Information Website |
| Platform | Web Application |
| Backend | PHP |
| Database | MySQL |
| Development Environment | XAMPP |
| Repository | [Sunrise345/explore-medan](https://github.com/Sunrise345/explore-medan) |

## Developer

**Sunrise**

GitHub: [@Sunrise345](https://github.com/Sunrise345)

---

**Explore Medan — Discover More, Experience More.**
