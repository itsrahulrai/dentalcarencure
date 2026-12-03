@extends('layouts.admin')

@section('title', $blog->exists ? 'Edit Blog: ' . Str::limit($blog->title, 40) : 'Create New Blog Post')

@push('styles')
<style>
    .note-editor.note-frame.fullscreen {
        position: fixed !important;
        inset: 0 !important;
        z-index: 1095 !important;
        background: #ffffff !important;
        border-radius: 0 !important;
        display: flex !important;
        flex-direction: column !important;
    }
    .note-editor.note-frame.fullscreen .note-editing-area,
    .note-editor.note-frame.fullscreen .note-editable {
        background: #ffffff !important;
    }
    .segmented-tabs {
        background: #f1f5f9;
        padding: 4px;
        border-radius: 10px;
        display: inline-flex;
        flex-wrap: wrap;
        gap: 4px;
    }
    .segmented-tabs .nav-link {
        color: #475569;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 600;
        border: 0;
        transition: all 0.15s ease;
    }
    .segmented-tabs .nav-link:hover {
        color: #0f172a;
    }
    .segmented-tabs .nav-link.active {
        background: #ffffff;
        color: #0284c7;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
    }
    .note-editor.note-frame {
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        overflow: hidden;
    }
    .note-editor .note-toolbar {
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }
    .note-editable img {
        max-width: 100% !important;
        height: auto !important;
    }
    .seo-preview-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
    }
    .seo-preview-title {
        color: #1a0dab;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.3;
        margin-bottom: 2px;
    }
    .seo-preview-url {
        color: #006621;
        font-size: 12px;
        margin-bottom: 4px;
        word-break: break-all;
    }
    .seo-preview-desc {
        color: #4d5156;
        font-size: 12.5px;
        line-height: 1.45;
    }
    .publish-status-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
    }
    .card-accent-blue,
    .card-accent-orange {
        position: relative;
        overflow: hidden;
    }
    .card-accent-blue::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: #0284c7;
    }
    .card-accent-orange::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: #f97316;
    }
</style>
@endpush

