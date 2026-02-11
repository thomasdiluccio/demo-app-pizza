# 🍕 Artisan Pizza Co. - Demo Application

A modern, full-featured Laravel 12 demonstration application designed for testing and evaluating PaaS (Platform as a Service) deployment workflows and onboarding experiences.

## 📋 Purpose

This is a **demo application** specifically built to test the onboarding flow, deployment process, and developer experience of major cloud platform providers including:

- Heroku
- AWS Elastic Beanstalk
- Google Cloud Platform (App Engine)
- Microsoft Azure
- DigitalOcean App Platform
- Platform.sh / Upsun
- Laravel Forge
- Laravel Vapor
- And other PaaS providers

The application provides a realistic, production-ready codebase with common features found in real-world applications, making it ideal for evaluating deployment complexity, performance, and platform capabilities.

## ✨ Features

### Core Functionality
- **Pizza Catalog**: Browse a curated collection of 12 artisan pizzas
- **Individual Pizza Pages**: Detailed view for each pizza with comprehensive information
- **Ingredient Filtering**: Click any ingredient to discover all pizzas containing it
- **Responsive Design**: Beautiful, modern UI that works seamlessly on all devices
- **Dark Mode Support**: Full dark mode implementation throughout the application

### Technical Features
- **Laravel 12**: Latest Laravel framework with modern conventions
- **Database**: PostgreSQL/MySQL compatible with Eloquent ORM
- **JSON Fields**: Efficient storage and querying of ingredient arrays
- **Image Management**: Local image storage with download utility
- **Tailwind CSS**: Utility-first CSS framework for beautiful, responsive design
- **Livewire & Flux UI**: Modern component library for interactive UI elements
- **Authentication**: Full authentication system (Laravel Breeze)
- **Testing**: Comprehensive test suite with 54+ tests

### Developer Experience Features
- **Database Seeders**: Pre-populated data for immediate testing
- **Factories**: Test data generation for development
- **Artisan Commands**: Custom commands for common tasks
- **Code Formatting**: Laravel Pint for consistent code style
- **Type Safety**: Full PHP 8.5 type declarations

## 🚀 Quick Start

### Prerequisites

- PHP 8.5 or higher
- Composer
- Node.js & NPM
- Database (PostgreSQL, MySQL, or SQLite)

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd demo-app-pizza
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**
   ```bash
   npm install
   ```

4. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**

   Edit `.env` and set your database credentials:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=pizza_demo
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run migrations and seed data**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Download pizza images**
   ```bash
   php artisan pizzas:download-images
   ```

8. **Build assets**
   ```bash
   npm run build
   ```

9. **Start the development server**
   ```bash
   php artisan serve
   ```

