@extends('admin.layouts.app')

@section('title', 'Edit Blog')
@section('page_header', 'Edit Blog Post')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .note-editor.note-frame { border: 1px solid var(--border); border-radius: 8px; font-family: inherit; }
    .note-toolbar { background: #F8FAFC !important; border-bottom: 1px solid var(--border) !important; border-radius: 8px 8px 0 0 !important; }
    .note-btn { border-radius: 4px !important; }
    .btn-custom-tagline { background: #FFFDF5 !important; border: 1.5px solid #FCD34D !important; color: #92400E !important; font-weight: 700 !important; }
    .btn-custom-highlight { background: #FEF3C7 !important; border: 1.5px solid #F59E0B !important; color: #78350F !important; font-weight: 700 !important; }
</style>
@endsection

@section('content')
<div class="card" style="max-width: 900px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.2rem; font-weight: 700;">Edit Post #{{ $blog->id }}</h2>
        <a href="{{ route('admin.blogs.index') }}" class="btn-sm btn-secondary"><i class="fa-solid fa-arrow-left"></i> Back to List</a>
    </div>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin-left: 1.2rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="title">Blog Title *</label>
            <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $blog->title) }}" required>
        </div>

        <div class="form-group">
            <label for="description">Content / Description (Rich Text Editor) *</label>
            <textarea id="description" name="description" class="form-control" rows="12" required>{{ old('description', $blog->description) }}</textarea>
            <small style="color: var(--muted); display: block; margin-top: 0.5rem;">
                💡 <strong>Toolbar Guide:</strong> Click <strong style="color:#92400E;">[Tagline Box]</strong> to create a prominent quote box, <strong style="color:#78350F;">[Highlight Word]</strong> to highlight selected words, or <strong>[Link]</strong> to add URLs (all links automatically open in a new tab).
            </small>
        </div>

        <div class="form-group">
            <label for="image">Featured Cover Image</label>
            @if($blog->image)
                <div style="margin-bottom: 0.8rem;">
                    <img src="{{ asset($blog->image) }}" alt="" style="max-height: 120px; border-radius: 8px; border: 1px solid var(--border);">
                    <div style="font-size: 0.8rem; color: var(--muted);">Current Image</div>
                </div>
            @endif
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
            <small style="color: var(--muted);">Leave blank to keep current image. Supported formats: JPG, PNG, WEBP (Max 4MB)</small>
        </div>

        <div style="background: #FFFDF9; border: 1.5px solid #F5E8C7; border-radius: 8px; padding: 1.2rem; margin-bottom: 1.2rem;">
            <h3 style="font-size: 1rem; color: #92400E; font-weight: 700; margin-bottom: 0.8rem;"><i class="fa-solid fa-magnifying-glass-chart"></i> Search Engine Optimization (SEO)</h3>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="form-group">
                    <label for="seo_title">SEO Title (Max 60 chars recommended)</label>
                    <input type="text" id="seo_title" name="seo_title" class="form-control" value="{{ old('seo_title', $blog->seo_title ?? '') }}" placeholder="Defaults to blog title | Nexteck">
                </div>
                <div class="form-group">
                    <label for="focus_keyword">Focus Keyword</label>
                    <input type="text" id="focus_keyword" name="focus_keyword" class="form-control" value="{{ old('focus_keyword', $blog->focus_keyword ?? '') }}" placeholder="e.g. Custom Software Development UK">
                </div>
            </div>
            <div class="form-group">
                <label for="meta_description">Meta Description (Max 155 chars recommended)</label>
                <textarea id="meta_description" name="meta_description" class="form-control" rows="2" style="min-height:70px;" placeholder="Concise summary for search results...">{{ old('meta_description', $blog->meta_description ?? '') }}</textarea>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="form-group">
                    <label for="featured_image_alt">Featured Image ALT Text</label>
                    <input type="text" id="featured_image_alt" name="featured_image_alt" class="form-control" value="{{ old('featured_image_alt', $blog->featured_image_alt ?? '') }}" placeholder="Descriptive ALT text for image">
                </div>
                <div class="form-group">
                    <label for="author_name">Author Name</label>
                    <input type="text" id="author_name" name="author_name" class="form-control" value="{{ old('author_name', $blog->author_name ?? 'Nexteck Architecture & Advisory Team') }}">
                </div>
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="form-group" style="margin-bottom:0;">
                    <label for="secondary_keywords">Secondary Keywords</label>
                    <input type="text" id="secondary_keywords" name="secondary_keywords" class="form-control" value="{{ old('secondary_keywords', $blog->secondary_keywords ?? '') }}" placeholder="Comma separated keywords">
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label for="canonical_url">Custom Canonical URL (Optional)</label>
                    <input type="url" id="canonical_url" name="canonical_url" class="form-control" value="{{ old('canonical_url', $blog->canonical_url ?? '') }}" placeholder="Leave blank for automatic URL">
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="sort_order">Sort Order (Default is 1)</label>
            <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $blog->sort_order ?? 1) }}" min="1">
            <small style="color: var(--muted);">Blogs display in ascending order (1, 2, 3...)</small>
        </div>

        <div class="form-group" style="margin-top: 1.5rem;">
            <label style="display: flex; align-items: center; gap: 0.6rem; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $blog->is_active) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--primary);">
                <span>Active (visible on website frontend)</span>
            </label>
        </div>

        <div style="margin-top: 2rem; display: flex; gap: 1rem;">
            <button type="submit" class="btn-sm btn-primary" style="padding: 0.75rem 1.8rem; font-size: 0.95rem;"><i class="fa-solid fa-floppy-disk"></i> Update Blog Post</button>
            <a href="{{ route('admin.blogs.index') }}" class="btn-sm btn-secondary" style="padding: 0.75rem 1.5rem; font-size: 0.95rem;">Cancel</a>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
