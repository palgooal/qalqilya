# ✅ TASKS.md — نظام إدارة مهام "اسأل قلقيلية"
> **Style:** Jira/Linear-inspired | **تاريخ الإنشاء:** مايو 2026  
> **الإجمالي:** 9 Epics · 67+ Tasks

---

## 📌 دليل الأولويات والحالات

```
الأولويات:                    الحالات:
🔴 Critical (حرج)             📋 Backlog
🟠 High (عالي)                🔄 In Progress  
🟡 Medium (متوسط)             ✅ Done
🟢 Low (منخفض)                ❌ Blocked
                               🔍 In Review
```

---

## 🗂️ EPIC-01: Infrastructure & Setup

> **الوصف:** البنية التحتية الكاملة للمشروع — البيئات، الإعدادات، CI/CD  
> **الأولوية:** 🔴 Critical  
> **الحالة:** 📋 Backlog

---

### TASK-001
```
ID:           TASK-001
Title:        إعداد مشروع Laravel 12 وهيكل المجلدات
Epic:         EPIC-01 Infrastructure
Priority:     🔴 Critical
Status:       📋 Backlog
Estimated:    4 ساعات
Dependencies: لا يوجد

Description:
  تثبيت Laravel 12، إعداد .env، تنظيم المجلدات حسب ARCHITECTURE.md،
  إعداد config/qalqilya.php، تحديد Language Files للعربية.

Acceptance Criteria:
  ✅ php artisan serve يعمل بدون أخطاء
  ✅ APP_LOCALE=ar مضبوط
  ✅ هيكل المجلدات مطابق لـ ARCHITECTURE.md
  ✅ .env.example موثق بالكامل
  ✅ git init + أول commit
```

---

### TASK-002
```
ID:           TASK-002
Title:        إعداد Tailwind CSS v4.1 + Alpine.js + Vite
Epic:         EPIC-01 Infrastructure
Priority:     🔴 Critical
Status:       📋 Backlog
Estimated:    3 ساعات
Dependencies: TASK-001

Description:
  تثبيت Tailwind v4.1 عبر Vite Plugin، إعداد RTL Support،
  تعريف CSS Variables للألوان، إضافة Alpine.js.

Acceptance Criteria:
  ✅ Tailwind يعمل مع Vite HMR
  ✅ RTL direction في html tag
  ✅ CSS Variables معرفة (--color-primary, etc.)
  ✅ Alpine.js محمل عالمياً
  ✅ npm run build ينجح بدون أخطاء
```

---

### TASK-003
```
ID:           TASK-003
Title:        إعداد قاعدة بيانات MySQL + Migrations
Epic:         EPIC-01 Infrastructure
Priority:     🔴 Critical
Status:       📋 Backlog
Estimated:    6 ساعات
Dependencies: TASK-001

Description:
  إنشاء جميع Migrations حسب DATABASE_SCHEMA.md، إضافة Indexes،
  إنشاء Seeders للبيانات الأساسية (تصنيفات، مدن، مناطق).

Acceptance Criteria:
  ✅ php artisan migrate --fresh --seed ينجح
  ✅ جميع الجداول موجودة مع Indexes
  ✅ CategorySeeder يضيف 15+ تصنيف
  ✅ AdminUserSeeder ينشئ أول مستخدم Admin
```

---

### TASK-004
```
ID:           TASK-004
Title:        إعداد Livewire 3 + Blade Components الأساسية
Epic:         EPIC-01 Infrastructure
Priority:     🔴 Critical
Status:       📋 Backlog
Estimated:    3 ساعات
Dependencies: TASK-002

Description:
  تثبيت Livewire 3، إنشاء Layouts (app, owner, admin)،
  إنشاء Blade Components الأساسية (alert, card, badge, button).

Acceptance Criteria:
  ✅ Livewire Component يعمل (wire:model, wire:click)
  ✅ 3 layouts محددة
  ✅ 6+ Blade Components أساسية جاهزة
  ✅ RTL مضبوط في جميع الـ layouts
```

---

