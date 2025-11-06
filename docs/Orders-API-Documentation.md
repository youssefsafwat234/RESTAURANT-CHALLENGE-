# Orders API Documentation

Complete guide to the Orders API endpoints for the Restaurant Management System.

## Table of Contents

- [Base Information](#base-information)
- [Authentication](#authentication)
- [Response Format](#response-format)
- [Endpoints](#endpoints)
  - [List All Orders](#1-list-all-orders)
  - [Create Order](#2-create-order)
  - [Get Order by ID](#3-get-order-by-id)
  - [Update Order](#4-update-order)
  - [Delete Order](#5-delete-order)
- [Error Responses](#error-responses)

---

## Base Information

### Base URL
```
/api/v1/dashboard/orders
```

### Content Type
All requests and responses use `application/json`.

### API Version
`v1`

---

## Authentication

Currently, the Orders API endpoints **do not require authentication** by default. However, if authentication is enabled:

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

### 1. List All Orders

Retrieve a paginated list of all orders.

**Endpoint:** `GET /api/v1/dashboard/orders`

**Query Parameters:**

| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `per_page` | integer | No | 15 | Number of items per page |

**Example Request:**
```http
GET /api/v1/dashboard/orders?per_page=20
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
        "name": "ORD-123456",
        "customer_name": "John Doe",
        "customer_email": "john.doe@example.com",
        "customer_phone": "+1-555-0101",
        "status": "pending",
        "status_label": "Pending",
        "total_amount": 45.50,
        "tax_amount": 4.55,
        "discount_amount": 0.00,
        "notes": "Please deliver to front door",
        "branch_id": 1,
        "user_id": 1,
        "branch": null,
        "items": [],
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
      },
      {
        "id": 2,
        "name": "ORD-123457",
        "customer_name": "Jane Smith",
        "customer_email": "jane.smith@example.com",
        "customer_phone": "+1-555-0102",
        "status": "confirmed",
        "status_label": "Confirmed",
        "total_amount": 32.00,
        "tax_amount": 3.20,
        "discount_amount": 5.00,
        "notes": null,
        "branch_id": 2,
        "user_id": 2,
        "branch": null,
        "items": [],
        "created_at": "2024-01-15 11:00:00",
        "updated_at": "2024-01-15 11:05:00"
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
| `id` | integer | Order ID |
| `name` | string | Order name/identifier |
| `customer_name` | string | Customer's full name |
| `customer_email` | string/null | Customer's email address |
| `customer_phone` | string/null | Customer's phone number |
| `status` | string | Order status: `pending`, `confirmed`, `preparing`, `ready`, `delivered`, `cancelled` |
| `status_label` | string | Human-readable status label |
| `total_amount` | decimal | Total order amount |
| `tax_amount` | decimal | Tax amount |
| `discount_amount` | decimal | Discount amount |
| `notes` | string/null | Order notes |
| `branch_id` | integer | Branch ID |
| `user_id` | integer/null | User ID (if linked to a user) |
| `branch` | object/null | Branch object (if loaded) |
| `items` | array | Array of order item objects (if loaded) |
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

### 2. Create Order

Create a new order with items.

**Endpoint:** `POST /api/v1/dashboard/orders`

**Request Body:**

```json
{
  "name": "ORD-123456",
  "branch_id": 1,
  "user_id": 1,
  "customer_name": "John Doe",
  "customer_email": "john.doe@example.com",
  "customer_phone": "+1-555-0101",
  "status": "pending",
  "notes": "Please deliver to front door",
  "items": [
    {
      "product_id": 1,
      "quantity": 2
    },
    {
      "product_id": 3,
      "quantity": 1
    }
  ]
}
```

**Request Fields:**

| Field | Type | Required | Validation Rules |
|-------|------|----------|-----------------|
| `name` | string | Yes | Max 255 characters |
| `branch_id` | integer | Yes | Must exist in branches table |
| `user_id` | integer | No | Must exist in users table |
| `customer_name` | string | Yes | Max 255 characters |
| `customer_email` | string | No | Valid email, max 255 characters |
| `customer_phone` | string | No | Max 20 characters |
| `status` | string | No | Must be one of: `pending`, `confirmed`, `preparing`, `ready`, `delivered`, `cancelled` (defaults to `pending`) |
| `notes` | string | No | Max 1000 characters |
| `items` | array | Yes | Array with at least 1 item |
| `items.*.product_id` | integer | Yes | Must exist in products table |
| `items.*.quantity` | integer | Yes | Integer between 1-100 |

**Order Status Values:**
- `pending` - Order is pending confirmation
- `confirmed` - Order has been confirmed
- `preparing` - Order is being prepared
- `ready` - Order is ready for pickup/delivery
- `delivered` - Order has been delivered
- `cancelled` - Order has been cancelled

**Example Request:**
```http
POST /api/v1/dashboard/orders
Content-Type: application/json

{
  "name": "ORD-123456",
  "branch_id": 1,
  "customer_name": "John Doe",
  "customer_email": "john.doe@example.com",
  "customer_phone": "+1-555-0101",
  "notes": "Please deliver to front door",
  "items": [
    {
      "product_id": 1,
      "quantity": 2
    },
    {
      "product_id": 3,
      "quantity": 1
    }
  ]
}
```

**Success Response (201 Created):**

```json
{
  "code": 201,
  "message": "Order Created Successfully",
  "data": {
    "id": 1,
    "name": "ORD-123456",
    "customer_name": "John Doe",
    "customer_email": "john.doe@example.com",
    "customer_phone": "+1-555-0101",
    "status": "pending",
    "status_label": "Pending",
    "total_amount": 45.50,
    "tax_amount": 4.55,
    "discount_amount": 0.00,
    "notes": "Please deliver to front door",
    "branch_id": 1,
    "user_id": null,
    "branch": null,
    "items": [
      {
        "id": 1,
        "quantity": 2,
        "price": 15.99,
        "subtotal": 31.98,
        "product": null,
        "created_at": "2024-01-15 11:00:00",
        "updated_at": "2024-01-15 11:00:00"
      },
      {
        "id": 2,
        "quantity": 1,
        "price": 12.50,
        "subtotal": 12.50,
        "product": null,
        "created_at": "2024-01-15 11:00:00",
        "updated_at": "2024-01-15 11:00:00"
      }
    ],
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
      "key": "branch_id",
      "value": ["branch_does_not_exist"]
    },
    {
      "key": "items",
      "value": ["at_least_one_item_required"]
    },
    {
      "key": "items.*.product_id",
      "value": ["product_does_not_exist"]
    },
    {
      "key": "items.*.quantity",
      "value": ["quantity_minimum_one", "quantity_maximum_hundred"]
    }
  ],
  "error": null
}
```

**Possible Responses:**

- `201 Created` - Order created successfully
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Route not found
- `405 Method Not Allowed` - Invalid HTTP method
- `422 Unprocessable Entity` - Validation errors
- `500 Internal Server Error` - Server error

---

### 3. Get Order by ID

Retrieve a specific order by its ID.

**Endpoint:** `GET /api/v1/dashboard/orders/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | Order ID |

**Example Request:**
```http
GET /api/v1/dashboard/orders/1
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "",
  "data": {
    "id": 1,
    "name": "ORD-123456",
    "customer_name": "John Doe",
    "customer_email": "john.doe@example.com",
    "customer_phone": "+1-555-0101",
    "status": "pending",
    "status_label": "Pending",
    "total_amount": 45.50,
    "tax_amount": 4.55,
    "discount_amount": 0.00,
    "notes": "Please deliver to front door",
    "branch_id": 1,
    "user_id": 1,
    "branch": {
      "id": 1,
      "name": "Downtown Branch",
      "address": "123 Main Street",
      "phone": "+1-555-0101",
      "email": "downtown@restaurant.com"
    },
    "items": [
      {
        "id": 1,
        "quantity": 2,
        "price": 15.99,
        "subtotal": 31.98,
        "product": {
          "id": 1,
          "name": "Classic Beef Burger",
          "price": 15.99
        },
        "created_at": "2024-01-15 11:00:00",
        "updated_at": "2024-01-15 11:00:00"
      },
      {
        "id": 2,
        "quantity": 1,
        "price": 12.50,
        "subtotal": 12.50,
        "product": {
          "id": 3,
          "name": "Margherita Pizza",
          "price": 12.50
        },
        "created_at": "2024-01-15 11:00:00",
        "updated_at": "2024-01-15 11:00:00"
      }
    ],
    "created_at": "2024-01-15 11:00:00",
    "updated_at": "2024-01-15 11:00:00"
  },
  "errors": [],
  "error": null
}
```

**Not Found Response (404 Not Found):**

```json
{
  "code": 404,
  "message": "This Order not found",
  "data": null,
  "errors": [],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - Success
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Order not found
- `405 Method Not Allowed` - Invalid HTTP method
- `500 Internal Server Error` - Server error

---

### 4. Update Order

Update an existing order's information.

**Endpoint:** `PUT /api/v1/dashboard/orders/{id}` or `PATCH /api/v1/dashboard/orders/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | Order ID |

**Request Body:**

All fields are optional (use `sometimes` validation). Only include fields you want to update.

```json
{
  "customer_name": "John Updated",
  "customer_email": "john.updated@example.com",
  "status": "confirmed",
  "notes": "Updated notes"
}
```

**Request Fields:**

| Field | Type | Required | Validation Rules |
|-------|------|----------|-----------------|
| `name` | string | No | Max 255 characters (if provided) |
| `branch_id` | integer | No | Must exist in branches table (if provided) |
| `user_id` | integer | No | Must exist in users table (if provided) |
| `customer_name` | string | No | Max 255 characters (if provided) |
| `customer_email` | string | No | Valid email, max 255 characters (if provided) |
| `customer_phone` | string | No | Max 20 characters (if provided) |
| `status` | string | No | Must be one of the valid order statuses (if provided) |
| `notes` | string | No | Max 1000 characters (if provided) |

**Note:** Order items cannot be updated through this endpoint. To modify items, you may need to delete and recreate the order, or use a separate endpoint if available.

**Example Request:**
```http
PUT /api/v1/dashboard/orders/1
Content-Type: application/json

{
  "status": "confirmed",
  "notes": "Order confirmed and being prepared"
}
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "Order Updated Successfully",
  "data": {
    "id": 1,
    "name": "ORD-123456",
    "customer_name": "John Doe",
    "customer_email": "john.doe@example.com",
    "customer_phone": "+1-555-0101",
    "status": "confirmed",
    "status_label": "Confirmed",
    "total_amount": 45.50,
    "tax_amount": 4.55,
    "discount_amount": 0.00,
    "notes": "Order confirmed and being prepared",
    "branch_id": 1,
    "user_id": 1,
    "branch": null,
    "items": [],
    "created_at": "2024-01-15 11:00:00",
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
  "message": "This Order not found",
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
      "key": "branch_id",
      "value": ["Selected branch does not exist."]
    },
    {
      "key": "status",
      "value": ["Invalid order status selected."]
    }
  ],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - Order updated successfully
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Order not found
- `405 Method Not Allowed` - Invalid HTTP method
- `422 Unprocessable Entity` - Validation errors
- `500 Internal Server Error` - Server error

---

### 5. Delete Order

Delete an order from the system.

**Endpoint:** `DELETE /api/v1/dashboard/orders/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | Order ID |

**Example Request:**
```http
DELETE /api/v1/dashboard/orders/1
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "Order Deleted Successfully",
  "data": null,
  "errors": [],
  "error": null
}
```

**Not Found Response (404 Not Found):**

```json
{
  "code": 404,
  "message": "This Order not found",
  "data": null,
  "errors": [],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - Order deleted successfully
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Order not found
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
  "message": "This Order not found",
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
      "value": ["order_name_required"]
    },
    {
      "key": "branch_id",
      "value": ["branch_selection_required", "branch_does_not_exist"]
    },
    {
      "key": "customer_name",
      "value": ["customer_name_required"]
    },
    {
      "key": "items",
      "value": ["at_least_one_item_required"]
    },
    {
      "key": "items.*.product_id",
      "value": ["product_selection_required", "product_does_not_exist"]
    },
    {
      "key": "items.*.quantity",
      "value": ["quantity_required", "quantity_minimum_one", "quantity_maximum_hundred"]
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

