@extends('admin.layouts.app')

@section('title', 'Edit SEO Metadata')
@section('page_header', 'Edit Page SEO: ' . $pageName)

@section('content')
<div class="card" style="max-width: 920px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
        <div>
            <h2 style="font-size:1.2rem; font-weight:700;">{{ $pageName }}</h2>
            <small style="color:var(--muted);">Route Key: <code>{{ $routeKey }}</code> &bull; URL: <code>{{ $pageUrl }}</code></small>
        </div>
        <a href="{{ route('admin.seo.index') }}" class="btn-sm btn-secondary"><i class="fa-solid fa-arrow-left"></i> Back to SEO Dashboard</a>
    </div>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin-left:1.2rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.seo.update', $routeKey) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="page_name">Page Label *</label>
            <input type="text" id="page_name" name="page_name" class="form-control" value="{{ old('page_name', $pageName) }}" required>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
            <div class="form-group">
                <label for="seo_title">SEO Title (Target <= 60 characters)</label>
                <input type="text" id="seo_title" name="seo_title" class="form-control" value="{{ old('seo_title', $record?->seo_title) }}" placeholder="Leave blank to use default">
            </div>
            <div class="form-group">
                <label for="focus_keyword">Focus Keyword</label>
                <input type="text" id="focus_keyword" name="focus_keyword" class="form-control" value="{{ old('focus_keyword', $record?->focus_keyword) }}">
            </div>
        </div>

        <div class="form-group">
            <label for="meta_description">Meta Description (Target <= 155 characters)</label>
            <textarea id="meta_description" name="meta_description" class="form-control" rows="2" style="min-height:70px;">{{ old('meta_description', $record?->meta_description) }}</textarea>
        </div>

        <div class="form-group">
            <label for="secondary_keywords">Secondary Keywords (Comma separated)</label>
            <input type="text" id="secondary_keywords" name="secondary_keywords" class="form-control" value="{{ old('secondary_keywords', $record?->secondary_keywords) }}">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
            <div class="form-group">
                <label for="canonical_url">Canonical URL</label>
                <input type="url" id="canonical_url" name="canonical_url" class="form-control" value="{{ old('canonical_url', $record?->canonical_url) }}" placeholder="https://www.thenexteck.com{{ $pageUrl }}">
            </div>
            <div class="form-group">
                <label for="meta_robots">Meta Robots</label>
                <input type="text" id="meta_robots" name="meta_robots" class="form-control" value="{{ old('meta_robots', $record?->meta_robots ?? config('seo.defaults.robots')) }}">
            </div>
        </div>

        <hr style="border:0; border-top:1px solid var(--border); margin:1.5rem 0;">

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
            <div class="form-group">
                <label for="og_title">Open Graph Title</label>
                <input type="text" id="og_title" name="og_title" class="form-control" value="{{ old('og_title', $record?->og_title) }}">
            </div>
            <div class="form-group">
                <label for="og_image">Open Graph Image Path/URL</label>
                <input type="text" id="og_image" name="og_image" class="form-control" value="{{ old('og_image', $record?->og_image) }}" placeholder="images/nexteck-og.png">
            </div>
        </div>

        <div class="form-group">
            <label for="og_description">Open Graph Description</label>
            <textarea id="og_description" name="og_description" class="form-control" rows="2" style="min-height:70px;">{{ old('og_description', $record?->og_description) }}</textarea>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
            <div class="form-group">
                <label for="twitter_title">Twitter Title</label>
                <input type="text" id="twitter_title" name="twitter_title" class="form-control" value="{{ old('twitter_title', $record?->twitter_title) }}">
            </div>
            <div class="form-group">
                <label for="twitter_image">Twitter Image Path/URL</label>
                <input type="text" id="twitter_image" name="twitter_image" class="form-control" value="{{ old('twitter_image', $record?->twitter_image) }}">
            </div>
        </div>

        <div class="form-group">
            <label for="twitter_description">Twitter Description</label>
            <textarea id="twitter_description" name="twitter_description" class="form-control" rows="2" style="min-height:70px;">{{ old('twitter_description', $record?->twitter_description) }}</textarea>
        </div>

        <div style="display:grid; grid-template-columns:1fr 2fr; gap:1rem;">
            <div class="form-group">
                <label for="schema_type">Schema Type</label>
                <input type="text" id="schema_type" name="schema_type" class="form-control" value="{{ old('schema_type', $record?->schema_type ?? 'WebPage') }}">
            </div>
            <div class="form-group" style="display:flex; align-items:center; padding-top:1.4rem;">
                <label style="display:flex; align-items:center; gap:0.6rem; cursor:pointer; margin:0;">
                    <input type="checkbox" name="is_indexable" value="1" {{ old('is_indexable', $record ? $record->is_indexable : true) ? 'checked' : '' }} style="width:18px; height:18px;">
                    <span>Allow search indexing &amp; include in sitemap.xml</span>
                </label>
            </div>
        </div>

        <div class="form-group">
            <label for="custom_json_ld">Custom JSON-LD (Optional, validated before saving &amp; output)</label>
            <textarea id="custom_json_ld" name="custom_json_ld" class="form-control" rows="4" style="font-family:monospace; font-size:0.86rem;">{{ old('custom_json_ld', $record?->custom_json_ld) }}</textarea>
        </div>

        <div style="display:flex; gap:1rem; margin-top:1.5rem;">
            <button type="submit" class="btn-sm btn-primary" style="padding:0.75rem 1.8rem; font-size:0.95rem;"><i class="fa-solid fa-floppy-disk"></i> Save SEO Settings</button>
            <a href="{{ route('admin.seo.index') }}" class="btn-sm btn-secondary" style="padding:0.75rem 1.5rem; font-size:0.95rem;">Cancel</a>
        </div>
    </form>
</div>
@endsection
