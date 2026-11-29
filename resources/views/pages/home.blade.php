@extends('layouts.app')
@php use App\Support\Img; @endphp

@section('content')

{{-- Hero slider --}}
<section class="hero-slider" id="heroSlider">
    @php
        $slides = [
            [
                'img'   => 'gallery/ewhlf-14.jpg',
                'tamil' => 'மகளிர்க்கான பிரத்யோக மறுவாழ்வு மையம்',
                'title' => "Erode Women's Health Life Foundation",
                'text'  => 'De-addiction, rehabilitation and psychiatric care – exclusively for women, in a safe and private setting.',
            ],
            [
                'img'   => 'gallery/ewhlf-09.jpg',
                'tamil' => 'போதையிலிருந்து விடுதலை – புதிய வாழ்க்கையின் தொடக்கம்',
                'title' => 'Freedom from Addiction Begins Here',
                'text'  => 'Medically supervised recovery from alcohol, tobacco, drugs and prescription-pill dependence with 24 × 7 care.',
            ],
            [
                'img'   => 'gallery/ewhlf-05.jpg',
                'tamil' => 'மனநலம் காப்போம், குடும்பம் காப்போம்',
                'title' => 'Compassionate Psychiatric Care',
                'text'  => 'Support for depression, anxiety and stress through assessment, counselling and family guidance.',
            ],
        ];
    @endphp
    @foreach($slides as $i => $s)
        <div class="hero-slide {{ $i === 0 ? 'active' : '' }}" style="background-image:url('{{ Img::url($s['img']) }}')">
            <div class="hero-overlay"></div>
            <div class="container hero-content">
                <span class="hero-badge"><i class="fa-solid fa-venus me-1"></i> Women Only Centre</span>
                <p class="tamil-line">{{ $s['tamil'] }}</p>
                @if($i === 0)
                    <h1>{{ $s['title'] }}</h1>
                @else
                    <h2 class="h1">{{ $s['title'] }}</h2>
                @endif
                <p class="lead">{{ $s['text'] }}</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('contact') }}#enquiry" class="btn btn-accent btn-lg">Book Appointment</a>
                    <a href="tel:+91{{ config('site.phone') }}" class="btn btn-outline-light btn-lg"><i class="fa-solid fa-phone me-2"></i>{{ config('site.phone_display') }}</a>
                </div>
            </div>
        </div>
    @endforeach
    <button class="hero-nav prev" aria-label="Previous slide"><i class="fa-solid fa-chevron-left"></i></button>
    <button class="hero-nav next" aria-label="Next slide"><i class="fa-solid fa-chevron-right"></i></button>
    <div class="hero-dots">
        @foreach($slides as $i => $s)<button class="{{ $i === 0 ? 'active' : '' }}" data-slide="{{ $i }}" aria-label="Slide {{ $i + 1 }}"></button>@endforeach
    </div>
</section>

{{-- Highlights strip --}}
<section class="highlight-strip">
    <div class="container">
        <div class="row g-0">
            <div class="col-6 col-lg-3"><div class="hl"><i class="fa-solid fa-calendar-check"></i><strong>{{ config('site.established') }}</strong><span>Established</span></div></div>
            <div class="col-6 col-lg-3"><div class="hl"><i class="fa-solid fa-clock"></i><strong>24 × 7</strong><span>Care &amp; Monitoring</span></div></div>
            <div class="col-6 col-lg-3"><div class="hl"><i class="fa-solid fa-certificate"></i><strong>No. 583</strong><span>Govt. TN SMHA Licence</span></div></div>
            <div class="col-6 col-lg-3"><div class="hl"><i class="fa-solid fa-venus"></i><strong>100%</strong><span>Women Only &amp; Confidential</span></div></div>
        </div>
    </div>
</section>

