# Suntoyo POS Catalog System

Aplikasi Katalog Item Point Of Sales (POS) untuk Suntoyo Indonesia.

## 🚀 Tech Stack

- **Backend:** Laravel 12 (PHP 8.2+)
- **Frontend:** React 18 + Vite
- **Styling:** Tailwind CSS 4 (Glassmorphism UI)
- **Database:** PostgreSQL 15
- **Containerization:** Docker + Docker Compose

## 📋 Features

### Admin Features
- ✅ CRUD Item (Create, Read, Update, Delete)
- ✅ Upload & manage item images (JPG/PNG, max 2MB)
- ✅ Search items by name
- ✅ Filter items by category
- ✅ Toggle item status (active/inactive)
- ✅ Pagination (10, 25, 50 per page)
- ✅ Category management
- ✅ Form validation with error messages

### Guest/Public Features
- ✅ View catalog (active items only)
- ✅ Search & filter products
- ✅ View product details
- ✅ Glassmorphism card design

## 🎨 Design

- **Primary Color:** Red (#E30613) - Suntoyo brand
- **UI Style:** Glassmorphism with blur effects
- **Responsive:** Mobile-friendly layout

## 📦 Installation

See [SETUP.md](./SETUP.md) for detailed setup instructions.

### Quick Start (Docker)

```bash
# 1. Setup environment
cp .env.example .env

# 2. Start services
docker-compose up -d

# 3. Run migrations
docker-compose exec api php artisan migrate --seed
docker-compose exec api php artisan storage:link

# 4. Access
# Frontend: http://localhost:3000
# API: http://localhost:8010/api
```

## 🗂️ Project Structure

```
suntoyo/
├── app/                          # Laravel backend
│   ├── Http/Controllers/Api/     # API controllers
│   ├── Models/                   # Eloquent models
│   └── Http/Requests/            # Form validation
├── database/
│   ├── migrations/               # Database migrations
│   ├── seeders/                  # Database seeders
│   └── factories/                # Model factories
├── resources/
│   ├── css/                      # Global styles
│   └── js/                       # React frontend
│       ├── components/           # Reusable components
│       ├── pages/                # Page components
│       ├── hooks/                # Custom React hooks
│       └── services/             # API services
├── routes/
│   └── api.php                   # API routes
├── docker-compose.yml            # Docker configuration
└── vite.config.js               # Vite configuration
```

## 🔗 API Endpoints

### Items (Admin)
- `GET /api/items` - List items
- `POST /api/items` - Create item
- `GET /api/items/{id}` - Get item
- `PUT /api/items/{id}` - Update item
- `DELETE /api/items/{id}` - Delete item
- `PATCH /api/items/{id}/toggle` - Toggle status

### Categories (Admin)
- `GET /api/categories` - List categories
- `POST /api/categories` - Create category
- `PUT /api/categories/{id}` - Update category
- `DELETE /api/categories/{id}` - Delete category

### Catalog (Public)
- `GET /api/catalog` - List active items
- `GET /api/catalog/{id}` - Get item detail

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter ItemControllerTest
```

## 📝 Database Schema

### Categories
- id (bigint)
- name (string, unique)
- description (text, nullable)
- timestamps

### Items
- id (bigint)
- category_id (FK to categories)
- name (string, max 100)
- brand (string, max 50)
- type (string, max 50)
- description (text, max 500, nullable)
- specification (json, nullable)
- image_path (string, nullable)
- is_active (boolean, default true)
- soft deletes
- timestamps

## 🛠️ Development

```bash
# Backend (Laravel)
php artisan serve

# Frontend (React)
npm run dev

# Watch logs
docker-compose logs -f
```

## 📄 License

MIT License - Suntoyo Indonesia

## 👥 Credits

- **Brand:** Suntoyo Indonesia
- **Tech Stack:** Laravel 12 + React 18 + PostgreSQL
- **UI Design:** Glassmorphism with Tailwind CSS

---

**Version:** 1.0.0 (MVP Phase 1)  
**Last Updated:** December 21, 2026
