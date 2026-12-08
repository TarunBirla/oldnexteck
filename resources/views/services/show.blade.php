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
        .svc-detail-hero {
            background: linear-gradient(135deg, #000F24 0%, #001B3A 55%, #082142 100%);
            color: #FFFFFF;
            padding: 86px 0 74px;
            border-bottom: 3px solid var(--wp-spectrum-blue);
        }
        .svc-detail-hero h1 {
            font-size: clamp(2.1rem, 4.1vw, 3.3rem);
            color: #FFFFFF !important;
            margin: 0.75rem 0 1rem;
            max-width: 24ch;
        }
        .svc-detail-hero .lead {
            color: #CBD5E1;
            font-size: 1.08rem;
            line-height: 1.65;
            max-width: 66ch;
            margin-bottom: 1.85rem;
        }
        .svc-band {
            padding: 4.25rem 0;
        }
        .svc-band.soft {
            background: var(--wp-bg-light);
            border-top: 1px solid var(--wp-border-subtle);
            border-bottom: 1px solid var(--wp-border-subtle);
        }
        .svc-band h2 {
            font-size: clamp(1.55rem, 2.8vw, 2.1rem);
            color: var(--wp-navy-900);
            margin-bottom: 0.85rem;
        }
        .svc-two-col {
            display: grid;
            grid-template-columns: 1.75fr 1fr;
            gap: 2.75rem;
            align-items: start;
        }
        .svc-ps-grid {
            display: grid;
            gap: 1.25rem;
            margin-top: 1.5rem;
        }
        .svc-ps-card {
            background: #FFFFFF;
            border: 1px solid var(--wp-border);
            border-radius: var(--wp-radius-md);
            padding: 1.5rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
        }
        .svc-ps-label {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.45rem;
        }
        .svc-feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.25rem;
            margin-top: 1.5rem;
        }
        .svc-box {
            background: #FFFFFF;
            border: 1px solid var(--wp-border);
            border-radius: var(--wp-radius-md);
            padding: 1.5rem;
        }
        .svc-box h3 {
            font-size: 1.08rem;
            color: var(--wp-navy-900);
            margin-bottom: 0.5rem;
        }
        .svc-box p {
            font-size: 0.92rem;
            color: var(--wp-text-body);
            line-height: 1.6;
            margin: 0;
        }
        .svc-tech-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
            margin-top: 1rem;
        }
        .svc-tech-pill {
            padding: 0.5rem 1rem;
            border-radius: 999px;
            background: #FFFFFF;
            border: 1px solid var(--wp-border);
            font-size: 0.86rem;
            font-weight: 600;
            color: var(--wp-navy-900);
        }
        .svc-faq-list {
            display: grid;
            gap: 0.9rem;
            margin-top: 1.5rem;
        }
        .svc-faq-item {
            background: #FFFFFF;
            border: 1px solid var(--wp-border);
            border-radius: var(--wp-radius-md);
            padding: 1.25rem 1.4rem;
        }
        .svc-faq-item summary {
            font-weight: 700;
            color: var(--wp-navy-900);
            cursor: pointer;
            font-size: 1rem;
        }
        .svc-faq-item p {
            margin: 0.75rem 0 0;
            color: var(--wp-text-body);
            font-size: 0.93rem;
            line-height: 1.6;
        }
        .svc-sidebar {
            background: #FFFFFF;
            border: 1px solid var(--wp-border);
            border-radius: var(--wp-radius-md);
            padding: 2rem;
            box-shadow: var(--wp-shadow-card);
            position: sticky;
            top: 96px;
        }
        @media (max-width: 960px) {
            .svc-two-col, .svc-ps-card {
                grid-template-columns: 1fr;
            }
            .svc-sidebar {
                position: static;
            }
        }
    </style>
