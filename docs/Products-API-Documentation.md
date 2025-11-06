# Products API Documentation

Complete guide to the Products API endpoints for the Restaurant Management System.

## Table of Contents

- [Base Information](#base-information)
- [Authentication](#authentication)
- [Response Format](#response-format)
- [Endpoints](#endpoints)
  - [List All Products](#1-list-all-products)
  - [Create Product](#2-create-product)
  - [Get Product by ID](#3-get-product-by-id)
  - [Update Product](#4-update-product)
  - [Delete Product](#5-delete-product)
- [Error Responses](#error-responses)

---

## Base Information

### Base URL
```
/api/v1/dashboard/products
```

### Content Type
All requests and responses use `application/json`.

### API Version
`v1`

---

## Authentication

Currently, the Products API endpoints **do not require authentication** by default. However, if authentication is enabled:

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

### 1. List All Products

Retrieve a paginated list of all products.

**Endpoint:** `GET /api/v1/dashboard/products`

**Query Parameters:**

| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `per_page` | integer | No | 15 | Number of items per page |

**Example Request:**
```http
GET /api/v1/dashboard/products?per_page=20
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
        "name": "Classic Beef Burger",
        "description": "Juicy beef patty with fresh vegetables and special sauce",
        "price": 15.99,
        "cost_price": 8.50,
        "available": 50,
        "category": "burgers",
        "category_id": 1,
        "image_url": "https://example.com/images/burger.jpg",
        "is_active": true,
        "preparation_time": 15,
        "profit_margin": 46.84,
        "stock_status": "in_stock",
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
      },
      {
        "id": 2,
        "name": "Margherita Pizza",
        "description": "Fresh mozzarella, tomato sauce, and basil",
        "price": 12.50,
        "cost_price": 5.00,
        "available": 30,
        "category": "pizzas",
        "category_id": 2,
        "image_url": null,
        "is_active": true,
        "preparation_time": 20,
        "profit_margin": 60.00,
        "stock_status": "in_stock",
        "created_at": "2024-01-15 10:35:00",
        "updated_at": "2024-01-15 10:35:00"
      }
    ],
    "pagination": {
      "total": 100,
      "per_page": 20,
      "current_page": 1,
      "last_page": 5,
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
| `id` | integer | Product ID |
| `name` | string | Product name |
| `description` | string/null | Product description |
| `price` | decimal | Selling price |
| `cost_price` | decimal/null | Cost price (for profit calculation) |
| `available` | integer | Available quantity in stock |
| `category` | string | Product category name |
| `category_id` | integer/null | Category ID (if linked to category model) |
| `image_url` | string/null | Product image URL |
| `is_active` | boolean | Whether the product is active |
| `preparation_time` | integer/null | Preparation time in minutes |
| `profit_margin` | float/null | Profit margin percentage (calculated) |
| `stock_status` | string | Stock status: `in_stock`, `low_stock`, `out_of_stock` |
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

### 2. Create Product

Create a new product.

**Endpoint:** `POST /api/v1/dashboard/products`

**Request Body:**

```json
{
  "name": "Classic Beef Burger",
  "description": "Juicy beef patty with fresh vegetables and special sauce",
  "price": 15.99,
  "cost_price": 8.50,
  "available": 50,
  "category_id": 1,
  "category": "burgers",
  "image_url": "https://example.com/images/burger.jpg",
  "is_active": true,
  "preparation_time": 15
}
```

**Request Fields:**

| Field | Type | Required | Validation Rules |
|-------|------|----------|-----------------|
| `name` | string | Yes | Max 255 characters, unique |
| `description` | string | No | Max 1000 characters |
| `price` | decimal | Yes | Numeric, min 0, max 99999.99 |
| `cost_price` | decimal | No | Numeric, min 0, max 99999.99 |
| `available` | integer | Yes | Integer, min 0, max 99999 |
| `category_id` | integer | No | Must exist in categories table |
| `category` | string | Yes | Max 100 characters |
| `image_url` | string | No | Valid URL, max 500 characters |
| `is_active` | boolean | No | Defaults to `true` |
| `preparation_time` | integer | No | Integer, min 1, max 300 (minutes) |

**Example Request:**
```http
POST /api/v1/dashboard/products
Content-Type: application/json

{
  "name": "Classic Beef Burger",
  "description": "Juicy beef patty with fresh vegetables and special sauce",
  "price": 15.99,
  "cost_price": 8.50,
  "available": 50,
  "category": "burgers",
  "is_active": true,
  "preparation_time": 15
}
```

**Success Response (201 Created):**

```json
{
  "code": 201,
  "message": "Product Created Successfully",
  "data": {
    "id": 1,
    "name": "Classic Beef Burger",
    "description": "Juicy beef patty with fresh vegetables and special sauce",
    "price": 15.99,
    "cost_price": 8.50,
    "available": 50,
    "category": "burgers",
    "category_id": null,
    "image_url": null,
    "is_active": true,
    "preparation_time": 15,
    "profit_margin": 46.84,
    "stock_status": "in_stock",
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
      "value": ["A product with this name already exists."]
    },
    {
      "key": "price",
      "value": ["Product price is required.", "Price cannot exceed 99,999.99."]
    },
    {
      "key": "available",
      "value": ["Available quantity is required.", "Available quantity cannot be negative."]
    }
  ],
  "error": null
}
```

**Possible Responses:**

- `201 Created` - Product created successfully
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Route not found
- `405 Method Not Allowed` - Invalid HTTP method
- `422 Unprocessable Entity` - Validation errors
- `500 Internal Server Error` - Server error

---

### 3. Get Product by ID

Retrieve a specific product by its ID.

**Endpoint:** `GET /api/v1/dashboard/products/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | Product ID |

**Example Request:**
```http
GET /api/v1/dashboard/products/1
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "",
  "data": {
    "id": 1,
    "name": "Classic Beef Burger",
    "description": "Juicy beef patty with fresh vegetables and special sauce",
    "price": 15.99,
    "cost_price": 8.50,
    "available": 50,
    "category": "burgers",
    "category_id": 1,
    "image_url": "https://example.com/images/burger.jpg",
    "is_active": true,
    "preparation_time": 15,
    "profit_margin": 46.84,
    "stock_status": "in_stock",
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
  "message": "This Product not found",
  "data": null,
  "errors": [],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - Success
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Product not found
- `405 Method Not Allowed` - Invalid HTTP method
- `500 Internal Server Error` - Server error

---

### 4. Update Product

Update an existing product's information.

**Endpoint:** `PUT /api/v1/dashboard/products/{id}` or `PATCH /api/v1/dashboard/products/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | Product ID |

**Request Body:**

All fields are optional (use `sometimes` validation). Only include fields you want to update.

```json
{
  "name": "Classic Beef Burger Updated",
  "price": 16.99,
  "available": 45,
  "is_active": true
}
```

**Request Fields:**

| Field | Type | Required | Validation Rules |
|-------|------|----------|-----------------|
| `name` | string | No | Max 255 characters, unique (ignoring current product) |
| `description` | string | No | Max 1000 characters (if provided) |
| `price` | decimal | No | Numeric, min 0, max 99999.99 (if provided) |
| `cost_price` | decimal | No | Numeric, min 0, max 99999.99 (if provided) |
| `available` | integer | No | Integer, min 0, max 99999 (if provided) |
| `category_id` | integer | No | Must exist in categories table (if provided) |
| `category` | string | No | Max 100 characters (if provided) |
| `image_url` | string | No | Valid URL, max 500 characters (if provided) |
| `is_active` | boolean | No | Boolean value |
| `preparation_time` | integer | No | Integer, min 1, max 300 (if provided) |

**Example Request:**
```http
PUT /api/v1/dashboard/products/1
Content-Type: application/json

{
  "price": 16.99,
  "available": 45,
  "is_active": true
}
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "Product Updated Successfully",
  "data": {
    "id": 1,
    "name": "Classic Beef Burger",
    "description": "Juicy beef patty with fresh vegetables and special sauce",
    "price": 16.99,
    "cost_price": 8.50,
    "available": 45,
    "category": "burgers",
    "category_id": 1,
    "image_url": null,
    "is_active": true,
    "preparation_time": 15,
    "profit_margin": 49.88,
    "stock_status": "in_stock",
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
  "message": "This Product not found",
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
      "key": "name",
      "value": ["A product with this name already exists."]
    },
    {
      "key": "price",
      "value": ["Price cannot exceed 99,999.99."]
    }
  ],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - Product updated successfully
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Product not found
- `405 Method Not Allowed` - Invalid HTTP method
- `422 Unprocessable Entity` - Validation errors
- `500 Internal Server Error` - Server error

---

### 5. Delete Product

Delete a product from the system.

**Endpoint:** `DELETE /api/v1/dashboard/products/{id}`

**Path Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer/string | Yes | Product ID |

**Example Request:**
```http
DELETE /api/v1/dashboard/products/1
```

**Success Response (200 OK):**

```json
{
  "code": 200,
  "message": "Product Deleted Successfully",
  "data": null,
  "errors": [],
  "error": null
}
```

**Not Found Response (404 Not Found):**

```json
{
  "code": 404,
  "message": "This Product not found",
  "data": null,
  "errors": [],
  "error": null
}
```

**Possible Responses:**

- `200 OK` - Product deleted successfully
- `401 Unauthorized` - Authentication required
- `403 Forbidden` - Access denied
- `404 Not Found` - Product not found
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
  "message": "This Product not found",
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
      "value": ["Product name is required.", "A product with this name already exists."]
    },
    {
      "key": "price",
      "value": ["Product price is required.", "Price cannot exceed 99,999.99."]
    },
    {
      "key": "available",
      "value": ["Available quantity is required.", "Available quantity cannot be negative."]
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

