@extends('layouts.frontend', [
    'pageTitle' => $page->meta_title ?: 'Blog | Dental Care \'N\' Cure',
    'pageDesc' => $page->meta_description,
    'pageKeywords' => $page->meta_keywords,
    'pageOgTitle' => $page->og_title ?: $page->meta_title,
    'pageCanon' => $page->canonical_url ?: url('/blog'),
    'pageImage' => $page->og_image ? asset($page->og_image) : null,
    'currentPage' => 'blog',
    'extraHead' => $page->extra_head,
    'extraScripts' => $page->extra_scripts,
])

@section('content')
<!-- Page Banner -->
<div class="page-banner container-fluid no-padding">
    <div class="container">
        <h3>blog</h3>
    </div>
    <!-- Shape -->
    <div class="banner-shape container-fluid no-padding">
        <div class="col-md-6 col-sm-6 col-xs-6 shape-left no-padding">
            <div class="left-shape-blue">
                <svg width="100%" height="100%">
                    <clipPath id="clipPolygon2" clipPathUnits="objectBoundingBox">
                        <polygon points="0 0, 0 100, 120 100, 0 0"></polygon>
                    </clipPath>
                </svg>
            </div>
            <div class="left-shape">
                <svg width="100%" height="100%">
                    <clipPath id="clipPolygon1" clipPathUnits="objectBoundingBox">
                        <polygon points="0 0, 0 100, 100 100, 0 0"></polygon>
                    </clipPath>
                </svg>
            </div>
        </div>
        <div class="col-md-6 col-sm-6 col-xs-6 shape-right no-padding">
            <div class="right-shape-blue">
                <svg width="100%" height="100%">
                    <clipPath id="clipPolygon3" clipPathUnits="objectBoundingBox">
                        <polygon points="1 0.2, 0 1, 0 0.835, 1 0"></polygon>
                    </clipPath>
                </svg>
            </div>
            <div class="right-shape">
                <svg width="100%" height="100%">
                    <clipPath id="clipPolygon4" clipPathUnits="objectBoundingBox">
                        <polygon points="1 0, 0 1, 100 100, 100 0"></polygon>
                    </clipPath>
                </svg>
            </div>
        </div>
    </div><!-- Shape -->
</div><!-- Page Banner /- -->

<div class="container-fluid no-paddding who-we-are blogbg">
    <div class="container">
        <div class="who-we-are-block">
            <div class="section-header">
                <div class="container-fluid no-paddding team-section" data-aos="fade-up">
                    <div class="container">
                        <div class="section-header2">
                            <h3>Our Latest Blog</h3>
                        </div>

                        <section class="posts-listing">
                            @foreach ($blogs as $blog)
                                <article class="post-item">
                                    <a class="post-item__inner" href="{{ url('/' . $blog->slug) }}">
                                        <div class="post-item__thumbnail-wrapper">
                                            <div class="post-item__thumbnail"
                                                style="background-image:url({{ asset($blog->image ?: 'images/logo-banner.png') }});">
                                            </div>
                                        </div>

                                        <div class="post-item__content-wrapper">
                                            <h2 class="post-item__title heading-size-4"><span>{{ $blog->title }}</span></h2>

                                            @if ($blog->published_at)
                                                <div class="post-item__metas">
                                                    <time class="post-item__meta post-item__meta--date"
                                                        datetime="{{ $blog->published_at->format('Y-m-d') }}">
                                                        {{ $blog->published_at->format('F j, Y') }}
                                                    </time>
                                                </div>
                                            @endif

                                            <div class="post-item__excerpt">
                                                {{ $blog->excerpt }}
                                            </div>

                                            <div class="post-item__read-more-wrapper">
                                                <p class="post-item__read-more">Read more</p>
                                            </div>
                                        </div>
                                    </a>
                                </article>
                            @endforeach
                        </section>

                        @if ($blogs->hasPages())
                            <nav class="dcc-pagination-wrap" aria-label="Blog pagination">
                                <ul class="dcc-pagination">
                                    {{-- Previous --}}
                                    @if ($blogs->onFirstPage())
                                        <li class="disabled"><span>&laquo; Prev</span></li>
                                    @else
                                        <li><a href="{{ $blogs->previousPageUrl() }}" rel="prev">&laquo; Prev</a></li>
                                    @endif

                                    {{-- Page Numbers --}}
                                    @foreach ($blogs->getUrlRange(1, $blogs->lastPage()) as $pageNum => $url)
                                        @if ($pageNum == $blogs->currentPage())
                                            <li class="active"><span>{{ $pageNum }}</span></li>
                                        @else
                                            <li><a href="{{ $url }}">{{ $pageNum }}</a></li>
                                        @endif
                                    @endforeach

                                    {{-- Next --}}
                                    @if ($blogs->hasMorePages())
                                        <li><a href="{{ $blogs->nextPageUrl() }}" rel="next">Next &raquo;</a></li>
                                    @else
                                        <li class="disabled"><span>Next &raquo;</span></li>
                                    @endif
                                </ul>
                            </nav>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .dcc-pagination-wrap {
        display: flex;
        justify-content: center;
        margin: 40px 0 20px;
    }
    .dcc-pagination {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .dcc-pagination li a,
    .dcc-pagination li span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 42px;
        height: 42px;
        padding: 0 15px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #dbe4ee;
        background: #ffffff;
        color: #1e293b;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        transition: all 0.18s ease;
    }
    .dcc-pagination li a:hover {
        border-color: #0f89d1;
        color: #0f89d1;
        background: #f0f9ff;
        transform: translateY(-1px);
    }
    .dcc-pagination li.active span {
        background: linear-gradient(135deg, #0f89d1 0%, #0284c7 100%);
        border-color: #0284c7;
        color: #ffffff;
        box-shadow: 0 6px 14px -4px rgba(15, 137, 209, 0.45);
    }
    .dcc-pagination li.disabled span {
        background: #f8fafc;
        color: #94a3b8;
        border-color: #e2e8f0;
        cursor: not-allowed;
        box-shadow: none;
    }
</style>
<div id="service-section" class="container-fluid no-padding service-section service-section2">
    <div class="container">
        <div class="row"></div>
    </div>
</div>
@endsection
