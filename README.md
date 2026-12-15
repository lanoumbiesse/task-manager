# Task Manager

A web-based Task Management System built with **Laravel 12**, **PHP**, **MySQL**, **Blade**, and **Tailwind CSS**.

The application allows authenticated users to manage projects, create and assign tasks, track task progress, and organize work using reusable tags.

## Features

### Authentication
- User registration and login.
- Password reset and email verification.
- Profile management.

### Project Management
- Create, view, update, and delete projects.
- Associate projects with their owners.
- Set project deadlines.
- View tasks belonging to each project.

### Task Management
- Create, view, update, and delete tasks.
- Assign tasks to registered users.
- Set task priorities: Low, Medium, High.
- Track task statuses: To Do, In Progress, Done.
- Set task due dates.
- Associate multiple tags with each task.
- Soft deletion of tasks.

### Task Assignment
- Dedicated **My Tasks** page.
- View tasks assigned to the authenticated user.
- Update task status directly from the assigned tasks page.
- Tasks grouped by project.

### Tag Management
- Create, edit, and delete tags.
- Shared tags available to all authenticated users.
- Associate multiple tags with tasks.
- Maintain data integrity when deleting tags.

### Dashboard
- Overview of project and task statistics.
- Quick access to projects, assigned tasks, and tags.

### User Interface
- Responsive interface built with Blade and Tailwind CSS.
- DataTables integration for searchable and paginated tables.
- Status and priority indicators.
- Flash notifications with animated transitions.

## Demo Account

Use the following credentials to explore the application:

| Field | Value |
|---|---|
| Email | demo@taskmanager.com |
| Password | Demo@123456 |

The demo account comes with sample projects and assigned tasks.

**Note:** These credentials are intended for evaluation purposes only. Do not use this password for any personal or production account.

## Technical Architecture

The application follows the **Repository Pattern** to separate business logic, data access, and HTTP request handling.

The main application flow is:

```text
HTTP Request
     |
Controller
     |
Service Layer
     |
Repository Interface
     |
Eloquent Repository
     |
MySQL Database
```

### Architecture Components

- **Controllers:** Handle HTTP requests and responses.
- **Form Requests:** Validate incoming data and authorize requests.
- **Services:** Coordinate application business logic.
- **Repository Interfaces:** Define data access contracts.
- **Eloquent Repositories:** Implement database operations.
- **Models:** Represent database entities and relationships.
- **Policies:** Enforce authorization rules.

### Authorization Rules

- Project owners can manage their own projects.
- Project owners can create, edit, and delete tasks within their projects.
- Assigned users can view their assigned tasks and update their statuses.
- Tags are shared across authenticated users.

## Database Design and Relationships

The application uses relational database relationships to maintain data consistency.

- A user can own multiple projects.
- A project can contain multiple tasks.
- A task can optionally be assigned to a user.
- A task can have multiple tags.
- A tag can be associated with multiple tasks.

The relationship between tasks and tags is implemented using a many-to-many pivot table called `tag_task`.

### Tag Deletion Strategy

When deleting a tag, the application removes the tag and its associated records from the `tag_task` pivot table, without deleting the tasks themselves.

This behavior is implemented using the `ON DELETE CASCADE` constraint on the `tag_id` foreign key in the pivot table.

For example, if the `Backend` tag is deleted:

- The tag record is removed from the `tags` table.
- Its related associations are automatically removed from `tag_task`.
- The tasks previously associated with that tag remain unchanged.

**Why this approach?**

A task is an independent business entity. Deleting a tag should not result in the accidental deletion of tasks that may contain important information.

This approach preserves data integrity while ensuring that obsolete tag associations are automatically cleaned up by the database.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend programming |
| Laravel 12 | Application framework |
| MySQL | Relational database |
| Blade | Server-side templating |
| Tailwind CSS | UI styling |
| JavaScript | Frontend interactions |
| Vite | Asset compilation |
| DataTables | Table searching and pagination |
| PHPUnit / Pest | Automated testing |

## Installation

### Requirements

- PHP 8.2 or higher
- Composer
- MySQL
- Node.js and npm

### 1. Clone the repository

```bash
git clone https://github.com/lanoumbiesse/task-manager.git

cd task-manager
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Configure environment variables

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure the database

Update the database settings in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

Create the corresponding MySQL database before proceeding.

### 5. Run database migrations and seeders

```bash
php artisan migrate --seed
```

The seeders populate the database with:

- Three randomly generated users.
- One dedicated demo account.
- Five sample projects.
- Six shared tags.
- Thirty sample tasks with tag associations.

### 6. Install frontend dependencies

```bash
npm install
```

Compile frontend assets:

```bash
npm run build
```

### 7. Start the application

```bash
php artisan serve
```

Open the application at:

http://127.0.0.1:8000

## Running Tests

Run the automated test suite:

```bash
php artisan test
```

## Project Structure

```text
app/
├── Http/
│   ├── Controllers/
│   └── Requests/
├── Models/
├── Policies/
├── Providers/
├── Repositories/
│   ├── Contracts/
│   └── Eloquent/
└── Services/

database/
├── factories/
├── migrations/
└── seeders/

resources/
└── views/
    ├── auth/
    ├── dashboard/
    ├── projects/
    ├── tasks/
    └── tags/

routes/
└── web.php
```

## Security

- Authentication required for application features.
- Request validation through Laravel Form Requests.
- Authorization through Laravel Policies.
- Environment configuration and secrets excluded from version control.
- Database relationships protected by foreign key constraints.

## License

This project was developed as a backend development practical project. Laravel is distributed under the MIT License.
