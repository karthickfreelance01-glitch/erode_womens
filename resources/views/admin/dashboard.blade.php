@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    @foreach([
        ['Total Enquiries', $stats['total'], 'fa-envelope-open-text', 'c-green', route('admin.enquiries.index')],
        ['New / Pending', $stats['new'], 'fa-bell', 'c-orange', route('admin.enquiries.index', ['status' => 'new'])],
        ['Today', $stats['today'], 'fa-calendar-day', 'c-plum', route('admin.enquiries.index', ['from' => today()->toDateString(), 'to' => today()->toDateString()])],
        ['This Month', $stats['month'], 'fa-calendar', 'c-blue', route('admin.enquiries.index', ['from' => now()->startOfMonth()->toDateString()])],
        ['Admitted', $stats['admitted'], 'fa-user-check', 'c-teal', route('admin.enquiries.index', ['status' => 'admitted'])],
        ['SEO Pages', $stats['seo_pages'], 'fa-magnifying-glass-chart', 'c-maroon', route('admin.seo.index')],
    ] as $c)
        <div class="col-6 col-md-4 col-xl-2">
            <a href="{{ $c[4] }}" class="stat-card {{ $c[3] }}">
                <i class="fa-solid {{ $c[2] }}"></i>
                <strong>{{ $c[1] }}</strong>
                <span>{{ $c[0] }}</span>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="adm-card h-100">
            <div class="adm-card-head"><h2>Enquiries – last 14 days</h2></div>
            <div class="p-3"><canvas id="enqChart" height="110"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="adm-card h-100">
            <div class="adm-card-head"><h2>By Status</h2></div>
            <div class="p-3">
                @php $max = max(1, max($byStatus ?: [0])); @endphp
                @foreach($byStatus as $label => $n)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small fw-semibold"><span>{{ $label }}</span><span>{{ $n }}</span></div>
                        <div class="progress" style="height:8px"><div class="progress-bar bar-{{ \Illuminate\Support\Str::slug($label) }}" style="width:{{ round($n / $max * 100) }}%"></div></div>
                    </div>
                @endforeach
                <hr>
                <h3 class="h6 mb-3">Top Services Requested</h3>
                @forelse($byService as $s)
                    <div class="d-flex justify-content-between small mb-2"><span>{{ $s->service }}</span><span class="badge bg-light text-dark">{{ $s->total }}</span></div>
                @empty
                    <p class="small text-muted mb-0">No data yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="adm-card">
    <div class="adm-card-head">
        <h2>Recent Enquiries</h2>
        <a href="{{ route('admin.enquiries.index') }}" class="btn btn-sm btn-adm">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table adm-table mb-0">
            <thead><tr><th>Date</th><th>Name</th><th>Phone</th><th>Service</th><th>For</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($recent as $e)
                <tr class="{{ $e->read_at ? '' : 'unread' }}">
                    <td class="text-nowrap">{{ $e->created_at->format('d M Y, h:i A') }}</td>
                    <td>{{ $e->name }}</td>
                    <td><a href="tel:{{ $e->phone }}">{{ $e->phone }}</a></td>
                    <td>{{ $e->service ?: 'General' }}</td>
                    <td>{{ $e->relationship }}</td>
                    <td><span class="badge {{ $e->status_badge }}">{{ \App\Models\Enquiry::STATUSES[$e->status] ?? $e->status }}</span></td>
                    <td><a href="{{ route('admin.enquiries.show', $e) }}" class="btn btn-sm btn-light"><i class="fa-regular fa-eye"></i></a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No enquiries yet. They will appear here when visitors submit the website form.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('enqChart'), {
        type: 'bar',
        data: {
            labels: @json(array_column($chart, 'label')),
            datasets: [{
                label: 'Enquiries',
                data: @json(array_column($chart, 'count')),
                backgroundColor: '#2f5d2a',
                hoverBackgroundColor: '#e8612c',
                borderRadius: 6,
                maxBarThickness: 28
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eee' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush
