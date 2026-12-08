@extends('admin.layouts.app')

@section('title', 'SEO Health & Metadata')
@section('page_header', 'SEO Health Dashboard & Metadata Management')

@section('content')
<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:1rem; margin-bottom:1.5rem;">
    <div class="card" style="margin-bottom:0;">
        <div style="font-size:0.82rem; color:var(--muted); font-weight:600;">Total Indexable Pages</div>
        <div style="font-size:2rem; font-weight:800; color:var(--primary); margin-top:0.35rem;">{{ $audit['total_indexable_pages'] }}</div>
        <div style="font-size:0.78rem; color:var(--muted); margin-top:0.25rem;">{{ $audit['service_pages_count'] }} services &bull; {{ $audit['industry_pages_count'] }} industries &bull; {{ $audit['blog_pages_count'] }} blogs</div>
    </div>
    <div class="card" style="margin-bottom:0;">
        <div style="font-size:0.82rem; color:var(--muted); font-weight:600;">Blog SEO Completion</div>
        <div style="font-size:2rem; font-weight:800; color:#059669; margin-top:0.35rem;">{{ $audit['blog_seo_completion'] }}%</div>
        <div style="font-size:0.78rem; color:var(--muted); margin-top:0.25rem;">Industries: {{ $audit['industry_seo_completion'] }}%</div>
    </div>
    <div class="card" style="margin-bottom:0;">
        <div style="font-size:0.82rem; color:var(--muted); font-weight:600;">Sitemap &amp; Robots</div>
        <div style="font-size:1rem; font-weight:700; color:#059669; margin-top:0.5rem;">{{ $audit['sitemap_status'] }}</div>
        <div style="font-size:0.8rem; color:var(--muted); margin-top:0.25rem;">Robots: {{ $audit['robots_status'] }}</div>
    </div>
    <div class="card" style="margin-bottom:0;">
        <div style="font-size:0.82rem; color:var(--muted); font-weight:600;">Analytics &amp; Search Console</div>
        <div style="font-size:0.86rem; margin-top:0.45rem; display:grid; gap:0.25rem;">
            <span>GA4: <strong style="color:{{ $audit['ga4_configured'] ? '#059669' : '#D97706' }};">{{ $audit['ga4_configured'] ? 'Configured' : 'Not Set' }}</strong></span>
            <span>GTM: <strong style="color:{{ $audit['gtm_configured'] ? '#059669' : '#64748B' }};">{{ $audit['gtm_configured'] ? 'Configured' : 'Optional' }}</strong></span>
            <span>GSC Meta: <strong style="color:{{ $audit['gsc_configured'] ? '#059669' : '#64748B' }};">{{ $audit['gsc_configured'] ? 'Set' : 'Verified via DNS/HTML' }}</strong></span>
        </div>
    </div>
</div>