### TASK-005
```
ID:           TASK-005
Title:        إعداد Spatie Permission + نظام الأدوار
Epic:         EPIC-01 Infrastructure
Priority:     🔴 Critical
Status:       📋 Backlog
Estimated:    4 ساعات
Dependencies: TASK-003

Description:
  تثبيت spatie/laravel-permission، تعريف الأدوار:
  super_admin, city_admin, business_owner, staff, user.
  إنشاء Middleware groups للـ routes.

Acceptance Criteria:
  ✅ 5 أدوار معرفة في الـ Seeder
  ✅ Middleware يعمل على routes
  ✅ hasRole/hasPermissionTo يعمل صحيحاً
  ✅ Owner لا يستطيع الوصول لـ Admin Routes
```

---

### TASK-006
```
ID:           TASK-006
Title:        إعداد Redis للـ Cache, Queue, Sessions
Epic:         EPIC-01 Infrastructure
Priority:     🟠 High
Status:       📋 Backlog
Estimated:    2 ساعات
Dependencies: TASK-001

Acceptance Criteria:
  ✅ Redis متصل ويعمل
  ✅ CACHE_DRIVER=redis
  ✅ QUEUE_CONNECTION=redis
  ✅ SESSION_DRIVER=redis
  ✅ Queue Worker يعمل عبر Supervisor
```

---

## 🗂️ EPIC-02: Authentication & User Management

> **الوصف:** نظام المصادقة الكامل — تسجيل، دخول، ملف شخصي  
> **الأولوية:** 🔴 Critical

---

### TASK-011
```
ID:           TASK-011
Title:        تطوير صفحات Register / Login
Epic:         EPIC-02 Auth
Priority:     🔴 Critical
Status:       📋 Backlog
Estimated:    5 ساعات
Dependencies: TASK-004, TASK-005

Description:
  صفحات تسجيل ودخول بتصميم احترافي RTL، التحقق من البريد الإلكتروني،
  رسائل خطأ عربية واضحة.

Acceptance Criteria:
  ✅ تسجيل مستخدم جديد بالبريد + كلمة المرور
  ✅ تسجيل الدخول مع Remember Me
  ✅ تأكيد البريد الإلكتروني
  ✅ "نسيت كلمة المرور" يعمل
  ✅ Redirect بعد Login حسب الدور (Owner → /dashboard، Admin → /admin)
  ✅ Rate Limiting مفعّل (5 محاولات/دقيقة)
```

---

### TASK-012
```
ID:           TASK-012
Title:        صفحة الملف الشخصي للمستخدم
Epic:         EPIC-02 Auth
Priority:     🟠 High
Status:       📋 Backlog
Estimated:    3 ساعات
Dependencies: TASK-011

Acceptance Criteria:
  ✅ تعديل الاسم، البريد، رقم الهاتف
  ✅ تغيير كلمة المرور مع تأكيد
  ✅ رفع صورة شخصية
  ✅ قائمة المتاجر المفضلة
  ✅ سجل التقييمات المكتوبة
```

---

## 🗂️ EPIC-03: Business (Store) Module

> **الوصف:** إدارة المتاجر والمنشآت — التسجيل، العرض، الإدارة  
> **الأولوية:** 🔴 Critical  
> **المدة التقديرية:** 40+ ساعة

---

### TASK-021
```
ID:           TASK-021
Title:        نموذج تسجيل المتجر للـ Owner
Epic:         EPIC-03 Business
Priority:     🔴 Critical
Status:       📋 Backlog
Estimated:    8 ساعات
Dependencies: TASK-005, TASK-012

Description:
  نموذج Multi-step لتسجيل المتجر:
  Step 1: المعلومات الأساسية (اسم ع/إنجليزي، وصف، تصنيف)
  Step 2: معلومات الاتصال (هاتف، واتساب، موقع إلكتروني، عنوان)
  Step 3: الموقع الجغرافي (خريطة + إحداثيات)
  Step 4: الصور (حتى 10 صور)
  Step 5: ساعات العمل (7 أيام)

Acceptance Criteria:
  ✅ Livewire Multi-step يعمل بدون refresh
  ✅ التحقق من المدخلات في كل خطوة
  ✅ رفع الصور مع Preview فوري
  ✅ اختيار الموقع من الخريطة
  ✅ حفظ كـ Draft قابل للاستئناف
  ✅ إشعار Admin بالمتجر الجديد
  ✅ رسالة شكر بعد الإرسال
```