10. **Visit the application**

    Open [http://localhost:8000](http://localhost:8000) in your browser

## 🛠️ Development

### Running in Development Mode

For active development with hot module replacement:

```bash
# Terminal 1: Start Laravel development server
php artisan serve

# Terminal 2: Start Vite development server
npm run dev
```

Or use the convenient command:

```bash
composer run dev
```

### Database Management

**Reset database from scratch:**
```bash
php artisan migrate:fresh --seed
```

**Reseed data only:**
```bash
php artisan db:seed --force
```

**Reseed pizzas only:**
```bash
php artisan db:seed --class=PizzaSeeder --force
```

### Running Tests

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --filter=Pizza

# Run with coverage (requires Xdebug/PCOV)
php artisan test --coverage
```

### Code Quality

**Format code:**
```bash
vendor/bin/pint
```

**Format only modified files:**
```bash
vendor/bin/pint --dirty
```

## 📦 Tech Stack

### Backend
- **Framework**: Laravel 12
- **PHP**: 8.5.1
- **Database**: PostgreSQL/MySQL (supports SQLite for testing)
- **Testing**: Pest 4 with browser testing capabilities

### Frontend
- **CSS Framework**: Tailwind CSS
- **Component Library**: Livewire Flux (Free)
- **JavaScript Framework**: Livewire 4
- **Build Tool**: Vite
- **Fonts**: Inter (via Bunny Fonts)

### DevOps & Deployment
- **Code Formatting**: Laravel Pint
- **Package Manager**: Composer (PHP), NPM (JavaScript)
- **Asset Compilation**: Vite

## 📁 Project Structure

```
demo-app-pizza/
├── app/
│   ├── Console/Commands/
│   │   └── DownloadPizzaImages.php    # Image download utility
│   ├── Models/
│   │   └── Pizza.php                   # Pizza Eloquent model
│   └── ...
├── database/
│   ├── factories/
│   │   └── PizzaFactory.php            # Test data factory
│   ├── migrations/
│   │   └── *_create_pizzas_table.php   # Pizza table schema
│   └── seeders/
│       └── PizzaSeeder.php             # Production seed data
├── public/
│   └── images/
│       └── pizzas/                     # Local pizza images
├── resources/
│   ├── css/
│   │   └── app.css                     # Tailwind styles
│   ├── js/
│   │   └── app.js                      # JavaScript entry
│   └── views/
│       ├── welcome.blade.php           # Homepage/catalog
│       ├── pizza/
│       │   └── show.blade.php          # Pizza detail page
│       └── ingredients/
│           └── show.blade.php          # Ingredient filter page
├── routes/
│   └── web.php                         # Application routes
└── tests/
    ├── Feature/
    │   └── PizzaCatalogTest.php        # Feature tests
    └── Unit/
        └── PizzaTest.php               # Unit tests
```

## 🎯 Use Cases for PaaS Testing

This application is ideal for evaluating:

### Deployment Workflows
- ✅ Initial app deployment speed
- ✅ Environment variable configuration
- ✅ Database provisioning and migration
- ✅ Static asset compilation and serving
- ✅ Application scaling capabilities

### Platform Features
- ✅ Database addon integration
- ✅ File storage handling
- ✅ Custom build commands
- ✅ Environment detection
- ✅ Logging and monitoring integration

### Developer Experience
- ✅ CLI tools and workflows
- ✅ Git-based deployment
- ✅ Preview environments
- ✅ Database management tools
- ✅ Rollback capabilities

### Performance Testing
- ✅ Page load times
- ✅ Database query performance
- ✅ Asset delivery (images, CSS, JS)
- ✅ Response times under load

## 🌐 Deployment Checklist

When deploying to a new PaaS provider, ensure:

- [ ] Environment variables are properly configured
- [ ] Database is provisioned and accessible
- [ ] `php artisan migrate:fresh --seed` runs successfully
- [ ] `php artisan pizzas:download-images` downloads images
- [ ] `npm run build` compiles assets
- [ ] Static files in `/public` are served correctly
- [ ] Application URL is accessible
- [ ] Database connections work
- [ ] Images display properly

## 📸 Application Preview

The application features:

- **Homepage**: Beautiful grid of 12 pizzas with images, descriptions, and clickable ingredient tags
- **Pizza Detail Pages**: Comprehensive view with ingredients, features, and ordering CTA
- **Ingredient Filter Pages**: Dynamic filtering showing all pizzas with a specific ingredient
- **Modern UI**: Gradient designs, smooth animations, and professional typography
- **Responsive**: Mobile-first design that scales beautifully to desktop

## 🔧 Configuration

### Image Storage

Pizza images are stored locally in `public/images/pizzas/`. To use custom images:

1. Replace images in the directory
2. Maintain the same filenames
3. Use 800x800px square images (recommended)
4. Format: JPG (optimized for web)

### Database

The application uses a single `pizzas` table with the following schema:

- `id`: Primary key
- `name`: Pizza name
- `description`: Detailed description
- `ingredients`: JSON array of ingredients
- `image_url`: Path to pizza image
- `created_at`, `updated_at`: Timestamps

## 🤝 Contributing

This is a demo application for PaaS testing. If you'd like to suggest improvements:

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## 📄 License

This project is open-source and available for testing and evaluation purposes.

## 🙋‍♂️ Support

This is a demonstration application. For Laravel support, please refer to the [Laravel documentation](https://laravel.com/docs).

## 🎓 Learning Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Livewire Documentation](https://livewire.laravel.com)
- [Pest Documentation](https://pestphp.com)

---

**Built with Laravel 12** | **Designed for PaaS Testing** | **Production-Ready Demo Application**
