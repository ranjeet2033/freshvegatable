@php
    $footerCategories = \Illuminate\Support\Facades\Cache::remember('footer_categories', 3600, function () {
        return \App\Models\Category::where('is_active', true)->orderBy('id')->take(6)->get();
    });
    $brandName = \App\Models\Setting::get('site_name', 'Healthy Meal');
    $supportEmail = \App\Models\Setting::get('contact_email', 'support@healthymeal.in');
    $supportPhone = \App\Models\Setting::get('contact_phone', '');
@endphp

<style>
    .hm-footer {
        background-color: #143625;
        color: #dcfce7;
        font-family: 'Outfit', sans-serif;
        padding-top: 3.25rem;
        padding-bottom: 2rem;
        margin-top: 3rem;
    }
    .hm-footer a {
        color: #a7f3d0 !important;
        text-decoration: none !important;
        transition: color 0.2s ease;
    }
    .hm-footer a:hover {
        color: #ffffff !important;
    }
    @media (max-width: 991px) {
        .hm-footer {
            padding-bottom: 6.5rem;
        }
    }
</style>

<footer class="hm-footer">
    <div class="container" style="max-width: 1320px;">
        <div class="row g-4">
            <div class="col-lg-4 mb-2">
                <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 mb-3 text-white" style="font-size: 1.45rem; font-weight: 800;">
                    <span style="width:36px;height:36px;border-radius:10px;background:#16a34a;display:inline-flex;align-items:center;justify-content:center;">
                        <i class="bi bi-heart-pulse-fill text-white fs-5"></i>
                    </span>
                    {{ $brandName }}
                </a>
                <p style="font-size: 0.9rem; color: #a7f3d0; line-height: 1.6; max-width: 340px;">
                    Fresh, macro-counted gym meals prepared daily with lean proteins, crisp veggies, and zero preservatives. Fuel your workout, hit your macros.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <span class="badge rounded-pill" style="background: rgba(255,255,255,0.12); color: #ecfdf5; font-weight: 600; padding: 6px 12px;">
                        <i class="bi bi-shield-check me-1"></i> 100% Fresh Daily
                    </span>
                    <span class="badge rounded-pill" style="background: rgba(255,255,255,0.12); color: #ecfdf5; font-weight: 600; padding: 6px 12px;">
                        <i class="bi bi-lightning-charge me-1"></i> Macro Verified
                    </span>
                </div>
            </div>

            <div class="col-6 col-lg-2 mb-2">
                <h6 class="text-white fw-bold mb-3">Quick Links</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li><a href="{{ route('home') }}">Home Menu</a></li>
                    <li><a href="{{ route('shop') }}">All Meals</a></li>
                    <li><a href="{{ route('about') }}">About Kitchen</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    <li><a href="{{ route('cart.index') }}">Your Cart</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-3 mb-2">
                <h6 class="text-white fw-bold mb-3">Meal Categories</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    @foreach($footerCategories as $fCat)
                        <li><a href="{{ url('/shop?cat=' . $fCat->slug) }}">{{ $fCat->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="col-lg-3 mb-2">
                <h6 class="text-white fw-bold mb-3">Support &amp; Policy</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small mb-3">
                    <li><a href="{{ route('terms') }}">Terms &amp; Conditions</a></li>
                    <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('refund') }}">Refund Policy</a></li>
                    <li><a href="{{ route('shipping') }}">Delivery Policy</a></li>
                </ul>
                <div class="small" style="color: #a7f3d0;">
                    <i class="bi bi-envelope me-1"></i> {{ $supportEmail }}
                </div>
                <div class="small mt-1">
                    <a href="https://wa.me/{{ \App\Models\Setting::whatsappNumber() }}?text={{ urlencode('Hi Healthy Meal! I want to order fresh gym meals.') }}" target="_blank" rel="noopener noreferrer" class="d-inline-flex align-items-center gap-1">
                        <i class="bi bi-whatsapp"></i> Order on WhatsApp
                    </a>
                </div>
                @if(!empty($supportPhone))
                    <div class="small mt-1" style="color: #a7f3d0;">
                        <i class="bi bi-telephone me-1"></i> {{ $supportPhone }}
                    </div>
                @endif
            </div>
        </div>

        <hr style="border-color: rgba(255,255,255,0.12); margin: 1.75rem 0;">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                <p class="mb-0 small" style="color: #a7f3d0;">&copy; {{ date('Y') }} {{ $brandName }}. All Rights Reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <div class="d-inline-flex align-items-center gap-2 bg-white rounded-pill px-3 py-1">
                    <i class="bi bi-credit-card-fill text-dark"></i>
                    <span class="text-dark fw-bold small">UPI</span>
                    <span class="text-success fw-bold small">COD</span>
                    <i class="bi bi-shield-lock-fill text-success"></i>
                </div>
            </div>
        </div>
    </div>
</footer>

@include('frontend.partials.whatsapp_float')
