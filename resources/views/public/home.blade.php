{{--
|--------------------------------------------------------------------------
| الصفحة الرئيسية — home.blade.php
|--------------------------------------------------------------------------
| المتحكم: HomeController@index
| المتغيرات المتوقعة:
|   $categories      — Collection: أبرز التصنيفات (is_active=true, مرتبة)
|   $featuredBusinesses — Collection: المتاجر المميزة (is_featured=true)
|   $latestJobs      — Collection: آخر الوظائف النشطة
|   $stats           — array: ['businesses' => int, 'jobs' => int, 'users' => int]
--}}

@extends('layouts.app')

@section('title', 'اسأل قلقيلية — دليل الأعمال والخدمات')
@section('description', 'دليلك الرقمي لكل ما في مدينة قلقيلية — متاجر، مطاعم، خدمات، ووظائف في مكان واحد ذكي.')

@section('content')

    {{-- قسم Hero: شريط البحث والعنوان الرئيسي --}}
    <x-home.hero :stats="$stats ?? []" />

    {{-- قسم التصنيفات الرئيسية --}}
    <x-home.categories :categories="$categories ?? collect()" />

    {{-- قسم المتاجر المميزة --}}
    <x-home.featured-businesses :businesses="$featuredBusinesses ?? collect()" />

    {{-- قسم آخر الوظائف --}}
    <x-home.latest-jobs :jobs="$latestJobs ?? collect()" />

    {{-- قسم CTA لأصحاب الأعمال --}}
    <x-home.cta-owner />

@endsection
