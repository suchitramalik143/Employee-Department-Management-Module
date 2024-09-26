@extends('frontend.layouts.app')

@section('template_title')
    About us
@endsection

@section('head')
@endsection
@section('style')
    <link href="https://fonts.cdnfonts.com/css/romelio-sans" rel="stylesheet">

    <style>
        .btn-gold {
            background-color: #D7B56D;
            color: hsl(0, 12%, 95%);
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
        }

        .btn-gold:hover {
            background-color: #C1A257;
            color: hsl(0, 12%, 95%);
        }

        .btn-outline-gold {
            background-color: #F7F8F8;
            color: #D7B56D;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
        }

        .btn-outline-gold:hover {
            background-color: #D7B56D;
            color: #FFFFFF;
        }

        .mb98 {
            margin-bottom: 98px;
        }

        .ps-5-5 {
            padding-left: 3.5rem !important;
        }

        .bg-gold {
            background-color: #D7B56D;
        }

        .bg-light-gray {
            background-color: #F7F8F8;
        }

        .text-gold {
            color: #D7B56D;
        }


        .faq-section {
            width: 640px;
        }

        @media (max-width: 768px) {
            .faq-card {
                width: 100%;
                padding: 20px;
            }

            .ps-5-5 {
                padding-left: 2.5rem !important;
            }

            .mb98 {
                margin-bottom: 40px;
            }

            .mb-3 {
                margin-bottom: 32px;
            }

            .fs-2 {
                font-size: 1.5rem;
            }

            .container-xl {
                padding: 0 10px;
            }

            .delivery::after,
            .delivery::before {
                width: 40%;
                top: 65%;
                bottom: 35%;
            }
        }

        @media (max-width: 576px) {
            .fs-2 {
                font-size: 1.25rem;
            }

            .ps-5-5 {
                padding-left: 2.5rem !important;
            }

            .avatar {
                width: 32px;
                height: 32px;
            }

            .faq-card {
                padding: 15px;
            }

            .delivery::after,
            .delivery::before {
                width: 50%;
            }
        }

        .banner-section {
            height: 360px;
            background-image: url("/images/frontend/about_us_banner.png");
            background-size: cover;
            background-repeat: no-repeat;
            background-position-x: 40px;
            display: flex;
            align-items: center;
            margin-bottom: 80px;
        }

        .banner-title {
            font-size: 28px;
            font-weight: 400;
        }



        .mb80 {
            margin-bottom: 80px;
        }

        .fw3 {
            font-weight: 300;
        }

        .overlay-text {
            color: #9079A3;
            max-width: 25%;
            font-size: 1.5rem;

        }

        @media (max-width: 1550px) {
            .banner-section {
                height: 360px;
                padding: 10px;
                background-position-x: 79%;
            }

            .overlay-text {
                max-width: 50%;
                font-size: 1.2rem;
                padding-right: 46px;
            }
        }

        @media (max-width: 1046px) {
            .banner-section {
                height: 360px;
                padding: 10px;
                background-position-x: 82%;
            }

            .overlay-text {
                max-width: 60%;
                font-size: 1.2rem;
                padding-right: 46px;
            }
        }

        @media (max-width: 768px) {
            .banner-section {
                height: 339px;
                padding: 10px;
                background-position-x: 86%;
            }

            .overlay-text {
                max-width: 58%;
                font-size: 12px;
                padding-bottom: 26px;
            }

        }
    </style>
@endsection

@section('breadcrumb')
@endsection

@section('content')
    <div class="page  full-height-page">
        <div class="container-xl ">

            <div class="banner-section">
                <div class="overlay-text ">
                    <h2 class="banner-title ffr">About us</h2>
                    <p class="fs-4 ">
                        Because jewelry is an expression of self, and how you show up in the world should have no limits.
                        That’s why we work with trusted suppliers across the globe, using high-quality, responsibly-sourced
                        materials to create pieces.
                    </p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="row align-items-center mb-3">
                    <div class="col">
                        <div class="border-bottom"></div>
                    </div>
                    <div class="col-auto">
                        <div class="fs-2 ffr">
                            Our story
                        </div>
                    </div>
                    <div class="col">
                        <div class="border-bottom"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="lh1625">Jewelry from this collection embodies elegance and classic style. They can be decorated with
                        beautiful stones, beads, pearls and other elements. Thanks to this, we offer unique bracelets in
                        Ukraine that look harmoniously with different looks and are suitable for a variety of celebrations -
                        from a wedding to a romantic dinner in a restaurant. Given the attractive price of Pandora Timeless
                        bracelets, you can easily combine them with other accessories from the same collection. This will
                        allow you to create original combinations of jewelry that will help you express your personality. A
                        distinctive feature of the jewelry in this collection is the base in the form of large chain links.
                        They symbolize resilience, strength of spirit and reliability. By choosing bracelets through our
                        jewelry catalog, you can reflect a close relationship with another person or emphasize a strong
                        connection with a significant moment or event.</div>
                </div>

            </div>

        </div>
    </div>
@endsection


@section('script')
    <script></script>
@endsection
