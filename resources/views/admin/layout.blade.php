@php $unread = \App\Models\Enquiry::unread()->count(); @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') | Admin – {{ config('site.short_name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Mukta+Malar:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}?v=1.0" rel="stylesheet">
    @stack('head')
</head>
<body>
<aside class="adm-sidebar" id="admSidebar">
    <a href="{{ route('admin.dashboard') }}" class="adm-brand">
        <img src="{{ asset('images/logo.png') }}" alt="logo" width="44" height="44">
        <span><strong>EWHLF</strong><small>Admin Panel</small></span>
    </a>
    <nav class="adm-nav">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
        <a href="{{ route('admin.enquiries.index') }}" class="{{ request()->routeIs('admin.enquiries.*') ? 'active' : '' }}">
            <i class="fa-solid fa-envelope-open-text"></i> Enquiries
            @if($unread)<span class="badge rounded-pill bg-warning text-dark ms-auto">{{ $unread }}</span>@endif
        </a>
        <a href="{{ route('admin.seo.index') }}" class="{{ request()->routeIs('admin.seo.*') ? 'active' : '' }}"><i class="fa-solid fa-magnifying-glass-chart"></i> SEO</a>
        <a href="{{ route('admin.profile') }}" class="{{ request()->routeIs('admin.profile') ? 'active' : '' }}"><i class="fa-solid fa-user-gear"></i> Profile &amp; Password</a>
        <div class="adm-nav-sep"></div>
        <a href="{{ route('home') }}" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Website</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf
            <button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
        </form>
    </nav>
</aside>

<div class="adm-main">
    <header class="adm-topbar">
        <button class="btn btn-sm btn-light d-lg-none" id="admToggle" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
        <h1 class="adm-title">@yield('title', 'Dashboard')</h1>
        <div class="ms-auto d-flex align-items-center gap-3">
            <a href="{{ route('admin.enquiries.index', ['status' => 'new']) }}" class="adm-bell" title="New enquiries">
                <i class="fa-regular fa-bell"></i>@if($unread)<span>{{ $unread }}</span>@endif
            </a>
            <div class="adm-user"><i class="fa-solid fa-circle-user"></i> {{ auth()->user()->name }}</div>
        </div>
    </header>

    <div class="adm-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show"><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>
    <footer class="adm-footer">&copy; {{ date('Y') }} {{ config('site.name') }}</footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('admToggle')?.addEventListener('click', () => document.getElementById('admSidebar').classList.toggle('open'));
    document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
</script>
@stack('scripts')
</body>
</html>
