# Eco-Lave — Hybrid E-Commerce Platform (Physical & Digital)

A production-ready, lightweight **hybrid e-commerce platform** built with **Laravel 13**, **Filament v5**, **Alpine.js**, and **Tailwind CSS**. Engineered specifically for high-conversion single-product landing pages, **Cash on Delivery (COD)** physical orders, and **manual-fulfillment digital products/subscriptions** with secure payment proof verification and dual-factor order tracking.

Optimized to run smoothly on low-resource **2GB RAM shared hosting** (no Redis or Node.js daemon required in production) while supporting **4 languages** (`fr`, `ar`, `tn`, `en`) with full **RTL/LTR** layout parity and **Progressive Web App (PWA)** installation.

---

## Key Features

- **Hybrid Catalog**: Sell both **physical goods** (stock tracking, Tunisian Governorates/Delegations, COD) and **digital products/subscriptions** (Netflix, Spotify, game keys, gift cards, manual fulfillment).
- **High-Converting Landing Pages (`/p/{slug}`)**: Fast mobile-first 1-click checkout form, dynamic per-product custom fields, trust badges, Meta Pixel integration, and JSON-LD SEO schema.
- **Offline & Local Payment Workflows**: Built-in support for **D17 (Tunisia Post)**, **Sobflous**, **Bank Transfer (RIB)**, and **Cash on Delivery (COD)** with 1-click copy account numbers and private payment receipt uploads.
- **Dual-Factor Order Tracking (`/track/{code}`)**: Collision-proof `ORD-XXXXXXXX` tracking codes with automatic session ownership on checkout and phone-number verification for returning devices.
- **Secure Digital Delivery**: Admin delivers account credentials or activation keys directly in Filament v5; customers unlock and copy them safely inside the tracking portal (plus 1-click pre-filled WhatsApp delivery links).
- **Filament v5 Admin Panel (`/admin`)**: Full CRUD for Products, Hierarchical Categories, Orders, Payment Methods, Multilingual FAQs, Store Settings, PWA configuration, and Theme Colors.
- **Update History & Changelog (`/admin/system-updates`)**: Built-in deployment history viewer that parses Git commits (`feat`, `fix`, `security`, `chore`), supports live filtering/search, and exports structured Markdown release reports.
- **Multilingual & RTL Ready**: Seamless switching between French (`fr`), Modern Standard Arabic (`ar`), Tunisian Derja (`tn`), and English (`en`) with logical RTL CSS layout and vector icons (Google Material Symbols).
- **PWA Support**: Dynamic Web App Manifest (`/manifest.json`), service worker (`/sw.js`), and customizable install banner.

---

## Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | PHP 8.3 / 8.4, Laravel 13 |
| **Admin Panel** | Filament v5 (Livewire, Schemas, Tables, Infolists) |
| **Frontend** | Blade, Tailwind CSS, Alpine.js, Google Material Symbols |
| **Database** | SQLite (local/testing) / MySQL / MariaDB (production) |
| **Asset Bundling** | Vite 8 |
| **Testing** | PHPUnit 12 (Feature & Security Test Suites) |
| **CI/CD** | GitHub Actions + Secret-Protected Webhook (`X-Deploy-Secret`) |

---

## Order Workflows

### 1. Physical Products (Shipping & COD)

```mermaid
flowchart LR
    A["Product Page /p/{slug}"] --> B["Customer Fills Name, Phone, Wilaya, Delegation & Address"]
    B --> C["TunisiaGeography Validates Wilaya & Delegation"]
    C --> D["Atomic DB Transaction & Row Lock (lockForUpdate)"]
    D --> E["Decrement stock_quantity & Create ORD-XXXXXXXX"]
    E --> F["Redirect to /track/ORD-XXXXXXXX (Session Verified)"]
    F --> G["Admin Ships Order & Marks Delivered"]
```

