{{--
|--------------------------------------------------------------------------
| Breadcrumb — components/shared/breadcrumb.blade.php
|--------------------------------------------------------------------------
| الوصف  : شريط التنقل التسلسلي مع Schema.org BreadcrumbList
| Props  :
|   $items — array  [['label' => string, 'route' => ?string], ...]
|             العنصر الأخير بدون 'route' = الصفحة الحالية
|
| ملاحظة تقنية:
|   JSON-LD يُبنى بـ PHP خالص ويُخرج بـ {!! !!} لتجنب
|   تعارض Blade directives مع محتوى الـ <script> tag
--}}

@props(['items' => []])

@if(!empty($items))

@php
    // بناء JSON-LD بـ PHP خالص — آمن وواضح
    $schemaItems = [];
    foreach ($items as $index => $item) {
        $entry = [
            '@type'    => 'ListItem',
            'position' => $index + 1,
            'name'     => $item['label'],
        ];
        if (isset($item['route'])) {
            $entry['item'] = route($item['route']);
        }
        $schemaItems[] = $entry;
    }

    $schema = json_encode([
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $schemaItems,
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
@endphp

<nav aria-label="مسار التنقل" class="mb-5">

    {{-- Schema.org BreadcrumbList — JSON خالص بدون Blade directives --}}
    <script type="application/ld+json">{!! $schema !!}</script>

    {{-- العرض المرئي --}}
    <ol class="flex items-center gap-1.5 text-sm flex-wrap" role="list">
        @foreach($items as $item)
            @if(!$loop->last)
                <li>
                    <a href="{{ route($item['route']) }}"
                       class="text-gray-500 hover:text-primary-600 transition-colors font-medium">
                        {{ $item['label'] }}
                    </a>
                </li>
                {{-- فاصل اتجاه RTL --}}
                <li aria-hidden="true">
                    <svg class="w-3.5 h-3.5 text-gray-300 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </li>
            @else
                <li aria-current="page" class="text-gray-800 font-semibold truncate max-w-xs">
                    {{ $item['label'] }}
                </li>
            @endif
        @endforeach
    </ol>

</nav>
@endif
