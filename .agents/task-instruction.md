# Task Instruction — Sistem Informasi Manajemen Stok & E-Katalog

## Domain

Toko Karya Notebook Komputer — laptop stock management and e-catalog with 3 user roles:
- **Publik** (browsing catalog, view product details, order via WhatsApp)
- **Admin** (full CRUD: products, categories, stock mutations, orders; dashboard stats)
- **Staff** (real-time stock table, input orders)

## Implementasi Bertahap

### Phase 1: Database & Models
- Migration: `add_role_to_users_table` — add enum `role` column (`admin`, `staff`, `customer` — default `customer`) to `users`
- Migration: `create_categories_table` — `id`, `name`, `slug`, `description`, `timestamps`
- Migration: `create_products_table` — `id`, `category_id` (FK), `brand`, `model`, `processor`, `ram`, `storage`, `display`, `price`, `stock`, `status` enum (`available`, `booked`, `sold`), `description`, `slug`, `timestamps` + soft deletes
- Migration: `create_stock_mutations_table` — `id`, `product_id` (FK), `type` enum (`in`, `out`), `quantity`, `note`, `user_id`, `timestamps`
- Migration: `create_orders_table` — `id`, `product_id` (FK), `customer_name`, `customer_phone`, `status` enum (`pending`, `booked`, `sold`, `cancelled`), `notes`, `user_id` (staff who input), `timestamps`
- Models: `Category`, `Product`, `StockMutation`, `Order` with proper relationships, fillable, casts
- Factories: `CategoryFactory`, `ProductFactory`, `StockMutationFactory`, `OrderFactory`
- Seeder: `DatabaseSeeder` creates sample categories + products + 1 admin user

### Phase 2: Authentication & Authorization
- Install Breeze (Blade with Bootstrap? No — Breeze uses Tailwind, which we already have)
- Actually: use manual auth routes (login, register, logout) since Breeze is not installed and we control the UI
- Create `RoleMiddleware` that checks `auth()->user()->role`
- Auth controllers: `Auth\LoginController`, `Auth\RegisterController`, `Auth\LogoutController`

### Phase 3: Layouts & Frontend Assets
- Install Bootstrap 5.3 CSS + JS via npm or CDN
- Install Font Awesome 6 via CDN or npm
- Create Blade layouts:
  - `layouts.public` — navbar (sticky, dark blue bg, white text, logo + menu), main content, footer
  - `layouts.admin` — sidebar (vertical, collapsible to bottom tabs on mobile) + main content area
  - `layouts.staff` — simplified header + main content
- Custom CSS in `resources/css/app.css` using design palette from `.agents/design.md`
- Toast notification partial

### Phase 4: Public Catalog
- Routes: `GET /` (catalog), `GET /product/{slug}` (detail)
- `CatalogController`: index with filter (search, status, category), show
- Views: `catalog.index` (hero section, filter bar, product grid), `catalog.show` (detail with WhatsApp button)
- Blade partial: `partials.product_card`

### Phase 5: Admin Dashboard
- Routes: prefix `admin/`, middleware `auth` + `role:admin`
- `Admin\DashboardController`: stats (total stock, available, booked, sold)
- `Admin\ProductController`: CRUD with validation
- `Admin\CategoryController`: CRUD
- `Admin\StockController`: index (table), create (stock in/out)
- `Admin\OrderController`: index, show, update status
- Views for each CRUD, consistent with design spec

### Phase 6: Staff Dashboard
- Routes: prefix `staff/`, middleware `auth` + `role:staff`
- `Staff\DashboardController`: real-time stock table (polling via AJAX)
- `Staff\OrderController`: create order, list orders

### Phase 7: Testing
- Feature tests for: catalog browsing, product detail
- Feature tests for: admin CRUD products, categories
- Feature tests for: staff order creation
- Unit tests for: model relationships, scopes

## Design Constraints (from `.agents/design.md`)
- Colors: `#1e3a5f` (primary), `#1a73e8` (active), `#0d9488` (success), `#f59e0b` (warning), `#ef4444` (danger), `#64748b` (secondary), `#f8fafc` (bg)
- Font: Inter (weights 400,500,600) — already configured in Vite
- Status badges: green=available, yellow=booked, red=sold
- Responsive: Bootstrap 5 grid, sidebar→bottom tabs <768px
- Toast notifications via Bootstrap toasts
- Blade components: `layouts.app`, `partials.*`
