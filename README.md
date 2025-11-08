## About Debt System Manager
Debt System Manager is a web application built on the Laravel framework (v10), designed for managing customer debts and related actions. The system allows administrators to create and track debts, assign them to partners, and monitor all actions taken on each debt. Partners and customers receive notifications via email whenever a debt is created, updated, or an action is performed. The application provides an intuitive interface for viewing debt details, customer and partner information, and the complete history of actions, helping businesses maintain organized and transparent debt management processes.

## Features

- User Authentication
- Dashboard
    - Display Debts and suggest action
- Email Notifications
    - Notify action to Customers
    - Notify action to Partners
    - Notify debt to Partners
- Debts
    - Display Open Debts
        - Edit Debt
        - Last debt action
        - Create Deb action
    - Display Solved Debts
        - Edit Debt
        - Last debt action
    - Create New Debt
- Customer
    - List Customer
    - Create Customer
    - Edit Customer
- Partners
    - Display Partners List

## Stack
- Php v8
- Laravel Framework 10
    - "faker": "^1.9.1",
    - "laravel/pint": "^1.0",
    - "laravel/sail": "^1.18",
    - "mockery/mockery": "^1.4.4",
    - "nunomaduro/collision": "^7.0",
    - "phpunit/phpunit": "^10.1",
    - "spatie/laravel-ignition": "^2.0"
- Node
    - vue
    - tailwindcss
    - axios
    - laravel-vite-plugin
    - postcss
    - vite
- Docker
    - nginx:1.25-alpine
    - postgres:15-alpine
    - mailpit

## Installation

1. `git clone https://github.com/emanes/Debt-System-Manager.git`
2. `cd Debt-System-Manager`
3. `cp .env.example .env`
4. `composer update`
5. `php artisan key:generate`
6. `npm i`

### Docker
#### Run
7. `docker compose up -d`

#### Connect to container
8. `docker exec -it manes_dsm_app sh` or `docker exec -it manes_dsm_app /bin/sh`

#### DB Migration, DB Seed
*\*\*Run the following two commands in the docker container 'manes_dsm_app' terminal*

9. `php artisan migrate`
10. `php artisan db:seed`

#### Run Npm
11. `npm run dev`


## Enjoy
### Test Users Admin
- usr: `emanes@test.com`
- pwd: `Admin123!`

### Web View
- App: http://localhost:8000/
- Mailpit: http://localhost:8025/
