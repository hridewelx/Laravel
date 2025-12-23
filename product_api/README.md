# Product Catalog REST API

A professional RESTful API for managing product inventory, built with Laravel.

## Features

-   **CRUD Operations**: Complete management of products.
-   **RESTful Design**: Uses standard HTTP methods (GET, POST, PUT, DELETE).
-   **JSON Response**: Consistent API responses.
-   **Frontend Client**: Built-in Javascript client for testing.

## Installation

1. Clone the repository and navigate to `product_api`.
2. Install dependencies:
    ```bash
    composer install
    ```
3. Configure environment:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
4. Set up database in `.env` and run migrations:
    ```bash
    php artisan migrate
    ```
5. Serve the application:
    ```bash
    php artisan serve
    ```

## API Documentation

Base URL: `http://127.0.0.1:8000/api`

### 1. Create a Product

**Endpoint**: `POST /products`

**Request Headers**:

```json
{
    "Content-Type": "application/json",
    "Accept": "application/json"
}
```

**Request Body (JSON)**:

```json
{
    "name": "Gaming Laptop",
    "description": "High-performance laptop for gaming.",
    "price": 1499.99,
    "stock": 15
}
```

**Success Response (201 Created)**:

```json
{
    "name": "Gaming Laptop",
    "description": "High-performance laptop for gaming.",
    "price": 1499.99,
    "stock": 15,
    "updated_at": "2025-12-23T02:30:00.000000Z",
    "created_at": "2025-12-23T02:30:00.000000Z",
    "id": 1
}
```

---

### 2. Update a Product

**Endpoint**: `PUT /products/{id}`

**Request Body (JSON)**:

```json
{
    "price": 1399.99,
    "stock": 10
}
```

_Note: You only need to send the fields you want to update._

**Success Response (200 OK)**:

```json
{
    "id": 1,
    "name": "Gaming Laptop",
    "description": "High-performance laptop for gaming.",
    "price": 1399.99,
    "stock": 10,
    "created_at": "2025-12-23T02:30:00.000000Z",
    "updated_at": "2025-12-23T02:35:00.000000Z"
}
```

---

### 3. List All Products

**Endpoint**: `GET /products`
**Response**: Array of product objects.

### 4. Delete a Product

**Endpoint**: `DELETE /products/{id}`
**Response**: `204 No Content`

## Frontend Client

Visit `http://127.0.0.1:8000/products` to access the built-in Product Manager UI.
