# TenunTimor - E-Commerce Platform

A complete e-commerce platform for selling and renting traditional Timorese Tenun fabrics and modern clothing made with Tenun fabric.

## Features

- **Product Management**: Sell fabrics, rent fabrics for events, modern garments
- **User Authentication**: Registration, login, profile management
- **Shopping Cart**: Add to cart, update quantities, checkout
- **Order Management**: Order tracking, status updates
- **Payment Integration**: Configurable payment gateways (Stripe/Midtrans/Xendit)
- **Admin Dashboard**: Product CRUD, order management, sales reports
- **Rental System**: Date-based rental availability, deposits
- **Image Management**: Multiple product images with variants

## Tech Stack

### Backend (Laravel)
- Laravel 10.x with PHP 8.2
- PostgreSQL database
- Laravel Sanctum for API authentication
- Redis for caching and queues
- Stripe integration for payments
- Laravel Excel for exports

### Frontend (React)
- React 18 with Vite
- React Query for server state management
- React Router for navigation
- Tailwind CSS for styling
- shadcn/ui components
- Zustand for client state management

## Project Structure

```
tenuntimor/
├── app/                    # Laravel application
│   ├── Http/
│   │   ├── Controllers/   # API and web controllers
│   │   └── Middleware/    # Custom middleware
│   ├── Models/           # Eloquent models
│   └── Services/         # Business logic services
├── database/              # Database files
│   ├── migrations/       # Database migrations
│   └── seeders/          # Database seeders
├── frontend/              # React frontend
│   ├── src/
│   │   ├── components/   # React components
│   │   ├── pages/        # Page components
│   │   ├── contexts/     # React contexts
│   │   └── lib/          # Utility functions
│   └── public/           # Static assets
├── docker/               # Docker configuration
├── routes/               # Laravel routes
└── storage/              # Laravel storage
```

## Quick Start

### Prerequisites
- Docker and Docker Compose
- Node.js 18+ (for local development)
- PHP 8.2+ (for local development)
- Composer (for local development)

### Using Docker (Recommended)

1. Clone the repository:
```bash
git clone <repository-url>
cd tenuntimor
```

2. Copy environment file:
```bash
cp .env.example .env
```

3. Start the Docker containers:
```bash
docker-compose up -d
```

4. Install dependencies and setup:
```bash
# Install PHP dependencies
docker-compose exec app composer install

# Generate application key
docker-compose exec app php artisan key:generate

# Run migrations and seeders
docker-compose exec app php artisan migrate --seed

# Install frontend dependencies
cd frontend && npm install
```

5. Access the application:
- Frontend: http://localhost:3000
- Backend API: http://localhost:8000/api/v1
- Admin Panel: http://localhost:8000/admin

### Local Development (Alternative)

1. Setup Laravel backend:
```bash
# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env file
# Run migrations and seeders
php artisan migrate --seed

# Start Laravel development server
php artisan serve
```

2. Setup React frontend:
```bash
cd frontend
npm install
npm run dev
```

## Default Credentials

### Admin Account
- Email: `admin@tenuntimor.local`
- Password: `Admin123!`

## API Documentation

The API follows RESTful conventions and returns JSON responses.

### Authentication Endpoints

#### Register
```http
POST /api/v1/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "phone": "+1234567890"
}
```

#### Login
```http
POST /api/v1/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

#### Logout
```http
POST /api/v1/auth/logout
```

#### Get Current User
```http
GET /api/v1/auth/me
```

### Product Endpoints

#### List Products
```http
GET /api/v1/products?category=tenun-fabrics&page=1&sort=price_asc
```

#### Get Product Detail
```http
GET /api/v1/products/{slug}
```

### Cart Endpoints

#### Get Cart
```http
GET /api/v1/cart
```

#### Add Item to Cart
```http
POST /api/v1/cart/items
Content-Type: application/json

{
  "variant_id": 1,
  "quantity": 2
}
```

### Order Endpoints

#### Create Order (Checkout)
```http
POST /api/v1/checkout
Content-Type: application/json

{
  "items": [
    {
      "variant_id": 1,
      "quantity": 2
    }
  ],
  "shipping_address": {
    "name": "John Doe",
    "address": "123 Main St",
    "city": "Dili",
    "postal_code": "1000"
  },
  "payment_method": "stripe",
  "is_rental": false
}
```

## Environment Variables

### Backend (.env)

```env
APP_NAME=TenunTimor
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=tenuntimor
DB_USERNAME=postgres
DB_PASSWORD=abelbani

# Redis
REDIS_HOST=redis
REDIS_PORT=6379

# Sanctum
SANCTUM_STATEFUL_DOMAINS=localhost,localhost:3000,localhost:5173

# Stripe
STRIPE_KEY=pk_test_your_stripe_key
STRIPE_SECRET=sk_test_your_stripe_secret
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret

# Payment Gateway
PAYMENT_GATEWAY=stripe
```

## Deployment

### Production Deployment

1. **Build Frontend**:
```bash
cd frontend
npm run build
```

2. **Configure Production Environment**:
- Update `.env` with production values
- Set `APP_ENV=production`
- Set `APP_DEBUG=false`
- Configure proper database credentials
- Set up SSL certificates

3. **Run Migrations**:
```bash
php artisan migrate --force
```

4. **Optimize Laravel**:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Docker Production Deployment

1. **Build Docker Images**:
```bash
docker-compose -f docker-compose.prod.yml build
```

2. **Deploy with Docker Swarm or Kubernetes**

## Testing

### Backend Tests
```bash
php artisan test
```

### Frontend Tests
```bash
cd frontend
npm run test
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests
5. Submit a pull request

## License

This project is licensed under the MIT License.

## Support

For support, email support@tenuntimor.com or create an issue in the repository.