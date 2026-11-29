@extends('admin.layout')
@section('title', 'SEO Settings')

@section('content')
<div class="alert alert-info small">
    <i class="fa-solid fa-circle-info me-1"></i>
    Set the Google title, description, keywords and social share image for each page.
    Sitemap: <a href="{{ route('sitemap') }}" target="_blank">{{ route('sitemap') }}</a>
</div>

<div class="adm-card">
    <div class="table-responsive">
        <table class="table adm-table mb-0">
            <thead><tr><th>Page</th><th>Meta Title</th><th>Description</th><th>Score</th><th>Updated</th><th class="text-end"></th></tr></thead>
            <tbody>
            @foreach($pages as $p)
                @php
                    $tl = mb_strlen((string) $p->meta_title); $dl = mb_strlen((string) $p->meta_description);
                    $score = 0;
                    $score += ($tl >= 30 && $tl <= 65) ? 35 : ($tl ? 15 : 0);
                    $score += ($dl >= 110 && $dl <= 160) ? 35 : ($dl ? 15 : 0);
                    $score += $p->meta_keywords ? 15 : 0;
                    $score += $p->og_image ? 15 : 0;
                    $cls = $score >= 80 ? 'bg-success' : ($score >= 50 ? 'bg-warning text-dark' : 'bg-danger');
                @endphp
                <tr>
                    <td class="fw-semibold">{{ $p->page_name }}<br><small class="text-muted">{{ $p->page_key }}</small></td>
                    <td>{{ \Illuminate\Support\Str::limit($p->meta_title ?: '— not set —', 55) }}<br><small class="text-muted">{{ $tl }} chars</small></td>
                    <td class="small">{{ \Illuminate\Support\Str::limit($p->meta_description ?: '— not set —', 80) }}<br><small class="text-muted">{{ $dl }} chars</small></td>
                    <td><span class="badge {{ $cls }}">{{ $score }}%</span></td>
                    <td class="small text-nowrap">{{ $p->updated_at?->format('d M Y') }}</td>
                    <td class="text-end"><a href="{{ route('admin.seo.edit', $p) }}" class="btn btn-sm btn-adm"><i class="fa-regular fa-pen-to-square me-1"></i>Edit</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
