{{--
|--------------------------------------------------------------------------
| Search Bar — components/businesses/search-bar.blade.php
|--------------------------------------------------------------------------
| الوصف  : شريط البحث النصي مع Autocomplete بسيط
| Props  :
|   $value — string  القيمة الحالية (من الـ URL)
--}}

@props(['value' => ''])

<div
    x-data="searchBar()"
    class="relative"
>
    <form
        action="{{ route('businesses.index') }}"
        method="GET"
        role="search"
        x-ref="searchForm"
        @submit="suggestions = []"
    >
        {{-- الحقل --}}
        <div class="flex items-center bg-white border-2 border-gray-200 focus-within:border-primary-500 rounded-2xl overflow-hidden transition-colors shadow-sm">
            <div class="flex items-center gap-3 flex-1 px-4">
                <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    type="search"
                    name="q"
                    x-model="query"
                    @input.debounce.400ms="fetchSuggestions()"
                    @keydown.escape="suggestions = []"
                    @keydown.arrow-down.prevent="highlightNext()"
                    @keydown.arrow-up.prevent="highlightPrev()"
                    @keydown.enter.prevent="selectHighlighted()"
                    @focus="if(query.length > 1) fetchSuggestions()"
                    @blur.debounce.200ms="suggestions = []"
                    :value="query"
                    placeholder="ابحث باسم المتجر أو التصنيف أو المنطقة..."
                    class="flex-1 py-3.5 text-gray-800 placeholder-gray-400 text-sm outline-none bg-transparent"
                    aria-label="بحث في متاجر قلقيلية"
                    autocomplete="off"
                    spellcheck="false"
                >
                {{-- زر مسح --}}
                <button
                    x-show="query.length > 0"
                    @click="query = ''; suggestions = []; $refs.searchForm.submit()"
                    type="button"
                    class="p-1 text-gray-400 hover:text-gray-600 transition-colors"
                    aria-label="مسح البحث"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <button
                type="submit"
                class="m-2 px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm rounded-xl transition-colors shrink-0"
            >
                بحث
            </button>
        </div>

        {{-- إبقاء الفلاتر الأخرى عند البحث --}}
        @foreach(request()->except(['q', 'page']) as $key => $val)
            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
        @endforeach
    </form>

    {{-- Autocomplete Dropdown --}}
    <div
        x-show="suggestions.length > 0"
        x-cloak
        class="absolute top-full right-0 left-0 mt-2 bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden z-50"
    >
        <ul role="listbox" aria-label="اقتراحات البحث">
            <template x-for="(item, index) in suggestions" :key="item.id || index">
                <li
                    :class="highlighted === index ? 'bg-primary-50' : 'hover:bg-gray-50'"
                    class="transition-colors"
                    role="option"
                    :aria-selected="highlighted === index"
                >
                    <a
                        :href="item.url"
                        class="flex items-center gap-3 px-4 py-3"
                        @mouseenter="highlighted = index"
                    >
                        {{-- أيقونة النوع --}}
                        <span class="text-lg shrink-0" x-text="item.icon || '🏪'" aria-hidden="true"></span>
                        <div class="flex-1 min-w-0">
                            <span class="block text-sm font-semibold text-gray-900 truncate" x-text="item.name"></span>
                            <span class="block text-xs text-gray-500 truncate" x-text="item.subtitle || ''"></span>
                        </div>
                        {{-- نوع النتيجة --}}
                        <span
                            x-show="item.type"
                            class="text-xs px-2 py-0.5 bg-gray-100 text-gray-500 rounded-full shrink-0"
                            x-text="item.type"
                        ></span>
                    </a>
                </li>
            </template>
        </ul>
        {{-- رابط عرض كل النتائج --}}
        <div class="border-t border-gray-100 px-4 py-2.5">
            <button
                @click="$refs.searchForm.submit()"
                class="text-sm text-primary-600 font-semibold hover:text-primary-700 transition-colors"
            >
                عرض كل النتائج لـ "<span x-text="query"></span>"
            </button>
        </div>
    </div>

</div>

@push('scripts')
<script>
function searchBar() {
    return {
        query: '{{ addslashes($value) }}',
        suggestions: [],
        highlighted: -1,
        loading: false,

        async fetchSuggestions() {
            if (this.query.length < 2) {
                this.suggestions = [];
                return;
            }
            this.loading = true;
            try {
                const res = await fetch(
                    `/api/v1/search/suggestions?q=${encodeURIComponent(this.query)}`,
                    { headers: { 'Accept': 'application/json' } }
                );
                if (res.ok) {
                    const data = await res.json();
                    this.suggestions = data.data || [];
                }
            } catch (e) {
                // فشل الاقتراحات لا يوقف البحث الأساسي
                this.suggestions = [];
            }
            this.loading = false;
        },

        highlightNext() {
            if (this.highlighted < this.suggestions.length - 1) this.highlighted++;
        },

        highlightPrev() {
            if (this.highlighted > 0) this.highlighted--;
        },

        selectHighlighted() {
            if (this.highlighted >= 0 && this.suggestions[this.highlighted]) {
                window.location.href = this.suggestions[this.highlighted].url;
            } else {
                this.$refs.searchForm.submit();
            }
        },
    };
}
</script>
@endpush
