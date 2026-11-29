@extends('layouts.app')
@php use App\Support\Img; @endphp

@section('content')
@include('partials.page-hero', ['title' => 'Gallery', 'tamil' => 'புகைப்படங்கள்', 'image' => 'gallery/ewhlf-16.jpg'])

<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eyebrow">Our Facility</span>
            <h2 class="section-title">A Clean, Safe &amp; Peaceful Space for Recovery</h2>
            <p class="section-sub">Separate beds, hygienic rooms and a calm environment – exclusively for women.</p>
        </div>
        <div class="gallery-grid">
            @foreach(config('site.gallery') as $g)
                <a href="{{ Img::url('gallery/' . $g['file']) }}" class="gallery-item lightbox" data-caption="{{ $g['caption'] }}">
                    <img src="{{ Img::url('gallery/' . $g['file']) }}" alt="{{ $g['caption'] }} – Erode Women's Health Life Foundation" loading="lazy">
                    <span class="gi-cap">{{ $g['caption'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
