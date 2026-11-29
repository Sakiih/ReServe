# ReServe: Surplus Food Marketplace

ReServe is a web-based Surplus Food Marketplace that connects consumers with restaurants, cafes, bakeries, caterers, and culinary MSMEs (Micro, Small, and Medium Enterprises) offering surplus food that remains safe and suitable for consumption.

---

## A. About ReServe

### Background & Problem
Food businesses routinely face unsold edible food at the end of daily operations due to demand fluctuations and batch preparation. Meanwhile, consumers look for affordable, good-quality meals. Without a structured channel, edible surplus food risks becoming avoidable food waste.

### Solution & Surplus Food Marketplace Concept
ReServe provides a digital marketplace where verified culinary merchants list their daily surplus food through two clear selling models (**Surprise Bag** or **Individual Listing**), and consumers reserve, pay (simulated locally for this MVP), and pick up orders directly at the merchant's location.

### Ecopreneurship & Greenpreneurship Identity
ReServe combines economic, environmental, and social value through **Food Rescue**:
- **Economic value:** Helps culinary partners recover revenue from unsold daily inventory rather than absorbing total loss.
- **Consumer value:** Provides more affordable meal options with transparent pickup windows and food safety notes.
- **Environmental & social value:** Encourages responsible food resource utilization and community participation through verified Food Rescue Impact tracking and a public Leaderboard.

---

## B. Application Features

### 1. Consumer (Customer)
- Public registration, authentication, and account profile management.
- Browse, search, and filter active food listings by keyword, food category, and selling model (`Surprise Bag` / `Individual Listing`).
- View product details including price, remaining stock, pickup window (`WIB`), allergy notes, and recommended consumption limits.
- Checkout with atomic stock validation and reservation.
- Local payment simulation (`Simulasi Pembayaran Lokal`) and order cancellation before processing (automatically restoring stock).
- View order history, immutable order snapshots, pickup code (`PKP-...`), and locally generated pickup QR Code.
- Track personal Food Rescue count and view the public Food Rescue Impact & Leaderboard.

### 2. Merchant (Mitra)
- Free merchant registration submission by customers, including optional supporting document upload.
- Track survey and verification progress (`Menunggu Verifikasi`, `Dalam Proses Survei`, `Perlu Perbaikan`, `Disetujui`, `Ditolak`).
- Manage business operational profile and store open/closed status.
- Switch active selling model (`Surprise Bag` vs `Individual Listing`) with **H+1 effective date** enforcement (`Asia/Pontianak` timezone).
- Create, edit, toggle, and delete listings with local image upload, price, stock, pickup hours, allergy info, and consumption limit.
- Progress incoming orders (`Dibayar` -> `Diproses` -> `Siap Diambil`) and validate customer pickup codes (`Selesai`).

### 3. Admin
- Operational dashboard with pending merchant verification queue and real database counts.
- Review merchant applications, schedule surveys, request revisions, approve (auto-creating `MerchantProfile` and upgrading user role to `merchant`), or reject.
- Manage food categories (create, edit, activate/deactivate).
- Monitor and activate/deactivate `Customer` and `Merchant` accounts (internal `Admin`/`Super Admin` accounts are restricted).
- Monitor platform-wide orders and payment references.

### 4. Super Admin
- Platform governance dashboard displaying recent sensitive audit activity and system summary.
- Create, update, and activate/deactivate `Admin` accounts (applying least-privilege separation).
- Manage `system_settings` configuration.
- Browse and filter the `audit_logs` trail of Admin and Super Admin actions.

### 5. Core Marketplace Capabilities
- **Surprise Bag:** Surplus food sold as a curated bundle where exact contents are packed by the merchant from daily surplus.
- **Individual Listing:** Surplus food sold per item with explicit product name, photo, price, stock, allergy notes, and consumption window.
- **Stock & Snapshot Integrity:** Concurrency-safe stock decrement (`lockForUpdate`) at checkout and full snapshot storage in `orders` and `order_items`.
- **Pickup Validation:** Self-pickup verified via pickup code and SVG/DataURL QR Code generated locally with `qrcode`.
- **Food Rescue Impact & Leaderboard:** Real-time metrics computed strictly from `completed` orders, ranked by completed order count (not money spent).

---

## C. Technology Stack

Versions below match [composer.json](composer.json) and [package.json](package.json) in this repository:

