# 🤖 AI_SYSTEM.md — نظام الذكاء الاصطناعي
> **الفلسفة:** ابدأ بسيطاً، أضف الذكاء تدريجياً. لا تُعقّد قبل الحاجة.

---

## 📌 نظرة عامة: تطور نظام AI

```
Phase 1 (MVP):         البحث الكلاسيكي فقط (لا AI)
Phase 2 (Growth):      AI Description + Chat Widget بسيط
Phase 3 (Smart):       Semantic Search + Recommendations
Phase 4 (SaaS):        RAG System + Custom AI Model
```

---

## Phase 2: AI البسيط

### 1. Auto-Description Generator

**الهدف:** توليد وصف احترافي لكل متجر جديد تلقائياً.

```php
// app/Jobs/GenerateAIDescription.php
class GenerateAIDescription implements ShouldQueue
{
    public function handle(Business $business): void
    {
        $prompt = "
أنت كاتب احترافي لمنصة أعمال محلية فلسطينية.
اكتب وصفاً احترافياً لهذه المنشأة بالعربية:

الاسم: {$business->name_ar}
التصنيف: {$business->category->name_ar}
المدينة: قلقيلية
المعلومات: {$business->description}

المطلوب:
- 150-200 كلمة
- لهجة احترافية ودافئة
- اذكر موقع المنشأة (قلقيلية)
- تضمّن keywords طبيعية للـ SEO
- لا تستخدم عبارات إنشائية مفرطة
        ";

        $response = OpenAI::chat()->create([
            'model'    => 'gpt-4o-mini',
            'messages' => [['role' => 'user', 'content' => $prompt]],
            'max_tokens' => 400,
        ]);

        $business->update([
            'description_ai' => $response->choices[0]->message->content
        ]);
    }
}
```

---

### 2. AI Chat Widget

**المبدأ:** Context Injection — حقن بيانات المتاجر في الـ System Prompt.

```php
// app/Services/AI/AIAssistantService.php
class AIAssistantService
{
    private const MAX_BUSINESSES_IN_CONTEXT = 20;

    public function chat(string $userMessage, array $sessionHistory = []): string
    {
        // 1. استخراج قصد المستخدم
        $intent = $this->extractIntent($userMessage);

        // 2. جلب بيانات ذات صلة من قاعدة البيانات
        $businesses = $this->fetchRelevantBusinesses($intent);

        // 3. بناء الـ Context
        $context = $this->buildContext($businesses);

        // 4. إرسال لـ AI
        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                ['role' => 'system', 'content' => $this->getSystemPrompt($context)],
                ...$sessionHistory,
                ['role' => 'user', 'content' => $userMessage],
            ],
            'max_tokens' => 500,
            'temperature' => 0.7,
        ]);

        return $response->choices[0]->message->content;
    }

    private function getSystemPrompt(string $context): string
    {
        return "
أنت مساعد ذكي لمنصة 'اسأل قلقيلية'، دليل الأعمال المحلي لمدينة قلقيلية الفلسطينية.
مهمتك: مساعدة المستخدمين في إيجاد المتاجر والخدمات والوظائف في قلقيلية.

القواعد:
1. أجب دائماً بالعربية
2. كن مختصراً وعملياً (لا تتجاوز 150 كلمة)
3. إذا وجدت متاجر مناسبة، اعرض 3-5 فقط بترتيب الأفضل
4. اذكر التقييم وساعات العمل إذا كانت متوفرة
5. إذا لم تجد نتائج، اقترح البحث اليدوي
6. لا تخترع معلومات غير موجودة في البيانات

البيانات المتوفرة:
{$context}
        ";
    }

    private function buildContext(Collection $businesses): string
    {
        return $businesses->map(function ($b) {
            $isOpen = $this->isOpenNow($b);
            return "- {$b->name_ar} | {$b->category->name_ar} | التقييم: {$b->rating_avg}/5 | {$b->area} | " .
                   ($isOpen ? 'مفتوح الآن' : 'مغلق') . " | واتساب: {$b->whatsapp}";
        })->implode("\n");
    }
}
```

**System Prompt المحسّن:**

