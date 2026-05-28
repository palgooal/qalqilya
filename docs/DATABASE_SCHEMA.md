# 🗄️ DATABASE_SCHEMA.md — تصميم قاعدة البيانات
> **DBMS:** MySQL 8.0 | **ORM:** Laravel Eloquent | **Pattern:** Active Record + Repository

---

## 📌 مخطط العلاقات الكامل (ERD Overview)

```
┌──────────────────────────────────────────────────────────────────┐
│                    ERD — اسأل قلقيلية                            │
│                                                                    │
│  users ──────────┬──── businesses ─────┬──── business_hours      │
│                  │          │           ├──── business_gallery     │
│                  │          │           ├──── business_tags        │
│                  │          │           └──── subscriptions        │
│                  │          │                                       │
│                  │          ├──── reviews ──── review_replies      │
│                  │          │         │                            │
│                  │          │         └──── review_images          │
│                  │          │                                       │
│                  │          └──── jobs ────── job_applications     │
│                  │                                                  │
│  categories ─────┴──── businesses                                 │
│      └──── sub_categories                                          │
│                                                                    │
│  advertisements ──── businesses                                    │
│  page_views ─────── businesses                                    │
│  favorites ──────── users + businesses                            │
└──────────────────────────────────────────────────────────────────┘
```

---

## 📋 الجداول التفصيلية

### 1. جدول `users`

```sql
CREATE TABLE users (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name            VARCHAR(100)     NOT NULL,
    email           VARCHAR(150)     NOT NULL UNIQUE,
    email_verified_at TIMESTAMP      NULL,
    phone           VARCHAR(20)      NULL,
    password        VARCHAR(255)     NOT NULL,
    avatar          VARCHAR(255)     NULL,
    status          ENUM('active','suspended','banned') DEFAULT 'active',
    remember_token  VARCHAR(100)     NULL,
    created_at      TIMESTAMP        NULL,
    updated_at      TIMESTAMP        NULL,
    deleted_at      TIMESTAMP        NULL,  -- Soft Delete
    
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Spatie Permission Tables (auto-generated):
-- roles, permissions, model_has_roles, model_has_permissions, role_has_permissions
```

---

### 2. جدول `categories`

```sql
CREATE TABLE categories (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name_ar         VARCHAR(100)     NOT NULL,
    name_en         VARCHAR(100)     NOT NULL,
    slug            VARCHAR(120)     NOT NULL UNIQUE,
    description_ar  TEXT             NULL,
    icon            VARCHAR(50)      NULL,    -- emoji أو class icon
    image           VARCHAR(255)     NULL,
    color           VARCHAR(7)       NULL,    -- HEX #3b82f6
    sort_order      SMALLINT         DEFAULT 0,
    is_active       BOOLEAN          DEFAULT TRUE,
    created_at      TIMESTAMP        NULL,
    updated_at      TIMESTAMP        NULL,
    
    INDEX idx_slug (slug),
    INDEX idx_active_sort (is_active, sort_order)
);

CREATE TABLE sub_categories (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id     BIGINT UNSIGNED  NOT NULL,
    name_ar         VARCHAR(100)     NOT NULL,
    name_en         VARCHAR(100)     NOT NULL,
    slug            VARCHAR(120)     NOT NULL UNIQUE,
    sort_order      SMALLINT         DEFAULT 0,
    is_active       BOOLEAN          DEFAULT TRUE,
    created_at      TIMESTAMP        NULL,
    updated_at      TIMESTAMP        NULL,
    
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_category (category_id)
);
```

---

### 3. جدول `businesses` (الجوهر)

