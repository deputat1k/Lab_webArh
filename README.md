# Архітектура веб-застосунків: Лабораторний проект


This project is developed as a laboratory work for the "Web Application Architecture" course.
It serves as a foundational Symfony 7 project demonstrating environment setup, database connection, and basic routing.

### Tech Stack
* **Backend:** PHP 8.2+, Symfony 7
* **Database:** MariaDB, Doctrine ORM
* **Frontend:** Twig Templates

### Local Setup
1. Clone the repository:
   `git clone https://github.com/deputat1k/Lab_webArh.git`
2. Install dependencies (the `vendor` folder is ignored by GIT):
   `composer install`
3. Configure your database connection in the `.env` file.
4. Create the database:
   `php bin/console doctrine:database:create`
5. Start the local server:
   `symfony local:server:start`

