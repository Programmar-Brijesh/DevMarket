# DevMarket — Complete Technical & Business Audit Report

**Audit Date:** December 6, 2026  
**Scope:** Read-Only Technical, Database, Pricing, Checkout, Razorpay, UI/CRO, SEO, Analytics, and Security Audit  
**Repository:** `d:\ProjectHub`  
**Constraint:** Read-only analysis; zero application code, routes, configuration, or database records were modified during this audit.

---

## 1. Executive Summary

DevMarket is a multi-vendor digital source-code marketplace built on **Laravel 12.63.0 (PHP 8.2.12)** with three isolated session-authenticated portals: **Buyer (`web`)**, **Seller (`admin`)**, and **Platform SuperAdmin (`superadmin`)**. It supports project publishing with SuperAdmin approval, category browsing, wishlists, single-item direct checkout via **Razorpay** or **Manual UPI QR Proof**, private source-file downloads, in-app notifications, and buyer-to-seller/superadmin support threads.

### Overall Readiness Snapshot

| Audit Area | Status | Key Observation |
|---|---|---|
| **Core Marketplace & Multi-Portal Auth** | **Working** | 3 isolated guards (`web`, `admin`, `superadmin`), seller approval workflow, project approval workflow. |
| **Database & Catalog** | **Working (Single-Tier)** | Clean relational schema for single-price projects (`price`, `discount_price`), `orders`, `order_items`, `downloads`. |
| **Pricing Strategy Readiness (₹29 / ₹69 / ₹99 + Add-ons)** | **Not Ready** | No package/tier tables, no add-on model, no cart, no coupons; UI hardcodes `$` while Razorpay defaults to `INR`. |
| **Razorpay Integration** | **Critical Risk** | Signature is verified, but `/verify` trusts client-supplied `slug`/`project_id` without verifying paid `amount`/`currency`/`notes` against Razorpay's API; `/api/create-order` is unauthenticated. |
| **SEO & Organic Acquisition** | **Weak** | No `sitemap.xml`, no `rel="canonical"`, no JSON-LD `Product` schema, no Open Graph tags, permissive `robots.txt`. |
| **Analytics & Unit Economics** | **Missing** | No pageview, funnel, AOV, CAC, add-on attachment, or refund tracking; only raw `downloads` and `orders` rows exist. |
| **Security Posture** | **Needs Hardening** | 2 Critical payment/API flaws, 1 Stored XSS in SuperAdmin activity log, unvalidated `gallery_images` upload, public-disk exposure of UPI screenshots & docs. |

---

## 2. Project Architecture

DevMarket follows a **traditional server-rendered Laravel MVC architecture** with Blade templates, Bootstrap 5.3.2 (CDN), jQuery 3.7.1 (CDN), and vanilla/jQuery AJAX endpoints.

```mermaid
flowchart TB
    subgraph Clients["Browser Clients"]
        BuyerUI["Buyer Portal (Blade + Bootstrap 5 + jQuery)"]
        SellerUI["Seller Portal (/admin/*)"]
        SuperUI["SuperAdmin Portal (/superadmin/*)"]
    end

    subgraph Middleware["HTTP & Guard Layer (bootstrap/app.php)"]
        GlobalMW["Web Middleware: CheckMaintenanceMode, EnsureUserIsActive"]
        AdminMW["Admin Middleware: auth:admin + EnsureAdminIsActive"]
        SuperMW["SuperAdmin Middleware: auth:superadmin"]
        ApiMW["API Routes (/api/*) - NO auth middleware"]
    end

    subgraph Controllers["Application Controllers"]
        PublicCtrl["HomeController, MarketplaceController, SellerController"]
        CheckoutCtrl["CheckoutController, RazorpayController, DownloadController"]
        UserCtrl["User/* (Dashboard, Profile, Wishlist, UserOrder, Inquiry, Notification)"]
        AdminCtrl["Admin/* (Project, Order, Inquiry, Report, DownloadLog, Setting)"]
        SuperCtrl["SuperAdmin/* (Dashboard, Project, AdminManagement, PlatformSetting, ActivityLog)"]
    end

    subgraph Data["Persistence & Storage"]
        DB[("Database (Users, Admins, SuperAdmins, Projects, Orders, OrderItems, Downloads, Inquiries, Settings)")]
        PrivateDisk["Private Disk (storage/app/private/projects/*)"]
        PublicDisk["Public Disk (storage/app/public/thumbnails, gallery, docs, payment_screenshots)"]
        RzpAPI["Razorpay Orders & Checkout API"]
    end

    BuyerUI --> GlobalMW --> PublicCtrl & CheckoutCtrl & UserCtrl
    BuyerUI --> ApiMW --> CheckoutCtrl
    SellerUI --> AdminMW --> AdminCtrl
    SuperUI --> SuperMW --> SuperCtrl

    PublicCtrl & UserCtrl & AdminCtrl & SuperCtrl --> DB
    CheckoutCtrl --> DB
    CheckoutCtrl --> RzpAPI
    CheckoutCtrl --> PrivateDisk
    CheckoutCtrl & AdminCtrl --> PublicDisk
```

### Folder & Layer Organization
- **Routes (`routes/`)**:
  - `routes/web.php`: Public marketplace, buyer auth, email verification, buyer dashboard/orders/wishlist/downloads/support, checkout, and Razorpay web endpoints.
  - `routes/admin.php`: Seller portal (`/admin/*`) for project CRUD, order approval/rejection, download logs, reports, inquiries, and UPI setup.
  - `routes/superadmin.php`: Platform governance (`/superadmin/*`) for seller/project approvals, platform settings, mail settings, activity logs, and maintenance mode.
  - `routes/api.php`: Exposes `/api/create-order`, `/api/verify-payment`, `/api/razorpay/create-order`, `/api/razorpay/verify-payment` (`bootstrap/app.php:11`).