| Layer | Technology | Version / Constraint |
|---|---|---|
| **Backend Framework** | Laravel Framework | `^13.17` |
| **Runtime Language** | PHP | `^8.3` (tested locally on PHP `8.3.36`) |
| **Frontend Framework** | Vue 3 | `^3.5.46` (`@vitejs/plugin-vue ^6.0.11`) |
| **Full-Stack Bridge** | Inertia.js | `inertiajs/inertia-laravel ^3.8`, `@inertiajs/vue3 ^3.11.0` |
| **Styling** | Tailwind CSS | `^4.0.0` (`@tailwindcss/vite ^4.0.0`) |
| **Local Database** | MySQL (Laragon) | `8.4` (`8.4.3` on Laragon) |
| **Build Tool** | Vite | `^8.0.0` (`laravel-vite-plugin ^3.1`) |
| **Named Routing** | Tightenco Ziggy | `^2.7` |
| **QR Code Generation** | `qrcode` (npm) | `^1.5.4` |
| **Testing** | PHPUnit | `^12.5.12` |

---

## D. Installation Guide (Windows + Laragon)

This project is configured for **local development** on Windows using Laragon.

### 1. Prerequisites
Ensure the following tools are installed (included in Laragon or available in PATH):
- **Laragon** with **MySQL 8.4**
- **PHP 8.3+** (with `pdo_mysql`, `gd`, `mbstring`, `openssl`, `fileinfo`, `intl`, `zip`)
- **Composer 2.x**
- **Node.js 22+ & npm 10+**
- **Git**

### 2. Clone Repository
```powershell
git clone https://github.com/Sakiih/ReServe.git
cd ReServe
```

### 3. Install Composer Dependencies
```powershell
composer install
```

### 4. Configure `.env`
Copy `.env.example` to `.env`:
```powershell
copy .env.example .env
```
Verify the local database and timezone settings in `.env`:
```env
APP_NAME="ReServe"
APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_TIMEZONE=Asia/Pontianak

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=reserve
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Generate Application Key
```powershell
php artisan key:generate
```

### 6. Create MySQL Database `reserve`
Start the **MySQL** service in Laragon, then create the local database:
```powershell
mysql -u root -e "CREATE DATABASE IF NOT EXISTS reserve CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 7. Run Migrations and Seeders
```powershell
php artisan migrate --seed
```
This creates all 12 migration tables and populates demo roles, food categories, sample merchant profiles, sample listings, and initial system settings via `DemoSeeder`.

### 8. Install npm Dependencies
```powershell
npm install
```

### 9. Create Storage Symbolic Link
```powershell
php artisan storage:link
```

### 10. Run the Laravel Server
```powershell
php artisan serve
```

### 11. Run Vite (Development or Production Bundle)
For hot-reload development in a second terminal:
```powershell
npm run dev
```
Or build static frontend assets once:
```powershell
npm run build
```