```
أمثلة على الردود المطلوبة:

سؤال: "أريد مطعماً لحفلة عيد ميلاد"
إجابة صحيحة:
"وجدت لك هذه المطاعم المناسبة في قلقيلية:
1. 🍽️ مطعم المنسف الأصيل — ⭐ 4.8 — مفتوح الآن
2. 🍽️ مطعم الرياض — ⭐ 4.5 — يغلق 11م
للحجز: تواصل مباشرة عبر واتساب [رابط]"

سؤال: "محل تصليح هواتف"
إجابة صحيحة:
"هذه أفضل محلات تصليح الهواتف في قلقيلية:
1. 🔧 متجر النور للإلكترونيات — ⭐ 4.6 — وسط المدينة
2. 🔧 تقنيات خضوري — ⭐ 4.3 — حي السلام
[اضغط لعرض على الخريطة]"
```

---

## Phase 3: Semantic Search

### معمارية البحث الدلالي

```
المستخدم يكتب: "أريد أكل حلو"
        ↓
Text Embedding Service
        ↓
Vector: [0.23, -0.45, 0.78, ...]
        ↓
Cosine Similarity Search في Vector DB
        ↓
نتائج دلالية: [حلويات، مخابز، كافيهات]
        ↓
دمج مع نتائج الـ Full-Text Search
        ↓
Ranked Results للمستخدم
```

### خطة التنفيذ (Phase 3)

```php
// app/Services/AI/EmbeddingService.php
class EmbeddingService
{
    public function generateBusinessEmbedding(Business $business): array
    {
        $text = implode(' ', [
            $business->name_ar,
            $business->category->name_ar,
            $business->sub_category?->name_ar,
            $business->description,
            $business->tags->pluck('name_ar')->implode(' '),
            $business->area,
        ]);

        $response = OpenAI::embeddings()->create([
            'model' => 'text-embedding-3-small',
            'input' => $text,
        ]);

        return $response->embeddings[0]->embedding;
    }

    public function storeEmbedding(Business $business): void
    {
        $vector = $this->generateBusinessEmbedding($business);
        
        // تخزين في Pinecone أو pgvector
        Pinecone::upsert([
            'id'       => "business-{$business->id}",
            'values'   => $vector,
            'metadata' => [
                'name'        => $business->name_ar,
                'category'    => $business->category->name_ar,
                'rating'      => $business->rating_avg,
                'is_open_now' => $business->isOpenNow(),
            ]
        ]);
    }
}
```

---

## Phase 4: RAG System

```
RAG Architecture (مستقبل):

User Query
    ↓
Query Embedding
    ↓
Vector Search → Top-K Results
    ↓
Retrieve Full Business Data
    ↓
Augment Prompt with Retrieved Data
    ↓
LLM (GPT-4 / Gemini)
    ↓
Grounded Response (لا هلوسة)
```

---

## 💰 تكاليف AI التقديرية

| المرحلة | النموذج | الاستخدام | التكلفة/شهر |
|---------|---------|-----------|-------------|
| Phase 2 | gpt-4o-mini | 1000 chat + 100 descriptions | ~$5 |
| Phase 3 | text-embedding-3-small | 500 متجر + queries | ~$3 |
| Phase 3 | gpt-4o-mini (search assist) | ~5000 queries | ~$10 |
| Phase 4 | gpt-4o | Advanced RAG | ~$50+ |

> **نصيحة:** ابدأ بـ `gpt-4o-mini` وانتقل لـ Gemini Flash كبديل أرخص بنفس الجودة.

---

## 🛡️ AI Safety Guidelines

```
1. Rate Limiting: 20 رسالة/ساعة/مستخدم
2. Content Filtering: رفض الطلبات غير اللائقة
3. Fallback: عند فشل AI → عرض نتائج بحث عادية
4. Cost Cap: حد أقصى $20/شهر (Alert إذا اقترب)
5. No PII: لا ترسل بيانات شخصية للـ AI API
6. Logging: تسجيل كل queries للمراجعة والتحسين
7. Transparency: "هذا رد مولّد بالذكاء الاصطناعي"
```

---

*AI_SYSTEM.md — اسأل قلقيلية © 2026 — v1.0.0*
