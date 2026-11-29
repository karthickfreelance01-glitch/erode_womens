@extends('layouts.app', ['seo' => \App\Models\SeoSetting::forPage('404', ['meta_title' => 'Page Not Found | ' . config('site.name'), 'robots' => 'noindex, follow'])])

@section('content')
<section class="section text-center">
    <div class="container">
        <p class="tamil-line" style="color:var(--orange)">பக்கம் கிடைக்கவில்லை</p>
        <h1 class="section-title" style="font-size:4rem">404</h1>
        <p class="mb-4">Sorry, the page you are looking for does not exist.</p>
        <a href="{{ route('home') }}" class="btn btn-primary-c me-2">Go to Home</a>
        <a href="{{ route('contact') }}" class="btn btn-outline-c">Contact Us</a>
    </div>
</section>
@endsection