</head>
<body>
    @include('partials.header')

    <header class="svc-detail-hero">
        <div class="wp-wrap">
            <x-seo.breadcrumbs :items="$breadcrumbs" :dark="true" />
            <span class="wp-eyebrow on-navy"><span class="wp-dot"></span> {{ $service['badge'] }}</span>
            <h1>{{ $service['h1'] }}</h1>
            <p class="lead">{{ $service['hero_subtitle'] }}</p>
            <div style="display:flex; gap:1rem; flex-wrap:wrap;">
                <a href="{{ route('landing') }}#book" class="btn-wp btn-wp-primary btn-wp-lg">
                    Book a Free Strategy Call <i class="fa-solid fa-arrow-right" style="margin-left:6px;"></i>
                </a>
                <a href="{{ route('assessment.index') }}" class="btn-wp btn-wp-ghost-light btn-wp-lg">
                    Take 2-Minute Health Check
                </a>
            </div>
        </div>
    </header>

    <main>
        <section class="svc-band">
            <div class="wp-wrap svc-two-col">
                <div>
                    <h2>Service Overview &amp; Commercial Scope</h2>
                    <p style="font-size:1rem; line-height:1.7; color:var(--wp-text-body); margin-bottom:2rem;">
                        {{ $service['overview'] }}
                    </p>

                    <h2>Business Problems We Solve</h2>
                    <div class="svc-ps-grid">
                        @foreach($service['problems_solutions'] as $pair)
                            <div class="svc-ps-card">
                                <div>
                                    <span class="svc-ps-label" style="color:#B91C1C;">Operational Challenge</span>
                                    <p style="margin:0; font-size:0.92rem; color:var(--wp-text-body); line-height:1.55;">{{ $pair['problem'] }}</p>
                                </div>
                                <div>
                                    <span class="svc-ps-label" style="color:#0F766E;">Nexteck Architecture Solution</span>
                                    <p style="margin:0; font-size:0.92rem; color:var(--wp-navy-900); font-weight:500; line-height:1.55;">{{ $pair['solution'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <aside class="svc-sidebar">
                    <span class="wp-eyebrow"><span class="wp-dot"></span> Advisory &amp; Delivery</span>
                    <h3 style="font-size:1.25rem; margin-bottom:0.65rem; color:var(--wp-navy-900);">Request a {{ $service['name'] }} Scope</h3>
                    <p style="font-size:0.92rem; color:var(--wp-text-body); line-height:1.55; margin-bottom:1.35rem;">
                        Speak directly with Nexteck's senior engineering &amp; architecture team. Protected by a mutual NDA from day one.
                    </p>
                    <ul style="list-style:none; padding:0; margin:0 0 1.5rem; display:grid; gap:0.6rem; font-size:0.86rem; color:var(--wp-text-body);">
                        <li><i class="fa-solid fa-check" style="color:#10B981; margin-right:6px;"></i> UK Primary &bull; USA &amp; UAE Delivery</li>
                        <li><i class="fa-solid fa-check" style="color:#10B981; margin-right:6px;"></i> 100% Client IP Ownership</li>
                        <li><i class="fa-solid fa-check" style="color:#10B981; margin-right:6px;"></i> Vendor-Neutral Architecture</li>
                    </ul>
                    <a href="{{ route('landing') }}#book" class="btn-wp btn-wp-primary" style="width:100%; justify-content:center;">
                        Schedule Strategy Call <i class="fa-solid fa-arrow-right" style="margin-left:6px;"></i>
                    </a>
                    <a href="tel:+447879175585" class="btn-wp btn-wp-outline" style="width:100%; justify-content:center; margin-top:0.75rem;">
                        <i class="fa-solid fa-phone" style="margin-right:6px;"></i> +44 (0)78 7917 5585
                    </a>
                </aside>
            </div>
        </section>

        <section class="svc-band soft">
            <div class="wp-wrap">
                <h2>Key Capabilities &amp; Governance Benefits</h2>
                <div class="svc-feature-grid">
                    @foreach($service['features'] as $feat)
                        <div class="svc-box">
                            <h3>{{ $feat['title'] }}</h3>
                            <p>{{ $feat['desc'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top:3rem;">
                    <h2>Verified Technology Stack &amp; Ecosystem</h2>
                    <div class="svc-tech-list">
                        @foreach($service['tech_stack'] as $tech)
                            <span class="svc-tech-pill">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="svc-band">
            <div class="wp-wrap">
                <h2>Our 4-Stage Delivery Process</h2>
                <div class="svc-feature-grid">
                    @foreach($service['process'] as $step)
                        <div class="svc-box">
                            <span class="wp-badge wp-badge-blue" style="margin-bottom:0.65rem;">Stage {{ $step['step'] }}</span>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        @if(!empty($service['faqs']))
        <section class="svc-band soft">
            <div class="wp-wrap">
                <h2>Frequently Asked Questions</h2>
                <div class="svc-faq-list">
                    @foreach($service['faqs'] as $faq)
                        <details class="svc-faq-item">
                            <summary>{{ $faq['q'] }}</summary>
                            <p>{{ $faq['a'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <section class="svc-band">
            <div class="wp-wrap">
                <h2>Related Services &amp; Industry Sectors</h2>
                <div class="svc-feature-grid">
                    @foreach($relatedServices as $rel)
                        <div class="svc-box">
                            <h3>{{ $rel['name'] }}</h3>
                            <p style="margin-bottom:1rem;">{{ Str::limit($rel['desc'], 120) }}</p>
                            <a href="{{ $rel['url'] }}" style="font-weight:700; font-size:0.88rem; color:var(--wp-blue); text-decoration:none;">
                                Explore {{ $rel['name'] }} <i class="fa-solid fa-arrow-right" style="font-size:0.78rem;"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
                <div style="margin-top:1.75rem; display:flex; gap:0.75rem; flex-wrap:wrap; align-items:center;">
                    <span style="font-weight:700; font-size:0.88rem; color:var(--wp-navy-900);">Relevant Sectors:</span>
                    @foreach($service['related_industries'] ?? [] as $indSlug)
                        <a href="{{ route('industries.show', $indSlug) }}" class="svc-tech-pill" style="text-decoration:none;">
                            {{ ucwords(str_replace('-', ' ', $indSlug)) }}
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')
</body>
</html>
