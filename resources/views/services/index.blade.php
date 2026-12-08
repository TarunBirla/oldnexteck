<!DOCTYPE html>
<html lang="en-GB">
<head>
    <x-seo.meta :seo="$seo" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/nexteck-theme.css') }}">
    <x-seo.schema :schemas="$schemas" :custom-schema="$seo['custom_schema'] ?? null" />

    <style>
        .svc-hero {
            background: linear-gradient(135deg, #000F24 0%, #001B3A 55%, #082142 100%);
            color: #FFFFFF;
            padding: 88px 0 74px;
            border-bottom: 3px solid var(--wp-spectrum-blue);
        }
        .svc-hero h1 {
            font-size: clamp(2.1rem, 4vw, 3.25rem);
            color: #FFFFFF !important;
            margin: 0.75rem 0 1rem;
        }
        .svc-hero p {
            color: #CBD5E1;
            max-width: 68ch;
            font-size: 1.08rem;
            line-height: 1.65;
        }
        .svc-section {
            padding: 4.5rem 0;
            background: var(--wp-bg-light);
        }
        .svc-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
            gap: 1.75rem;
        }
        .svc-card {
            background: #FFFFFF;
            border: 1px solid var(--wp-border);
            border-radius: var(--wp-radius-md);
            padding: 2rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: var(--wp-shadow-xs);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }
        .svc-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--wp-shadow-lg);
            border-color: rgba(56, 35, 86, 0.35);
        }
        .svc-card h2 {
            font-size: 1.32rem;
            color: var(--wp-navy-900);
            margin: 0.75rem 0 0.75rem;
        }
        .svc-card p {
            color: var(--wp-text-body);
            font-size: 0.94rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        .svc-cta-box {
            margin-top: 3.5rem;
            background: #000F24;
            color: #FFFFFF;
            border-radius: var(--wp-radius-lg);
            padding: 2.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.5rem;
        }
        .svc-cta-box h2 {
            color: #FFFFFF;
            font-size: 1.65rem;
            margin-bottom: 0.5rem;
        }
        .svc-cta-box p {
            color: #CBD5E1;
            margin: 0;
            max-width: 60ch;
        }
    </style>
</head>
<body>
    @include('partials.header')

    <header class="svc-hero">
        <div class="wp-wrap">
            <x-seo.breadcrumbs :items="$breadcrumbs" :dark="true" />
            <span class="wp-eyebrow on-navy"><span class="wp-dot"></span> UK, USA &amp; UAE Enterprise Capabilities</span>
            <h1>Software Development, AI &amp; IT Consulting Services</h1>
            <p>
                Nexteck builds client-owned custom software, practical AI workflows, ERP and CRM integrations, and resilient cyber security foundations for growing enterprises.
            </p>
        </div>
    </header>

    <main class="svc-section">
        <div class="wp-wrap">
            <div class="svc-grid">
                @foreach($services as $svc)
                    <article class="svc-card">
                        <div>
                            <span class="wp-badge wp-badge-blue">{{ $svc['badge'] }}</span>
                            <h2>
                                <a href="{{ $svc['url'] }}" style="color:inherit; text-decoration:none;">{{ $svc['name'] }}</a>
                            </h2>
                            <p>{{ $svc['summary'] }}</p>
                        </div>
                        <div>
                            <a href="{{ $svc['url'] }}" style="font-weight:700; font-size:0.9rem; color:var(--wp-blue); text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                                Explore {{ $svc['name'] }} <i class="fa-solid fa-arrow-right" style="font-size:0.8rem;"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="svc-cta-box">
                <div>
                    <h2>Not sure which technical roadmap fits your priorities?</h2>
                    <p>Start with a free 45-minute Architecture &amp; AI Strategy Call or take our 2-minute Technology Health Check under mutual NDA.</p>
                </div>
                <div style="display:flex; gap:1rem; flex-wrap:wrap;">
                    <a href="{{ route('landing') }}#book" class="btn-wp btn-wp-primary">
                        Book Strategy Call <i class="fa-solid fa-arrow-right" style="margin-left:5px;"></i>
                    </a>
                    <a href="{{ route('assessment.index') }}" class="btn-wp btn-wp-ghost-light">
                        Run Free Health Check
                    </a>
                </div>
            </div>
        </div>
    </main>

    @include('partials.footer')
</body>
</html>
