## About Debt System Manager
Debt System Manager is a web application built on the Laravel framework (v10), designed for managing employee leave requests. Within this system, employees can submit leave applications, which are then reviewed and processed by the Admin. Upon approval or rejection of a leave application, the requester receives a notification via email.

## Features

- User Authentication
- Dashboard
    - View leave statistics
    - Submit leave application
    - View leave history
    - edit or delete leave application
- Email Notifications
    - Notify debt Customer
    - Notify debt to Legal

## Stack
- Php v8
- Laravel Framework 10
- Blade
- Node
    - vue
- Docker
    - nginx:1.25-alpine
    - mysql:8.0
    - mailpit

## Installation

1. `git clone https://github.com/emanes/leaveManagementSystem.git`
2. `cd leaveManagementSystem`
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
- usr: `admin@test.com` | pwd: `Admin@123`

### Test Users Employee
- usr: `oosbourne@test.com` | pwd: `Test@12345`
- usr: `ayoung@test.com` | pwd: `Test@12345`
- usr: `dlombardo@test.com` | pwd: `Test@12345`


### Web View
- App: http://localhost:8000/
- Mailpit: http://localhost:8025/
