@extends('layouts.app')
@php use App\Support\Img; @endphp

@section('content')
@include('partials.page-hero', ['title' => 'Our Services', 'tamil' => 'எங்கள் சேவைகள்', 'image' => 'gallery/ewhlf-10.jpg'])

<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow">Complete Care for Women</span>
            <h2 class="section-title">De-Addiction, Rehabilitation &amp; Psychiatric Care</h2>
            <p class="section-sub">Every woman receives a personalised plan, reviewed regularly by our care team.</p>
        </div>

        @foreach(config('site.services') as $slug => $s)
            <div class="row align-items-center g-5 service-row {{ $loop->even ? 'flex-lg-row-reverse' : '' }}">
                <div class="col-lg-6">
                    <img src="{{ Img::url($s['image']) }}" alt="{{ $s['title'] }} for women in Erode" class="img-fluid rounded-4 shadow-sm service-img" loading="lazy">
                </div>
                <div class="col-lg-6">
                    <p class="tamil-small">{{ $s['tamil'] }}</p>
                    <h3 class="section-title h2"><i class="fa-solid {{ $s['icon'] }} text-accent me-2"></i>{{ $s['title'] }}</h3>
                    <p>{{ $s['intro'] }}</p>
                    <ul class="check-list">
                        @foreach(array_slice($s['points'], 0, 4) as $p)<li>{{ $p }}</li>@endforeach
                    </ul>
                    <a href="{{ route('service.show', $slug) }}" class="btn btn-primary-c mt-2">View Details <i class="fa-solid fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