- **Services (`app/Services/`)**:
  - `Auth/LoginService.php`, `Auth/RegisterService.php`, `User/DashboardService.php`, `MailConfigService.php`.
- **Providers (`app/Providers/AppServiceProvider.php`)**:
  - Loads `app/helpers.php`, applies dynamic DB mail config (`MailConfigService::applyConfig()`), and shares `platformSettings` across all views via `View::composer('*')`.
- **Middleware (`app/Http/Middleware/`)**:
  - `CheckMaintenanceMode.php`, `EnsureAdminIsActive.php`, `EnsureUserIsActive.php`.

---

## 3. Technology Stack

| Layer | Technology / Package | Version / Evidence |
|---|---|---|
| **Backend Framework** | Laravel Framework | `^12.0` (verified `12.63.0` via `php artisan --version`, `composer.json:10`) |
| **Language** | PHP | `^8.2` (verified `8.2.12`, `composer.json:9`) |
| **Payment SDK** | `razorpay/razorpay` | `*` (`composer.json:12`) |
| **Frontend CSS/Icons** | Bootstrap 5 + Bootstrap Icons | `5.3.2` + `1.11.1` via jsDelivr CDN (`resources/views/layouts/app.blade.php:23-25`) |
| **Frontend JS** | jQuery + Bootstrap Bundle | `3.7.1` + `5.3.2` via CDN (`resources/views/layouts/app.blade.php:47-48`) |
| **Build Tooling (Unused on Public Pages)** | Vite + Tailwind CSS v4 + Axios | `vite ^7.0.7`, `@tailwindcss/vite ^4.0.0`, `axios ^1.11.0` (`package.json:10-15`) |
| **Testing** | PHPUnit + Mockery | `phpunit ^11.5.50`, `mockery ^1.6` (`composer.json:19,21`) |
| **Session / Cache / Queue** | Database-backed (`sessions`, `cache`, `jobs`) | `config/session.php:21`, migrations `0001_01_01_000000–000002` |

### Environment Configuration Requirements (No Secrets Exposed)
- `APP_KEY`, `APP_ENV`, `APP_DEBUG`, `APP_URL`, `DB_*`
- `RAZORPAY_KEY_ID`, `RAZORPAY_KEY_SECRET`, `RAZORPAY_CURRENCY` (defaults to `'INR'`, `config/services.php:38-42`)
- `SESSION_DRIVER`, `SESSION_SECURE_COOKIE` (`config/session.php:21,172`)
- Mail settings: stored dynamically in `settings` table and applied at boot by `MailConfigService::applyConfig()` (`app/Providers/AppServiceProvider.php:24`).

---

## 4. Database Schema Overview

All 26 migrations in `database/migrations/` were inspected.

| Table | Important Columns | PK / FKs | Business Purpose | Missing Fields for Future Pricing |
|---|---|---|---|---|
| `users` | `id`, `name`, `email` (unique), `username` (unique, nullable), `phone`, `avatar`, `status` (default `'active'`), `email_verified_at`, `password`, `theme_preference`, `language_preference`, `email_notifications` | PK: `id` | Buyer accounts | `referral_code`, `referred_by_user_id`, `referral_credits` |
| `admins` | `id`, `name`, `username` (unique), `email` (unique), `status` (`pending`/`active`/`suspended`), `avatar`, `headline`, `phone`, `location`, `bio`, `website`, `github`, `twitter`, `linkedin`, `upi_id`, `upi_name`, `upi_qr_code`, `payment_instructions` | PK: `id` | Seller accounts & UPI payout setup | `commission_rate_override`, `payout_balance` |
| `super_admins` | `id`, `name`, `username` (unique), `email` (unique), `password` | PK: `id` | Platform administrators | — |
| `categories` | `id`, `name`, `slug` (unique), `icon`, `description` | PK: `id` | Project categories | `meta_title`, `meta_description` (for SEO landing pages) |
| `projects` | `id`, `category_id`, `admin_id`, `title`, `slug` (unique), `technology`, `project_type`, `short_description`, `description`, `price` (`decimal(10,2)`), `discount_price` (`decimal(10,2)` nullable), `thumbnail`, `gallery_images` (`json`), `project_file`, `documentation`, `features` (`json`), `requirements`, `demo_url`, `github_url`, `video_url`, `tags` (`json`), `status` (`draft`/`published`), `approval_status` (`pending`/`approved`/`rejected`), `featured` (`bool`) | PK: `id`; FK: `category_id -> categories.id` (`cascade`), `admin_id -> admins.id` (`set null`) | Core product catalog | `version`, `base_currency`; **no tier/package columns**, **no add-on columns**, **no rating cache** |
| `orders` | `id`, `order_number` (unique), `user_id`, `total_amount` (`decimal(10,2)`), `status` (`varchar(50)`), `payment_status` (`varchar(50)`), `payment_method`, `transaction_id` (nullable, **not unique**), `payment_screenshot`, `payment_app`, `buyer_note`, `rejection_reason`, `verified_at` | PK: `id`; FK: `user_id -> users.id` (`cascade`) | Purchase headers | `razorpay_order_id`, `currency`, `subtotal_amount`, `discount_amount`, `coupon_id`, `gateway_fee`, `platform_commission`, `refunded_at`, `refund_amount` |
| `order_items` | `id`, `order_id`, `project_id`, `price` (`decimal(10,2)`) | PK: `id`; FK: `order_id -> orders.id` (`cascade`), `project_id -> projects.id` (`cascade`) | Purchased project line items | `package_id`, `package_name`, `addons_json` / `order_item_addons` table, `entitlements_json` |
| `downloads` | `id`, `user_id`, `order_item_id`, `ip_address`, `downloaded_at` | PK: `id`; FK: `user_id -> users.id` (`cascade`), `order_item_id -> order_items.id` (`cascade`) | Download audit log | `asset_type` (source/ppt/viva/video/docs), `user_agent` |
| `wishlists` | `id`, `user_id`, `project_id` | PK: `id`; Unique: `(user_id, project_id)`; FKs to `users`, `projects` (`cascade`) | Saved projects | — |
| `settings` | `id`, `key` (unique), `value` (`text`) | PK: `id` | Key-value branding, currency, commission, maintenance, SMTP config | — |
| `app_notifications` | `id`, `user_id` (nullable), `admin_id` (nullable), `title`, `message`, `type`, `action_url`, `read_at` | PK: `id`; FKs to `users`, `admins` (`cascade`) | In-app notifications | — |
| `inquiries` & `inquiry_messages` | `id`, `sender_type`, `user_id`, `admin_id`, `project_id`, `subject`, `message`, `status`, `reply`, `replied_at`; messages: `inquiry_id`, `sender_type`, `sender_id`, `sender_name`, `message`, `is_read` | PK: `id`; FKs to `users`, `admins`, `projects`, `inquiries` | Buyer-seller & buyer-superadmin support chat | — |
| `sessions`, `cache`, `jobs` | Standard Laravel tables | PKs: `id`/`key` | Session, cache, queue storage | — |

