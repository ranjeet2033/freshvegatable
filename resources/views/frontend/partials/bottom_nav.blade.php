<!-- ===================== MOBILE BOTTOM NAVIGATION ===================== -->
<style>
    .hm-bottom-nav {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        width: 100%;
        background: #ffffff;
        border-top: 1px solid #dcfce7;
        display: flex;
        justify-content: space-around;
        align-items: center;
        padding: 8px 0 calc(8px + env(safe-area-inset-bottom, 0px));
        z-index: 1045;
        box-shadow: 0 -4px 16px rgba(15, 23, 42, 0.06);
    }
    .hm-bottom-nav .hm-bnav-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-family: 'Outfit', sans-serif;
        font-size: 0.7rem;
        font-weight: 600;
        text-decoration: none !important;
        width: 25%;
        gap: 2px;
        position: relative;
        transition: color 0.2s ease;
    }
    .hm-bottom-nav .hm-bnav-item i {
        font-size: 1.25rem;
        line-height: 1.1;
    }
    .hm-bottom-nav .hm-bnav-item.active {
        color: #16a34a;
        font-weight: 700;
    }
    .hm-bnav-badge {
        position: absolute;
        top: -2px;
        right: calc(50% - 18px);
        min-width: 17px;
        height: 17px;
        padding: 0 4px;
        border-radius: 999px;
        background: #16a34a;
        color: #ffffff;
        font-size: 0.62rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1.5px solid #ffffff;
    }
</style>

@php
    $bnavCartCount = session()->has('cart') ? array_sum(array_column(session('cart'), 'quantity')) : 0;
@endphp

<nav class="hm-bottom-nav d-lg-none" aria-label="Mobile Bottom Navigation">
    <a href="{{ route('home') }}" class="hm-bnav-item {{ request()->routeIs('home') ? 'active' : '' }}">
        <i class="bi {{ request()->routeIs('home') ? 'bi-house-fill' : 'bi-house' }}"></i>
        <span>Home</span>
    </a>

    <a href="{{ route('shop') }}" class="hm-bnav-item {{ request()->routeIs('shop') ? 'active' : '' }}">
        <i class="bi {{ request()->routeIs('shop') ? 'bi-grid-fill' : 'bi-grid' }}"></i>
        <span>Menu</span>
    </a>

    <a href="{{ route('cart.index') }}" class="hm-bnav-item {{ request()->routeIs('cart.index') ? 'active' : '' }}">
        <i class="bi {{ request()->routeIs('cart.index') ? 'bi-bag-fill' : 'bi-bag' }}"></i>
        <span>Cart</span>
        <span class="hm-bnav-badge" data-cart-badge style="{{ $bnavCartCount > 0 ? 'display:flex;' : 'display:none;' }}">
            {{ $bnavCartCount }}
        </span>
    </a>

    @auth
        <a href="{{ route('orders.index') }}" class="hm-bnav-item {{ request()->routeIs('orders.*') || request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi {{ request()->routeIs('orders.*') || request()->routeIs('dashboard') ? 'bi-person-fill' : 'bi-person' }}"></i>
            <span>Orders</span>
        </a>
    @else
        <a href="{{ route('login') }}" class="hm-bnav-item {{ request()->routeIs('login') ? 'active' : '' }}">
            <i class="bi bi-person"></i>
            <span>Login</span>
        </a>
    @endauth
</nav>
