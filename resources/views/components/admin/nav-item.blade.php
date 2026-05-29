{{--
|--------------------------------------------------------------------------
| Admin Nav Item — components/admin/nav-item.blade.php
|--------------------------------------------------------------------------
| Props: $route, $label, $icon, $badge (int)
--}}

@props(['route', 'label', 'icon' => 'dot', 'badge' => 0])

@php
    $isActive = request()->routeIs($route) || request()->routeIs($route . '.*');
@endphp

<a href="{{ route($route) }}"
   class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-medium transition-colors
          {{ $isActive ? 'bg-primary-600/20 text-primary-300' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}"
   aria-current="{{ $isActive ? 'page' : 'false' }}"
>
    <span>{{ $label }}</span>
    @if($badge > 0)
        <span class="w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold shrink-0">
            {{ $badge > 99 ? '99+' : $badge }}
        </span>
    @endif
</a>
