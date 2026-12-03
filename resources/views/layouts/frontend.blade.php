@php
    $settings = \App\Models\Setting::allMap();
    $siteName = $settings['site_name'] ?? "Dental Care 'N' Cure";
    $pageTitle = $pageTitle ?? ($settings['default_meta_title'] ?? "Best Dental Clinic in Paschim Vihar, Delhi - Dental Care 'N' Cure");
    $pageDesc = $pageDesc ?? ($settings['default_meta_description'] ?? '');
    $pageOgTitle = $pageOgTitle ?? ($pageTitle ?: ($settings['default_og_title'] ?? $siteName));
    $pageCanon = $pageCanon ?? url()->current();
    $defaultLogoBanner = $settings['logo_banner'] ?? 'images/logo-banner.png';
    $pageImage = $pageImage ?: asset($defaultLogoBanner);
    $currentPage = $currentPage ?? 'home';

    $logoPath = $settings['logo'] ?? 'images/logo.png';
    $faviconPath = $settings['favicon'] ?? 'images/favicon.ico';
    $googlePlayImg = $settings['google_play_image'] ?? 'images/googlePlay.gif';

    $navActive = fn(string $page) => $page === $currentPage ? 'active' : '';
@endphp
<!DOCTYPE html>
<html lang="en" class="">

