@extends('layouts.frontend', [
    'pageTitle' => "Thank You | Dental Care 'N' Cure",
    'pageDesc' => "Thank you for contacting Dental Care 'N' Cure. Our team will get back to you shortly.",
    'pageCanon' => url('/thanks'),
    'pageImage' => null,
    'currentPage' => 'contact',
])

@section('content')
@php
    $settings = \App\Models\Setting::allMap();
    $phone = $settings['phone'] ?? '+91- 9310999214';
    $email = $settings['secondary_email'] ?? ($settings['email'] ?? 'drmansiarora@gmail.com');
@endphp

<!-- Page Banner -->
<div class="page-banner container-fluid no-padding">
    <div class="container">
        <h1>Thank You</h1>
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

<div class="container-fluid no-padding" style="background: #f4f8fc; padding: 60px 15px 80px;">
    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="dcc-thanks-card">
                    <div class="dcc-thanks-icon">
                        <i class="fa fa-check"></i>
                    </div>

                    <h2 class="dcc-thanks-title">Thank You for Reaching Out!</h2>
                    <p class="dcc-thanks-subtitle">
                        Dear Valuable Guest, greetings from <strong>Dental Care 'N' Cure</strong>.
                    </p>
                    <p class="dcc-thanks-body">
                        We have successfully received your appointment / inquiry details. Our team of dental care experts will review your request and get back to you shortly.
                    </p>

                    <div class="dcc-thanks-contact-row">
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="dcc-contact-chip">
                            <i class="fa fa-phone"></i> {{ $phone }}
                        </a>
                        <a href="mailto:{{ $email }}" class="dcc-contact-chip">
                            <i class="fa fa-envelope"></i> {{ $email }}
                        </a>
                    </div>

                    <div class="dcc-thanks-actions">
                        <a href="{{ url('/') }}" class="dcc-btn-primary">
                            <i class="fa fa-home"></i> Back to Home
                        </a>
                        <a href="{{ url('/services') }}" class="dcc-btn-outline">
                            Explore Our Services <i class="fa fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="dcc-thanks-footer">
                        Best Regards, <strong>Guest Relationship Team — Dental Care 'N' Cure</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .dcc-thanks-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 48px 36px 38px;
        text-align: center;
        border: 1px solid #e2e8f0;
        border-top: 4px solid #0f89d1;
        box-shadow: 0 18px 45px -15px rgba(15, 23, 42, 0.12);
    }
    .dcc-thanks-icon {
        width: 76px;
        height: 76px;
        margin: 0 auto 22px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0f89d1 0%, #0284c7 100%);
        color: #ffffff;
        font-size: 32px;
        line-height: 76px;
        box-shadow: 0 10px 25px -6px rgba(15, 137, 209, 0.5);
    }
    .dcc-thanks-title {
        font-size: 28px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 10px;
    }
    .dcc-thanks-subtitle {
        font-size: 16px;
        color: #334155;
        margin: 0 0 14px;
    }
    .dcc-thanks-body {
        font-size: 15px;
        line-height: 1.75;
        color: #475569;
        max-width: 580px;
        margin: 0 auto 26px;
    }
    .dcc-thanks-contact-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        margin-bottom: 30px;
    }
    .dcc-contact-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 18px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #0f172a;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .dcc-contact-chip i {
        color: #0f89d1;
    }
    .dcc-contact-chip:hover {
        border-color: #0f89d1;
        color: #0f89d1;
        text-decoration: none;
        background: #f0f9ff;
    }
    .dcc-thanks-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        margin-bottom: 28px;
    }
    .dcc-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 26px;
        border-radius: 8px;
        background: #f97316;
        color: #ffffff !important;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none !important;
        box-shadow: 0 8px 18px -6px rgba(249, 115, 22, 0.5);
        transition: all 0.15s ease;
    }
    .dcc-btn-primary:hover {
        background: #ea580c;
        transform: translateY(-1px);
    }
    .dcc-btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #1e293b !important;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .dcc-btn-outline:hover {
        border-color: #0f89d1;
        color: #0f89d1 !important;
        background: #f8fafc;
    }
    .dcc-thanks-footer {
        padding-top: 20px;
        border-top: 1px solid #f1f5f9;
        font-size: 13px;
        color: #64748b;
    }
    @media (max-width: 600px) {
        .dcc-thanks-card { padding: 34px 20px 28px; }
        .dcc-thanks-title { font-size: 23px; }
    }
</style>
@endsection
