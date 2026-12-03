@extends('layouts.frontend', [
    'pageTitle' => $page->meta_title ?: $page->title,
    'pageDesc' => $page->meta_description,
    'pageKeywords' => $page->meta_keywords,
    'pageOgTitle' => $page->og_title ?: ($page->meta_title ?: $page->title),
    'pageCanon' => $page->canonical_url ?: url()->current(),
    'pageImage' => $page->og_image ? asset($page->og_image) : null,
    'currentPage' => $page->current_page ?: 'home',
    'extraHead' => $page->extra_head,
    'extraScripts' => $page->extra_scripts,
])

@section('content')
@if ($page->slug === 'contact-us')
    @include('frontend.partials.contact-us')
@else
@php
    $renderedBody = $page->body_html ?? '';

    // 1. Dynamic PATIENT SPEAKS videos on Home page
    if ($page->slug === 'home' && str_contains($renderedBody, 'PATIENT SPEAKS')) {
        $patientVideos = \App\Models\PatientSpeak::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($patientVideos->isNotEmpty()) {
            $itemsHtml = '';
            foreach ($patientVideos as $video) {
                $embedUrl = $video->youtube_embed_url;
                if ($embedUrl) {
                    $itemsHtml .= '<div class="item"><iframe width="250" height="200" src="' . e($embedUrl) . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>';
                } else {
                    $src = str_starts_with($video->video_path, 'http') ? $video->video_path : asset($video->video_path);
                    $itemsHtml .= '<div class="item"><video width="250" height="200" controls preload="metadata"><source src="' . e($src) . '#t=0.5" type="video/mp4"></video></div>';
                }
            }

            $renderedBody = preg_replace_callback(
                '/(PATIENT SPEAKS.*?<div\s+class="owl-carousel\s+owl-theme"[^>]*>)(.*?)(<\/div>\s*<\/div>\s*<div\s+class="col-md-6)/is',
                fn ($m) => $m[1] . $itemsHtml . $m[3],
                $renderedBody,
                1
            ) ?? $renderedBody;
        }
    }

    // 2. Dynamic MEET OUR DOCTORS carousel (Home & About Us)
    if (str_contains($renderedBody, 'team-carousel')) {
        $doctors = \App\Models\Doctor::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($doctors->isNotEmpty()) {
            $docHtml = '';
            foreach ($doctors as $doc) {
                $imgSrc = asset($doc->image ?: 'images/doctor-1.jpg');
                $docHtml .= '<div class="col-md-12 team-type">'
                    . '<img src="' . e($imgSrc) . '" alt="' . e($doc->name) . '" />'
                    . '<div class="member-content">'
                    . '<div class="member-name">'
                    . '<h6>' . e($doc->name) . '</h6>'
                    . '<p>' . e($doc->qualification) . '</p>'
                    . '</div>'
                    . '<div class="member-contact">'
                    . '<a data-toggle="modal" data-target="#myModal"><img src="' . e(asset('images/ftr-phone.png')) . '" alt="Phone" /></a>'
                    . '<a data-toggle="modal" data-target="#myModal1"><img src="' . e(asset('images/ftr-email.png')) . '" alt="Email" /></a>'
                    . '</div>'
                    . '</div>'
                    . '</div>';
            }

            $renderedBody = preg_replace_callback(
                '/(<div\s+class="team-carousel"[^>]*>)(.*?)(<\/div>\s*<a[^>]+href="team"[^>]*>)/is',
                fn ($m) => $m[1] . $docHtml . $m[3],
                $renderedBody,
                1
            ) ?? $renderedBody;
        }
    }

    // 3. Dynamic OUR TEAM MEMBERS (/team)
    if ($page->slug === 'team' && str_contains($renderedBody, 'about-author')) {
        $doctors = \App\Models\Doctor::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($doctors->isNotEmpty()) {
            $teamHtml = '';
            foreach ($doctors as $doc) {
                $imgSrc = asset($doc->image ?: 'images/doctor-1.jpg');
                $heading = $doc->qualification ? ($doc->name . ' — ' . $doc->qualification) : $doc->name;
                $bio = $doc->bio ?: '';
                if ($bio !== '' && !str_contains($bio, '<p>') && !str_contains($bio, '<br')) {
                    $bio = '<p>' . nl2br(e($bio)) . '</p>';
                }
                $socialLinks = '';
                if (!empty($doc->facebook_url)) {
                    $socialLinks .= '<a href="' . e($doc->facebook_url) . '" target="_blank" style="margin-right:10px;color:#0f89d1;"><i class="fa fa-facebook"></i></a>';
                }
                if (!empty($doc->instagram_url)) {
                    $socialLinks .= '<a href="' . e($doc->instagram_url) . '" target="_blank" style="margin-right:10px;color:#e1306c;"><i class="fa fa-instagram"></i></a>';
                }
                if (!empty($doc->linkedin_url)) {
                    $socialLinks .= '<a href="' . e($doc->linkedin_url) . '" target="_blank" style="margin-right:10px;color:#0077b5;"><i class="fa fa-linkedin"></i></a>';
                }
                $socialHtml = $socialLinks !== '' ? '<div style="margin-top:10px;font-size:16px;">' . $socialLinks . '</div>' : '';

                $teamHtml .= '<div class="col-md-12"><div class="about-author">'
                    . '<div class="author-img"><a href="#"><img src="' . e($imgSrc) . '" alt="' . e($doc->name) . '"></a></div>'
                    . '<div class="author-content">'
                    . '<a href="#">' . e($heading) . '</a>'
                    . $bio
                    . $socialHtml
                    . '</div>'
                    . '</div></div>';
            }

            $renderedBody = preg_replace_callback(
                '/(<div\s+class="col-md-12\s+col-sm-8\s+col-xs-12\s+blog-area"[^>]*>)(.*?)(<\/div>\s*<!--\s*Blog Area\s*\/-\s*-->)/is',
                fn ($m) => $m[1] . $teamHtml . $m[3],
                $renderedBody,
                1
            ) ?? $renderedBody;
        }
    }

    // 4. Add lazy loading + async decoding on content images for faster load on slow connections
    $renderedBody = preg_replace(
        '/<img(?![^>]*\bloading=)(?![^>]*banner)([^>]*)>/i',
        '<img loading="lazy" decoding="async"$1>',
        $renderedBody
    ) ?? $renderedBody;
@endphp
{!! $renderedBody !!}
@endif
@endsection
