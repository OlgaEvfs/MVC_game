# MVC Game Shop

A simple educational web application developed using the **MVC (Model-View-Controller)** architectural pattern in PHP. This project demonstrates basic CRUD operations, routing, and database interaction using PDO.

## Features
- **MVC Architecture**: Clear separation of logic, data, and presentation.
- **Dynamic Content**: Displays a list of games and detailed information for each game.
- **Database Interaction**: Uses PHP Data Objects (PDO) for secure database queries.
- **Clean URLs**: Implements basic routing with `.htaccess` and `routing.php`.
- **Unit Testing**: Includes simple custom test scripts to verify the Model and database connectivity.

## Project Structure
- `controller/`: Handles user requests and connects Model to View.
- `model/`: Manages database connections and data logic.
- `view/`: Contains the UI templates and HTML structure.
- `public/`: Static assets such as CSS and images.
- `route/`: Handles URL parsing and page redirection.
- `tests/`: Custom unit tests for the application.
- `game_shop.sql`: Database export file to initialize the system.

## Installation and Setup

### 1. Prerequisites
- A local web server (e.g., **XAMPP**, WAMP, or MAMP) with PHP 7.4+ and MySQL/MariaDB.

### 2. Database Setup
1. Open your database management tool (like **phpMyAdmin**).
2. Create a new database named `game_shop`.
3. Import the `game_shop.sql` file located in the root directory.

### 3. Server Configuration
1. Place the project folder inside your server's root directory (e.g., `C:/xampp/htdocs/MVC_GAME`).
2. Ensure the `mod_rewrite` module is enabled in your Apache configuration (for `.htaccess` to work).
3. Access the project via: `http://localhost/MVC_GAME/`

## Running Tests
The project includes a simple testing suite to ensure everything is working correctly.

### Via Browser
Open: `http://localhost/MVC_GAME/tests/run_tests.php`

### Via Command Line
Navigate to the project root and run:
```bash
php tests/run_tests.php
```

## License
This is an educational project for learning purposes.