<head>
    <meta charset="utf-8">
    <title>{!! $pageTitle !!}</title>
    <meta name="description" content="{{ strip_tags(html_entity_decode($pageDesc)) }}" />
    @if (!empty($pageKeywords))
        <meta name="keywords" content="{{ $pageKeywords }}">
    @endif
    <meta name="robots" content="index, follow" />
    <meta name="distribution" content="Global" />
    <meta name="language" content="EN-US" />
    <meta name="classification" content="Healthcare" />
    <meta name="author" content="Dental Healthcare India " />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@type": "MedicalOrganization",
            "name": "{{ $siteName }}",
            "url": "https://dentalcarencure.com/",
            "logo": "{{ asset($defaultLogoBanner) }}",
            "sameAs": [
                "{{ $settings['facebook_url'] ?? 'https://www.facebook.com/DentalCarenCure/' }}",
                "{{ $settings['twitter_url'] ?? 'https://x.com/DentalCareNCure' }}",
                "{{ $settings['instagram_url'] ?? 'https://www.instagram.com/dentalcarencure/' }}",
                "{{ $settings['youtube_url'] ?? 'https://www.youtube.com/channel/UCIlqkg_bkS8_949GqFP74Xw' }}"
            ]
        }
    </script>
    <meta property="og:type" content="website">
    <meta property="og:title" content="{!! $pageOgTitle !!}">
    <meta property="og:url" content="{{ $pageCanon }}">
    <meta property="og:image" content="{{ $pageImage }}">
    <meta property="og:description" content="{{ strip_tags(html_entity_decode($pageDesc)) }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{!! $pageOgTitle !!}">
    <meta name="twitter:site" content="@DentalCareNCure">
    <meta name="twitter:description" content="{{ strip_tags(html_entity_decode($pageDesc)) }}">
    <meta name="twitter:image" content="{{ $pageImage }}">
    <link rel="canonical" href="{{ $pageCanon }}" />
    <base href="{{ url('/') }}/">
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="stylesheet" type="text/css" href="{{ asset('libraries/loader/loaders.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('libraries/bootstrap/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('libraries/fonts/elegant-icons.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('libraries/owl-carousel/owl.carousel.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('libraries/owl-carousel/owl.theme.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('libraries/animate/animate.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('libraries/magnific-popup/magnific-popup.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/plugins.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/navigation-menu.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('style.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/shortcodes.css') }}" />
    <link href="{{ asset('css/datepicker.css') }}" rel="stylesheet" type="text/css" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset($faviconPath) }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    @if (!empty($settings['google_site_verification']))
        <meta name="google-site-verification" content="{{ $settings['google_site_verification'] }}" />
    @endif
    @if (!empty($settings['ga_measurement_id']))
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings['ga_measurement_id'] }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', '{{ $settings['ga_measurement_id'] }}');
        </script>
    @endif
    @if (!empty($settings['gtm_id']))
        <!-- Google Tag Manager -->
        <script>
            (function(w, d, s, l, i) {
                w[l] = w[l] || [];
                w[l].push({
                    'gtm.start': new Date().getTime(),
                    event: 'gtm.js'
                });
                var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s),
                    dl = l != 'dataLayer' ? '&l=' + l : '';
                j.async = true;
                j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', '{{ $settings['gtm_id'] }}');
        </script>
        <!-- End Google Tag Manager -->
    @endif

    <style>
        .owl-carousel .owl-item {
            border: #ddd 1px solid;
        }

        .nwCss {
            margin-top: 30px;
        }

        .nwCss h1 {
            background-image: none;
        }

        .owl-carousel .nav-btn {
            border-radius: 50px;
            height: 35px;
            position: absolute;
            width: 35px;
            cursor: pointer;
            top: 83px !important
        }

        .owl-carousel .owl-prev.disabled,
        .owl-carousel .owl-next.disabled {
            pointer-events: none;
            opacity: 0.2;
        }

        .owl-carousel .prev-slide {
            background: url({{ asset('images/nav-icon.png') }}) no-repeat scroll 0 0;
            left: -18px;
        }

        .owl-carousel .next-slide {
            background: url({{ asset('images/nav-icon3.png') }}) no-repeat;
            right: -18px;
        }

        .owl-carousel .prev-slide:hover {
            background: url({{ asset('images/nav-icon2.png') }}) no-repeat scroll 0 0;
            left: -18px;
        }

        .owl-carousel .next-slide:hover {
            background: url({{ asset('images/nav-icon4.png') }}) no-repeat;
            right: -18px;
        }

        .testimonial_img_part {
            margin-top: 20px !important;
        }
    </style>

    @if (!empty($settings['practo_widget_id']))
        <practo:abs_widget widget="{{ $settings['practo_widget_id'] }}" class="onli_link"></practo:abs_widget>
        <script src="https://www.practo.com/bundles/practopractoapp/js/abs_widget_helper.js"></script>
    @endif

    @if (!empty($extraHead))
        {!! $extraHead !!}
    @endif
</head>

<body data-offset="200" data-spy="scroll" data-target=".ow-navigation">

    <!-- Loader -->
    <div id="site-loader" class="load-complete">
        <div class="loader">
            <div class="loader-inner ball-clip-rotate">
                <div></div>
            </div>
        </div>
    </div>
    <!-- Loader /- -->
    <a id="top"></a>
    <div class="main-container">
        <!-- Header -->
        <header class="header-main">
            <!-- Top Header -->
            <div class="top-header container-fluid no-padding">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <p>{{ $settings['tagline'] ?? 'We take care of your smiles' }}</p>
                        </div>
                        <div class="col-md-6 text-right">
                            <ul>
                                @if (!empty($settings['facebook_url']))
                                    <li><a href="{{ $settings['facebook_url'] }}" target="_blank" title="Facebook"><i class="fa fa-facebook"></i></a></li>
                                @endif
                                @if (!empty($settings['twitter_url']))
                                    <li><a href="{{ $settings['twitter_url'] }}" target="_blank" title="Twitter"><i class="fa fa-twitter"></i></a></li>
                                @endif
                                @if (!empty($settings['instagram_url']))
                                    <li><a href="{{ $settings['instagram_url'] }}" target="_blank" title="Instagram"><i class="fa fa-instagram"></i></a></li>
                                @endif
                                @if (!empty($settings['youtube_url']))
                                    <li><a href="{{ $settings['youtube_url'] }}" target="_blank" title="Youtube"><i class="fa fa-youtube"></i></a></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div><!-- Top Header /- -->

            <!-- Logo Block -->
            <div class="middle-header container-fluid no-padding">
                <div class="container">
                    <div class="row">
                        <div class="col-md-3 logo-block pull-left">
                            <a href="{{ url('/') }}" title="Logo">
                                <img src="{{ asset($logoPath) }}" alt="{{ $siteName }} Logo" class="phlogo" style="width: 180px; margin-top: 5px;" />
                            </a>
                        </div>
                        <div class="col-md-9">
                            <div class="location">
                                <h3><img src="{{ asset('images/location-ic.png') }}" alt="Location" /> Our Location</h3>
                                <p>{{ $settings['address_short'] ?? '1st Floor, D2, Shubham Enclave, Paschim Vihar, New Delhi' }}</p>
                            </div>
                            <div class="phone">
                                <h3><img src="{{ asset('images/phone-ic.png') }}" alt="phone" />{{ $settings['phone'] ?? '+91- 9310999214' }}</h3>
                                <p class="nw_cls color-white">Call for consultation</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- Logo Block /- -->

            <!-- Navigation -->
            <nav class="navbar ow-navigation">
                <div class="container">
                    <div class="row">
                        <div class="navbar-header">
                            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                                data-target="#navbar" aria-expanded="false" aria-controls="navbar">
                                <span class="sr-only">Toggle navigation</span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                                <span class="icon-bar"></span>
                            </button>
                        </div>
                        <div id="navbar" class="navbar-collapse collapse">
                            <ul class="nav navbar-nav">
                                <li class="{{ $navActive('home') }}"><a href="{{ url('/') }}">Home</a></li>
                                <li class="{{ $navActive('about') }}"><a href="{{ url('/aboutus') }}">About Us</a></li>

                                <li class="dropdown {{ $navActive('services') }}">
                                    <a class="dropdown-toggle" role="button" aria-haspopup="true" aria-expanded="false"
                                        href="{{ url('/services') }}">Services</a>
                                    <i class="ddl-switch fa fa-angle-down"></i>
                                    <ul class="dropdown-menu">
                                        <li><a href="{{ url('/cosmetic-dentistry') }}">Cosmetic Dentistry</a></li>
                                        <li><a href="{{ url('/dental-crowns') }}">Dental Crowns and Tooth Bridges</a></li>
                                        <li><a href="{{ url('/dental-implant') }}">Dental Implants</a></li>
                                        <li><a href="{{ url('/oral-surgery') }}">Oral Surgery</a></li>
                                        <li><a href="{{ url('/orthodontics') }}">Orthodontics</a></li>
                                        <li><a href="{{ url('/root-canal') }}">Root Canals</a></li>
                                        <li><a href="{{ url('/smile-design') }}">Smile Design</a></li>
                                        <li><a href="{{ url('/teeth-whitening') }}">Teeth Whitening</a></li>
                                    </ul>
                                </li>

                                <li class="{{ $navActive('gallery') }}"><a href="{{ url('/smile-gallery') }}">Smile Gallery </a></li>
                                <li class="{{ $navActive('tour') }}"><a href="{{ url('/clinic-tour') }}">Clinic Tour</a></li>
                                <li class="{{ $navActive('implants') }}"><a href="{{ url('/dental-implant') }}">Dental Implants</a></li>

                                <li class="dropdown {{ $navActive('tourism') }}">
                                    <a href="#" class="dropdown-toggle" role="button" aria-haspopup="true"
                                        aria-expanded="false">Dental Tourism</a>
                                    <i class="ddl-switch fa fa-angle-down"></i>
                                    <ul class="dropdown-menu">
                                        <li><a href="{{ url('/dental-tour') }}">Dental Tourism</a></li>
                                        <li><a href="{{ url('/dental-care-india/') }}" target="_blank">Cost Benefit</a></li>
                                        <li><a href="{{ url('/tourist-destinations') }}">Tourist Destinations</a></li>
                                        <li><a href="{{ url('/packing-tips') }}">Packing Tips</a></li>
                                    </ul>
                                </li>

                                <li class="{{ $navActive('contact') }}"><a href="{{ url('/contact-us') }}">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
        </header>
        <!-- Header /- -->

        @yield('content')

        <!-- Footer -->
        <footer class="footer-main container-fluid no-padding">
            <div class="container">
                <!-- Contact Detail -->
                <div class="contact-details" data-aos="fade-up">
                    <div class="col-md-4 col-sm-4 address-box detail-box">
                        <i><img src="{{ asset('images/ftr-location.png') }}" alt="Location" /></i>
                        <h4>{{ $siteName }}</h4>
                        <p>{{ $settings['address_line1'] ?? '1st Floor, D2, Shubham Enclave,' }}</p>
                        <p>{{ $settings['address_line2'] ?? 'Paschim Vihar, New Delhi - 110063' }}</p>
                    </div>
                    <div class="col-md-4 col-sm-4 phone-box detail-box">
                        <i><img src="{{ asset('images/ftr-phone.png') }}" alt="Phone" /></i>
                        <h4>Phone</h4>
                        <p>Mobile: <a href="tel:{{ $settings['phone_tel'] ?? '+919310999214' }}">{{ $settings['phone'] ?? '+91-9310999214' }}</a></p>
                        <p>Landline: <a href="tel:{{ $settings['landline_tel'] ?? '+911147082337' }}">{{ $settings['landline'] ?? '011-47082337' }}</a></p>
                    </div>
                    <div class="col-md-4 col-sm-4 mail-box detail-box">
                        <i><img src="{{ asset('images/ftr-email.png') }}" alt="Email" /></i>
                        <h4>Email:</h4>
                        <p><a href="mailto:{{ $settings['email'] ?? 'info@dentalcarencure.com' }}">{{ $settings['email'] ?? 'info@dentalcarencure.com' }}</a></p>
                        @if (!empty($settings['secondary_email']))
                            <p><a href="mailto:{{ $settings['secondary_email'] }}">{{ $settings['secondary_email'] }}</a></p>
                        @endif
                    </div>
                </div><!-- Contact Detail /- -->

                <div class="row">
                    <div class="col-md-4 col-sm-6 col-xs-12">
                        <aside class="widget widget-about">
                            <h3><img src="{{ asset($logoPath) }}" alt="{{ $siteName }} Logo" width="150px" style="text-align:center;" /></h3>
                            <p>{{ $settings['footer_about'] ?? 'The clinic is headed by Dr Mansi Arora Punia, who is a prosthodontist and implantologist with more than 20+ years of clinical experience.' }}</p>
                            <div class="time-schedule">
                                <p>{!! $settings['clinic_hours'] ?? 'Monday - Saturday <span>10.00 am - 8.00pm</span>' !!}</p>
                                <p>{!! $settings['clinic_closed_day'] ?? 'Sunday <span>Closed</span>' !!}</p>
                            </div>
                        </aside>
                    </div>
                    <div class="col-md-5 col-sm-6 col-xs-12">
                        <aside class="widget widget-links">
                            <h3 class="widget-title">Our Services</h3>
                            <ul>
                                <li><a href="{{ url('/cosmetic-dentistry') }}" title="Cosmetic Dentistry">Cosmetic Dentistry</a></li>
                                <li><a href="{{ url('/dental-crowns') }}" title="Dental Crowns and Tooth Bridges">Dental Crowns &amp; Tooth Bridges </a></li>
                                <li><a href="{{ url('/dental-implant') }}" title="Dental Implants">Dental Implants</a></li>
                                <li><a href="{{ url('/oral-surgery') }}" title="Oral Surgery">Oral Surgery</a></li>
                                <li><a href="{{ url('/orthodontics') }}" title="Orthodontics">Orthodontics</a></li>
                                <li><a href="{{ url('/root-canal') }}" title="Root Canals">Root Canals</a></li>
                                <li><a href="{{ url('/smile-design') }}" title="Smile Design">Smile Design</a></li>
                                <li><a href="{{ url('/teeth-whitening') }}">Teeth Whitening</a></li>
                            </ul>
                        </aside>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <aside class="widget widget-newsletter">
                            <h3 class="widget-title">Newsletter</h3>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Email Address">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"><i class="fa fa-send-o"></i></button>
                                </span>
                            </div>
                            <div class="social">
                                <h6>Stay Connected</h6>
                                <ul>
                                    @if (!empty($settings['facebook_url']))
                                        <li><a href="{{ $settings['facebook_url'] }}" target="_blank" title="Facebook"><i class="fa fa-facebook"></i></a></li>
                                    @endif
                                    @if (!empty($settings['twitter_url']))
                                        <li><a href="{{ $settings['twitter_url'] }}" target="_blank" title="Twitter"><i class="fa fa-twitter"></i></a></li>
                                    @endif
                                    @if (!empty($settings['instagram_url']))
                                        <li><a href="{{ $settings['instagram_url'] }}" target="_blank" title="Instagram"><i class="fa fa-instagram"></i></a></li>
                                    @endif
                                    @if (!empty($settings['youtube_url']))
                                        <li><a href="{{ $settings['youtube_url'] }}" target="_blank" title="YouTube"><i class="fa fa-youtube"></i></a></li>
                                    @endif
                                </ul>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>

            <!-- Bottom Footer -->
            <div class="container-fluid no-padding bottom-footer">
                <p>&copy; {{ date('Y') }} {{ $settings['copyright_text'] ?? 'Dental Care & Cure. All Rights Reserved.' }}</p>
            </div><!-- Bottom Footer /- -->
        </footer>
        <!-- Footer /- -->

        @foreach (['myModal', 'myModal1', 'myModal2', 'myModal3', 'myModal4', 'myModal5', 'myModal6', 'myModal7'] as $modalId)
        <div id="{{ $modalId }}" class="modal fade" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">DR. MANSI ARORA PUNIA</h4>
                    </div>
                    <div class="modal-body">
                        <p>CEO &amp; Co-Founder of "{{ $siteName }}"</p>
                        <p style="font-size: 20px;">Mobile: {{ $settings['phone'] ?? '+91- 9310999214' }}</p>
                        <p style="font-size: 20px;"><a href="mailto:{{ $settings['secondary_email'] ?? 'drmansiarora@gmail.com' }}">{{ $settings['secondary_email'] ?? 'drmansiarora@gmail.com' }}</a></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        @if (!empty($settings['google_play_url']))
            <div class="addapp">
                <a href="{{ $settings['google_play_url'] }}" target="_blank"><img src="{{ asset($googlePlayImg) }}"></a>
            </div>
        @endif
    </div><!-- /main-container -->

    <!-- Common Scripts -->
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('owl.carousel.js') }}"></script>
    <script src="{{ asset('libraries/modernizr/modernizr.js') }}"></script>
    <script src="{{ asset('libraries/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('libraries/appear/jquery.appear.js') }}"></script>
    <script src="{{ asset('libraries/owl-carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('libraries/number/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('libraries/isotope/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('libraries/magnific-popup/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/functions.js') }}"></script>
    <script src="{{ asset('developer/js/sendmails.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/bootstrap-datepicker.js') }}" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script src="{{ asset('js/animationscript.js') }}" type="text/javascript"></script>

    @if (!empty($extraScripts))
        {!! $extraScripts !!}
    @endif

    @if (!empty($settings['gtm_id']))
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $settings['gtm_id'] }}" height="0" width="0"
                style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
    @endif
</body>

</html>
