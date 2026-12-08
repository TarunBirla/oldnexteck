<!-- Nexteck Enterprise Footer System -->
<style>
    .wp-footer {
        background: var(--wp-navy-950, #000F24);
        color: #94A3B8;
        padding: 5.5rem 0 2.5rem;
        position: relative;
        font-family: var(--wp-font-body, 'Inter', sans-serif);
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }

    /* Nexteck Spectrum Top Border Bar */
    .wp-footer-spectrum {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, 
            var(--wp-spectrum-blue, #0072CE) 0%, 
            var(--wp-spectrum-teal, #00A3AD) 20%, 
            var(--wp-spectrum-green, #78BE20) 40%, 
            var(--wp-spectrum-yellow, #FFB81C) 60%, 
            var(--wp-spectrum-pink, #E4007C) 80%, 
            var(--wp-spectrum-purple, #72246C) 100%
        );
    }

    .wp-foot-grid {
        display: grid;
        grid-template-columns: 1.8fr 1fr 1fr 1fr 1.2fr;
        gap: 2.5rem;
        margin-bottom: 4rem;
    }

    .wp-foot-col .wp-foot-heading,
    .wp-foot-col h4 {
        color: #FFFFFF;
        font-family: var(--wp-font-display, 'Plus Jakarta Sans', sans-serif);
        font-size: 0.84rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        margin-bottom: 1.5rem;
        position: relative;
        display: inline-block;
    }
    .wp-foot-col .wp-foot-heading::after,
    .wp-foot-col h4::after {
        content: "";
        position: absolute;
        bottom: -6px;
        left: 0;
        width: 24px;
        height: 2px;
        background: var(--wp-blue, #382356);
    }

    .wp-foot-links {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .wp-foot-links a {
        color: #94A3B8 !important;
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .wp-foot-links a:hover {
        color: #FFFFFF !important;
        transform: translateX(3px);
    }

    /* Nexteck Logo in Footer: Lowercase 'nexteck' + Apex Chevrons */
    .wp-foot-logo-brand {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        text-decoration: none;
        color: #FFFFFF;
        margin-bottom: 0.35rem;
        transition: opacity 0.2s ease;
    }
    .wp-foot-logo-brand:hover {
        opacity: 0.9;
    }
    .wp-foot-brand-text {
        font-family: var(--wp-font-display, 'Plus Jakarta Sans', Arial, sans-serif);
        font-size: 1.85rem;
        font-weight: 800;
        color: #FFFFFF;
        letter-spacing: -0.04em;
        line-height: 1;
    }
    .wp-foot-brand-dots {
        display: inline-flex;
        align-items: center;
        margin-top: -1px;
    }
    .wp-foot-brand-dots svg {
        transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .wp-foot-logo-brand:hover .wp-foot-brand-dots svg {
        transform: translateX(3px);
    }

    .wp-foot-brand-desc {
        margin: 1.25rem 0;
        font-size: 0.92rem;
        line-height: 1.65;
        color: #94A3B8;
        max-width: 40ch;
    }

    .wp-foot-meta {
        font-size: 0.84rem;
        color: #64748B;
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }
    .wp-foot-meta span {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .wp-foot-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        padding-top: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.25rem;
        font-size: 0.84rem;
        color: #64748B;
    }

    .wp-foot-bottom a {
        color: #64748B;
        text-decoration: none;
        transition: color 0.2s;
    }
    .wp-foot-bottom a:hover {
        color: #CBD5E1;
    }

    /* Floating Pill Quick-Action CTA - Collapsed by default, expands on hover */
    .wp-sticky-cta {
        position: fixed;
        bottom: 1.75rem;
        left: 1.75rem;
        right: auto;
        z-index: 999;
        font-family: var(--wp-font-display, 'Plus Jakarta Sans', sans-serif);
    }
    .wp-sticky-cta .wp-sticky-cta-link {
        background: rgba(0, 15, 36, 0.95);
        color: #FFFFFF;
        padding: 0.55rem 0.95rem;
        border-radius: var(--wp-radius-pill, 9999px);
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        box-shadow: 0 12px 32px -6px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(0, 114, 206, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        text-decoration: none;
        cursor: pointer;
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        white-space: nowrap;
    }
    .wp-sticky-cta:hover .wp-sticky-cta-link,
    .wp-sticky-cta:focus-within .wp-sticky-cta-link {
        padding: 0.65rem 1.15rem;
        gap: 0.9rem;
        transform: translateY(-2px);
        box-shadow: 0 20px 42px -6px rgba(0, 0, 0, 0.65), 0 0 0 1px rgba(0, 114, 206, 0.6);
        border-color: rgba(56, 189, 248, 0.4);
    }
    .wp-sticky-cta .cta-label {
        font-size: 0.86rem;
        font-weight: 600;
        color: #F8FAFC;
        white-space: nowrap;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .wp-sticky-cta .cta-pulse-dot {
        width: 8px;
        height: 8px;
        min-width: 8px;
        border-radius: 50%;
        background: #10B981;
        box-shadow: 0 0 8px #10B981;
        flex-shrink: 0;
    }
    .wp-sticky-cta .cta-cal-icon {
        color: #38BDF8;
        font-size: 0.85rem;
        flex-shrink: 0;
    }
    .wp-sticky-cta .cta-short-title {
        color: #F8FAFC;
        font-weight: 700;
    }
    /* Collapsible extra info - expands smoothly on hover */
    .wp-sticky-cta .cta-extra-info {
        max-width: 0;
        opacity: 0;
        overflow: hidden;
        display: inline-block;
        white-space: nowrap;
        color: #CBD5E1;
        font-weight: 400;
        transition: max-width 0.35s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.25s ease;
    }
    .wp-sticky-cta:hover .cta-extra-info,
    .wp-sticky-cta:focus-within .cta-extra-info {
        max-width: 220px;
        opacity: 1;
        margin-left: 2px;
    }
    .wp-sticky-cta .cta-extra-info b {
        color: #FFFFFF;
        font-weight: 600;
    }
    /* Collapsible action button - expands smoothly on hover */
    .wp-sticky-cta .btn-cta-action {
        background: var(--wp-blue, #382356);
        color: #FFFFFF !important;
        padding: 0;
        max-width: 0;
        opacity: 0;
        overflow: hidden;
        border-radius: var(--wp-radius-pill, 9999px);
        text-decoration: none;
        font-weight: 700;
        font-size: 0.84rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        white-space: nowrap;
        pointer-events: none;
        transition: max-width 0.35s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.25s ease, padding 0.35s ease, background 0.2s ease;
    }
    .wp-sticky-cta:hover .btn-cta-action,
    .wp-sticky-cta:focus-within .btn-cta-action {
        max-width: 140px;
        opacity: 1;
        padding: 0.48rem 1rem;
        pointer-events: auto;
    }
    .wp-sticky-cta .btn-cta-action:hover {
        background: #26163D;
    }

    @media (max-width: 640px) {
        .wp-sticky-cta {
            bottom: max(1.2rem, env(safe-area-inset-bottom, 16px));
            left: 1rem;
            right: auto;
            max-width: calc(100vw - 2rem);
        }
        .wp-sticky-cta .wp-sticky-cta-link {
            padding: 0.48rem 0.82rem;
            gap: 0.45rem;
            max-width: 100%;
        }
        .wp-sticky-cta .cta-label {
            font-size: 0.76rem;
        }
        .wp-sticky-cta:hover .btn-cta-action,
        .wp-sticky-cta:focus-within .btn-cta-action {
            padding: 0.4rem 0.75rem;
            font-size: 0.76rem;
        }
    }

    @media (max-width: 1140px) {
        .wp-foot-grid {
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
        }
    }

    @media (max-width: 640px) {
        .wp-foot-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        .wp-foot-bottom {
            flex-direction: column;
            text-align: center;
            gap: 0.75rem;
        }
    }
</style>

<footer class="wp-footer">
    <!-- Nexteck Spectrum Line Accent -->
    <div class="wp-footer-spectrum" aria-hidden="true"></div>

    <div class="wp-wrap">
        <div class="wp-foot-grid">
            <!-- Brand & Headquarters Info -->
            <div class="wp-foot-col">
                <a class="wp-foot-logo-brand" href="{{ route('home') }}" aria-label="Nexteck Home">
                    <span class="wp-foot-brand-text">nexteck</span>
                    <span class="wp-foot-brand-dots" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" class="flex-shrink-0">
                            <path d="M5 4L11 12L5 20" stroke="#38BDF8" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M12 4L18 12L12 20" stroke="#00D4FF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </a>

                <p class="wp-foot-brand-desc">
                    Enterprise Software Architecture &amp; Technology Strategy Consultancy in London. Delivering bespoke software platforms, end-to-end IT audits, and actionable AI roadmaps for UK enterprises and growing businesses.
                </p>

                <div class="wp-foot-meta">
                    <span><i class="fa-solid fa-location-dot" style="color:#38BDF8; width:18px;"></i> Headquarters: London, United Kingdom</span>
                    <span><i class="fa-solid fa-globe" style="color:#00A3AD; width:18px;"></i> Global Sourcing: UK, Europe &amp; Asia-Pacific</span>
                    <span><i class="fa-solid fa-handshake-angle" style="color:#FFB81C; width:18px;"></i> Multi-Tier Partner &amp; OEM Sourcing Ecosystem</span>
                </div>
            </div>

            <!-- Capabilities & Solutions -->
            <div class="wp-foot-col">
                <p class="wp-foot-heading">Services &amp; Solutions</p>
                <div class="wp-foot-links">
                    <a href="{{ route('services.index') }}">All Software &amp; IT Services</a>
                    <a href="{{ route('services.show', 'custom-software-development') }}">Custom Software Development</a>
                    <a href="{{ route('services.show', 'ai-development') }}">AI Development &amp; Integration</a>
                    <a href="{{ route('services.show', 'business-automation') }}">Business Process Automation</a>
                    <a href="{{ route('services.show', 'erp-development') }}">Custom ERP Development</a>
                    <a href="{{ route('services.show', 'crm-development') }}">CRM Development</a>
                    <a href="{{ route('services.show', 'system-integration') }}">Enterprise System Integration</a>
                    <a href="{{ route('services.show', 'it-consulting') }}">IT Consulting &amp; Strategy</a>
                </div>
            </div>

            <!-- Our Partners (The 7 Partners) -->
            <div class="wp-foot-col">
                <p class="wp-foot-heading">Industries &amp; Tools</p>
                <div class="wp-foot-links">
                    <a href="{{ route('industries.index') }}">All Industry Sectors</a>
                    <a href="{{ route('industries.show', 'banking-fintech') }}">Banking &amp; Financial Services</a>
                    <a href="{{ route('industries.show', 'manufacturing') }}">Manufacturing &amp; Plants</a>
                    <a href="{{ route('industries.show', 'logistics-supply-chain') }}">Logistics &amp; Supply Chain</a>
                    <a href="{{ route('industries.show', 'e-commerce') }}">Retail &amp; E-commerce</a>
                    <a href="{{ route('assessment.index') }}">Technology Health Check</a>
                    <a href="{{ route('calculator.index') }}">Automation ROI Calculator</a>
                    <a href="{{ route('blogs.index') }}">Insights &amp; Whitepapers</a>
                </div>
            </div>

            <!-- Cyber Security Solutions (5 Core Pillars) -->
            <div class="wp-foot-col">
                <p class="wp-foot-heading">Cyber Security</p>
                <div class="wp-foot-links">
                    <a href="{{ route('cybersecurity.index') }}">Protect from Cyber Threats</a>
                    <a href="{{ route('cybersecurity.index') }}#audit">End-to-End System Audit</a>
                    <a href="{{ route('cybersecurity.index') }}#certification">Cyber Essentials Certification</a>
                    <a href="{{ route('cybersecurity.index') }}#defences">Strengthen Your Defences</a>
                    <a href="{{ route('cybersecurity.index') }}#why-us">Why Choose Nexteck</a>
                    <a href="{{ route('cybersecurity.index') }}#audit-form">Book Security Audit</a>
                    <a href="{{ route('privacy-policy') }}">Privacy &amp; Data Security</a>
                </div>
            </div>

            <!-- Direct Contact & Engagement -->
            <div class="wp-foot-col">
                <p class="wp-foot-heading">Connect With Us</p>
                <div class="wp-foot-links">
                    <a href="{{ route('landing') }}#book" style="color:#38BDF8 !important; font-weight:700;">
                        Schedule Strategy Call <i class="fa-solid fa-arrow-right" style="font-size:0.8rem; margin-left:4px;"></i>
                    </a>
                    <a href="mailto:info@nexteck.co.uk" class="wp-foot-link">
                        <i class="fa-solid fa-envelope" style="color:#38BDF8; width:18px;"></i> info@nexteck.co.uk
                    </a>
                    <a href="tel:+447879175585" class="wp-foot-link">
                        <i class="fa-solid fa-phone" style="color:#10B981; width:18px;"></i> +44 (0)78 7917 5585
                    </a>
                    <div style="margin-top:1rem; padding:0.9rem 1rem; background:rgba(255,255,255,0.04); border-radius:8px; border:1px solid rgba(255,255,255,0.08); font-size:0.8rem; line-height:1.45; color:#94A3B8;">
                        <i class="fa-solid fa-shield-halved" style="color:#FFB81C; margin-right:6px;"></i> All client conversations are protected by a signed mutual Non-Disclosure Agreement (NDA).
                    </div>
                </div>
            </div>
        </div>

        <!-- Foot Bottom Legal -->
        <div class="wp-foot-bottom">
            <span>&copy; {{ date('Y') }} Nexteck Consulting Ltd. All rights reserved. Registered in England &amp; Wales.</span>
            <div style="display:flex; gap:1.5rem; align-items:center;">
                <a href="{{ route('privacy-policy') }}">Privacy Policy</a>
                <span aria-hidden="true">&bull;</span>
                <span>Nexteck Cyber Security &bull; Trusted. Certified. Ready.</span>
            </div>
        </div>
    </div>
</footer>

<!-- Nexteck Floating Sticky Quick Action Pill (Compact badge, expands smoothly on hover) -->
<aside class="wp-sticky-cta" id="wpStickyCta" aria-label="Quick Action">
    <a href="{{ route('landing') }}#book" class="wp-sticky-cta-link" title="Click to view availability or book call">
        <div class="cta-label">
            <span class="cta-pulse-dot" aria-hidden="true"></span>
            <i class="fa-solid fa-calendar-check cta-cal-icon"></i>
            <span class="cta-short-title">Q4 Slots Open</span>
            <span class="cta-extra-info">: <b>4 of 6 Remaining</b></span>
        </div>
        <span class="btn-cta-action">
            Book Consultation <i class="fa-solid fa-arrow-right" style="font-size:0.75rem;"></i>
        </span>
    </a>
</aside>

@include('components.engagement-modals')

<script>
(function() {
    if (window.__nxtConversionTrackingBound) return;
    window.__nxtConversionTrackingBound = true;

    function fireGaEvent(name, params) {
        if (typeof window.gtag === 'function') {
            window.gtag('event', name, params || {});
        }
    }

    document.addEventListener('click', function(e) {
        const link = e.target.closest('a');
        if (!link) return;
        const href = link.getAttribute('href') || '';
        if (href.startsWith('tel:')) {
            fireGaEvent('phone_click', { link_url: href, page_path: window.location.pathname });
        } else if (href.startsWith('mailto:')) {
            fireGaEvent('email_click', { link_url: href, page_path: window.location.pathname });
        } else if (href.includes('wa.me') || href.includes('whatsapp')) {
            fireGaEvent('whatsapp_click', { link_url: href, page_path: window.location.pathname });
        } else if (href.includes('#book') || href.includes('/landing')) {
            fireGaEvent('consultation_cta_click', { link_text: (link.textContent || '').trim().slice(0, 60), page_path: window.location.pathname });
        }
    });

    document.addEventListener('submit', function(e) {
        const form = e.target;
        if (!form || !form.id) return;
        if (form.id === 'leadForm' || form.id === 'nxtStrategyForm') {
            fireGaEvent('generate_lead', { form_id: form.id, page_path: window.location.pathname });
        } else if (form.id.toLowerCase().includes('audit') || form.id.toLowerCase().includes('cyber')) {
            fireGaEvent('quote_or_audit_submit', { form_id: form.id, page_path: window.location.pathname });
        }
    });
})();
</script>
