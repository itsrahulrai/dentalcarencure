@extends('layouts.admin')

@section('title', $page->exists ? 'Edit Page: ' . $page->title : 'Create New Page')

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
<form action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($page->exists)
        @method('PUT')
    @endif

    {{-- Top Header Bar --}}
    <div class="card mb-4">
        <div class="card-body px-4 py-3 d-flex flex-wrap flex-md-nowrap justify-content-between align-items-center gap-3">
            <div style="min-width: 0;">
                <a href="{{ route('admin.pages.index') }}" class="text-muted small text-decoration-none d-inline-flex align-items-center gap-1 mb-1">
                    <i class="fa-solid fa-arrow-left"></i> Back to Pages
                </a>
                <h2 class="h4 fw-bold mb-0" style="letter-spacing:-0.02em;">
                    {{ $page->exists ? 'Edit Page: ' . $page->title : 'Create New Page' }}
                </h2>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                @if ($page->exists)
                    <a href="{{ $page->slug === 'home' ? url('/') : url('/' . $page->slug) }}" target="_blank" class="btn btn-sm btn-light border text-secondary px-3 py-2">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> View Live Page
                    </a>
                @endif
                <button type="submit" class="btn btn-sm btn-orange px-3 py-2 shadow-sm">
                    <i class="fa-solid fa-floppy-disk me-1"></i> {{ $page->exists ? 'Update' : 'Submit' }}
                </button>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            {{-- Card 1: Page Details --}}
            <div class="card card-accent-blue mb-4">
                <div class="card-header py-3 px-4">
                    <h6 class="mb-0 fw-bold"><i class="fa-regular fa-file-lines me-2 text-primary"></i>Page Details</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Page Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="page-title" value="{{ old('title', $page->title) }}" class="form-control" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold small">URL Slug <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted small">{{ url('/') }}/</span>
                            <input type="text" name="slug" id="page-slug" value="{{ old('slug', $page->slug) }}" class="form-control" {{ $page->slug === 'home' ? 'readonly' : '' }} required>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 2: Content Editor (hidden for Home, Team, Blog & Contact Us pages) --}}
            @if (in_array($page->slug, ['home', 'team', 'blog', 'contact-us']))
                <div class="card mb-4">
                    <div class="card-header py-3 px-4">
                        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-wand-magic-sparkles me-2 text-primary"></i>Dynamic Page Sections</h6>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted small mb-3">
                            @if ($page->slug === 'contact-us')
                                Contact Us content, Google Map, and Enquiry Form are rendered directly from Blade code to protect the form and map. You can update clinic Address, Phone, and Email from <strong>Site Settings</strong> and view submitted enquiries in <strong>Inquiries</strong>.
                            @else
                                This page's layout is managed dynamically to protect its design. You can update its content from:
                            @endif
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            @if ($page->slug === 'contact-us')
                                <a href="{{ route('admin.settings.index') }}" class="btn btn-sm btn-light border text-dark">
                                    <i class="fa-solid fa-sliders me-1 text-info"></i> Site Settings (Address / Phone / Email)
                                </a>
                                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-light border text-dark">
                                    <i class="fa-solid fa-envelope me-1 text-primary"></i> Inquiries
                                </a>
                            @else
                                <a href="{{ route('admin.blogs.index') }}" class="btn btn-sm btn-light border text-dark">
                                    <i class="fa-solid fa-newspaper me-1 text-success"></i> Blogs
                                </a>
                                <a href="{{ route('admin.doctors.index') }}" class="btn btn-sm btn-light border text-dark">
                                    <i class="fa-solid fa-user-doctor me-1 text-primary"></i> Doctors / Team
                                </a>
                                <a href="{{ route('admin.settings.index') }}" class="btn btn-sm btn-light border text-dark">
                                    <i class="fa-solid fa-sliders me-1 text-info"></i> Site Settings
                                </a>
                                <a href="{{ route('admin.patient-speaks.index') }}" class="btn btn-sm btn-light border text-dark">
                                    <i class="fa-solid fa-video me-1 text-warning"></i> Patient Speaks
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <div class="card mb-4">
                    <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h6 class="mb-0 fw-bold"><i class="fa-regular fa-file-lines me-2 text-primary"></i>{{ $page->slug === 'aboutus' ? 'About Us Content' : 'Page Content' }}</h6>
                        @if ($page->slug === 'aboutus')
                            <a href="{{ route('admin.doctors.index') }}" class="small text-decoration-none fw-semibold">
                                <i class="fa-solid fa-user-doctor me-1"></i>Manage Meet Our Doctors &rarr;
                            </a>
                        @endif
                    </div>

                    <div class="card-body p-4">
                        <textarea name="body_html" id="body_html" class="d-none">{{ old('body_html', $editorBody ?? $page->body_html) }}</textarea>
                        <div id="summernote-editor"></div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card card-accent-orange mb-4">
                <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
                    <span class="fw-bold small text-uppercase text-muted" style="letter-spacing:0.04em;">Publish &amp; Navigation</span>
                    <span class="badge {{ old('is_published', $page->is_published) ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                        {{ old('is_published', $page->is_published) ? 'Published' : 'Draft' }}
                    </span>
                </div>
                <div class="card-body p-4">
                    <div class="publish-status-box d-flex justify-content-between align-items-center mb-3">
                        <label class="form-check-label fw-semibold small mb-0" for="is_published">Publish on Website</label>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $page->is_published) ? 'checked' : '' }}>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Active Navbar Highlight</label>
                        <select name="current_page" class="form-select form-select-sm">
                            @foreach (['home', 'about', 'services', 'gallery', 'tour', 'implants', 'tourism', 'contact', 'blog'] as $nav)
                                <option value="{{ $nav }}" {{ old('current_page', $page->current_page) === $nav ? 'selected' : '' }}>{{ ucfirst($nav) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="in_sitemap" id="in_sitemap" value="1" {{ old('in_sitemap', $page->in_sitemap) ? 'checked' : '' }}>
                        <label class="form-check-label small" for="in_sitemap">Include in sitemap.xml</label>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold small">Sitemap Priority</label>
                        <input type="text" name="sitemap_priority" value="{{ old('sitemap_priority', $page->sitemap_priority ?: '0.80') }}" class="form-control form-control-sm">
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header py-3 px-4 fw-bold small text-uppercase text-muted" style="letter-spacing:0.04em;">
                    <i class="fa-solid fa-magnifying-glass me-1 text-primary"></i> SEO &amp; Search Preview
                </div>
                <div class="card-body p-4">
                    <div class="seo-preview-box mb-3">
                        <div class="text-muted mb-1" style="font-size:10.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;">Google Preview</div>
                        <div class="seo-preview-title" id="seoPreviewTitle">{{ old('meta_title', $page->meta_title) ?: ($page->title ?: 'Page Title') }}</div>
                        <div class="seo-preview-url" id="seoPreviewUrl">{{ $page->slug === 'home' ? url('/') : url('/' . (old('slug', $page->slug) ?: 'page-slug')) }}</div>
                        <div class="seo-preview-desc" id="seoPreviewDesc">{{ old('meta_description', $page->meta_description) ?: 'Meta description will appear here in search results...' }}</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Meta Title</label>
                        <input type="text" name="meta_title" id="seoMetaTitle" value="{{ old('meta_title', $page->meta_title) }}" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Meta Description</label>
                        <textarea name="meta_description" id="seoMetaDesc" rows="3" class="form-control form-control-sm">{{ old('meta_description', $page->meta_description) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Meta Keywords</label>
                        <textarea name="meta_keywords" rows="2" class="form-control form-control-sm">{{ old('meta_keywords', $page->meta_keywords) }}</textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold small">Canonical URL <span class="text-muted fw-normal">(auto)</span></label>
                        <input type="text" name="canonical_url" id="canonicalUrl" value="{{ old('canonical_url', $page->canonical_url) }}" class="form-control form-control-sm" placeholder="Auto-generated from slug">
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
    @if (!in_array($page->slug, ['home', 'team', 'blog']))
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
    @endif

    const baseUrl = @json(url('/') . '/');
    const canonicalDomain = 'https://dentalcarencure.com';
    let canonicalTouched = {{ !empty(old('canonical_url', $page->canonical_url)) ? 'true' : 'false' }};

    @if (!$page->exists)
    let slugTouched = false;
    $('#page-slug').on('input', function() {
        slugTouched = $(this).val().trim().length > 0;
    });
    $('#page-title').on('input', function() {
        if (!slugTouched) {
            const slug = $(this).val().toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
            $('#page-slug').val(slug).trigger('input');
            slugTouched = false;
        }
    });
    @endif

    $('#canonicalUrl').on('input', function() {
        canonicalTouched = $(this).val().trim().length > 0;
    });

    $('#seoMetaTitle, #page-title').on('input', function() {
        const val = $('#seoMetaTitle').val().trim() || $('#page-title').val().trim() || 'Page Title';
        $('#seoPreviewTitle').text(val);
    });
    $('#page-slug').on('input', function() {
        const s = $(this).val().trim();
        $('#seoPreviewUrl').text(s === 'home' ? @json(url('/')) : (baseUrl + (s || 'page-slug')));
        if (!canonicalTouched) {
            $('#canonicalUrl').val(s ? (s === 'home' ? canonicalDomain : canonicalDomain + '/' + s) : '');
        }
    });
    $('#seoMetaDesc').on('input', function() {
        $('#seoPreviewDesc').text($(this).val().trim() || 'Meta description will appear here in search results...');
    });
});
</script>
@endpush
