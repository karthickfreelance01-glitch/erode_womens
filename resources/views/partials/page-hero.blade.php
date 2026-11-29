<section class="page-hero" style="background-image:linear-gradient(rgba(25,52,22,.78),rgba(25,52,22,.78)),url('{{ \App\Support\Img::url($image ?? 'gallery/ewhlf-14.jpg') }}')">
    <div class="container">
        @isset($tamil)<p class="tamil-line">{{ $tamil }}</p>@endisset
        <h1>{{ $title }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                @isset($parent)<li class="breadcrumb-item"><a href="{{ $parent['url'] }}">{{ $parent['label'] }}</a></li>@endisset
                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>
    </div>
</section>
