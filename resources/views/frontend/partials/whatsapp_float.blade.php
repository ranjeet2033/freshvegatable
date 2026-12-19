@php
    $waNum = \App\Models\Setting::whatsappNumber();
    $waGreet = urlencode("Hi Healthy Meal! I want to order fresh gym meals.");
@endphp

<style>
    .hm-wa-float {
        position: fixed;
        right: 18px;
        bottom: 22px;
        z-index: 1038;
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: #25D366;
        color: #ffffff !important;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        box-shadow: 0 8px 22px rgba(37, 211, 102, 0.4);
        text-decoration: none !important;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hm-wa-float:hover {
        transform: scale(1.08);
        box-shadow: 0 10px 26px rgba(37, 211, 102, 0.52);
        color: #ffffff !important;
    }
    @media (max-width: 991px) {
        .hm-wa-float {
            bottom: 78px;
            right: 14px;
            width: 46px;
            height: 46px;
            font-size: 1.4rem;
        }
    }
</style>

<a
    href="https://wa.me/{{ $waNum }}?text={{ $waGreet }}"
    target="_blank"
    rel="noopener noreferrer"
    class="hm-wa-float"
    title="Order or Chat on WhatsApp"
    aria-label="Chat on WhatsApp"
>
    <i class="bi bi-whatsapp"></i>
</a>