---

### TASK-022
```
ID:           TASK-022
Title:        صفحة عرض المتجر (Public Profile)
Epic:         EPIC-03 Business
Priority:     🔴 Critical
Status:       📋 Backlog
Estimated:    8 ساعات
Dependencies: TASK-021

Description:
  الصفحة العامة للمتجر — الواجهة الأمامية الاحترافية.
  تشمل: Hero بالصور، المعلومات، الخريطة، التقييمات، المنتجات/الخدمات.

Acceptance Criteria:
  ✅ Hero مع Slider للصور
  ✅ بطاقة معلومات الاتصال (هاتف، واتساب، موقع)
  ✅ ساعات العمل مع مؤشر "مفتوح الآن"
  ✅ الموقع على خريطة Google
  ✅ قسم التقييمات مع Pagination
  ✅ Meta Tags محسنة لـ SEO
  ✅ Breadcrumb navigation
  ✅ زر "أضف لمفضلتي"
  ✅ مشاركة على واتساب/منصات
  ✅ OpenGraph tags للمشاركة
```

---

### TASK-023
```
ID:           TASK-023
Title:        قائمة المتاجر مع بحث وفلاتر
Epic:         EPIC-03 Business
Priority:     🔴 Critical
Status:       📋 Backlog
Estimated:    8 ساعات
Dependencies: TASK-022

Description:
  صفحة /stores مع بحث Livewire ديناميكي وفلاتر متعددة.

Acceptance Criteria:
  ✅ بحث نصي real-time (Livewire debounce 400ms)
  ✅ فلتر التصنيف (dropdown + chips)
  ✅ فلتر المنطقة
  ✅ فلتر التقييم (4+ نجوم)
  ✅ فلتر "مفتوح الآن"
  ✅ ترتيب: الأكثر تقييماً / الأحدث / القريب
  ✅ Grid View + List View
  ✅ Pagination (15 متجر/صفحة)
  ✅ Empty State جميل عند عدم النتائج
  ✅ URL تحديث مع الفلاتر (للمشاركة)
```

---

### TASK-024
```
ID:           TASK-024
Title:        لوحة تحكم المتجر (Owner Dashboard)
Epic:         EPIC-03 Business
Priority:     🔴 Critical
Status:       📋 Backlog
Estimated:    10 ساعات
Dependencies: TASK-021

Description:
  لوحة التحكم الكاملة لصاحب المتجر.
  إحصائيات، تعديل البيانات، إدارة الصور، الوظائف.

Acceptance Criteria:
  ✅ إحصائيات: مشاهدات اليوم/الأسبوع/الشهر
  ✅ إحصائيات: نقرات الهاتف، واتساب، الخريطة
  ✅ تعديل جميع بيانات المتجر
  ✅ إدارة معرض الصور (رفع، حذف، ترتيب)
  ✅ إدارة ساعات العمل
  ✅ قائمة التقييمات مع إمكانية الرد
  ✅ طلب ترقية الباقة
```

---

### TASK-025
```
ID:           TASK-025
Title:        نظام تصنيفات المتاجر + Seeder
Epic:         EPIC-03 Business
Priority:     🟠 High
Status:       📋 Backlog
Estimated:    4 ساعات
Dependencies: TASK-003

Description:
  إنشاء التصنيفات الرئيسية والفرعية لقلقيلية.

التصنيفات المقترحة:
  🍽️ مطاعم ومقاهي → فرعي: مطاعم شعبية، كافيهات، حلويات
  🏪 محلات تجارية → فرعي: ملابس، إلكترونيات، أدوات منزلية
  🔧 خدمات → فرعي: تصليح سيارات، كهرباء، سباكة
  🏥 صحة → فرعي: عيادات، صيدليات، أطباء
  🎓 تعليم → فرعي: مدارس خاصة، دروس خصوصية
  💅 جمال → فرعي: صالونات نساء/رجال
  🚗 سيارات → فرعي: معارض، قطع غيار
  🏨 سياحة → فرعي: فنادق، شاليهات
  💼 أعمال → فرعي: محاسبة، قانون، استشارات

Acceptance Criteria:
  ✅ 10+ تصنيف رئيسي مع أيقونات
  ✅ كل تصنيف مع Slug عربي/إنجليزي
  ✅ Seeder يملأ القاعدة تلقائياً
  ✅ صفحة تصنيف مخصصة لكل نوع
```

