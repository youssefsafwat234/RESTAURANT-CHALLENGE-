# Branches API Documentation

Complete guide to the Branches API endpoints for the Restaurant Management System.

## Table of Contents

- [Base Information](#base-information)
- [Authentication](#authentication)
- [Response Format](#response-format)
- [Endpoints](#endpoints)
  - [List All Branches](#1-list-all-branches)
  - [Create Branch](#2-create-branch)
  - [Get Branch by ID](#3-get-branch-by-id)
  - [Update Branch](#4-update-branch)
  - [Delete Branch](#5-delete-branch)
- [Error Responses](#error-responses)

---

## Base Information

### Base URL
```
/api/v1/dashboard/branches
```

### Content Type
All requests and responses use `application/json`.

### API Version
`v1`

---

## Authentication

Currently, the Branches API endpoints **do not require authentication** by default. However, if authentication is enabled:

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

### 1. List All Branches

Retrieve a paginated list of all branches.

**Endpoint:** `GET /api/v1/dashboard/branches`

**Query Parameters:**

| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `per_page` | integer | No | 15 | Number of items per page |

**Example Request:**
```http
GET /api/v1/dashboard/branches?per_page=20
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
        "name": "Downtown Branch",
        "address": "123 Main Street, Downtown, NY 10001",
        "phone": "+1-555-0101",
        "email": "downtown@restaurant.com",
        "manager_name": "John Smith",
        "retention_rate": 85,
        "is_active": true,
        "opening_time": "09:00",
        "closing_time": "22:00",
        "is_open": true,
        "orders": [],
        "orders_count": null,
        "total_revenue": null,
        "average_order_value": null,
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
      },
      {
        "id": 2,
        "name": "Uptown Branch",
        "address": "456 Park Avenue, Uptown, NY 10002",
        "phone": "+1-555-0102",
        "email": "uptown@restaurant.com",
        "manager_name": "Jane Doe",
        "retention_rate": 92,
        "is_active": true,
        "opening_time": "10:00",
        "closing_time": "23:00",
        "is_open": false,
        "orders": [],
        "orders_count": null,
        "total_revenue": null,
        "average_order_value": null,
        "created_at": "2024-01-15 10:35:00",
        "updated_at": "2024-01-15 10:35:00"
      }
    ],
    "pagination": {
      "total": 13,
      "per_page": 20,
      "current_page": 1,
      "last_page": 1,
      "from": 1,
      "to": 13
    }
  },
  "errors": [],
  "error": null
}
```

**Response Fields:**

| Field | Type | Description |
|-------|------|-------------|
| `id` | integer | Branch ID |
| `name` | string | Branch name |
| `address` | string | Full address of the branch |
| `phone` | string | Contact phone number |
| `email` | string | Contact email address |
| `manager_name` | string | Name of the branch manager |
| `retention_rate` | integer | Customer retention rate (0-100) |
| `is_active` | boolean | Whether the branch is currently active |
| `opening_time` | string | Opening time in HH:MM format |
| `closing_time` | string | Closing time in HH:MM format |
| `is_open` | boolean | Whether the branch is currently open (based on current time and hours) |
| `orders` | array | Array of order objects (if loaded) |
| `orders_count` | integer | Number of orders (if counted) |
| `total_revenue` | float | Total revenue (if calculated) |
| `average_order_value` | float | Average order value (if calculated) |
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

### 2. Create Branch

Create a new branch.

**Endpoint:** `POST /api/v1/dashboard/branches`

**Request Body:**

```json
{
  "name": "Downtown Branch",
  "address": "123 Main Street, Downtown, NY 10001",
  "phone": "+1-555-0101",
  "email": "downtown@restaurant.com",
  "manager_name": "John Smith",
  "retention_rate": 85,
  "is_active": true,
  "opening_time": "09:00",
  "closing_time": "22:00"
}
```

**Request Fields:**

| Field | Type | Required | Validation Rules |
|-------|------|----------|-----------------|
| `name` | string | Yes | Max 255 characters, unique |
| `address` | string | Yes | Max 500 characters |
| `phone` | string | Yes | Max 20 characters |
| `email` | string | Yes | Valid email, max 255 characters, unique |
| `manager_name` | string | Yes | Max 255 characters |
| `retention_rate` | integer | Yes | Integer between 0-100 |
| `is_active` | boolean | No | Defaults to `true` |
| `opening_time` | string | Yes | Time format HH:MM |
| `closing_time` | string | Yes | Time format HH:MM, must be after `opening_time` |

**Time Format:**
- Both `opening_time` and `closing_time` must be in `HH:MM` format (24-hour format)
- Example: `09:00`, `14:30`, `22:00`
- `closing_time` must be after `opening_time`

**Example Request:**
```http
POST /api/v1/dashboard/branches
Content-Type: application/json

{
  "name": "Downtown Branch",
  "address": "123 Main Street, Downtown, NY 10001",
  "phone": "+1-555-0101",
  "email": "downtown@restaurant.com",
  "manager_name": "John Smith",
  "retention_rate": 85,
  "is_active": true,
  "opening_time": "09:00",
  "closing_time": "22:00"
}
```

**Success Response (201 Created):**

```json
{
  "code": 201,
  "message": "Branch Created Successfully",
  "data": {
    "id": 1,
    "name": "Downtown Branch",
    "address": "123 Main Street, Downtown, NY 10001",
    "phone": "+1-555-0101",
    "email": "downtown@restaurant.com",
    "manager_name": "John Smith",
    "retention_rate": 85,
    "is_active": true,
    "opening_time": "09:00",
    "closing_time": "22:00",
    "is_open": true,
    "orders": [],
    "orders_count": null,
    "total_revenue": null,
    "average_order_value": null,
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
      "key": "name",
      "value": ["A branch with this name already exists."]
    },
    {
      "key": "email",
      "value": ["A branch with this email already exists.", "Please provide a valid email address."]
    },
    {
      "key": "retention_rate",
      "value": ["Retention rate cannot exceed 100%."]
    },
    {
      "key": "closing_time",
      "value": ["Closing time must be after opening time.", "Closing time must be in HH:MM format."]
    }
  ],
  "error": null
}
```

**Possible Responses:**

- `201 Created` - Branch created successfully
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Route not found
- `405 Method Not Allowed` - Invalid HTTP method
- `422 Unprocessable Entity` - Validation errors
- `500 Internal Server Error` - Server error

---

### 3. Get Branch by ID

Retrieve a specific branch by its ID.

**Endpoint:** `GET /api/v1/dashboard/branches/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | Branch ID |

**Example Request:**
```http
GET /api/v1/dashboard/branches/1
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "",
  "data": {
    "id": 1,
    "name": "Downtown Branch",
    "address": "123 Main Street, Downtown, NY 10001",
    "phone": "+1-555-0101",
    "email": "downtown@restaurant.com",
    "manager_name": "John Smith",
    "retention_rate": 85,
    "is_active": true,
    "opening_time": "09:00",
    "closing_time": "22:00",
    "is_open": true,
    "orders": [
      {
        "id": 1,
        "total": 150.00,
        "status": "completed",
        "created_at": "2024-01-15 10:35:00"
      }
    ],
    "orders_count": 5,
    "total_revenue": 1500.00,
    "average_order_value": 300.00,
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
  "message": "This Branch not found",
  "data": null,
  "errors": [],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - Success
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Branch not found
- `405 Method Not Allowed` - Invalid HTTP method
- `500 Internal Server Error` - Server error

---

### 4. Update Branch

Update an existing branch's information.

**Endpoint:** `PUT /api/v1/dashboard/branches/{id}` or `PATCH /api/v1/dashboard/branches/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | Branch ID |

**Request Body:**

All fields are optional (use `sometimes` validation). Only include fields you want to update.

```json
{
  "name": "Downtown Branch Updated",
  "address": "123 Main Street, Downtown, NY 10001",
  "phone": "+1-555-0101",
  "email": "downtown.updated@restaurant.com",
  "manager_name": "John Smith Updated",
  "retention_rate": 90,
  "is_active": true,
  "opening_time": "08:00",
  "closing_time": "23:00"
}
```

**Request Fields:**

| Field | Type | Required | Validation Rules |
|-------|------|----------|-----------------|
| `name` | string | No | Max 255 characters, unique (ignoring current branch) |
| `address` | string | No | Max 500 characters (if provided) |
| `phone` | string | No | Max 20 characters (if provided) |
| `email` | string | No | Valid email, max 255 characters, unique (ignoring current branch) |
| `manager_name` | string | No | Max 255 characters (if provided) |
| `retention_rate` | integer | No | Integer between 0-100 (if provided) |
| `is_active` | boolean | No | Boolean value |
| `opening_time` | string | No | Time format HH:MM (if provided) |
| `closing_time` | string | No | Time format HH:MM, must be after `opening_time` (if provided) |

**Example Request:**
```http
PUT /api/v1/dashboard/branches/1
Content-Type: application/json

{
  "name": "Downtown Branch Updated",
  "retention_rate": 90,
  "is_active": true
}
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "Branch Updated Successfully",
  "data": {
    "id": 1,
    "name": "Downtown Branch Updated",
    "address": "123 Main Street, Downtown, NY 10001",
    "phone": "+1-555-0101",
    "email": "downtown@restaurant.com",
    "manager_name": "John Smith",
    "retention_rate": 90,
    "is_active": true,
    "opening_time": "09:00",
    "closing_time": "22:00",
    "is_open": true,
    "orders": [],
    "orders_count": null,
    "total_revenue": null,
    "average_order_value": null,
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
  "message": "This Branch not found",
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
      "value": ["A branch with this email already exists."]
    },
    {
      "key": "closing_time",
      "value": ["Closing time must be after opening time."]
    }
  ],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - Branch updated successfully
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Branch not found
- `405 Method Not Allowed` - Invalid HTTP method
- `422 Unprocessable Entity` - Validation errors
- `500 Internal Server Error` - Server error

---

### 5. Delete Branch

Delete a branch from the system.

**Endpoint:** `DELETE /api/v1/dashboard/branches/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | Branch ID |

**Important Notes:**
- A branch **cannot be deleted** if it has existing orders
- If a branch has orders, you must either delete the orders first or deactivate the branch instead

**Example Request:**
```http
DELETE /api/v1/dashboard/branches/1
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "Branch Deleted Successfully",
  "data": null,
  "errors": [],
  "error": null
}
```

**Not Found Response (404 Not Found):**

```json
{
  "code": 404,
  "message": "This Branch not found",
  "data": null,
  "errors": [],
  "error": null
}
```

**Error Response (400 Bad Request) - If branch has orders:**

```json
{
  "code": 400,
  "message": "Cannot delete branch with existing orders",
  "data": null,
  "errors": [],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - Branch deleted successfully
- `400 Bad Request` - Branch has existing orders and cannot be deleted
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Branch not found
- `405 Method Not Allowed` - Invalid HTTP method
- `500 Internal Server Error` - Server error

---

## Error Responses

### Common Error Status Codes

| Status Code | Description | When It Occurs |
|-------------|-------------|----------------|
| `200` | OK | Successful request |
| `201` | Created | Resource created successfully |
| `400` | Bad Request | Cannot delete branch with orders |
| `401` | Unauthorized | Authentication required but not provided |
| `403` | Forbidden | Access denied (insufficient permissions) |
| `404` | Not Found | Resource not found |
| `405` | Method Not Allowed | Invalid HTTP method for endpoint |
| `422` | Unprocessable Entity | Validation errors |
| `500` | Internal Server Error | Server-side error |

### Error Response Examples

#### 400 Bad Request
```json
{
  "code": 400,
  "message": "Cannot delete branch with existing orders",
  "data": null,
  "errors": [],
  "error": null
}
```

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
  "message": "This Branch not found",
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
      "value": ["Branch name is required.", "A branch with this name already exists."]
    },
    {
      "key": "email",
      "value": ["Branch email is required.", "Please provide a valid email address.", "A branch with this email already exists."]
    },
    {
      "key": "retention_rate",
      "value": ["Retention rate is required.", "Retention rate cannot exceed 100%."]
    },
    {
      "key": "closing_time",
      "value": ["Closing time must be after opening time."]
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

