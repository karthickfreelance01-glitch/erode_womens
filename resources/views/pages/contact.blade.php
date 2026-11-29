@extends('layouts.app')

@section('content')
@include('partials.page-hero', ['title' => 'Contact Us', 'tamil' => 'தொடர்புக்கு', 'image' => 'gallery/ewhlf-11.jpg'])

<section class="section">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-3">
                <div class="info-card"><i class="fa-solid fa-phone"></i><h5>Call Us</h5>
                    <a href="tel:+91{{ config('site.phone') }}">{{ config('site.phone_display') }}</a><br>
                    <a href="tel:+91{{ config('site.phone_alt') }}">{{ config('site.phone_alt_display') }}</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="info-card"><i class="fa-brands fa-whatsapp"></i><h5>WhatsApp</h5>
                    <a href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noopener">Chat with us</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="info-card"><i class="fa-regular fa-envelope"></i><h5>Email</h5>
                    <a href="mailto:{{ config('site.email') }}" class="text-break">{{ config('site.email') }}</a>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="info-card"><i class="fa-regular fa-clock"></i><h5>Timings</h5>
                    <span>{{ config('site.hours') }}</span>
                </div>
            </div>
        </div>

        <div class="row g-5">
            <div class="col-lg-7">
                @include('partials.enquiry-form', ['source' => 'contact'])
            </div>
            <div class="col-lg-5">
                <div class="address-card">
                    <h4><i class="fa-solid fa-location-dot me-2"></i>Visit Us</h4>
                    <p>{{ config('site.address') }}</p>
                    <a href="{{ config('site.map_link') }}" target="_blank" rel="noopener" class="btn btn-outline-c btn-sm">Get Directions</a>
                </div>
                <div class="map-wrap mt-4">
                    <iframe src="{{ config('site.map_embed') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map – Erode Women's Health Life Foundation"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
