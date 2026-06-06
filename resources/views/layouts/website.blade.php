<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="{{ $setting->meta_keyword }}" />
    <meta name="description" content="{{ $setting->meta_description }}" />
    <meta name="author" content="https://www.dipankarwebdev.co.in/" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>{{ $setting->site_name }} | {{ $setting->meta_title }}</title>

    <link rel="shortcut icon" href="{{ $setting->favicon_url }}" />

    <link rel="stylesheet" type="text/css" href="{{ asset('assets/website/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/website/css/animate.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/website/css/owl.carousel.css') }}">
    <!-- fontawesome -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/website/css/font-awesome.css') }}" />
    <!-- themify -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/website/css/themify-icons.css') }}" />
    <!-- flaticon -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/website/css/flaticon.css') }}" />
    <!-- prettyphoto -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/website/css/prettyPhoto.css') }}">
    <!-- shortcodes -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/website/css/shortcodes.css') }}" />
    <!-- main -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/website/css/main.css') }}" />
    <!-- responsive -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/website/css/responsive.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/website/css/custom-breadcrumb.css') }}" />
    <style>
        .bg-main {
            background-color: #1e2637;
        }

        .site-branding {
            padding: 9px 0px !important;
        }

        .site-branding img {
            max-height: 55px;
        }

        .ttm-header-style-02 .widget_info {
            padding-top: 9px !important;
            padding-bottom: 9px !important;
        }

        @media (max-width: 1199px) {
            #site-header-menu #site-navigation .menu>ul {
                margin-top: 50px;
            }

            .site-branding {
                line-height: 0px !important;
            }
        }
    </style>
    @yield('page-css')
</head>

