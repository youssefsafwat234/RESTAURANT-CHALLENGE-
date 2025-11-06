# Admins API Documentation

Complete guide to the Admins API endpoints for the Restaurant Management System.

## Table of Contents

- [Base Information](#base-information)
- [Authentication](#authentication)
- [Response Format](#response-format)
- [Endpoints](#endpoints)
  - [List All Admins](#1-list-all-admins)
  - [Create Admin](#2-create-admin)
  - [Get Admin by ID](#3-get-admin-by-id)
  - [Update Admin](#4-update-admin)
  - [Delete Admin](#5-delete-admin)
- [Error Responses](#error-responses)

---

## Base Information

### Base URL
```
/api/v1/dashboard/admins
```

### Content Type
All requests and responses use `application/json`.

### API Version
`v1`

---

## Authentication

Currently, the Admins API endpoints **do not require authentication** by default. However, if authentication is enabled:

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

### 1. List All Admins

Retrieve a paginated list of all admins.

**Endpoint:** `GET /api/v1/dashboard/admins`

**Query Parameters:**

| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `per_page` | integer | No | 15 | Number of items per page |

**Example Request:**
```http
GET /api/v1/dashboard/admins?per_page=20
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
        "name": "Super Admin",
        "email": "admin@restaurant.com",
        "is_active": true,
        "email_verified_at": "2024-01-15 10:30:00",
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
      },
      {
        "id": 2,
        "name": "Manager",
        "email": "manager@restaurant.com",
        "is_active": true,
        "email_verified_at": "2024-01-15 10:35:00",
        "created_at": "2024-01-15 10:35:00",
        "updated_at": "2024-01-15 10:35:00"
      }
    ],
    "pagination": {
      "total": 12,
      "per_page": 20,
      "current_page": 1,
      "last_page": 1,
      "from": 1,
      "to": 12
    }
  },
  "errors": [],
  "error": null
}
```

**Response Fields:**

| Field | Type | Description |
|-------|------|-------------|
| `id` | integer | Admin ID |
| `name` | string | Admin's full name |
| `email` | string | Admin's email address |
| `is_active` | boolean | Whether the admin account is active |
| `email_verified_at` | string/null | Creation timestamp (Y-m-d H:i:s) when email was verified |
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

### 2. Create Admin

Create a new admin account.

**Endpoint:** `POST /api/v1/dashboard/admins`

**Request Body:**

```json
{
  "name": "John Admin",
  "email": "john.admin@restaurant.com",
  "password": "SecurePass123!",
  "password_confirmation": "SecurePass123!",
  "is_active": true,
  "email_verified_at": "2024-01-15 10:30:00"
}
```

**Request Fields:**

| Field | Type | Required | Validation Rules |
|-------|------|----------|-----------------|
| `name` | string | Yes | Max 255 characters |
| `email` | string | Yes | Valid email, max 255 characters, unique |
| `password` | string | Yes | Min 8 characters, must match `password_confirmation` |
| `password_confirmation` | string | Yes | Must match `password` |
| `is_active` | boolean | No | Defaults to `true` |
| `email_verified_at` | string | No | Valid date format |

**Password Requirements:**
- Minimum 8 characters
- Must be confirmed with `password_confirmation` field

**Example Request:**
```http
POST /api/v1/dashboard/admins
Content-Type: application/json

{
  "name": "John Admin",
  "email": "john.admin@restaurant.com",
  "password": "SecurePass123!",
  "password_confirmation": "SecurePass123!",
  "is_active": true
}
```

**Success Response (201 Created):**

```json
{
  "code": 201,
  "message": "Admin Created Successfully",
  "data": {
    "id": 3,
    "name": "John Admin",
    "email": "john.admin@restaurant.com",
    "is_active": true,
    "email_verified_at": null,
        "created_at": "2024-01-15 11:00:00",
        "updated_at": "2024-01-15 11:00:00"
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
      "value": ["email_already_exists"]
    },
    {
      "key": "password",
      "value": ["password_minimum_eight", "password_confirmation_mismatch"]
    },
    {
      "key": "name",
      "value": ["name_required"]
    }
  ],
  "error": null
}
```

**Possible Responses:**

- `201 Created` - Admin created successfully
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Route not found
- `405 Method Not Allowed` - Invalid HTTP method
- `422 Unprocessable Entity` - Validation errors
- `500 Internal Server Error` - Server error

---

### 3. Get Admin by ID

Retrieve a specific admin by their ID.

**Endpoint:** `GET /api/v1/dashboard/admins/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | Admin ID |

**Example Request:**
```http
GET /api/v1/dashboard/admins/1
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "",
  "data": {
    "id": 1,
    "name": "Super Admin",
    "email": "admin@restaurant.com",
    "is_active": true,
        "email_verified_at": "2024-01-15 10:30:00",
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
  "message": "This Admin not found",
  "data": null,
  "errors": [],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - Success
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Admin not found
- `405 Method Not Allowed` - Invalid HTTP method
- `500 Internal Server Error` - Server error

---

### 4. Update Admin

Update an existing admin's information.

**Endpoint:** `PUT /api/v1/dashboard/admins/{id}` or `PATCH /api/v1/dashboard/admins/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | Admin ID |

**Request Body:**

All fields are optional (use `sometimes` validation). Only include fields you want to update.

```json
{
  "name": "John Updated",
  "email": "john.updated@restaurant.com",
  "password": "NewSecurePass123!",
  "password_confirmation": "NewSecurePass123!",
  "is_active": false,
  "email_verified_at": "2024-01-15 12:00:00"
}
```

**Request Fields:**

| Field | Type | Required | Validation Rules |
|-------|------|----------|-----------------|
| `name` | string | No | Max 255 characters (if provided) |
| `email` | string | No | Valid email, max 255 characters, unique (ignoring current admin) |
| `password` | string | No | Min 8 characters (if provided) |
| `password_confirmation` | string | No | Must match `password` (if password provided) |
| `is_active` | boolean | No | Boolean value |
| `email_verified_at` | string | No | Valid date format |

**Example Request:**
```http
PUT /api/v1/dashboard/admins/1
Content-Type: application/json

{
  "name": "John Updated",
  "email": "john.updated@restaurant.com",
  "is_active": true
}
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "Admin Updated Successfully",
  "data": {
    "id": 1,
    "name": "John Updated",
    "email": "john.updated@restaurant.com",
    "is_active": true,
    "email_verified_at": "2024-01-15T10:30:00.000000Z",
    "created_at": "2024-01-15T10:30:00.000000Z",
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
  "message": "This Admin not found",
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
      "value": ["email_already_exists"]
    },
    {
      "key": "password",
      "value": ["password_minimum_eight"]
    }
  ],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - Admin updated successfully
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Admin not found
- `405 Method Not Allowed` - Invalid HTTP method
- `422 Unprocessable Entity` - Validation errors
- `500 Internal Server Error` - Server error

---

### 5. Delete Admin

Delete an admin from the system.

**Endpoint:** `DELETE /api/v1/dashboard/admins/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | Admin ID |

**Example Request:**
```http
DELETE /api/v1/dashboard/admins/1
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "Admin Deleted Successfully",
  "data": null,
  "errors": [],
  "error": null
}
```

**Not Found Response (404 Not Found):**

```json
{
  "code": 404,
  "message": "This Admin not found",
  "data": null,
  "errors": [],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - Admin deleted successfully
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Admin not found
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
  "message": "This Admin not found",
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
      "value": ["name_required"]
    },
    {
      "key": "email",
      "value": ["email_required", "valid_email_required", "email_already_exists"]
    },
    {
      "key": "password",
      "value": ["password_required", "password_minimum_eight", "password_confirmation_mismatch"]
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

## Notes

1. **Base URL**: Replace `http://localhost` with your actual API base URL (e.g., `https://api.example.com`).

2. **Authentication**: If authentication is enabled, ensure you include the Bearer token in the `Authorization` header for protected endpoints.

3. **Pagination**: The `per_page` parameter controls the number of items per page. Default is 15, maximum depends on server configuration.

4. **Password Requirements**: When creating or updating passwords, ensure they meet all requirements:
   - Minimum 8 characters
   - Must be confirmed with `password_confirmation` field

5. **Email Uniqueness**: Email addresses must be unique across all admins.

6. **Timestamps**: All timestamps are returned in `Y-m-d H:i:s` format (e.g., `2024-01-15 10:30:00`).

7. **Active Status**: The `is_active` field determines whether an admin can access the Filament admin panel and perform administrative actions.

8. **Email Verification**: The `email_verified_at` field can be set to mark an admin's email as verified. Set to `null` for unverified accounts.

9. **Error Handling**: Always check the `code` field in the response to determine success or failure. Check `errors` array for validation details.

---

## Support

For issues or questions:
- Check the main [README.md](../README.md) for general setup
- Review validation rules in the request classes
- Check server logs for detailed error information

---

**Last Updated**: 2024-01-15

