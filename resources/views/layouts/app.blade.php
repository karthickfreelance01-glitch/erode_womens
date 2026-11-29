@php
    $seo = $seo ?? \App\Models\SeoSetting::forPage('home');
    $ogImage = \App\Support\Img::url($seo['og_image'] ?? 'logo.png');
    $canonical = $seo['canonical_url'] ?: url()->current();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $seo['meta_title'] }}</title>
    <meta name="description" content="{{ $seo['meta_description'] }}">
    @if(!empty($seo['meta_keywords']))<meta name="keywords" content="{{ $seo['meta_keywords'] }}">@endif
    <meta name="robots" content="{{ $seo['robots'] ?? 'index, follow' }}">
    <link rel="canonical" href="{{ $canonical }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('site.name') }}">
    <meta property="og:title" content="{{ $seo['meta_title'] }}">
    <meta property="og:description" content="{{ $seo['meta_description'] }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#2f5d2a">

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mukta+Malar:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/site.css') }}?v=1.0" rel="stylesheet">

    @if(!empty($seo['schema_json']))
        <script type="application/ld+json">{!! $seo['schema_json'] !!}</script>
    @else
        <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'MedicalBusiness',
            'name' => config('site.name'),
            'description' => config('site.description'),
            'url' => url('/'),
            'logo' => asset('images/logo.png'),
            'image' => $ogImage,
            'telephone' => '+91' . config('site.phone'),
            'email' => config('site.email'),
            'foundingDate' => (string) config('site.established'),
            'openingHours' => 'Mo-Su 00:00-23:59',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'No 20/3, Kaliyappa Street, Veerappanchatram',
                'addressLocality' => 'Erode',
                'postalCode' => '638004',
                'addressRegion' => 'Tamil Nadu',
                'addressCountry' => 'IN',
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
        </script>
    @endif
    @stack('head')
</head>
<body>

{{-- Top bar --}}
<div class="topbar d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="topbar-info">
            <a href="mailto:{{ config('site.email') }}"><i class="fa-regular fa-envelope"></i> {{ config('site.email') }}</a>
            <a href="tel:+91{{ config('site.phone') }}"><i class="fa-solid fa-phone"></i> {{ config('site.phone_display') }}</a>
            <span><i class="fa-solid fa-location-dot"></i> Veerappanchatram, Erode</span>
        </div>
        <div class="topbar-tamil">{{ config('site.tamil_tagline') }}</div>
    </div>
</div>

{{-- Header --}}
<header class="site-header" id="siteHeader">
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="{{ config('site.name') }} logo" width="62" height="62">
                <span class="brand-text">
                    <strong>Erode Women's</strong>
                    <small>Health Life Foundation</small>
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('services', 'service.show') ? 'active' : '' }}" href="{{ route('services') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">Services</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('services') }}">All Services</a></li>
                            @foreach(config('site.services') as $slug => $s)
                                <li><a class="dropdown-item" href="{{ route('service.show', $slug) }}">{{ $s['title'] }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-accent" href="{{ route('contact') }}#enquiry"><i class="fa-regular fa-calendar-check me-1"></i> Book Appointment</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main>
    @yield('content')
</main>

{{-- Mission banner --}}
<section class="mission-band">
    <div class="container text-center">
        <p class="tamil-line">{{ config('site.tamil_blessing') }}</p>
        <h2>Every woman deserves a second chance at a healthy, dignified life.</h2>
        <p class="lead">Confidential help is one call away – for yourself, your mother, sister, wife or daughter.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
            <a href="tel:+91{{ config('site.phone') }}" class="btn btn-light btn-lg"><i class="fa-solid fa-phone me-2"></i>{{ config('site.phone_display') }}</a>
            <a href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noopener" class="btn btn-outline-light btn-lg"><i class="fa-brands fa-whatsapp me-2"></i>WhatsApp Us</a>
        </div>
    </div>
</section>

{{-- Footer --}}
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center mb-3">
                    <img src="{{ asset('images/logo.png') }}" alt="logo" width="64" height="64" class="me-3 footer-logo">
                    <h5 class="m-0">{{ config('site.name') }}</h5>
                </div>
                <p>{{ config('site.tagline') }}. A safe, private and licensed recovery centre exclusively for women in Erode.</p>
                <p class="small licence"><i class="fa-solid fa-certificate me-1"></i>{{ config('site.licence') }}</p>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6>Quick Links</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('gallery') }}">Gallery</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{ route('contact') }}#enquiry">Enquire Now</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6>Services</h6>
                <ul class="footer-links">
                    @foreach(config('site.services') as $slug => $s)
                        <li><a href="{{ route('service.show', $slug) }}">{{ $s['title'] }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6>Contact Us</h6>
                <ul class="footer-contact">
                    <li><i class="fa-solid fa-location-dot"></i><span>{{ config('site.address') }}</span></li>
                    <li><i class="fa-solid fa-phone"></i><span><a href="tel:+91{{ config('site.phone') }}">{{ config('site.phone_display') }}</a><br><a href="tel:+91{{ config('site.phone_alt') }}">{{ config('site.phone_alt_display') }}</a></span></li>
                    <li><i class="fa-regular fa-envelope"></i><span><a href="mailto:{{ config('site.email') }}" class="text-break">{{ config('site.email') }}</a></span></li>
                    <li><i class="fa-regular fa-clock"></i><span>{{ config('site.hours') }}</span></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} {{ config('site.name') }}. All rights reserved.</span>
            <span>Designed &amp; Developed by Macnus</span>
        </div>
    </div>
</footer>

{{-- Floating buttons --}}
<div class="float-actions">
    <a href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noopener" class="fa-wa" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
    <a href="tel:+91{{ config('site.phone') }}" class="fa-call" aria-label="Call"><i class="fa-solid fa-phone"></i></a>
</div>
<button class="back-top" id="backTop" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/site.js') }}?v=1.0"></script>
@stack('scripts')
</body>
</html>
