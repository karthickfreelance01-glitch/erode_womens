{{-- Reusable enquiry form. Pass $source (home/contact/service) and optional $selected service --}}
@php $source = $source ?? 'contact'; $selected = $selected ?? old('service'); @endphp
<div class="enquiry-card" id="enquiry">
    <h3 class="mb-1">Book a Confidential Appointment</h3>
    <p class="text-muted mb-4">Fill in the form and our team will call you back. Your details stay private.</p>

    @if(session('enquiry_success'))
        <div class="alert alert-success d-flex align-items-start gap-2">
            <i class="fa-solid fa-circle-check mt-1"></i><div>{{ session('enquiry_success') }}</div>
        </div>
    @endif

    <form method="POST" action="{{ route('enquiry.store') }}" novalidate>
        @csrf
        <input type="hidden" name="source" value="{{ $source }}">
        <div class="hp-field" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Your Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required maxlength="120">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone Number *</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" required maxlength="20">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Email (optional)</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" maxlength="150">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Enquiry For</label>
                <select name="relationship" class="form-select">
                    @foreach(['Self', 'Mother', 'Sister', 'Wife', 'Daughter', 'Relative / Friend'] as $r)
                        <option value="{{ $r }}" @selected(old('relationship') === $r)>{{ $r }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Service Needed</label>
                <select name="service" class="form-select">
                    <option value="">General Enquiry</option>
                    @foreach(config('site.services') as $s)
                        <option value="{{ $s['title'] }}" @selected($selected === $s['title'])>{{ $s['title'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Message</label>
                <textarea name="message" rows="3" class="form-control @error('message') is-invalid @enderror" maxlength="2000" placeholder="Tell us briefly how we can help">{{ old('message') }}</textarea>
                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary-c w-100 py-3"><i class="fa-regular fa-paper-plane me-2"></i>Send Enquiry</button>
            </div>
        </div>
    </form>
</div>