### Tables That Do NOT Exist
- No `carts` / `cart_items` table
- No `project_packages` / `pricing_tiers` / `addons` tables
- No `coupons` / `coupon_usages` / `referrals` tables
- No `reviews` / `ratings` table
- No `payment_transactions` / `webhook_events` / `refunds` tables
- No `analytics_events` / `page_views` / `activity_logs` table

---

## 5. Product Catalogue Analysis

- **Projects (`app/Models/Project.php`)**: Each project belongs to one `Category` (`belongsTo`) and one `Admin` (`belongsTo`), and has many `Wishlist`, `OrderItem`, and `Download` (via `hasManyThrough`) records.
- **Visibility Scoping**: Public queries filter by `approval_status = 'approved'` and `status = 'published'` (`HomeController.php:18-19`, `MarketplaceController.php:18-19`, `RazorpayController.php:51-52`, `CheckoutController.php:15-16`).
- **Assets & Media**:
  - `thumbnail`: stored on `public` disk (`Admin/ProjectController.php:86`).
  - `gallery_images`: JSON array of paths stored on `public` disk (`Admin/ProjectController.php:95`).
  - `project_file`: single file path stored on `private` disk (`Admin/ProjectController.php:102`); hidden from JSON serialization via `$hidden = ['project_file']` (`Project.php:36`).
  - `documentation`: single file path stored on `public` disk (`Admin/ProjectController.php:109`).
- **Catalog Gaps**:
  - `HomeController::index()` (`app/Http/Controllers/HomeController.php:17-22`) queries latest 6 projects without checking `where('featured', true)`.
  - `Project` has no support for multiple downloadable deliverables per tier (e.g., separate ZIPs for Basic Source vs. PPT vs. Viva Q&A vs. Installation Video).

---

## 6. Current Pricing Implementation

### How Pricing Works Today
1. **Storage**: `projects.price` (`decimal(10,2)`) and `projects.discount_price` (`decimal(10,2)`, nullable) in `database/migrations/2026_07_20_135411_create_projects_table.php:32-34`.
2. **Model Calculation** (`app/Models/Project.php:82-92`):
   - `effective_price`: returns `discount_price` if `discount_price > 0`, else `price`.
   - `is_discounted`: returns `true` only if `discount_price > 0 && discount_price < price`.
3. **Validation** (`app/Http/Controllers/Admin/ProjectController.php:52-53,153-154`):
   - Validates `price => 'required|numeric|min:0'` and `discount_price => 'nullable|numeric|min:0'`.
   - **Bug (`PRC-01`)**: No `lt:price` rule prevents a seller from setting `discount_price > price`.
4. **Display Mismatch (`PRC-02`)**:
   - `AppServiceProvider.php:41-42` injects `platformSettings['currency_symbol']` (`$`) and `currency_code` (`USD`).
   - All Blade views hardcode `$` (`home.blade.php:64,180,182`, `marketplace/index.blade.php:128-131`, `marketplace/show.blade.php:49-52,78,347`, `checkout/index.blade.php:61,118,244`, `user/orders.blade.php:63`, etc.).
   - Meanwhile `RazorpayController.php:26,60` defaults currency to `'INR'` and charges `$project->effective_price * 100` paise!
5. **Broken `sale_price` Check (`PRC-03`)**:
   - `resources/views/home.blade.php:151,181` checks `$project->sale_price`, which does not exist on `Project` (should be `is_discounted` / `discount_price`), so sale badges never render on the homepage.
6. **Filter/Sort Ignores `discount_price` (`PRC-04`)**:
   - `MarketplaceController.php:40-55` filters (`min_price`, `max_price`) and sorts (`price_low`, `price_high`) using raw `price` rather than `COALESCE(NULLIF(discount_price, 0), price)`.
7. **Historical Price Preservation**:
   - **Preserved** for completed orders: `OrderItem::create(['price' => $project->effective_price])` (`RazorpayController.php:223`, `CheckoutController.php:55`) snapshots the price at purchase time, so later edits to `projects.price` do not mutate existing `orders.total_amount` or `order_items.price`.
