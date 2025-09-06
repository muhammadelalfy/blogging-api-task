# Blogging API Documentation

## Overview
A RESTful API for a blogging platform built with Laravel 12, PostgreSQL, and Laravel Sanctum for authentication.

## Base URL
```
http://localhost:8000/api
```

## Authentication
This API uses Laravel Sanctum for authentication. Include the token in the Authorization header:
```
Authorization: Bearer {token}
```

## Endpoints

### Posts

#### GET /posts
List all published posts (public)
- **Query Parameters:**
  - `category` - Filter by category slug
  - `status` - Filter by status (requires auth)
  - `search` - Search in title and content
  - `per_page` - Items per page (default: 15)

#### GET /posts/{id}
Get a specific post (public for published posts)

#### POST /posts
Create a new post (requires authentication)
- **Body:**
```json
{
  "title": "Post Title",
  "content": "Post content...",
  "excerpt": "Optional excerpt",
  "status": "draft|published|archived",
  "category_id": 1,
  "published_at": "2025-01-01T00:00:00Z"
}
```

#### PUT /posts/{id}
Update a post (requires authentication + ownership)

#### DELETE /posts/{id}
Delete a post (requires authentication + ownership)

### Comments

#### GET /posts/{post}/comments
List approved comments for a post (requires authentication)

#### POST /comments
Create a new comment (requires authentication)
- **Body:**
```json
{
  "content": "Comment content...",
  "post_id": 1,
  "parent_id": null
}
```

#### PUT /comments/{id}
Update a comment (requires authentication + ownership)

#### DELETE /comments/{id}
Delete a comment (requires authentication + ownership)

### Categories

#### GET /categories
List all categories (public)

#### GET /categories/{id}
Get a specific category (public)

#### GET /categories/{id}/posts
List posts in a category (public for published posts)

#### POST /categories
Create a new category (requires authentication)
- **Body:**
```json
{
  "name": "Category Name",
  "description": "Optional description"
}
```

#### PUT /categories/{id}
Update a category (requires authentication)

#### DELETE /categories/{id}
Delete a category (requires authentication, only if no posts)

### User

#### GET /user
Get authenticated user details (requires authentication)

## Response Format

### Success Response
```json
{
  "data": {
    // Resource data
  }
}
```

### Error Response
```json
{
  "message": "Error message",
  "errors": {
    "field": ["Validation error messages"]
  }
}
```

## Features Implemented

✅ **Core Features:**
- RESTful API endpoints
- PostgreSQL database with proper indexing
- Laravel Sanctum authentication
- Form Request validation
- Authorization policies
- API Resource transformers
- Soft deletes support
- Nested comments support
- Search functionality
- Pagination

✅ **Clean Code Practices:**
- Strict typing with PHP 8.2+
- SOLID principles
- Repository pattern ready
- Proper error handling
- Comprehensive validation
- Resource transformations
- Policy-based authorization

✅ **Database Design:**
- Proper foreign key constraints
- Database indexes for performance
- Soft deletes
- Timestamps
- Enum types for status fields
