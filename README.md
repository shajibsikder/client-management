
# Client & Company Management System

A web-based business management application built with **PHP, CodeIgniter 3, and MySQL**. Designed to help companies organize client information, manage projects, track materials and inventory, maintain supplier records, monitor labor costs, and generate business reports through a centralized platform.

## Key Features

### Client Management
- Add, update, view, and manage client information.
- Maintain organized client records.
- Track client-related business activities.

### Project Management
- Manage company projects and assignments.
- Track project progress and timelines.
- Maintain project-related information.

### Material & Inventory Management
- Manage materials and stock records.
- Monitor available stock levels.
- Track material usage for company projects.

### Supplier Management
- Maintain supplier information.
- Manage supplier-related purchase records.
- Organize supplier details.

### Labor & Expense Management
- Record labor costs and expenses.
- Track project-related expenditures.
- Maintain financial records.

### Reports & Business Overview
- Access business and financial reports.
- Review project and expense information.
- Monitor company operations.

## Technology Stack

| Category | Technologies |
|---|---|
| Backend | PHP |
| Framework | CodeIgniter 3 |
| Database | MySQL / MariaDB |
| Database Access | MySQLi / CodeIgniter Database Library |
| Frontend | HTML5, CSS3, JavaScript |
| Development Environment | XAMPP, Apache, MySQL |
| Database Management | phpMyAdmin |

## Application Architecture

This project uses the **CodeIgniter 3 MVC (Model-View-Controller) architecture** to organize application functionality.

- **Models:** Handle database operations and business data.
- **Views:** Manage application pages and user interfaces.
- **Controllers:** Process requests and coordinate application logic.
- **Configuration:** Stores application and database settings.

## Project Structure

```text
client-management/
│
├── application/
│   ├── config/
│   │   ├── config.php
│   │   ├── database.php
│   │   ├── autoload.php
│   │   └── routes.php
│   │
│   ├── controllers/
│   │
│   ├── models/
│   │
│   ├── views/
│   │
│   ├── helpers/
│   │
│   ├── libraries/
│   │
│   ├── hooks/
│   │
│   └── core/
│
├── system/
│
├── assets/
│
├── uploads/
│
├── protoarch.sql
├── index.php
└── .htaccess
```

> This is a representative CodeIgniter 3 directory layout. Refer to the actual repository files for the exact project structure.

## Installation & Setup

### Prerequisites

- PHP compatible with CodeIgniter 3.
- MySQL or MariaDB.
- Apache Web Server.
- XAMPP, WAMP, or another compatible PHP environment.
- phpMyAdmin.

### 1. Clone the Repository

```bash
git clone https://github.com/shajibsikder/client-management.git
```

### 2. Move the Project

Place the project folder inside your web server's document root.

For XAMPP:

```text
C:\xampp\htdocs\client-management
```

### 3. Create the Database

1. Start Apache and MySQL.
2. Open phpMyAdmin.
3. Create a new MySQL database.
4. Import the following SQL file:

```text
protoarch.sql
```

### 4. Configure Database Connection

Open:

```text
application/config/database.php
```

Update the database settings according to your local environment.

```php
$db['default'] = array(
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'your_database_name',
    'dbdriver' => 'mysqli'
);
```

> Update the existing configuration rather than replacing the entire file. Keep the other CodeIgniter database settings intact.

### 5. Configure Base URL

Open:

```text
application/config/config.php
```

Set the base URL according to your local project location.

```php
$config['base_url'] = 'http://localhost/client-management/';
```

### 6. Run the Application

Start Apache and MySQL, then visit:

```text
http://localhost/client-management/
```

The application should now be accessible in your local development environment.

## Database

The project includes an SQL database file:

```text
protoarch.sql
```

Import this file into MySQL or MariaDB before running the application.

## Developer

**Md. Shajib Sikder**  
Full-Stack Web Developer

- **GitHub:** [github.com/shajibsikder](https://github.com/shajibsikder)
- **LinkedIn:** [linkedin.com/in/shajibsikder](https://www.linkedin.com/in/shajibsikder/)
- **Portfolio:** [tech.weekmotion.com](https://tech.weekmotion.com/)
- **Facebook:** [facebook.com/shajibno1](https://www.facebook.com/shajibno1)
- **Email:** shajibsikder11@gmail.com

## License

This project is intended for educational and learning purposes. No specific open-source license has been assigned. Please contact the developer before redistributing or using the project commercially.