8. **Server-Side vs. Client-Side Trust**:
   - **Critical Vulnerability (`PAY-01`)**: `RazorpayController::createOrder()` calculates `$project->effective_price * 100` server-side **only when `slug`/`project_id` is provided**, falling back to client-supplied `amount` (`RazorpayController.php:61-62`) and client-supplied `currency` (`:78`). Worse, `verifyPayment()` never checks that the Razorpay payment's actual captured amount matches `$project->effective_price`!

```mermaid
flowchart LR
    A["Seller sets price & discount_price (Admin/ProjectController)"] --> B["projects table (decimal 10,2)"]
    B --> C["Project::getEffectivePriceAttribute()"]
    C --> D["Blade Views (Hardcoded '$' symbol)"]
    C --> E["RazorpayController::createOrder() -> effective_price * 100 (INR paise)"]
    E --> F["Razorpay Checkout Modal"]
    F --> G["RazorpayController::verifyPayment() -> Trusts client slug/project_id!"]
    G --> H["Order & OrderItem snapshot price"]
```

---

## 7. Cart and Checkout Lifecycle

### Current Lifecycle Trace
1. **Project View**: Customer opens `/projects/{slug}` (`MarketplaceController::show`). No package selector or add-on checkboxes exist.
2. **Cart**: **Does not exist.** Clicking "Buy / Get Project" goes straight to `GET /checkout/{slug}` (`CheckoutController::show`).
3. **Subtotal & Coupons**: **Do not exist.** Single item total equals `$project->effective_price`.
4. **Checkout Path A — Razorpay (`resources/views/checkout/index.blade.php:90-130,200-352`)**:
   - JS posts `{ project_id, slug }` to `POST /checkout/razorpay/create-order`.
   - `RazorpayController::createOrder` creates a Razorpay order (no local `Order` row yet).
   - Razorpay JS modal completes payment and invokes JS `handler(response)`.
   - JS posts `razorpay_payment_id`, `razorpay_order_id`, `razorpay_signature`, `project_id`, `slug`, `buyer_note` to `POST /checkout/razorpay/verify`.
   - `RazorpayController::verifyPayment` verifies HMAC signature, checks for existing `paid` order with same `transaction_id`, creates `Order` (`status: completed`, `payment_status: paid`, `payment_method: razorpay`) and `OrderItem`, sends `AppNotification` + `OrderReceiptMail`, and returns redirect URL to `/orders/{id}/success`.
5. **Checkout Path B — Manual UPI QR Proof (`CheckoutController::process`, lines 22–85)**:
   - Customer scans seller's UPI QR, uploads `payment_screenshot` + `transaction_id` + `payment_app` to `POST /checkout/{slug}`.
   - Creates `Order` (`status: pending`, `payment_status: pending`, `payment_method: upi`) and `OrderItem`.
   - Seller manually approves/rejects in `Admin\OrderController::approve()` / `reject()`.
6. **Download Access (`DownloadController::downloadFile`, lines 12–54)**:
   - `GET /downloads/file/{orderItem}` checks `auth` + `verified`, confirms `order.user_id === $user->id` and `order.payment_status === 'paid'`, logs to `downloads` table, and streams file from `private` (or fallback `public`) disk.

### Lifecycle Failure Points & Risks
- **No Guest Checkout**: All checkout routes require `['auth', 'verified']` (`routes/web.php:42,80-87`).
- **No Pending Order Record Before Payment**: If the user pays in Razorpay and closes the browser before `/verify` completes, no `Order` row exists and there is **no webhook** to recover it.
- **No Database Transaction & No Unique Index on `transaction_id`**: Concurrent `/verify` calls can create duplicate `orders` (`RazorpayController.php:192-225`).
- **Misleading User Orders UI**: `resources/views/user/orders.blade.php:65-79` and `orders_show.blade.php:59-61,96` hardcode `Paid & Delivered` and show `Download ZIP` buttons even for `pending` or `rejected` UPI orders (though `DownloadController` blocks the actual download server-side).

---

## 8. Razorpay Integration Analysis

| Aspect | Current Implementation | Evidence | Risk / Gap |
|---|---|---|---|
| **SDK / Integration** | Official `razorpay/razorpay` PHP SDK (`Razorpay\Api\Api`) | `composer.json:12`, `RazorpayController.php:10,82` | Adequate |
| **Order Creation** | Calls `$api->order->create(...)` on `createOrder()` | `RazorpayController.php:82-93` | Falls back to client `amount` (`:61-62`) and client `currency` (`:78`) |
| **Amount Calculation** | `(int) round($project->effective_price * 100)` | `RazorpayController.php:60` | Assumes 2-decimal paise; UI displays `$` instead of `₹` |
| **Currency Handling** | `config('services.razorpay.currency', 'INR')`, overridable by `$request->input('currency')` | `config/services.php:41`, `RazorpayController.php:26,78` | **High**: Client can pass arbitrary currency |
| **Signature Verification** | `hash_hmac('sha256', $orderId . '|' . $paymentId, $this->keySecret)` + `hash_equals` | `RazorpayController.php:150-165` | **Critical**: Does not verify paid `amount`, `currency`, `status=captured`, or `notes.project_id` via Razorpay API |
| **Webhooks** | **None** | Searched `routes/` and `app/Http/Controllers/` | **High**: Lost orders if browser drops after payment |
| **Webhook Secret** | **None** | `config/services.php:38-42` | Missing `RAZORPAY_WEBHOOK_SECRET` |
| **Transaction Recording** | `orders.transaction_id` stores `razorpay_payment_id`; `razorpay_order_id` is not persisted | `RazorpayController.php:215` | Cannot reconcile Razorpay order IDs |
| **Duplicate Protection** | Non-locking `Order::where('transaction_id', $paymentId)->where('payment_status', 'paid')->first()` | `RazorpayController.php:192-194` | Race condition; `transaction_id` lacks `UNIQUE` index |
| **Refunds** | **None** | — | Manual refunds only via Razorpay dashboard; no DB status update |
| **Gateway Fee Tracking** | **None** | — | Cannot compute net margin on ₹29/₹69/₹99 orders |
| **API Route Auth** | `POST /api/create-order` & `/api/razorpay/create-order` have no `auth` middleware | `routes/api.php:16-21` | **Critical**: Unauthenticated order creation |