- **Geographic Validation**: Validates all **24 Tunisian Governorates (Wilayas)** and their exact **Delegations** server-side via `App\Helpers\TunisiaGeography`.
- **Inventory Integrity**: Physical products require a valid `stock_quantity`. Checkout runs inside `DB::transaction(..., 3)` using **pessimistic row locking** (`lockForUpdate()`) to prevent overselling under concurrent requests.
- **Shipping Calculation**: Automatically adds the configurable flat `shipping_fee` from `StoreSetting`.
- **Payment Method Scoping**: Only payment methods marked `physical` or `all` (such as Cash on Delivery or Bank Transfer) appear on physical product pages.

### 2. Digital Products & Subscriptions (Manual Fulfillment)

```mermaid
flowchart LR
    A["Digital Product Page /p/{slug}"] --> B["Fill Name, Phone, Email & Custom Fields"]
    B --> C["Select D17 / Sobflous / Bank Transfer"]
    C --> D["Order Created: status = pending_payment"]
    D --> E["Tracking Page Shows Payment Info & 1-Click Copy"]
    E --> F["Customer Uploads Receipt Screenshot (Private Disk)"]
    F --> G["Admin Reviews Receipt & Verifies Payment"]
    G --> H["Admin Enters Credentials / Key & Marks Delivered"]
    H --> I["Customer Unlocks & Copies Code on /track/{code}"]
```

- **Unlimited or Capped Stock**: Digital products support `nullable` `stock_quantity` (unlimited when `null`, or decremented atomically when capped).
- **Dynamic Custom Fields**: Merchants can define custom checkout fields per product (e.g., `player_id`, account email, region dropdown, notes) with server-side type, option, required, and length validation (`max:500`).
- **Private Receipt Storage**: Uploaded screenshots (`jpeg`, `png`, `jpg`, `webp`, max 5 MB) are renamed with random tokens and stored on Laravel's **private `local` disk** (`storage/app/private/receipts/`), never exposed directly under `/public/storage`.
- **How the Customer Receives the Digital Code / Account**:
  1. In `/admin/orders`, the admin inspects the receipt via the authenticated preview endpoint (`/admin/orders/{order}/receipt`).
  2. The admin clicks **"Livrer Compte"** (Deliver Account), pastes the account login/key into `digital_credentials`, and submits.
  3. The order automatically updates to `status = delivered` and `payment_status = verified`.
  4. On **`/track/{tracking_code}`**, once the customer's session is verified, the dark credentials box displays the exact key/credentials with a **1-click Copy button** (with fallback support for mobile browsers).
  5. Simultaneously, the admin can click the **WhatsApp** action button to open a pre-filled `wa.me` message containing the order reference and credentials.

---

## Order Tracking by Code (`/track/{code}`)

Every order receives a unique, collision-proof tracking code formatted as **`ORD-XXXXXXXX`** (8 uppercase alphanumeric characters).

```mermaid
sequenceDiagram
    participant C as Customer
    participant App as StoreController
    participant RL as RateLimiter
    participant DB as Database

    C->>App: GET /track/ORD-XXXXXXXX
    App->>DB: Fetch order & items
    alt Session already verified (checkout / prior unlock) OR Admin
        App-->>C: Full order view + digital credentials + receipt link
    else Unverified visitor
        App-->>C: Redacted view (masked phone, hidden address, null credentials) + Verification form
        C->>App: POST /track/verify-phone (tracking_code, phone)
        App->>RL: Check attempts (max 5 / 15 min per order + IP)
        alt Rate limited
            RL-->>C: 429 / Verification error
        else Normalized phone matches
            App->>RL: Clear limiter
            App-->>C: Set session verified_tracking_{code} = true
        else Mismatch
            App->>RL: Hit limiter (900s decay)
            App-->>C: 422 / Error message
        end
    end
```

### Status Stepper Progression
1. **Order Received** (`pending_payment`) — Order recorded and tracking code issued.
2. **Payment Verification** (`uploaded` / confirmed for COD) — Receipt screenshot awaiting review.
3. **Processing / Fulfillment** (`processing`) — Preparing package or purchasing digital account/key.
4. **Delivered** (`delivered`) — Package delivered or digital credentials unlocked in the tracking portal.

