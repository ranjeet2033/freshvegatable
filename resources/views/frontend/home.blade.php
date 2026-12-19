<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Healthy Meal - Fresh Gym &amp; Fitness Meals</title>
    <meta name="description" content="Order fresh, macro-counted gym meals, high-protein salads, omelettes, fruit bowls, and whey shakes from Healthy Meal.">
    <link rel="icon" type="image/jpeg" href="{{ asset('favicon.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>

    <style>
        :root {
            --hm-primary: #16a34a;
            --hm-primary-dark: #15803d;
            --hm-deep: #0b2919;
            --hm-mint: #e8f8ee;
            --hm-mint-border: #bbf7d0;
            --hm-bg: #f2f9f4;
            --hm-text: #0f172a;
            --hm-muted: #64748b;
        }
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        html, body { overflow-x: hidden; }
        body {
            background-color: var(--hm-bg);
            font-family: 'Outfit', sans-serif;
            color: var(--hm-text);
            margin: 0;
        }
        .hm-container {
            max-width: 1320px;
            margin: 0 auto;
            padding: 14px 16px 40px;
        }

        /* Hero Banner Carousel (Split Editorial Gym Hero) */
        .hm-hero-wrap {
            border-radius: 22px;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: 0 14px 36px rgba(6, 35, 19, 0.16);
            position: relative;
        }
        .hm-hero-slide {
            position: relative;
            background: radial-gradient(circle at 85% 20%, rgba(34, 197, 94, 0.25) 0%, transparent 45%),
                        linear-gradient(125deg, #062313 0%, #0d3b22 52%, #14532d 100%);
            padding: 28px 34px;
            color: #ffffff;
        }
        .hm-hero-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            align-items: center;
            gap: 28px;
            position: relative;
            z-index: 2;
        }
        .hm-hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(34, 197, 94, 0.18);
            border: 1px solid rgba(134, 239, 172, 0.4);
            color: #86efac;
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 12px;
        }
        .hm-hero-title {
            font-size: clamp(1.4rem, 3.1vw, 2.3rem);
            font-weight: 900;
            line-height: 1.12;
            margin-bottom: 10px;
            letter-spacing: -0.02em;
            color: #ffffff;
        }
        .hm-hero-sub {
            font-size: clamp(0.84rem, 1.3vw, 0.98rem);
            color: #dcfce7;
            margin-bottom: 14px;
            line-height: 1.5;
            max-width: 520px;
        }
        .hm-hero-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }
        .hm-hero-chip {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #ecfdf5;
            font-size: 0.74rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .hm-hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .hm-hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #22c55e;
            color: #052e16;
            font-weight: 800;
            font-size: 0.88rem;
            padding: 10px 22px;
            border-radius: 999px;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(34, 197, 94, 0.35);
            transition: transform 0.2s, background 0.2s;
        }
        .hm-hero-cta:hover {
            background: #4ade80;
            color: #052e16;
            transform: translateY(-1px);
        }
        .hm-hero-cta-sec {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.84rem;
            padding: 9px 18px;
            border-radius: 999px;
            text-decoration: none;
            transition: background 0.2s;
        }
        .hm-hero-cta-sec:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }
        .hm-hero-visual {
            position: relative;
        }
        .hm-hero-card {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            border: 2px solid rgba(134, 239, 172, 0.35);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35);
            aspect-ratio: 16 / 10;
            background: #0f172a;
        }
        .hm-hero-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .hm-hero-float-top {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(255, 255, 255, 0.94);
            color: #15803d;
            font-size: 0.72rem;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 999px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .hm-hero-float-bottom {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: rgba(6, 35, 19, 0.9);
            border: 1px solid rgba(134, 239, 172, 0.4);
            color: #ffffff;
            font-size: 0.74rem;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 10px;
            backdrop-filter: blur(6px);
        }
        .hm-hero-mob-bg {
            display: none;
        }
        @media (max-width: 991px) {
            .hm-hero-wrap { border-radius: 16px; margin-bottom: 14px; }
            .hm-hero-slide {
                padding: 18px 16px 26px;
                min-height: 185px;
                overflow: hidden;
            }
            .hm-hero-mob-bg {
                display: block;
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                opacity: 0.38;
                z-index: 0;
            }
            .hm-hero-mob-overlay {
                position: absolute;
                inset: 0;
                background: linear-gradient(95deg, rgba(6, 35, 19, 0.96) 0%, rgba(6, 35, 19, 0.82) 60%, rgba(6, 35, 19, 0.4) 100%);
                z-index: 1;
            }
            .hm-hero-grid { grid-template-columns: 1fr; gap: 0; }
            .hm-hero-visual { display: none; }
            .hm-hero-pill { font-size: 0.65rem; padding: 3px 9px; margin-bottom: 8px; }
            .hm-hero-title { font-size: 1.25rem; margin-bottom: 6px; }
            .hm-hero-sub { font-size: 0.78rem; margin-bottom: 12px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
            .hm-hero-chips { display: none; }
            .hm-hero-cta { font-size: 0.8rem; padding: 8px 16px; }
            .hm-hero-cta-sec { display: none; }
        }

        /* Sticky Search & Filter Bar */
        .hm-filter-bar {
            background: rgba(242, 249, 244, 0.95);
            backdrop-filter: blur(8px);
            padding: 10px 0 8px;
            margin-bottom: 10px;
        }
        .hm-search-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .hm-search-box {
            flex: 1;
            position: relative;
        }
        .hm-search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 0.95rem;
        }
        .hm-search-input {
            width: 100%;
            background: #ffffff;
            border: 1px solid #ccebd7;
            border-radius: 999px;
            padding: 10px 16px 10px 42px;
            font-size: 0.92rem;
            color: #0f172a;
            outline: none;
            box-shadow: 0 2px 8px rgba(22, 163, 74, 0.04);
        }
        .hm-search-input:focus {
            border-color: var(--hm-primary);
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.12);
        }
        .hm-diet-toggle {
            display: inline-flex;
            background: #ffffff;
            border: 1px solid #ccebd7;
            border-radius: 999px;
            padding: 3px;
            gap: 3px;
            flex-shrink: 0;
        }
        .hm-diet-btn {
            border: none;
            background: transparent;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #475569;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .hm-diet-btn.active {
            background: var(--hm-primary);
            color: #ffffff;
        }
        .hm-veg-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #16a34a;
            display: inline-block;
        }
        .hm-diet-btn.active .hm-veg-dot { background: #ffffff; }

        /* Fitness Goal Filter Pills */
        .hm-goal-strip {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 4px;
            scrollbar-width: none;
        }
        .hm-goal-strip::-webkit-scrollbar { display: none; }
        .hm-goal-pill {
            border: 1px solid #ccebd7;
            background: #ffffff;
            color: #1e293b;
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 0.78rem;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }
        .hm-goal-pill.active {
            background: #0b2919;
            color: #ffffff;
            border-color: #0b2919;
        }

        /* Category Section (Single-Row Horizontal Scroll on All Devices) */
        .hm-cat-section {
            margin-bottom: 24px;
            position: relative;
        }
        .hm-cat-scroll-wrap {
            position: relative;
        }
        .hm-cat-strip {
            display: flex;
            flex-wrap: nowrap;
            gap: 12px;
            overflow-x: auto;
            padding: 4px 2px 10px;
            scrollbar-width: none;
            scroll-snap-type: x proximity;
            scroll-behavior: smooth;
        }
        .hm-cat-strip::-webkit-scrollbar { display: none; }
        .hm-cat-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-width: 112px;
            flex-shrink: 0;
            scroll-snap-align: start;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            padding: 12px 10px 10px;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
            transition: all 0.22s ease;
            text-align: center;
        }
        @media (max-width: 767px) {
            .hm-cat-item {
                min-width: 98px;
                padding: 10px 8px;
                gap: 5px;
            }
        }
        .hm-cat-arrow {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid #ccebd7;
            background: #ffffff;
            color: #15803d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.2s;
        }
        .hm-cat-arrow:hover {
            background: var(--hm-primary);
            color: #ffffff;
            border-color: var(--hm-primary);
        }
        .hm-cat-item:hover {
            transform: translateY(-2px);
            border-color: #86efac;
            box-shadow: 0 8px 18px rgba(22, 163, 74, 0.1);
        }
        .hm-cat-circle {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #f0fdf4;
            border: 2px solid #dcfce7;
            padding: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: all 0.22s ease;
        }
        .hm-cat-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }
        .hm-cat-item.active {
            background: #e8f8ee;
            border-color: var(--hm-primary);
            box-shadow: 0 6px 16px rgba(22, 163, 74, 0.14);
        }
        .hm-cat-item.active .hm-cat-circle {
            border-color: var(--hm-primary);
            background: var(--hm-primary);
            color: #ffffff;
            transform: scale(1.04);
        }
        .hm-cat-label {
            font-size: 0.78rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100%;
        }
        .hm-cat-item.active .hm-cat-label {
            color: var(--hm-primary-dark);
        }
        .hm-cat-count {
            font-size: 0.66rem;
            font-weight: 600;
            color: #64748b;
            background: #f1f5f9;
            padding: 2px 8px;
            border-radius: 999px;
        }
        .hm-cat-item.active .hm-cat-count {
            background: #bbf7d0;
            color: #14532d;
        }

        /* Section Header */
        .hm-section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
            gap: 8px;
        }
        .hm-section-title {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 1.12rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }
        .hm-chefs-badge {
            background: #dcfce7;
            color: #15803d;
            font-size: 0.74rem;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            border: 1px solid #bbf7d0;
            white-space: nowrap;
        }

        /* Today's Special */
        .hm-special-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }
        @media (max-width: 991px) {
            .hm-special-grid {
                display: flex;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                padding-bottom: 6px;
                scrollbar-width: none;
            }
            .hm-special-grid::-webkit-scrollbar { display: none; }
            .hm-special-card {
                min-width: 185px;
                max-width: 195px;
                scroll-snap-align: start;
                flex-shrink: 0;
            }
        }
        .hm-special-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(15, 23, 42, 0.05);
            display: flex;
            flex-direction: column;
        }
        .hm-special-img-wrap {
            position: relative;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            background: #f8fafc;
            display: block;
        }
        .hm-special-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .hm-badge-special {
            position: absolute;
            top: 8px;
            left: 8px;
            background: #16a34a;
            color: #ffffff;
            font-size: 0.66rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
        }
        .hm-badge-discount {
            position: absolute;
            top: 8px;
            right: 8px;
            background: #f59e0b;
            color: #ffffff;
            font-size: 0.66rem;
            font-weight: 800;
            padding: 3px 7px;
            border-radius: 6px;
        }

        /* Goal Promo Banners */
        .hm-goal-banners {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 26px;
        }
        @media (max-width: 767px) {
            .hm-goal-banners { grid-template-columns: 1fr; }
        }
        .hm-goal-card {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            min-height: 150px;
            display: flex;
            align-items: center;
            padding: 20px 22px;
            color: #ffffff;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.08);
            border: none;
            text-align: left;
            width: 100%;
        }
        .hm-goal-card img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .hm-goal-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(11, 41, 25, 0.92) 0%, rgba(11, 41, 25, 0.65) 60%, rgba(11, 41, 25, 0.25) 100%);
        }
        .hm-goal-card-body {
            position: relative;
            z-index: 2;
            max-width: 320px;
        }

        /* Veg / Non-Veg Square Mark */
        .hm-food-mark {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.95);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #16a34a;
            flex-shrink: 0;
        }
        .hm-food-mark span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #16a34a;
        }
        .hm-food-mark.nonveg { border-color: #dc2626; }
        .hm-food-mark.nonveg span { background: #dc2626; }

        /* Main Responsive Menu Grid: 2 col mobile/tablet, 3 col lg, 4 col xl */
        .hm-menu-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 1199px) {
            .hm-menu-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 991px) {
            .hm-menu-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        }
        @media (max-width: 575px) {
            .hm-menu-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .hm-meal-card { border-radius: 13px; }
            .hm-meal-body { padding: 8px 9px 10px; gap: 6px; }
            .hm-meal-title { font-size: 0.85rem; }
            .hm-macro-bar { padding: 4px 2px; gap: 1px; border-radius: 8px; }
            .hm-macro-cell small { font-size: 0.5rem; }
            .hm-macro-cell strong { font-size: 0.63rem; }
            .hm-price { font-size: 0.9rem; }
            .hm-price strike { font-size: 0.7rem; }
            .hm-add-circle { width: 28px; height: 28px; font-size: 0.95rem; }
            .hm-qty-pill { padding: 3px 7px; gap: 5px; font-size: 0.74rem; }
            .hm-protein-chip { font-size: 0.6rem; padding: 2px 6px; bottom: 6px; left: 6px; }
        }

        .hm-meal-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
            display: flex;
            flex-direction: column;
        }
        .hm-meal-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(22, 163, 74, 0.1);
            border-color: #bbf7d0;
        }
        .hm-meal-img-wrap {
            position: relative;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            background: #f1f5f9;
            display: block;
        }
        .hm-meal-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }
        .hm-meal-card:hover .hm-meal-img-wrap img { transform: scale(1.04); }
        .hm-protein-chip {
            position: absolute;
            bottom: 8px;
            left: 8px;
            background: rgba(11, 41, 25, 0.85);
            color: #bbf7d0;
            font-size: 0.68rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
            backdrop-filter: blur(4px);
        }
        .hm-meal-body {
            padding: 11px 12px 13px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
        }
        .hm-meal-title {
            font-size: 0.98rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            text-decoration: none;
            display: block;
            line-height: 1.25;
        }
        .hm-meal-title:hover { color: var(--hm-primary); }

        /* Macro Nutrition Pill */
        .hm-macro-bar {
            background: var(--hm-mint);
            border: 1px solid #d1fae5;
            border-radius: 10px;
            padding: 5px 6px;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 2px;
            text-align: center;
        }
        .hm-macro-cell small {
            display: block;
            font-size: 0.58rem;
            font-weight: 600;
            color: #15803d;
            text-transform: uppercase;
        }
        .hm-macro-cell strong {
            display: block;
            font-size: 0.72rem;
            font-weight: 800;
            color: #0f172a;
        }

        .hm-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
            padding-top: 2px;
        }
        .hm-price {
            font-size: 1.05rem;
            font-weight: 800;
            color: #0f172a;
        }
        .hm-price strike {
            font-size: 0.78rem;
            color: #94a3b8;
            font-weight: 500;
            margin-left: 4px;
        }
        .hm-add-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            background: var(--hm-primary);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(22, 163, 74, 0.25);
            transition: background 0.2s, transform 0.15s;
        }
        .hm-add-circle:hover { background: var(--hm-primary-dark); transform: scale(1.06); }
        .hm-qty-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--hm-primary);
            color: #ffffff;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .hm-qty-pill button {
            border: none;
            background: transparent;
            color: #ffffff;
            font-weight: 800;
            padding: 0 2px;
            cursor: pointer;
        }

        /* Why Gym Athletes Strip */
        .hm-pillars {
            background: #ffffff;
            border: 1px solid #d1fae5;
            border-radius: 18px;
            padding: 18px;
            margin: 28px 0;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
        }
        @media (max-width: 991px) {
            .hm-pillars { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 479px) {
            .hm-pillars { grid-template-columns: 1fr; }
        }
        .hm-pillar-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .hm-pillar-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--hm-mint);
            color: var(--hm-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        /* Mobile Floating Cart Bar */
        .hm-mobile-cart-bar {
            position: fixed;
            bottom: 72px;
            left: 12px;
            right: 12px;
            z-index: 1035;
            background: #0b2919;
            color: #ffffff;
            border-radius: 14px;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 25px rgba(11, 41, 25, 0.35);
            text-decoration: none;
        }

        /* Toast */
        #hm-toast {
            position: fixed;
            bottom: 132px;
            right: 16px;
            z-index: 1060;
            background: #0f172a;
            color: #ffffff;
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.22);
            display: none;
            align-items: center;
            gap: 8px;
        }

        @media (max-width: 767px) {
            .hm-container { padding: 12px 12px 20px; }
        }
    </style>