---

## 9. Customer Experience & UI Audit

- **Homepage (`resources/views/home.blade.php`)**:
  - **Broken Category Links (`UI-01`)**: `home.blade.php:126` passes `['category' => $category->id]`, while `MarketplaceController.php:28-31` filters by `slug` — clicking any homepage category returns 0 results.
  - **Fake Hardcoded Rating (`UI-02`)**: `home.blade.php:168` renders `<i class="bi bi-star-fill"></i> 4.9 (45)` on every featured card despite no reviews table existing.
  - **Dead Footer Links (`UI-03`)**: `partials/footer.blade.php:11,31-35,43-80` has `action="#"` on the newsletter form and `href="#"` on all social and footer links.
- **Marketplace Listing (`resources/views/marketplace/index.blade.php`)**:
  - **Missing Price Filter UI**: `MarketplaceController.php:40-45` supports `min_price`/`max_price`, but `marketplace/index.blade.php:34-84` has no price inputs.
  - **Pagination Styling**: `AppServiceProvider` does not call `Paginator::useBootstrapFive()`, risking Tailwind-styled pagination links inside Bootstrap 5.
- **Project Detail (`resources/views/marketplace/show.blade.php`)**:
  - Displays title, category, hardcoded `Version: 1.0.0` (`:28`), `Verified Code`, `Verified Seller`, gallery thumbnails (no lightbox/zoom JS), description, features, requirements, buyer guarantee, and up to 3 related projects.
  - **Conversion Friction**: Mandatory email verification (`verified` middleware) before checkout; no package comparison table; no student-specific deliverables breakdown (Viva/PPT/Video); no real customer reviews.
- **User Dashboard & Mobile Responsiveness**:
  - **Inaccessible Mobile Sidebar (`UI-04`)**: `user/orders.blade.php:7`, `orders_show.blade.php:7`, `downloads.blade.php:11`, and `wishlist.blade.php:7` hide the sidebar on `< lg` (`d-none d-lg-block`) without the `#mobileMenuToggle` button present in `user/dashboard.blade.php:15`.

---

## 10. Sales & Business Model Readiness (₹29 / ₹69 / ₹99 + Add-ons)

Target strategy: **Basic Source (₹29)**, **Student Complete Kit (₹69)**, **Guided Project Kit (₹99)** + Add-ons (**Viva Q&A ₹19**, **PPT ₹19**, **Installation Video ₹29**, **Documentation Upgrade ₹19**).

| # | Capability | Classification | Evidence / Gap |
|---|---|---|---|
| 1 | **Three pricing tiers per project** | **DOES NOT EXIST** | `projects` has only `price` and `discount_price`. |
| 2 | **Project-specific pricing** | **EXISTS AND WORKING** | `projects.price` and `projects.discount_price` per project (`Admin/ProjectController.php`). |
| 3 | **Optional add-ons** | **DOES NOT EXIST** | No add-ons table, checkout checkboxes, or order-item add-on storage. |
| 4 | **Package feature comparison** | **DOES NOT EXIST** | `projects.features` is a single JSON list; no tier-mapped feature matrix. |
| 5 | **Coupons & promotional pricing** | **EXISTS BUT INCOMPLETE** | Per-project `discount_price` exists; **no coupon codes**, expiry, usage limits, or promo engine. |
| 6 | **Related project recommendations** | **EXISTS AND WORKING** | `MarketplaceController.php:94-99` loads up to 3 same-category projects on `marketplace/show.blade.php:334-356`. |
| 7 | **Referral credits** | **DOES NOT EXIST** | No referral codes, attribution, or wallet/credit balance on `users`. |
| 8 | **Repeat purchases** | **EXISTS BUT INCOMPLETE** | Users can buy multiple projects over time (`orders` hasMany), but no cart/bundle upsell or loyalty pricing. |
| 9 | **Verified customer reviews** | **DOES NOT EXIST** | No `reviews` table or UI; `home.blade.php:168` hardcodes `4.9 (45)`. |
| 10 | **Abandoned cart tracking** | **DOES NOT EXIST** | No cart system and no pre-payment `pending` Razorpay order tracking. |
| 11 | **Sales analytics** | **EXISTS BUT INCOMPLETE** | `Admin\ReportController` sums raw `OrderItem::price` for paid orders; no funnel, AOV, add-on, or fee/profit metrics. |

---

## 11. SEO Audit

