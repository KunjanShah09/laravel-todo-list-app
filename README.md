Laravel To-Do List Application
This is a simple Kanban-style To-Do list application built with the Laravel framework, created as a backend developer task.

Setup and Installation
Please follow the steps below to set up the project on your local machine.

Prerequisites
PHP >= 8.1

Composer

A local database server (e.g., MySQL, MariaDB)

Installation Steps
1. Clone the repository
git clone https://github.com/your-username/your-repository-name.git
cd your-repository-name
2. Install PHP Dependencies
composer install
3. Create Environment File
cp .env.example .env
4. Generate Application Key
php artisan key:generate
5. Configure the Database
Open the .env file and update the DB_* variables with your local database credentials. You will need to create a new, empty database.
6. Run Database Migrations
php artisan migrate
7. Access the Application
You can access the application in one of two ways:
A) For Laravel Herd Users
Ensure the project is in a directory monitored by Herd. The application will be served automatically at http://your-project-name.test.
B) Using the Standard Server
Start the built-in server with the command:
php artisan serve
The application will be accessible at http://127.0.0.1:8000.