</head>
<body>

@include('frontend.partials.header')

<main class="hm-container" x-data="healthyMealMenu()">

    <!-- ===================== HERO BANNER CAROUSEL ===================== -->
    @if($banners->count() > 0)
        <section class="hm-hero-wrap">
            <div id="hmHeroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4800">
                @if($banners->count() > 1)
                    <div class="carousel-indicators mb-1">
                        @foreach($banners as $idx => $banner)
                            <button type="button" data-bs-target="#hmHeroCarousel" data-bs-slide-to="{{ $idx }}" class="{{ $idx === 0 ? 'active' : '' }}" aria-label="Slide {{ $idx + 1 }}"></button>
                        @endforeach
                    </div>
                @endif
                <div class="carousel-inner">
                    @foreach($banners as $idx => $banner)
                        <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                            <div class="hm-hero-slide">
                                <img src="{{ asset($banner->image_path) }}" alt="" class="hm-hero-mob-bg" aria-hidden="true">
                                <div class="hm-hero-mob-overlay d-lg-none"></div>
                                <div class="hm-hero-grid">
                                    <div>
                                        <span class="hm-hero-pill">
                                            <i class="bi bi-lightning-charge-fill"></i> High-Protein Gym Kitchen
                                        </span>
                                        <h1 class="hm-hero-title">{{ $banner->title }}</h1>
                                        <p class="hm-hero-sub">{{ $banner->subtitle }}</p>
                                        <div class="hm-hero-chips">
                                            <span class="hm-hero-chip"><i class="bi bi-check-circle-fill text-success"></i> 35g+ Protein</span>
                                            <span class="hm-hero-chip"><i class="bi bi-check-circle-fill text-success"></i> Zero Refined Oil</span>
                                            <span class="hm-hero-chip"><i class="bi bi-check-circle-fill text-success"></i> Fresh Daily</span>
                                        </div>
                                        <div class="hm-hero-actions">
                                            <a href="{{ url($banner->link ?? '/shop') }}" class="hm-hero-cta">
                                                Order Fresh Meals <i class="bi bi-arrow-right"></i>
                                            </a>
                                            <a href="#hm-menu-section" class="hm-hero-cta-sec">
                                                Explore Menu
                                            </a>
                                        </div>
                                    </div>

                                    <div class="hm-hero-visual">
                                        <div class="hm-hero-card">
                                            <img src="{{ asset($banner->image_path) }}" alt="{{ $banner->title }}">
                                            <span class="hm-hero-float-top">
                                                <i class="bi bi-fire text-warning me-1"></i> Freshly Prepped
                                            </span>
                                            <span class="hm-hero-float-bottom">
                                                <i class="bi bi-lightning-fill text-success me-1"></i> Macro Verified Box
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- ===================== SEARCH, DIET & FITNESS GOAL FILTERS ===================== -->
    <div class="hm-filter-bar">
        <div class="hm-search-row">
            <div class="hm-search-box">
                <i class="bi bi-search"></i>
                <input
                    type="text"
                    class="hm-search-input"
                    placeholder="Search chicken salad, paneer meal, oats..."
                    x-model="search"
                >
            </div>

            <div class="hm-diet-toggle" role="group" aria-label="Dietary Filter">
                <button type="button" class="hm-diet-btn" :class="{ 'active': !vegOnly }" @click="vegOnly = false">
                    All
                </button>
                <button type="button" class="hm-diet-btn" :class="{ 'active': vegOnly }" @click="vegOnly = true">
                    <span class="hm-veg-dot"></span> Veg
                </button>
            </div>
        </div>

        <div class="hm-goal-strip">
            <button type="button" class="hm-goal-pill" :class="{ 'active': goal === 'all' }" @click="goal = 'all'">
                <i class="bi bi-grid"></i> All Goals
            </button>
            <button type="button" class="hm-goal-pill" :class="{ 'active': goal === 'muscle' }" @click="goal = 'muscle'">
                <i class="bi bi-trophy-fill text-warning"></i> Muscle Gain (25g+ Protein)
            </button>
            <button type="button" class="hm-goal-pill" :class="{ 'active': goal === 'fatloss' }" @click="goal = 'fatloss'">
                <i class="bi bi-fire text-danger"></i> Fat Loss (&le;250 Kcal)
            </button>
            <button type="button" class="hm-goal-pill" :class="{ 'active': goal === 'energy' }" @click="goal = 'energy'">
                <i class="bi bi-lightning-fill text-success"></i> Pre-Workout Energy
            </button>
        </div>
    </div>

    <!-- ===================== CATEGORY SECTION ===================== -->
    <section class="hm-cat-section">
        <div class="hm-section-head">
            <h2 class="hm-section-title">
                <i class="bi bi-grid-1x2-fill text-success"></i> Explore Meal Categories
            </h2>
            <div class="d-flex align-items-center gap-2">
                <span class="hm-chefs-badge">{{ $categories->count() }} Categories</span>
                <div class="d-none d-md-inline-flex gap-1">
                    <button type="button" class="hm-cat-arrow" onclick="document.getElementById('hmCatStrip').scrollBy({left: -260, behavior: 'smooth'})" aria-label="Scroll categories left">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <button type="button" class="hm-cat-arrow" onclick="document.getElementById('hmCatStrip').scrollBy({left: 260, behavior: 'smooth'})" aria-label="Scroll categories right">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="hm-cat-strip" id="hmCatStrip">
            <button type="button" class="hm-cat-item" :class="{ 'active': activeCat === 'all' }" @click="activeCat = 'all'">
                <div class="hm-cat-circle" style="font-size: 1.35rem;">
                    <i class="bi bi-grid-fill"></i>
                </div>
                <span class="hm-cat-label">All Meals</span>
                <span class="hm-cat-count">{{ $meals->count() }} items</span>
            </button>

            @foreach($categories as $cat)
                <button
                    type="button"
                    class="hm-cat-item"
                    :class="{ 'active': activeCat === '{{ $cat->slug }}' }"
                    @click="activeCat = '{{ $cat->slug }}'"
                >
                    <div class="hm-cat-circle">
                        <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" loading="lazy">
                    </div>
                    <span class="hm-cat-label">{{ $cat->name }}</span>
                    <span class="hm-cat-count">{{ $cat->products_count ?? 0 }} {{ ($cat->products_count ?? 0) === 1 ? 'meal' : 'meals' }}</span>
                </button>
            @endforeach
        </div>
    </section>

    <!-- ===================== TODAY'S SPECIAL ===================== -->
    @if($specialMeals->count() > 0)
        <section class="mb-4" x-show="search.trim() === '' && activeCat === 'all' && goal === 'all'">
            <div class="hm-section-head">
                <h2 class="hm-section-title">
                    <i class="bi bi-stars text-success"></i> Today's Special
                </h2>
                <span class="hm-chefs-badge"><i class="bi bi-award-fill me-1"></i>Chef's Pick</span>
            </div>

            <div class="hm-special-grid">
                @foreach($specialMeals as $meal)
                    @php
                        $finalPrice = $meal->sale_price ?? $meal->price;
                        $discountPct = $meal->discount_percent;
                    @endphp
                    <div
                        class="hm-special-card"
                        x-show="!vegOnly || {{ $meal->is_veg ? 'true' : 'false' }}"
                    >
                        <a href="{{ route('product.show', $meal->slug) }}" class="hm-special-img-wrap">
                            <img src="{{ $meal->primary_image_url }}" alt="{{ $meal->name }}" loading="lazy">
                            <span class="hm-badge-special"><i class="bi bi-lightning-fill"></i> Special</span>
                            @if($discountPct > 0)
                                <span class="hm-badge-discount">{{ $discountPct }}% OFF</span>
                            @endif
                        </a>
                        <div class="p-2 p-md-3 d-flex flex-column gap-1 flex-grow-1">
                            <div class="d-flex align-items-center justify-content-between gap-1">
                                <a href="{{ route('product.show', $meal->slug) }}" class="fw-bold text-dark text-truncate small" style="text-decoration:none;">
                                    {{ $meal->name }}
                                </a>
                                <span class="hm-food-mark {{ $meal->is_veg ? '' : 'nonveg' }}"><span></span></span>
                            </div>
                            <div class="text-muted" style="font-size: 0.72rem;">
                                {{ $meal->calories ?? 250 }} kcal &bull; <strong class="text-success">{{ $meal->protein ?? '20g' }} protein</strong>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-auto pt-1">
                                <div class="fw-bold text-dark" style="font-size: 0.96rem;">
                                    ₹{{ number_format($finalPrice, 0) }}
                                    @if($meal->sale_price)
                                        <strike class="text-muted fw-normal" style="font-size: 0.75rem;">₹{{ number_format($meal->price, 0) }}</strike>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <a
                                        href="https://wa.me/{{ \App\Models\Setting::whatsappNumber() }}?text={{ urlencode("Hi Healthy Meal! I want to order:\n* {$meal->name} x 1 (₹" . number_format($finalPrice, 0) . ")") }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="hm-add-circle"
                                        style="width:30px;height:30px;font-size:0.85rem;background:#25D366;text-decoration:none;"
                                        title="Order {{ $meal->name }} on WhatsApp"
                                    >
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                    <button
                                        type="button"
                                        class="hm-add-circle"
                                        style="width:30px;height:30px;font-size:1rem;"
                                        @click="addMeal({{ $meal->id }}, '{{ addslashes($meal->name) }}')"
                                    >
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- ===================== FITNESS GOAL BANNERS ===================== -->
    <section class="hm-goal-banners" x-show="search.trim() === '' && activeCat === 'all'">
        <button type="button" class="hm-goal-card" @click="goal = 'muscle'; document.getElementById('hm-menu-section').scrollIntoView({behavior:'smooth'});">
            <img src="{{ asset('images/meals/chicken-salad.jpg') }}" alt="Muscle Gain Meals" loading="lazy">
            <div class="hm-goal-card-body">
                <span class="badge bg-success mb-2">25g–35g PROTEIN</span>
                <h3 class="h5 fw-bold mb-1">Muscle Gain &amp; Lean Bulk</h3>
                <p class="small text-light opacity-75 mb-2">Grilled Chicken, Paneer Meals &amp; Whey Shakes built for recovery.</p>
                <span class="small fw-bold text-success-emphasis bg-white px-3 py-1 rounded-pill d-inline-block">Filter High-Protein &rarr;</span>
            </div>
        </button>

        <button type="button" class="hm-goal-card" @click="goal = 'fatloss'; document.getElementById('hm-menu-section').scrollIntoView({behavior:'smooth'});">
            <img src="{{ asset('images/meals/cucumber-bowl.jpg') }}" alt="Fat Loss Meals" loading="lazy">
            <div class="hm-goal-card-body">
                <span class="badge bg-warning text-dark mb-2">UNDER 250 KCAL</span>
                <h3 class="h5 fw-bold mb-1">Shred &amp; Fat Loss Bowls</h3>
                <p class="small text-light opacity-75 mb-2">Crisp Sprouts, Cucumber Detox &amp; Cold-Pressed Green Juices.</p>
                <span class="small fw-bold text-success-emphasis bg-white px-3 py-1 rounded-pill d-inline-block">Filter Low-Cal &rarr;</span>
            </div>
        </button>
    </section>

    <!-- ===================== MAIN FRESH GYM MENU ===================== -->
    <section id="hm-menu-section">
        <div class="hm-section-head">
            <h2 class="hm-section-title">
                <i class="bi bi-fire text-success"></i> Fresh Gym Menu
            </h2>
            <a href="{{ route('shop') }}" class="text-success fw-semibold small text-decoration-none">
                Full Menu <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="hm-menu-grid">
            @foreach($meals as $meal)
                @php
                    $finalPrice = $meal->sale_price ?? $meal->price;
                    $catSlug = $meal->category ? $meal->category->slug : '';
                    $proteinNum = (float) preg_replace('/[^0-9.]/', '', $meal->protein ?? '0');
                    $kcalNum = (int) ($meal->calories ?? 250);
                @endphp
                <article
                    class="hm-meal-card"
                    x-show="matchesFilter('{{ strtolower(addslashes($meal->name)) }}', '{{ $catSlug }}', {{ $meal->is_veg ? 'true' : 'false' }}, {{ $proteinNum }}, {{ $kcalNum }})"
                >
                    <a href="{{ route('product.show', $meal->slug) }}" class="hm-meal-img-wrap">
                        <img src="{{ $meal->primary_image_url }}" alt="{{ $meal->name }}" loading="lazy">
                        <span class="hm-food-mark {{ $meal->is_veg ? '' : 'nonveg' }}" style="position:absolute;top:10px;left:10px;">
                            <span></span>
                        </span>
                        @if($meal->discount_percent > 0)
                            <span class="hm-badge-discount" style="top:10px;right:10px;">{{ $meal->discount_percent }}% OFF</span>
                        @endif
                        @if($proteinNum >= 25)
                            <span class="hm-protein-chip"><i class="bi bi-lightning-fill"></i> {{ $meal->protein }} Protein</span>
                        @endif
                    </a>

                    <div class="hm-meal-body">
                        <a href="{{ route('product.show', $meal->slug) }}" class="hm-meal-title">
                            {{ $meal->name }}
                        </a>

                        <div class="hm-macro-bar">
                            <div class="hm-macro-cell">
                                <small>Kcal</small>
                                <strong>{{ $meal->calories ?? 250 }}</strong>
                            </div>
                            <div class="hm-macro-cell">
                                <small>Prot</small>
                                <strong>{{ $meal->protein ?? '20g' }}</strong>
                            </div>
                            <div class="hm-macro-cell">
                                <small>Carbs</small>
                                <strong>{{ $meal->carbs ?? '25g' }}</strong>
                            </div>
                            <div class="hm-macro-cell">
                                <small>Fat</small>
                                <strong>{{ $meal->fat ?? '8g' }}</strong>
                            </div>
                            <div class="hm-macro-cell">
                                <small>Fiber</small>
                                <strong>{{ $meal->fiber ?? '4g' }}</strong>
                            </div>
                        </div>

                        <div class="hm-card-footer">
                            <div class="hm-price">
                                ₹{{ number_format($finalPrice, 0) }}
                                @if($meal->sale_price)
                                    <strike>₹{{ number_format($meal->price, 0) }}</strike>
                                @endif
                            </div>

                            <div class="d-flex align-items-center gap-1">
                                <a
                                    href="https://wa.me/{{ \App\Models\Setting::whatsappNumber() }}?text={{ urlencode("Hi Healthy Meal! I want to order:\n* {$meal->name} x 1 (₹" . number_format($finalPrice, 0) . ")\nMacros: {$meal->calories} kcal | {$meal->protein} Protein") }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="hm-add-circle"
                                    style="background:#25D366;font-size:0.9rem;text-decoration:none;"
                                    title="Order {{ $meal->name }} directly on WhatsApp"
                                >
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                                <template x-if="(cartQty[{{ $meal->id }}] || 0) > 0">
                                    <div class="hm-qty-pill">
                                        <button type="button" @click="updateQty({{ $meal->id }}, -1)">-</button>
                                        <span x-text="cartQty[{{ $meal->id }}]"></span>
                                        <button type="button" @click="updateQty({{ $meal->id }}, 1)">+</button>
                                    </div>
                                </template>
                                <template x-if="!(cartQty[{{ $meal->id }}] > 0)">
                                    <button
                                        type="button"
                                        class="hm-add-circle"
                                        @click="addMeal({{ $meal->id }}, '{{ addslashes($meal->name) }}')"
                                        title="Add {{ $meal->name }} to cart"
                                    >
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <!-- ===================== WHY GYM ATHLETES TRUST US ===================== -->
    <section class="hm-pillars">
        <div class="hm-pillar-item">
            <div class="hm-pillar-icon"><i class="bi bi-clipboard2-pulse-fill"></i></div>
            <div>
                <div class="fw-bold small">Exact Macro Labels</div>
                <div class="text-muted" style="font-size:0.75rem;">Every box weighed &amp; macro-verified.</div>
            </div>
        </div>
        <div class="hm-pillar-item">
            <div class="hm-pillar-icon"><i class="bi bi-clock-history"></i></div>
            <div>
                <div class="fw-bold small">Cooked Fresh Daily</div>
                <div class="text-muted" style="font-size:0.75rem;">Never frozen, prepped to order.</div>
            </div>
        </div>
        <div class="hm-pillar-item">
            <div class="hm-pillar-icon"><i class="bi bi-droplet-half"></i></div>
            <div>
                <div class="fw-bold small">Zero Refined Sugar/Oil</div>
                <div class="text-muted" style="font-size:0.75rem;">Clean olive oil &amp; fresh herbs only.</div>
            </div>
        </div>
        <div class="hm-pillar-item">
            <div class="hm-pillar-icon"><i class="bi bi-bicycle"></i></div>
            <div>
                <div class="fw-bold small">Fast Gym Delivery</div>
                <div class="text-muted" style="font-size:0.75rem;">Delivered straight to your gym or home.</div>
            </div>
        </div>
    </section>

    <!-- ===================== GYM MEMBER TESTIMONIALS ===================== -->
    @if($testimonials->count() > 0)
        <section class="mb-3">
            <div class="hm-section-head">
                <h2 class="hm-section-title">
                    <i class="bi bi-chat-quote-fill text-success"></i> Loved By Gym Members
                </h2>
                <span class="hm-chefs-badge">4.9 ★ Rating</span>
            </div>
            <div class="row g-3">
                @foreach($testimonials as $review)
                    <div class="col-md-4">
                        <div class="bg-white rounded-4 p-3 border border-success-subtle shadow-sm h-100 d-flex flex-column">
                            <div class="text-warning small mb-2">
                                @for($i = 0; $i < ($review->rating ?? 5); $i++)
                                    <i class="bi bi-star-fill"></i>
                                @endfor
                            </div>
                            <p class="small text-secondary mb-3 flex-grow-1">"{{ $review->content }}"</p>
                            <div class="d-flex align-items-center gap-2 pt-2 border-top">
                                <div class="rounded-circle bg-success-subtle text-success fw-bold d-flex align-items-center justify-content-center" style="width:34px;height:34px;">
                                    {{ strtoupper(substr($review->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold small text-dark">{{ $review->name }}</div>
                                    <div class="text-muted" style="font-size:0.72rem;">{{ $review->location }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- ===================== FLOATING MOBILE CART BAR ===================== -->
    <a href="{{ route('cart.index') }}" class="hm-mobile-cart-bar d-lg-none" x-show="totalCartCount > 0" style="display:none;">
        <div>
            <div class="fw-bold small"><span x-text="totalCartCount"></span> Meal(s) Added</div>
            <div style="font-size:0.72rem;color:#bbf7d0;">Freshly prepared on order</div>
        </div>
        <span class="fw-bold small bg-success px-3 py-1 rounded-pill text-white">
            View Cart <i class="bi bi-arrow-right ms-1"></i>
        </span>
    </a>

</main>

<div id="hm-toast">
    <i class="bi bi-check-circle-fill text-success"></i>
    <span id="hm-toast-msg">Added to cart</span>
</div>

@include('frontend.partials.footer')
@include('frontend.partials.bottom_nav')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function healthyMealMenu() {
        return {
            search: '',
            activeCat: 'all',
            vegOnly: false,
            goal: 'all',
            cartQty: @json(collect($cart)->mapWithKeys(fn($item, $id) => [$id => $item['quantity']])->toArray()),

            get totalCartCount() {
                return Object.values(this.cartQty).reduce((sum, q) => sum + (parseInt(q) || 0), 0);
            },

            matchesFilter(name, catSlug, isVeg, proteinNum, kcalNum) {
                if (this.vegOnly && !isVeg) return false;
                if (this.activeCat !== 'all' && catSlug !== this.activeCat) return false;
                if (this.goal === 'muscle' && proteinNum < 25) return false;
                if (this.goal === 'fatloss' && kcalNum > 250) return false;
                if (this.goal === 'energy' && !['fruit-bowl', 'oat-meal', 'juice', 'mini-meals'].includes(catSlug)) return false;
                if (this.search.trim() !== '' && !name.includes(this.search.trim().toLowerCase())) return false;
                return true;
            },

            showToast(msg) {
                const el = document.getElementById('hm-toast');
                const txt = document.getElementById('hm-toast-msg');
                txt.textContent = msg;
                el.style.display = 'flex';
                clearTimeout(window._hmToastTimer);
                window._hmToastTimer = setTimeout(() => { el.style.display = 'none'; }, 2400);
            },

            syncCartBadges(count) {
                document.querySelectorAll('[data-cart-badge]').forEach(badge => {
                    badge.textContent = count;
                    badge.style.display = count > 0 ? 'flex' : 'none';
                });
            },

            async addMeal(productId, name) {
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
                        this.cartQty[productId] = (this.cartQty[productId] || 0) + 1;
                        this.syncCartBadges(data.cart_count);
                        this.showToast(name + ' added to cart');
                    } else {
                        this.showToast(data.message || 'Could not add meal');
                    }
                } catch (e) {
                    this.showToast('Network error, please try again');
                }
            },

            async updateQty(productId, delta) {
                const current = this.cartQty[productId] || 0;
                const nextQty = current + delta;
                const url = nextQty <= 0 ? '{{ route("cart.remove") }}' : '{{ route("cart.update") }}';
                const payload = nextQty <= 0 ? { product_id: productId } : { product_id: productId, quantity: nextQty };

                try {
                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });
                    const data = await res.json();
                    if (data.success) {
                        if (nextQty <= 0) {
                            delete this.cartQty[productId];
                        } else {
                            this.cartQty[productId] = nextQty;
                        }
                        this.syncCartBadges(data.cart_count);
                    }
                } catch (e) {
                    this.showToast('Could not update quantity');
                }
            }
        }
    }
</script>
</body>
</html>
