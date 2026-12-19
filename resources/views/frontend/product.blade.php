@extends('layouts.frontend')

@section('meta_title', $product->name . ' | Healthy Meal')
@section('meta_description', $product->short_description ?? \Illuminate\Support\Str::limit(strip_tags($product->description), 150))
@section('meta_image', $product->primary_image_url)

@section('content')
@php
    $images = $product->all_image_urls;
    $mainImage = $images[0];
    $finalPrice = $product->sale_price ?? $product->price;
@endphp

<div class="container py-2" style="max-width: 1200px;">
    <nav class="mb-3">
        <ol class="breadcrumb small mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-success">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop', ['cat' => $product->category->slug ?? '']) }}" class="text-success">{{ $product->category->name ?? 'Menu' }}</a></li>
            <li class="breadcrumb-item active text-dark">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="bg-white rounded-4 p-3 p-md-4 shadow-sm border border-success-subtle mb-4">
        <div class="row g-4 align-items-center">
            <!-- Image -->
            <div class="col-lg-6">
                <div class="position-relative rounded-4 overflow-hidden bg-light" style="aspect-ratio: 4/3;">
                    <img src="{{ $mainImage }}" alt="{{ $product->name }}" id="hm-detail-img" class="w-100 h-100 object-fit-cover">
                    <span class="position-absolute top-0 start-0 m-3 badge {{ $product->is_veg ? 'bg-success' : 'bg-danger' }} rounded-pill px-3 py-2">
                        {{ $product->is_veg ? 'Pure Veg' : 'High-Protein Non-Veg / Egg' }}
                    </span>
                    @if($product->discount_percent > 0)
                        <span class="position-absolute top-0 end-0 m-3 badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold">
                            {{ $product->discount_percent }}% OFF
                        </span>
                    @endif
                </div>
                @if(count($images) > 1)
                    <div class="d-flex gap-2 mt-3">
                        @foreach($images as $img)
                            <img src="{{ $img }}" alt="{{ $product->name }}" onclick="document.getElementById('hm-detail-img').src='{{ $img }}'" class="rounded-3 border cursor-pointer" style="width:72px;height:56px;object-fit:cover;cursor:pointer;">
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Details -->
            <div class="col-lg-6">
                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 mb-2 fw-semibold">
                    {{ $product->category->name ?? 'Healthy Meal' }}
                </span>
                <h1 class="h2 fw-bold text-dark mb-2">{{ $product->name }}</h1>

                <div class="d-flex align-items-baseline gap-2 mb-3">
                    <span class="fs-2 fw-bold text-success">₹{{ number_format($finalPrice, 0) }}</span>
                    @if($product->sale_price)
                        <strike class="text-muted fs-5">₹{{ number_format($product->price, 0) }}</strike>
                    @endif
                </div>

                <!-- Macro Breakdown Box -->
                <div class="rounded-4 p-3 mb-3" style="background: #e8f8ee; border: 1px solid #bbf7d0;">
                    <div class="small fw-bold text-success text-uppercase mb-2"><i class="bi bi-lightning-charge-fill me-1"></i>Nutrition Per Serving</div>
                    <div class="row text-center g-2">
                        <div class="col">
                            <div class="bg-white rounded-3 py-2 px-1">
                                <small class="text-muted d-block" style="font-size:0.7rem;">KCAL</small>
                                <strong class="text-dark">{{ $product->calories ?? 250 }}</strong>
                            </div>
                        </div>
                        <div class="col">
                            <div class="bg-white rounded-3 py-2 px-1">
                                <small class="text-muted d-block" style="font-size:0.7rem;">PROTEIN</small>
                                <strong class="text-success">{{ $product->protein ?? '20g' }}</strong>
                            </div>
                        </div>
                        <div class="col">
                            <div class="bg-white rounded-3 py-2 px-1">
                                <small class="text-muted d-block" style="font-size:0.7rem;">CARBS</small>
                                <strong class="text-dark">{{ $product->carbs ?? '25g' }}</strong>
                            </div>
                        </div>
                        <div class="col">
                            <div class="bg-white rounded-3 py-2 px-1">
                                <small class="text-muted d-block" style="font-size:0.7rem;">FAT</small>
                                <strong class="text-dark">{{ $product->fat ?? '8g' }}</strong>
                            </div>
                        </div>
                        <div class="col">
                            <div class="bg-white rounded-3 py-2 px-1">
                                <small class="text-muted d-block" style="font-size:0.7rem;">FIBER</small>
                                <strong class="text-dark">{{ $product->fiber ?? '4g' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <p class="text-secondary mb-4" style="line-height: 1.6;">
                    {{ $product->description ?? $product->short_description }}
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                    <div class="input-group" style="width: 130px;">
                        <button class="btn btn-outline-success" type="button" onclick="let i=document.getElementById('hm-qty'); if(i.value>1) i.value--;">-</button>
                        <input type="number" id="hm-qty" class="form-control text-center fw-bold" value="1" min="1" max="{{ max(1, $product->quantity) }}">
                        <button class="btn btn-outline-success" type="button" onclick="let i=document.getElementById('hm-qty'); i.value++;">+</button>
                    </div>

                    <button type="button" class="btn btn-success rounded-pill px-4 py-2 fw-bold flex-grow-1" onclick="hmDetailAdd({{ $product->id }}, false)">
                        <i class="bi bi-cart-plus me-1"></i> Add to Cart
                    </button>

                    <button type="button" class="btn btn-dark rounded-pill px-4 py-2 fw-bold" onclick="hmDetailAdd({{ $product->id }}, true)">
                        Order Now
                    </button>

                    <button type="button" class="btn rounded-pill px-4 py-2 fw-bold text-white d-inline-flex align-items-center gap-2" style="background:#25D366;" onclick="hmOrderWhatsApp('{{ addslashes($product->name) }}', {{ $finalPrice }})">
                        <i class="bi bi-whatsapp"></i> Order on WhatsApp
                    </button>
                </div>

                <div class="d-flex flex-wrap gap-3 small text-muted pt-2 border-top">
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i>Prepared Fresh to Order</span>
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i>Hygienic Eco-Packaging</span>
                    <span><i class="bi bi-check-circle-fill text-success me-1"></i>Zero Preservatives</span>
                </div>
            </div>
        </div>
    </div>

    @if($relatedProducts->count() > 0)
        <section class="mt-4">
            <h4 class="fw-bold mb-3">More Gym Meals You May Like</h4>
            <div class="row g-3">
                @foreach($relatedProducts as $rel)
                    <div class="col-6 col-md-3">
                        <a href="{{ route('product.show', $rel->slug) }}" class="card h-100 border-success-subtle rounded-4 overflow-hidden text-decoration-none shadow-sm">
                            <img src="{{ $rel->primary_image_url }}" alt="{{ $rel->name }}" class="card-img-top" style="aspect-ratio:4/3;object-fit:cover;">
                            <div class="card-body p-2">
                                <div class="fw-bold text-dark small text-truncate">{{ $rel->name }}</div>
                                <div class="text-muted" style="font-size:0.72rem;">{{ $rel->calories ?? 250 }} kcal &bull; {{ $rel->protein ?? '20g' }}</div>
                                <div class="fw-bold text-success mt-1">₹{{ number_format($rel->sale_price ?? $rel->price, 0) }}</div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>

@push('scripts')
<script>
async function hmDetailAdd(productId, isBuyNow) {
    const qty = parseInt(document.getElementById('hm-qty').value) || 1;
    const res = await fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ product_id: productId, quantity: qty, is_buy_now: isBuyNow })
    });
    const data = await res.json();
    if (data.success) {
        if (isBuyNow && data.redirect_url) {
            window.location.href = data.redirect_url;
            return;
        }
        document.querySelectorAll('[data-cart-badge]').forEach(b => {
            b.textContent = data.cart_count;
            b.style.display = data.cart_count > 0 ? 'flex' : 'none';
        });
        alert('Added to your Healthy Meal cart!');
    } else {
        alert(data.message || 'Could not add meal.');
    }
}

function hmOrderWhatsApp(mealName, unitPrice) {
    const qty = parseInt(document.getElementById('hm-qty').value) || 1;
    const total = Math.round(unitPrice * qty);
    const msg = `Hi Healthy Meal! I want to order:\n* ${mealName} x ${qty} = ₹${total}`;
    window.open(`https://wa.me/{{ \App\Models\Setting::whatsappNumber() }}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener,noreferrer');
}
</script>
@endpush
@endsection