---

## 🗂️ EPIC-04: Admin Panel

> **الوصف:** لوحة الإدارة الكاملة للموقع  
> **الأولوية:** 🔴 Critical

---

### TASK-031
```
ID:           TASK-031
Title:        لوحة تحكم Admin الرئيسية
Epic:         EPIC-04 Admin
Priority:     🔴 Critical
Status:       📋 Backlog
Estimated:    6 ساعات
Dependencies: TASK-005

Description:
  Dashboard الإدارة مع إحصائيات المنصة الكاملة.

Acceptance Criteria:
  ✅ إجمالي المتاجر (مع breakdown: معتمد/معلق/مرفوض)
  ✅ إجمالي المستخدمين
  ✅ الزيارات اليومية/الأسبوعية (Chart)
  ✅ آخر المتاجر المضافة
  ✅ آخر التقييمات
  ✅ تنبيهات: متاجر بانتظار الاعتماد
  ✅ Quick Actions: اعتماد سريع، إضافة تصنيف
```

---

### TASK-032
```
ID:           TASK-032
Title:        نظام اعتماد المتاجر (Approval System)
Epic:         EPIC-04 Admin
Priority:     🔴 Critical
Status:       📋 Backlog
Estimated:    5 ساعات
Dependencies: TASK-031, TASK-021

Acceptance Criteria:
  ✅ قائمة المتاجر المعلقة مع تفاصيل كاملة
  ✅ معاينة كاملة لبيانات المتجر قبل القرار
  ✅ زر "اعتماد" → إشعار فوري للمالك
  ✅ زر "رفض" مع سبب → إشعار مع سبب الرفض
  ✅ زر "تعديل مطلوب" → رسالة للمالك
  ✅ Livewire Table مع فرز وبحث
  ✅ سجل تاريخ كل قرار (ActivityLog)
```

---

### TASK-033
```
ID:           TASK-033
Title:        إدارة المستخدمين (User Management)
Epic:         EPIC-04 Admin
Priority:     🟠 High
Status:       📋 Backlog
Estimated:    4 ساعات
Dependencies: TASK-031

Acceptance Criteria:
  ✅ جدول كامل بالمستخدمين مع بحث وفلتر
  ✅ تغيير دور المستخدم
  ✅ تعطيل/تفعيل حساب
  ✅ حذف مستخدم (Soft Delete)
  ✅ عرض نشاط المستخدم
```

---

### TASK-034
```
ID:           TASK-034
Title:        إدارة التصنيفات (Category CRUD)
Epic:         EPIC-04 Admin
Priority:     🟠 High
Status:       📋 Backlog
Estimated:    3 ساعات
Dependencies: TASK-031

Acceptance Criteria:
  ✅ إضافة/تعديل/حذف التصنيفات الرئيسية والفرعية
  ✅ رفع أيقونة/صورة لكل تصنيف
  ✅ ترتيب التصنيفات (Drag & Drop)
  ✅ إخفاء/إظهار تصنيف
```

---

## 🗂️ EPIC-05: Jobs Module

> **الوصف:** نظام الوظائف المحلية الكامل  
> **الأولوية:** 🟠 High

---

### TASK-041
```
ID:           TASK-041
Title:        نشر وظيفة جديدة (Owner)
Epic:         EPIC-05 Jobs
Priority:     🟠 High
Status:       📋 Backlog
Estimated:    5 ساعات
Dependencies: TASK-024

Description:
  نموذج نشر وظيفة جديدة من لوحة تحكم المتجر.

Acceptance Criteria:
  ✅ العنوان، القسم، نوع الدوام (كامل/جزئي)
  ✅ وصف الوظيفة (Rich Text Editor بسيط)
  ✅ المتطلبات كـ Bullet Points
  ✅ الراتب (اختياري + "قابل للتفاوض")
  ✅ الموعد النهائي للتقديم
  ✅ طريقة التواصل (موقع/واتساب/بريد)
  ✅ تحديد عدد الوظائف المتاحة حسب الباقة
```

---