### 12. Open in Browser
Visit [http://127.0.0.1:8000](http://127.0.0.1:8000).

---

## E. Demo Credentials

Seeded by [DemoSeeder.php](database/seeders/DemoSeeder.php). All demo accounts use the password **`password`**:

| Role | Email | Password | Notes |
|---|---|---|---|
| **Super Admin** | `superadmin@reserve.local` | `password` | Admin user management, system settings, audit logs |
| **Admin** | `admin@reserve.local` | `password` | Merchant verification, categories, user status, order monitoring |
| **Merchant (Surprise Bag)** | `mitra@reserve.local` | `password` | Toko Roti Kapuas (active `Surprise Bag` model) |
| **Merchant (Individual Listing)** | `mitra2@reserve.local` | `password` | Dapur Khatulistiwa (active `Individual Listing` model) |
| **Customer** | `konsumen@reserve.local` | `password` | Catalog checkout, simulated payment, pickup code/QR |
| **Merchant Applicant (Customer)** | `calonmitra@reserve.local` | `password` | Customer account with 1 `Menunggu Verifikasi` application |

*(You can also click the quick-fill demo buttons directly on the `/login` page.)*

---

## F. Testing & Build

Run the automated PHPUnit test suite (uses `:memory:` SQLite per [phpunit.xml](phpunit.xml) without touching your local MySQL data):
```powershell
php artisan test
```

Compile and verify the Vite + Vue 3 production bundle:
```powershell
npm run build
```

---

## G. Project Structure

```text
ReServe/
├── app/
│   ├── Enums/                  # UserRole, SalesModel, MerchantApplicationStatus, OrderStatus
│   ├── Http/
│   │   ├── Controllers/        # Public, Auth, Profile, Customer, Merchant, Admin, SuperAdmin
│   │   └── Middleware/         # EnsureUserRole, HandleInertiaRequests
│   ├── Models/                 # User, MerchantApplication, MerchantProfile, FoodCategory, Listing, Order, OrderItem, AuditLog, SystemSetting
│   └── Services/               # OrderCheckoutService, SalesModelSwitchService, AuditLogger
├── database/
│   ├── factories/              # UserFactory
│   ├── migrations/             # 12 schema migrations for MySQL
│   └── seeders/                # DatabaseSeeder, DemoSeeder
├── docs/
│   ├── IMAGE_CREDITS.md        # Photographer credits, source links, and Unsplash License records
│   └── references/             # Visual reference image (reserve-landing-visual-reference.png)
├── public/
│   └── images/food/            # 7 optimized local WebP food images
├── resources/
│   ├── css/app.css             # Tailwind v4 theme tokens & accessibility rules
│   ├── js/
│   │   ├── Components/         # ListingCard.vue, StatusBadge.vue
│   │   ├── Layouts/            # PublicLayout.vue, AppLayout.vue
│   │   └── Pages/              # Public, Auth, Profile, Customer, Merchant, Admin, SuperAdmin Vue pages
│   └── views/app.blade.php     # Inertia root Blade template
├── routes/web.php              # Web routes & role middleware groups
├── tests/Feature/              # 6 feature test files (16 tests, 168 assertions)
├── AGENTS.md                   # Project product context & engineering guidelines
└── DESIGN.md                   # Visual direction, palette, typography, and asset rules
```

---

## H. Business Rules

1. **Two Selling Models:** Merchants offer surplus food either as a **Surprise Bag** (bundle contents decided by merchant at packing) or an **Individual Listing** (per-item listing with name, photo, price, stock, allergy notes, and consumption window).
2. **One Active Model & H+1 Switching (`Asia/Pontianak`):** Each merchant has only one active selling model at a time. When a merchant requests a model change, the new model takes effect the next calendar day (`H+1`) in the `Asia/Pontianak` timezone, automatically deactivating listings from the previous model.
3. **Immutable Order Snapshots:** Existing orders preserve snapshots of the selling model, merchant details, pickup window, product title, price, and safety notes from the moment of checkout.
4. **Free Merchant Registration & Verification:** Merchant registration is free (no annual partnership fee), subject to Admin survey, selection, and eligibility verification before listings can go live.
5. **Self-Pickup Only:** Consumers pick up orders directly at the merchant's location by presenting their pickup code or QR Code; delivery logistics are not part of the current concept.
6. **Food Rescue Impact & Leaderboard:** Metrics count only orders with status `Selesai` (`completed`). Leaderboard rankings are based strictly on completed order count rather than total money spent, and no unvalidated food-weight (kg) or CO2 emission estimates are displayed.
7. **Least Privilege Access Control:** Backend middleware and ownership checks enforce strict boundaries across `Customer`, `Merchant`, `Admin`, and `Super Admin`. Sensitive Admin and Super Admin actions are recorded in `audit_logs`.

---

## I. Project Limitations & Documentation

- **Local Payment Simulation:** Payments run through an internal **Local Payment Simulation (Demo)** flow (`sim_qris`, `sim_transfer`, `sim_ewallet`) with no external payment gateway integration.
- **Local Development Scope:** Deployment, cloud hosting, domain setup, and CI/CD pipelines are intentionally outside the scope of this project; the application is designed to run locally via Laragon.
- **Sample Data Transparency:** Seeded listings are flagged internally with `is_demo = true` and labeled `Sampel` in the UI so sample inventory is never disguised as real live merchant stock.
- **Open Business Decisions:** Final transaction commission percentages, expired payment timeouts, uncollected order policies, and post-MVP features (ratings/reviews, vouchers, promotional placement) remain open for future business decisions as documented in [AGENTS.md](AGENTS.md).
- **Visual & Image Documentation:** See [DESIGN.md](DESIGN.md) and [docs/IMAGE_CREDITS.md](docs/IMAGE_CREDITS.md).
