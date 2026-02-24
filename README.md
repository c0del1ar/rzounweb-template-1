# Rzoun Web Template 1

A **Laravel 12** and **PHP 8.2** web template for company websites, digital products, or portfolios with products, blog, and testimonials.

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2
- **Frontend:** Tailwind CSS 4, Alpine.js, Livewire 3, Vite
- **Database:** MySQL/PostgreSQL (via Laravel migrations)

## Project Overview

A website application with the following core features:

- **Digital products** — product catalog with downloadable files
- **Blog** — articles with reader reactions
- **Testimonials/Vouches** — reviews/testimonials per product
- **Profile page** — public user profiles
- **Admin panel** — full content management

---

## Functions / Modules / Features

### 1. Public Pages (Frontend)

| Route | Description |
|-------|-------------|
| `/` | Homepage |
| `/products` | Product listing |
| `/product/p/{slug}` | Product detail |
| `/vouches` | Testimonial listing |
| `/vouches/p/{slug}` | Testimonial detail |
| `/blogs` | Blog article listing |
| `/blog/p/{slug}` | Blog article detail |
| `/pricing` | Pricing page |
| `/@{username}` | Public user profile |
| `/sitemap.xml` | SEO sitemap |

### 2. Products Module

- Digital product catalog: name, description, price, image, video, download URL
- Tag system for categorization
- Likes, sales, and download counters
- Auto-generated slugs for SEO-friendly URLs

### 3. Blog Module

- Articles: title, excerpt, content, image, author
- Tags for categories
- Reactions (reader reactions)
- Publication status and publish date
- View counter

### 4. Testimonials Module (Vouches)

- Product-related testimonials
- Tag support
- Product relation via `product_reff`

### 5. Admin Panel

Admin prefix: `xsadmin` (configure via `ADMIN_PFX` in `.env`).

| Feature | Description |
|---------|-------------|
| Login/Logout | Admin authentication |
| Dashboard | Data overview |
| Products | CRUD products |
| Testimonials | CRUD testimonials per product |
| Blog | CRUD articles |
| Profile | Edit profile & change password |
| Web Settings | Site settings |
| Team | Manage team members |
| File Manager | elFinder for file management |

### 6. Integrations & Libraries

- **Livewire** — ProductList, BlogList, TestimoniList, ModalSearch, ProductSearch
- **elFinder** — File manager (connector, popup, TinyMCE5, CKEditor)
- **Laravel SEO** — SEO optimization
- **Markdown** — Markdown content parsing
- **FullCalendar, ApexCharts, Toast UI Editor** — on frontend
- **Tailwind CSS 4** — Styling
- **Vite** — Frontend asset build
- **Docker** — Containerization

### 7. Models / Database

| Model | Description |
|-------|-------------|
| Product | Digital products |
| Blog | Blog articles |
| Testimoni | Testimonials/vouches |
| Tags | Tags (products, blog, testimonials) |
| User | Users & authors |
| WebSettings | Site settings |
| Teamate | Team members |
| CreditTransaction | Credit transactions |

### 8. Additional Endpoints

- `POST /uia/upload-image` — Upload content images (admin auth required)
- `POST /products/countd/{id}` — Product download counter
- `POST /blogs/react/{blog}` — Save reaction to article

### 9. Special Pages

- `/apihub` — Maintenance page
- Error pages: 401, 402, 403, 404, 419, 429, 500, 503

---

## Installation

```bash
# Clone & install dependencies
composer install
npm install

# Setup environment
cp .env.example .enve
php artisan key:generate

# Database
php artisan migrateee
php artisan db:seed
```

## Running the Application

```bash
# Development (server, queue, logs, vite)
composer dev

# or
npm run dev
php artisan serve
```

---

**License:** MIT
