#!/bin/bash

# ACME Corp Donation Platform Installation Script
# This script sets up the complete donation platform with Laravel backend and Vue.js frontend

set -e

echo "🚀 ACME Corp Donation Platform Installation"
echo "=========================================="

# Check if required tools are installed
check_requirements() {
    echo "📋 Checking requirements..."
    
    if ! command -v php &> /dev/null; then
        echo "❌ PHP is not installed. Please install PHP 8.2 or higher."
        exit 1
    fi
    
    if ! command -v composer &> /dev/null; then
        echo "❌ Composer is not installed. Please install Composer."
        exit 1
    fi
    
    if ! command -v node &> /dev/null; then
        echo "❌ Node.js is not installed. Please install Node.js 18 or higher."
        exit 1
    fi
    
    if ! command -v npm &> /dev/null; then
        echo "❌ npm is not installed. Please install npm."
        exit 1
    fi
    
    echo "✅ All requirements are met!"
}

# Setup backend
setup_backend() {
    echo "🔧 Setting up Laravel backend..."
    
    cd backend
    
    # Install PHP dependencies
    echo "📦 Installing PHP dependencies..."
    composer install --no-interaction
    
    # Copy environment file
    if [ ! -f .env ]; then
        cp env.example .env
        echo "📄 Environment file created"
    fi
    
    # Generate application key
    php artisan key:generate
    
    # Configure database
    echo "🗄️  Configuring database..."
    echo "Please configure your database settings in backend/.env file"
    echo "Supported databases: MySQL, PostgreSQL, SQLite"
    echo ""
    echo "Example configurations:"
    echo "MySQL:"
    echo "  DB_CONNECTION=mysql"
    echo "  DB_HOST=127.0.0.1"
    echo "  DB_PORT=3306"
    echo "  DB_DATABASE=acme_donations"
    echo "  DB_USERNAME=root"
    echo "  DB_PASSWORD="
    echo ""
    echo "PostgreSQL:"
    echo "  DB_CONNECTION=pgsql"
    echo "  DB_HOST=127.0.0.1"
    echo "  DB_PORT=5432"
    echo "  DB_DATABASE=acme_donations"
    echo "  DB_USERNAME=postgres"
    echo "  DB_PASSWORD=your_password"
    echo ""
    echo "SQLite:"
    echo "  DB_CONNECTION=sqlite"
    echo "  DB_DATABASE=/path/to/database.sqlite"
    echo ""
    
    # Run migrations and seeders
    echo "🔄 Running database migrations..."
    php artisan migrate --force
    
    echo "🌱 Seeding database with sample data..."
    php artisan db:seed --force
    
    echo "✅ Backend setup complete!"
    cd ..
}

# Setup frontend
setup_frontend() {
    echo "🎨 Setting up Vue.js frontend..."
    
    cd frontend
    
    # Install Node.js dependencies
    echo "📦 Installing Node.js dependencies..."
    npm install
    
    echo "✅ Frontend setup complete!"
    cd ..
}

# Start development servers
start_servers() {
    echo "🚀 Starting development servers..."
    
    echo ""
    echo "📋 To start the development servers, run:"
    echo ""
    echo "Backend (Laravel):"
    echo "  cd backend"
    echo "  php artisan serve"
    echo ""
    echo "Frontend (Vue.js):"
    echo "  cd frontend"
    echo "  npm run dev"
    echo ""
    echo "🌐 The application will be available at:"
    echo "  Frontend: http://localhost:3000"
    echo "  Backend API: http://localhost:8000"
    echo ""
    echo "👤 Demo credentials:"
    echo "  Employee: employee@acme.com / password"
    echo "  Admin: admin@acme.com / password"
}

# Main installation
main() {
    check_requirements
    setup_backend
    setup_frontend
    start_servers
    
    echo ""
    echo "🎉 Installation complete!"
    echo "=========================================="
    echo "ACME Corp Donation Platform is ready to use!"
    echo ""
    echo "Next steps:"
    echo "1. Configure your database in backend/.env"
    echo "2. Start the backend server: cd backend && php artisan serve"
    echo "3. Start the frontend server: cd frontend && npm run dev"
    echo "4. Open http://localhost:3000 in your browser"
    echo "5. Login with the demo credentials"
    echo ""
    echo "For more information, see the README.md file."
}

# Run main installation
main 