@extends('layouts.app')
@php use App\Support\Img; @endphp

@section('content')
@include('partials.page-hero', [
    'title'  => $service['title'],
    'tamil'  => $service['tamil'],
    'image'  => $service['image'],
    'parent' => ['url' => route('services'), 'label' => 'Services'],
])

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <img src="{{ Img::url($service['image']) }}" alt="{{ $service['title'] }} – Erode Women's Health Life Foundation" class="img-fluid rounded-4 mb-4 w-100 service-hero-img">
                <h2 class="section-title">{{ $service['title'] }} for Women in Erode</h2>
                <p class="lead-p">{{ $service['intro'] }}</p>

                <h4 class="mt-4 mb-3">What the programme includes</h4>
                <ul class="check-list">
                    @foreach($service['points'] as $p)<li>{{ $p }}</li>@endforeach
                </ul>

                <div class="note-box mt-4">
                    <i class="fa-solid fa-user-shield"></i>
                    <div>
                        <h5>Complete privacy for every woman</h5>
                        <p class="mb-0">Our centre is exclusively for women. Admission details, treatment and family discussions are kept strictly confidential.</p>
                    </div>
                </div>

                <div class="mt-5">
                    @include('partials.enquiry-form', ['source' => 'service', 'selected' => $service['title']])
                </div>
            </div>

            <div class="col-lg-4">
                <aside class="sidebar">
                    <div class="side-card">
                        <h5>All Services</h5>
                        <ul class="side-links">
                            @foreach(config('site.services') as $sl => $s)
                                <li><a href="{{ route('service.show', $sl) }}" class="{{ $sl === $slug ? 'active' : '' }}"><i class="fa-solid {{ $s['icon'] }}"></i> {{ $s['title'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="side-card help">
                        <h5>Need Help Now?</h5>
                        <p>Talk to our team – 24 × 7, in Tamil or English.</p>
                        <a href="tel:+91{{ config('site.phone') }}" class="btn btn-light w-100 mb-2"><i class="fa-solid fa-phone me-2"></i>{{ config('site.phone_display') }}</a>
                        <a href="https://wa.me/{{ config('site.whatsapp') }}" target="_blank" rel="noopener" class="btn btn-outline-light w-100"><i class="fa-brands fa-whatsapp me-2"></i>WhatsApp</a>
                    </div>
                    <div class="side-card">
                        <img src="{{ Img::url('gallery/ewhlf-01.jpg') }}" alt="Licence No. 583" class="img-fluid rounded-3 mb-2">
                        <p class="small mb-0 text-center">{{ config('site.licence') }}</p>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>
@endsection