```sql
CREATE TABLE businesses (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    
    -- الهوية
    owner_id        BIGINT UNSIGNED  NOT NULL,
    category_id     BIGINT UNSIGNED  NOT NULL,
    sub_category_id BIGINT UNSIGNED  NULL,
    
    -- الأسماء والـ Slug
    name_ar         VARCHAR(150)     NOT NULL,
    name_en         VARCHAR(150)     NULL,
    slug            VARCHAR(170)     NOT NULL UNIQUE,
    
    -- الوصف
    description     TEXT             NULL,
    description_ai  TEXT             NULL,    -- وصف مولّد بـ AI
    
    -- الاتصال
    phone           VARCHAR(20)      NULL,
    whatsapp        VARCHAR(20)      NULL,
    email           VARCHAR(150)     NULL,
    website         VARCHAR(255)     NULL,
    
    -- الموقع الجغرافي
    address         VARCHAR(255)     NULL,
    area            VARCHAR(100)     NULL,    -- المنطقة/الحي
    city            VARCHAR(100)     DEFAULT 'قلقيلية',
    latitude        DECIMAL(10, 8)   NULL,
    longitude       DECIMAL(11, 8)   NULL,
    google_maps_url VARCHAR(500)     NULL,
    
    -- الوسائط
    cover_image     VARCHAR(255)     NULL,    -- الصورة الرئيسية
    logo            VARCHAR(255)     NULL,
    
    -- التقييم (محسوب ومخزن لأداء أفضل)
    rating_avg      DECIMAL(3, 2)    DEFAULT 0.00,
    reviews_count   INT UNSIGNED     DEFAULT 0,
    views_count     INT UNSIGNED     DEFAULT 0,
    
    -- الحالة والترويج
    status          ENUM('pending','approved','rejected','suspended') DEFAULT 'pending',
    rejection_reason VARCHAR(500)    NULL,
    is_featured     BOOLEAN          DEFAULT FALSE,
    is_verified     BOOLEAN          DEFAULT FALSE,
    featured_until  TIMESTAMP        NULL,
    
    -- الباقة
    plan            ENUM('free','silver','gold','enterprise') DEFAULT 'free',
    plan_expires_at TIMESTAMP        NULL,
    
    -- SEO
    meta_title      VARCHAR(70)      NULL,
    meta_description VARCHAR(160)    NULL,
    
    -- Social Links
    facebook_url    VARCHAR(255)     NULL,
    instagram_url   VARCHAR(255)     NULL,
    
    -- Timestamps
    approved_at     TIMESTAMP        NULL,
    approved_by     BIGINT UNSIGNED  NULL,
    created_at      TIMESTAMP        NULL,
    updated_at      TIMESTAMP        NULL,
    deleted_at      TIMESTAMP        NULL,
    
    FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (sub_category_id) REFERENCES sub_categories(id),
    
    INDEX idx_slug (slug),
    INDEX idx_status_cat (status, category_id),
    INDEX idx_featured (is_featured, status),
    INDEX idx_rating (rating_avg DESC),
    INDEX idx_location (latitude, longitude),
    INDEX idx_owner (owner_id),
    FULLTEXT idx_search (name_ar, name_en, description, area)
) ENGINE=InnoDB CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### 4. جدول `business_hours`

```sql
CREATE TABLE business_hours (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id     BIGINT UNSIGNED  NOT NULL,
    day_of_week     TINYINT UNSIGNED NOT NULL,  -- 0=أحد, 1=اثنين, ..., 6=سبت
    is_open         BOOLEAN          DEFAULT TRUE,
    open_time       TIME             NULL,       -- 09:00:00
    close_time      TIME             NULL,       -- 22:00:00
    has_break       BOOLEAN          DEFAULT FALSE,
    break_start     TIME             NULL,
    break_end       TIME             NULL,
    notes           VARCHAR(100)     NULL,       -- "قد يتغير في رمضان"
    
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_business_day (business_id, day_of_week)
);
```

---

### 5. جدول `business_gallery`

```sql
CREATE TABLE business_gallery (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id     BIGINT UNSIGNED  NOT NULL,
    image_path      VARCHAR(255)     NOT NULL,
    thumbnail_path  VARCHAR(255)     NULL,
    caption         VARCHAR(200)     NULL,
    sort_order      SMALLINT         DEFAULT 0,
    is_cover        BOOLEAN          DEFAULT FALSE,
    created_at      TIMESTAMP        NULL,
    
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    INDEX idx_business_sort (business_id, sort_order)
);
```

---

### 6. جدول `reviews`

```sql
CREATE TABLE reviews (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id     BIGINT UNSIGNED  NOT NULL,
    user_id         BIGINT UNSIGNED  NOT NULL,
    rating          TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment         TEXT             NULL,
    is_hidden       BOOLEAN          DEFAULT FALSE,
    hidden_reason   VARCHAR(200)     NULL,
    reports_count   TINYINT UNSIGNED DEFAULT 0,
    created_at      TIMESTAMP        NULL,
    updated_at      TIMESTAMP        NULL,
    
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_business (user_id, business_id),
    INDEX idx_business_rating (business_id, rating),
    INDEX idx_hidden (is_hidden)
);

