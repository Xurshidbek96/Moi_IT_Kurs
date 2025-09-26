# API Documentation

This document provides comprehensive information about the MoitKurs API endpoints.

## Base URL

```
http://localhost:8000/api
```

## Authentication

The API uses Laravel Sanctum for authentication. Include the Bearer token in the Authorization header:

```
Authorization: Bearer {your-token}
```

## Response Format

All API responses follow this format:

```json
{
    "success": true,
    "message": "Success message",
    "data": {
        // Response data
    },
    "meta": {
        // Pagination or additional metadata
    }
}
```

Error responses:

```json
{
    "success": false,
    "message": "Error message",
    "errors": {
        "field": ["Validation error message"]
    }
}
```

## Authentication Endpoints

### Login

```http
POST /api/login
```

**Request Body:**
```json
{
    "email": "user@example.com",
    "password": "password"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "user@example.com",
            "role": "client"
        },
        "token": "1|abc123..."
    }
}
```

### Register

```http
POST /api/register
```

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "user@example.com",
    "password": "password",
    "password_confirmation": "password",
    "role": "client"
}
```

### Logout

```http
POST /api/logout
```

**Headers:**
```
Authorization: Bearer {token}
```

### Get User Profile

```http
GET /api/user
```

**Headers:**
```
Authorization: Bearer {token}
```

## Course Endpoints

### List Courses

```http
GET /api/courses
```

**Query Parameters:**
- `page` (integer): Page number for pagination
- `per_page` (integer): Items per page (default: 15)
- `search` (string): Search term
- `category_id` (integer): Filter by category
- `level` (string): Filter by level (beginner, intermediate, advanced)
- `sort` (string): Sort by (name, price, created_at)
- `order` (string): Sort order (asc, desc)

**Response:**
```json
{
    "success": true,
    "data": {
        "courses": [
            {
                "id": 1,
                "name": "Laravel Basics",
                "description": "Learn Laravel from scratch",
                "price": 99.99,
                "level": "beginner",
                "image": "http://localhost:8000/images/courses/course1.jpg",
                "teacher": {
                    "id": 1,
                    "name": "Jane Smith"
                },
                "category": {
                    "id": 1,
                    "name": "Web Development"
                },
                "enrolled_count": 25,
                "created_at": "2024-01-01T00:00:00Z"
            }
        ]
    },
    "meta": {
        "current_page": 1,
        "total": 50,
        "per_page": 15,
        "last_page": 4
    }
}
```

### Get Course Details

```http
GET /api/courses/{id}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "course": {
            "id": 1,
            "name": "Laravel Basics",
            "description": "Learn Laravel from scratch",
            "content": "Detailed course content...",
            "price": 99.99,
            "level": "beginner",
            "image": "http://localhost:8000/images/courses/course1.jpg",
            "textbook": "http://localhost:8000/files/textbooks/laravel-guide.pdf",
            "teacher": {
                "id": 1,
                "name": "Jane Smith",
                "email": "jane@example.com",
                "bio": "Experienced Laravel developer"
            },
            "category": {
                "id": 1,
                "name": "Web Development"
            },
            "enrolled_count": 25,
            "is_enrolled": false,
            "created_at": "2024-01-01T00:00:00Z",
            "updated_at": "2024-01-01T00:00:00Z"
        }
    }
}
```

### Create Course (Teacher/Admin only)

```http
POST /api/courses
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Request Body:**
```json
{
    "name": "New Course",
    "description": "Course description",
    "content": "Detailed course content",
    "price": 99.99,
    "level": "beginner",
    "category_id": 1,
    "image": "file",
    "textbook": "file"
}
```

### Update Course (Teacher/Admin only)

```http
PUT /api/courses/{id}
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

### Delete Course (Teacher/Admin only)

```http
DELETE /api/courses/{id}
```

**Headers:**
```
Authorization: Bearer {token}
```

## Enrollment Endpoints

### Enroll in Course

```http
POST /api/courses/{id}/enroll
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "message": "Successfully enrolled in course",
    "data": {
        "enrollment": {
            "id": 1,
            "client_id": 1,
            "course_id": 1,
            "status": "pending",
            "enrolled_at": "2024-01-01T00:00:00Z"
        }
    }
}
```

### Unenroll from Course

```http
DELETE /api/courses/{id}/unenroll
```

**Headers:**
```
Authorization: Bearer {token}
```

### Get My Courses

```http
GET /api/my-courses
```

**Headers:**
```
Authorization: Bearer {token}
```

**Query Parameters:**
- `status` (string): Filter by enrollment status (pending, approved, rejected, completed)

## Category Endpoints

### List Categories

```http
GET /api/categories
```

**Response:**
```json
{
    "success": true,
    "data": {
        "categories": [
            {
                "id": 1,
                "name": "Web Development",
                "image": "http://localhost:8000/images/categories/web-dev.jpg",
                "courses_count": 15
            }
        ]
    }
}
```

### Get Category Details

```http
GET /api/categories/{id}
```

### Create Category (Admin only)

```http
POST /api/categories
```

**Headers:**
```
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Request Body:**
```json
{
    "name": "New Category",
    "image": "file"
}
```

