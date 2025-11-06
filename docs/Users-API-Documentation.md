# Users API Documentation

Complete guide to the Users API endpoints for the Restaurant Management System.

## Table of Contents

- [Base Information](#base-information)
- [Authentication](#authentication)
- [Response Format](#response-format)
- [Endpoints](#endpoints)
  - [List All Users](#1-list-all-users)
  - [Create User](#2-create-user)
  - [Get User by ID](#3-get-user-by-id)
  - [Update User](#4-update-user)
  - [Delete User](#5-delete-user)
- [Error Responses](#error-responses)

---

## Base Information

### Base URL
```
/api/v1/dashboard/users
```

### Content Type
All requests and responses use `application/json`.

### API Version
`v1`

---

## Authentication

Currently, the Users API endpoints **do not require authentication** by default. However, if authentication is enabled:

- **Method**: Bearer Token (Laravel Sanctum)
- **Header**: `Authorization: Bearer {token}`
- **Example**: `Authorization: Bearer 1|abcdef123456...`

### Getting an Authentication Token

If authentication is required, you'll need to authenticate first (endpoint not included in this documentation).

---

## Response Format

All API responses follow a consistent JSON structure:

```json
{
  "code": 200,
  "message": "Success message or empty string",
  "data": { },
  "errors": [],
  "error": null
}
```

### Response Fields

| Field | Type | Description |
|-------|------|-------------|
| `code` | integer | HTTP status code |
| `message` | string | Human-readable message |
| `data` | object/array/null | Response payload |
| `errors` | array | Array of validation or error objects |
| `error` | string/null | System error message (if any) |

### Error Format

Errors are returned as an array of objects:
```json
{
  "errors": [
    {
      "key": "field_name",
      "value": "Error message"
    }
  ]
}
```

---

## Endpoints

### 1. List All Users

Retrieve a paginated list of all users.

**Endpoint:** `GET /api/v1/dashboard/users`

**Query Parameters:**

| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `per_page` | integer | No | 15 | Number of items per page |

**Example Request:**
```http
GET /api/v1/dashboard/users?per_page=20
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "",
  "data": {
    "items": [
      {
        "id": 1,
        "name": "John Doe",
        "email": "john.doe@example.com",
        "orders_count": 5,
        "orders": [],
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
      },
      {
        "id": 2,
        "name": "Jane Smith",
        "email": "jane.smith@example.com",
        "orders_count": 3,
        "orders": [],
        "created_at": "2024-01-16 14:20:00",
        "updated_at": "2024-01-16 14:20:00"
      }
    ],
    "pagination": {
      "total": 50,
      "per_page": 20,
      "current_page": 1,
      "last_page": 3,
      "from": 1,
      "to": 20
    }
  },
  "errors": [],
  "error": null
}
```

**Response Fields:**

| Field | Type | Description |
|-------|------|-------------|
| `id` | integer | User ID |
| `name` | string | User's full name |
| `email` | string | User's email address |
| `orders_count` | integer | Number of orders (if counted) |
| `orders` | array | Array of order objects (if loaded) |
| `created_at` | string | Creation timestamp (Y-m-d H:i:s) |
| `updated_at` | string | Last update timestamp (Y-m-d H:i:s) |

**Possible Responses:**

- `200 OK` - Success
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Route not found
- `405 Method Not Allowed` - Invalid HTTP method
- `500 Internal Server Error` - Server error

---

### 2. Create User

Create a new user account.

**Endpoint:** `POST /api/v1/dashboard/users`

**Request Body:**

```json
{
  "name": "John Doe",
  "email": "john.doe@example.com",
  "password": "SecurePass123!",
  "password_confirmation": "SecurePass123!"
}
```

**Request Fields:**

| Field | Type | Required | Validation Rules |
|-------|------|----------|-----------------|
| `name` | string | Yes | Max 255 characters |
| `email` | string | Yes | Valid email, max 255 characters, unique |
| `password` | string | Yes | Min 8 characters, mixed case, letters, numbers, symbols |
| `password_confirmation` | string | Yes | Must match `password` |

**Password Requirements:**
- Minimum 8 characters
- At least one uppercase letter
- At least one lowercase letter
- At least one number
- At least one symbol

**Example Request:**
```http
POST /api/v1/dashboard/users
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john.doe@example.com",
  "password": "SecurePass123!",
  "password_confirmation": "SecurePass123!"
}
```

**Success Response (201 Created):**

```json
{
  "code": 201,
  "message": "User Created Successfully",
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john.doe@example.com",
    "orders_count": null,
    "orders": [],
    "created_at": "2024-01-15 10:30:00",
    "updated_at": "2024-01-15 10:30:00"
  },
  "errors": [],
  "error": null
}
```

**Validation Error Response (422 Unprocessable Entity):**

```json
{
  "code": 422,
  "message": "missing_data",
  "data": null,
  "errors": [
    {
      "key": "email",
      "value": ["The email has already been taken."]
    },
    {
      "key": "password",
      "value": ["The password must be at least 8 characters."]
    }
  ],
  "error": null
}
```

**Possible Responses:**

- `201 Created` - User created successfully
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Route not found
- `405 Method Not Allowed` - Invalid HTTP method
- `422 Unprocessable Entity` - Validation errors
- `500 Internal Server Error` - Server error

---

### 3. Get User by ID

Retrieve a specific user by their ID.

**Endpoint:** `GET /api/v1/dashboard/users/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | User ID |

**Example Request:**
```http
GET /api/v1/dashboard/users/1
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "",
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john.doe@example.com",
    "orders_count": 5,
    "orders": [
      {
        "id": 1,
        "total": 150.00,
        "status": "completed",
        "created_at": "2024-01-15 10:35:00"
      }
    ],
    "created_at": "2024-01-15 10:30:00",
    "updated_at": "2024-01-15 10:30:00"
  },
  "errors": [],
  "error": null
}
```

**Not Found Response (404 Not Found):**

```json
{
  "code": 404,
  "message": "This User not found",
  "data": null,
  "errors": [],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - Success
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - User not found
- `405 Method Not Allowed` - Invalid HTTP method
- `500 Internal Server Error` - Server error

---

### 4. Update User

Update an existing user's information.

**Endpoint:** `PUT /api/v1/dashboard/users/{id}` or `PATCH /api/v1/dashboard/users/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | User ID |

**Request Body:**

All fields are optional (use `sometimes` validation). Only include fields you want to update.

```json
{
  "name": "John Updated",
  "email": "john.updated@example.com",
  "password": "NewSecurePass123!",
  "password_confirmation": "NewSecurePass123!"
}
```

**Request Fields:**

| Field | Type | Required | Validation Rules |
|-------|------|----------|-----------------|
| `name` | string | No | Max 255 characters (if provided) |
| `email` | string | No | Valid email, max 255 characters, unique (ignoring current user) |
| `password` | string | No | Min 8 characters (if provided) |
| `password_confirmation` | string | No | Must match `password` (if password provided) |

**Example Request:**
```http
PUT /api/v1/dashboard/users/1
Content-Type: application/json

{
  "name": "John Updated",
  "email": "john.updated@example.com"
}
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "user_updated_successfully",
  "data": {
    "id": 1,
    "name": "John Updated",
    "email": "john.updated@example.com",
    "orders_count": null,
    "orders": [],
    "created_at": "2024-01-15 10:30:00",
    "updated_at": "2024-01-15 11:45:00"
  },
  "errors": [],
  "error": null
}
```

**Not Found Response (404 Not Found):**

```json
{
  "code": 404,
  "message": "This User not found",
  "data": null,
  "errors": [],
  "error": null
}
```

**Validation Error Response (422 Unprocessable Entity):**

```json
{
  "code": 422,
  "message": "missing_data",
  "data": null,
  "errors": [
    {
      "key": "email",
      "value": ["The email has already been taken."]
    }
  ],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - User updated successfully
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - User not found
- `405 Method Not Allowed` - Invalid HTTP method
- `422 Unprocessable Entity` - Validation errors
- `500 Internal Server Error` - Server error

---

### 5. Delete User

Delete a user from the system.

**Endpoint:** `DELETE /api/v1/dashboard/users/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | User ID |

**Example Request:**
```http
DELETE /api/v1/dashboard/users/1
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "User Deleted Successfully",
  "data": null,
  "errors": [],
  "error": null
}
```

**Not Found Response (404 Not Found):**

```json
{
  "code": 404,
  "message": "This User not found",
  "data": null,
  "errors": [],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - User deleted successfully
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - User not found
- `405 Method Not Allowed` - Invalid HTTP method
- `500 Internal Server Error` - Server error

---

## Error Responses

### Common Error Status Codes

| Status Code | Description | When It Occurs |
|-------------|-------------|----------------|
| `200` | OK | Successful request |
| `201` | Created | Resource created successfully |
| `401` | Unauthorized | Authentication required but not provided |
| `403` | Forbidden | Access denied (insufficient permissions) |
| `404` | Not Found | Resource not found |
| `405` | Method Not Allowed | Invalid HTTP method for endpoint |
| `422` | Unprocessable Entity | Validation errors |
| `500` | Internal Server Error | Server-side error |

### Error Response Examples

#### 401 Unauthorized
```json
{
  "code": 401,
  "message": "unauthenticated",
  "data": null,
  "errors": [],
  "error": null
}
```

#### 403 Forbidden
```json
{
  "code": 403,
  "message": "this_action_is_unauthorized",
  "data": null,
  "errors": [],
  "error": null
}
```

#### 404 Not Found
```json
{
  "code": 404,
  "message": "This User not found",
  "data": null,
  "errors": [],
  "error": null
}
```

#### 405 Method Not Allowed
```json
{
  "code": 405,
  "message": "not_allowed_method",
  "data": null,
  "errors": [
    {
      "key": "method",
      "value": "This Method Not Allowed Here"
    }
  ],
  "error": null
}
```

#### 422 Validation Error
```json
{
  "code": 422,
  "message": "missing_data",
  "data": null,
  "errors": [
    {
      "key": "name",
      "value": ["The name field is required."]
    },
    {
      "key": "email",
      "value": ["The email must be a valid email address.", "The email has already been taken."]
    },
    {
      "key": "password",
      "value": ["The password must be at least 8 characters.", "The password must contain at least one uppercase and one lowercase letter."]
    }
  ],
  "error": null
}
```

#### 500 Internal Server Error
```json
{
  "code": 500,
  "message": "server_error",
  "data": null,
  "errors": [],
  "error": "Detailed error message (if debug mode enabled)"
}
```

---

## Support

For issues or questions:
- Check the main [README.md](../README.md) for general setup
- Review validation rules in the request classes
- Check server logs for detailed error information

---

**Last Updated**: 2024-01-15

