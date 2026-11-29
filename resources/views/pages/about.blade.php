@extends('layouts.app')
@php use App\Support\Img; @endphp

@section('content')
@include('partials.page-hero', ['title' => 'About Us', 'tamil' => 'எங்களைப் பற்றி', 'image' => 'gallery/ewhlf-08.jpg'])

<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-media">
                    <img src="{{ Img::url('gallery/ewhlf-13.jpg') }}" alt="Ward at Erode Women's Health Life Foundation" class="img-main" loading="lazy">
                    <img src="{{ Img::url('gallery/ewhlf-01.jpg') }}" alt="Government licence No. 583" class="img-sub" loading="lazy">
                    <div class="exp-badge"><strong>{{ config('site.established') }}</strong><span>Established</span></div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="eyebrow">Who We Are</span>
                <h2 class="section-title">A Women-Only Centre for De-Addiction, Rehabilitation &amp; Psychiatric Care</h2>
                <p>Established in {{ config('site.established') }}, <strong>Erode Women's Health Life Foundation</strong> was started with one purpose – to give women struggling with addiction and mental-health problems a place where they feel safe, respected and understood.</p>
                <p>Women face unique challenges in seeking treatment: social stigma, family responsibilities and the fear of being judged. Our women-only residential centre in Veerappanchatram, Erode removes those barriers and offers complete privacy throughout treatment.</p>
                <p>We are licensed by the <strong>Government of Tamil Nadu State Mental Health Authority (Licence No. 583)</strong> and follow a holistic approach that treats the body, mind and family together.</p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-cream">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="vm-box big"><i class="fa-solid fa-eye"></i><h4>Our Vision</h4><p>To create a society where every woman can live free from the clutches of addiction and mental distress – with dignity, health and hope for the future.</p></div>
            </div>
            <div class="col-md-6">
                <div class="vm-box big"><i class="fa-solid fa-bullseye"></i><h4>Our Mission</h4><p>To provide compassionate, evidence-based and confidential treatment, counselling and rehabilitation that helps women return to healthy, productive lives and stronger families.</p></div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow">Our Approach</span>
            <h2 class="section-title">Holistic Care for Body, Mind &amp; Family</h2>
        </div>
        <div class="row g-4">
            @foreach([
                ['fa-user-doctor', 'Medical & Psychiatric Care', 'Supervised detox, psychiatric assessment and medication management where needed.'],
                ['fa-comments', 'Counselling & Therapy', 'Individual, group and family counselling to address the root causes of addiction.'],
                ['fa-spa', 'Wellness & Routine', 'Yoga, meditation, nutritious food and a healthy daily routine to rebuild strength.'],
                ['fa-people-roof', 'Family Involvement', 'Family education and counselling so recovery continues safely at home.'],
                ['fa-seedling', 'Life Skills', 'Motivational sessions and life-skill training to rebuild confidence.'],
                ['fa-hand-holding-heart', 'After-Care', 'Relapse-prevention planning and follow-up support after discharge.'],
            ] as $a)
                <div class="col-md-6 col-lg-4">
                    <div class="feature-box">
                        <i class="fa-solid {{ $a[0] }}"></i>
                        <div><h5>{{ $a[1] }}</h5><p>{{ $a[2] }}</p></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section why-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow light">Why Choose Us</span>
            <h2 class="section-title text-white">What Makes Us Different</h2>
        </div>
        <div class="row g-4">
            @foreach(config('site.why_choose') as $w)
                <div class="col-sm-6 col-lg-3">
                    <div class="why-card"><i class="fa-solid {{ $w['icon'] }}"></i><h5>{{ $w['title'] }}</h5><p>{{ $w['text'] }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
