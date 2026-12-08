<!DOCTYPE html>
<html lang="en-GB">
<head>
    @php
        $seo = [
            'title' => 'Page Not Found (404) | Nexteck',
            'description' => 'The requested page could not be found on Nexteck. Explore our custom software development, AI automation, cyber security, and IT consulting services.',
            'robots' => 'noindex, follow',
            'canonical' => url('/'),
        ];
    @endphp
    <x-seo.meta :seo="$seo" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/nexteck-theme.css') }}">

    <style>
        .err-section {
            min-height: 72vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5rem 1.5rem;
            background: linear-gradient(135deg, #000F24 0%, #082142 100%);
            color: #FFFFFF;
            text-align: center;
        }
        .err-card {
            max-width: 720px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            padding: 3rem 2.25rem;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
        }
        .err-code {
            display: inline-block;
            padding: 0.35rem 1rem;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.15);
            color: #38BDF8;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.08em;
            margin-bottom: 1.25rem;
        }
        .err-card h1 {
            font-size: clamp(2rem, 4vw, 2.85rem);
            color: #FFFFFF;
            margin-bottom: 1rem;
        }
        .err-card p {
            color: #CBD5E1;
            font-size: 1.05rem;
            line-height: 1.65;
            margin-bottom: 2rem;
        }
        .err-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.85rem;
        }
        .err-link-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.78rem 1.35rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.92rem;
            text-decoration: none;
            transition: background 0.2s ease, border-color 0.2s ease;
        }
        .err-link-secondary:hover {
            background: rgba(56, 189, 248, 0.18);
            border-color: #38BDF8;
        }
    </style>
</head>
<body>
    @include('partials.header')

    <main class="err-section">
        <div class="err-card">
            <span class="err-code">HTTP 404 &bull; PAGE NOT FOUND</span>
            <h1>This page has moved or no longer exists.</h1>
            <p>
                We could not locate the URL you requested. Use the links below to explore Nexteck's software development, AI integration, cyber security, and enterprise IT consulting solutions.
            </p>
            <div class="err-links">
                <a href="{{ route('home') }}" class="btn-wp btn-wp-primary">
                    <i class="fa-solid fa-house"></i> Return to Homepage
                </a>
                <a href="{{ route('services.index') }}" class="err-link-secondary">
                    <i class="fa-solid fa-layer-group"></i> Explore Technology Services
                </a>
                <a href="{{ route('industries.index') }}" class="err-link-secondary">
                    <i class="fa-solid fa-industry"></i> Browse Industries
                </a>
                <a href="{{ route('cybersecurity.index') }}" class="err-link-secondary">
                    <i class="fa-solid fa-shield-halved"></i> Cyber Security Solutions
                </a>
                <a href="{{ route('blogs.index') }}" class="err-link-secondary">
                    <i class="fa-solid fa-newspaper"></i> Read Executive Insights
                </a>
                <a href="{{ route('landing') }}#book" class="err-link-secondary">
                    <i class="fa-solid fa-calendar-check"></i> Book Strategy Call
                </a>
            </div>
        </div>
    </main>

    @include('partials.footer')
</body>
</html>