| SEO Element | Current State | Evidence | Impact |
|---|---|---|---|
| **Sitemap (`sitemap.xml`)** | **Missing** | Absent from `public/` and `routes/web.php` | Slow discovery of new project pages |
| **`robots.txt`** | **Too Permissive / Incomplete** | `public/robots.txt:1-2` (`User-agent: *`, `Disallow:`) | Allows crawling `/dashboard`, `/checkout`, `/admin`; no `Sitemap:` URL |
| **Canonical URLs** | **Missing** | No `rel="canonical"` in `layouts/app.blade.php` or views | Filter/sort/pagination URLs on `/marketplace` risk duplicate content |
| **Meta Titles & Descriptions** | **Present (Basic)** | `layouts/app.blade.php:8,10`, overridden on `home`, `marketplace/index`, `show`, `seller` | Good baseline, but lacks OG & Twitter tags |
| **Open Graph / Twitter Cards** | **Missing** | Absent from all layouts/views | Poor social/WhatsApp link previews (critical for student sharing) |
| **Structured Data (JSON-LD)** | **Missing** | No `Product`, `Offer`, or `BreadcrumbList` schema | Misses rich price/availability snippets in Google Search |
| **URL Slugs** | **Good (Projects) / Numeric (Sellers)** | `/projects/{slug}` (`routes/web.php:21`), `/sellers/{seller}` (`:22`) | Project URLs are SEO-friendly |
| **Image `alt` Attributes** | **Partial** | Thumbnails use `$project->title`; gallery uses generic `"Screenshot"` (`marketplace/show.blade.php:116`) | Missed image-search keywords |

---

## 12. Analytics & Unit Economics Readiness

### Currently Tracked
- `orders` (`total_amount`, `payment_status`, `payment_method`, `created_at`, `verified_at`)
- `order_items` (`project_id`, `price`)
- `downloads` (`user_id`, `order_item_id`, `ip_address`, `downloaded_at`)
- `users` (`created_at`), `projects` (`created_at`)

### Not Tracked
Visitors, unique project views, pricing section views, package selections, cart additions, checkout starts, payment failures, add-on selections, refunds, repeat-purchase cohorts, referral conversions, UTM/acquisition source.

### Unit Economics Calculability Assessment
- **Calculable today**: Gross GMV (paid orders), raw order count, simple AOV (`SUM(total_amount) / COUNT(paid orders)`), repeat buyer count (`users` with >1 paid order).
- **NOT calculable today**: Conversion rate (no visitor/session/view denominator), CAC (no UTM/ad spend tracking), Revenue per visitor, Add-on attachment rate, Refund rate (no refund tracking), Contribution per order (no Razorpay ~2% fee + GST tracking, no seller commission deduction in `Order`), Monthly operating profit.

---

## 13. Security Audit

| Finding ID | Severity | Issue | Evidence (File & Lines) | Recommended Fix |
|---|---|---|---|---|
| **SEC-01** | **CRITICAL** | **Payment Amount / Cross-Project Bypass**: `verifyPayment()` trusts client-supplied `slug`/`project_id` and never verifies paid `amount`, `currency`, or `notes` via Razorpay API. | `app/Http/Controllers/RazorpayController.php:127-225` | Fetch Razorpay order/payment from SDK (`$api->payment->fetch($paymentId)`), verify `status === 'captured'`, `amount === expectedPaise`, `currency === 'INR'`, and bind `project_id` + `user_id` from server-side `Order` / Razorpay `notes`. |
| **SEC-02** | **CRITICAL** | **Unauthenticated Razorpay API Routes & Arbitrary Amount**: `/api/create-order` & `/api/razorpay/create-order` lack `auth` middleware and accept client-supplied `amount` and `currency`. | `routes/api.php:16-21`, `RazorpayController.php:61-62,78` | Remove unauthenticated `/api/*` Razorpay routes or protect with `auth:sanctum`/session auth; never accept client `amount` or `currency`. |
| **SEC-03** | **HIGH** | **Stored XSS in SuperAdmin Activity Log**: Unescaped `{!! $item['description'] !!}` renders user-controlled names, emails, and transaction IDs. | `resources/views/superadmin/activities/index.blade.php:81`, `ActivityLogController.php:34,48,62,76,90` | Escape all dynamic values with `e()` before building HTML, or render structured text with `{{ }}`. |
| **SEC-04** | **HIGH** | **Duplicate Paid Order Race Condition**: `orders.transaction_id` is not `UNIQUE`; `verifyPayment()` checks duplicates without DB transaction or row lock. | `RazorpayController.php:192-225`, `2026_07_30_000004_...php:12` | Add `UNIQUE` index on `orders.transaction_id` (nullable unique) and wrap order creation in `DB::transaction()` with `lockForUpdate()`. |
| **SEC-05** | **HIGH** | **Public Disk Exposure of Sensitive Files**: Buyer UPI `payment_screenshots/` and paid `docs/` are stored on `public` disk, readable without auth. | `CheckoutController.php:37`, `Admin/ProjectController.php:109,193` | Move `payment_screenshots` and `documentation` to `private` disk and serve via authorized controller routes. |
| **SEC-06** | **HIGH** | **Unvalidated `gallery_images` Upload**: `Admin\ProjectController::store()` stores `gallery_images` without `image`/`mimes`/`max` validation. | `app/Http/Controllers/Admin/ProjectController.php:45-65,92-97` | Add `'gallery_images' => 'nullable|array|max:8'`, `'gallery_images.*' => 'image|mimes:jpeg,png,jpg,webp|max:4096'`. |
| **SEC-07** | **MEDIUM** | **Missing Rate Limiting**: Only buyer login and verification resend are throttled; admin/superadmin logins, registration, checkout, and support lack `throttle`. | `routes/web.php:30,73-74,82,86-87`, `routes/admin.php:26,32`, `routes/superadmin.php:25` | Apply `throttle` middleware to all auth, checkout, and support POST routes. |
| **SEC-08** | **MEDIUM** | **Missing `verifyPayment` Project Status Filter & `approve()` State Guard**: `verifyPayment()` doesn't check `approved`/`published`; `Admin\OrderController::approve()` doesn't check `payment_status === 'pending'`. | `RazorpayController.php:178-182`, `Admin/OrderController.php:60-88` | Enforce `approval_status = 'approved'` & `status = 'published'` in `verifyPayment()`, and require `payment_status === 'pending'` in `approve()`. |
| **SEC-09** | **LOW** | **Exception Message Disclosure & Default Secure Cookie**: `createOrder()` returns `$e->getMessage()`; `SESSION_SECURE_COOKIE` defaults to `null`. | `RazorpayController.php:117`, `config/session.php:172` | Return generic error message in production; set `SESSION_SECURE_COOKIE=true` in production `.env`. |