<script>
    $(document).ready(function() {
        // Custom Tagline Box Button
        var TaglineButton = function (context) {
            var ui = $.summernote.ui;
            var button = ui.button({
                className: 'btn-custom-tagline',
                contents: '<i class="fa-solid fa-quote-left"></i> Tagline Box',
                tooltip: 'Insert Highlighted Tagline / Quote Box',
                click: function () {
                    var selected = context.invoke('editor.getSelectedText') || 'Enter your key tagline or strategic quote here...';
                    var node = $('<blockquote class="blog-tagline">“' + selected + '”</blockquote>')[0];
                    context.invoke('editor.insertNode', node);
                }
            });
            return button.render();
        };

        // Custom Highlight Word Button
        var HighlightButton = function (context) {
            var ui = $.summernote.ui;
            var button = ui.button({
                className: 'btn-custom-highlight',
                contents: '<i class="fa-solid fa-highlighter"></i> Highlight Word',
                tooltip: 'Highlight Selected Words in Gold Accent',
                click: function () {
                    var selected = context.invoke('editor.getSelectedText');
                    if (selected) {
                        var node = $('<mark class="highlight-word">' + selected + '</mark>')[0];
                        context.invoke('editor.insertNode', node);
                    } else {
                        var node = $('<mark class="highlight-word">highlighted phrase</mark>')[0];
                        context.invoke('editor.insertNode', node);
                    }
                }
            });
            return button.render();
        };

        $('#description').summernote({
            placeholder: 'Write your full blog post content here... Use [Tagline Box] for quotes, [Highlight Word] for keywords, and [Link] to insert URLs.',
            tabsize: 2,
            height: 380,
            buttons: {
                taglineBox: TaglineButton,
                highlightWord: HighlightButton
            },
            toolbar: [
                ['custom', ['taglineBox', 'highlightWord']],
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', ['link', 'hr']],
                ['view', ['codeview', 'fullscreen']]
            ],
            styleTags: [
                'p',
                { title: 'Tagline Box', tag: 'blockquote', className: 'blog-tagline', value: 'blockquote' },
                'h2', 'h3', 'h4'
            ]
        });
    });
</script>
@endsection
