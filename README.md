## About Debt System Manager
Debt System Manager is a web application built on the Laravel framework (v10), designed for managing employee leave requests. Within this system, employees can submit leave applications, which are then reviewed and processed by the Admin. Upon approval or rejection of a leave application, the requester receives a notification via email.

## Features

- User Authentication
- Dashboard
- Email Notifications
    - Notify debt Customer
    - Notify debt to Legal

## Stack
- Php v8
- Laravel Framework 10
  - "fakerphp/faker": "^1.9.1",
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
