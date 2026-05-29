{{--
|--------------------------------------------------------------------------
| Stat Card — components/owner/stat-card.blade.php
|--------------------------------------------------------------------------
| Props:
|   $label — string  عنوان البطاقة
|   $value — string  القيمة
|   $icon  — string  (eye | chart-bar | phone | whatsapp)
|   $color — string  (blue | indigo | green | orange)
--}}

@props(['label', 'value', 'icon' => 'chart-bar', 'color' => 'blue'])

@php
    $colors = [
        'blue'   => ['bg' => 'bg-blue-50',   'icon' => 'text-blue-600',   'value' => 'text-blue-700'],
        'indigo' => ['bg' => 'bg-indigo-50',  'icon' => 'text-indigo-600', 'value' => 'text-indigo-700'],
        'green'  => ['bg' => 'bg-green-50',   'icon' => 'text-green-600',  'value' => 'text-green-700'],
        'orange' => ['bg' => 'bg-orange-50',  'icon' => 'text-orange-600', 'value' => 'text-orange-700'],
    ];
    $c = $colors[$color] ?? $colors['blue'];
@endphp

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-xs text-gray-500 font-medium">{{ $label }}</p>
            <p class="text-2xl font-extrabold {{ $c['value'] }} mt-1">{{ $value }}</p>
        </div>
        <div class="w-10 h-10 {{ $c['bg'] }} rounded-xl flex items-center justify-center shrink-0">
            @if($icon === 'eye')
                <svg class="w-5 h-5 {{ $c['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            @elseif($icon === 'chart-bar')
                <svg class="w-5 h-5 {{ $c['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            @elseif($icon === 'whatsapp')
                <svg class="w-5 h-5 {{ $c['icon'] }}" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/>
                </svg>
            @elseif($icon === 'phone')
                <svg class="w-5 h-5 {{ $c['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
            @endif
        </div>
    </div>
</div>
