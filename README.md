# Oil Change Tracker
## Requirements
- It’s been more than 5000 km since the last oil change, OR
- It’s been more than 6 months since the last oil change.

## Setup Instructions

1. **Clone the repository**
    Git clone the repo
    cd oil-change-app

2. **Environment Setup**

    Copy the .env.example file to .env.
    Ensure the DB_CONNECTION is set to sqlite.

3. **Database Migration**

    Create the database file: touch database/database.sqlite.

    Run migrations:
        php artisan migrate

4. **Start the Application**

    If using Laravel Herd: Visit http://oil-change-app.test.
    If using the CLI: Run php artisan serve and visit http://127.0.0.1:8000.