---

## 14. Performance Observations

- **CDN Dependencies**: Bootstrap CSS/JS, Bootstrap Icons, and jQuery are loaded from external CDNs (`layouts/app.blade.php:23-25,47-48`) without Subresource Integrity (`integrity`) attributes.
- **Unindexed Filter Columns**: `projects.status`, `projects.approval_status`, `projects.featured`, `projects.technology`, and `orders.payment_status` lack explicit database indexes in migrations.
- **Dynamic Activity Aggregation**: `SuperAdmin\ActivityLogController.php` queries 6 separate tables on every page load instead of reading a dedicated indexed `activity_logs` table.
- **N+1 / Count Queries**: `HomeController.php:24-26` uses `withCount`, which is good, while `Admin\ReportController` and `User\UserOrderController` should be monitored as order volume grows.

---

## 15. Missing Functionality & Technical Debt Summary

1. **Multi-tier packaging (`₹29 / ₹69 / ₹99`) & optional add-ons (`₹19 / ₹29`)** — completely absent.
2. **Razorpay Webhooks & Refund Lifecycle** — absent.
3. **Cart & Coupon/Referral Engine** — absent.
4. **Verified Reviews** — absent (currently faked as `4.9 (45)` on homepage).
5. **Currency Unification** — views hardcode `$` while Razorpay defaults to `INR`.
6. **Broken Homepage Category Links & Missing Price Filter UI**.
7. **Premature Download Buttons & Hardcoded `Paid` Labels** on user order views (`user/orders.blade.php`, `user/orders_show.blade.php`).
8. **Silent Placeholder `.txt` Fallback** in `DownloadController.php:48-53` when `project_file` is missing.
9. **Inaccessible Mobile Sidebar** on `user/orders`, `user/downloads`, and `user/wishlist`.

---

## 16. Future Implementation Roadmap (Phases A–J)

### Phase A: Database-Driven Pricing (₹29 / ₹69 / ₹99) & Currency Unification
- **Priority:** P0 (Immediate) | **Complexity:** Medium | **Dependencies:** SEC-01, SEC-02 fixes first
- **Database Changes:** Normalize `settings` (`currency_symbol = '₹'`, `currency_code = 'INR'`); add `project_packages` table (`id`, `project_id`, `slug` [`basic_source`, `student_kit`, `guided_kit`], `name`, `price`, `discount_price`, `is_default`, `sort_order`, `is_active`).
- **Backend Changes:** `App\Models\ProjectPackage`; helper `format_price($amount)` using `Setting`; update `MarketplaceController` price filter/sort to use min active package price.
- **Frontend Changes:** Replace all hardcoded `$` across `home`, `marketplace/*`, `checkout/*`, `user/*` with `{{ $platformSettings['currency_symbol'] }}` (₹).
- **Required Files:** `app/helpers.php`, `app/Models/ProjectPackage.php`, `app/Models/Project.php`, `resources/views/**/*.blade.php`.
- **Testing:** Feature tests for INR currency rendering, `discount_price < price` validation, and package price resolution.

### Phase B: Project-Specific Packages & Feature Matrix
- **Priority:** P0 | **Complexity:** Medium | **Dependencies:** Phase A
- **Database Changes:** Add `package_features` JSON or `project_package_features` table (`project_package_id`, `label`, `is_included`), plus `deliverables_json` / `project_assets` table mapping each tier to its downloadable assets.
- **Backend Changes:** Update `Admin\ProjectController` & `SuperAdminProjectController` to create/edit 3 tiers per project (with default ₹29/₹69/₹99 templates).
- **Frontend Changes:** Add 3-tier comparison selector cards on `resources/views/marketplace/show.blade.php` passing selected `package_id` to checkout.
- **Testing:** Admin CRUD tests for 3-tier creation and buyer package selection persistence.

### Phase C: Optional Checkout Add-Ons (Viva Q&A ₹19, PPT ₹19, Install Video ₹29, Docs ₹19)
- **Priority:** P1 | **Complexity:** Medium | **Dependencies:** Phase A, Phase B
- **Database Changes:** Create `project_addons` (`id`, `project_id`, `code`, `name`, `price`, `file_path`, `is_active`) and `order_item_addons` (`id`, `order_item_id`, `project_addon_id`, `name`, `price`). Add `package_id`, `package_name` to `order_items`.
- **Backend Changes:** Server-side total calculation in `CheckoutController` & `RazorpayController` (`package_effective_price + SUM(valid_selected_addons)`).
- **Frontend Changes:** Interactive add-on checkboxes on `checkout/index.blade.php` with live subtotal preview (display-only; server recalculates).
- **Testing:** Verify client cannot tamper with add-on prices or attach add-ons from another project.

