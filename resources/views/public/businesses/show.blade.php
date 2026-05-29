{{--
|--------------------------------------------------------------------------
| صفحة المتجر المفردة — public/businesses/show.blade.php
|--------------------------------------------------------------------------
| المتحكم : BusinessController@show
| المتغيرات المتوقعة:
|   $business  — Model<Business>
|               مع العلاقات: category, subCategory, hours, gallery,
|                            reviews.user, reviews.reply, tags
|   $related   — Collection<Business>  متاجر مشابهة (نفس التصنيف)
--}}

@extends('layouts.app')

@php use Illuminate\Support\Str; use Illuminate\Support\Facades\Storage; @endphp
@section('title', $business->meta_title ?? ($business->name_ar . ' في قلقيلية — اسأل قلقيلية'))
@section('description', $business->meta_description ?? Str::limit(strip_tags($business->description ?? ''), 155))
@section('og_type', 'business.business')
@section('og_image', $business->cover_image ? Storage::url($business->cover_image) : asset('images/og-default.jpg'))

{{-- Schema.org LocalBusiness --}}
@push('styles')
@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type'    => 'LocalBusiness',
        'name'     => $business->name_ar,
        'url'      => route('businesses.show', $business->slug),
        'telephone'=> $business->phone ?? '',
        'address'  => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => $business->address ?? '',
            'addressLocality' => 'قلقيلية',
            'addressCountry'  => 'PS',
        ],
    ];
    if ($business->latitude && $business->longitude) {
        $schema['geo'] = [
            '@type'     => 'GeoCoordinates',
            'latitude'  => $business->latitude,
            'longitude' => $business->longitude,
        ];
    }
    if ($business->rating_avg > 0) {
        $schema['aggregateRating'] = [
            '@type'       => 'AggregateRating',
            'ratingValue' => number_format($business->rating_avg, 1),
            'reviewCount' => $business->reviews_count,
        ];
    }
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

    {{-- Breadcrumb --}}
    <x-shared.breadcrumb :items="[
        ['label' => 'الرئيسية',                  'route' => 'home'],
        ['label' => $business->category->name_ar ?? 'المتاجر',
         'route' => 'categories.show',
         'param' => $business->category->slug ?? ''],
        ['label' => $business->name_ar],
    ]"/>

    {{-- ─── Hero: معرض الصور ─── --}}
    <x-business-profile.hero-gallery :business="$business" />

    {{-- ─── المحتوى الرئيسي + Sidebar ─── --}}
    <div class="flex flex-col lg:flex-row gap-8 mt-8">

        {{-- المحتوى الرئيسي --}}
        <div class="flex-1 min-w-0 space-y-8">

            {{-- الاسم والشارات والوصف --}}
            <x-business-profile.main-info :business="$business" />

            {{-- ساعات العمل --}}
            @if($business->hours && $business->hours->isNotEmpty())
                <x-business-profile.hours :hours="$business->hours" />
            @endif

            {{-- الخريطة --}}
            @if($business->latitude && $business->longitude)
                <x-business-profile.map :business="$business" />
            @endif

            {{-- التقييمات --}}
            <x-business-profile.reviews
                :business="$business"
                :reviews="$business->reviews"
            />

        </div>

        {{-- Sidebar: معلومات الاتصال (Sticky على Desktop) --}}
        <aside class="lg:w-80 shrink-0">
            <div class="lg:sticky lg:top-24">
                <x-business-profile.contact-sidebar :business="$business" />
            </div>
        </aside>

    </div>

    {{-- ─── متاجر مشابهة ─── --}}
    @if(isset($related) && $related->isNotEmpty())
        <x-business-profile.related-businesses :businesses="$related" />
    @endif

</div>

{{-- Sticky Bottom Bar — Mobile فقط --}}
<x-business-profile.mobile-sticky-bar :business="$business" />

@endsection