<div class="card">
    <h2 style="font-size:1.15rem; font-weight:700; margin-bottom:1rem;">Technical SEO Audit Checks</h2>
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(230px, 1fr)); gap:1rem;">
        <div style="padding:1rem; background:#F8FAFC; border:1px solid var(--border); border-radius:8px;">
            <div style="font-weight:700; font-size:0.9rem;">Missing SEO Titles</div>
            <div style="font-size:1.4rem; font-weight:800; color:{{ count($audit['missing_titles']) === 0 ? '#059669' : '#DC2626' }};">{{ count($audit['missing_titles']) }}</div>
        </div>
        <div style="padding:1rem; background:#F8FAFC; border:1px solid var(--border); border-radius:8px;">
            <div style="font-weight:700; font-size:0.9rem;">Missing Meta Descriptions</div>
            <div style="font-size:1.4rem; font-weight:800; color:{{ count($audit['missing_descriptions']) === 0 ? '#059669' : '#DC2626' }};">{{ count($audit['missing_descriptions']) }}</div>
        </div>
        <div style="padding:1rem; background:#F8FAFC; border:1px solid var(--border); border-radius:8px;">
            <div style="font-weight:700; font-size:0.9rem;">Missing H1 Tags</div>
            <div style="font-size:1.4rem; font-weight:800; color:{{ count($audit['missing_h1']) === 0 ? '#059669' : '#DC2626' }};">{{ count($audit['missing_h1']) }}</div>
        </div>
        <div style="padding:1rem; background:#F8FAFC; border:1px solid var(--border); border-radius:8px;">
            <div style="font-weight:700; font-size:0.9rem;">Missing Image ALT Attributes</div>
            <div style="font-size:1.4rem; font-weight:800; color:{{ count($audit['missing_alt']) === 0 ? '#059669' : '#DC2626' }};">{{ count($audit['missing_alt']) }}</div>
        </div>
        <div style="padding:1rem; background:#F8FAFC; border:1px solid var(--border); border-radius:8px;">
            <div style="font-weight:700; font-size:0.9rem;">Missing Canonical URLs</div>
            <div style="font-size:1.4rem; font-weight:800; color:{{ count($audit['missing_canonical']) === 0 ? '#059669' : '#DC2626' }};">{{ count($audit['missing_canonical']) }}</div>
        </div>
        <div style="padding:1rem; background:#F8FAFC; border:1px solid var(--border); border-radius:8px;">
            <div style="font-weight:700; font-size:0.9rem;">Pages Marked Noindex</div>
            <div style="font-size:1.4rem; font-weight:800; color:var(--text);">{{ count($audit['noindex_pages']) }}</div>
        </div>
    </div>
    <div style="margin-top:1rem; display:flex; gap:0.75rem; flex-wrap:wrap;">
        <a href="{{ url('/sitemap.xml') }}" target="_blank" class="btn-sm btn-secondary"><i class="fa-solid fa-sitemap"></i> View Live sitemap.xml</a>
        <a href="{{ url('/robots.txt') }}" target="_blank" class="btn-sm btn-secondary"><i class="fa-solid fa-robot"></i> View Live robots.txt</a>
        <a href="{{ url('/llms.txt') }}" target="_blank" class="btn-sm btn-secondary"><i class="fa-solid fa-brain"></i> View Live llms.txt</a>
    </div>
</div>

<div class="card">
    <h2 style="font-size:1.15rem; font-weight:700; margin-bottom:1rem;">Page-Level SEO Metadata Manager</h2>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Page</th>
                    <th>URL</th>
                    <th>Status</th>
                    <th>Focus Keyword</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($editablePages as $routeKey => $info)
                    @php $ov = $savedOverrides->get($routeKey); @endphp
                    <tr>
                        <td><strong>{{ $info['name'] }}</strong></td>
                        <td><code>{{ $info['url'] }}</code></td>
                        <td>
                            @if($ov)
                                <span class="badge badge-success">Custom Override</span>
                            @else
                                <span class="badge badge-secondary">Default / Config</span>
                            @endif
                        </td>
                        <td>{{ $ov?->focus_keyword ?? 'Default mapped' }}</td>
                        <td>
                            <a href="{{ route('admin.seo.edit', $routeKey) }}" class="btn-sm btn-primary">
                                <i class="fa-solid fa-pen-to-square"></i> Edit SEO
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h2 style="font-size:1.15rem; font-weight:700; margin-bottom:0.75rem;">20 Recommended Blog Topic Drafts (Unpublished Editorial Backlog)</h2>
    <p style="font-size:0.88rem; color:var(--muted); margin-bottom:1rem;">Review and assign topics before creating posts in the Blog Manager.</p>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Topic Title Draft</th>
                    <th>Content Cluster</th>
                    <th>Target Keyword</th>
                </tr>
            </thead>
            <tbody>
                @foreach($blogTopics as $idx => $topic)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td><strong>{{ $topic['topic'] }}</strong></td>
                        <td>{{ $topic['cluster'] }}</td>
                        <td><code>{{ $topic['keyword'] }}</code></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
