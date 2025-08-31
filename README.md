# 🗳️ E-Voting System - Laravel Livewire

Sistem e-voting berbasis token yang dibangun dengan Laravel 12, Livewire, dan Tailwind CSS. Mendukung multi-role, exact candidate selection, dan real-time voting management.

## 📋 Table of Contents

- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Usage](#-usage)
- [User Roles](#-user-roles)
- [API Endpoints](#-api-endpoints)
- [Database Schema](#-database-schema)
- [Contributing](#-contributing)
- [License](#-license)

## ✨ Features

### 🎯 Core Features
- **Token-Based Voting** - Secure voting menggunakan unique tokens
- **Exact Candidate Selection** - Pemilih harus memilih tepat sesuai jumlah yang ditentukan
- **Multi-Role System** - Superadmin, Admin, dan Election Admin
- **Real-time Dashboard** - Live voting statistics dan analytics
- **Responsive Design** - Mobile-friendly interface dengan Tailwind CSS
- **Card Click Selection** - Enhanced UX dengan clickable candidate cards

### 🔐 Security Features
- **Token Validation** - Server-side dan client-side validation
- **Role-based Access Control** - Protected routes berdasarkan user role
- **CSRF Protection** - Built-in Laravel CSRF protection
- **Input Sanitization** - Secure form handling
- **Audit Trail** - Complete voting history tracking

### 📊 Management Features
- **Election Management** - Create, edit, delete elections
- **Candidate Management** - Upload photos, manage candidate data
- **Token Generation** - Bulk token generation dengan export
- **Reporting System** - Comprehensive voting reports
- **Results Dashboard** - Real-time results dengan charts

## 🛠️ Tech Stack

- **Backend**: Laravel 12.26.4, PHP 8.4.11
- **Frontend**: Livewire 3.x, Tailwind CSS 3.x
- **Database**: SQLite (development), MySQL/PostgreSQL (production)
- **Authentication**: Laravel Breeze
- **File Storage**: Laravel Storage with Symbolic Links
- **Build Tools**: Vite
- **Package Manager**: Composer, NPM

## 🚀 Installation

### Prerequisites
- PHP 8.4+ dengan extensions: sqlite3, fileinfo, mbstring
- Composer 2.x
- Node.js 18+ dan NPM
- Git

### Step-by-step Installation

1. **Clone Repository**
```bash
git clone <repository-url>
cd evoting
```

2. **Install Dependencies**
```bash
# PHP dependencies
composer install

# Node.js dependencies
npm install
```

3. **Environment Setup**
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

4. **Database Setup**
```bash
# Run migrations
php artisan migrate

# Seed database dengan sample data
php artisan db:seed
```

5. **Storage Setup**
```bash
# Create symbolic link untuk storage
php artisan storage:link
```

6. **Build Assets**
```bash
# Development build
npm run dev

# Or production build
npm run build
```

7. **Start Development Server**

**Option A: Local Development (Traditional)**
```bash
# Laravel server
php artisan serve

# Vite development server (in separate terminal)
npm run dev
```

**Option B: Docker Development (Recommended)**
```bash
# Quick setup with script
./deploy-local.sh

# Or manual setup
docker-compose build
docker-compose up -d
docker-compose exec app php artisan migrate:refresh --seed --force
```

Access the application at: http://localhost:8000

## ⚙️ Configuration

### Environment Variables

```env
# Application
APP_NAME="E-Voting System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database (SQLite for local)
DB_CONNECTION=sqlite
DB_DATABASE=/var/www/html/database/database.sqlite
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite

# File Storage
FILESYSTEM_DISK=local
```

### Default Users

Setelah seeding, Anda dapat login dengan:

**Superadmin:**
- Email: `superadmin@evoting.com`
- Password: `password`

**Admin:**
- Email: `admin@evoting.com`
- Password: `password`

## 📖 Usage

### 1. Setup Election

1. Login sebagai Superadmin
2. Navigate ke **Elections** → **Create New**
3. Fill election details:
   - Title dan Description
   - Start/End Date
   - **Exact Candidates to Select** (contoh: 3 kandidat)
4. Save election

### 2. Add Candidates

1. Pada election page, klik **Manage Candidates**
2. Add candidates dengan foto dan deskripsi
3. Set order number untuk setiap candidate

### 3. Generate Tokens

1. Klik **Manage Tokens**
2. Generate tokens sesuai jumlah pemilih
3. Download atau print tokens

### 4. Voting Process

1. Pemilih akses `/elections/{id}/vote`
2. Input token untuk verifikasi
3. **Select exact number** of candidates (sesuai requirement)
4. Submit vote

### 5. View Results

1. Access **Results** page untuk real-time results
2. Generate **Reports** untuk detailed analytics
3. Export data dalam format yang diinginkan

## 👥 User Roles

### 🔴 Superadmin
- Full system access
- Create/edit/delete elections
- Manage all users dan admins
- Global system settings
- View all statistics

### 🟡 Admin
- Manage assigned elections
- Add/edit candidates
- Generate dan manage tokens
- View election results
- Limited to assigned elections

### 🟢 Election Admin
- Similar dengan Admin
- Specific election management
- Candidate dan token management
- Reporting access

## 🔌 API Endpoints

### Authentication
```
POST /login - User login
POST /logout - User logout
```

### Voting
```
POST /elections/{id}/verify-token - Token verification
POST /elections/{id}/vote - Submit vote
GET /elections/{id}/vote - Voting page
```

### Management (Protected)
```
GET /elections - List elections
POST /elections - Create election
PUT /elections/{id} - Update election
DELETE /elections/{id} - Delete election

GET /elections/{id}/candidates - List candidates
POST /elections/{id}/candidates - Add candidate
PUT /candidates/{id} - Update candidate
DELETE /candidates/{id} - Delete candidate

GET /elections/{id}/tokens - List tokens
POST /elections/{id}/tokens/generate - Generate tokens
GET /elections/{id}/tokens/print - Print tokens

GET /elections/{id}/votes/results - View results
GET /elections/{id}/votes/report - Generate report
```

## 🗄️ Database Schema

### Key Tables

**elections**
- id, title, description
- start_date, end_date
- max_candidates_per_vote (exact selection)
- status, created_by

**candidates**
- id, election_id, name, description
- photo, order_number

**tokens**
- id, election_id, token_code
- is_used, used_at

**votes**
- id, election_id, token_id
- voted_at, created_at

**vote_candidates** (pivot)
- vote_id, candidate_id

### Relationships
- Election → hasMany → Candidates, Tokens, Votes
- Vote → belongsToMany → Candidates
- User → belongsToMany → Elections (election_admins)

## 🎨 Frontend Features

### Responsive Design
- Mobile-first approach
- Responsive grid layouts
- Touch-friendly interfaces
- Progressive enhancement

### Interactive Elements
- **Card Click Selection** - Click anywhere on candidate card
- **Real-time Counters** - Live selection progress
- **Visual Feedback** - Hover effects dan animations
- **Progress Bars** - Color-coded progress indicators

### Accessibility
- Semantic HTML structure
- ARIA labels dan roles
- Keyboard navigation support
- Screen reader friendly

## 🔧 Development

### Code Structure
```
app/
├── Http/Controllers/     # API dan Web Controllers
├── Models/              # Eloquent Models
├── Livewire/           # Livewire Components
└── Middleware/         # Custom Middleware

resources/
├── views/
│   ├── livewire/       # Livewire Blade Templates
│   ├── layouts/        # Layout Components
│   └── components/     # Reusable Components
├── css/                # Tailwind CSS
└── js/                 # JavaScript Assets

database/
├── migrations/         # Database Migrations
└── seeders/           # Database Seeders
```

### Testing
```bash
# Run tests
php artisan test

# Run with coverage
php artisan test --coverage
```

### Code Style
```bash
# Laravel Pint untuk code formatting
./vendor/bin/pint

# PHP CS Fixer
./vendor/bin/php-cs-fixer fix
```

## 🚀 Deployment

### VPS/GCE Deployment dengan Docker

#### Prerequisites
- VPS atau Google Compute Engine instance dengan Ubuntu/Debian
- Docker dan Docker Compose terinstall
- Git terinstall
- Port 80, 5432 (PostgreSQL) terbuka

#### Quick Deployment

1. **Clone repository:**
```bash
git clone <repository-url>
cd evoting
```

2. **Setup environment:**
```bash
cp .env.example .env
# Edit .env file dengan kredensial database dan pengaturan aplikasi
nano .env
```

Pengaturan penting di `.env`:
```env
APP_NAME="E-Voting System"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://your-server-ip

DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=evoting_db
DB_USERNAME=evoting_user
DB_PASSWORD=your_secure_password

CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

3. **Deploy dengan script otomatis:**
```bash
./deploy.sh
```

#### Manual Deployment

1. **Build dan jalankan containers:**
```bash
docker-compose build
docker-compose up -d
```

2. **Setup Laravel:**
```bash
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --force
docker-compose exec app php artisan db:seed --force
docker-compose exec app php artisan config:cache
```

3. **Set permissions:**
```bash
docker-compose exec app chown -R www-data:www-data storage bootstrap/cache
```

#### Post-Deployment

- **Web Interface:** `http://your-server-ip`
- **Default Admin:** admin@example.com / password
- **Database:** PostgreSQL pada port 5432
- **Redis:** Tersedia pada port 6379

#### Maintenance Commands

```bash
# View logs
docker-compose logs -f app

# Restart services
docker-compose restart

# Stop application
docker-compose down

# Update application
git pull
docker-compose build
docker-compose up -d
```

### Struktur Docker

- **app**: Laravel application dengan Apache
- **postgres**: Database PostgreSQL 15
- **redis**: Cache dan session storage

### Security Notes

- Ganti password default di `.env`
- Setup firewall untuk membatasi akses port
- Gunakan HTTPS untuk production
- Backup database secara berkala

### Production Setup

1. **Environment**
```env
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=pgsql
```

2. **Optimization**
```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

3. **Security**
```bash
# Generate new application key
php artisan key:generate

# Set proper permissions
chmod -R 755 storage bootstrap/cache
```

## 🤝 Contributing

1. Fork repository
2. Create feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push branch (`git push origin feature/amazing-feature`)
5. Open Pull Request

### Contribution Guidelines
- Follow PSR-12 coding standards
- Write tests untuk new features
- Update documentation
- Use conventional commit messages

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- Laravel Framework Team
- Livewire Team
- Tailwind CSS Team
- Open source community

## 📞 Support

Untuk support dan pertanyaan:
- Create an issue di GitHub repository
- Email: support@evoting-system.com
- Documentation: [Wiki](../../wiki)

---

**Built with ❤️ using Laravel Livewire**

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
