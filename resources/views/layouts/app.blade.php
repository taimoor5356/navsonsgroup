<!doctype html>
<html lang="en">

<head>

    <!--====== Required meta tags ======-->
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!--====== Title ======-->
    <title>NavsonsGroup</title>

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="{{ asset('assets/images/logo.png') }}" type="image/png">

    <!--====== Bootstrap css ======-->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <!--====== Line Icons css ======-->
    <link rel="stylesheet" href="{{ asset('assets/css/LineIcons.css') }}">

    <!--====== Magnific Popup css ======-->
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">

    <!--====== Default css ======-->
    <link rel="stylesheet" href="{{ asset('assets/css/default.css') }}">

    <!--====== Style css ======-->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Jost:wght@100..900&family=Montserrat+Alternates:wght@600;700;800&family=Raleway:ital,wght@0,100..900;1,100..900&family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&family=Cinzel:wght@400..900&family=Josefin+Sans:ital,wght@0,100..700;1,100..700&family=Jost:wght@100..900&family=Montserrat+Alternates:wght@600;700;800&family=Raleway:ital,wght@0,100..900;1,100..900&family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <style>
        .productSwiper {
            padding: 20px 15px 60px;
        }

        .productSwiper .swiper-slide {
            height: auto;
        }

        .productSwiper .single-pricing {
            height: 100%;
        }

        .productSwiper .swiper-button-next,
        .productSwiper .swiper-button-prev {
            color: #0d2d6c;
            display: none;
        }

        .productSwiper .swiper-pagination-bullet {
            background: #0d2d6c;
            opacity: .5;
        }

        .productSwiper .swiper-pagination-bullet-active {
            opacity: 1;
        }

        .swiper-horizontal>.swiper-pagination-bullets, .swiper-pagination-bullets.swiper-pagination-horizontal, .swiper-pagination-custom, .swiper-pagination-fraction {
            bottom: 0px;
        }

    </style>

</head>

