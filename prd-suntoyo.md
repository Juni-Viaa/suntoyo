# PRD: Aplikasi Katalog Item Point Of Sales (POS)

## Ringkasan Eksekutif

**Tujuan:** Membangun sistem manajemen katalog item untuk POS yang memungkinkan admin mengelola produk dengan kategori, spesifikasi, gambar, dan fitur pencarian/filter.

**Pengguna Utama:** Admin (hanya admin yang dapat mengelola) + Guest (view-only untuk melihat katalog)

**Platform:** Web (Laravel 12 + Blade Template + MySQL + XAMPP)

**Brand:** Suntoyo Indonesia

**Theme:** Red (#E30613) & White dengan Glassmorphism UI

**Timeline:** Fase 1 MVP

---

## 1. Visi & Tujuan

### Visi
Menyediakan platform manajemen katalog produk POS yang intuitif, efisien, dan scalable untuk memudahkan admin dalam mengelola inventory dengan detail lengkap.

### Tujuan Bisnis
1. Memberikan dashboard lengkap untuk mengelola semua item POS
2. Meningkatkan efisiensi pencarian dan filtering produk
3. Menyediakan akses view-only untuk guest/kasir untuk melihat katalog

---

## 2. Authentication & Authorization

### Authentication Requirements
- **Login System:** Admin harus login dengan email & password sebelum akses dashboard
  - AC-AUTH-001: Login page dengan email dan password input
  - AC-AUTH-002: Remember me checkbox (optional, untuk 30 hari)
  - AC-AUTH-003: Validasi email format dan password minimal 8 karakter
  - AC-AUTH-004: Error message jika email/password salah
  - AC-AUTH-005: Redirect ke login jika session expired

- **User Management:** Admin user creation & verification
  - AC-AUTH-006: Seed database dengan 1 default admin (email: admin@suntoyo.com, password: admin123)
  - AC-AUTH-007: Admin dapat register user baru (future phase)
  - AC-AUTH-008: Password hashing dengan bcrypt

### Authorization Requirements
- **Role-Based Access Control:** Admin vs Guest
  - AC-AUTH-009: Admin dengan is_admin=true dapat akses /admin/* routes
  - AC-AUTH-010: Non-admin/guest tidak bisa akses admin dashboard
  - AC-AUTH-011: Redirect ke login jika akses /admin tanpa authenticated
  - AC-AUTH-012: Redirect ke home jika authenticated user try akses admin tapi bukan admin
  - AC-AUTH-013: Guest dapat akses /catalog routes (public)
  - AC-AUTH-014: Logout functionality (destroy session)

### Session Management
- AC-AUTH-015: Session timeout 120 menit (default Laravel)
- AC-AUTH-016: CSRF protection di semua form submissions
- AC-AUTH-017: Password hashing: bcrypt dengan rounds 12

---

## 3. User Stories & Requirement

### Admin
- **US-000:** Sebagai admin, saya ingin login dengan credentials saya, sehingga hanya admin terauthorisasi yang dapat mengakses dashboard.
  - AC-AUTH-LOGIN-001: Login form dengan email & password
  - AC-AUTH-LOGIN-002: Remember me checkbox
  - AC-AUTH-LOGIN-003: Validasi email format dan password
  - AC-AUTH-LOGIN-004: Error message untuk invalid credentials
  - AC-AUTH-LOGIN-005: Redirect ke dashboard setelah successful login
  - AC-AUTH-LOGIN-006: Logout button di navbar

- **US-001:** Sebagai admin, saya ingin membuat item baru dengan nama, merek, tipe, deskripsi, spesifikasi, kategori, dan gambar, sehingga katalog produk terisi lengkap.
  - AC-001: Dapat input nama (required, max 100 char)
  - AC-002: Dapat input merek/brand (required, max 50 char)
  - AC-003: Dapat input tipe/model (required, max 50 char)
  - AC-004: Dapat input deskripsi (optional, max 500 char)
  - AC-005: Dapat input spesifikasi (optional, format JSON untuk detail teknis)
  - AC-006: Dapat pilih kategori dari dropdown (required)
  - AC-007: Dapat upload gambar (jpg, png, max 2MB)
  - AC-008: Form validation menampilkan error message yang jelas

- **US-002:** Sebagai admin, saya ingin melihat daftar semua item dalam katalog, sehingga saya bisa mengelola inventory dengan mudah.
  - AC-009: Tampilkan tabel dengan kolom: nama, merek, tipe, kategori, gambar thumbnail, status (active/inactive), aksi (edit/hapus/toggle status)
  - AC-010: Implementasi pagination (10, 25, 50 items per halaman)
  - AC-011: Tampilkan total item di halaman
  - AC-012: Toggle button untuk activate/deactivate item per row

- **US-003:** Sebagai admin, saya ingin mencari dan filter item berdasarkan nama dan kategori, sehingga menemukan item spesifik dengan cepat.
  - AC-010: Search box untuk mencari berdasarkan nama (real-time atau form submit)
  - AC-011: Filter dropdown berdasarkan kategori
  - AC-012: Clear filter button untuk reset semua filter
  - AC-013: Kombinasi search + filter berjalan bersamaan

- **US-004:** Sebagai admin, saya ingin mengedit item yang sudah ada, sehingga data dapat di-update sesuai kebutuhan.
  - AC-015: Modal/form edit dengan pre-fill data item
  - AC-016: Dapat update semua field (nama, merek, tipe, deskripsi, spesifikasi, kategori, gambar)
  - AC-017: Validasi form sama seperti create
  - AC-018: Success message setelah update
  - AC-019: Toggle status (active/inactive) dari form edit

- **US-005:** Sebagai admin, saya ingin menghapus item dari katalog, sehingga inventory tetap akurat.
  - AC-020: Konfirmasi dialog sebelum hapus
  - AC-021: Soft delete atau hard delete (sesuai requirement)
  - AC-022: Success message setelah hapus

- **US-006:** Sebagai admin, saya ingin mengelola kategori item, sehingga items dapat diorganisir dengan baik.
  - AC-023: CRUD kategori (Create, Read, Update, Delete)
  - AC-024: Kategori tidak boleh kosong (at least 1 kategori harus ada)
  - AC-025: Validasi unique kategori name

### Guest / Kasir
- **US-007:** Sebagai guest, saya ingin melihat katalog semua item tanpa bisa edit, sehingga dapat referensi produk yang tersedia.
  - AC-026: Tampilkan grid/list view produk dengan glassmorphism card
  - AC-027: Dapat melihat detail item (nama, merek, tipe, deskripsi, spesifikasi, gambar)
  - AC-028: Tidak ada tombol edit/hapus/status toggle untuk guest
  - AC-029: Dapat search dan filter seperti admin (hanya view, tidak edit)
  - AC-030: Hanya tampilkan item dengan status active

---

## 3. Data Model

### Entity: User
```
id (UUID/auto-increment)
name (string, required)
email (string, unique, required)
password (string, hashed with bcrypt)
is_admin (boolean, default: false)
email_verified_at (timestamp, nullable)
remember_token (string, nullable)
created_at
updated_at
```

### Entity: Category
```
id (UUID/auto-increment)
name (string, unique, required)
description (text, optional)
created_at
updated_at
```

### Entity: Item
```
id (UUID/auto-increment)
category_id (FK → Category, required)
name (string, required, max 100)
brand (string, required, max 50)
type (string, required, max 50)
description (text, optional, max 500)
specification (json, optional) → {cpu, ram, storage, dll}
image_path (string, optional)
image_url (string, computed from image_path)
is_active (boolean, default: true)
created_at
updated_at
deleted_at (soft delete)
```

### Storage
- Gambar disimpan di: `storage/app/public/items/`
- Akses via: `/storage/items/{filename}`
- File naming: `{item_id}-{timestamp}.{ext}`

---

## 4. Fitur Utama

### 4.1 Dashboard Admin
- **Item Management Dashboard**
  - Tabel items dengan pagination
  - Search bar untuk filter nama
  - Dropdown filter kategori
  - Buttons: Create, Edit, Delete per item
  - Bulk actions (optional untuk phase 2)

### 4.2 CRUD Item
- **Create Item Form**
  - Input fields sesuai US-001
  - Image upload preview
  - Category dropdown
  - Submit/Cancel buttons

- **Edit Item Form**
  - Same sebagai create form
  - Pre-fill semua field dari DB
  - Replace/update image option

- **Delete Item**
  - Konfirmasi dialog
  - Soft delete (item tetap di DB, hanya marked as deleted)

### 4.3 Category Management (Simple)
- Manage kategori dari admin panel
- Simple CRUD untuk kategori
- Modal atau page terpisah

### 4.4 Guest Catalog View
- Public view untuk melihat katalog
- No login required
- Read-only access
- Same search/filter seperti admin

### 4.5 Image Handling
- Upload via form input
- Preview sebelum submit
- Stored locally di storage/
- Thumbnail di tabel (200x200px)
- Full-size di detail view

---

## 5. Tech Stack

| Layer | Technology | Version |
|-------|-----------|---------|
| **Backend** | Laravel | 12.0 |
| **Frontend** | Blade Template | Laravel Native |
| **Styling** | Tailwind CSS | 3.x |
| **UI Effects** | Glassmorphism + Tailwind | Custom |
| **Database** | MySQL | 8.0+ (via XAMPP) |
| **Storage** | Local filesystem | /storage/app/public/ |
| **Containerization** | None | XAMPP |
| **Branding** | Suntoyo Indonesia | Red (#E30613) & White |

---

## 6. File Structure & Routes

### Authentication Routes (Laravel Web)
```
GET    /login                     → AuthController@login (login form)
POST   /login                     → AuthController@authenticate (handle login)
POST   /logout                    → AuthController@logout (logout)
GET    /register                  → AuthController@register (register form - future)
POST   /register                  → AuthController@store (handle register - future)
```

### Admin Routes (Protected with auth + is_admin middleware)
```
GET    /admin/dashboard           → ItemController@index (list + search/filter)
POST   /admin/items               → ItemController@store (create)
GET    /admin/items/create        → ItemController@create (create form)
GET    /admin/items/{id}/edit     → ItemController@edit (edit form)
PUT    /admin/items/{id}          → ItemController@update (update)
DELETE /admin/items/{id}          → ItemController@destroy (soft delete)
PATCH  /admin/items/{id}/toggle   → ItemController@toggleStatus (activate/deactivate)

GET    /admin/categories          → CategoryController@index
POST   /admin/categories          → CategoryController@store
GET    /admin/categories/create   → CategoryController@create (create form)
GET    /admin/categories/{id}/edit → CategoryController@edit (edit form)
PUT    /admin/categories/{id}     → CategoryController@update (update)
DELETE /admin/categories/{id}     → CategoryController@destroy
```

### Public Catalog Routes (No auth required)
```
GET    /catalog                   → CatalogController@index (guest view, active only)
GET    /catalog/{id}              → CatalogController@show (detail)
```

### Frontend Routes (Blade)
```
/login                            → Login Page (email & password)
/admin/dashboard                  → Admin Dashboard (Items List) - Protected
/admin/items/create               → Create Item Form - Protected
/admin/items/{id}/edit            → Edit Item Form - Protected
/admin/categories                 → Category Management - Protected
/catalog                          → Guest Catalog View (Public)
/catalog/{id}                     → Item Detail (Public)
```

### Database Files
- `database/migrations/xxxx_create_categories_table.php`
- `database/migrations/xxxx_create_items_table.php`
- `database/seeders/CategorySeeder.php` (optional)

### Laravel App Files
- `app/Models/Category.php`
- `app/Models/Item.php`
- `app/Http/Controllers/Admin/ItemController.php`
- `app/Http/Controllers/Admin/CategoryController.php`
- `app/Http/Controllers/CatalogController.php`
- `app/Http/Requests/StoreItemRequest.php`
- `app/Http/Requests/UpdateItemRequest.php`

### Blade Views Files

resources/views/
├── layouts/
│   ├── app.blade.php (main layout wrapper)
│   ├── guest.blade.php (guest layout)
│   └── navigation.blade.php (navbar)
├── auth/
│   ├── login.blade.php
│   ├── register.blade.php (future)
│   └── passwords/ (future)
├── admin/
│   ├── dashboard.blade.php (items list)
│   ├── items/
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── index.blade.php
│   └── categories/
│       ├── index.blade.php
│       ├── create.blade.php
│       └── edit.blade.php
└── catalog/
    ├── index.blade.php
    └── show.blade.php
```

---

## 7. Phase 1: MVP

**Authentication & Authorization**
- [ ] Add `is_admin` field to users table migration
- [ ] Add `is_admin` to User model fillable
- [ ] Create AdminMiddleware for route protection
- [ ] Seed database with 1 default admin (admin@suntoyo.com / admin123)
- [ ] Setup auth routes (login, logout, register form)
- [ ] Login form with email & password validation
- [ ] Remember me checkbox (30 days)
- [ ] Session management & CSRF protection
- [ ] Redirect logic (login → dashboard, logout → home)

**Database & Model**
- [ ] Migration untuk Category dan Item table (dengan brand, type, is_active)
- [ ] Model relationships (Item belongsTo Category)
- [ ] Soft delete untuk Item
- [ ] is_active default true pada Item

**Admin Features**
- [ ] List items dengan pagination (10, 25, 50)
- [ ] Search item by name
- [ ] Filter item by category
- [ ] Create item dengan semua field (nama, brand, type, deskripsi, spesifikasi, kategori, gambar)
- [ ] Edit item
- [ ] Delete item (soft delete)
- [ ] Toggle active/inactive status per item (button di table row)
- [ ] Image upload & storage
- [ ] Form validation & error messages
- [ ] Category CRUD

**Guest Features**
- [ ] Public catalog view (read-only, active items only)
- [ ] Search & filter di catalog
- [ ] Detail item view
- [ ] Glassmorphism card design untuk catalog items

**UI/UX**
- [ ] Responsive design (mobile-friendly)
- [ ] Glassmorphism styling dengan Tailwind CSS
- [ ] Red (#E30613) & White color theme (Suntoyo brand)
- [ ] Suntoyo logo di header
- [ ] Clear navigation
- [ ] Success/error notifications

**Setup & Konfigurasi**
- [ ] Install XAMPP (Apache + MySQL + PHP)
- [ ] Konfigurasi database MySQL di XAMPP
- [ ] Setup .env dengan kredensial database lokal
- [ ] Run migration dan seeder
- [ ] Jalankan server dengan `php artisan serve`

**Testing**
- [ ] Unit tests untuk model
- [ ] Feature tests untuk CRUD operations
- [ ] Validation tests
- [ ] API endpoint tests

---

## 8. Non-Functional Requirements

| Requirement | Detail |
|------------|--------|
| **Performance** | Halaman list items load < 2 detik dengan 1000 items |
| **Scalability** | Support minimal 10,000 items di katalog |
| **Security** | Authorization check (admin only untuk manage), CSRF protection |
| **Availability** | 99.5% uptime |
| **Accessibility** | WCAG 2.1 AA compliance (forms, buttons, images) |
| **SEO** | Catalog page dapat diakses via URL dengan proper meta tags |

---

## 9. Future Enhancements (Phase 2+)

Semua future enhancements akan dipertimbangkan di phase berikutnya berdasarkan feedback pengguna dan prioritas bisnis.

---

## 10. Success Metrics

1. **Adoption:** Admin dapat menggunakan system dalam < 5 menit (tanpa training)
2. **Performance:** 95% dari queries execute dalam < 500ms
3. **Data Integrity:** 0 data loss dalam soft delete operations
4. **User Satisfaction:** System usability score > 8/10

---

## 11. Timeline & Phases

### Phase 1: MVP (Target: 2-3 minggu)
- Database setup (MySQL via XAMPP)
- Item CRUD (admin) dengan brand, type, is_active fields
- Category management
- Basic search & filter
- Guest catalog view (active items only)
- Status toggle button (active/inactive)
- Setup XAMPP dan konfigurasi lokal

---

## 12. Assumptions & Constraints

**Assumptions:**
- Admin pengguna hanya 1-5 orang (tidak butuh role-based access control complex)
- Item count akan stabil di bawah 10,000
- Guest tidak memerlukan registration/login
- Image quality standard (tidak perlu image optimization)

**Constraints:**
- MySQL harus tersedia (via XAMPP)
- Laravel 12 framework fix
- Blade Template untuk frontend
- Tailwind CSS untuk styling
- Image storage harus local (tidak cloud storage seperti S3)
- No third-party payment integration required
- XAMPP untuk development lokal

---

## 13. Local Development Setup (XAMPP)

### Requirements
| Component | Version | Purpose |
|-----------|---------|---------|
| **XAMPP** | 8.2+ | Apache + MySQL + PHP bundle |
| **PHP** | 8.2+ | Laravel backend runtime |
| **MySQL** | 8.0+ | Database server |
| **Apache** | 2.4+ | Web server |
| **Composer** | 2.x | PHP dependency manager |
| **Node.js** | 18+ | Frontend asset compilation (optional) |

### Installation Steps
1. Download dan install XAMPP dari https://www.apachefriends.org/
2. Start Apache dan MySQL via XAMPP Control Panel
3. Buat database `suntoyo_pos` via phpMyAdmin
4. Clone repository dan jalankan `composer install`
5. Copy `.env.example` ke `.env` dan konfigurasikan database
6. Jalankan `php artisan key:generate`
7. Jalankan `php artisan migrate --seed`
8. Jalankan `php artisan serve` untuk development server

### Database Configuration (.env)
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=suntoyo_pos
DB_USERNAME=root
DB_PASSWORD=
```

### Port Configuration
| Service | Port | Purpose |
|---------|------|---------|
| **Apache** | 80 | Web server (default XAMPP) |
| **MySQL** | 3306 | Database (default XAMPP) |
| **Laravel** | 8000 | `php artisan serve` (optional) |

## 14. Glossary

| Term | Definition |
|------|-----------|
| **Soft Delete** | Item dihapus dari tampilan tapi data masih ada di DB |
| **is_active** | Status item (true = tampil di katalog, false = tersembunyi) |
| **Glassmorphism** | UI design dengan efek glass-like (semi-transparent, blur background) |
| **Brand** | Merek/manufaktur produk (e.g., Samsung, Sony) |
| **Type** | Model/varian produk (e.g., QLED 55", Bravia XR) |
| **Specification** | Detail teknis produk dalam format JSON |
| **Catalog** | Daftar lengkap semua item POS (guest view) |
| **Admin** | Pengguna yang dapat manage katalog |
| **Guest** | Pengguna yang hanya bisa view katalog aktif |
| **XAMPP** | Apache + MySQL + PHP bundle untuk development lokal |

---

## 15. Branding Guidelines

### Color Palette
- **Primary Red:** #E30613 (Suntoyo brand)
- **Secondary Red:** #C10811 (hover/active states)
- **White:** #FFFFFF (background, text)
- **Light Gray:** #F5F5F5 (surfaces)
- **Dark Gray:** #333333 (text)
- **Success Green:** #10B981 (confirmations)
- **Error Red:** #EF4444 (errors)

### Typography
- **Logo Font:** Bold, modern (Suntoyo branding)
- **Heading:** Tailwind default (Inter/system font)
- **Body:** Tailwind default
- **Accent:** Red for important CTAs

### UI Components Style
- **Buttons:** Red background, white text, glassmorphism hover effect
- **Cards:** White background with glassmorphism border (semi-transparent, blur)
- **Inputs:** Bordered with red focus state
- **Tables:** Clean, red header row
- **Navigation:** Red accent bar

### Glassmorphism Implementation
```css
.glass-effect {
  background: rgba(255, 255, 255, 0.7);
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 10px;
}

.glass-card {
  background: rgba(255, 255, 255, 0.8);
  backdrop-filter: blur(15px);
  -webkit-backdrop-filter: blur(15px);
  border: 1px solid rgba(227, 6, 19, 0.1);
  box-shadow: 0 8px 32px rgba(31, 38, 135, 0.1);
}
```

### Logo Usage
- Suntoyo Indonesia logo digunakan di:
  - Header aplikasi (top-left)
  - Loading screen
  - Login page (jika ada authentication di future)
  - Favicon
- Format: PNG dengan transparent background
- Size: 200x80px untuk header
- Location: `public/images/logo-suntoyo.png` (will be placed after upload)

---

## 16. Architecture Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                        CLIENT BROWSER                        │
│                    (Blade + Tailwind CSS)                     │
└──────────────────────┬──────────────────────────────────────┘
                       │ HTTP Request (Server-Side Rendered)
                       ▼
┌─────────────────────────────────────────────────────────────┐
│                     LARAVEL APP (Blade)                      │
│                    (Laravel 12 + PHP 8.2)                    │
│                     Port: 8000 (dev)                         │
│  ┌────────────┬──────────────┬──────────────────────────┐   │
│  │   Routes   │ Controllers  │  Middleware (Auth, etc)  │   │
│  └────────────┴──────────────┴──────────────────────────┘   │
│  ┌────────────┬──────────────┬──────────────────────────┐   │
│  │   Models   │  Validation  │  File Storage Handler    │   │
│  └────────────┴──────────────┴──────────────────────────┘   │
└──────────────────────┬──────────────────────────────────────┘
                       │ Database Connection (MySQL)
                       ▼
┌─────────────────────────────────────────────────────────────┐
│                      MYSQL DATABASE                          │
│                    (via XAMPP - Port 3306)                   │
│  ┌────────────────────────────────────────────────────────┐ │
│  │  Tables: users, categories, items                      │ │
│  │  Data persistence via MySQL data directory             │ │
│  └────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────┐
│                      FILE STORAGE                            │
│            storage/app/public/items/ (Laravel)               │
└─────────────────────────────────────────────────────────────┘
```

### Data Flow: Create Item
```
1. User fills form in Blade view → 2. POST /admin/items
   ↓
3. Laravel validates (StoreItemRequest) → 4. Store image to storage/
   ↓
5. Save to MySQL (items table) → 6. Return Blade view (redirect)
   ↓
7. Browser renders updated page
```
## 17. Approval & Sign-Off

| Role | Name | Date | Approval |
|------|------|------|----------|
| **Product Owner** | - | - | [ ] |
| **Tech Lead** | - | - | [ ] |
| **Stakeholder** | - | - | [ ] |

---

## Document Metadata
- **Status:** DRAFT
- **Version:** 2.0
- **Created:** 2026-12-20
- **Last Updated:** 2026-12-20
- **Owner:** Development Team
- **Brand:** Suntoyo Indonesia
- **Tech Stack:** Laravel 12 + Blade + Tailwind + MySQL + XAMPP