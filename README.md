# ACME Corp - Employee Donation Platform

A professional full-stack donation platform built for ACME Corp's Corporate Social Responsibility (CSR) initiative, enabling employees to create fundraising campaigns and make donations to support community causes.

## 🚀 Features

### Core Features
- **Employee Authentication**: Secure login system for ACME Corp employees
- **Campaign Management**: Create, edit, and manage fundraising campaigns
- **Donation System**: Make donations to campaigns with confirmation
- **Admin Panel**: Comprehensive administration dashboard for platform management
- **Payment Integration**: Flexible payment system architecture (placeholder implementation)

### Technical Stack
- **Frontend**: Vue.js 3 with Composition API, Vite, TypeScript
- **Backend**: Laravel 11 with PHP 8.2+
- **Database**: MySQL, PostgreSQL, or SQLite
- **Testing**: Pest PHP, Jest for Vue components
- **Code Quality**: PHPStan Level 8, ESLint, Prettier
- **Authentication**: Laravel Sanctum for API authentication

## 📋 Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js 18+ and npm
- Database: MySQL, PostgreSQL, or SQLite
- Git

## 🛠️ Quick Installation

### Option 1: Automated Installation (Recommended)
```bash
# Clone the repository
git clone <repository-url>
cd acme-donation-platform

# Run the installation script
chmod +x install.sh
./install.sh
```

### Option 2: Manual Installation

#### 1. Clone the Repository
```bash
git clone <repository-url>
cd acme-donation-platform
```

#### 2. Backend Setup (Laravel)
```bash
cd backend

# Install PHP dependencies
composer install

# Copy environment file
cp env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env file
# Choose one of the following configurations:

# MySQL:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=acme_donations
# DB_USERNAME=root
# DB_PASSWORD=

# PostgreSQL:
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=acme_donations
# DB_USERNAME=postgres
# DB_PASSWORD=your_password

# SQLite:
# DB_CONNECTION=sqlite
# DB_DATABASE=/path/to/database.sqlite

# Run migrations and seeders
php artisan migrate --seed

# Start Laravel development server
php artisan serve
```

#### 3. Frontend Setup (Vue.js)
```bash
cd frontend

# Install Node.js dependencies
npm install

# Start development server
npm run dev
```

#### 4. Database Setup
```bash
# For MySQL:
mysql -u root -p -e "CREATE DATABASE acme_donations;"

# For PostgreSQL:
createdb acme_donations

# For SQLite:
touch database.sqlite
```

## 🏗️ Architecture

### Backend Architecture (Laravel)
- **API-First Design**: RESTful API endpoints for all operations
- **Repository Pattern**: Clean separation of business logic
- **Service Layer**: Business logic encapsulation
- **Resource Classes**: Consistent API response formatting
- **Middleware**: Authentication and authorization layers

### Frontend Architecture (Vue.js)
- **Composition API**: Modern Vue.js patterns
- **Pinia Store**: State management
- **Vue Router**: Client-side routing
- **TypeScript**: Type safety and better development experience
- **Component Library**: Professional UI components

### Database Design
- **Users**: Employee authentication and profiles
- **Campaigns**: Fundraising campaign management
- **Donations**: Transaction tracking and history
- **Categories**: Campaign categorization
- **Settings**: Platform configuration

## 🔐 Authentication & Authorization

- **Laravel Sanctum**: API token authentication
- **Role-based Access**: Employee vs Admin roles
- **User Registration**: Public registration with admin approval workflow
- **Admin Approval System**: New users require admin approval before they can login
- **Middleware Protection**: Route-level security
- **Session Management**: Secure token handling

## 👥 User Management System

### User Registration Flow
1. **Public Registration**: Users can register at `/register`
2. **Admin Approval**: New registrations are marked as inactive
3. **Admin Dashboard**: Admins can approve/reject pending users
4. **Account Activation**: Users can only login after admin approval

### Admin User Management
- **Create Users**: Admins can create new user accounts directly
- **Edit Users**: Update user information, roles, and permissions
- **Delete Users**: Remove user accounts (with safety checks)
- **Approve Users**: Activate pending registrations
- **User Status**: Activate/deactivate existing users
- **Role Management**: Assign admin or employee roles

### User Roles & Permissions
- **Admin**: Full access to all features including user management
- **Employee**: Standard user access to campaigns and donations
- **Pending**: Users awaiting admin approval (cannot login)

## 💳 Payment Integration

The platform is designed with a flexible payment architecture:
- **Payment Gateway Interface**: Abstract payment provider integration
- **Mock Payment Service**: Development and testing
- **Transaction Tracking**: Complete donation history
- **Receipt Generation**: Automated confirmation emails

## 🧪 Testing

### Backend Testing (Pest)
```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --filter=CampaignTest
```

### Frontend Testing (Jest)
```bash
# Run Vue component tests
npm run test:unit

# Run E2E tests
npm run test:e2e
```

## 📊 Admin Features

- **Dashboard Analytics**: Campaign performance metrics
- **User Management**: Employee account administration
- **Campaign Oversight**: Review and moderate campaigns
- **System Settings**: Platform configuration
- **Reports**: Donation and campaign reports

## 🔧 Development

### Code Quality
- **PHPStan Level 8**: Static analysis
- **ESLint**: JavaScript/TypeScript linting
- **Prettier**: Code formatting
- **Git Hooks**: Pre-commit quality checks

### Development Commands
```bash
# Backend development
php artisan serve
php artisan test
php artisan migrate:fresh --seed

# Frontend development
npm run dev
npm run build
npm run test:unit
```

## 🚀 Deployment

### Production Requirements
- **Web Server**: Nginx/Apache
- **PHP**: 8.2+ with required extensions
- **Database**: MySQL, PostgreSQL, or SQLite
- **Cache**: Redis (recommended)
- **Queue**: Supervisor for background jobs

### Environment Variables
```env
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
```

## 📝 API Documentation

### Authentication Endpoints
- `POST /api/auth/login` - Employee login
- `POST /api/auth/register` - User registration (requires admin approval)
- `POST /api/auth/logout` - Logout
- `GET /api/auth/user` - Get current user

### Admin User Management Endpoints
- `GET /api/admin/users` - List all users (with filters)
- `GET /api/admin/users/pending` - List pending user registrations
- `POST /api/admin/users` - Create new user (admin only)
- `PUT /api/admin/users/{id}` - Update user information
- `DELETE /api/admin/users/{id}` - Delete user account
- `PUT /api/admin/users/{id}/status` - Update user active status
- `PUT /api/admin/users/{id}/approve` - Approve pending user registration

### Campaign Endpoints
- `GET /api/campaigns` - List campaigns
- `POST /api/campaigns` - Create campaign
- `PUT /api/campaigns/{id}` - Update campaign
- `DELETE /api/campaigns/{id}` - Delete campaign

### Donation Endpoints
- `POST /api/donations` - Make donation
- `GET /api/donations` - List donations
- `GET /api/donations/{id}` - Get donation details

### Admin Endpoints
- `GET /api/admin/dashboard` - Admin dashboard data
- `GET /api/admin/users` - List all users
- `PUT /api/admin/settings` - Update platform settings

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Ensure all tests pass
6. Submit a pull request

## 📄 License

This project is proprietary software developed for ACME Corp.

## 🆘 Support

For technical support or questions about this implementation, please contact the development team.

---

**Built with ❤️ for ACME Corp's CSR Initiative** 