@section('content')
<form action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($blog->exists)
        @method('PUT')
    @endif

    {{-- Top Header Bar --}}
    <div class="card mb-4">
        <div class="card-body px-4 py-3 d-flex flex-wrap flex-md-nowrap justify-content-between align-items-center gap-3">
            <div style="min-width: 0;">
                <a href="{{ route('admin.blogs.index') }}" class="text-muted small text-decoration-none d-inline-flex align-items-center gap-1 mb-1">
                    <i class="fa-solid fa-arrow-left"></i> Back to Blog Posts
                </a>
                <h2 class="h4 fw-bold mb-0" style="letter-spacing:-0.02em;">
                    {{ $blog->exists ? 'Edit Blog: ' . $blog->title : 'Create New Blog Post' }}
                </h2>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                @if ($blog->exists)
                    <a href="{{ url('/' . $blog->slug) }}" target="_blank" class="btn btn-sm btn-light border text-secondary px-3 py-2">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live
                    </a>
                @endif
                <button type="submit" class="btn btn-sm btn-orange px-3 py-2 shadow-sm">
                    <i class="fa-solid fa-floppy-disk me-1"></i> {{ $blog->exists ? 'Update' : 'Submit' }}
                </button>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Left Main Column --}}
        <div class="col-lg-8">
            {{-- Card 1: Post Details --}}
            <div class="card card-accent-blue mb-4">
                <div class="card-header py-3 px-4">
                    <h6 class="mb-0 fw-bold"><i class="fa-regular fa-pen-to-square me-2 text-primary"></i>Post Details</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Blog Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="blog-title" value="{{ old('title', $blog->title) }}" class="form-control form-control-lg fs-6" placeholder="e.g. 7 Essential Tips for Dental Implant Recovery" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">URL Slug <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted small">{{ url('/') }}/</span>
                            <input type="text" name="slug" id="blog-slug" value="{{ old('slug', $blog->slug) }}" class="form-control" placeholder="dental-implant-recovery-tips" required>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold small">Short Excerpt <span class="text-muted fw-normal">(shown on /blog listing)</span></label>
                        <textarea name="excerpt" rows="3" class="form-control" placeholder="Write a concise 1–2 sentence summary of this article...">{{ old('excerpt', $blog->excerpt) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Card 2: Content Editor --}}
            <div class="card mb-4">
                <div class="card-header py-3 px-4">
                    <h6 class="mb-0 fw-bold"><i class="fa-regular fa-newspaper me-2 text-primary"></i>Blog Content</h6>
                </div>

                <div class="card-body p-4">
                    <textarea name="body_html" id="body_html" class="d-none">{{ old('body_html', $blog->body_html) }}</textarea>
                    <div id="summernote-editor"></div>
                </div>
            </div>
        </div>

        {{-- Right Sidebar Column --}}
        <div class="col-lg-4">
            {{-- Publish Settings --}}
            <div class="card card-accent-orange mb-4">
                <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
                    <span class="fw-bold small text-uppercase text-muted" style="letter-spacing:0.04em;">Publish Settings</span>
                    <span class="badge {{ old('is_published', $blog->is_published) ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                        {{ old('is_published', $blog->is_published) ? 'Published' : 'Draft' }}
                    </span>
                </div>
                <div class="card-body p-4">
                    <div class="publish-status-box d-flex justify-content-between align-items-center mb-3">
                        <label class="form-check-label fw-semibold small mb-0" for="is_published">Publish on Website</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $blog->is_published) ? 'checked' : '' }}>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Publish Date</label>
                        <input type="date" name="published_at" value="{{ old('published_at', optional($blog->published_at)->format('Y-m-d') ?? date('Y-m-d')) }}" class="form-control form-control-sm">
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold small">Featured Image</label>
                        <div class="mb-2 text-center border rounded-3 p-2 bg-light {{ $blog->image ? '' : 'd-none' }}" id="featuredPreviewWrap">
                            <img src="{{ $blog->image ? asset($blog->image) : '' }}" id="featuredPreviewImg" alt="" class="img-fluid rounded-2" style="max-height:150px;object-fit:cover;">
                        </div>
                        <input type="file" name="image_file" id="featuredFileInput" class="form-control form-control-sm mb-2" accept="image/*">
                        <input type="text" name="image" value="{{ old('image', $blog->image) }}" class="form-control form-control-sm text-muted" placeholder="images/your-blog.jpg">
                    </div>
                </div>
            </div>

            {{-- SEO Settings + Live Google Preview --}}
            <div class="card">
                <div class="card-header py-3 px-4 fw-bold small text-uppercase text-muted" style="letter-spacing:0.04em;">
                    <i class="fa-solid fa-magnifying-glass me-1 text-primary"></i> SEO &amp; Search Preview
                </div>
                <div class="card-body p-4">
                    <div class="seo-preview-box mb-3">
                        <div class="text-muted mb-1" style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;">Google Preview</div>
                        <div class="seo-preview-title" id="seoPreviewTitle">{{ old('meta_title', $blog->meta_title) ?: ($blog->title ?: 'Blog Post Title') }}</div>
                        <div class="seo-preview-url" id="seoPreviewUrl">{{ url('/') }}/{{ old('slug', $blog->slug) ?: 'your-post-slug' }}</div>
                        <div class="seo-preview-desc" id="seoPreviewDesc">{{ old('meta_description', $blog->meta_description) ?: 'Meta description will appear here in search results...' }}</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Meta Title</label>
                        <input type="text" name="meta_title" id="seoMetaTitle" value="{{ old('meta_title', $blog->meta_title) }}" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Meta Description</label>
                        <textarea name="meta_description" id="seoMetaDesc" rows="3" class="form-control form-control-sm">{{ old('meta_description', $blog->meta_description) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Meta Keywords</label>
                        <textarea name="meta_keywords" rows="2" class="form-control form-control-sm">{{ old('meta_keywords', $blog->meta_keywords) }}</textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold small">Canonical URL <span class="text-muted fw-normal">(auto)</span></label>
                        <input type="text" name="canonical_url" id="canonicalUrl" value="{{ old('canonical_url', $blog->canonical_url) }}" class="form-control form-control-sm" placeholder="Auto-generated from slug">
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
$(function() {
    const assetBase = @json(rtrim(asset(''), '/') . '/');
    function toAbsoluteEditorHtml(html) {
        if (!html) return '';
        return html.replace(/(<img[^>]+src=["'])(?!https?:\/\/|data:|\/\/)\/?([^"']+)(["'])/gi, function(_, pre, path, post) {
            return pre + assetBase + path + post;
        });
    }
    function toRelativeSavedHtml(html) {
        if (!html) return '';
        const escaped = assetBase.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        return html.replace(new RegExp('(<img[^>]+src=["\'])' + escaped, 'gi'), '$1');
    }

    $('#summernote-editor').summernote({
        height: 460,
        callbacks: {
            onChange: function(contents) {
                $('#body_html').val(toRelativeSavedHtml(contents));
            }
        }
    });
    $('#summernote-editor').summernote('code', toAbsoluteEditorHtml($('#body_html').val()));

    $('form').on('submit', function() {
        $('#body_html').val(toRelativeSavedHtml($('#summernote-editor').summernote('code')));
    });

    @if (!$blog->exists)
    $('#blog-title').on('input', function() {
        let slug = $(this).val().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        $('#blog-slug').val(slug).trigger('input');
    });
    @endif

    // Live Google SEO preview & Auto Canonical URL
    const baseUrl = @json(url('/') . '/');
    const canonicalDomain = 'https://dentalcarencure.com/';
    let canonicalTouched = {{ !empty(old('canonical_url', $blog->canonical_url)) ? 'true' : 'false' }};

    $('#canonicalUrl').on('input', function() {
        canonicalTouched = $(this).val().trim().length > 0;
    });

    $('#seoMetaTitle, #blog-title').on('input', function() {
        const val = $('#seoMetaTitle').val().trim() || $('#blog-title').val().trim() || 'Blog Post Title';
        $('#seoPreviewTitle').text(val);
    });
    $('#blog-slug').on('input', function() {
        const s = $(this).val().trim();
        $('#seoPreviewUrl').text(baseUrl + (s || 'your-post-slug'));
        if (!canonicalTouched) {
            $('#canonicalUrl').val(s ? canonicalDomain + s : '');
        }
    });
    $('#seoMetaDesc').on('input', function() {
        $('#seoPreviewDesc').text($(this).val().trim() || 'Meta description will appear here in search results...');
    });

    // Live featured image preview
    $('#featuredFileInput').on('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(ev) {
            $('#featuredPreviewImg').attr('src', ev.target.result);
            $('#featuredPreviewWrap').removeClass('d-none');
        };
        reader.readAsDataURL(file);
    });
});
</script>
@endpush
