# Suntoyo POS Catalog System - Setup Guide

## Prerequisites
- Docker & Docker Compose installed
- Git

## Development Setup

### Option 1: Using Docker Compose (Recommended)

1. Clone repository dan setup environment:
```bash
cd suntoyo
cp .env.example .env
cp .env.local.example .env.local
```

2. Build dan start containers:
```bash
docker-compose up -d
```

3. Wait untuk semua services running (sekitar 30 detik)

4. Run migrations dan seeders:
```bash
docker-compose exec api php artisan migrate --seed
```

5. Create storage symlink:
```bash
docker-compose exec api php artisan storage:link
```

6. Access aplikasi:
   - Frontend: http://localhost:3000
   - API: http://localhost:8010/api
   - Database: localhost:5434 (pgAdmin atau DBeaver)

### Option 2: Local Setup (Development)

1. Install PHP 8.2+, Node 18+, PostgreSQL 15+

2. Setup environment:
```bash
cp .env.example .env
cp .env.local.example .env.local
```

3. Update .env untuk local database:
```
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=suntoyo_pos
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

4. Install dependencies:
```bash
composer install
npm install
```

5. Setup Laravel:
```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

6. Run dev servers:
```bash
# Terminal 1 - Backend
php artisan serve

# Terminal 2 - Frontend
npm run dev
```

Access: http://localhost:3000

## Database

- **Host:** localhost
- **Port:** 5434 (Docker) / 5432 (Local)
- **Database:** suntoyo_pos
- **Username:** postgres
- **Password:** secret

## File Storage

- Upload path: `storage/app/public/items/`
- Access URL: `/storage/items/{filename}`
- Max file size: 2MB per image

## API Documentation

### Items
- `GET /api/items` - List items (with pagination, search, filter)
- `POST /api/items` - Create item
- `GET /api/items/{id}` - Get item detail
- `PUT /api/items/{id}` - Update item
- `DELETE /api/items/{id}` - Delete item (soft delete)
- `PATCH /api/items/{id}/toggle` - Toggle active/inactive status

### Categories
- `GET /api/categories` - List all categories
- `POST /api/categories` - Create category
- `PUT /api/categories/{id}` - Update category
- `DELETE /api/categories/{id}` - Delete category

### Catalog (Public)
- `GET /api/catalog` - List active items (guest view)
- `GET /api/catalog/{id}` - Get item detail (guest view)

## Frontend Routes

- `/` - Catalog view (guest)
- `/catalog` - Catalog view (guest)
- `/admin/dashboard` - Admin items management
- `/admin/categories` - Admin categories management

## Useful Commands

### Docker
```bash
# View logs
docker-compose logs -f api
docker-compose logs -f frontend

# Stop all
docker-compose down

# Stop with volume cleanup
docker-compose down -v

# Rebuild
docker-compose build --no-cache
```

### Laravel Artisan
```bash
php artisan migrate          # Run migrations
php artisan migrate:reset    # Reset database
php artisan seed             # Run seeders
php artisan storage:link     # Create storage symlink
php artisan tinker           # Interactive shell
```

### Database (PostgreSQL)
```bash
# Connect to container
docker-compose exec postgres psql -U postgres -d suntoyo_pos

# Or via pgAdmin (web UI)
# Access pgAdmin if added to docker-compose
```

## Troubleshooting

### Ports already in use
- Frontend: Change port in `vite.config.js` (line 15)
- API: Change port in `docker-compose.yml` and `.env`
- PostgreSQL: Change port in `docker-compose.yml`

### Permission denied on storage
```bash
docker-compose exec api chmod -R 775 storage bootstrap/cache
```

### Database connection refused
- Ensure PostgreSQL container is running: `docker-compose ps`
- Check container logs: `docker-compose logs postgres`

### Hot reload not working
- Restart frontend: `docker-compose restart frontend`
- Or rebuild: `docker-compose down` then `docker-compose up -d`

## Production Deployment

See `docker-compose.prod.yml` for production setup (not included in this MVP).

---

**Status:** MVP Phase 1
**Last Updated:** 2026-12-21
