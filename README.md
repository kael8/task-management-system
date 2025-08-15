# Task Management System

## Project Overview

This is a full-stack Task Management System built with Laravel (backend) and Vue 3 (frontend). It supports user authentication, task CRUD, admin dashboard, drag-and-drop reordering, and real-time updates.

GitHub Repository: [https://github.com/kael8/task-management-system](https://github.com/kael8/task-management-system)

---

## Setup Instructions

### Backend (Laravel)

1. **Clone the repository**
   ```bash
   git clone https://github.com/kael8/task-management-system.git
   cd backend
   ```
2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```
3. **Configure environment**
   - Copy `.env.example` to `.env` and update DB credentials.
   - Set up MySQL database for development and testing.
   - Add Pusher credentials to your `.env` file:
     ```env
     PUSHER_APP_ID=your-app-id
     PUSHER_APP_KEY=your-app-key
     PUSHER_APP_SECRET=your-app-secret
     PUSHER_APP_CLUSTER=your-app-cluster
     ```
4. **Run migrations**
   ```bash
   php artisan migrate
   ```
5. **Start the backend server**
   ```bash
   php artisan serve
   ```
6. **Run scheduler for task cleanup**
   - You can manually run scheduled tasks with:
     ```bash
     php artisan schedule:run
     ```

### Frontend (Vue 3)

1. **Navigate to frontend folder**
   ```bash
   cd ../frontend
   ```
2. **Install dependencies**
   ```bash
   npm install
   ```
3. **Start the frontend server**
   ```bash
   npm run dev
   ```

---

## API Documentation

- All API endpoints are documented in the exported Postman collection:
  [Task Management System API Postman Collection](https://www.postman.com/docking-module-candidate-47896474/task-management-system-api/collection/whg2dyf/task-management-api?action=share&creator=36975912)

---

## Features

- User registration & login (Sanctum)
- Task CRUD (title, description, status, priority, order)
- Drag-and-drop task reordering
- Admin dashboard with user/task stats
- Scheduled cleanup of old tasks
- Real-time updates (WebSocket)
- Responsive UI (TailwindCSS)

---

## Testing

Unit and feature tests are included. Example output:

```
PASS  Tests\Unit\ExampleTest
✓ that true is true

PASS  Tests\Feature\ExampleTest
✓ the application returns a successful response

PASS  Tests\Feature\TaskCrudTest
✓ task creation
✓ task update
✓ task delete

PASS  Tests\Feature\TaskReorderTest
✓ task reordering

Tests:    6 passed (12 assertions)
Duration: 1.44s
```

---

## License

This project is for educational and assessment purposes.
