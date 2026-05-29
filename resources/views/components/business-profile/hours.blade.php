{{--
|--------------------------------------------------------------------------
| Hours — components/business-profile/hours.blade.php
|--------------------------------------------------------------------------
| الوصف  : جدول ساعات العمل مع مؤشر اليوم الحالي
| Props  :
|   $hours — Collection<BusinessHour>
|             الحقول: day_of_week (0=أحد...6=سبت), is_open,
|                     open_time, close_time, has_break, break_start, break_end
--}}

@props(['hours'])

@php
    // أسماء الأيام بالعربية
    $dayNames = ['الأحد', 'الاثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة', 'السبت'];

    // اليوم الحالي (0=أحد ... 6=سبت)
    $today = (int) now()->format('w');

    // ترتيب الأيام ابتداءً من الأحد
    $sortedHours = $hours->sortBy('day_of_week')->keyBy('day_of_week');
@endphp

<div
    x-data="{ showAll: false }"
    class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6"
>
    {{-- رأس القسم --}}
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
            <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            ساعات العمل
        </h3>

        {{-- حالة اليوم الحالي --}}
        @php
            $todayHour = $sortedHours->get($today);
        @endphp
        @if($todayHour)
            @if($todayHour->is_open)
                <span class="flex items-center gap-1.5 text-xs text-green-700 font-semibold bg-green-50 px-3 py-1 rounded-full border border-green-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse inline-block" aria-hidden="true"></span>
                    مفتوح الآن
                </span>
            @else
                <span class="flex items-center gap-1.5 text-xs text-red-700 font-semibold bg-red-50 px-3 py-1 rounded-full border border-red-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-500 inline-block" aria-hidden="true"></span>
                    مغلق الآن
                </span>
            @endif
        @endif
    </div>

    {{-- جدول الأيام --}}
    <div class="space-y-1.5">
        @foreach($dayNames as $dayIndex => $dayName)
            @php
                $hour = $sortedHours->get($dayIndex);
                $isToday = $dayIndex === $today;
            @endphp

            {{-- إخفاء الأيام غير اليوم بشكل افتراضي على Mobile --}}
            <div
                :class="showAll || {{ $isToday ? 'true' : 'false' }} ? 'flex' : 'hidden sm:flex'"
                class="items-center justify-between py-1.5 px-3 rounded-xl transition-colors
                       {{ $isToday ? 'bg-primary-50 border border-primary-100' : '' }}"
            >
                {{-- اسم اليوم --}}
                <span class="text-sm font-{{ $isToday ? 'bold' : 'medium' }} text-{{ $isToday ? 'primary-700' : 'gray-700' }} w-28">
                    {{ $dayName }}
                    @if($isToday)
                        <span class="text-xs text-primary-500 font-normal">(اليوم)</span>
                    @endif
                </span>

                {{-- ساعات العمل --}}
                @if($hour && $hour->is_open)
                    <span class="text-sm text-gray-600 text-left" dir="ltr">
                        {{ \Carbon\Carbon::parse($hour->open_time)->format('g:i A') }}
                        —
                        {{ \Carbon\Carbon::parse($hour->close_time)->format('g:i A') }}
                        @if($hour->has_break && $hour->break_start)
                            <span class="text-xs text-gray-400">
                                (استراحة {{ \Carbon\Carbon::parse($hour->break_start)->format('g:i') }}—{{ \Carbon\Carbon::parse($hour->break_end)->format('g:i') }})
                            </span>
                        @endif
                    </span>
                @else
                    <span class="text-sm text-red-500 font-medium">مغلق</span>
                @endif
            </div>
        @endforeach
    </div>

    {{-- زر عرض كل الأيام (Mobile) --}}
    <button
        @click="showAll = !showAll"
        class="mt-3 w-full text-center text-xs text-primary-600 hover:text-primary-700 font-semibold sm:hidden transition-colors"
        :aria-expanded="showAll"
    >
        <span x-show="!showAll">عرض كل الأيام ↓</span>
        <span x-show="showAll" x-cloak>إخفاء ↑</span>
    </button>

</div>
