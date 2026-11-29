@extends('admin.layout')
@section('title', 'SEO – ' . $page->page_name)

@section('content')
@php
    $urlMap = ['home' => route('home'), 'about' => route('about'), 'services' => route('services'), 'gallery' => route('gallery'), 'contact' => route('contact')];
    $pageUrl = $urlMap[$page->page_key] ?? (str_starts_with($page->page_key, 'service.') ? route('service.show', substr($page->page_key, 8)) : url('/'));
@endphp
<a href="{{ route('admin.seo.index') }}" class="btn btn-sm btn-light mb-3"><i class="fa-solid fa-arrow-left me-1"></i> Back to SEO</a>

<div class="row g-3">
    <div class="col-lg-7">
        <form method="POST" action="{{ route('admin.seo.update', $page) }}" enctype="multipart/form-data" class="adm-card p-3">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label d-flex justify-content-between">Meta Title <small class="text-muted"><span id="tCount">0</span>/65</small></label>
                <input type="text" name="meta_title" id="metaTitle" value="{{ old('meta_title', $page->meta_title) }}" class="form-control" maxlength="255">
                <div class="form-text">Ideal: 50–65 characters. Include “women”, the service and “Erode”.</div>
            </div>
            <div class="mb-3">
                <label class="form-label d-flex justify-content-between">Meta Description <small class="text-muted"><span id="dCount">0</span>/160</small></label>
                <textarea name="meta_description" id="metaDesc" rows="3" class="form-control" maxlength="500">{{ old('meta_description', $page->meta_description) }}</textarea>
                <div class="form-text">Ideal: 120–160 characters.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Meta Keywords</label>
                <textarea name="meta_keywords" rows="2" class="form-control" maxlength="500" placeholder="comma, separated, keywords">{{ old('meta_keywords', $page->meta_keywords) }}</textarea>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-7">
                    <label class="form-label">Canonical URL <small class="text-muted">(optional)</small></label>
                    <input type="url" name="canonical_url" value="{{ old('canonical_url', $page->canonical_url) }}" class="form-control" placeholder="{{ $pageUrl }}">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Robots</label>
                    <select name="robots" class="form-select">
                        @foreach(['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'] as $r)
                            <option value="{{ $r }}" @selected(old('robots', $page->robots) === $r)>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Social Share Image (OG Image)</label>
                @if($page->og_image)
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <img src="{{ \App\Support\Img::url($page->og_image) }}" alt="" style="height:70px;border-radius:8px">
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="remove_og_image" value="1" id="rmOg"><label class="form-check-label" for="rmOg">Remove</label></div>
                    </div>
                @endif
                <input type="file" name="og_image_file" accept="image/jpeg,image/png,image/webp" class="form-control">
                <div class="form-text">1200 × 630 px recommended, max 2 MB. Defaults to the logo.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Schema JSON-LD <small class="text-muted">(advanced, optional)</small></label>
                <textarea name="schema_json" rows="5" class="form-control font-monospace small" placeholder='{"@context":"https://schema.org", ...}'>{{ old('schema_json', $page->schema_json) }}</textarea>
                <div class="form-text">Leave empty to use the default MedicalBusiness schema.</div>
            </div>
            <button class="btn btn-adm"><i class="fa-solid fa-floppy-disk me-1"></i> Save SEO</button>
        </form>
    </div>

    <div class="col-lg-5">
        <div class="adm-card p-3">
            <h2 class="h6 mb-3"><i class="fa-brands fa-google me-1"></i> Google Preview</h2>
            <div class="serp">
                <div class="serp-url">{{ $pageUrl }}</div>
                <div class="serp-title" id="pTitle"></div>
                <div class="serp-desc" id="pDesc"></div>
            </div>
            <a href="{{ $pageUrl }}" target="_blank" class="btn btn-sm btn-light mt-3"><i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Open page</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const t = document.getElementById('metaTitle'), d = document.getElementById('metaDesc');
    const upd = () => {
        document.getElementById('tCount').textContent = t.value.length;
        document.getElementById('dCount').textContent = d.value.length;
        document.getElementById('pTitle').textContent = t.value || @json(config('site.name'));
        document.getElementById('pDesc').textContent = (d.value || @json(config('site.description'))).slice(0, 160);
    };
    t.addEventListener('input', upd); d.addEventListener('input', upd); upd();
</script>
@endpush