---

## Security Architecture

This project implements defense-in-depth protections across authentication, data exposure, file handling, concurrency, and deployment:

- **Dual-Factor Order Privacy & Server-Side Redaction**: Visiting `/track/{code}` without a verified session never leaks `digital_credentials`, `customer_email`, full phone number, full delivery address, `custom_fields`, or `payment_receipt_path`. Sensitive fields are stripped **server-side** before rendering the view.
- **No Verification Escalation via Receipt Upload**: Uploading a receipt to `POST /track/{code}/receipt` does **not** grant session verification, preventing attackers from hijacking unverified order sessions.
- **Receipt Overwrite Protection**: Once a receipt is `uploaded` (under review) or `verified`, further uploads are rejected. Re-uploads are permitted only if the admin explicitly rejects the receipt (`payment_status = failed`).
- **Private Receipt Streaming**: Customer receipts are served only via `/track/{order:tracking_code}/receipt` (requires verified session or admin), and admin receipts via `/admin/orders/{order}/receipt` (requires admin authorization). The fallback `/storage/{path}` route explicitly blocks `receipts/`, directory traversal (`..`, `\`), and executable/config file extensions.
- **Rate Limiting & Brute-Force Defense**:
  - Checkout: `5 requests/min` per IP (`throttle:5,1`).
  - Tracking lookup & receipt streaming: `30 requests/min` per IP (`throttle:30,1`).
  - Receipt upload: `3 requests/min` per IP (`throttle:3,1`).
  - Phone verification: locked for **15 minutes** after **5 consecutive failed attempts** per order + IP.
- **Fail-Closed Cloudflare Turnstile (Optional)**: Disabled by default for local dev; when enabled in production, rejects blank tokens, Cloudflare dummy test keys, and upstream verification errors instead of failing open.
- **Atomic Stock Locking & Idempotency**: Uses `lockForUpdate()` inside database transactions to eliminate race conditions, plus a 45-second duplicate-submission idempotency window keyed on phone, product, and total amount.
- **Security Headers Middleware**: Attaches `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, and strips `X-Powered-By`.
- **Admin Access Control**: Filament panel access checks `users.is_admin` or a comma-separated `ADMIN_EMAILS` allowlist configured via environment variables (no hardcoded personal emails).
- **XML-Safe Sitemap**: Escapes sitemap URLs and timestamps with `ENT_XML1`.
- **Secret-Free CI/CD**: Deployment URL and secret are read exclusively from GitHub Actions Secrets and passed via the `X-Deploy-Secret` HTTP header (verified with `hash_equals`), avoiding secret leakage in query logs or source control.

---

## Project Structure

```text
app/
├── Filament/
│   ├── Pages/
│   │   ├── Auth/Login.php              # Admin login with optional Turnstile
│   │   ├── ManageSettings.php          # Store branding, theme, SEO, PWA, Turnstile
│   │   └── SystemUpdates.php           # Git changelog viewer & Markdown report export
│   ├── Resources/
│   │   ├── Categories/                 # Hierarchical parent/child categories CRUD
│   │   ├── Faqs/                       # Multilingual FAQs CRUD (FR, AR, TN, EN)
│   │   ├── Orders/                     # Orders CRUD, private receipt review, WhatsApp & digital delivery
│   │   ├── PaymentMethods/             # D17, Sobflous, RIB, COD CRUD (scoped by product type)
│   │   └── Products/                   # Physical & digital products CRUD + dynamic custom fields
│   └── Widgets/StatsOverview.php       # Dashboard KPIs
├── Helpers/TunisiaGeography.php        # 24 Governorates & Delegations validation map
├── Http/
│   ├── Controllers/
│   │   ├── PwaController.php           # Dynamic Web App Manifest generator
│   │   └── StoreController.php         # Catalog, checkout, tracking, verification & receipt streaming
│   └── Middleware/
│       ├── SecurityHeaders.php         # Hardening HTTP response headers
│       └── SetLocale.php               # FR / AR / TN / EN locale handler
├── Models/                             # Order, OrderItem, Product, Category, PaymentMethod, Faq, StoreSetting, User
└── Rules/TurnstileRule.php             # Fail-closed Cloudflare Turnstile validator
resources/views/
├── layouts/store.blade.php             # Responsive RTL/LTR storefront layout
├── store/                              # index, categories, category, product, track
└── filament/pages/system-updates.blade.php
routes/web.php                          # Rate-limited routes & hardened storage fallback
lang/                                   # fr.json, ar.json, tn.json, en.json
tests/Feature/                          # Functional, concurrency, security & adversarial test suites
```

---

## Local Setup

### Prerequisites
- PHP `^8.3` with `mbstring`, `xml`, `ctype`, `iconv`, `intl`, `pdo_sqlite` (or `pdo_mysql`), `bcmath`, `fileinfo`
- Composer
- Node.js & npm (for compiling Vite assets locally)

### Installation

```bash
git clone https://github.com/haithem-rtibi/eco-lave.git
cd eco-lave

composer install
cp .env.example .env
php artisan key:generate

# Create local SQLite database and run migrations + seeders
touch database/database.sqlite
php artisan migrate --seed

# Link public storage and build frontend assets
php artisan storage:link
npm install
npm run build

# Start development server
php artisan serve
```

> **Note on Seed Credentials**: Set `SEED_ADMIN_EMAIL` and `SEED_ADMIN_PASSWORD` in your `.env` before running `php artisan db:seed`. Do **not** commit `.env` or `.env.production` files.

### Environment Variables

See [`.env.example`](.env.example) for the complete list:

| Variable | Purpose |
|---|---|
| `APP_VERSION` | Displayed version in storefront footer & admin panel |
| `ADMIN_EMAILS` | Optional comma-separated allowlist for Filament admin access |
| `SEED_ADMIN_EMAIL` / `SEED_ADMIN_PASSWORD` | Initial admin account created by `DatabaseSeeder` |
| `CLOUDFLARE_TURNSTILE_ENABLED` | Enable/disable anti-bot verification (`false` by default) |
| `CLOUDFLARE_TURNSTILE_KEY` / `SECRET` | Cloudflare Turnstile keys (required only when enabled) |
| `APP_REPO_URL` | Repository URL linked inside `/admin/system-updates` |
| `DEPLOY_SECRET` | Shared secret checked by `public/cpanel_deploy.php` via `X-Deploy-Secret` |

---

## Testing & Verification

Run the automated test suite (covers order flows, physical/digital stock concurrency, dual-factor tracking privacy, adversarial bypass attempts, receipt security, categories, PWA, settings, and changelog export):

```bash
php artisan test
```

Build production frontend assets:

```bash
npm run build
```

---

## Update History & Changelog

The application preserves its full evolution history inside the **Admin Panel** at **`/admin/system-updates`**:
- Parses the last 50 Git commits categorized into `feat`, `fix`, `security`, and `chore`.
- Provides live category filtering, keyword/hash search, and cached metadata.
- Exports a structured **Markdown Release Report (`.md`)** with system info and deployment metrics.

---

## Deployment (Shared Hosting / CI/CD)

1. Configure GitHub Actions repository secrets:
   - `DEPLOY_URL` — Full URL to `cpanel_deploy.php`
   - `DEPLOY_SECRET` — Matching secret configured in the server environment
   - `APP_HEALTH_URL` — Live application URL for post-deploy HTTP 200 verification
2. Push to `master` — GitHub Actions runs `php artisan test`, triggers the webhook using the `X-Deploy-Secret` header, clears caches, runs migrations, and verifies live health.

---

## License

This project is open for portfolio demonstration under the [MIT License](https://opensource.org/licenses/MIT).