<body>
    <!--page start-->
    <div class="page">
        <!-- preloader start -->
        <div id="preloader">
            <div id="status">&nbsp;</div>
        </div>
        <!-- preloader end -->

        <!--header start-->
        <header id="masthead" class="header ttm-header-style-02">
            <!-- ttm-header-wrap -->
            <div class="ttm-header-wrap">
                <!-- ttm-stickable-header-w -->
                <div id="ttm-stickable-header-w" class="ttm-stickable-header-w clearfix">
                    <!-- ttm-topbar-wrapper -->
                    <div class="ttm-topbar-wrapper clearfix">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <div class="ttm-topbar-content">
                                        <ul class="top-contact text-left">
                                            <li><i class="fa fa-map-marker"></i>{{ $setting->address }}
                                            </li>
                                            <li><i class="fa fa-envelope-o"></i><a
                                                    href="mailto:{{ $setting->email }}">{{ $setting->email }}</a>
                                            </li>
                                        </ul>
                                        <div class="topbar-right text-right">
                                            <ul class="top-contact">
                                                <li><i class="fa fa-clock-o"></i>
                                                    {{ $setting->office_hour }}
                                                </li>
                                            </ul>
                                            <div class="ttm-social-links-wrapper list-inline">
                                                <ul class="social-icons">
                                                    <li>
                                                        <a href="#" class=" tooltip-bottom"
                                                            data-tooltip="Facebook"><i class="fa fa-facebook"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class=" tooltip-bottom"
                                                            data-tooltip="Twitter"><i class="fa fa-twitter"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class=" tooltip-bottom"
                                                            data-tooltip="Flickr"><i class="fa fa-flickr"></i></a>
                                                    </li>
                                                    <li>
                                                        <a href="#" class=" tooltip-bottom"
                                                            data-tooltip="Linkedin"><i class="fa fa-linkedin"></i></a>
                                                    </li>
                                                </ul>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- ttm-topbar-wrapper end -->
                    <div class="ttm-widget_header">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="d-flex flex-row justify-content-between align-items-center">
                                        <!-- site-branding -->
                                        <div class="site-branding">
                                            <a class="home-link" href="/" title="Altech" rel="home">
                                                <img id="logo-img" class="img-center" style="max-width:550px"
                                                    src="{{ $setting->logo_url }}" alt="logo">
                                            </a>
                                        </div><!-- site-branding end -->

                                        <div class="d-flex">
                                            <!-- widget-info -->
                                            <div
                                                class="widget_info d-flex flex-row align-items-center justify-content-end">
                                                <div class="widget_icon"><i class="flaticon-clock"></i></div>
                                                <div class="widget_content">
                                                    <h5 class="widget_title">24 Us Support</h5>
                                                    <p class="widget_desc"><a
                                                            href="mailto:{{ $setting->email }}">{{ $setting->email }}</a>
                                                    </p>
                                                </div>
                                            </div>
                                            <!-- widget-info end -->

                                            <!-- widget-info -->
                                            <div
                                                class="widget_info d-flex flex-row align-items-center justify-content-end">
                                                <div class="widget_icon"><i class="flaticon-global-1"></i></div>
                                                <div class="widget_content">
                                                    <h5 class="widget_title">Our Location</h5>
                                                    <p class="widget_desc">{{ $setting->address }}</p>
                                                </div>
                                            </div>
                                            <!-- widget-info end -->
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="site-header-menu" class="site-header-menu">
                        <div class="site-header-menu-inner ttm-stickable-header">
                            <div class="container">
                                <!--site-navigation -->
                                <div id="site-navigation" class="site-navigation">
                                    <div class="ttm-menu-toggle">
                                        <input type="checkbox" id="menu-toggle-form" />
                                        <label for="menu-toggle-form" class="ttm-menu-toggle-block">
                                            <span class="toggle-block toggle-blocks-1"></span>
                                            <span class="toggle-block toggle-blocks-2"></span>
                                            <span class="toggle-block toggle-blocks-3"></span>
                                        </label>
                                    </div>
                                    <nav id="menu" class="menu">
                                        <ul class="dropdown">
                                            <li class="@if (Route::currentRouteName() == 'index') active @endif"><a
                                                    href="{{ route('index') }}">Home</a></li>
                                            <li class="@if (in_array(Route::currentRouteName(), ['about', 'director-desk', 'principal-desk'])) active @endif"><a
                                                    href="#">About US</a>
                                                <ul>
                                                    <li><a href="{{ route('about') }}">About</a></li>
                                                    <li><a href="{{ route('chairman-desk') }}">Chairman's Desk</a>
                                                    </li>
                                                    <li><a href="{{ route('director-desk') }}">Director's Desk</a>
                                                    </li>
                                                    <li><a href="{{ route('principal-desk') }}">Principal's Desk</a>
                                                    </li>
                                                </ul>
                                            </li>

                                            {{-- <li class="@if (Route::currentRouteName() == 'notice-board') active @endif"><a
                                                    href="{{ route('notice-board') }}">Notice Board</a></li> --}}
                                            <li class="@if (Route::currentRouteName() == 'events') active @endif">
                                                <a href="{{ route('events') }}">Events</a>
                                            </li>
                                            <li class="@if (Route::currentRouteName() == 'gallery.*') active @endif"><a
                                                    href="#">Gallery</a>
                                                <ul>
                                                    @foreach ($gallerye_menu as $gallery)
                                                        <li><a
                                                                href="{{ route('gallery.show', $gallery) }}">{{ $gallery->name }}</a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                            <li class="@if (in_array(Route::currentRouteName(), ['academy-calender', 'faculty', 'academy-rules', 'facility'])) active @endif">
                                                <a href="#">Academy</a>
                                                <ul>
                                                    <li><a href="{{ route('academy-calender') }}">Academy Calender</a>
                                                    </li>

                                                    <li><a href="{{ route('faculty') }}">Faculty</a></li>
                                                    <li><a href="{{ route('academy-rules') }}">Academy Rules</a></li>
                                                    <li><a href="{{ route('facility') }}">Facility</a></li>
                                                </ul>
                                            </li>


                                            <li class="@if (Route::currentRouteName() == 'mandatory-disclosures' || Route::currentRouteName() == 'mandatory-disclosures.show') active @endif">
                                                <a href="#">Mandatory
                                                    disclosures</a>
                                                <ul>
                                                    <li>
                                                        <a href="{{ route('mandatory-disclosures') }}">Show All</a>
                                                    </li>
                                                    @foreach ($disclosure_menu as $disclosure)
                                                        <li><a
                                                                href="{{ route('mandatory-disclosures.show', $disclosure) }}">{{ $disclosure->name }}</a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </li>

                                            <li class="@if (in_array(Route::currentRouteName(), [
                                                    'admission-process',
                                                    'student-instruction',
                                                    'fee-structure',
                                                    'admission.registration',
                                                ])) active @endif"><a
                                                    href="#">Admission</a>
                                                <ul>
                                                    {{-- <li><a href="{{ route('admission.registration') }}">Apply</a></li> --}}
                                                    <li><a href="{{ route('admission-process') }}">Process</a></li>
                                                    <li><a href="{{ route('student-instruction') }}">Student
                                                            Instruction</a></li>

                                                </ul>
                                            </li>
                                            <li class="@if (Route::currentRouteName() == 'contact') active @endif"><a
                                                    href="{{ route('contact') }}">Contact Us</a></li>
                                        </ul>
                                    </nav>
                                </div><!-- site-navigation end-->
                            </div>
                        </div>
                    </div>
                </div><!-- ttm-stickable-header-w end-->
            </div>
            <!--ttm-header-wrap end -->

        </header>
        <!--header end-->

        <div class="container-fluid" style="background-color:#1e2637;">
            <div class="container py-3">
                <marquee behavior="scroll">
                    <p class="p-0 m-0 text-light">Welcome To Kishan P.G. College Hata, Kushinagar U.P. 274203 |
                        Affilated By
                        DDU Gorakhpur University</p>
                </marquee>
            </div>
        </div>

        {{ $slot }}

        <!--footer start-->
        <footer class="footer widget-footer clearfix" style="background-color: #222c40">
            <div class="second-footer ttm-textcolor-white bg-img2">
                <div class="container">
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 widget-area">
                            <div class="widget widget_text  clearfix">
                                <h3 class="widget-title">About Our Academy</h3>
                                <div class="textwidget widget-text text-justify">
                                    {!! $about_our_academy['body'] !!}
                                </div>

                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3 widget-area">
                            <div class="widget link-widget clearfix">
                                <h3 class="widget-title">Quick Links</h3>
                                <ul id="menu-footer-services">
                                    <li><a href="{{ route('index') }}">Home</a></li>
                                    <li><a href="{{ route('notice-board') }}">Notice Board</a></li>
                                    <li><a href="{{ route('events') }}">Event</a></li>
                                    <li><a href="{{ route('about') }}">About</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-3 widget-area">
                            <div class="widget flicker_widget clearfix">
                                <h3 class="widget-title">Follow Us On</h3>
                                <div class="textwidget widget-text">
                                    <div class="social-icons circle social-hover">
                                        <ul class="list-inline">
                                            <li class="social-facebook"><a class="tooltip-top" target="_blank"
                                                    href="#" data-tooltip="Facebook"><i class="fa fa-facebook"
                                                        aria-hidden="true"></i></a></li>
                                            <li class="social-twitter"><a class="tooltip-top" target="_blank"
                                                    href="#" data-tooltip="Twitter"><i class="fa fa-twitter"
                                                        aria-hidden="true"></i></a></li>
                                            <li class="social-flickr"><a class=" tooltip-top" target="_blank"
                                                    href="#" data-tooltip="flickr"><i class="fa fa-flickr"
                                                        aria-hidden="true"></i></a></li>
                                            <li class="social-linkedin"><a class=" tooltip-top" target="_blank"
                                                    href="#" data-tooltip="LinkedIn"><i class="fa fa-linkedin"
                                                        aria-hidden="true"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bottom-footer-text ttm-bgcolor-darkgrey ttm-textcolor-white">
                <div class="container">
                    <div class="row copyright justify-content-center">
                        <div class="col-6 text-center">
                            <span>
                                Copyright © <span id="year"></span>&nbsp;{{ $setting->site_name }}| Developed by
                                <a href="https://dipankarwebdev.co.in" target="_blank">Dipankar Kumar Pankaj</a>
                            </span>

                        </div>

                    </div>
                </div>
            </div>
        </footer>
        <!--footer end-->

        <!--back-to-top start-->
        <a id="totop" href="#top">
            <i class="fa fa-angle-up"></i>
        </a>
        <!--back-to-top end-->

    </div><!-- page end -->

    <!-- Javascript -->

    <script src="{{ asset('assets/website/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/website/js/tether.min.j') }}s"></script>
    <script src="{{ asset('assets/website/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/website/js/jquery.easing.js') }}"></script>
    <script src="{{ asset('assets/website/js/jquery-waypoints.js') }}"></script>
    <script src="{{ asset('assets/website/js/jquery-validate.js') }}"></script>
    <script src="{{ asset('assets/website/js/owl.carousel.js') }}"></script>
    <script src="{{ asset('assets/website/js/jquery.prettyPhoto.js') }}"></script>
    <script src="{{ asset('assets/website/js/numinate.min6959.js?ver=4.9.3') }}"></script>
    <script src="{{ asset('assets/website/js/lazysizes.min.js') }}"></script>
    <script src="{{ asset('assets/website/js/main.js') }}"></script>
    <script>
        document.getElementById("year").textContent = new Date().getFullYear();
    </script>

    <!-- Javascript end-->
    @yield('page-script')
</body>

</html>
