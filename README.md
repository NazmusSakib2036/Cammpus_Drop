# CampusDrop — AI-Powered 3D Campus Merchandise & Custom Bulk-Order Marketplace

![CampusDrop](https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=1200&auto=format&fit=crop&q=80)

**CampusDrop** is an AI-powered 3D campus merchandise and custom bulk-order marketplace built for university students, campus clubs, departments, event organizers, designers, and verified apparel manufacturers.

---

## 🌟 Key Features

### 1. Interactive 3D Product Customizer (Three.js)
- **3D Garment Models:** T-Shirts, Hoodies (320 GSM French Terry), Caps, and Canvas Totes.
- **360° Real-time Orbit & Zoom:** Dynamic lighting with ambient and neon rim highlights.
- **Camera Presets:** Front, Back, Left Side, and Right Side camera snap.
- **Custom Decals & Text:** Drag, scale, vertical position, rotation, and typography styles.
- **Dynamic Color & Finish:** Obsidian Black, Electric Violet, Arctic White, Midnight Indigo, Forest Green, and Crimson Ruby with combed cotton, fleece, or dryfit mesh shaders.
- **Undo / Redo History:** Full state management with snapshot export for factory print packs.

### 2. AI Merchandise Design Studio
- **Neural Text-to-Design:** Synthesizes 4 print-ready vector concepts per prompt.
- **Automatic Silhouette Isolation:** Clean vector borders and balanced negative space for DTF/screenprinting.
- **Seamless 3D Bridge:** One-click transfer of generated concepts directly onto the 3D model.
- **AI Club Package Generator:** Generates cohesive merchandise suites for university events and societies.
- **AI Design Advisor:** Generates slogans, color palettes, and garment print placement tips.
- **Provider Abstraction:** Supports OpenAI DALL-E 3 with automatic stylized vector fallback if API key is not present.

### 3. Smart Group & Bulk Ordering
- **Progressive Volume Tiers:** Milestone discounts (1-9 pcs: standard, 10-29 pcs: 10% off, 30-49 pcs: 18% off, 50+ pcs: 28% off).
- **Live Progress Tracking:** Dynamic quantity progress bar and deadline countdown.
- **Participant Manager:** Real-time size, color, and quantity tracking.
- **Event Merchandise Planner:** Interactive budget forecasting tool for fest organizers.

### 4. Collaborative Club Review Hub
- **Club Workspace:** Review design proposals, version iterations, and feedback streams.
- **Member Voting:** Upvote/downvote system with discussion threads.
- **Verification Workflow:** Club executive review before triggering production.

### 5. Verified Supplier Portal & Production Tracking
- **Audited Factory Profiles:** Portfolio showcase, MOQ thresholds, lead times, and capacity.
- **Milestone Stepper:** Order Placed &rarr; Payment Confirmed &rarr; Supplier Assigned &rarr; Production Started &rarr; Quality Check &rarr; Ready for Dispatch &rarr; Shipped &rarr; Delivered.
- **Courier Integration:** Steadfast Courier tracking number & URL assignment.
- **Garment Authenticity QR Code:** Unique QR code generated for every order to verify authentic campus apparel.

### 6. Payments & Business Security
- **Multi-Gateway Support:** Server-side verification for bKash, Nagad, SSLCommerz, and Cash on Campus Delivery.
- **Printable Tax Invoice:** Clean printable template with item breakdowns, QR badges, and billing data.
- **Coupon System:** Percentage and fixed discount codes (e.g. `CAMPUS10`, `FREESHIP`).

---

## 🛠️ Technology Stack

- **Backend:** PHP 8.2+ &bull; Laravel 12 &bull; Eloquent ORM &bull; Blade Templates
- **Database:** MySQL (Relational schema, foreign keys, soft deletes)
- **Frontend & 3D:** Tailwind CSS 4 &bull; Three.js &bull; GSAP & ScrollTrigger &bull; Chart.js &bull; SweetAlert2 &bull; Alpine.js
- **Asset Bundler:** Vite

---

## 👥 Evaluator Test Accounts (1-Click Demo Switcher)

A persistent demo bar is available at the top of the application to instantly test all roles without re-typing passwords:

| Role | Email | Password | Primary Portal |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `admin@campusdrop.com` | `password123` | `/admin-panel/dashboard` |
| **Club Representative** | `club@campusdrop.com` | `password123` | `/club/dashboard` |
| **Supplier / Factory** | `supplier@campusdrop.com` | `password123` | `/supplier-portal` |
| **Campus Designer** | `designer@campusdrop.com` | `password123` | `/designs` |
| **Student / Customer** | `student@campusdrop.com` | `password123` | `/customer/dashboard` |

---

## 🚀 Running the Application

### 1. Start the Laravel Server
```bash
php artisan serve
```
Access the application at `http://localhost:8000`.

### 2. Run Database Migrations & Seeders (If re-initializing)
```bash
php artisan migrate:fresh --seed
```

### 3. Compile Frontend Assets (Vite)
```bash
npm run build
# Or for live hot module reloading:
npm run dev
```

### 4. Run Automated Tests
```bash
.\vendor\bin\phpunit
```

---

## 📂 Core Project Architecture

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AiStudioController.php       # AI Design Studio & Vector generation
│   │   ├── AuthController.php           # Authentication & Demo Role Switcher
│   │   ├── ClubController.php           # Clubs, Collaborative workspace, Event planner
│   │   ├── CommunityDesignController.php # Community showcase & voting
│   │   ├── CustomizerController.php     # 3D Product Customizer Studio
│   │   ├── DashboardController.php      # Customer, Club & Admin Dashboards
│   │   ├── HomeController.php           # Landing page & Marketing
│   │   ├── OrderController.php          # Checkout, Tracking, Invoice & QR
│   │   ├── ProductController.php        # Catalog, Sizing & Pricing API
│   │   └── SupplierController.php       # Directory & Supplier Portal
│   └── Middleware/
│       └── RoleMiddleware.php           # Role-based access control
├── Models/                              # Eloquent Models & Relationships
└── Services/
    ├── AiDesignService.php              # Neural Vector Synthesis & OpenAI abstraction
    ├── PaymentService.php               # Gateway simulation & server-side verification
    ├── PricingService.php               # Volume tier discounts & print breakdown
    ├── QrCodeService.php                # Garment authenticity QR engine
    └── SizeRecommendationService.php    # Smart height/weight sizing algorithm
```

---

*CampusDrop &copy; 2026. Built with precision for university communities.*
