# Plant Management System

## Installation

### 1. Clone and install dependencies

```bash
git clone <repository-url>
cd example-app
composer install
npm install
```

### 2. Configure environment

```bash
cp .env.example .env
```

Update `.env` with database settings:

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password

FORWARD_DB_PORT=3307
FORWARD_PHPMYADMIN_PORT=8080
APP_PORT=80

WWWGROUP=1000
WWWUSER=1000
```

### 3. Start and setup

```bash
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate:fresh --seed
```

Access: http://localhost
