@extends('admin.layout')
@section('title', 'Enquiry #' . $enquiry->id)

@section('content')
@php
    $digits = preg_replace('/\D/', '', $enquiry->phone);
    $wa = strlen($digits) === 10 ? '91' . $digits : $digits;
@endphp
<a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-light mb-3"><i class="fa-solid fa-arrow-left me-1"></i> Back to Enquiries</a>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="adm-card">
            <div class="adm-card-head">
                <h2>{{ $enquiry->name }}</h2>
                <span class="badge {{ $enquiry->status_badge }}">{{ \App\Models\Enquiry::STATUSES[$enquiry->status] ?? $enquiry->status }}</span>
            </div>
            <div class="p-3">
                <dl class="row detail-list mb-0">
                    <dt class="col-sm-4">Phone</dt><dd class="col-sm-8"><a href="tel:{{ $enquiry->phone }}">{{ $enquiry->phone }}</a></dd>
                    <dt class="col-sm-4">Email</dt><dd class="col-sm-8">@if($enquiry->email)<a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a>@else <span class="text-muted">—</span> @endif</dd>
                    <dt class="col-sm-4">Service</dt><dd class="col-sm-8">{{ $enquiry->service ?: 'General Enquiry' }}</dd>
                    <dt class="col-sm-4">Enquiry For</dt><dd class="col-sm-8">{{ $enquiry->relationship ?: '—' }}</dd>
                    <dt class="col-sm-4">Submitted From</dt><dd class="col-sm-8 text-capitalize">{{ $enquiry->source }} page</dd>
                    <dt class="col-sm-4">Received</dt><dd class="col-sm-8">{{ $enquiry->created_at->format('d M Y, h:i A') }} <small class="text-muted">({{ $enquiry->created_at->diffForHumans() }})</small></dd>
                    <dt class="col-sm-4">IP Address</dt><dd class="col-sm-8">{{ $enquiry->ip_address ?: '—' }}</dd>
                    <dt class="col-sm-4">Message</dt><dd class="col-sm-8"><div class="msg-box">{!! nl2br(e($enquiry->message ?: 'No message')) !!}</div></dd>
                </dl>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="tel:{{ $enquiry->phone }}" class="btn btn-adm"><i class="fa-solid fa-phone me-1"></i> Call</a>
                    <a href="https://wa.me/{{ $wa }}" target="_blank" class="btn btn-success"><i class="fa-brands fa-whatsapp me-1"></i> WhatsApp</a>
                    @if($enquiry->email)<a href="mailto:{{ $enquiry->email }}" class="btn btn-outline-secondary"><i class="fa-regular fa-envelope me-1"></i> Email</a>@endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="adm-card mb-3">
            <div class="adm-card-head"><h2>Update Status</h2></div>
            <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="p-3">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach(\App\Models\Enquiry::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($enquiry->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Internal Note</label>
                    <textarea name="admin_note" rows="5" class="form-control" placeholder="Follow-up details, call notes… (not visible to visitors)">{{ old('admin_note', $enquiry->admin_note) }}</textarea>
                </div>
                <button class="btn btn-adm w-100"><i class="fa-solid fa-floppy-disk me-1"></i> Save</button>
            </form>
        </div>

        <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" data-confirm="Delete this enquiry permanently?">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger w-100"><i class="fa-regular fa-trash-can me-1"></i> Delete Enquiry</button>
        </form>
    </div>
</div>
@endsection
