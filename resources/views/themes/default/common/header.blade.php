<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="description" content="Blood Hospital">
    <title>Blood Hospital</title>
    <link rel="icon" href="{{ asset('themes-assets/images/favicon/favicon.png')}}" type="image/png">
    <link rel="stylesheet" href="{{ asset('themes-assets/use.fontawesome.com/releases/v5.15.3/css/all.css')}}">
    @yield('new_css')
    <link rel="stylesheet" href="{{ asset('themes-assets/css/libraries.css')}}">
    <link rel="stylesheet" href="{{ asset('themes-assets/css/style.css')}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.css" />
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.1/dist/fancybox/fancybox.umd.js"></script>
    <script>
        Fancybox.bind("[data-fancybox]", {
            // Your custom options
        });
    </script>
</head>

<body>
    <div class="wrapper">
        <!-- <div class="preloader">
            <div class="loading"><span></span><span></span><span></span><span></span></div>
        </div> -->

        <header class="header header-layout3">
            <div class="header-topbar">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-12">
                            <div class="d-flex align-items-center justify-content-between">
                                <ul class="contact__list d-flex flex-wrap align-items-center list-unstyled mb-0">
                                    <li>
                                        <button class="miniPopup-emergency-trigger" type="button">24/7
                                            Emergency</button>
                                        <div id="miniPopup-emergency" class="miniPopup miniPopup-emergency text-center">
                                            <div class="emergency__icon">
                                                <i class="icon-call3"></i>
                                            </div>
                                            <a href="tel: {{$setting->phone}}" class="phone__number">
                                                <!-- <i class="icon-phone"></i> -->
                                                <span>{{$setting->phone}}</span>
                                            </a>
                                            <p>
                                                {{$setting->welcome_title}}
                                            </p>

                                        </div>
                                    </li>
                                    <li>
                                        <i class="icon-phone"></i><a href="tel:+5565454117">Emergency Line: {{ $setting->phone }}</a>
                                    </li>
                                    <li>
                                        <i class="icon-location"></i><a href="#">Location: {{ $setting->location1 }}</a>
                                    </li>
                                    <li>
                                        <i class="icon-clock"></i><a href="contact-us.html">Mon - Fri: 8:00 am - 7:00
                                            pm</a>
                                    </li>
                                </ul>
                                <div class="d-flex">
                                    <ul class="social-icons list-unstyled mb-0 mr-30">
                                        <li><a href="{{$setting->facebook_link}}" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="{{$setting->instagram_link}}" target="_blank"><i class="fab fa-instagram"></i></a></li>
                                        <li><a href="{{$setting->twitter_link}}" target="_blank"><i class="fab fa-twitter"></i></a></li>
                                        <!-- <li><a href="#" target="_blank"><i class="fab fa-whatsapp"></i></a></li> -->
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <nav class="navbar navbar-expand-lg sticky-navbar">
                <div class="container">
                    <a class="navbar-brand" href="{{url('/')}}">
                        <img src="{{ asset('themes-assets/images/logo/logo-dark.png') }}" class="logo-dark" alt="logo">
                    </a>
                    <button class="navbar-toggler" type="button">
                        <span class="menu-lines"><span></span></span>
                    </button>
                    <div class="collapse navbar-collapse" id="mainNavigation">
                        <ul class="navbar-nav ml-auto">
                            <li class="nav__item">
                                <a href="{{url('/')}}" class="nav__item-link">Home</a>
                            </li>
                            @if ($navigations->count())
                                @foreach ($navigations as $row)
                                    <li class="nav__item">
                                        <a href="{{ url('page/' . posttype_url($row->uri)) }}" class="nav__item-link">{{ $row->post_type }}</a>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                        <button class="close-mobile-menu d-block d-lg-none"><i class="fas fa-times"></i></button>
                    </div>
                </div>
            </nav>
        </header>