<body>

    <!--====== HEADER PART START ======-->

    <header class="header-area">
        <div class="navgition navgition-transparent" style="border-bottom: 1px solid #c5d9ff">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <nav class="navbar navbar-expand-lg">
                            <a class="navbar-brand" href="javascript:void(0);">
                                <img src="{{ asset('assets/images/headerlogo.png') }}" alt="Logo" height="40px" width="100px">
                            </a>

                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarOne" aria-controls="navbarOne" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                                <span class="toggler-icon"></span>
                            </button>

                            <div class="collapse navbar-collapse sub-menu-bar" id="navbarOne">
                                <ul class="navbar-nav m-auto">
                                    <li class="nav-item active">
                                        <a class="page-scroll" href="#home">HOME</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#service">SERVICES</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="page-scroll" href="#contact">CONTACT</a>
                                    </li>
                                </ul>
                            </div>

                            <div class="navbar-social d-none d-sm-flex align-items-center">
                                <span>FOLLOW US</span>
                                <ul>
                                    <li><a href="javascript:void(0);"><i class="lni-facebook-filled"></i></a></li>
                                    <li><a href="javascript:void(0);"><i class="lni-twitter-original"></i></a></li>
                                    <li><a href="javascript:void(0);"><i class="lni-instagram-original"></i></a></li>
                                    <li><a href="javascript:void(0);"><i class="lni-linkedin-original"></i></a></li>                                  
                                </ul>
                            </div>
                        </nav> <!-- navbar -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- navgition -->

        <div id="home" class="header-hero bg_cover" style="background-image: url({{ asset('assets/images/header-bg.jpg') }})">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-lg-10">
                        <div class="header-content text-center">
                            <h1 class="header-title"><span style="font-size: 60px; color: #0d2d6c; font-family: Cinzel, serif; font-weight: bold">NAVSONS</span> <span style="font-size: 60px; color: #df1933; font-family: Cinzel Decorative, serif; font-weight: bold">GROUP</span></h1>
                            <p class="text" style="color: #000; font-size: 13px; line-height: inherit">Committed to innovation, quality, and sustainable growth across multiple industries. Founded with a vision to build impactful businesses, we deliver solutions that improve everyday life and empower communities.</p>
                            <ul class="header-btn">
                                <li><a class="main-btn btn-one" href="tel:+923000055563">Call Us</a></li>
                                {{--<li><a class="main-btn btn-two video-popup" href="https://www.youtube.com/watch?v=r44RKWyfcFw">WATCH THE VIDEO <i class="lni-play"></i></a></li>--}}
                            </ul>
                        </div> <!-- header content -->
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
            <div class="header-shape">
                <img src="{{ asset('assets/images/header-shape.svg') }}" alt="shape">
            </div>
        </div> <!-- header content -->
    </header>

    <!--====== HEADER PART ENDS ======-->

    <!--====== SERVICES PART START ======-->

    <section id="service" class="services-area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="section-title pb-10">
                        <h4 class="title">Our Impact</h4>
                        <p class="text">
                            Every milestone reflects our dedication to innovation, quality, and long-term growth.
                        </p>
                    </div> <!-- section title -->
                </div>
            </div> <!-- row -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="services-content mt-40 d-sm-flex">
                                <div class="services-icon">
                                    <i class="lni-certificate"></i>
                                </div>
                                <div class="services-content media-body">
                                    <h4 class="services-title">6+ Years of Experience</h4>
                                    <p class="text">Delivering innovative solutions <br> with proven industry expertise. </p>
                                </div>
                            </div> <!-- services content -->
                        </div>
                        <div class="col-md-6">
                            <div class="services-content mt-40 d-sm-flex">
                                <div class="services-icon">
                                    <i class="lni-briefcase"></i>
                                </div>
                                <div class="services-content media-body">
                                    <h4 class="services-title">25+ Projects <br>Delivered</h4>
                                    <p class="text">Successfully completed projects across diverse industries.</p>
                                </div>
                            </div> <!-- services content -->
                        </div>
                        <div class="col-md-6">
                            <div class="services-content mt-40 d-sm-flex">
                                <div class="services-icon">
                                    <i class="lni-users"></i>
                                </div>
                                <div class="services-content media-body">
                                    <h4 class="services-title">20+ Happy Clients</h4>
                                    <p class="text">Building long-term relationships <br> through trust and quality.</p>
                                </div>
                            </div> <!-- services content -->
                        </div>
                        <div class="col-md-6">
                            <div class="services-content mt-40 d-sm-flex">
                                <div class="services-icon">
                                    <i class="lni-network"></i>
                                </div>
                                <div class="services-content media-body">
                                    <h4 class="services-title">3 Business Verticals</h4>
                                    <p class="text">Expanding across technology, digital, and automotive industries.</p>
                                </div>
                            </div> <!-- services content -->
                        </div>
                    </div> <!-- row -->
                </div> <!-- row -->
            </div> <!-- row -->
        </div> <!-- conteiner -->
        <div class="services-image d-lg-flex align-items-center">
            <div class="image">
                <img src="{{ asset('assets/images/services.png') }}" alt="Services">
            </div>
        </div> <!-- services image -->
    </section>

    <!--====== SERVICES PART ENDS ======-->

    <!--====== Our Products PART START ======-->

    <section id="pricing" class="pricing-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section-title text-center pb-10">
                        <h4 class="title">Our Services</h4>
                        <p class="text">Empowering businesses with reliable technology, digital innovation, and premium automotive services under one trusted group.</p>
                    </div> <!-- section title -->
                </div>
            </div> <!-- row -->
            <div class="row swiper productSwiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="single-pricing pro mt-40">
                            <div class="pricing-baloon">
                                <img src="{{ asset('assets/images/baloon.svg') }}" alt="baloon">
                            </div>
                            <div class="pricing-header">
                                <h5 class="sub-title">Technology</h5>
                                <span class="price">Custom Softwares</span>
                                <p class="year">Web, Mobile & AI Solutions</p>
                            </div>
                            <div class="pricing-list">
                                <ul>
                                    <li><i class="lni-check-mark-circle"></i> Web & Mobile Development</li>
                                    <li><i class="lni-check-mark-circle"></i> AI-Powered Business Solutions</li>
                                    <li><i class="lni-check-mark-circle"></i> ERP & CRM Development</li>
                                    <li><i class="lni-check-mark-circle"></i> Cloud & API Integrations</li>
                                </ul>
                            </div>
                            <div class="pricing-btn text-center">
                                <a class="main-btn" href="javascript:void(0);">Explore Services</a>
                            </div>
                            <div class="buttom-shape">
                                <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg') }}" viewBox="0 0 350 112.35"><defs><style>.color-2{fill:#0d2d6c;isolation:isolate;}.cls-1{opacity:0.1;}.cls-2{opacity:0.2;}.cls-3{opacity:0.4;}.cls-4{opacity:0.6;}</style></defs><title>bottom-part1</title><g id="bottom-part"><g id="Group_747" data-name="Group 747"><path id="Path_294" data-name="Path 294" class="cls-1 color-2" d="M0,24.21c120-55.74,214.32,2.57,267,0S349.18,7.4,349.18,7.4V82.35H0Z" transform="translate(0 0)"/><path id="Path_297" data-name="Path 297" class="cls-2 color-2" d="M350,34.21c-120-55.74-214.32,2.57-267,0S.82,17.4.82,17.4V92.35H350Z" transform="translate(0 0)"/><path id="Path_296" data-name="Path 296" class="cls-3 color-2" d="M0,44.21c120-55.74,214.32,2.57,267,0S349.18,27.4,349.18,27.4v74.95H0Z" transform="translate(0 0)"/><path id="Path_295" data-name="Path 295" class="cls-4 color-2" d="M349.17,54.21c-120-55.74-214.32,2.57-267,0S0,37.4,0,37.4v74.95H349.17Z" transform="translate(0 0)"/></g></g></svg>
                            </div>
                        </div> <!-- single pricing -->
                    </div>

                    <div class="swiper-slide">
                        <div class="single-pricing mt-40">
                            <div class="pricing-header text-center">
                                <h5 class="sub-title">Online Solutions</h5>
                                <span class="price">Digital Growth</span>
                                <p class="year">Marketing & Online Presence</p>
                            </div>
                            <div class="pricing-list">
                                <ul>
                                    <li><i class="lni-check-mark-circle"></i> Online Delivery Services</li>
                                    <li><i class="lni-check-mark-circle"></i> E-Commerce Solutions</li>
                                    <li><i class="lni-check-mark-circle"></i> SEO & Digital Marketing</li>
                                    <li><i class="lni-check-mark-circle"></i> Branding & Business Consulting</li>
                                </ul>
                            </div>
                            <div class="pricing-btn text-center">
                                <a class="main-btn" href="javascript:void(0);">Learn More</a>
                            </div>
                            <div class="buttom-shape">
                                <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg') }}" viewBox="0 0 350 112.35"><defs><style>.color-1{fill:#2bdbdc;isolation:isolate;}.cls-1{opacity:0.1;}.cls-2{opacity:0.2;}.cls-3{opacity:0.4;}.cls-4{opacity:0.6;}</style></defs><title>bottom-part1</title><g id="bottom-part"><g id="Group_747" data-name="Group 747"><path id="Path_294" data-name="Path 294" class="cls-1 color-1" d="M0,24.21c120-55.74,214.32,2.57,267,0S349.18,7.4,349.18,7.4V82.35H0Z" transform="translate(0 0)"/><path id="Path_297" data-name="Path 297" class="cls-2 color-1" d="M350,34.21c-120-55.74-214.32,2.57-267,0S.82,17.4.82,17.4V92.35H350Z" transform="translate(0 0)"/><path id="Path_296" data-name="Path 296" class="cls-3 color-1" d="M0,44.21c120-55.74,214.32,2.57,267,0S349.18,27.4,349.18,27.4v74.95H0Z" transform="translate(0 0)"/><path id="Path_295" data-name="Path 295" class="cls-4 color-1" d="M349.17,54.21c-120-55.74-214.32,2.57-267,0S0,37.4,0,37.4v74.95H349.17Z" transform="translate(0 0)"/></g></g></svg>
                            </div>
                        </div> <!-- single pricing -->
                    </div>
                    
                    <div class="swiper-slide">
                        <div class="single-pricing enterprise mt-40">
                            <div class="pricing-flower">
                                <img src="{{ asset('assets/images/automotive.png') }}" alt="flower">
                            </div>
                            <div class="pricing-header text-right">
                                <h5 class="sub-title">Automotive</h5>
                                <span class="price">Premium Care</span>
                                <p class="year">Automotive Solutions</p>
                            </div>
                            <div class="pricing-list">
                                <ul>
                                    <li><i class="lni-check-mark-circle"></i> Professional Car Wash</li>
                                    <li><i class="lni-check-mark-circle"></i> Interior & Exterior Detailing</li>
                                    <li><i class="lni-check-mark-circle"></i> Oil Change & Maintenance</li>
                                    <li><i class="lni-check-mark-circle"></i> Premium Customer Experience</li>
                                </ul>
                            </div>
                            <div class="pricing-btn text-center">
                                <a class="main-btn" href="javascript:void(0);">Discover More</a>
                            </div>
                            <div class="buttom-shape">
                                <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg') }}" viewBox="0 0 350 112.35"><defs><style>.color-3{fill:#4da422;isolation:isolate;}.cls-1{opacity:0.1;}.cls-2{opacity:0.2;}.cls-3{opacity:0.4;}.cls-4{opacity:0.6;}</style></defs><title>bottom-part1</title><g id="bottom-part"><g id="Group_747" data-name="Group 747"><path id="Path_294" data-name="Path 294" class="cls-1 color-3" d="M0,24.21c120-55.74,214.32,2.57,267,0S349.18,7.4,349.18,7.4V82.35H0Z" transform="translate(0 0)"/><path id="Path_297" data-name="Path 297" class="cls-2 color-3" d="M350,34.21c-120-55.74-214.32,2.57-267,0S.82,17.4.82,17.4V92.35H350Z" transform="translate(0 0)"/><path id="Path_296" data-name="Path 296" class="cls-3 color-3" d="M0,44.21c120-55.74,214.32,2.57,267,0S349.18,27.4,349.18,27.4v74.95H0Z" transform="translate(0 0)"/><path id="Path_295" data-name="Path 295" class="cls-4 color-3" d="M349.17,54.21c-120-55.74-214.32,2.57-267,0S0,37.4,0,37.4v74.95H349.17Z" transform="translate(0 0)"/></g></g></svg>
                            </div>
                        </div> <!-- single pricing -->
                    </div>
                </div>

                <div class="swiper-pagination"></div>

                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div> <!-- row -->
        </div> <!-- conteiner -->
    </section>

    <!--====== Our Products PART ENDS ======-->
    
     <!--====== CALL TO ACTION PART START ======-->

    <section id="call-to-action" class="call-to-action">
        <div class="call-action-image">
            <img src="{{ asset('assets/images/call-to-action.png') }}" alt="call-to-action">
        </div>
        
        <div class="container-fluid">
            <div class="row justify-content-end">
                <div class="col-lg-6">
                    <div class="call-action-content text-center">
                        <h2 class="call-title">Curious to Learn More? Stay Tuned</h2>
                        <form class="call-newsletter js-subscribe-form" action="{{ route('subscribe.store') }}" method="post" novalidate>
                            @csrf
                            <i class="lni-envelope"></i>
                            <input type="email" name="email" placeholder="john@email.com" required>
                            <button type="submit">SUBSCRIBE</button>
                        </form>
                        <p class="form-message subscribe-message mt-15"></p>
                    </div> <!-- slider-content -->
                </div>
            </div> <!-- row -->
        </div> <!-- container -->
    </section>

    <!--====== CALL TO ACTION PART ENDS ======-->
    
    <!--====== CONTACT PART START ======-->

    <section id="contact" class="contact-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="section-title text-center pb-10">
                        <h4 class="title">Get In touch</h4>
                    </div> <!-- section title -->
                </div>
            </div> <!-- row -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-form">
                        <form id="contact-form" action="{{ route('contact.store') }}" method="post" data-toggle="validator">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="single-form form-group">
                                        <input type="text" name="name" placeholder="Your Name" data-error="Name is required." required="required">
                                        <div class="help-block with-errors"></div>
                                    </div> <!-- single form -->
                                </div>
                                <div class="col-md-6">
                                    <div class="single-form form-group">
                                        <input type="email" name="email" placeholder="Your Email" data-error="Valid email is required." required="required">
                                        <div class="help-block with-errors"></div>
                                    </div> <!-- single form -->
                                </div>
                                <div class="col-md-6">
                                    <div class="single-form form-group">
                                        <input type="text" name="subject" placeholder="Subject" data-error="Subject is required." required="required">
                                        <div class="help-block with-errors"></div>
                                    </div> <!-- single form -->
                                </div>
                                <div class="col-md-6">
                                    <div class="single-form form-group">
                                        <input type="text" name="phone" placeholder="Phone" data-error="Phone is required." required="required">
                                        <div class="help-block with-errors"></div>
                                    </div> <!-- single form -->
                                </div>
                                <div class="col-md-12">
                                    <div class="single-form form-group">
                                        <textarea placeholder="Your Mesaage" name="message" data-error="Please, leave us a message." required="required"></textarea>
                                        <div class="help-block with-errors"></div>
                                    </div> <!-- single form -->
                                </div>
                                <p class="form-message"></p>
                                <div class="col-md-12">
                                    <div class="single-form form-group text-center">
                                        <button type="submit" class="main-btn">send message</button>
                                    </div> <!-- single form -->
                                </div>
                            </div> <!-- row -->
                        </form>
                    </div> <!-- row -->
                </div>
            </div> <!-- row -->
        </div> <!-- conteiner -->
    </section>

    <!--====== CONTACT PART ENDS ======-->

    <!--====== FOOTER PART START ======-->

    <footer id="footer" class="footer-area">
        <div class="footer-widget">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="footer-logo-support d-md-flex align-items-end justify-content-between w-100">
                            <div class="footer-logo d-flex align-items-end justify-content-between">
                                <a class="mt-30" href="index.html"><img src="{{ asset('assets/images/headerlogo.png') }}" height="50px" width="130px" alt="Logo"></a>
                            </div> <!-- footer logo -->
                            
                        </div> <!-- footer logo support -->
                    </div>
                </div> <!-- row -->
                <div class="row">
                    <div class="col-12">
                        <ul class="social mt-30" style="display: flex; gap: 10px">
                            <li><a href="javascript:void(0);"><i class="lni-facebook-filled" style="font-size: 20px;"></i></a></li>
                            <li><a href="javascript:void(0);"><i class="lni-twitter-original" style="font-size: 20px;"></i></a></li>
                            <li><a href="javascript:void(0);"><i class="lni-instagram-original" style="font-size: 20px;"></i></a></li>
                            <li><a href="javascript:void(0);"><i class="lni-linkedin-original" style="font-size: 20px;"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="footer-link">
                            <h6 class="footer-title">Company</h6>
                            <ul>
                                <li><a href="javascript:void(0);">About</a></li>
                                <li><a href="javascript:void(0);">Contact</a></li>
                                <li><a href="javascript:void(0);">Career</a></li>

                            </ul>
                        </div> <!-- footer link -->
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="footer-link">
                            <h6 class="footer-title">Product & Services</h6>
                            <ul>
                                <li><a href="javascript:void(0);">Products</a></li>
                                <li><a href="javascript:void(0);">Business</a></li>
                                <li><a href="javascript:void(0);">Developer</a></li>
                            </ul>
                        </div> <!-- footer link -->
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-5">
                        <div class="footer-link">
                            <h6 class="footer-title">Help & Suuport</h6>
                            <ul>
                                <li><a href="javascript:void(0);">Support Center</a></li>
                                <li><a href="javascript:void(0);">FAQ</a></li>
                                <li><a href="javascript:void(0);">Terms & Conditions</a></li>
                            </ul>
                        </div> <!-- footer link -->
                    </div>
                    {{--<div class="col-lg-4 col-md-6 col-sm-7">
                        <div class="footer-newsletter">
                            <h6 class="footer-title">Subscribe Newsletter</h6>
                            <div class="newsletter">
                                <form class="js-subscribe-form" action="{{ route('subscribe.store') }}" method="post" novalidate>
                                    @csrf
                                    <input type="email" name="email" placeholder="Your Email" required>
                                    <button type="submit"><i class="lni-angle-double-right"></i></button>
                                </form>
                            </div>
                            <p class="form-message subscribe-message"></p>
                            <p class="text">Subscribe weekly newsletter to stay upto date. We don’t send spam.</p>
                        </div> <!-- footer newsletter -->
                    </div>--}}
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- footer widget -->
        
        <div class="footer-copyright">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="copyright text-center">
                            <p class="text">Copyright <a rel="nofollow" href="https://navsonsgroup.com">NavsonsGroup</a></p>
                        </div>
                    </div>
                </div> <!-- row -->
            </div> <!-- container -->
        </div> <!-- footer copyright -->
    </footer>

    <!--====== FOOTER PART ENDS ======-->

    <!--====== BACK TO TOP PART START ======-->

    <a class="back-to-top" href="javascript:void(0);"><i class="lni-chevron-up"></i></a>

    <!--====== BACK TO TOP PART ENDS ======-->


    <!--====== jquery js ======-->
    <script src="{{ asset('assets/js/vendor/modernizr-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/jquery-1.12.4.min.js') }}"></script>

    <!--====== Bootstrap js ======-->
    <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/popper.min.js') }}"></script>

    <!--====== Ajax Contact js ======-->
    <script src="{{ asset('assets/js/ajax-contact.js') }}"></script>

    <!--====== Scrolling Nav js ======-->
    <script src="{{ asset('assets/js/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('assets/js/scrolling-nav.js') }}"></script>

    <!--====== Validator js ======-->
    <script src="{{ asset('assets/js/validator.min.js') }}"></script>

    <!--====== Magnific Popup js ======-->
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>

    <!--====== Main js ======-->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


    <script>
        new Swiper(".productSwiper", {
            loop: true,
            speed: 900,
            spaceBetween: 30,
            grabCursor: true,

            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },

            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },

            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },

            breakpoints: {
                0: {
                    slidesPerView: 1,
                },
                768: {
                    slidesPerView: 2,
                },
                1200: {
                    slidesPerView: 3,
                }
            }
        });
    </script>

</body>

</html>
