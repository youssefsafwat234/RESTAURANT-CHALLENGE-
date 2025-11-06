# Restaurant Management System

A comprehensive restaurant management system built with Laravel 11, featuring clean architecture, performance optimizations, and modern development practices.

## 📑 Table of Contents

- [Features](#-features)
- [Architecture](#️-architecture)
- [Database Schema](#-database-schema)
- [Installation](#-installation)
- [API Endpoints](#-api-endpoints)
- [Admin Panel](#-admin-panel)
- [Performance Features](#-performance-features)
- [Security Features](#-security-features)
- [Testing](#-testing)
- [Monitoring & Analytics](#-monitoring--analytics)
- [Deployment](#-deployment)
- [Technologies Used](#-technologies-used)
- [Contributing](#-contributing)
- [License](#-license)
- [Support](#-support)

## 🚀 Features

### Core Functionality

#### Order Management
- Complete order lifecycle management (pending → confirmed → preparing → ready → delivered → cancelled)
- Order status tracking with real-time updates
- Customer information management (name, email, phone)
- Order items management with quantity and pricing
- Automatic total calculation (subtotal, tax, discount)
- Order notes and special instructions
- Branch-based order filtering
- Order statistics and analytics
- Revenue tracking per order

#### Product Management
- Complete product catalog with detailed information
- Inventory tracking with stock levels
- Stock status indicators (in_stock, low_stock, out_of_stock)
- Product categorization with hierarchical support
- Pricing management with cost price tracking
- Profit margin calculation
- Product availability toggle
- Low stock alerts
- Product search and filtering
- Preparation time tracking
- Image URL support

#### Branch Management
- Multi-location restaurant support
- Branch operating hours (opening/closing times)
- Real-time branch status (open/closed)
- Manager assignment and contact details
- Customer retention rate tracking
- Branch performance metrics
- Revenue tracking per branch
- Branch statistics and analytics
- Active/inactive branch status

#### Category Management
- Hierarchical category structure (parent/child relationships)
- Category-based product organization
- Category slug generation
- Sort order management
- Active/inactive status
- Product count per category
- Primary category identification

#### User Management
- User account creation and management
- Order history tracking
- User-order relationships
- Secure password management

#### Admin Management
- Admin account management
- Email verification support
- Active/inactive admin status
- Admin panel access control

### Technical Features
- **Clean Architecture**: Service-Repository-Interface pattern with DTOs
- **Performance Optimized**: Redis caching, eager loading, and query optimization
- **API-First Design**: RESTful APIs with comprehensive validation
- **Admin Panel**: Beautiful Filament admin interface with full CRUD operations
- **Form Validation**: Comprehensive request validation with custom messages
- **Multi-language Support**: English and Arabic language support
- **API Documentation**: Complete Swagger/OpenAPI documentation
- **Job Queue Support**: Background job processing for reports
- **Revenue Management**: Automated revenue calculation and reporting
- **Cache Management**: Intelligent caching with automatic invalidation

## 🏗️ Architecture

### Design Patterns
- **Repository Pattern**: Data access abstraction
- **Service Layer**: Business logic separation
- **DTO (Data Transfer Objects)**: Type-safe data transfer
- **Interface Segregation**: Dependency injection with interfaces

### Directory Structure
```
app/
├── Contracts/
│   └── Repositories/          # Repository interfaces (Base, Admin, Branch, Category, Order, Product, User)
├── DTOs/                      # Data Transfer Objects (Admin, Branch, Category, Order, Product, User, Base)
├── Enums/                     # Enumerations (OrderStatusEnum, StockStatusEnum)
├── Filament/
│   └── Resources/             # Filament admin panel resources
│       ├── Admins/            # Admin resource (List, Create, Edit, View pages, Forms, Tables)
│       ├── Branches/          # Branch resource (List, Create, Edit, View pages, Forms, Tables)
│       ├── Categories/        # Category resource (List, Create, Edit, View pages, Forms, Tables)
│       ├── Orders/            # Order resource (List, Create, Edit, View pages, Forms, Tables)
│       ├── Products/          # Product resource (List, Create, Edit, View pages, Forms, Tables)
│       └── Users/             # User resource (List page, Forms, Tables)
├── Helpers/
│   └── helper.php             # Helper functions
├── Http/
│   ├── Controllers/           # API Controllers
│   │   ├── Admins/           # AdminController
│   │   ├── Branches/         # BranchController
│   │   ├── Categories/       # CategoryController
│   │   ├── Orders/           # OrderController
│   │   ├── Products/         # ProductController
│   │   └── Users/            # UserController
│   ├── Requests/             # Form Request validation
│   │   ├── Admins/           # StoreAdminRequest, UpdateAdminRequest
│   │   ├── Branches/         # StoreBranchRequest, UpdateBranchRequest
│   │   ├── Categories/       # StoreCategoryRequest, UpdateCategoryRequest
│   │   ├── Orders/           # StoreOrderRequest, UpdateOrderRequest
│   │   ├── Products/         # StoreProductRequest, UpdateProductRequest
│   │   └── Users/            # StoreUserRequest, UpdateUserRequest
│   └── Resources/            # API Resources (JSON serialization)
│       ├── Admins/           # AdminResource
│       ├── Branches/         # BranchResource
│       ├── Categories/       # CategoryResource
│       ├── Orders/           # OrderResource, OrderItemResource
│       ├── Products/         # ProductResource
│       └── Users/            # UserResource
├── Jobs/
│   └── SendTotalRevenueReportJob.php  # Background job for revenue reports
├── Models/                    # Eloquent Models
│   ├── Admin.php             # Admin model
│   ├── Branch.php            # Branch model
│   ├── Category.php          # Category model
│   ├── Order.php             # Order model
│   ├── OrderItem.php         # OrderItem model
│   ├── Product.php           # Product model
│   └── User.php              # User model
├── Providers/
│   ├── AppServiceProvider.php
│   ├── Filament/
│   │   └── AdminPanelProvider.php  # Filament admin panel configuration
│   ├── RepositoryServiceProvider.php  # Repository binding
│   └── TelescopeServiceProvider.php  # Laravel Telescope configuration
├── Repositories/              # Repository implementations
│   ├── BaseRepository.php    # Base repository with common methods
│   ├── AdminRepository.php
│   ├── BranchRepository.php
│   ├── CategoryRepository.php
│   ├── OrderRepository.php
│   ├── ProductRepository.php
│   └── UserRepository.php
├── Services/                  # Business logic services
│   ├── AdminService.php
│   ├── BranchService.php
│   ├── CacheService.php      # Cache management service
│   ├── CategoryService.php
│   ├── OrderService.php
│   ├── ProductService.php
│   ├── RevenueManager.php    # Revenue calculation and reporting
│   └── UserService.php
└── Support/
    ├── ApiExceptions.php     # API exception handling
    └── APIResponse.php       # Standardized API response format

database/
├── factories/                # Model factories for testing
├── migrations/               # Database migrations
└── seeders/                  # Database seeders (Admin, Branch, Category, Order, Product, User)

docs/                         # API Documentation
├── Admins-API-Documentation.md
├── Branches-API-Documentation.md
├── Categories-API-Documentation.md
├── Orders-API-Documentation.md
├── Products-API-Documentation.md
└── Users-API-Documentation.md

lang/                         # Language files
├── ar/                       # Arabic translations
└── en/                       # English translations

routes/
├── api.php                   # API routes
├── console.php               # Artisan console routes
└── web.php                   # Web routes

tests/                        # Test suite
├── Feature/                  # Feature/integration tests
├── Unit/                     # Unit tests
│   ├── Jobs/                 # Job tests
│   └── Services/             # Service tests
└── TestCase.php              # Base test class
```

## 📊 Database Schema

### Core Tables

#### `admins`
- `id` (primary key)
- `name` (string)
- `email` (string, unique)
- `password` (hashed)
- `is_active` (boolean)
- `email_verified_at` (timestamp, nullable)
- `created_at`, `updated_at` (timestamps)

#### `users`
- `id` (primary key)
- `name` (string)
- `email` (string, unique)
- `password` (hashed)
- `created_at`, `updated_at` (timestamps)

#### `branches`
- `id` (primary key)
- `name` (string, unique)
- `address` (string)
- `phone` (string)
- `email` (string, unique)
- `manager_name` (string)
- `retention_rate` (integer, 0-100)
- `is_active` (boolean)
- `opening_time` (time)
- `closing_time` (time)
- `created_at`, `updated_at` (timestamps)

#### `categories`
- `id` (primary key)
- `name` (string)
- `slug` (string, unique, nullable)
- `description` (text, nullable)
- `parent_id` (foreign key to categories.id, nullable)
- `is_active` (boolean)
- `sort_order` (integer)
- `created_at`, `updated_at` (timestamps)

#### `products`
- `id` (primary key)
- `name` (string, unique)
- `description` (text, nullable)
- `price` (decimal)
- `cost_price` (decimal, nullable)
- `available` (integer)
- `category_id` (foreign key to categories.id, nullable)
- `category` (string)
- `image_url` (string, nullable)
- `is_active` (boolean)
- `preparation_time` (integer, nullable)
- `created_at`, `updated_at` (timestamps)

#### `orders`
- `id` (primary key)
- `name` (string)
- `branch_id` (foreign key to branches.id)
- `user_id` (foreign key to users.id, nullable)
- `customer_name` (string)
- `customer_email` (string, nullable)
- `customer_phone` (string, nullable)
- `status` (enum: pending, confirmed, preparing, ready, delivered, cancelled)
- `total_amount` (decimal)
- `tax_amount` (decimal)
- `discount_amount` (decimal)
- `notes` (text, nullable)
- `created_at`, `updated_at` (timestamps)

#### `order_items`
- `id` (primary key)
- `order_id` (foreign key to orders.id)
- `product_id` (foreign key to products.id)
- `quantity` (integer)
- `price` (decimal)
- `subtotal` (decimal)
- `created_at`, `updated_at` (timestamps)

### Key Relationships

- **Branch → Orders**: One-to-Many (a branch has many orders)
- **User → Orders**: One-to-Many (a user can have many orders)
- **Order → OrderItems**: One-to-Many (an order has many items)
- **Product → OrderItems**: One-to-Many (a product can be in many order items)
- **Category → Products**: One-to-Many (a category has many products)
- **Category → Category**: Self-referential (parent/child categories)
- **Branch → Orders**: One-to-Many (orders belong to a branch)

### Database Indexes
- Primary keys on all tables
- Foreign key indexes on relationship columns
- Unique indexes on `email` fields (admins, users, branches)
- Unique indexes on `name` fields (branches, products)
- Index on `status` field (orders)
- Index on `is_active` fields for filtering

## 🔧 Installation

### Prerequisites
- **PHP**: 8.2 or higher
- **Composer**: Latest version
- **Redis**: For caching (recommended) or use `file` cache driver
- **Database**: MySQL 5.7+, PostgreSQL 10+, or SQLite
- **Node.js & NPM**: For frontend assets (if needed)
- **Git**: For version control

### System Requirements
- PHP Extensions: `pdo`, `pdo_mysql` (or `pdo_pgsql`), `mbstring`, `xml`, `curl`, `zip`, `gd` or `imagick`
- Memory Limit: At least 256MB (512MB recommended)
- Web Server: Apache with mod_rewrite or Nginx

### Setup Steps

#### 1. Clone the Repository
```bash
git clone <repository-url>
cd Restaurant-Challenge
```

#### 2. Install PHP Dependencies
```bash
composer install
```

#### 3. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

#### 4. Configure Environment Variables
Edit the `.env` file with your configuration:

```env
# Application
APP_NAME="Restaurant Management System"
APP_ENV=local
APP_KEY=base64:... # Generated by key:generate
APP_DEBUG=true
APP_URL=http://localhost

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant_system
DB_USERNAME=root
DB_PASSWORD=your_password

# Cache Configuration (Redis recommended)
CACHE_STORE=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Queue Configuration (optional, for background jobs)
QUEUE_CONNECTION=redis

# Mail Configuration (optional)
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

#### 5. Database Setup
```bash
# Create database (MySQL example)
mysql -u root -p
CREATE DATABASE restaurant_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# Run migrations
php artisan migrate

# (Optional) Seed database with sample data
php artisan db:seed
```

#### 6. Install Frontend Assets (if needed)
```bash
npm install
npm run build
```

#### 7. Create Admin User
```bash
# Create Filament admin user
php artisan make:filament-user
```

Follow the prompts to create your admin account.

#### 8. Start Development Server
```bash
# Start Laravel development server
php artisan serve

# Or use Laravel Sail (Docker)
./vendor/bin/sail up
```

The application will be available at:
- **Web**: `http://localhost:8000`
- **Admin Panel**: `http://localhost:8000/admin`
- **API**: `http://localhost:8000/api/v1/dashboard`

### Additional Setup (Optional)

#### Redis Installation
```bash
# Ubuntu/Debian
sudo apt-get install redis-server
sudo systemctl start redis

# macOS (using Homebrew)
brew install redis
brew services start redis

# Windows
# Download from: https://github.com/microsoftarchive/redis/releases
```

#### Queue Worker (for background jobs)
```bash
php artisan queue:work
```

#### Telescope (for debugging)
Telescope is already included. Access it at `/telescope` (only in local environment).

### Docker Setup (Alternative)
If you prefer Docker, use Laravel Sail:

```bash
# Install Sail
composer require laravel/sail --dev

# Publish Sail configuration
php artisan sail:install

# Start containers
./vendor/bin/sail up -d

# Run migrations
./vendor/bin/sail artisan migrate
```

## 📡 API Endpoints

All API endpoints are prefixed with `/api/v1/dashboard/` and return JSON responses in a standardized format.

### Base URL
```
/api/v1/dashboard
```

### Response Format
All API responses follow this structure:
```json
{
  "code": 200,
  "message": "Success message or empty string",
  "data": {},
  "errors": [],
  "error": null
}
```

### Authentication
Currently, API endpoints do not require authentication by default. If authentication is enabled:
- **Method**: Bearer Token (Laravel Sanctum)
- **Header**: `Authorization: Bearer {token}`

### Products API
```
GET    /api/v1/dashboard/products              # List all products (paginated)
POST   /api/v1/dashboard/products              # Create product
GET    /api/v1/dashboard/products/{id}        # Get product by ID
PUT    /api/v1/dashboard/products/{id}         # Update product
PATCH  /api/v1/dashboard/products/{id}         # Partial update product
DELETE /api/v1/dashboard/products/{id}         # Delete product
```

**Query Parameters:**
- `per_page` (integer, default: 15) - Number of items per page

**Product Fields:**
- `name` (required, string, max: 255, unique)
- `description` (optional, string, max: 1000)
- `price` (required, decimal, min: 0, max: 99999.99)
- `cost_price` (optional, decimal)
- `available` (required, integer, min: 0, max: 99999)
- `category_id` (optional, integer, exists:categories)
- `category` (required, string, max: 100)
- `image_url` (optional, string, max: 500, valid URL)
- `is_active` (optional, boolean, default: true)
- `preparation_time` (optional, integer, min: 1, max: 300)

### Orders API
```
GET    /api/v1/dashboard/orders                # List all orders (paginated)
POST   /api/v1/dashboard/orders                # Create order
GET    /api/v1/dashboard/orders/{id}           # Get order by ID
PUT    /api/v1/dashboard/orders/{id}           # Update order
PATCH  /api/v1/dashboard/orders/{id}           # Partial update order
DELETE /api/v1/dashboard/orders/{id}           # Delete order
```

**Query Parameters:**
- `per_page` (integer, default: 15) - Number of items per page

**Order Fields:**
- `name` (required, string, max: 255)
- `branch_id` (required, integer, exists:branches)
- `user_id` (optional, integer, exists:users)
- `customer_name` (required, string, max: 255)
- `customer_email` (optional, string, valid email, max: 255)
- `customer_phone` (optional, string, max: 20)
- `status` (optional, enum: pending, confirmed, preparing, ready, delivered, cancelled)
- `notes` (optional, string, max: 1000)
- `items` (required, array, min: 1)
  - `items.*.product_id` (required, integer, exists:products)
  - `items.*.quantity` (required, integer, min: 1, max: 100)

### Branches API
```
GET    /api/v1/dashboard/branches             # List all branches (paginated)
POST   /api/v1/dashboard/branches             # Create branch
GET    /api/v1/dashboard/branches/{id}        # Get branch by ID
PUT    /api/v1/dashboard/branches/{id}         # Update branch
PATCH  /api/v1/dashboard/branches/{id}         # Partial update branch
DELETE /api/v1/dashboard/branches/{id}        # Delete branch (if no orders exist)
```

**Query Parameters:**
- `per_page` (integer, default: 15) - Number of items per page

**Branch Fields:**
- `name` (required, string, max: 255, unique)
- `address` (required, string, max: 500)
- `phone` (required, string, max: 20)
- `email` (required, string, valid email, max: 255, unique)
- `manager_name` (required, string, max: 255)
- `retention_rate` (required, integer, min: 0, max: 100)
- `is_active` (optional, boolean, default: true)
- `opening_time` (required, string, format: HH:MM)
- `closing_time` (required, string, format: HH:MM, must be after opening_time)

### Categories API
```
GET    /api/v1/dashboard/categories           # List all categories (paginated)
POST   /api/v1/dashboard/categories           # Create category
GET    /api/v1/dashboard/categories/{id}      # Get category by ID
PUT    /api/v1/dashboard/categories/{id}      # Update category
PATCH  /api/v1/dashboard/categories/{id}       # Partial update category
DELETE /api/v1/dashboard/categories/{id}      # Delete category
```

**Category Fields:**
- `name` (required, string, max: 255)
- `slug` (optional, string, max: 255, unique)
- `description` (optional, string, max: 1000)
- `parent_id` (optional, integer, exists:categories)
- `is_active` (optional, boolean)
- `sort_order` (optional, integer, min: 0)

### Users API
```
GET    /api/v1/dashboard/users                # List all users (paginated)
POST   /api/v1/dashboard/users                # Create user
GET    /api/v1/dashboard/users/{id}          # Get user by ID
PUT    /api/v1/dashboard/users/{id}           # Update user
PATCH  /api/v1/dashboard/users/{id}          # Partial update user
DELETE /api/v1/dashboard/users/{id}          # Delete user
```

**User Fields:**
- `name` (required, string, max: 255)
- `email` (required, string, valid email, max: 255, unique)
- `password` (required, string, min: 8, with uppercase, lowercase, number, symbol)
- `password_confirmation` (required, string, must match password)

### Admins API
```
GET    /api/v1/dashboard/admins               # List all admins (paginated)
POST   /api/v1/dashboard/admins               # Create admin
GET    /api/v1/dashboard/admins/{id}         # Get admin by ID
PUT    /api/v1/dashboard/admins/{id}         # Update admin
PATCH  /api/v1/dashboard/admins/{id}         # Partial update admin
DELETE /api/v1/dashboard/admins/{id}        # Delete admin
```

**Admin Fields:**
- `name` (required, string, max: 255)
- `email` (required, string, valid email, max: 255, unique)
- `password` (required, string, min: 8)
- `password_confirmation` (required, string, must match password)
- `is_active` (optional, boolean, default: true)
- `email_verified_at` (optional, string, valid date)

### API Documentation
For detailed API documentation, see the [docs](./docs/) directory:
- [Admins API Documentation](./docs/Admins-API-Documentation.md)
- [Branches API Documentation](./docs/Branches-API-Documentation.md)
- [Categories API Documentation](./docs/Categories-API-Documentation.md)
- [Orders API Documentation](./docs/Orders-API-Documentation.md)
- [Products API Documentation](./docs/Products-API-Documentation.md)
- [Users API Documentation](./docs/Users-API-Documentation.md)

## 🎨 Admin Panel

Access the admin panel at `/admin` with comprehensive management features:

### Order Management
- View all orders with filtering and search
- Order status tracking with color-coded badges
- Customer information management
- Real-time order statistics

### Product Management
- Complete product catalog management
- Inventory tracking with low-stock alerts
- Category-based organization
- Bulk operations for status changes

### Branch Management
- Multi-location management
- Operating hours configuration
- Performance metrics and analytics
- Manager assignment and contact details

## ⚡ Performance Features

### Caching Strategy
- **Redis Integration**: High-performance caching layer
- **Query Caching**: Automatic caching of expensive queries
- **Cache Invalidation**: Smart cache clearing on data updates
- **Cache Statistics**: Built-in cache performance monitoring

### Database Optimization
- **Eager Loading**: Prevents N+1 query problems
- **Strategic Indexing**: Optimized database indexes
- **Query Builder**: Efficient raw queries where needed
- **Connection Pooling**: Optimized database connections

### Code Optimization
- **Repository Caching**: Cached repository methods
- **DTO Usage**: Reduced memory footprint
- **Service Layer**: Optimized business logic
- **API Resources**: Efficient data serialization

## 🔒 Security Features

### Input Validation
- **Form Requests**: Comprehensive validation rules
- **Custom Messages**: User-friendly error messages
- **Data Sanitization**: XSS protection
- **Type Safety**: Strong typing with DTOs

### API Security
- **Sanctum Integration**: API authentication ready
- **Rate Limiting**: Built-in request throttling
- **CORS Configuration**: Cross-origin request handling
- **Input Filtering**: SQL injection prevention

## 🧪 Testing

### Test Structure
```bash
tests/
├── Feature/           # Integration tests
├── Unit/             # Unit tests
│   ├── Services/     # Service layer tests
│   └── Repositories/ # Repository tests
└── TestCase.php      # Base test class
```

### Running Tests
```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

## 📈 Monitoring & Analytics

### Built-in Analytics
- **Revenue Tracking**: Real-time revenue calculation
- **Order Statistics**: Comprehensive order analytics
- **Branch Performance**: Multi-location performance metrics
- **Inventory Alerts**: Low stock notifications

### Performance Monitoring
- **Cache Statistics**: Redis performance metrics
- **Query Monitoring**: Database query analysis
- **API Response Times**: Endpoint performance tracking
- **Error Logging**: Comprehensive error tracking

## 🚀 Deployment

### Production Setup
1. **Environment Configuration**
```env
APP_ENV=production
APP_DEBUG=false
CACHE_STORE=redis
QUEUE_CONNECTION=redis
```

2. **Optimization Commands**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

3. **Database Setup**
```bash
php artisan migrate --force
```

### Docker Support
```dockerfile
# Example Dockerfile structure
FROM php:8.2-fpm
# ... configuration
```

## 🛠️ Technologies Used

### Backend
- **Laravel 11**: PHP framework for web applications
- **PHP 8.2+**: Modern PHP with type hints and attributes
- **MySQL/PostgreSQL**: Relational database
- **Redis**: In-memory data store for caching
- **Laravel Sanctum**: API authentication
- **Laravel Telescope**: Application debugging and monitoring

### Frontend & Admin Panel
- **Filament 4**: Beautiful admin panel built on Laravel Livewire
- **Tailwind CSS**: Utility-first CSS framework
- **Alpine.js**: Lightweight JavaScript framework
- **Livewire**: Full-stack framework for Laravel

### Development Tools
- **Composer**: PHP dependency manager
- **Laravel Pint**: Code style fixer
- **PHPUnit**: Testing framework
- **Laravel Sail**: Docker development environment
- **Swagger/OpenAPI**: API documentation

### Additional Packages
- **elipzis/laravel-cacheable-model**: Model caching
- **ymigval/laravel-model-cache**: Advanced model caching
- **predis/predis**: Redis client for PHP
- **g4t/swagger**: Swagger documentation generator

## 🤝 Contributing

### Development Guidelines
- Follow PSR-12 coding standards
- Write comprehensive tests
- Use type hints and return types
- Document all public methods
- Follow the established architecture patterns

### Code Quality Tools
- **PHP CS Fixer**: Code style enforcement
- **PHPStan**: Static analysis
- **Pest/PHPUnit**: Testing framework
- **Laravel Pint**: Code formatting

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

For support and questions:
- Create an issue in the repository
- Check the documentation
- Review the API endpoints
- Examine the test cases for usage examples

---

**Built with ❤️ using Laravel 11, Filament 3, and modern PHP practices**