{{-- About --}}
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-media">
                    <img src="{{ Img::url('gallery/ewhlf-04.jpg') }}" alt="Patient room at Erode Women's Health Life Foundation" class="img-main" loading="lazy">
                    <img src="{{ Img::url('gallery/ewhlf-01.jpg') }}" alt="Government licence – Licence No. 583" class="img-sub" loading="lazy">
                    <div class="exp-badge"><strong>{{ date('Y') - config('site.established') }}+</strong><span>Years of Care</span></div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="eyebrow">About Us</span>
                <h2 class="section-title">Best Women's De-Addiction &amp; Rehabilitation Centre in Erode</h2>
                <p>Erode Women's Health Life Foundation is a dedicated <strong>de-addiction cum rehabilitation and psychiatric care centre exclusively for women</strong>, located in Veerappanchatram, Erode. We understand that women often hesitate to seek help because of stigma and fear – so we have created a private, respectful and secure place where they can heal.</p>
                <p>Our programme combines medical supervision, psychiatric care, counselling, yoga and family support, with a personalised care plan and relapse-prevention guidance for every woman.</p>
                <div class="row g-3 my-3">
                    <div class="col-sm-6"><div class="vm-box"><i class="fa-solid fa-eye"></i><h5>Our Vision</h5><p>A society where every woman can live free from addiction and mental distress, with dignity and hope.</p></div></div>
                    <div class="col-sm-6"><div class="vm-box"><i class="fa-solid fa-bullseye"></i><h5>Our Mission</h5><p>To provide compassionate, evidence-based and confidential care that restores women to healthy lives and families.</p></div></div>
                </div>
                <a href="{{ route('about') }}" class="btn btn-primary-c">Read More <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- Services --}}
<section class="section bg-cream">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow">What We Offer</span>
            <h2 class="section-title">Our Services</h2>
            <p class="section-sub">Complete care for women – from detox to long-term recovery.</p>
        </div>
        <div class="row g-4">
            @foreach(config('site.services') as $slug => $s)
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('service.show', $slug) }}" class="service-card">
                        <div class="sc-img" style="background-image:url('{{ Img::url($s['image']) }}')"></div>
                        <div class="sc-body">
                            <div class="sc-icon"><i class="fa-solid {{ $s['icon'] }}"></i></div>
                            <p class="tamil-small">{{ $s['tamil'] }}</p>
                            <h3>{{ $s['title'] }}</h3>
                            <p>{{ $s['short'] }}</p>
                            <span class="sc-more">Learn more <i class="fa-solid fa-arrow-right"></i></span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Tamil awareness --}}
<section class="section awareness">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-7">
                <span class="eyebrow">விழிப்புணர்வு</span>
                <h2 class="section-title tamil-title">பெண்களும் போதைப் பழக்கமும் – மறைந்திருக்கும் ஒரு நோய்</h2>
                <ul class="check-list">
                    <li>போதைப் பழக்கம் ஒரு நோய்; அது ஒரு பலவீனம் அல்ல.</li>
                    <li>மது, புகையிலை, தூக்க மாத்திரைகள் போன்றவற்றுக்கு அடிமையாகும் பெண்கள் அவமானத்தால் உதவி கேட்கத் தயங்குகிறார்கள்.</li>
                    <li>மன அழுத்தம், மனச்சோர்வு, பதற்றம் ஆகியவை போதைப் பழக்கத்துடன் இணைந்து வரலாம்.</li>
                    <li>சரியான சிகிச்சையும் குடும்பத்தின் அன்பான ஆதரவும் இருந்தால் முழுமையாக மீண்டு வர முடியும்.</li>
                </ul>
                <h4 class="tamil-sub">எங்கள் மையத்தின் சிறப்புகள்</h4>
                <div class="row g-2">
                    <div class="col-sm-6"><div class="pill"><i class="fa-solid fa-venus"></i> பெண்களுக்கு மட்டும் தனி வசதி</div></div>
                    <div class="col-sm-6"><div class="pill"><i class="fa-solid fa-clock"></i> 24 மணி நேர கண்காணிப்பு</div></div>
                    <div class="col-sm-6"><div class="pill"><i class="fa-solid fa-bowl-food"></i> சத்தான உணவு</div></div>
                    <div class="col-sm-6"><div class="pill"><i class="fa-solid fa-bed"></i> தனித்தனி படுக்கைகள்</div></div>
                    <div class="col-sm-6"><div class="pill"><i class="fa-solid fa-spa"></i> யோகா &amp; தியானம்</div></div>
                    <div class="col-sm-6"><div class="pill"><i class="fa-solid fa-user-shield"></i> முழு ரகசியம் பாதுகாப்பு</div></div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="call-card">
                    <img src="{{ asset('images/logo.png') }}" alt="logo" width="90" height="90">
                    <h4>உதவிக்கு அழைக்கவும்</h4>
                    <p>தொடர்புக்கு</p>
                    <a href="tel:+91{{ config('site.phone') }}" class="call-number">{{ config('site.phone_display') }}</a>
                    <a href="tel:+91{{ config('site.phone_alt') }}" class="call-number small">{{ config('site.phone_alt_display') }}</a>
                    <p class="mt-3 mb-0 small">{{ config('site.address_short') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Why choose us --}}
