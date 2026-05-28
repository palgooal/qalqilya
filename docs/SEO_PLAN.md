# 🔍 SEO_PLAN.md — استراتيجية SEO المحلي
> **الهدف:** أن تظهر "اسأل قلقيلية" في الصفحة الأولى لكل بحث محلي في قلقيلية

---

## 🎯 استراتيجية SEO الكاملة

### 1. On-Page SEO

**هيكل العناوين (Title Formula):**
```
صفحة المتجر:   "[اسم المتجر] في قلقيلية — اسأل قلقيلية"
صفحة تصنيف:   "مطاعم قلقيلية 2026 — دليل أفضل المطاعم | اسأل قلقيلية"  
الرئيسية:      "اسأل قلقيلية — دليل الأعمال والخدمات في قلقيلية"
صفحة وظائف:   "وظائف في قلقيلية 2026 — فرص عمل جديدة | اسأل قلقيلية"
```

**Meta Description Formula:**
```
صفحة متجر: "ابحث عن [اسم المتجر] في قلقيلية. 
             عنوان، هاتف، ساعات العمل، تقييمات العملاء.
             [تقييم]/5 من [عدد] تقييم."
             
تصنيف: "أفضل [التصنيف] في قلقيلية — [عدد] منشأة مع 
        أرقام، مواعيد، وتقييمات حقيقية. ابحث الآن!"
```

---

### 2. Technical SEO

```html
<!-- Blade Layout: layouts/app.blade.php -->
<head>
  <!-- Basic -->
  <title>@yield('title', 'اسأل قلقيلية')</title>
  <meta name="description" content="@yield('description')">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="{{ url()->current() }}">
  
  <!-- Arabic / RTL -->
  <html lang="ar" dir="rtl">
  <meta name="language" content="Arabic">
  
  <!-- Open Graph -->
  <meta property="og:title" content="@yield('title')">
  <meta property="og:description" content="@yield('description')">
  <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">
  <meta property="og:url" content="{{ url()->current() }}">
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:locale" content="ar_PS">
  
  <!-- Schema.org JSON-LD -->
  @stack('schema')
</head>
```

**Schema للمتجر:**
```json
// في صفحة show.blade.php
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "{{ $business->name_ar }}",
  "description": "{{ $business->description }}",
  "url": "{{ route('businesses.show', $business->slug) }}",
  "telephone": "{{ $business->phone }}",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "{{ $business->address }}",
    "addressLocality": "قلقيلية",
    "addressCountry": "PS"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": "{{ $business->latitude }}",
    "longitude": "{{ $business->longitude }}"
  },
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "{{ $business->rating_avg }}",
    "reviewCount": "{{ $business->reviews_count }}"
  },
  "openingHoursSpecification": [...]
}
```

---

### 3. Local SEO Strategy

**الكلمات المفتاحية المستهدفة:**

| الكلمة المفتاحية | البحث الشهري التقديري | المنافسة |
|-----------------|----------------------|----------|
| مطاعم قلقيلية | 500-1000 | منخفضة |
| متاجر قلقيلية | 300-600 | منخفضة |
| وظائف قلقيلية | 200-400 | منخفضة |
| صيدليات قلقيلية | 150-300 | منخفضة |
| محلات قلقيلية | 400-800 | منخفضة |
| خدمات قلقيلية | 200-400 | منخفضة |
| دليل قلقيلية | 100-200 | منخفضة |

**صفحات Programmatic SEO (مولدة تلقائياً):**
```
/category/restaurants           → مطاعم قلقيلية
/category/services              → خدمات قلقيلية
/category/health                → صحة وطب قلقيلية
/category/education             → تعليم قلقيلية
/area/city-center               → متاجر وسط قلقيلية
/area/north                     → متاجر شمال قلقيلية
/jobs/type/full-time            → وظائف دوام كامل قلقيلية
/jobs/category/sales            → وظائف مبيعات قلقيلية
```

---

### 4. Google My Business Integration

```
استراتيجية Google Maps:
1. إنشاء GMB Profile لمنصة اسأل قلقيلية نفسها
2. تشجيع المتاجر على إضافة رابط الموقع في GMB الخاص بهم
3. تضمين Google Maps في كل صفحة متجر
4. استخدام Google Maps Embed API (مجاني حتى حد معين)
5. Structured Data: LocalBusiness + GeoCoordinates
```

---

### 5. Content Strategy

**المحتوى المقترح لجذب الزيارات العضوية:**

```
Blog / مقالات (مستقبل):
├── "أفضل 10 مطاعم في قلقيلية 2026 [مع تقييمات حقيقية]"
├── "دليل المتسوق في قلقيلية — أين تجد كل شيء"  
├── "كيف تبحث عن عمل في قلقيلية؟ [دليل شامل]"
├── "أفضل صالونات الحلاقة في قلقيلية"
└── "مراكز صحية وعيادات في قلقيلية — الدليل الكامل"
```

---

### 6. Sitemap Strategy

```php
// app/Jobs/UpdateSitemapJob.php
// يعمل تلقائياً كل يوم

use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

Sitemap::create()
    ->add(Url::create('/')->setPriority(1.0)->setChangeFrequency('daily'))
    ->add(Url::create('/stores')->setPriority(0.9))
    ->add(Url::create('/jobs')->setPriority(0.9))
    ->addTag(
        Business::approved()->get()->map(fn($b) =>
            Url::create("/stores/{$b->slug}")
               ->setLastModificationDate($b->updated_at)
               ->setPriority(0.8)
               ->setChangeFrequency('weekly')
        )
    )
    ->addTag(
        Category::active()->get()->map(fn($c) =>
            Url::create("/category/{$c->slug}")->setPriority(0.7)
        )
    )
    ->writeToFile(public_path('sitemap.xml'));
```

---

### 7. Performance SEO

```
Core Web Vitals Targets:
├── LCP (Largest Contentful Paint): < 2.5s
├── FID (First Input Delay):        < 100ms
├── CLS (Cumulative Layout Shift):  < 0.1

Optimization Checklist:
✅ Images: WebP format + Lazy Loading + sizes attribute
✅ CSS: Tailwind PurgeCSS (Production)
✅ JS: Alpine.js منفصل، Livewire deferred
✅ Fonts: Tajawal من Google Fonts مع preconnect
✅ Cache: Redis + Cloudflare CDN للـ assets
✅ Compression: Gzip/Brotli عبر Nginx
✅ HTTPS: Redirect كل HTTP → HTTPS
```

---

### 8. Link Building Strategy

```
مصادر الروابط المحلية:
1. الموقع الرسمي لبلدية قلقيلية → طلب شراكة ورابط
2. غرفة التجارة والصناعة → إدراج في الشركاء
3. مواقع الأخبار الفلسطينية (الاتحاد، وفا) → خبر إطلاق
4. مجموعات فيسبوك الخاصة بقلقيلية → مشاركة عضوية
5. Instagram Pages المحلية → تعاون وذكر
6. المدونون والـ Influencers المحليون → مراجعات
```

---

*SEO_PLAN.md — اسأل قلقيلية © 2026 — v1.0.0*