### Phase D: Razorpay Checkout & Payment Reliability Improvements
- **Priority:** P0 (Blocker) | **Complexity:** High | **Dependencies:** None (Do immediately)
- **Database Changes:** Add `razorpay_order_id` (indexed), `currency`, `gateway_fee`, `platform_commission`, `refunded_at`, `refund_amount` to `orders`; add `UNIQUE` index on `orders.transaction_id`; create `webhook_events` (`id`, `event_id` unique, `event_type`, `payload`, `processed_at`).
- **Backend Changes:**
  - Lock down/remove unauthenticated `routes/api.php` Razorpay endpoints.
  - Create local `pending` `Order` *before* opening Razorpay modal.
  - In `RazorpayController::verifyPayment()`, fetch payment/order from Razorpay API and verify `status`, `amount`, `currency`, and `order_id`.
  - Add `POST /webhooks/razorpay` (CSRF-exempt, verified via `X-Razorpay-Signature` + `RAZORPAY_WEBHOOK_SECRET`) handling `payment.captured`, `payment.failed`, `refund.processed`.
- **Frontend Changes:** Handle payment retry & pending-verification polling state on `checkout/index.blade.php`.
- **Testing:** Mock Razorpay API responses for amount mismatch rejection, duplicate webhook idempotency, and race-condition prevention.

### Phase E: Secure Download Entitlements
- **Priority:** P1 | **Complexity:** Medium | **Dependencies:** Phase B, Phase C, Phase D
- **Database Changes:** Create `project_assets` (`id`, `project_id`, `asset_type` [`source`, `ppt`, `viva`, `video`, `docs`], `disk`=`private`, `file_path`, `min_package_tier`); add `asset_id` to `downloads`.
- **Backend Changes:** Refactor `DownloadController::downloadFile()` to authorize each asset against the purchased `OrderItem`'s `package_id` and `order_item_addons`; remove silent `.txt` fallback; move `payment_screenshots` & `documentation` to `private` disk.
- **Frontend Changes:** Fix `user/orders.blade.php` & `orders_show.blade.php` to show actual `payment_status` badges and only render download buttons for `paid` orders and entitled assets.
- **Testing:** Verify Basic Source buyer cannot download PPT/Viva assets unless included in kit or bought as add-on.

### Phase F: Coupons & Referral Programme
- **Priority:** P2 | **Complexity:** Medium | **Dependencies:** Phase A, Phase C
- **Database Changes:** Create `coupons` (`code` unique, `type`, `value`, `min_order_amount`, `max_uses`, `used_count`, `expires_at`, `is_active`), `coupon_usages`, and `referrals` (`referrer_id`, `referred_user_id`, `order_id`, `credit_amount`, `status`); add `discount_amount`, `coupon_id` to `orders`.
- **Backend Changes:** Coupon validation service + referral attribution on registration (`?ref=CODE`) + credit issuance upon first paid order.
- **Frontend Changes:** Promo code input on `checkout/index.blade.php`; referral link & credit balance widget in `user/dashboard.blade.php`.
- **Testing:** Coupon expiry, single-use per user, min-spend enforcement, and self-referral blocking.

### Phase G: Customer Reviews & Trust Indicators
- **Priority:** P2 | **Complexity:** Low–Medium | **Dependencies:** Phase D
- **Database Changes:** Create `reviews` (`id`, `user_id`, `project_id`, `order_item_id`, `rating` 1–5, `comment`, `is_verified_purchase`, `is_approved`).
- **Backend Changes:** Allow review submission only if user has a `paid` `OrderItem` for the project; compute real average rating & count.
- **Frontend Changes:** Remove hardcoded `4.9 (45)` in `home.blade.php:168`; render verified review list & rating breakdown on `marketplace/show.blade.php` and cards.
- **Testing:** Unpurchased user gets 403 on review submission.

### Phase H: Conversion Funnel Analytics
- **Priority:** P2 | **Complexity:** Medium | **Dependencies:** Phase A–D
- **Database Changes:** Create `analytics_events` (`id`, `session_id`, `user_id`, `event_name`, `project_id`, `package_id`, `metadata_json`, `utm_source`, `utm_medium`, `utm_campaign`, `created_at`).
- **Backend Changes:** Lightweight event logger service for `project_view`, `package_select`, `checkout_start`, `addon_toggle`, `payment_success`, `payment_failed`, `download_complete`.
- **Frontend Changes:** Non-blocking `navigator.sendBeacon` / fetch event calls on project detail & checkout pages.
- **Testing:** Verify event recording without blocking page render.

### Phase I: Admin Sales & Profitability Dashboard
- **Priority:** P2 | **Complexity:** Medium | **Dependencies:** Phase D, Phase H
- **Database Changes:** Uses `orders` (`gateway_fee`, `platform_commission`, `refund_amount`), `order_item_addons`, and `analytics_events`.
- **Backend Changes:** Extend `SuperAdmin\DashboardController` and `Admin\ReportController` to compute Conversion Rate, AOV, Add-on Attachment Rate, Refund Rate, Net Contribution per Order, and Monthly Operating Profit.
- **Frontend Changes:** KPI cards and funnel breakdown in SuperAdmin & Admin dashboards.
- **Testing:** Unit/feature tests for net profit calculation (`gross - gateway_fee - refunds`).

### Phase J: SEO & Customer Acquisition Improvements
- **Priority:** P1 | **Complexity:** Low | **Dependencies:** Phase A
- **Database Changes:** Optional `meta_title`, `meta_description` on `categories` & `projects`.
- **Backend Changes:** Dynamic `GET /sitemap.xml` route caching published projects & categories; fix `home.blade.php:126` category links to use `$category->slug`; call `Paginator::useBootstrapFive()` in `AppServiceProvider`.
- **Frontend Changes:** Add `<link rel="canonical">`, Open Graph / Twitter Card tags, JSON-LD `Product` + `Offer` + `BreadcrumbList` schema on `marketplace/show.blade.php`; tighten `public/robots.txt`; fix dead footer links.
- **Testing:** Assert `/sitemap.xml` returns `200` XML with only `approved` + `published` projects.