<section class="section why-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow light">Why Choose Us</span>
            <h2 class="section-title text-white">A Safe Place for Women to Heal</h2>
        </div>
        <div class="row g-4">
            @foreach(config('site.why_choose') as $w)
                <div class="col-sm-6 col-lg-3">
                    <div class="why-card">
                        <i class="fa-solid {{ $w['icon'] }}"></i>
                        <h5>{{ $w['title'] }}</h5>
                        <p>{{ $w['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Recovery process --}}
<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow">How It Works</span>
            <h2 class="section-title">Your Path to Recovery</h2>
        </div>
        <div class="row g-4 process">
            @foreach([
                ['fa-phone-volume', 'Reach Out', 'Call or send an enquiry – every conversation is confidential.'],
                ['fa-stethoscope', 'Assessment', 'Medical and psychiatric assessment to understand her needs.'],
                ['fa-house-medical', 'Treatment', 'Detox, therapy, counselling, yoga and a structured daily routine.'],
                ['fa-seedling', 'Recovery & Follow-up', 'Relapse-prevention plan, family counselling and after-care support.'],
            ] as $n => $p)
                <div class="col-sm-6 col-lg-3">
                    <div class="step">
                        <span class="step-no">0{{ $n + 1 }}</span>
                        <i class="fa-solid {{ $p[0] }}"></i>
                        <h5>{{ $p[1] }}</h5>
                        <p>{{ $p[2] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Facilities --}}
<section class="section bg-cream">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
            <div>
                <span class="eyebrow">Our Facility</span>
                <h2 class="section-title mb-0">Clean, Safe &amp; Peaceful Rooms</h2>
            </div>
            <a href="{{ route('gallery') }}" class="btn btn-outline-c">View Full Gallery</a>
        </div>
        <div class="facility-grid">
            @foreach(array_slice(config('site.gallery'), 1, 8) as $g)
                <a href="{{ Img::url('gallery/' . $g['file']) }}" class="facility-item lightbox" data-caption="{{ $g['caption'] }}">
                    <img src="{{ Img::url('gallery/' . $g['file']) }}" alt="{{ $g['caption'] }}" loading="lazy">
                    <span><i class="fa-solid fa-magnifying-glass-plus"></i></span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Enquiry + contact --}}
<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5">
                <span class="eyebrow">Get in Touch</span>
                <h2 class="section-title">Take the First Step Today</h2>
                <p>Seeking help is an act of courage. Whether the enquiry is for yourself or a woman in your family, our team will guide you with care and complete confidentiality.</p>
                <ul class="contact-list">
                    <li><i class="fa-solid fa-location-dot"></i><div><strong>Address</strong><span>{{ config('site.address') }}</span></div></li>
                    <li><i class="fa-solid fa-phone"></i><div><strong>Phone</strong><span><a href="tel:+91{{ config('site.phone') }}">{{ config('site.phone_display') }}</a> / <a href="tel:+91{{ config('site.phone_alt') }}">{{ config('site.phone_alt_display') }}</a></span></div></li>
                    <li><i class="fa-regular fa-envelope"></i><div><strong>Email</strong><span><a href="mailto:{{ config('site.email') }}" class="text-break">{{ config('site.email') }}</a></span></div></li>
                </ul>
            </div>
            <div class="col-lg-7">
                @include('partials.enquiry-form', ['source' => 'home'])
            </div>
        </div>
    </div>
</section>

@endsection
