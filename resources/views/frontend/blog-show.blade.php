@extends('layouts.frontend', [
    'pageTitle' => $blog->meta_title ?: $blog->title,
    'pageDesc' => $blog->meta_description ?: $blog->excerpt,
    'pageKeywords' => $blog->meta_keywords,
    'pageOgTitle' => $blog->og_title ?: ($blog->meta_title ?: $blog->title),
    'pageCanon' => $blog->canonical_url ?: url('/' . $blog->slug),
    'pageImage' => $blog->og_image ? asset($blog->og_image) : ($blog->image ? asset($blog->image) : null),
    'currentPage' => $blog->current_page ?: 'blog',
    'extraHead' => $blog->extra_head,
    'extraScripts' => $blog->extra_scripts,
])

@section('content')
@if (str_contains($blog->body_html ?? '', 'page-banner'))
    {!! $blog->body_html !!}
@else
    <!-- Page Banner -->
    <div class="page-banner container-fluid no-padding">
        <div class="container">
            <h3>{{ $blog->title }}</h3>
        </div>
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
        </div>
    </div><!-- Page Banner /- -->

    <div class="who-we-are no-padding">
        <div class="container" style="padding: 50px 15px;">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    @if ($blog->image)
                        <div style="margin-bottom: 25px;">
                            <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}" class="img-responsive" style="width:100%; max-height:480px; object-fit:cover; border-radius:6px;">
                        </div>
                    @endif
                    @if ($blog->published_at)
                        <p style="color:#777; margin-bottom:15px;">
                            <i class="fa fa-calendar"></i> {{ $blog->published_at->format('F j, Y') }}
                        </p>
                    @endif
                    <div class="blog-dynamic-content" style="line-height:1.8; font-size:15px;">
                        {!! $blog->body_html !!}
                    </div>
                    <hr style="margin:35px 0;">
                    <a href="{{ url('/blog') }}" class="btn btn-primary" style="background:#0096d6; border-color:#0096d6;">&larr; Back to All Blogs</a>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
