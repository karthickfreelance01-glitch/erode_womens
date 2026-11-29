@extends('admin.layout')
@section('title', 'Enquiries')

@section('content')
<ul class="nav status-tabs mb-3">
    <li><a href="{{ route('admin.enquiries.index') }}" class="{{ !request('status') ? 'active' : '' }}">All <span>{{ $counts['all'] }}</span></a></li>
    @foreach(\App\Models\Enquiry::STATUSES as $key => $label)
        <li><a href="{{ route('admin.enquiries.index', ['status' => $key]) }}" class="{{ request('status') === $key ? 'active' : '' }}">{{ $label }} <span>{{ $counts[$key] }}</span></a></li>
    @endforeach
</ul>

<div class="adm-card mb-3">
    <form method="GET" class="row g-2 p-3 align-items-end">
        <input type="hidden" name="status" value="{{ request('status') }}">
        <div class="col-md-3">
            <label class="form-label small">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Name, phone, email, message">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Service</label>
            <select name="service" class="form-select form-select-sm">
                <option value="">All services</option>
                @foreach(config('site.services') as $s)
                    <option value="{{ $s['title'] }}" @selected(request('service') === $s['title'])>{{ $s['title'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small">From</label>
            <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label small">To</label>
            <input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button class="btn btn-sm btn-adm flex-fill"><i class="fa-solid fa-filter"></i> Filter</button>
            <a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-light" title="Reset"><i class="fa-solid fa-rotate-left"></i></a>
            <button name="export" value="csv" class="btn btn-sm btn-outline-success" title="Export CSV"><i class="fa-solid fa-file-csv"></i></button>
        </div>
    </form>
</div>

<form method="POST" action="{{ route('admin.enquiries.bulk') }}" id="bulkForm">
    @csrf
    <div class="adm-card">
        <div class="adm-card-head">
            <h2>{{ $enquiries->total() }} enquiries</h2>
            <div class="d-flex gap-2">
                <select name="action" class="form-select form-select-sm" style="width:auto" required>
                    <option value="">Bulk action…</option>
                    <option value="read">Mark as read</option>
                    @foreach(\App\Models\Enquiry::STATUSES as $key => $label)<option value="{{ $key }}">Set status: {{ $label }}</option>@endforeach
                    <option value="delete">Delete</option>
                </select>
                <button class="btn btn-sm btn-adm" onclick="return document.querySelector('#bulkForm [name=action]').value !== 'delete' || confirm('Delete selected enquiries?')">Apply</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table adm-table mb-0">
                <thead>
                <tr>
                    <th style="width:36px"><input type="checkbox" class="form-check-input" id="checkAll"></th>
                    <th>#</th><th>Date</th><th>Name</th><th>Phone</th><th>Service</th><th>For</th><th>Source</th><th>Status</th><th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($enquiries as $e)
                    <tr class="{{ $e->read_at ? '' : 'unread' }}">
                        <td><input type="checkbox" class="form-check-input row-check" name="ids[]" value="{{ $e->id }}"></td>
                        <td>{{ $e->id }}</td>
                        <td class="text-nowrap">{{ $e->created_at->format('d M Y') }}<br><small class="text-muted">{{ $e->created_at->format('h:i A') }}</small></td>
                        <td>
                            <a href="{{ route('admin.enquiries.show', $e) }}" class="fw-semibold">{{ $e->name }}</a>
                            @if($e->message)<br><small class="text-muted">{{ \Illuminate\Support\Str::limit($e->message, 50) }}</small>@endif
                        </td>
                        <td class="text-nowrap"><a href="tel:{{ $e->phone }}">{{ $e->phone }}</a></td>
                        <td>{{ $e->service ?: 'General' }}</td>
                        <td>{{ $e->relationship }}</td>
                        <td><span class="badge bg-light text-dark text-capitalize">{{ $e->source }}</span></td>
                        <td><span class="badge {{ $e->status_badge }}">{{ \App\Models\Enquiry::STATUSES[$e->status] ?? $e->status }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', strlen(preg_replace('/\D/', '', $e->phone)) === 10 ? '91' . $e->phone : $e->phone) }}" target="_blank" class="btn btn-sm btn-light" title="WhatsApp"><i class="fa-brands fa-whatsapp text-success"></i></a>
                            <a href="{{ route('admin.enquiries.show', $e) }}" class="btn btn-sm btn-light" title="View"><i class="fa-regular fa-eye"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center text-muted py-5"><i class="fa-regular fa-folder-open fa-2x mb-2 d-block"></i>No enquiries found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($enquiries->hasPages())
            <div class="p-3">{{ $enquiries->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.getElementById('checkAll')?.addEventListener('change', e => document.querySelectorAll('.row-check').forEach(c => c.checked = e.target.checked));
</script>
@endpush
