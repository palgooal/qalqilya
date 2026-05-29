{{--
|--------------------------------------------------------------------------
| Admin Stat Card — components/admin/stat-card.blade.php
|--------------------------------------------------------------------------
| Props: $label, $value, $color, $icon, $alert (bool)
--}}

@props(['label', 'value', 'color' => 'blue', 'icon' => 'chart-bar', 'alert' => false])

@php
    $colors = [
        'blue'   => ['bg' => 'bg-blue-50',   'text' => 'text-blue-700',   'icon' => 'text-blue-500'],
        'green'  => ['bg' => 'bg-green-50',   'text' => 'text-green-700',  'icon' => 'text-green-500'],
        'amber'  => ['bg' => 'bg-amber-50',   'text' => 'text-amber-700',  'icon' => 'text-amber-500'],
        'indigo' => ['bg' => 'bg-indigo-50',  'text' => 'text-indigo-700', 'icon' => 'text-indigo-500'],
        'purple' => ['bg' => 'bg-purple-50',  'text' => 'text-purple-700', 'icon' => 'text-purple-500'],
        'red'    => ['bg' => 'bg-red-50',     'text' => 'text-red-700',    'icon' => 'text-red-500'],
    ];
    $c = $colors[$color] ?? $colors['blue'];
@endphp

<div class="bg-white rounded-2xl border {{ $alert ? 'border-' . $color . '-200' : 'border-gray-100' }} shadow-sm p-4 relative">
    @if($alert)
        <span class="absolute top-2 left-2 w-2 h-2 rounded-full bg-{{ $color }}-500 animate-pulse"></span>
    @endif
    <div class="w-9 h-9 {{ $c['bg'] }} rounded-xl flex items-center justify-center mb-3">
        {{-- أيقونات مختلفة حسب $icon --}}
        @if($icon === 'store')
            <svg class="w-4 h-4 {{ $c['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
        @elseif($icon === 'check')
            <svg class="w-4 h-4 {{ $c['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        @elseif($icon === 'clock')
            <svg class="w-4 h-4 {{ $c['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        @elseif($icon === 'users')
            <svg class="w-4 h-4 {{ $c['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        @elseif($icon === 'star')
            <svg class="w-4 h-4 {{ $c['icon'] }}" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
            </svg>
        @elseif($icon === 'flag')
            <svg class="w-4 h-4 {{ $c['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/>
            </svg>
        @endif
    </div>
    <p class="text-2xl font-extrabold {{ $c['text'] }}">{{ $value }}</p>
    <p class="text-xs text-gray-500 mt-0.5">{{ $label }}</p>
</div>
