# 🔌 API_PLAN.md — خطة API المنصة
> **Standard:** RESTful API · JSON · Laravel Sanctum Authentication

---

## 📐 API Structure

```
Base URL: https://ask.qalqilya.ps/api/v1/

Authentication: Bearer Token (Sanctum)
Rate Limiting:  60 req/min (Guest), 120 req/min (Authenticated)
Format:         JSON (UTF-8, Arabic Support)
Versioning:     URL Versioning (/api/v1/, /api/v2/)
```

---

## 🗂️ Endpoints الرئيسية

### Auth Endpoints
```http
POST   /api/v1/auth/register          ← تسجيل مستخدم جديد
POST   /api/v1/auth/login             ← تسجيل دخول
POST   /api/v1/auth/logout            ← تسجيل خروج
GET    /api/v1/auth/me                ← بيانات المستخدم الحالي
POST   /api/v1/auth/refresh-token     ← تجديد الـ Token
```

### Businesses Endpoints
```http
GET    /api/v1/businesses             ← قائمة المتاجر (مع Filters)
GET    /api/v1/businesses/{slug}      ← تفاصيل متجر
GET    /api/v1/businesses/featured    ← المتاجر المميزة
GET    /api/v1/businesses/nearby      ← المتاجر القريبة (lat, lng)
POST   /api/v1/businesses             ← إضافة متجر جديد [Owner]
PUT    /api/v1/businesses/{id}        ← تعديل متجر [Owner]
DELETE /api/v1/businesses/{id}        ← حذف متجر [Admin]
POST   /api/v1/businesses/{id}/view   ← تسجيل مشاهدة
POST   /api/v1/businesses/{id}/favorite ← إضافة للمفضلة [User]
```

### Search Endpoints
```http
GET    /api/v1/search?q=&category=&area=&rating=&open_now=
GET    /api/v1/search/suggestions?q=   ← Autocomplete
GET    /api/v1/search/ai?q=            ← AI-powered Search [Phase 3]
```

### Categories Endpoints
```http
GET    /api/v1/categories              ← كل التصنيفات مع Sub-categories
GET    /api/v1/categories/{slug}/businesses ← متاجر تصنيف
```

### Jobs Endpoints
```http
GET    /api/v1/jobs                    ← قائمة الوظائف
GET    /api/v1/jobs/{id}               ← تفاصيل وظيفة
POST   /api/v1/jobs                    ← نشر وظيفة [Owner]
POST   /api/v1/jobs/{id}/apply         ← التقديم لوظيفة
```

### Reviews Endpoints
```http
GET    /api/v1/businesses/{id}/reviews ← تقييمات متجر
POST   /api/v1/businesses/{id}/reviews ← إضافة تقييم [User]
POST   /api/v1/reviews/{id}/reply      ← رد على تقييم [Owner]
POST   /api/v1/reviews/{id}/report     ← إبلاغ عن تقييم [User]
```

### AI Endpoints
```http
POST   /api/v1/ai/chat                 ← AI Chat [Phase 2]
GET    /api/v1/ai/recommendations/{businessId} ← توصيات [Phase 3]
```

---

## 📦 Response Format Standard

```json
// نجاح
{
  "success": true,
  "data": { ... },
  "message": "تم بنجاح",
  "meta": {
    "current_page": 1,
    "total": 127,
    "per_page": 15
  }
}

// خطأ
{
  "success": false,
  "message": "البيانات المدخلة غير صحيحة",
  "errors": {
    "phone": ["رقم الهاتف مطلوب"],
    "email": ["البريد الإلكتروني غير صحيح"]
  }
}
```

---

## 🔐 Security

```php
// routes/api.php
Route::middleware(['throttle:60,1'])->group(function () {
    // Public Routes
    Route::get('/businesses', [BusinessApiController::class, 'index']);
    Route::get('/businesses/{slug}', [BusinessApiController::class, 'show']);
    Route::get('/search', [SearchApiController::class, 'search']);
    
    // Authenticated Routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/businesses', [BusinessApiController::class, 'store']);
        Route::post('/reviews', [ReviewApiController::class, 'store']);
        Route::post('/ai/chat', [AIController::class, 'chat'])
             ->middleware('throttle:20,60');  // 20 req/hour for AI
    });
});
```

---

*API_PLAN.md — اسأل قلقيلية © 2026 — v1.0.0*
