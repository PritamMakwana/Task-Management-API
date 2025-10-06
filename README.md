# Task Management API 

## Requirements
- PHP 8.2+
- Composer
- MySQL
- Laravel 12

## Setup
1. Clone repo
2. `composer install`
3. Copy `.env.example` to `.env` and set DB credentials
4. `php artisan key:generate`
5. `php artisan migrate`

## API Endpoints

### Auth
- POST `/api/register` (member access | admin access)
  - body: `{ "name","email","password","password_confirmation", "role" }`
- POST `/api/login` (member access | admin access)
  - body: `{ "email","password" }` (member access | admin access)
- POST `/api/logout` (auth required)

### Projects
- GET `/api/projects` (auth) (member access | admin access)
- GET `/api/projects/{id}` (auth) (member access | admin access)
- GET `/api/projects/{project_id}/tasks` (auth) (member access | admin access)
- POST `/api/projects` (auth, admin) (admin access)
- PUT `/api/projects/{id}` (auth, admin) (admin access)
- DELETE `/api/projects/{id}` (auth, admin) (admin access)

### Tasks
- POST `/api/tasks` (auth) (admin access)
- PUT `/api/tasks/{id}` (auth) (member access | admin access)
- DELETE `/api/tasks/{id}` (auth) (admin access)

Authentication
1. Register User

Method: POST

URL: /api/register

Request Body:

{
  "name": "string, required",
  "email": "string, required, unique",
  "password": "string, required, min 6",
  "password_confirmation": "string, required, matches password",
  "role": "string, optional, admin/member, default member"
}


Response (201 Created):

{
  "status": true,
  "message": "User registered successfully",
  "data": {
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@example.com",
      "role": "admin"
    },
    "token": "sanctum_token_string"
  }
}

2. Login User

Method: POST

URL: /api/login

Request Body:

{
  "email": "string, required",
  "password": "string, required"
}


Response (200 OK):

{
  "status": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@example.com",
      "role": "admin"
    },
    "token": "sanctum_token_string"
  }
}

3. Logout

Method: POST

URL: /api/logout

Headers: Authorization: Bearer {token}

Response (200 OK):

{
  "status": true,
  "message": "Logged out successfully"
}

Projects API
4. List All Projects

Method: GET

URL: /api/projects

Headers: Authorization: Bearer {token}

Response (200 OK):

{
  "status": true,
  "message": "Projects fetched",
  "data": [
    {
      "id": 1,
      "name": "Website Redesign",
      "description": "Redesign corporate website",
      "created_by": 1,
      "creator": {
        "id": 1,
        "name": "Admin User"
      },
      "created_at": "2025-10-06T10:00:00",
      "updated_at": "2025-10-06T10:00:00"
    }
  ]
}

5. Create Project (Admin Only)

Method: POST

URL: /api/projects

Headers: Authorization: Bearer {token}

Request Body:

{
  "name": "string, required",
  "description": "string, optional"
}


Response (201 Created):

{
  "status": true,
  "message": "Project created successfully",
  "data": {
    "id": 2,
    "name": "New Project",
    "description": "Project description",
    "created_by": 1,
    "created_at": "2025-10-06T11:00:00",
    "updated_at": "2025-10-06T11:00:00"
  }
}

6. View Project

Method: GET

URL: /api/projects/{id}

Headers: Authorization: Bearer {token}

Response (200 OK):

{
  "status": true,
  "message": "Project fetched",
  "data": {
    "id": 1,
    "name": "Website Redesign",
    "description": "Redesign corporate website",
    "tasks": [
      {
        "id": 1,
        "title": "Design homepage",
        "status": "open"
      }
    ]
  }
}

7. Update Project (Admin Only)

Method: PUT

URL: /api/projects/{id}

Headers: Authorization: Bearer {token}

Request Body (any of):

{
  "name": "string, optional",
  "description": "string, optional"
}


Response (200 OK):

{
  "status": true,
  "message": "Project updated",
  "data": {
    "id": 1,
    "name": "Updated Project",
    "description": "Updated description"
  }
}

8. Delete Project (Admin Only)

Method: DELETE

URL: /api/projects/{id}

Headers: Authorization: Bearer {token}

Response (200 OK):

{
  "status": true,
  "message": "Project deleted"
}

9. List Tasks for a Project

Method: GET

URL: /api/projects/{project_id}/tasks

Headers: Authorization: Bearer {token}

Response (200 OK):

{
  "status": true,
  "message": "Tasks fetched",
  "data": [
    {
      "id": 1,
      "title": "Design homepage",
      "description": "Create homepage mockup",
      "status": "open",
      "assigned_user_id": 2,
      "deadline": "2025-10-15"
    }
  ]
}

Tasks API
10. Create Task (Admin Only)

Method: POST

URL: /api/tasks

Headers: Authorization: Bearer {token}

Request Body:

{
  "project_id": "integer, required, exists",
  "title": "string, required",
  "description": "string, optional",
  "status": "string, required, open/in-progress/closed",
  "assigned_user_id": "integer, optional, exists",
  "deadline": "date, optional"
}


Response (201 Created):

{
  "status": true,
  "message": "Task created successfully",
  "data": {
    "id": 1,
    "project_id": 1,
    "title": "Design homepage",
    "status": "open"
  }
}

11. Update Task (Admin or Assigned Member)

Method: PUT

URL: /api/tasks/{id}

Headers: Authorization: Bearer {token}

Request Body (any of):

{
  "title": "string, optional",
  "description": "string, optional",
  "status": "string, optional",
  "assigned_user_id": "integer, optional",
  "deadline": "date, optional"
}


Response (200 OK):

{
  "status": true,
  "message": "Task updated successfully",
  "data": {
    "id": 1,
    "title": "Updated Task",
    "status": "in-progress"
  }
}

12. Delete Task (Admin Only)

Method: DELETE

URL: /api/tasks/{id}

Headers: Authorization: Bearer {token}

Response (200 OK):

{
  "status": true,
  "message": "Task deleted successfully"
}