### TASK-042
```
ID:           TASK-042
Title:        صفحة الوظائف العامة + التصفح
Epic:         EPIC-05 Jobs
Priority:     🟠 High
Status:       📋 Backlog
Estimated:    5 ساعات
Dependencies: TASK-041

Acceptance Criteria:
  ✅ قائمة الوظائف مع فلاتر (تصنيف، نوع دوام، تاريخ)
  ✅ بحث نصي في الوظائف
  ✅ بطاقة وظيفة جذابة مع شعار الشركة
  ✅ صفحة تفاصيل وظيفة كاملة
  ✅ زر "تقديم عبر واتساب" أو نموذج تقديم
  ✅ وظائف مميزة تظهر أولاً
```

---

### TASK-043
```
ID:           TASK-043
Title:        نظام التقديم للوظائف
Epic:         EPIC-05 Jobs
Priority:     🟡 Medium
Status:       📋 Backlog
Estimated:    5 ساعات
Dependencies: TASK-042

Acceptance Criteria:
  ✅ نموذج تقديم: الاسم، الهاتف، رسالة تعريفية
  ✅ رفع السيرة الذاتية (PDF فقط، max 2MB)
  ✅ إشعار لصاحب العمل بكل تقديم
  ✅ صاحب العمل يرى قائمة المتقدمين
  ✅ حالة التقديم (جديد/تمت القراءة/مقبول/مرفوض)
  ✅ منع التقديم المكرر
```

---

## 🗂️ EPIC-06: Reviews & Ratings

> **الوصف:** نظام التقييمات الاحترافي  
> **الأولوية:** 🟠 High

---

### TASK-051
```
ID:           TASK-051
Title:        نظام كتابة التقييمات
Epic:         EPIC-06 Reviews
Priority:     🟠 High
Status:       📋 Backlog
Estimated:    5 ساعات
Dependencies: TASK-022

Acceptance Criteria:
  ✅ تقييم بالنجوم (1-5) مع Animation
  ✅ نص التقييم (اختياري، 10-500 حرف)
  ✅ صور اختيارية (حتى 3)
  ✅ تقييم واحد فقط لكل مستخدم/متجر
  ✅ تحديث متوسط التقييم فوراً
  ✅ عرض "تحقق من الزيارة" badge (مستقبلي)
```

---

### TASK-052
```
ID:           TASK-052
Title:        رد صاحب المتجر على التقييمات
Epic:         EPIC-06 Reviews
Priority:     🟠 High
Status:       📋 Backlog
Estimated:    3 ساعات
Dependencies: TASK-051

Acceptance Criteria:
  ✅ رد واحد فقط لكل تقييم من صاحب المتجر
  ✅ تنبيه المستخدم عند الرد
  ✅ عرض الرد تحت التقييم بشكل مميز
  ✅ Admin يستطيع حذف أي رد مسيء
```

---

### TASK-053
```
ID:           TASK-053
Title:        نظام الإبلاغ عن تقييم مسيء
Epic:         EPIC-06 Reviews
Priority:     🟡 Medium
Status:       📋 Backlog
Estimated:    2 ساعات
Dependencies: TASK-051

Acceptance Criteria:
  ✅ زر "إبلاغ" على كل تقييم
  ✅ أسباب الإبلاغ (محتوى مسيء، مزيف، خاطئ)
  ✅ Admin يرى قائمة البلاغات
  ✅ إخفاء التقييم بعد 3+ بلاغات تلقائياً
```

---

## 🗂️ EPIC-07: Search & Discovery

> **الوصف:** نظام البحث والاكتشاف — من البسيط للذكي  
> **الأولوية:** 🔴 Critical → يتطور مع الوقت

---

### TASK-061
```
ID:           TASK-061
Title:        البحث النصي الأساسي (MVP)
Epic:         EPIC-07 Search
Priority:     🔴 Critical
Status:       📋 Backlog
Estimated:    5 ساعات
Dependencies: TASK-023

Description:
  بحث نصي بسيط وسريع بدون AI.

Acceptance Criteria:
  ✅ بحث في: اسم المتجر (ع/إنجليزي)، الوصف، التصنيف، المنطقة
  ✅ نتائج فورية (Livewire + debounce)
  ✅ Highlight للكلمة المبحوثة في النتائج
  ✅ اقتراحات تلقائية أثناء الكتابة
  ✅ تاريخ البحث الأخير (local storage)
  ✅ "لم تجد ما تبحث عنه؟ اقترح متجراً"
```

