# CoachHub - SaaS Coaching Management Platform

A comprehensive multi-tenant SaaS platform built with Laravel 12 for coaching institutes to manage their operations, students, teachers, courses, and more. The platform includes a central marketplace where students can discover coaching institutes and individual tenant websites for each coaching institute.

## 🚀 Features

### Central Marketplace (Main Website)
- **Institute Discovery**: Browse and search coaching institutes by location, subject, and ratings
- **Comprehensive Listings**: Detailed institute profiles with courses, teachers, and testimonials
- **Pricing Plans**: Multiple subscription tiers for coaching institutes
- **Onboarding System**: Easy registration process for new coaching institutes
- **Responsive Design**: Modern, mobile-friendly interface built with TailwindCSS

### Multi-Tenant Architecture
- **Subdomain Support**: Each coaching institute gets its own subdomain (e.g., mathacademy.coachub.com)
- **Isolated Data**: Complete data separation between different coaching institutes
- **Scalable Infrastructure**: Built using stancl/tenancy package for Laravel
- **Custom Branding**: Each tenant can customize their website appearance

### Admin Dashboard (Institute Management)
- **Comprehensive Dashboard**: Real-time statistics and analytics
- **Student Management**: Add, edit, and track student progress
- **Teacher Management**: Manage faculty with detailed profiles
- **Course Management**: Create and organize courses with assignments
- **Assignment System**: Create, distribute, and track assignments
- **Notification Center**: Send announcements and updates
- **Settings Panel**: Customize institute branding and preferences
- **File Management**: Upload and organize educational materials

### Student Portal
- **Personal Dashboard**: Track progress and upcoming assignments
- **Course Enrollment**: Browse and enroll in available courses
- **Assignment Submission**: Submit assignments with file uploads
- **Notifications**: Receive updates from teachers and institute
- **Profile Management**: Update personal information and preferences

### Teacher Features
- **Teaching Dashboard**: Manage assigned courses and students
- **Assignment Creation**: Create and grade assignments
- **Student Progress Tracking**: Monitor individual student performance
- **Communication Tools**: Send messages and announcements

## 🛠 Technology Stack

- **Backend**: Laravel 12 (PHP 8.1+)
- **Frontend**: Blade Templates + TailwindCSS + Alpine.js
- **Database**: SQLite (configurable to MySQL/PostgreSQL)
- **Multi-Tenancy**: stancl/tenancy package
- **Authentication**: Laravel Breeze
- **File Storage**: Laravel Storage (configurable)
- **Caching**: Redis support (optional)
- **Queue System**: Laravel Queues for background jobs

## 📋 Requirements

- PHP 8.1 or higher
- Composer
- Node.js and NPM
- SQLite (or MySQL/PostgreSQL)
- Web server (Apache/Nginx) or Laravel's built-in server

## 🚀 Installation

### Quick Start

1. **Clone the Repository**
   ```bash
   git clone <repository-url>
   cd coaching-saas-platform
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Setup**
   ```bash
   touch database/database.sqlite
   php artisan migrate
   php artisan db:seed
   ```

5. **Start Development Server**
   ```bash
   php artisan serve
   ```

### Detailed Installation Guide

#### Step 1: System Requirements
Ensure your system meets the following requirements:
- PHP 8.1+ with required extensions (BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML)
- Composer (latest version)
- Node.js 16+ and NPM
- SQLite or MySQL/PostgreSQL database

#### Step 2: Project Setup
```bash
# Clone the repository
git clone <repository-url>
cd coaching-saas-platform

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Build frontend assets
npm run build
```

#### Step 3: Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database (edit .env file)
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

#### Step 4: Database Migration and Seeding
```bash
# Create SQLite database file
touch database/database.sqlite

# Run migrations
php artisan migrate

# Seed with sample data
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=CoachingInstituteSeeder
```

#### Step 5: Multi-Tenancy Setup
```bash
# Create sample tenant (optional)
php artisan tinker
>>> $tenant = \Stancl\Tenancy\Database\Models\Tenant::create(['id' => 'demo']);
>>> $tenant->domains()->create(['domain' => 'demo.localhost']);
```

#### Step 6: Start the Application
```bash
# Development server
php artisan serve --host=0.0.0.0 --port=8000

# Or configure with web server (Apache/Nginx)
```

## 🏗 Architecture Overview

### Multi-Tenant Structure
The platform uses a multi-tenant architecture where:
- **Central Domain**: Main marketplace and admin functions
- **Tenant Domains**: Individual coaching institute websites
- **Shared Database**: With tenant isolation using tenant_id
- **Separate Databases**: Option for complete data separation per tenant

### Directory Structure
```
coaching-saas-platform/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/           # Admin dashboard controllers
│   │   ├── Tenant/          # Tenant-specific controllers
│   │   └── MainController.php # Central marketplace controller
│   ├── Models/              # Eloquent models
│   └── Providers/           # Service providers including TenancyServiceProvider
├── database/
│   ├── migrations/          # Database schema migrations
│   └── seeders/            # Sample data seeders
├── resources/
│   ├── views/
│   │   ├── admin/          # Admin dashboard views
│   │   ├── tenant/         # Tenant website views
│   │   ├── main/           # Central marketplace views
│   │   └── layouts/        # Shared layout templates
│   └── css/                # TailwindCSS styles
├── routes/
│   ├── web.php             # Central domain routes
│   └── tenant.php          # Tenant domain routes
└── config/
    └── tenancy.php         # Multi-tenancy configuration