## Teacher Endpoints

### List Teachers

```http
GET /api/teachers
```

**Response:**
```json
{
    "success": true,
    "data": {
        "teachers": [
            {
                "id": 1,
                "name": "Jane Smith",
                "email": "jane@example.com",
                "bio": "Experienced developer",
                "image": "http://localhost:8000/images/users/teacher1.jpg",
                "courses_count": 5,
                "students_count": 120
            }
        ]
    }
}
```

### Get Teacher Profile

```http
GET /api/teachers/{id}
```

### Update Teacher Profile (Teacher/Admin only)

```http
PUT /api/teachers/{id}
```

**Headers:**
```
Authorization: Bearer {token}
```

## Admin Endpoints

### Dashboard Statistics

```http
GET /api/admin/dashboard
```

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "stats": {
            "total_courses": 50,
            "total_teachers": 10,
            "total_clients": 500,
            "total_enrollments": 1200,
            "pending_enrollments": 25,
            "revenue": 15000.00
        },
        "recent_enrollments": [],
        "popular_courses": []
    }
}
```

### Manage Users

```http
GET /api/admin/users
POST /api/admin/users
PUT /api/admin/users/{id}
DELETE /api/admin/users/{id}
```

## Error Codes

| Code | Description |
|------|-------------|
| 200  | Success |
| 201  | Created |
| 400  | Bad Request |
| 401  | Unauthorized |
| 403  | Forbidden |
| 404  | Not Found |
| 422  | Validation Error |
| 429  | Too Many Requests |
| 500  | Internal Server Error |

## Rate Limiting

The API implements rate limiting to prevent abuse:

- **General API**: 60 requests per minute
- **Authentication**: 5 requests per 15 minutes
- **Registration**: 3 requests per hour

Rate limit headers are included in responses:

```
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
Retry-After: 60
```

## Pagination

List endpoints support pagination with the following parameters:

- `page`: Page number (default: 1)
- `per_page`: Items per page (default: 15, max: 100)

Pagination metadata is included in the `meta` object:

```json
{
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 4,
        "per_page": 15,
        "to": 15,
        "total": 50
    }
}
```

## File Uploads

File upload endpoints accept multipart/form-data with the following restrictions:

### Images
- **Allowed types**: jpg, jpeg, png, gif
- **Max size**: 2MB
- **Dimensions**: Automatically resized if needed

### Documents
- **Allowed types**: pdf, doc, docx
- **Max size**: 5MB

## Security

### HTTPS
Always use HTTPS in production environments.

### CORS
CORS is configured to allow requests from authorized domains only.

### Input Validation
All inputs are validated and sanitized to prevent XSS and SQL injection attacks.

### Authentication
Use strong passwords and secure token storage on the client side.

## Examples

### JavaScript (Fetch API)

```javascript
// Login
const login = async (email, password) => {
    const response = await fetch('/api/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ email, password })
    });
    
    const data = await response.json();
    if (data.success) {
        localStorage.setItem('token', data.data.token);
    }
    return data;
};

// Get courses with authentication
const getCourses = async () => {
    const token = localStorage.getItem('token');
    const response = await fetch('/api/courses', {
        headers: {
            'Authorization': `Bearer ${token}`
        }
    });
    
    return await response.json();
};
```

### cURL Examples

```bash
# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"password"}'

# Get courses
curl -X GET http://localhost:8000/api/courses \
  -H "Authorization: Bearer your-token-here"

# Create course
curl -X POST http://localhost:8000/api/courses \
  -H "Authorization: Bearer your-token-here" \
  -F "name=New Course" \
  -F "description=Course description" \
  -F "price=99.99" \
  -F "level=beginner" \
  -F "category_id=1" \
  -F "image=@course-image.jpg"
```