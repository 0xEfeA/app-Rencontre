# App Rencontre

## Context

App Rencontre is a web dating application.

This project was created in a university setting.
Its purpose was to practice building a complete application with Symfony.

The application allows users to create an account, complete a profile, and interact with other users.

## Main Features

- sign up with account verification
- create and edit a profile
- add a profile picture and gallery photos
- discover profiles
- search for profiles
- likes and matches
- messaging between users
- block a user
- report a user
- moderation of registrations and reports
- notifications
- password reset

## Technologies

- PHP 8.2
- Symfony 7.4
- Doctrine ORM
- Twig
- Bootstrap
- MySQL

## Run the Project Locally

### 1. Install dependencies

```bash
composer install
```

### 2. Configure environment variables

The project uses `.env`, `.env.dev`, and `.env.test`.
You should especially check the database and mailer configuration.

### 3. Create the database and run migrations

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

### 4. Start the local server

```bash
symfony server:start
```

If the `symfony` command is not available, you need to use a local web server compatible with Symfony.

## Tests

To run the tests:

```bash
php bin/phpunit
```

## Simple Project Structure

- `src/`: business logic, controllers, entities, forms, repositories
- `templates/`: Twig views
- `config/`: Symfony configuration
- `migrations/`: Doctrine migrations
- `public/`: entry point and public files
- `tests/`: automated tests

## Notes

- uploaded files are stored in `public/uploads/`
- some features depend on a correct mail and database configuration
