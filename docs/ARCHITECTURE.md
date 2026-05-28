# 🏗️ ARCHITECTURE.md — البنية التقنية لمنصة "اسأل قلقيلية"
> **Stack:** Laravel 12 · Livewire 3 · Tailwind CSS v4.1 · MySQL 8 · Blade  
> **Pattern:** Modular Monolith → قابل للتحول إلى Microservices

---

## 📌 جدول المحتويات

1. [نظرة عامة على المعمارية](#1-نظرة-عامة-على-المعمارية)
2. [هيكل المجلدات الكاملة](#2-هيكل-المجلدات-الكامل)
3. [Architectural Patterns](#3-architectural-patterns)
4. [الباقات والحزم المقترحة](#4-الباقات-والحزم-المقترحة)
5. [Security Architecture](#5-security-architecture)
6. [Performance Optimization](#6-performance-optimization)
7. [Deployment Architecture](#7-deployment-architecture)
8. [Testing Strategy](#8-testing-strategy)
9. [Caching Strategy](#9-caching-strategy)
10. [Logging & Monitoring](#10-logging--monitoring)

---

## 1. نظرة عامة على المعمارية

### 🔷 Architecture Overview Diagram

```
╔══════════════════════════════════════════════════════════════════╗
║                     CLIENT LAYER                                  ║
║  ┌──────────────┐  ┌──────────────┐  ┌─────────────────────┐   ║
║  │  Browser     │  │  Mobile PWA  │  │  Admin Dashboard    │   ║
║  │  (Blade+TW)  │  │  (Responsive)│  │  (Livewire)         │   ║
║  └──────┬───────┘  └──────┬───────┘  └──────────┬──────────┘   ║
╠═════════╪════════════════╪══════════════════════╪══════════════╣
║                     APPLICATION LAYER                             ║
║  ┌──────┴───────────────────────────────────────┴──────────┐    ║
║  │               Laravel 12 Application                     │    ║
║  │  ┌─────────┐ ┌──────────┐ ┌─────────┐ ┌────────────┐  │    ║
║  │  │ Routes  │ │Middleware│ │ Modules │ │  Livewire  │  │    ║
║  │  └────┬────┘ └────┬─────┘ └────┬────┘ └─────┬──────┘  │    ║
║  │       └───────────┴────────────┴─────────────┘         │    ║
║  │  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐  │    ║
║  │  │Controllers│ │ Services │ │Repositories│ │  Events │  │    ║
║  │  └──────────┘ └──────────┘ └──────────┘ └──────────┘  │    ║
║  └──────────────────────────────────────────────────────────┘   ║
╠══════════════════════════════════════════════════════════════════╣
║                     DATA LAYER                                    ║
║  ┌──────────────┐  ┌──────────────┐  ┌─────────────────────┐   ║
║  │  MySQL 8.0   │  │  Redis Cache │  │   File Storage      │   ║
║  │  (Primary DB)│  │  (Sessions,  │  │   (Local/S3)        │   ║
║  │              │  │   Cache,     │  │                     │   ║
║  │              │  │   Queue)     │  │                     │   ║
║  └──────────────┘  └──────────────┘  └─────────────────────┘   ║
╠══════════════════════════════════════════════════════════════════╣
║                     EXTERNAL SERVICES                             ║
║  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌─────────────────┐   ║
║  │ Google   │ │  Mailgun │ │ OpenAI / │ │  WhatsApp       │   ║
║  │ Maps API │ │  (Email) │ │  Gemini  │ │  Business API   │   ║
║  └──────────┘ └──────────┘ └──────────┘ └─────────────────┘   ║
╚══════════════════════════════════════════════════════════════════╝
```

### 🎯 المبادئ المعمارية الأساسية

| المبدأ | التطبيق |
|--------|----------|
| **Modular Monolith** | تقسيم الكود لـ Modules منطقية بدلاً من Microservices مبكراً |
| **Service Layer** | فصل business logic عن Controllers |
| **Repository Pattern** | فصل Data Access عن Business Logic |
| **Event-Driven** | استخدام Laravel Events للعمليات المعقدة |
| **Queue-First** | كل عملية ثقيلة تذهب لـ Queue |
| **Cache-Aggressively** | تخزين مؤقت لكل البيانات الثابتة نسبياً |

---

## 2. هيكل المجلدات الكامل

```
ask-qalqilya/
├── 📁 app/
│   ├── 📁 Http/
│   │   ├── 📁 Controllers/
│   │   │   ├── 📁 Public/              ← صفحات عامة (Guest)
│   │   │   │   ├── HomeController.php
│   │   │   │   ├── SearchController.php
│   │   │   │   ├── BusinessController.php
│   │   │   │   ├── CategoryController.php
│   │   │   │   └── JobController.php
│   │   │   ├── 📁 Auth/
│   │   │   │   ├── LoginController.php
│   │   │   │   ├── RegisterController.php
│   │   │   │   └── SocialAuthController.php
│   │   │   ├── 📁 Owner/               ← لوحة صاحب المتجر
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── BusinessProfileController.php
│   │   │   │   ├── JobPostingController.php
│   │   │   │   ├── GalleryController.php
│   │   │   │   └── AnalyticsController.php
│   │   │   ├── 📁 Admin/               ← لوحة الإدارة
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── BusinessApprovalController.php
│   │   │   │   ├── UserManagementController.php
│   │   │   │   ├── CategoryController.php
│   │   │   │   ├── ReportController.php
│   │   │   │   └── SettingsController.php
│   │   │   └── 📁 API/                 ← API Endpoints
│   │   │       ├── V1/
│   │   │       │   ├── BusinessApiController.php
│   │   │       │   ├── SearchApiController.php
│   │   │       │   └── JobApiController.php
│   │   │       └── AIController.php
│   │   ├── 📁 Middleware/
│   │   │   ├── IsOwner.php
│   │   │   ├── IsAdmin.php
│   │   │   ├── CheckSubscription.php
│   │   │   ├── SetLocale.php          ← RTL/LTR
│   │   │   └── TrackPageView.php
│   │   ├── 📁 Livewire/
│   │   │   ├── 📁 Public/
│   │   │   │   ├── SearchBar.php       ← بحث ذكي real-time
│   │   │   │   ├── BusinessFilter.php  ← فلاتر ديناميكية
│   │   │   │   ├── ReviewForm.php
│   │   │   │   └── MapSearch.php
│   │   │   ├── 📁 Owner/
│   │   │   │   ├── ProfileEditor.php
│   │   │   │   ├── GalleryManager.php
│   │   │   │   ├── JobManager.php
│   │   │   │   └── AnalyticsDashboard.php
│   │   │   └── 📁 Admin/
│   │   │       ├── BusinessApproval.php
│   │   │       ├── UserTable.php
│   │   │       └── StatsOverview.php
│   │   └── 📁 Requests/               ← Form Validation
│   │       ├── StoreBusiness.php
│   │       ├── UpdateBusiness.php
│   │       ├── StoreJob.php
│   │       └── StoreReview.php
│   ├── 📁 Models/
│   │   ├── User.php
│   │   ├── Business.php
│   │   ├── Category.php
│   │   ├── SubCategory.php
│   │   ├── BusinessHour.php
│   │   ├── BusinessGallery.php
│   │   ├── Job.php
│   │   ├── JobApplication.php
│   │   ├── Review.php
│   │   ├── ReviewReply.php
│   │   ├── Tag.php
│   │   ├── Subscription.php
│   │   ├── Advertisement.php
│   │   ├── PageView.php
│   │   └── ActivityLog.php
│   ├── 📁 Services/                   ← Business Logic
│   │   ├── BusinessService.php
│   │   ├── SearchService.php
│   │   ├── GeoService.php             ← خدمات الخريطة
│   │   ├── ReviewService.php
│   │   ├── JobService.php
│   │   ├── SubscriptionService.php
│   │   ├── NotificationService.php
│   │   └── AI/
│   │       ├── AIAssistantService.php
│   │       ├── EmbeddingService.php
│   │       └── RecommendationService.php
│   ├── 📁 Repositories/               ← Data Access
│   │   ├── BusinessRepository.php
│   │   ├── JobRepository.php
│   │   ├── ReviewRepository.php
│   │   └── SearchRepository.php
│   ├── 📁 Events/
│   │   ├── BusinessRegistered.php
│   │   ├── BusinessApproved.php
│   │   ├── ReviewPosted.php
│   │   └── JobApplicationSubmitted.php
│   ├── 📁 Listeners/
│   │   ├── SendWelcomeEmail.php
│   │   ├── NotifyOwnerOnApproval.php
│   │   └── UpdateSearchIndex.php
│   ├── 📁 Jobs/                       ← Queue Jobs
│   │   ├── ProcessBusinessImages.php
│   │   ├── SendEmailNotification.php
│   │   ├── GenerateAIDescription.php
│   │   └── UpdateSitemapJob.php
│   ├── 📁 Notifications/
│   │   ├── BusinessApprovedNotification.php
│   │   ├── NewReviewNotification.php
│   │   └── JobApplicationNotification.php
│   ├── 📁 Policies/
│   │   ├── BusinessPolicy.php
│   │   └── JobPolicy.php
│   └── 📁 Traits/
│       ├── HasSlug.php
│       ├── HasGeoLocation.php
│       └── HasMediaUploads.php
│
├── 📁 config/
│   ├── app.php
│   ├── qalqilya.php                   ← إعدادات المشروع المخصصة
│   └── ai.php                         ← إعدادات AI
│
├── 📁 database/
│   ├── 📁 migrations/
│   ├── 📁 seeders/
│   │   ├── DatabaseSeeder.php
│   │   ├── CategorySeeder.php
│   │   ├── BusinessSeeder.php         ← بيانات تجريبية
│   │   └── AdminUserSeeder.php
│   └── 📁 factories/
│
├── 📁 resources/
│   ├── 📁 views/
│   │   ├── 📁 layouts/
│   │   │   ├── app.blade.php           ← Layout العام
│   │   │   ├── owner.blade.php         ← Layout لوحة المتجر
│   │   │   └── admin.blade.php         ← Layout الإدارة
│   │   ├── 📁 components/             ← Blade Components
│   │   │   ├── business-card.blade.php
│   │   │   ├── star-rating.blade.php
│   │   │   ├── category-chip.blade.php
│   │   │   ├── search-bar.blade.php
│   │   │   ├── map-embed.blade.php
│   │   │   └── alert.blade.php
│   │   ├── 📁 public/                 ← صفحات عامة
│   │   │   ├── home.blade.php
│   │   │   ├── search.blade.php
│   │   │   ├── category.blade.php
│   │   │   ├── business/
│   │   │   │   ├── index.blade.php
│   │   │   │   └── show.blade.php
│   │   │   └── jobs/
│   │   │       ├── index.blade.php
│   │   │       └── show.blade.php
│   │   ├── 📁 owner/                  ← لوحة Owner
│   │   │   ├── dashboard.blade.php
│   │   │   ├── profile.blade.php
│   │   │   ├── gallery.blade.php
│   │   │   ├── jobs/
│   │   │   └── analytics.blade.php
│   │   └── 📁 admin/                  ← لوحة Admin
│   │       ├── dashboard.blade.php
│   │       ├── businesses/
│   │       ├── users/
│   │       ├── categories/
│   │       └── reports/
│   ├── 📁 css/
│   │   └── app.css                    ← Tailwind v4.1 Entry
│   └── 📁 js/
│       ├── app.js
│       ├── map.js                     ← Google Maps Logic
│       └── ai-chat.js                 ← AI Widget
│
├── 📁 routes/
│   ├── web.php                        ← Public Routes
│   ├── owner.php                      ← Owner Routes (prefix: /dashboard)
│   ├── admin.php                      ← Admin Routes (prefix: /admin)
│   └── api.php                        ← API Routes (prefix: /api/v1)
│
├── 📁 tests/
│   ├── 📁 Feature/
│   │   ├── BusinessRegistrationTest.php
│   │   ├── SearchTest.php
│   │   └── JobApplicationTest.php
│   └── 📁 Unit/
│       ├── BusinessServiceTest.php
│       └── SearchServiceTest.php
│
├── 📁 storage/
│   └── 📁 app/
│       └── 📁 public/
│           ├── businesses/            ← صور المتاجر
│           ├── jobs/                  ← CVs المرفوعة
│           └── avatars/
│
├── .env.example
├── composer.json
└── package.json
```

---

## 3. Architectural Patterns

### 🔷 Service Layer Pattern

```php
// ✅ المثال الصحيح — فصل Business Logic
class BusinessController extends Controller
{
    public function __construct(
        private BusinessService $businessService
    ) {}

    public function store(StoreBusiness $request): RedirectResponse
    {
        $business = $this->businessService->register(
            $request->validated(),
            auth()->user()
        );

        return redirect()->route('owner.dashboard')
            ->with('success', 'تم تقديم طلب تسجيل منشأتك بنجاح');
    }
}

// BusinessService.php
class BusinessService
{
    public function register(array $data, User $owner): Business
    {
        $business = Business::create([
            ...$data,
            'owner_id' => $owner->id,
            'slug'     => Str::slug($data['name_ar']),
            'status'   => 'pending',
        ]);

        $this->handleGeoLocation($business, $data);
        $this->processImages($business, $data['images'] ?? []);

        event(new BusinessRegistered($business));

        return $business;
    }
}
```

### 🔷 Repository Pattern

```php
// BusinessRepository.php — Data Access Logic مركزي
class BusinessRepository
{
    public function searchWithFilters(array $filters): LengthAwarePaginator
    {
        return Business::with(['category', 'reviews'])
            ->when($filters['query'] ?? null, fn($q, $term) =>
                $q->where('name_ar', 'like', "%{$term}%")
                  ->orWhere('name_en', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%")
            )
            ->when($filters['category'] ?? null, fn($q, $cat) =>
                $q->where('category_id', $cat)
            )
            ->when($filters['area'] ?? null, fn($q, $area) =>
                $q->where('area', $area)
            )
            ->where('status', 'approved')
            ->orderByDesc('is_featured')
            ->orderByDesc('rating_avg')
            ->paginate(15);
    }
}
```

### 🔷 Event-Driven Actions

```
Event: BusinessRegistered
  └── Listener: SendWelcomeEmailToOwner
  └── Listener: NotifyAdminOfNewBusiness
  └── Listener: CreateDefaultBusinessHours

Event: BusinessApproved
  └── Listener: SendApprovalEmail
  └── Listener: UpdateSearchIndex
  └── Listener: GenerateAIDescription (Queue)

Event: ReviewPosted
  └── Listener: UpdateBusinessRatingAvg
  └── Listener: NotifyBusinessOwner
  └── Listener: CheckForSpam
```

---

## 4. الباقات والحزم المقترحة

### 📦 Composer Packages

```json
{
  "require": {
    "php": "^8.3",
    "laravel/framework": "^12.0",
    "livewire/livewire": "^3.5",
    
    "spatie/laravel-permission": "^6.x",
    "spatie/laravel-medialibrary": "^11.x",
    "spatie/laravel-sluggable": "^3.6",
    "spatie/laravel-activitylog": "^4.8",
    "spatie/laravel-sitemap": "^7.x",
    "spatie/laravel-tags": "^4.5",
    
    "laravel/scout": "^10.x",
    "meilisearch/meilisearch-php": "^1.x",
    
    "intervention/image-laravel": "^1.x",
    "league/flysystem-aws-s3-v3": "^3.x",
    
    "openai-php/laravel": "^0.10.x",
    
    "barryvdh/laravel-debugbar": "^3.x",
    "laravel/telescope": "^5.x"
  }
}
```

### 📦 NPM Packages

```json
{
  "dependencies": {
    "@tailwindcss/vite": "^4.1.0",
    "alpinejs": "^3.14.0"
  },
  "devDependencies": {
    "vite": "^6.x",
    "laravel-vite-plugin": "^1.x"
  }
}
```

### 📦 Package Justification

| الحزمة | السبب |
|--------|--------|
| `spatie/laravel-permission` | نظام أدوار وصلاحيات متكامل |
| `spatie/laravel-medialibrary` | رفع وتحويل الصور تلقائياً |
| `spatie/laravel-sluggable` | إنشاء slugs عربية/إنجليزية |
| `spatie/laravel-activitylog` | تسجيل كل الأنشطة للمراجعة |
| `spatie/laravel-sitemap` | Sitemap تلقائي لـ SEO |
| `laravel/scout + meilisearch` | بحث نصي سريع |
| `intervention/image-laravel` | ضغط وتحويل الصور |
| `openai-php/laravel` | تكامل AI مستقبلاً |

---

## 5. Security Architecture

### 🔒 طبقات الأمان

```
Security Layers
═══════════════════════════════════════════════

Layer 1: Network
  ✅ HTTPS/TLS 1.3 (Let's Encrypt)
  ✅ Cloudflare WAF (اختياري)
  ✅ Rate Limiting (100 req/min للزوار)

Layer 2: Application
  ✅ CSRF Protection (Laravel built-in)
  ✅ XSS Prevention (Blade Auto-escaping)
  ✅ SQL Injection Prevention (Eloquent ORM)
  ✅ Mass Assignment Protection ($fillable)
  ✅ Input Validation (Form Requests)
  ✅ File Upload Validation (Type + Size)
  
Layer 3: Authentication
  ✅ Laravel Sanctum / Fortify
  ✅ Password Hashing (bcrypt)
  ✅ Email Verification
  ✅ Session Invalidation on Logout
  ✅ Brute Force Protection (Throttle)

Layer 4: Authorization
  ✅ Spatie Permission (Role/Permission)
  ✅ Laravel Policies
  ✅ Middleware Guards
  ✅ Route Prefixes + Middleware Groups

Layer 5: Data
  ✅ Sensitive Data Encryption (at-rest)
  ✅ Database Backups (يومي)
  ✅ Separate DB Credentials per Environment
```

### 🔒 Security Config Examples

```php
// config/qalqilya.php
return [
    'upload' => [
        'max_size_kb'    => 2048,    // 2MB
        'allowed_types'  => ['jpg', 'jpeg', 'png', 'webp'],
        'max_per_upload' => 10,
    ],
    'rate_limits' => [
        'search'  => '60,1',         // 60 req per minute
        'review'  => '5,60',         // 5 per hour
        'contact' => '10,60',
    ],
];
```

---

## 6. Performance Optimization

### ⚡ استراتيجية الأداء

#### Database
```php
// ✅ Eager Loading دائماً
Business::with(['category', 'reviews' => fn($q) => $q->latest()->limit(5)])
        ->withAvg('reviews', 'rating')
        ->withCount('reviews')

// ✅ Database Indexes (في الـ Migration)
$table->index(['status', 'category_id', 'rating_avg']);
$table->fullText(['name_ar', 'name_en', 'description']);
$table->index('slug');

// ✅ Query Caching
$categories = Cache::remember('all_categories', 3600, fn() =>
    Category::with('subCategories')->active()->get()
);
```

#### Caching Strategy
```
Cache Layers:
├── Route Cache          → php artisan route:cache
├── Config Cache         → php artisan config:cache
├── View Cache           → php artisan view:cache
├── OPcache              → PHP Level
├── Redis Cache          → Application Level (queries, sessions)
└── CDN Cache            → Static Assets (Cloudflare)

Cache TTLs:
├── Categories           → 3600s (1 ساعة)
├── Featured Businesses  → 1800s (30 دقيقة)
├── Search Results       → 300s  (5 دقائق)
├── Business Profile     → 600s  (10 دقائق)
└── User Session         → 7200s (2 ساعة)
```

#### Image Optimization
```php
// ProcessBusinessImages Job
class ProcessBusinessImages implements ShouldQueue
{
    public function handle(Business $business, array $imageFiles): void
    {
        foreach ($imageFiles as $file) {
            $business
                ->addMedia($file)
                ->withResponsiveImages()  // Multiple sizes
                ->toMediaCollection('gallery');
        }
        // يولد: thumbnail (150x150), medium (400x300), large (800x600)
    }
}
```

---

## 7. Deployment Architecture

### 🚀 بيئة الإنتاج المقترحة

```
Production Stack
═══════════════════════════════════════════════════════

Cloudflare (DNS + CDN + WAF)
        │
        ▼
DigitalOcean Droplet (Ubuntu 22.04 LTS)
  ├── Nginx (Web Server + Reverse Proxy)
  │     └── PHP-FPM 8.3
  │           └── Laravel Application
  ├── MySQL 8.0 (Database)
  ├── Redis 7 (Cache + Queue + Sessions)
  └── Laravel Queue Worker (Supervisor)

Storage:
  ├── Local Storage → MVP
  └── DigitalOcean Spaces (S3-compatible) → Production

SSL: Let's Encrypt (Certbot Auto-renewal)
```

### 🚀 Environment Variables المهمة

```env
# Application
APP_NAME="اسأل قلقيلية"
APP_URL=https://ask.qalqilya.ps
APP_LOCALE=ar
APP_TIMEZONE=Asia/Hebron

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=ask_qalqilya
DB_USERNAME=qalqilya_user

# Cache & Queue
CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

# Mail
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=qalqilya.ps

# Maps
GOOGLE_MAPS_API_KEY=

# AI (Phase 2+)
OPENAI_API_KEY=
AI_MODEL=gpt-4o-mini

# Media
MEDIA_DISK=public  # → 's3' in production
```

---

## 8. Testing Strategy

### 🧪 خطة الاختبارات

```
Testing Pyramid
═══════════════════════════════════

        ╱╲
       ╱  ╲      E2E Tests (Dusk)
      ╱────╲     → Critical User Flows
     ╱      ╲
    ╱────────╲   Feature Tests (PHPUnit)
   ╱          ╲  → HTTP, Auth, Business Logic
  ╱────────────╲
 ╱              ╲ Unit Tests (PHPUnit)
╱────────────────╲ → Services, Repositories, Helpers
```

### 🧪 أولويات الاختبار

| Test Case | النوع | الأولوية |
|-----------|-------|----------|
| تسجيل متجر جديد | Feature | 🔴 حرج |
| بحث المتاجر | Feature | 🔴 حرج |
| اعتماد متجر من Admin | Feature | 🔴 حرج |
| نشر وظيفة | Feature | 🟠 عالي |
| كتابة تقييم | Feature | 🟠 عالي |
| حساب متوسط التقييم | Unit | 🟠 عالي |
| SearchService | Unit | 🟡 متوسط |
| تسجيل الدخول | Feature | 🔴 حرج |

---

## 9. Caching Strategy

### ⚡ Redis Cache Keys Structure

```
Redis Key Naming Convention:
═══════════════════════════════════════════════

aq:{entity}:{id}:{attribute}

أمثلة:
  aq:categories:all              → قائمة التصنيفات
  aq:business:124:profile        → ملف متجر
  aq:business:124:reviews        → تقييمات متجر
  aq:search:query:{hash}         → نتائج بحث محددة
  aq:featured:businesses         → المتاجر المميزة
  aq:stats:total_businesses      → إحصائية
  aq:user:456:favorites          → مفضلة مستخدم
```

---

## 10. Logging & Monitoring

### 📊 ما نراقبه

```php
// config/logging.php channels مخصصة:

'business_actions' => [
    'driver' => 'daily',
    'path'   => storage_path('logs/business.log'),
    'level'  => 'info',
    'days'   => 30,
],

'ai_queries' => [
    'driver' => 'daily',
    'path'   => storage_path('logs/ai.log'),
    'level'  => 'info',
    'days'   => 14,
],
```

### 📊 أدوات المراقبة

| الأداة | الغرض | الخطة |
|--------|--------|-------|
| Laravel Telescope | Debug في Dev | مجاني |
| Laravel Log Viewer | قراءة الـ Logs | مجاني |
| UptimeRobot | مراقبة الـ Uptime | مجاني |
| Sentry (مستقبل) | Error Tracking | مدفوع |

---

## 📎 ملاحظات معمارية مهمة

> **🔑 قاعدة ذهبية:** ابدأ بـ Monolith محكم التنظيم، ولا تنتقل لـ Microservices قبل أن تتجاوز 50,000 زيارة شهرياً أو تحتاج فرق تطوير متعددة مستقلة.

> **🔑 RTL First:** كل Component يُبنى مع RTL Support من البداية. استخدم `dir="rtl"` في `<html>` وتأكد من Tailwind RTL Classes.

> **🔑 Progressive Enhancement:** المنصة تعمل بدون JavaScript. Livewire فقط للتفاعلية، وليس لعرض المحتوى الأساسي.

---

*ARCHITECTURE.md — اسأل قلقيلية © 2026 — v1.0.0*