CREATE TABLE review_replies (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    review_id       BIGINT UNSIGNED  NOT NULL,
    user_id         BIGINT UNSIGNED  NOT NULL,  -- صاحب المتجر
    reply           TEXT             NOT NULL,
    created_at      TIMESTAMP        NULL,
    updated_at      TIMESTAMP        NULL,
    
    FOREIGN KEY (review_id) REFERENCES reviews(id) ON DELETE CASCADE,
    UNIQUE KEY unique_review_reply (review_id)   -- رد واحد فقط
);

CREATE TABLE review_reports (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    review_id       BIGINT UNSIGNED  NOT NULL,
    user_id         BIGINT UNSIGNED  NOT NULL,
    reason          ENUM('spam','fake','offensive','wrong') NOT NULL,
    notes           VARCHAR(300)     NULL,
    created_at      TIMESTAMP        NULL,
    
    FOREIGN KEY (review_id) REFERENCES reviews(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_report (user_id, review_id)
);
```

---

### 7. جدول `jobs`

```sql
CREATE TABLE jobs (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id     BIGINT UNSIGNED  NOT NULL,
    
    title           VARCHAR(150)     NOT NULL,
    department      VARCHAR(100)     NULL,
    description     LONGTEXT         NOT NULL,
    requirements    TEXT             NULL,        -- JSON أو نص
    
    job_type        ENUM('full_time','part_time','freelance','internship') DEFAULT 'full_time',
    experience      ENUM('entry','junior','mid','senior','any') DEFAULT 'any',
    
    salary_min      DECIMAL(8,2)     NULL,
    salary_max      DECIMAL(8,2)     NULL,
    salary_negotiable BOOLEAN        DEFAULT TRUE,
    salary_currency VARCHAR(5)       DEFAULT 'ILS',
    
    apply_via       ENUM('form','whatsapp','email','external') DEFAULT 'form',
    apply_url       VARCHAR(300)     NULL,        -- رابط خارجي
    apply_whatsapp  VARCHAR(20)      NULL,
    apply_email     VARCHAR(150)     NULL,
    
    positions_count TINYINT          DEFAULT 1,
    expires_at      DATE             NOT NULL,
    
    status          ENUM('active','closed','draft') DEFAULT 'active',
    is_featured     BOOLEAN          DEFAULT FALSE,
    views_count     INT UNSIGNED     DEFAULT 0,
    applications_count INT UNSIGNED  DEFAULT 0,
    
    created_at      TIMESTAMP        NULL,
    updated_at      TIMESTAMP        NULL,
    
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    INDEX idx_business (business_id),
    INDEX idx_status_expires (status, expires_at),
    INDEX idx_type (job_type),
    FULLTEXT idx_search (title, description, requirements)
);
```

---

### 8. جدول `job_applications`

```sql
CREATE TABLE job_applications (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    job_id          BIGINT UNSIGNED  NOT NULL,
    user_id         BIGINT UNSIGNED  NULL,        -- NULL للتقديم بدون حساب
    
    name            VARCHAR(100)     NOT NULL,
    email           VARCHAR(150)     NULL,
    phone           VARCHAR(20)      NOT NULL,
    cover_letter    TEXT             NULL,
    cv_path         VARCHAR(255)     NULL,
    
    status          ENUM('new','read','shortlisted','rejected') DEFAULT 'new',
    employer_notes  TEXT             NULL,        -- ملاحظات خاصة صاحب العمل
    
    ip_address      VARCHAR(45)      NULL,
    created_at      TIMESTAMP        NULL,
    updated_at      TIMESTAMP        NULL,
    
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_user_job (user_id, job_id),
    INDEX idx_job_status (job_id, status)
);
```

---

### 9. جدول `subscriptions`

```sql
CREATE TABLE subscriptions (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id     BIGINT UNSIGNED  NOT NULL,
    plan            ENUM('free','silver','gold','enterprise') NOT NULL,
    
    price_paid      DECIMAL(8,2)     NULL,
    currency        VARCHAR(5)       DEFAULT 'ILS',
    payment_method  VARCHAR(50)      NULL,        -- 'stripe', 'manual', 'paypal'
    payment_ref     VARCHAR(100)     NULL,        -- مرجع الدفع
    
    starts_at       TIMESTAMP        NOT NULL,
    ends_at         TIMESTAMP        NULL,        -- NULL = مدى الحياة (مجاني)
    
    status          ENUM('active','expired','cancelled') DEFAULT 'active',
    cancelled_at    TIMESTAMP        NULL,
    cancel_reason   VARCHAR(300)     NULL,
    
    created_by      BIGINT UNSIGNED  NULL,        -- Admin الذي أضافها
    created_at      TIMESTAMP        NULL,
    updated_at      TIMESTAMP        NULL,
    
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    INDEX idx_business_status (business_id, status),
    INDEX idx_ends_at (ends_at)
);
```

---

### 10. جدول `page_views`

```sql
CREATE TABLE page_views (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    viewable_type   VARCHAR(100)     NOT NULL,    -- 'App\Models\Business'
    viewable_id     BIGINT UNSIGNED  NOT NULL,
    
    user_id         BIGINT UNSIGNED  NULL,
    ip_address      VARCHAR(45)      NULL,
    user_agent      VARCHAR(300)     NULL,
    
    action          ENUM('view','phone_click','whatsapp_click','website_click','map_click') DEFAULT 'view',
    
    viewed_at       TIMESTAMP        DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_viewable (viewable_type, viewable_id),
    INDEX idx_date (viewed_at),
    INDEX idx_action (action)
);
```

---

### 11. جدول `favorites`

```sql
CREATE TABLE favorites (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         BIGINT UNSIGNED  NOT NULL,
    business_id     BIGINT UNSIGNED  NOT NULL,
    created_at      TIMESTAMP        NULL,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorite (user_id, business_id)
);
```

---

### 12. جدول `advertisements`

```sql
CREATE TABLE advertisements (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    business_id     BIGINT UNSIGNED  NULL,
    
    title           VARCHAR(100)     NOT NULL,
    image           VARCHAR(255)     NULL,
    link_url        VARCHAR(300)     NULL,
    
    placement       ENUM('hero','sidebar','category_top','search_top') NOT NULL,
    priority        TINYINT          DEFAULT 5,
    
    starts_at       TIMESTAMP        NOT NULL,
    ends_at         TIMESTAMP        NOT NULL,
    
    impressions     INT UNSIGNED     DEFAULT 0,
    clicks          INT UNSIGNED     DEFAULT 0,
    
    status          ENUM('active','paused','expired') DEFAULT 'active',
    price_paid      DECIMAL(8,2)     NULL,
    
    created_at      TIMESTAMP        NULL,
    updated_at      TIMESTAMP        NULL,
    
    INDEX idx_placement_status (placement, status),
    INDEX idx_dates (starts_at, ends_at)
);
```

---

### 13. جدول `tags` و `business_tag`

```sql
CREATE TABLE tags (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name_ar         VARCHAR(50)      NOT NULL UNIQUE,
    slug            VARCHAR(60)      NOT NULL UNIQUE
);

CREATE TABLE business_tag (
    business_id     BIGINT UNSIGNED  NOT NULL,
    tag_id          BIGINT UNSIGNED  NOT NULL,
    PRIMARY KEY (business_id, tag_id),
    FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE
);
```

---

## 🔗 Eloquent Relationships Summary

```php
// User Model
hasMany(Business::class, 'owner_id')
hasMany(Review::class)
hasMany(JobApplication::class)
belongsToMany(Business::class, 'favorites') // مفضلة

// Business Model
belongsTo(User::class, 'owner_id')
belongsTo(Category::class)
hasMany(BusinessHour::class)
hasMany(BusinessGallery::class)
hasMany(Review::class)
hasMany(Job::class)
hasOne(Subscription::class)
hasMany(PageView::class, 'viewable_id')
belongsToMany(Tag::class, 'business_tag')

// Review Model
belongsTo(Business::class)
belongsTo(User::class)
hasOne(ReviewReply::class)
hasMany(ReviewReport::class)

// Job Model
belongsTo(Business::class)
hasMany(JobApplication::class)
```

---

## ⚡ Database Performance Notes

```sql
-- Composite Index للبحث الشائع
ALTER TABLE businesses ADD INDEX idx_search_filter 
  (status, category_id, rating_avg, is_featured);

-- Index للقرب الجغرافي (Haversine Formula)
ALTER TABLE businesses ADD SPATIAL INDEX idx_geo 
  (latitude, longitude);  -- MySQL 8 Spatial

-- Scheduled: تحديث إحصائيات المتاجر كل ساعة
UPDATE businesses b
SET rating_avg = (SELECT AVG(rating) FROM reviews WHERE business_id = b.id),
    reviews_count = (SELECT COUNT(*) FROM reviews WHERE business_id = b.id)
WHERE status = 'approved';
```

---

*DATABASE_SCHEMA.md — اسأل قلقيلية © 2026 — v1.0.0*
