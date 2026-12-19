@extends('layouts.frontend')

@section('meta_title', 'Full Menu - Healthy Meal')
@section('meta_description', 'Browse all fresh, macro-counted gym meals, protein salads, omelettes, fruit bowls, and whey shakes at Healthy Meal.')

@section('content')
<style>
    .hm-shop-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s, box-shadow 0.2s;
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .hm-shop-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(22, 163, 74, 0.1);
        border-color: #bbf7d0;
    }
    .hm-shop-img {
        position: relative;
        aspect-ratio: 16 / 10;
        overflow: hidden;
        background: #f1f5f9;
        display: block;
    }
    .hm-shop-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .hm-food-mark {
        width: 16px;
        height: 16px;
        border-radius: 4px;
        background: rgba(255, 255, 255, 0.94);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid #16a34a;
    }
    .hm-food-mark span {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #16a34a;
    }
    .hm-food-mark.nonveg { border-color: #dc2626; }
    .hm-food-mark.nonveg span { background: #dc2626; }
    .hm-macro-bar {
        background: #e8f8ee;
        border: 1px solid #d1fae5;
        border-radius: 10px;
        padding: 6px 8px;
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 4px;
        text-align: center;
    }
    .hm-macro-bar small {
        display: block;
        font-size: 0.62rem;
        font-weight: 600;
        color: #15803d;
        text-transform: uppercase;
    }
    .hm-macro-bar strong {
        display: block;
        font-size: 0.76rem;
        font-weight: 800;
        color: #0f172a;
    }
    .hm-shop-cat-pills {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 6px;
        scrollbar-width: none;
    }
    .hm-shop-cat-pills::-webkit-scrollbar { display: none; }
    .hm-shop-cat-pill {
        white-space: nowrap;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        border: 1px solid #ccebd7;
        background: #ffffff;
        color: #1e293b;
        text-decoration: none;
    }
    .hm-shop-cat-pill.active {
        background: #16a34a;
        border-color: #16a34a;
        color: #ffffff;
    }
    @media (max-width: 575px) {
        .hm-shop-card { border-radius: 13px; }
        .hm-shop-card .p-3 { padding: 9px !important; gap: 6px !important; }
        .hm-shop-card .fs-6 { font-size: 0.86rem !important; }
        .hm-shop-card .fs-5 { font-size: 0.94rem !important; }
        .hm-macro-bar { padding: 4px 2px; gap: 1px; border-radius: 8px; }
        .hm-macro-bar small { font-size: 0.5rem; }
        .hm-macro-bar strong { font-size: 0.63rem; }
    }
</style>

<div class="container py-2" style="max-width: 1320px;">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1" style="color: #0f172a;">Fresh Gym Menu</h1>
            <p class="text-muted small mb-0">Macro-counted meals prepared fresh daily for your fitness goals.</p>
        </div>

        <form action="{{ route('shop') }}" method="GET" class="d-flex align-items-center gap-2 flex-wrap w-100 w-lg-auto" style="max-width: 520px;">
            @foreach((array) request('categories', []) as $cid)
                <input type="hidden" name="categories[]" value="{{ $cid }}">
            @endforeach
            @if(request('cat'))
                <input type="hidden" name="cat" value="{{ request('cat') }}">
            @endif
            @if(request('veg'))
                <input type="hidden" name="veg" value="1">
            @endif
            <div class="input-group flex-grow-1">
                <input type="search" name="search" class="form-control rounded-start-pill border-success-subtle" placeholder="Search meals..." value="{{ request('search') }}">
                <button class="btn btn-success rounded-end-pill px-3" type="submit"><i class="bi bi-search"></i></button>
            </div>
            <div class="d-flex align-items-center gap-2 w-100 w-sm-auto justify-content-between">
                <select name="sort_by" class="form-select rounded-pill border-success-subtle flex-grow-1" style="width: auto;" onchange="this.form.submit()">
                    <option value="latest" {{ request('sort_by') == 'latest' ? 'selected' : '' }}>Newest</option>
                    <option value="price_low" {{ request('sort_by') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort_by') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                </select>
                <button class="btn btn-outline-success rounded-pill px-3 fw-semibold d-lg-none d-inline-flex align-items-center gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#hmShopFilters" aria-expanded="false" aria-controls="hmShopFilters">
                    <i class="bi bi-sliders"></i> Filters
                </button>
            </div>
        </form>
    </div>

    <!-- Mobile Quick Category Pills -->
    <div class="hm-shop-cat-pills d-lg-none mb-3">
        <a href="{{ route('shop') }}" class="hm-shop-cat-pill {{ empty($selectedCategories) && !request('cat') ? 'active' : '' }}">All</a>
        @foreach($categories as $category)
            <a href="{{ route('shop', ['cat' => $category->slug]) }}" class="hm-shop-cat-pill {{ request('cat') == $category->slug || in_array($category->id, $selectedCategories ?? []) ? 'active' : '' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="row g-4">
        <!-- Sidebar Filters (Collapsible on Mobile, Always Open on Desktop) -->
        <aside class="col-lg-3 collapse d-lg-block" id="hmShopFilters">
            <form action="{{ route('shop') }}" method="GET" class="bg-white rounded-4 p-3 border border-success-subtle shadow-sm">
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                @if(request('sort_by'))
                    <input type="hidden" name="sort_by" value="{{ request('sort_by') }}">
                @endif

                <div class="mb-3 pb-3 border-bottom">
                    <h6 class="fw-bold mb-2">Dietary Preference</h6>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="vegOnlySwitch" name="veg" value="1" {{ request('veg') ? 'checked' : '' }} onchange="this.form.submit()">
                        <label class="form-check-label fw-semibold text-success" for="vegOnlySwitch">Pure Veg Only</label>
                    </div>
                </div>

                <div class="mb-3 pb-3 border-bottom">
                    <h6 class="fw-bold mb-2">Categories</h6>
                    <div class="d-flex flex-column gap-2">
                        @foreach($categories as $category)
                            <label class="d-flex align-items-center gap-2 small cursor-pointer">
                                <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="form-check-input m-0" {{ in_array($category->id, $selectedCategories ?? []) ? 'checked' : '' }}>
                                <span>{{ $category->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold mb-2">Highlights</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('shop', ['highlight' => 'special']) }}" class="badge rounded-pill text-decoration-none {{ request('highlight') == 'special' ? 'bg-success text-white' : 'bg-success-subtle text-success' }} px-3 py-2">Today's Special</a>
                        <a href="{{ route('shop', ['highlight' => 'bestseller']) }}" class="badge rounded-pill text-decoration-none {{ request('highlight') == 'bestseller' ? 'bg-success text-white' : 'bg-success-subtle text-success' }} px-3 py-2">Bestsellers</a>
                        <a href="{{ route('shop', ['highlight' => 'sale']) }}" class="badge rounded-pill text-decoration-none {{ request('highlight') == 'sale' ? 'bg-success text-white' : 'bg-success-subtle text-success' }} px-3 py-2">On Offer</a>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success rounded-pill fw-semibold">Apply Filters</button>
                    <a href="{{ route('shop') }}" class="btn btn-outline-secondary rounded-pill btn-sm">Reset</a>
                </div>
            </form>
        </aside>

        <!-- Meals Grid -->
        <div class="col-lg-9">
            @if($products->isEmpty())
                <div class="bg-white rounded-4 p-5 text-center border border-success-subtle">
                    <i class="bi bi-search fs-1 text-success mb-2 d-block"></i>
                    <h5 class="fw-bold">No meals found</h5>
                    <p class="text-muted small mb-3">Try clearing your filters or searching for another dish.</p>
                    <a href="{{ route('shop') }}" class="btn btn-success rounded-pill px-4">View All Meals</a>
                </div>
            @else
                <div class="row g-3">
                    @foreach($products as $meal)
                        @php $finalPrice = $meal->sale_price ?? $meal->price; @endphp
                        <div class="col-6 col-md-6 col-xl-4">
                            <div class="hm-shop-card">
                                <a href="{{ route('product.show', $meal->slug) }}" class="hm-shop-img">
                                    <img src="{{ $meal->primary_image_url }}" alt="{{ $meal->name }}" loading="lazy">
                                    <span class="hm-food-mark {{ $meal->is_veg ? '' : 'nonveg' }}" style="position:absolute;top:10px;left:10px;">
                                        <span></span>
                                    </span>
                                    @if($meal->discount_percent > 0)
                                        <span class="badge bg-warning text-dark position-absolute" style="top:10px;right:10px;">{{ $meal->discount_percent }}% OFF</span>
                                    @endif
                                </a>
                                <div class="p-3 d-flex flex-column gap-2 flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <a href="{{ route('product.show', $meal->slug) }}" class="fw-bold text-dark text-decoration-none fs-6">{{ $meal->name }}</a>
                                        <span class="badge bg-success-subtle text-success rounded-pill" style="font-size:0.7rem;">{{ $meal->category->name ?? 'Meal' }}</span>
                                    </div>

                                    <div class="hm-macro-bar">
                                        <div><small>Kcal</small><strong>{{ $meal->calories ?? 250 }}</strong></div>
                                        <div><small>Protein</small><strong>{{ $meal->protein ?? '20g' }}</strong></div>
                                        <div><small>Carbs</small><strong>{{ $meal->carbs ?? '25g' }}</strong></div>
                                        <div><small>Fat</small><strong>{{ $meal->fat ?? '8g' }}</strong></div>
                                        <div><small>Fiber</small><strong>{{ $meal->fiber ?? '4g' }}</strong></div>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between mt-auto pt-1 gap-1">
                                        <div class="fw-bold fs-5 text-dark">
                                            ₹{{ number_format($finalPrice, 0) }}
                                            @if($meal->sale_price)
                                                <strike class="text-muted fs-6 fw-normal ms-1">₹{{ number_format($meal->price, 0) }}</strike>
                                            @endif
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <a href="https://wa.me/{{ \App\Models\Setting::whatsappNumber() }}?text={{ urlencode("Hi Healthy Meal! I want to order:\n* {$meal->name} x 1 (₹" . number_format($finalPrice, 0) . ")") }}"
                                               target="_blank" rel="noopener noreferrer"
                                               class="btn rounded-circle p-0 d-inline-flex align-items-center justify-content-center text-white"
                                               style="width:30px;height:30px;background:#25D366;"
                                               title="Order on WhatsApp">
                                                <i class="bi bi-whatsapp"></i>
                                            </a>
                                            <button type="button"
                                                class="btn btn-success rounded-pill px-2 px-sm-3 py-1 fw-semibold btn-sm d-inline-flex align-items-center gap-1"
                                                onclick="hmAddToCart({{ $meal->id }}, '{{ addslashes($meal->name) }}', this)">
                                                <i class="bi bi-plus-lg"></i> Add
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
async function hmAddToCart(productId, name, btn) {
    const orig = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
    try {
        const res = await fetch('{{ route("cart.add") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ product_id: productId, quantity: 1 })
        });
        const data = await res.json();
        if (data.success) {
            document.querySelectorAll('[data-cart-badge]').forEach(b => {
                b.textContent = data.cart_count;
                b.style.display = data.cart_count > 0 ? 'flex' : 'none';
            });
            btn.innerHTML = '<i class="bi bi-check2"></i> Added';
            setTimeout(() => { btn.innerHTML = orig; btn.disabled = false; }, 1200);
        } else {
            alert(data.message || 'Could not add meal');
            btn.innerHTML = orig;
            btn.disabled = false;
        }
    } catch (e) {
        btn.innerHTML = orig;
        btn.disabled = false;
    }
}
</script>
@endpush
@endsection