---

### TASK-062
```
ID:           TASK-062
Title:        Laravel Scout + MeiliSearch Integration
Epic:         EPIC-07 Search
Priority:     🟠 High
Status:       📋 Backlog
Estimated:    4 ساعات
Dependencies: TASK-061

Description:
  ترقية البحث باستخدام MeiliSearch للبحث الاحترافي
  مع دعم عربي كامل.

Acceptance Criteria:
  ✅ MeiliSearch مثبت ومتصل
  ✅ Business Model Searchable
  ✅ دعم البحث بالعربية مع Typo Tolerance
  ✅ الترتيب الذكي للنتائج
  ✅ Faceted Search (فلاتر ذكية)
```

---

### TASK-063
```
ID:           TASK-063
Title:        صفحة بحث متقدمة + خريطة تفاعلية
Epic:         EPIC-07 Search
Priority:     🟡 Medium
Status:       📋 Backlog
Estimated:    6 ساعات
Dependencies: TASK-062

Acceptance Criteria:
  ✅ نتائج البحث على خريطة + قائمة جانبية
  ✅ تحديث النتائج عند تحريك الخريطة
  ✅ Cluster للنقاط المتقاربة
  ✅ Info Window جميل لكل متجر
  ✅ "البحث في هذه المنطقة" button
```

---

## 🗂️ EPIC-08: SEO & Content

> **الوصف:** تهيئة المنصة للبحث وبناء المحتوى  
> **الأولوية:** 🟠 High

---

### TASK-071
```
ID:           TASK-071
Title:        SEO Meta Tags + Structured Data
Epic:         EPIC-08 SEO
Priority:     🟠 High
Status:       📋 Backlog
Estimated:    4 ساعات
Dependencies: TASK-022

Acceptance Criteria:
  ✅ Meta title/description ديناميكي لكل صفحة
  ✅ Open Graph tags لكل صفحة
  ✅ Schema.org: LocalBusiness JSON-LD
  ✅ Schema.org: BreadcrumbList
  ✅ Schema.org: JobPosting
  ✅ Canonical URLs
  ✅ Hreflang (ar) تعريف
```

---

### TASK-072
```
ID:           TASK-072
Title:        Sitemap ديناميكي + Robots.txt
Epic:         EPIC-08 SEO
Priority:     🟠 High
Status:       📋 Backlog
Estimated:    2 ساعات
Dependencies: TASK-071

Acceptance Criteria:
  ✅ sitemap.xml تلقائي يشمل كل المتاجر المعتمدة
  ✅ sitemap يتحدث تلقائياً عند إضافة متجر
  ✅ robots.txt صحيح
  ✅ تسجيل sitemap في Google Search Console
```

---

### TASK-073
```
ID:           TASK-073
Title:        صفحات التصنيفات SEO-ready
Epic:         EPIC-08 SEO
Priority:     🟠 High
Status:       📋 Backlog
Estimated:    3 ساعات
Dependencies: TASK-025

Description:
  كل تصنيف له صفحة مخصصة محسنة لـ SEO.
  مثال: /category/restaurants → "مطاعم قلقيلية"

Acceptance Criteria:
  ✅ Title: "[تصنيف] في قلقيلية - اسأل قلقيلية"
  ✅ H1 وصفي + مقدمة نصية (100-200 كلمة)
  ✅ BreadcrumbList Schema
  ✅ Canonical URL صحيح
  ✅ صور مضغوطة مع alt text
```

---

## 🗂️ EPIC-09: AI Features

> **الوصف:** ميزات الذكاء الاصطناعي — تبدأ بسيطة وتتطور  
> **الأولوية:** 🟡 Medium (MVP) → 🔴 Critical (Phase 3)

---

