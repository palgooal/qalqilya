{{--
|--------------------------------------------------------------------------
| إدارة المستخدمين — admin/users/index.blade.php
|--------------------------------------------------------------------------
--}}

@extends('layouts.admin')

@section('title', 'المستخدمون')
@section('page-title', 'إدارة المستخدمين')

@php $pendingCount = \App\Models\Business::where('status','pending')->count(); @endphp

@section('content')

    {{-- بحث --}}
    <form method="GET" class="flex flex-wrap gap-3 mb-6">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="ابحث بالاسم أو البريد..."
               class="flex-1 min-w-48 px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 bg-white transition-all">
        <select name="role" class="px-4 py-2.5 border border-gray-200 rounded-xl text-sm bg-white focus:outline-none focus:border-primary-500 transition-all">
            <option value="">كل الأدوار</option>
            @foreach($roles as $role)
                <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition-colors">
            بحث
        </button>
    </form>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase">المستخدم</th>
                        <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase">الدور</th>
                        <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase">الحالة</th>
                        <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase">المتاجر</th>
                        <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-500 uppercase">تاريخ الانضمام</th>
                        <th class="px-5 py-3.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center shrink-0">
                                        <span class="text-xs font-bold text-primary-700">{{ mb_substr($user->name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded-full">
                                    {{ $user->roles->first()?->name ?? 'بدون دور' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full
                                    {{ $user->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $user->status === 'active' ? 'نشط' : 'موقوف' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-gray-600">{{ $user->businesses_count }}</td>
                            <td class="px-5 py-3.5 text-xs text-gray-400">{{ $user->created_at->format('Y/m/d') }}</td>
                            <td class="px-5 py-3.5">
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open" class="px-3 py-1.5 text-xs font-semibold text-gray-600 border border-gray-200 hover:bg-gray-50 rounded-lg transition-colors">
                                        إجراءات ▾
                                    </button>
                                    <div x-show="open" @click.outside="open = false" x-cloak
                                         class="absolute left-0 top-full mt-1 w-40 bg-white border border-gray-100 rounded-xl shadow-lg z-10 py-1 text-xs">
                                        {{-- تغيير الحالة --}}
                                        <form method="POST" action="{{ route('admin.users.status', $user->id) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $user->status === 'active' ? 'suspended' : 'active' }}">
                                            <button type="submit" class="w-full text-right px-4 py-2 hover:bg-gray-50 text-gray-700 transition-colors">
                                                {{ $user->status === 'active' ? '⏸ تعليق' : '▶ تفعيل' }}
                                            </button>
                                        </form>
                                        {{-- حذف --}}
                                        @if(!$user->hasRole('super_admin'))
                                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}"
                                                  onsubmit="return confirm('حذف هذا المستخدم؟')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-full text-right px-4 py-2 hover:bg-red-50 text-red-600 transition-colors">
                                                    🗑 حذف
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-gray-400 text-sm">لا توجد نتائج</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $users->links('components.shared.pagination') }}</div>

@endsection
