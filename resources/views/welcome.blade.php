<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#FDF8F3">
    <meta name="apple-mobile-web-app-capable" content="yes">
    
    <title>The Serenity Echo</title>
    <meta name="description" content="Sebuah ruang kecil, hanya untukmu.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Nunito:wght@300;400;600&display=swap" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌸</text></svg>">

    <style>
        :root {
            --bg-warm: #FDF8F3;
            --bg-soft: #F9F1E9;
            --bg-accent: #F0E6DC;
            --text-dark: #4A4038;
            --text-medium: #7A6F63;
            --text-light: #A89F93;
            --accent-rose: #D4A59A;
            --accent-sage: #9DB4A0;
            --accent-sky: #A8C5D9;
            --accent-lavender: #C5B8D4;
            --white: #FFFFFF;
            --font-display: 'Cormorant Garamond', Georgia, serif;
            --font-body: 'Nunito', -apple-system, sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            overflow: hidden;
            font-family: var(--font-body);
            font-weight: 300;
            background: var(--bg-warm);
            color: var(--text-dark);
        }

        /* ============================================
           LANDING PAGE
           ============================================ */
        .landing {
            position: fixed;
            inset: 0;
            background: var(--bg-warm);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 100;
            transition: opacity 1s ease, transform 1s ease;
        }

        .landing.hidden {
            opacity: 0;
            transform: scale(1.05);
            pointer-events: none;
        }

        .landing-content {
            text-align: center;
            padding: 2rem;
            max-width: 400px;
        }

        .landing-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            animation: gentleBounce 3s ease-in-out infinite;
        }

        @keyframes gentleBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .landing-title {
            font-family: var(--font-display);
            font-size: 1.75rem;
            font-weight: 300;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .landing-subtitle {
            font-size: 0.95rem;
            color: var(--text-medium);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .name-input-group {
            margin-bottom: 2rem;
        }

        .name-input {
            width: 100%;
            padding: 1rem 1.25rem;
            font-family: var(--font-display);
            font-size: 1.25rem;
            font-style: italic;
            text-align: center;
            border: 2px solid var(--bg-accent);
            border-radius: 50px;
            background: var(--white);
            color: var(--text-dark);
            outline: none;
            transition: all 0.3s ease;
        }

        .name-input:focus {
            border-color: var(--accent-rose);
            box-shadow: 0 0 0 4px rgba(212, 165, 154, 0.15);
        }

        .name-input::placeholder {
            color: var(--text-light);
        }

        .enter-btn {
            padding: 0.875rem 2.5rem;
            font-family: var(--font-body);
            font-size: 0.95rem;
            font-weight: 400;
            color: var(--white);
            background: var(--text-dark);
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .enter-btn:hover {
            background: var(--text-medium);
            transform: translateY(-2px);
        }

        .enter-btn:disabled {
            background: var(--text-light);
            cursor: not-allowed;
            transform: none;
        }

        /* ============================================
           HORIZONTAL SCROLL CONTAINER
           ============================================ */
        .horizontal-container {
            display: none;
            height: 100vh;
            height: 100dvh;
            overflow-x: auto;
            overflow-y: hidden;
            scroll-behavior: smooth;
            scroll-snap-type: x mandatory;
            -webkit-overflow-scrolling: touch;
        }

        .horizontal-container.active {
            display: flex;
        }

        .horizontal-container::-webkit-scrollbar {
            display: none;
        }

        .sections-wrapper {
            display: flex;
            height: 100%;
        }

        /* ============================================
           SECTIONS
           ============================================ */
        .section {
            min-width: 100vw;
            height: 100%;
            scroll-snap-align: start;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .section-content {
            max-width: 500px;
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
            z-index: 10;
        }

        .section.active .section-content {
            opacity: 1;
            transform: translateY(0);
        }

        /* Section Colors */
        .section-1 { background: linear-gradient(135deg, #FDF8F3 0%, #F9F1E9 100%); }
        .section-2 { background: linear-gradient(135deg, #F5EDE4 0%, #EDE3D7 100%); }
        .section-3 { background: linear-gradient(135deg, #F0E8E0 0%, #E8DFD4 100%); }
        .section-4 { background: linear-gradient(135deg, #EBE4DB 0%, #E0D6CA 100%); }
        .section-5 { background: linear-gradient(135deg, #E5DDD3 0%, #D8CFC3 100%); }

        .section-icon {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-family: var(--font-display);
            font-size: clamp(1.5rem, 4vw, 2rem);
            font-weight: 400;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .section-subtitle {
            font-family: var(--font-display);
            font-style: italic;
            font-size: 0.9rem;
            color: var(--text-light);
            margin-bottom: 1.5rem;
        }

        .section-text {
            font-size: 1rem;
            color: var(--text-medium);
            line-height: 1.9;
            margin-bottom: 1.25rem;
        }

        .section-text:last-of-type {
            margin-bottom: 0;
        }

        .highlight {
            color: var(--accent-rose);
            font-weight: 400;
        }

        .user-name {
            font-family: var(--font-display);
            font-style: italic;
            color: var(--accent-rose);
        }

        /* Quote */
        .quote-box {
            background: rgba(255,255,255,0.6);
            padding: 1.5rem;
            border-radius: 1rem;
            margin-top: 1.5rem;
            border-left: 3px solid var(--accent-rose);
        }

        .quote-text {
            font-family: var(--font-display);
            font-style: italic;
            font-size: 1.1rem;
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* ============================================
           CUTE ANIMALS
           ============================================ */
        .animal {
            position: absolute;
            font-size: 1.5rem;
            opacity: 0.7;
            pointer-events: none;
            z-index: 5;
        }

        /* Floating Cat */
        .cat {
            animation: floatCat 6s ease-in-out infinite;
        }

        @keyframes floatCat {
            0%, 100% { transform: translateY(0) rotate(-5deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
        }

        /* Walking Cat */
        .cat-walk {
            animation: walkCat 20s linear infinite;
        }

        @keyframes walkCat {
            0% { transform: translateX(-50px) scaleX(1); }
            49% { transform: translateX(calc(100vw + 50px)) scaleX(1); }
            50% { transform: translateX(calc(100vw + 50px)) scaleX(-1); }
            100% { transform: translateX(-50px) scaleX(-1); }
        }

        /* Flying Bird */
        .bird {
            animation: flyBird 12s ease-in-out infinite;
        }

        @keyframes flyBird {
            0% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(30px, -20px) rotate(5deg); }
            50% { transform: translate(60px, 0) rotate(0deg); }
            75% { transform: translate(30px, 20px) rotate(-5deg); }
            100% { transform: translate(0, 0) rotate(0deg); }
        }

        /* Butterfly */
        .butterfly {
            animation: flutter 4s ease-in-out infinite;
        }

        @keyframes flutter {
            0%, 100% { transform: translateY(0) scale(1); }
            25% { transform: translateY(-20px) scale(1.1); }
            50% { transform: translateY(-10px) scale(1); }
            75% { transform: translateY(-25px) scale(1.05); }
        }

        /* Bunny Hop */
        .bunny {
            animation: bunnyHop 2s ease-in-out infinite;
        }

        @keyframes bunnyHop {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            30% { transform: translateY(-20px) rotate(-5deg); }
            50% { transform: translateY(0) rotate(0deg); }
            80% { transform: translateY(-10px) rotate(3deg); }
        }

        /* Fish Swim */
        .fish {
            animation: fishSwim 8s ease-in-out infinite;
        }

        @keyframes fishSwim {
            0%, 100% { transform: translateX(0) translateY(0); }
            25% { transform: translateX(20px) translateY(-10px); }
            50% { transform: translateX(40px) translateY(0); }
            75% { transform: translateX(20px) translateY(10px); }
        }

        /* Sleeping Animal */
        .sleeping {
            animation: sleepBreathe 3s ease-in-out infinite;
        }

        @keyframes sleepBreathe {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Zzz animation */
        .zzz {
            position: absolute;
            font-size: 0.8rem;
            animation: zzzFloat 2s ease-in-out infinite;
        }

        @keyframes zzzFloat {
            0% { opacity: 0; transform: translate(0, 0); }
            50% { opacity: 1; transform: translate(10px, -15px); }
            100% { opacity: 0; transform: translate(20px, -30px); }
        }

        /* ============================================
           NAVIGATION
           ============================================ */
        .nav-dots {
            position: fixed;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            display: none;
            gap: 0.75rem;
            z-index: 50;
            background: rgba(255,255,255,0.8);
            padding: 0.75rem 1.25rem;
            border-radius: 50px;
            backdrop-filter: blur(10px);
        }

        .nav-dots.visible {
            display: flex;
        }

        .nav-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--text-light);
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 0;
        }

        .nav-dot.active {
            background: var(--accent-rose);
            transform: scale(1.3);
        }

        .nav-arrows {
            position: fixed;
            top: 50%;
            transform: translateY(-50%);
            display: none;
            z-index: 50;
        }

        .nav-arrows.visible {
            display: block;
        }

        .nav-arrow {
            position: fixed;
            top: 50%;
            transform: translateY(-50%);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255,255,255,0.8);
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: var(--text-medium);
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .nav-arrow:hover {
            background: var(--white);
            color: var(--text-dark);
        }

        .nav-arrow.prev { left: 1.5rem; }
        .nav-arrow.next { right: 1.5rem; }
        .nav-arrow.hidden { opacity: 0; pointer-events: none; }

        /* ============================================
           AUDIO CONTROLS
           ============================================ */
        .audio-btn {
            position: fixed;
            top: 1.5rem;
            right: 1.5rem;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255,255,255,0.8);
            border: none;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            z-index: 50;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .audio-btn.visible {
            display: flex;
        }

        .audio-btn:hover {
            background: var(--white);
            transform: scale(1.1);
        }

        /* ============================================
           SCROLL HINT
           ============================================ */
        .scroll-hint {
            position: fixed;
            bottom: 5rem;
            left: 50%;
            transform: translateX(-50%);
            display: none;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
            color: var(--text-light);
            animation: fadeInOut 3s ease-in-out infinite;
        }

        .scroll-hint.visible {
            display: flex;
        }

        @keyframes fadeInOut {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        .scroll-hint svg {
            width: 20px;
            height: 20px;
            animation: swipeHint 1.5s ease-in-out infinite;
        }

        @keyframes swipeHint {
            0%, 100% { transform: translateX(0); }
            50% { transform: translateX(10px); }
        }

        /* ============================================
           RESPONSIVE - DESKTOP (> 1024px)
           ============================================ */
        @media (min-width: 1025px) {
            .landing-content {
                max-width: 450px;
            }

            .landing-icon {
                font-size: 4rem;
            }

            .landing-title {
                font-size: 2.25rem;
            }

            .landing-subtitle {
                font-size: 1.1rem;
            }

            .name-input {
                padding: 1.25rem 1.5rem;
                font-size: 1.5rem;
            }

            .enter-btn {
                padding: 1rem 3rem;
                font-size: 1.1rem;
            }

            .section {
                padding: 3rem 4rem;
            }

            .section-content {
                max-width: 600px;
            }

            .section-icon {
                font-size: 3.5rem;
                margin-bottom: 2rem;
            }

            .section-title {
                font-size: 2.5rem;
                margin-bottom: 0.75rem;
            }

            .section-subtitle {
                font-size: 1.1rem;
                margin-bottom: 2rem;
            }

            .section-text {
                font-size: 1.15rem;
                line-height: 2;
                margin-bottom: 1.5rem;
            }

            .quote-box {
                padding: 2rem;
                margin-top: 2rem;
            }

            .quote-text {
                font-size: 1.25rem;
            }

            .animal {
                font-size: 2rem;
            }

            .nav-arrow {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }

            .nav-arrow.prev { left: 2rem; }
            .nav-arrow.next { right: 2rem; }

            .nav-dots {
                padding: 1rem 1.5rem;
                gap: 1rem;
            }

            .nav-dot {
                width: 10px;
                height: 10px;
            }

            .audio-btn {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
                top: 2rem;
                right: 2rem;
            }
        }

        /* ============================================
           RESPONSIVE - TABLET / iPad (768px - 1024px)
           ============================================ */
        @media (min-width: 768px) and (max-width: 1024px) {
            .landing-content {
                max-width: 420px;
                padding: 2.5rem;
            }

            .landing-icon {
                font-size: 3.5rem;
            }

            .landing-title {
                font-size: 2rem;
            }

            .landing-subtitle {
                font-size: 1.05rem;
            }

            .name-input {
                padding: 1.1rem 1.35rem;
                font-size: 1.35rem;
            }

            .section {
                padding: 2.5rem 3rem;
            }

            .section-content {
                max-width: 550px;
            }

            .section-icon {
                font-size: 3rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .section-subtitle {
                font-size: 1rem;
            }

            .section-text {
                font-size: 1.05rem;
            }

            .animal {
                font-size: 1.75rem;
            }

            .nav-arrow {
                width: 55px;
                height: 55px;
                font-size: 1.35rem;
            }

            .nav-arrow.prev { left: 1.25rem; }
            .nav-arrow.next { right: 1.25rem; }

            .nav-dots {
                bottom: 2.5rem;
            }

            .audio-btn {
                width: 48px;
                height: 48px;
            }
        }

        /* ============================================
           RESPONSIVE - PHONE (< 768px)
           ============================================ */
        @media (max-width: 767px) {
            .landing-content {
                max-width: 100%;
                padding: 1.5rem;
            }

            .landing-icon {
                font-size: 2.5rem;
                margin-bottom: 1rem;
            }

            .landing-title {
                font-size: 1.6rem;
            }

            .landing-subtitle {
                font-size: 0.9rem;
                margin-bottom: 1.5rem;
            }

            .name-input {
                padding: 0.875rem 1rem;
                font-size: 1.1rem;
            }

            .name-input-group {
                margin-bottom: 1.5rem;
            }

            .enter-btn {
                padding: 0.8rem 2rem;
                font-size: 0.9rem;
                width: 100%;
            }

            .section {
                padding: 1.25rem;
                padding-bottom: 5rem;
            }

            .section-content {
                max-width: 100%;
            }

            .section-icon {
                font-size: 2rem;
                margin-bottom: 1rem;
            }

            .section-title {
                font-size: 1.4rem;
            }

            .section-subtitle {
                font-size: 0.85rem;
                margin-bottom: 1.25rem;
            }

            .section-text {
                font-size: 0.95rem;
                line-height: 1.8;
                margin-bottom: 1rem;
            }

            .quote-box {
                padding: 1.25rem;
                margin-top: 1.25rem;
            }

            .quote-text {
                font-size: 1rem;
            }

            .animal {
                font-size: 1.25rem;
                opacity: 0.5;
            }

            /* Hide some animals on phone for cleaner look */
            .section .animal:nth-child(3),
            .section .animal:nth-child(4) {
                display: none;
            }

            .nav-arrow {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }

            .nav-arrow.prev { left: 0.5rem; }
            .nav-arrow.next { right: 0.5rem; }

            .nav-dots {
                bottom: 1rem;
                padding: 0.5rem 0.875rem;
                gap: 0.6rem;
            }

            .nav-dot {
                width: 7px;
                height: 7px;
            }

            .audio-btn {
                top: 1rem;
                right: 1rem;
                width: 40px;
                height: 40px;
                font-size: 1.1rem;
            }

            .scroll-hint {
                bottom: 3.5rem;
                font-size: 0.75rem;
            }

            .scroll-hint svg {
                width: 16px;
                height: 16px;
            }
        }

        /* ============================================
           RESPONSIVE - SMALL PHONE (< 380px)
           ============================================ */
        @media (max-width: 379px) {
            .landing-icon {
                font-size: 2rem;
            }

            .landing-title {
                font-size: 1.4rem;
            }

            .landing-subtitle {
                font-size: 0.85rem;
            }

            .name-input {
                padding: 0.75rem 0.875rem;
                font-size: 1rem;
            }

            .enter-btn {
                padding: 0.75rem 1.5rem;
                font-size: 0.85rem;
            }

            .section {
                padding: 1rem;
                padding-bottom: 4.5rem;
            }

            .section-icon {
                font-size: 1.75rem;
            }

            .section-title {
                font-size: 1.25rem;
            }

            .section-subtitle {
                font-size: 0.8rem;
            }

            .section-text {
                font-size: 0.9rem;
                line-height: 1.7;
            }

            .quote-text {
                font-size: 0.9rem;
            }

            .animal {
                font-size: 1rem;
            }

            .nav-arrow {
                width: 36px;
                height: 36px;
                font-size: 0.9rem;
            }

            .nav-dots {
                padding: 0.4rem 0.75rem;
                gap: 0.5rem;
            }

            .nav-dot {
                width: 6px;
                height: 6px;
            }

            .audio-btn {
                width: 36px;
                height: 36px;
                font-size: 1rem;
            }
        }

        /* ============================================
           LANDSCAPE MODE - Phone
           ============================================ */
        @media (max-height: 500px) and (orientation: landscape) {
            .landing-content {
                padding: 1rem;
            }

            .landing-icon {
                font-size: 2rem;
                margin-bottom: 0.5rem;
            }

            .landing-title {
                font-size: 1.3rem;
                margin-bottom: 0.25rem;
            }

            .landing-subtitle {
                font-size: 0.8rem;
                margin-bottom: 0.75rem;
            }

            .name-input-group {
                margin-bottom: 0.75rem;
            }

            .name-input {
                padding: 0.6rem 1rem;
                font-size: 1rem;
            }

            .enter-btn {
                padding: 0.6rem 1.5rem;
                font-size: 0.85rem;
            }

            .section {
                padding: 1rem 2rem;
                padding-bottom: 3rem;
            }

            .section-icon {
                font-size: 1.5rem;
                margin-bottom: 0.5rem;
            }

            .section-title {
                font-size: 1.2rem;
                margin-bottom: 0.25rem;
            }

            .section-subtitle {
                font-size: 0.75rem;
                margin-bottom: 0.75rem;
            }

            .section-text {
                font-size: 0.85rem;
                line-height: 1.6;
                margin-bottom: 0.5rem;
            }

            .quote-box {
                padding: 0.75rem;
                margin-top: 0.75rem;
            }

            .quote-text {
                font-size: 0.85rem;
            }

            .animal {
                display: none;
            }

            .nav-dots {
                bottom: 0.5rem;
            }

            .nav-arrow {
                width: 35px;
                height: 35px;
            }

            .audio-btn {
                top: 0.5rem;
                right: 0.5rem;
                width: 35px;
                height: 35px;
            }

            .scroll-hint {
                display: none !important;
            }
        }

        /* ============================================
           LANDSCAPE MODE - Tablet
           ============================================ */
        @media (min-height: 501px) and (max-height: 800px) and (orientation: landscape) {
            .section {
                padding: 1.5rem 3rem;
            }

            .section-content {
                max-width: 700px;
            }

            .section-icon {
                font-size: 2rem;
                margin-bottom: 0.75rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .section-text {
                font-size: 0.95rem;
                margin-bottom: 0.75rem;
            }
        }

        /* ============================================
           TOUCH DEVICE IMPROVEMENTS
           ============================================ */
        @media (hover: none) and (pointer: coarse) {
            /* Larger touch targets */
            .nav-arrow {
                min-width: 44px;
                min-height: 44px;
            }

            .nav-dot {
                min-width: 30px;
                min-height: 30px;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .nav-dot::after {
                content: '';
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: inherit;
            }

            .audio-btn {
                min-width: 44px;
                min-height: 44px;
            }

            .enter-btn {
                min-height: 48px;
            }

            /* Remove hover effects on touch */
            .enter-btn:hover,
            .nav-arrow:hover,
            .audio-btn:hover {
                transform: none;
            }

            .enter-btn:active {
                transform: scale(0.98);
            }

            .nav-arrow:active,
            .audio-btn:active {
                transform: scale(0.95);
            }
        }

        /* ============================================
           SAFE AREA (iPhone notch, etc.)
           ============================================ */
        @supports (padding: max(0px)) {
            .landing-content {
                padding-left: max(1.5rem, env(safe-area-inset-left));
                padding-right: max(1.5rem, env(safe-area-inset-right));
            }

            .section {
                padding-left: max(1.25rem, env(safe-area-inset-left));
                padding-right: max(1.25rem, env(safe-area-inset-right));
                padding-bottom: max(5rem, calc(env(safe-area-inset-bottom) + 4rem));
            }

            .nav-dots {
                bottom: max(1rem, calc(env(safe-area-inset-bottom) + 0.5rem));
            }

            .nav-arrow.prev {
                left: max(0.5rem, env(safe-area-inset-left));
            }

            .nav-arrow.next {
                right: max(0.5rem, env(safe-area-inset-right));
            }
        }

        /* ============================================
           HIGH DPI / RETINA DISPLAYS
           ============================================ */
        @media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
            .animal {
                /* Sharper emoji rendering */
                text-rendering: optimizeLegibility;
            }
        }

        /* ============================================
           REDUCED MOTION
           ============================================ */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }

            .horizontal-container {
                scroll-behavior: auto;
            }
        }

        /* ============================================
           DARK MODE SUPPORT (Optional)
           ============================================ */
        @media (prefers-color-scheme: dark) {
            /* Can be enabled if desired */
            /*
            :root {
                --bg-warm: #1a1814;
                --bg-soft: #252118;
                --bg-accent: #302a20;
                --text-dark: #e8e0d8;
                --text-medium: #b8b0a5;
                --text-light: #7a7368;
                --white: #1a1814;
            }
            */
        }

        /* ============================================
           PRINT STYLES
           ============================================ */
        @media print {
            .landing,
            .nav-dots,
            .nav-arrow,
            .audio-btn,
            .scroll-hint,
            .animal {
                display: none !important;
            }

            .horizontal-container {
                display: block !important;
                overflow: visible;
                height: auto;
            }

            .sections-wrapper {
                flex-direction: column;
            }

            .section {
                min-width: 100%;
                height: auto;
                page-break-after: always;
                padding: 2rem;
            }

            .section-content {
                opacity: 1;
                transform: none;
            }
        }
    </style>
</head>
<body>
    <!-- Audio Elements -->
    <audio id="bgMusic" loop preload="auto">
        <source src="{{ asset('audio/ambient-piano.mp3') }}" type="audio/mpeg">
    </audio>

    <!-- ============================================
         LANDING PAGE
         ============================================ -->
    <div class="landing" id="landing">
        <div class="landing-content">
            <div class="landing-icon">🌸</div>
            <h1 class="landing-title">Selamat Datang</h1>
            <p class="landing-subtitle">
                Ada sesuatu yang ingin kusampaikan.<br>
                Boleh aku tahu namamu?
            </p>
            
            <div class="name-input-group">
                <input 
                    type="text" 
                    class="name-input" 
                    id="nameInput" 
                    placeholder="Ketik namamu di sini..."
                    maxlength="30"
                    autocomplete="off"
                >
            </div>
            
            <button class="enter-btn" id="enterBtn" disabled>
                Lanjutkan →
            </button>
        </div>
    </div>

    <!-- ============================================
         MAIN HORIZONTAL SCROLL
         ============================================ -->
    <div class="horizontal-container" id="horizontalContainer">
        <div class="sections-wrapper" id="sectionsWrapper">
            
            <!-- Section 1: Greeting -->
            <section class="section section-1" data-index="0">
                <!-- Cute Animals -->
                <div class="animal cat" style="top: 15%; left: 10%;">🐱</div>
                <div class="animal bird" style="top: 20%; right: 15%;">🕊️</div>
                <div class="animal butterfly" style="bottom: 25%; left: 20%;">🦋</div>
                
                <div class="section-content">
                    <div class="section-icon">✨</div>
                    <h2 class="section-title">Hai, <span class="user-name" id="userName1">Kamu</span></h2>
                    <p class="section-subtitle">Sebuah ruang kecil untukmu</p>
                    <p class="section-text">
                        Terima kasih sudah mau meluangkan waktu untuk membuka ini. 
                        Ada beberapa hal yang ingin kusampaikan, dan aku harap kamu 
                        bisa membacanya dengan tenang.
                    </p>
                    <p class="section-text">
                        Geser ke kanan untuk melanjutkan →
                    </p>
                </div>
            </section>

            <!-- Section 2: Beauty -->
            <section class="section section-2" data-index="1">
                <!-- Cute Animals -->
                <div class="animal bunny" style="bottom: 15%; right: 10%;">🐰</div>
                <div class="animal butterfly" style="top: 25%; left: 15%;">🦋</div>
                <div class="animal sleeping" style="bottom: 20%; left: 10%;">😺
                    <span class="zzz" style="top: -10px; right: -15px;">💤</span>
                </div>
                
                <div class="section-content">
                    <div class="section-icon">🌷</div>
                    <h2 class="section-title">Yang Kulihat dari Dirimu</h2>
                    <p class="section-subtitle">Sebuah pengamatan tulus</p>
                    <p class="section-text">
                        Ada sesuatu yang <span class="highlight">istimewa</span> dalam caramu 
                        melihat dunia. Kebaikan hatimu, cara berpikirmu, semangatmu—semuanya 
                        membuat orang di sekitarmu merasa nyaman.
                    </p>
                    <p class="section-text">
                        Senyummu punya kekuatan yang mungkin tidak kamu sadari. 
                        Dan kehadiranmu... membawa ketenangan tersendiri.
                    </p>
                </div>
            </section>

            <!-- Section 3: Understanding -->
            <section class="section section-3" data-index="2">
                <!-- Cute Animals -->
                <div class="animal fish" style="top: 30%; right: 12%;">🐠</div>
                <div class="animal fish" style="top: 35%; right: 18%;">🐟</div>
                <div class="animal cat-walk" style="bottom: 8%; left: 0;">🐈</div>
                
                <div class="section-content">
                    <div class="section-icon">🍃</div>
                    <h2 class="section-title">Aku Tahu...</h2>
                    <p class="section-subtitle">Sebuah pemahaman</p>
                    <p class="section-text">
                        Hidup tidak selalu mudah, <span class="user-name" id="userName2">Kamu</span>. 
                        Ada hari-hari yang terasa berat, ada saat di mana kamu merasa lelah 
                        dengan segala tuntutan dan ekspektasi.
                    </p>
                    <p class="section-text">
                        Dan tidak apa-apa. Perasaanmu <span class="highlight">valid</span>. 
                        Kamu tidak harus selalu kuat.
                    </p>
                </div>
            </section>

            <!-- Section 4: Invitation -->
            <section class="section section-4" data-index="3">
                <!-- Cute Animals -->
                <div class="animal bird" style="top: 18%; left: 12%;">🐦</div>
                <div class="animal bunny" style="bottom: 18%; left: 15%;">🐇</div>
                <div class="animal butterfly" style="top: 30%; right: 10%;">🦋</div>
                <div class="animal sleeping" style="bottom: 12%; right: 15%;">🐶
                    <span class="zzz" style="top: -10px; right: -15px;">💤</span>
                </div>
                
                <div class="section-content">
                    <div class="section-icon">💌</div>
                    <h2 class="section-title">Sebuah Persembahan</h2>
                    <p class="section-subtitle">Dari hati yang tulus</p>
                    <p class="section-text">
                        Aku membuat ruang kecil ini sebagai tempat di mana kamu bisa 
                        sejenak <span class="highlight">beristirahat</span>. Tanpa tuntutan, 
                        tanpa ekspektasi—hanya ketenangan.
                    </p>
                    
                    <div class="quote-box">
                        <p class="quote-text">
                            "Seperti angin yang berbisik lembut,<br>
                            tanpa memaksa, hanya mengalir.<br>
                            Begitulah aku ingin hadir di hidupmu."
                        </p>
                    </div>
                </div>
            </section>

            <!-- Section 5: Hope -->
            <section class="section section-5" data-index="4">
                <!-- Cute Animals -->
                <div class="animal cat" style="top: 20%; right: 15%;">🐱</div>
                <div class="animal bird" style="top: 25%; left: 10%;">🕊️</div>
                <div class="animal bunny" style="bottom: 20%; right: 12%;">🐰</div>
                <div class="animal butterfly" style="bottom: 30%; left: 18%;">🦋</div>
                
                <div class="section-content">
                    <div class="section-icon">🌟</div>
                    <h2 class="section-title">Harapanku, <span class="user-name" id="userName3">Kamu</span></h2>
                    <p class="section-subtitle">Sebuah harapan sederhana</p>
                    <p class="section-text">
                        Semoga ruang ini bisa memberimu sedikit <span class="highlight">senyum</span>. 
                        Dan mungkin, jika kamu mau, kita bisa berbagi ketenangan itu suatu hari nanti.
                    </p>
                    <p class="section-text">
                        Tidak ada tekanan. Hanya sebuah undangan untuk percakapan yang lebih dalam.
                    </p>
                    <p class="section-text" style="margin-top: 1.5rem; font-style: italic; color: var(--text-light);">
                        Terima kasih sudah menjadi dirimu. 🌸
                    </p>
                </div>
            </section>

        </div>
    </div>

    <!-- Navigation -->
    <nav class="nav-dots" id="navDots">
        <button class="nav-dot active" data-index="0"></button>
        <button class="nav-dot" data-index="1"></button>
        <button class="nav-dot" data-index="2"></button>
        <button class="nav-dot" data-index="3"></button>
        <button class="nav-dot" data-index="4"></button>
    </nav>

    <button class="nav-arrow prev hidden" id="prevBtn">←</button>
    <button class="nav-arrow next" id="nextBtn">→</button>

    <!-- Scroll Hint -->
    <div class="scroll-hint" id="scrollHint">
        <span>Geser</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M5 12h14M12 5l7 7-7 7"/>
        </svg>
    </div>

    <!-- Audio Button -->
    <button class="audio-btn" id="audioBtn">🔇</button>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Elements
            const landing = document.getElementById('landing');
            const nameInput = document.getElementById('nameInput');
            const enterBtn = document.getElementById('enterBtn');
            const container = document.getElementById('horizontalContainer');
            const sections = document.querySelectorAll('.section');
            const navDots = document.getElementById('navDots');
            const dots = document.querySelectorAll('.nav-dot');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const scrollHint = document.getElementById('scrollHint');
            const audioBtn = document.getElementById('audioBtn');
            const bgMusic = document.getElementById('bgMusic');
            
            let currentSection = 0;
            let userName = '';
            let isPlaying = false;

            // Enable button when name is entered
            nameInput.addEventListener('input', function() {
                enterBtn.disabled = this.value.trim().length === 0;
            });

            // Enter main content
            enterBtn.addEventListener('click', function() {
                userName = nameInput.value.trim() || 'Kamu';
                
                // Update all user name placeholders
                document.querySelectorAll('.user-name').forEach(el => {
                    el.textContent = userName;
                });

                // Hide landing, show main content
                landing.classList.add('hidden');
                
                setTimeout(() => {
                    container.classList.add('active');
                    navDots.classList.add('visible');
                    prevBtn.classList.add('visible');
                    nextBtn.classList.add('visible');
                    scrollHint.classList.add('visible');
                    audioBtn.classList.add('visible');
                    
                    // Activate first section
                    sections[0].classList.add('active');
                    
                    // Hide scroll hint after 5 seconds
                    setTimeout(() => {
                        scrollHint.classList.remove('visible');
                    }, 5000);
                }, 800);
            });

            // Handle keyboard enter
            nameInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && !enterBtn.disabled) {
                    enterBtn.click();
                }
            });

            // Scroll handling
            function goToSection(index) {
                if (index < 0 || index >= sections.length) return;
                
                currentSection = index;
                const targetSection = sections[index];
                
                container.scrollTo({
                    left: targetSection.offsetLeft,
                    behavior: 'smooth'
                });

                updateNavigation();
            }

            function updateNavigation() {
                // Update dots
                dots.forEach((dot, i) => {
                    dot.classList.toggle('active', i === currentSection);
                });

                // Update arrows
                prevBtn.classList.toggle('hidden', currentSection === 0);
                nextBtn.classList.toggle('hidden', currentSection === sections.length - 1);

                // Update section active states
                sections.forEach((section, i) => {
                    section.classList.toggle('active', i === currentSection);
                });
            }

            // Navigation clicks
            dots.forEach(dot => {
                dot.addEventListener('click', () => {
                    goToSection(parseInt(dot.dataset.index));
                });
            });

            prevBtn.addEventListener('click', () => goToSection(currentSection - 1));
            nextBtn.addEventListener('click', () => goToSection(currentSection + 1));

            // Scroll detection
            let scrollTimeout;
            container.addEventListener('scroll', () => {
                clearTimeout(scrollTimeout);
                scrollTimeout = setTimeout(() => {
                    const scrollLeft = container.scrollLeft;
                    const sectionWidth = window.innerWidth;
                    const newSection = Math.round(scrollLeft / sectionWidth);
                    
                    if (newSection !== currentSection) {
                        currentSection = newSection;
                        updateNavigation();
                    }
                }, 100);
            });

            // Keyboard navigation
            document.addEventListener('keydown', (e) => {
                if (!container.classList.contains('active')) return;
                
                if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                    goToSection(currentSection + 1);
                } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                    goToSection(currentSection - 1);
                }
            });

            // Touch swipe support (already handled by scroll-snap)

            // Audio toggle
            bgMusic.volume = 0.15;
            
            audioBtn.addEventListener('click', () => {
                if (isPlaying) {
                    bgMusic.pause();
                    audioBtn.textContent = '🔇';
                } else {
                    bgMusic.play().catch(e => console.log('Audio:', e));
                    audioBtn.textContent = '🔊';
                }
                isPlaying = !isPlaying;
            });

            // Focus name input on load
            setTimeout(() => nameInput.focus(), 500);
        });
    </script>
</body>
</html>