### TASK-081
```
ID:           TASK-081
Title:        AI Auto-Description Generator (Phase 2)
Epic:         EPIC-09 AI
Priority:     🟡 Medium
Status:       📋 Backlog
Estimated:    4 ساعات
Dependencies: TASK-021, TASK-006

Description:
  عند اعتماد متجر جديد، يولد AI وصفاً احترافياً
  إذا كان الوصف المدخل قصيراً أو ضعيفاً.

Acceptance Criteria:
  ✅ Queue Job يراسل OpenAI API
  ✅ يولد وصفاً عربياً احترافياً (150-250 كلمة)
  ✅ يعرض للـ Owner في لوحة التحكم للموافقة
  ✅ الوصف يتضمن Keywords SEO تلقائياً
  ✅ Fallback إذا فشل AI
```

---

### TASK-082
```
ID:           TASK-082
Title:        AI Chat Widget البسيط (Phase 2)
Epic:         EPIC-09 AI
Priority:     🟡 Medium
Status:       📋 Backlog
Estimated:    8 ساعات
Dependencies: TASK-081

Description:
  Widget دردشة يظهر في أسفل الموقع، يجيب على
  أسئلة بسيطة عن المتاجر.

أمثلة:
  "أين أقرب صيدلية؟" → يرتب النتائج
  "مطاعم مفتوحة الآن؟" → يفحص ساعات العمل
  "ما أفضل ميكانيكي؟" → يرتب حسب التقييم

Acceptance Criteria:
  ✅ Widget يظهر على الصفحات الرئيسية
  ✅ Context Injection: يحقن بيانات المتاجر في الـ Prompt
  ✅ رابط مباشر للمتجر في الإجابة
  ✅ Fallback: "لم أفهم سؤالك، جرب البحث مباشرة"
  ✅ Rate Limiting: 20 رسالة/ساعة/مستخدم
```

---

### TASK-083
```
ID:           TASK-083
Title:        Semantic Search + Embeddings (Phase 3)
Epic:         EPIC-09 AI
Priority:     🟢 Low (مستقبلي)
Status:       📋 Backlog
Estimated:    16 ساعات
Dependencies: TASK-082

Description:
  ترقية البحث لفهم النية والمعنى لا فقط الكلمات.
  "أريد أكل حلو" → يجد المحلات ذات الصلة.

Acceptance Criteria:
  ✅ توليد Embeddings لكل متجر عند الإضافة/التعديل
  ✅ Vector Search باستخدام pgvector أو Pinecone
  ✅ دمج النتائج الدلالية مع النتائج التقليدية
  ✅ A/B Test: مقارنة جودة النتائج
```

---

## 📊 ملخص المهام

```
إجمالي المهام:
══════════════════════════════════════════════

EPIC-01 Infrastructure       6 tasks    ~22 ساعة
EPIC-02 Auth                 2 tasks    ~8  ساعات
EPIC-03 Business             5 tasks    ~38 ساعة
EPIC-04 Admin                4 tasks    ~18 ساعة
EPIC-05 Jobs                 3 tasks    ~15 ساعة
EPIC-06 Reviews              3 tasks    ~10 ساعات
EPIC-07 Search               3 tasks    ~15 ساعة
EPIC-08 SEO                  3 tasks    ~9  ساعات
EPIC-09 AI                   3 tasks    ~28 ساعة
──────────────────────────────────────────────
المجموع                     32 tasks   ~163 ساعة

توزيع MVP (Phase 1):
  Tasks المشمولة: TASK-001 → TASK-073
  الزمن التقديري: ~120 ساعة
  المدة المقترحة: 10-12 أسبوع (فريق 2 مطورين)
```

---

## 🔄 ترتيب التنفيذ المقترح

```
Sprint 1 (أسبوع 1-2):  TASK-001, 002, 003, 004, 005, 006
Sprint 2 (أسبوع 3-4):  TASK-011, 012, 025, 031
Sprint 3 (أسبوع 5-6):  TASK-021, 022, 032
Sprint 4 (أسبوع 7-8):  TASK-023, 024, 033, 034
Sprint 5 (أسبوع 9):    TASK-041, 042, 051, 052
Sprint 6 (أسبوع 10):   TASK-061, 071, 072, 073
Sprint 7 (أسبوع 11):   TASK-043, 053, 062
Sprint 8 (أسبوع 12):   Testing, Bug Fixes, Launch Prep
```

---

*TASKS.md — اسأل قلقيلية © 2026 — v1.0.0*