```

## 🎨 User Interface

### Design System
- **Framework**: TailwindCSS for utility-first styling
- **Components**: Custom Blade components for reusability
- **Responsive**: Mobile-first design approach
- **Accessibility**: WCAG 2.1 compliant interface elements
- **Color Scheme**: Customizable per tenant with primary/secondary colors

### Admin Dashboard Features
- **Modern Sidebar Navigation**: Collapsible sidebar with role-based menu items
- **Statistics Cards**: Real-time metrics display
- **Data Tables**: Sortable and searchable data grids
- **Form Components**: Consistent form styling and validation
- **Modal Dialogs**: For quick actions and confirmations
- **Notification System**: Toast notifications for user feedback

## 🔐 Security Features

- **Authentication**: Laravel Breeze with secure password hashing
- **Authorization**: Role-based access control (Admin, Teacher, Student)
- **CSRF Protection**: Built-in CSRF token validation
- **Data Validation**: Server-side validation for all inputs
- **Tenant Isolation**: Complete data separation between tenants
- **File Upload Security**: Secure file handling and storage

## 📊 Database Schema

### Core Tables
- `users` - System users (admins, teachers, students)
- `coaching_institutes` - Institute information and settings
- `roles` - User roles and permissions
- `courses` - Course catalog and details
- `assignments` - Assignment management
- `notifications` - System notifications
- `tenant_settings` - Tenant-specific configurations

### Multi-Tenancy Tables
- `tenants` - Tenant information
- `domains` - Domain to tenant mapping
- `tenant_settings` - Tenant-specific settings

## 🚀 Deployment

### Production Deployment
1. **Server Requirements**
   - PHP 8.1+ with required extensions
   - Web server (Apache/Nginx)
   - Database server (MySQL/PostgreSQL recommended for production)
   - Redis (optional, for caching and sessions)

2. **Environment Setup**
   ```bash
   # Set production environment
   APP_ENV=production
   APP_DEBUG=false
   
   # Configure database
   DB_CONNECTION=mysql
   DB_HOST=your-database-host
   DB_DATABASE=your-database-name
   DB_USERNAME=your-database-user
   DB_PASSWORD=your-database-password
   
   # Configure cache and sessions
   CACHE_DRIVER=redis
   SESSION_DRIVER=redis
   QUEUE_CONNECTION=redis
   ```

3. **Optimization Commands**
   ```bash
   # Optimize for production
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan optimize
   
   # Set up queue worker
   php artisan queue:work --daemon
   ```

## 🧪 Testing

### Running Tests
```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature

# Run with coverage
php artisan test --coverage
```

## 📈 Performance Optimization

### Caching Strategy
- **Application Cache**: Redis for application-level caching
- **Database Query Caching**: Eloquent query result caching
- **View Caching**: Compiled Blade template caching
- **Route Caching**: Cached route definitions for production

### Database Optimization
- **Indexing**: Proper database indexes for frequently queried columns
- **Query Optimization**: Eager loading to prevent N+1 queries
- **Connection Pooling**: Database connection optimization

## 🔧 Configuration

### Multi-Tenancy Configuration
Edit `config/tenancy.php` to customize:
- Central domains
- Tenant identification method
- Database configuration
- Bootstrapper settings

### Application Settings
Key configuration files:
- `.env` - Environment variables
- `config/app.php` - Application settings
- `config/database.php` - Database configuration
- `config/mail.php` - Email configuration

## 📚 API Documentation

### REST API Endpoints
The platform provides RESTful APIs for:
- Institute management
- Student enrollment
- Course management
- Assignment submission
- Notification delivery

### Authentication
API authentication uses Laravel Sanctum for secure token-based access.

## 🤝 Contributing

### Development Setup
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Submit a pull request

### Code Standards
- Follow PSR-12 coding standards
- Use meaningful variable and method names
- Add PHPDoc comments for all methods
- Write tests for new features

## 📄 License

This project is licensed under the MIT License. See the LICENSE file for details.

## 🆘 Support

### Documentation
- [Installation Guide](docs/installation.md)
- [API Documentation](docs/api.md)
- [Deployment Guide](docs/deployment.md)
- [Troubleshooting](docs/troubleshooting.md)

### Community
- GitHub Issues for bug reports
- Discussions for feature requests
- Wiki for additional documentation

## 🎯 Roadmap

### Upcoming Features
- **Mobile Applications**: Native iOS and Android apps
- **Advanced Analytics**: Detailed reporting and insights
- **Payment Integration**: Stripe/PayPal for fee collection
- **Video Conferencing**: Integrated online classes
- **AI-Powered Features**: Automated grading and recommendations
- **Multi-Language Support**: Internationalization
- **Advanced Notifications**: SMS and push notifications
- **Backup and Recovery**: Automated data backup solutions

### Version History
- **v1.0.0**: Initial release with core features
- **v1.1.0**: Enhanced admin dashboard and reporting
- **v1.2.0**: Mobile responsiveness improvements
- **v2.0.0**: Advanced multi-tenancy and performance optimizations

---

**Built with ❤️ using Laravel 12 and modern web technologies**

For more information, visit our [documentation](docs/) or contact support.
