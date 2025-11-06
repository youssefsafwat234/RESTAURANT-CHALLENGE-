# Categories API Documentation

Complete guide to the Categories API endpoints for the Restaurant Management System.

## Table of Contents

- [Base Information](#base-information)
- [Authentication](#authentication)
- [Response Format](#response-format)
- [Endpoints](#endpoints)
  - [List All Categories](#1-list-all-categories)
  - [Create Category](#2-create-category)
  - [Get Category by ID](#3-get-category-by-id)
  - [Update Category](#4-update-category)
  - [Delete Category](#5-delete-category)
- [Error Responses](#error-responses)

---

## Base Information

### Base URL
```
/api/v1/dashboard/categories
```

### Content Type
All requests and responses use `application/json`.

### API Version
`v1`

---

## Authentication

These endpoints may be protected depending on deployment. If enabled:

- Method: Bearer Token (Laravel Sanctum)
- Header: `Authorization: Bearer {token}`

---

## Response Format

```json
{
  "code": 200,
  "message": "",
  "data": {},
  "errors": [],
  "error": null
}
```

---

## Endpoints

### 1. List All Categories

Retrieve a paginated list of categories.

- Method: GET
- URL: `/api/v1/dashboard/categories`
- Query params:
  - `per_page` (integer, default 15)

200 OK example:
```json
{
  "code": 200,
  "message": "",
  "data": {
    "items": [
      {
        "id": 1,
        "name": "Burgers",
        "slug": "burgers",
        "description": "All types of burgers",
        "parent": null,
        "children": [],
        "children_count": 2,
        "products_count": 10,
        "is_active": true,
        "sort_order": 0,
        "is_primary": true,
        "created_at": "2024-01-15 10:30:00",
        "updated_at": "2024-01-15 10:30:00"
      }
    ],
    "pagination": {
      "total": 20,
      "per_page": 15,
      "current_page": 1,
      "last_page": 2,
      "from": 1,
      "to": 15
    }
  },
  "errors": [],
  "error": null
}
```

Possible responses: 200, 401, 403, 404, 405, 500

---

### 2. Create Category

- Method: POST
- URL: `/api/v1/dashboard/categories`

Request body:
```json
{
  "name": "Burgers",
  "slug": "burgers",
  "description": "All types of burgers",
  "parent_id": null,
  "is_active": true,
  "sort_order": 0
}
```

Validation:
- `name`: required, string, max 255
- `slug`: nullable, unique, max 255
- `description`: nullable, string, max 1000
- `parent_id`: nullable, exists:categories,id
- `is_active`: boolean
- `sort_order`: integer >= 0

201 Created example:
```json
{
  "code": 201,
  "message": "Category Created Successfully",
  "data": {
    "id": 10,
    "name": "Burgers",
    "slug": "burgers",
    "description": "All types of burgers",
    "parent": null,
    "children": [],
    "children_count": null,
    "products_count": null,
    "is_active": true,
    "sort_order": 0,
    "is_primary": true,
    "created_at": "2024-01-15 10:30:00",
    "updated_at": "2024-01-15 10:30:00"
  },
  "errors": [],
  "error": null
}
```

422 example:
```json
{
  "code": 422,
  "message": "missing_data",
  "data": null,
  "errors": [
    { "key": "name", "value": ["The name field is required."] },
    { "key": "slug", "value": ["slug_already_exists"] },
    { "key": "parent_id", "value": ["parent_category_does_not_exist"] }
  ],
  "error": null
}
```

Possible responses: 201, 401, 403, 404, 405, 422, 500

---

### 3. Get Category by ID

- Method: GET
- URL: `/api/v1/dashboard/categories/{id}`

200 OK example:
```json
{
  "code": 200,
  "message": "",
  "data": {
    "id": 1,
    "name": "Burgers",
    "slug": "burgers",
    "description": "All types of burgers",
    "parent": null,
    "children": [
      { "id": 2, "name": "Beef Burgers", "slug": "beef-burgers", "parent": null, "children": [], "children_count": null, "products_count": null, "is_active": true, "sort_order": 0, "is_primary": false, "created_at": "2024-01-15 10:30:00", "updated_at": "2024-01-15 10:30:00" }
    ],
    "children_count": 2,
    "products_count": 10,
    "is_active": true,
    "sort_order": 0,
    "is_primary": true,
    "created_at": "2024-01-15 10:30:00",
    "updated_at": "2024-01-15 10:30:00"
  },
  "errors": [],
  "error": null
}
```

404 example:
```json
{ "code": 404, "message": "This Category not found", "data": null, "errors": [], "error": null }
```

Possible responses: 200, 401, 403, 404, 405, 500

---

### 4. Update Category

- Method: PUT/PATCH
- URL: `/api/v1/dashboard/categories/{id}`

Request body (all fields optional):
```json
{
  "name": "Cold Drinks",
  "slug": "cold-drinks",
  "description": "Iced beverages",
  "parent_id": 3,
  "is_active": true,
  "sort_order": 1
}
```

200 OK example:
```json
{
  "code": 200,
  "message": "Category Updated Successfully",
  "data": {
    "id": 5,
    "name": "Cold Drinks",
    "slug": "cold-drinks",
    "description": "Iced beverages",
    "parent": { "id": 3, "name": "Drinks" },
    "children": [],
    "children_count": 0,
    "products_count": 0,
    "is_active": true,
    "sort_order": 1,
    "is_primary": false,
    "created_at": "2024-01-15 10:30:00",
    "updated_at": "2024-01-15 11:10:00"
  },
  "errors": [],
  "error": null
}
```

422 and 404 can be returned as in previous sections.

Possible responses: 200, 401, 403, 404, 405, 422, 500

---

### 5. Delete Category

- Method: DELETE
- URL: `/api/v1/dashboard/categories/{id}`

200 OK example:
```json
{ "code": 200, "message": "Category Deleted Successfully", "data": null, "errors": [], "error": null }
```

404 example:
```json
{ "code": 404, "message": "This Category not found", "data": null, "errors": [], "error": null }
```

Possible responses: 200, 401, 403, 404, 405, 500

---

## Error Responses

See Users API documentation for the shared error format and codes. This API uses the same response envelope.

---

Last Updated: 2025-11-05
