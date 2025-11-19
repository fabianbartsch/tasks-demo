# Tasks Demo

A simple, beautiful task management application built with Laravel, Livewire, and Tailwind CSS.

## Features

- ✅ User authentication (via Laravel Breeze)
- ✅ Create, read, update, and delete tasks
- ✅ Mark tasks as complete/incomplete
- ✅ Filter tasks (All, Active, Completed)
- ✅ Task priorities (Low, Medium, High)
- ✅ Due dates for tasks
- ✅ Task descriptions
- ✅ Beautiful, minimalistic UI with dark mode support
- ✅ Responsive design

## Requirements

- PHP >= 8.2
- Composer
- Node.js and NPM
- MySQL database

## Installation

1. **Clone the repository** (if applicable) or navigate to the project directory:
   ```bash
   cd tasks-demo
   ```

2. **Install PHP dependencies**:
   ```bash
   composer install
   ```

3. **Install Node dependencies**:
   ```bash
   npm install
   ```

4. **Configure environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Update `.env` file** with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tasks_demo
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Create the database**:
   ```bash
   mysql -u your_username -p -e "CREATE DATABASE tasks_demo;"
   ```

7. **Run migrations**:
   ```bash
   php artisan migrate
   ```

8. **Build assets**:
   ```bash
   npm run build
   ```

9. **Start the development server**:
   ```bash
   php artisan serve
   ```

10. **Visit the application**:
    Open your browser and navigate to `http://localhost:8000`

## Usage

1. **Register a new account** or **login** with existing credentials
2. **Create tasks** by clicking the "New Task" button
3. **Mark tasks as complete** by clicking the checkbox
4. **Edit tasks** by clicking the edit icon
5. **Delete tasks** by clicking the delete icon
6. **Filter tasks** using the tabs (All, Active, Completed)

## Development

For development with hot-reloading:

```bash
npm run dev
```

In another terminal:
```bash
php artisan serve
```

## Database Schema

### Tasks Table
- `id` - Primary key
- `user_id` - Foreign key to users table
- `name` - Task name (required)
- `description` - Task description (optional)
- `due_date` - Due date (optional)
- `priority` - Priority level (low, medium, high)
- `completed_at` - Completion timestamp (nullable)
- `created_at` - Creation timestamp
- `updated_at` - Update timestamp

## Technologies Used

- **Laravel 12** - PHP framework
- **Livewire 3** - Full-stack framework for Laravel
- **Tailwind CSS** - Utility-first CSS framework
- **Laravel Breeze** - Authentication scaffolding
- **MySQL** - Database

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
