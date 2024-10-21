@extends('frontend.layouts.app')

@section('template_title')
    About us
@endsection

@section('head')
@endsection
@section('style')
    <link href="https://fonts.cdnfonts.com/css/romelio-sans" rel="stylesheet">

    <style>
        .terriano-section {
            max-width: 1520px;
            margin: 0 auto;
            margin-bottom: 64px;
        }

        .banner-section {
            padding: 120px 60px;
            background-image: url("/images/frontend/about_us_banner.webp");
            background-size: cover;
            background-repeat: no-repeat;
            background-position-x: 87%;
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .mb80 {
            margin-bottom: 80px;
        }

        .fw3 {
            font-weight: 300;
        }

        .overlay-text {
            max-width: 25%;
        }

        @media (max-width: 1550px) {
            .banner-section {
                background-position-x: 79%;
            }


        }

        @media (max-width: 1046px) {
            .banner-section {
                background-position-x: 82%;
            }


        }

        @media (max-width: 768px) {
            .banner-section {
                padding: 50px 13px;
                background-position-x: 83%;
            }

            .overlay-text {
                max-width: 46%;
                padding-right: 34px;
            }
        }

        .terriano-header-section {
            position: relative;
            background-color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .terriano-header-section span {
            padding: 0 24px;
            background-color: white;
            z-index: 2;
        }

        .terriano-header-section::after {
            content: "";
            position: absolute;
            background-color: #E8E4EC;
            height: 2px;
            width: 100%;
            top: 50%;
            z-index: 1;
        }

        .accordion-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;

        }

        .accordion-body {
            margin-left: 56px;
            margin-bottom: 20px;

        }

        .terriano-button[aria-expanded="true"] {
            background-color: var(--gold);
            color: white;
        }

        .terriano-button[aria-expanded="true"] .ti::before {
            content: "\eaf2";
        }

        .terriano-button {
            height: 44px;
            width: 44px;
            border-radius: 50%;
            background-color: var(--gray-10);
            color: var(--gold);
            border: none;
        }

        .ti::before {
            content: "\eb0b";
        }
        .service-section-grid .card {
            background-color: #FAFAFA;
        }
        .service-section-grid {
            display: grid;
            grid-gap: 10px;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
        }

        @media (max-width: 767px) {
            .service-section-grid {
                grid-template-columns: 1fr;
            }
        }


        .service-video p {
            min-height: 70px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 4;
            -webkit-box-orient: vertical;
            text-overflow: ellipsis;
        }

        ..service-section-grid p {
            margin: 0 auto;
        }

        .service-video video {
            height: 100px;
            width: 100px;
            border-radius: 50%;
            margin-bottom: 10px;
            background-color: transparent;
            padding-top: 4px;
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
                    <div class="heading1 mb-3 ">About us</div>
                    <div class="text-violet-medium">
                        Because jewelry is an expression of self, and how you show up in the world should have no limits.
                        That’s why we work with trusted suppliers across the globe, using high-quality, responsibly-sourced
                        materials to create pieces.
                    </div>
                </div>
            </div>
            <div class="terriano-section">
                <div class="heading3 terriano-header-section mb-4">
                    <span>Our story</span>
                </div>
                <div class="text-violet-medium fw3 text-center">
                    Jewelry from this collection embodies elegance and classic style. They can be decorated with beautiful
                    stones, beads, pearls and other elements. Thanks to this, we offer unique bracelets in Ukraine that look
                    harmoniously with different looks and are suitable for a variety of celebrations - from a wedding to a
                    romantic dinner in a restaurant. Given the attractive price of Pandora Timeless bracelets, you can
                    easily combine them with other accessories from the same collection. This will allow you to create
                    original combinations of jewelry that will help you express your personality. A distinctive feature of
                    the jewelry in this collection is the base in the form of large chain links. They symbolize resilience,
                    strength of spirit and reliability. By choosing bracelets through our jewelry catalog, you can reflect a
                    close relationship with another person or emphasize a strong connection with a significant moment or
                    event. </div>
            </div>
            @include('/frontend/partials/serviceSection')
        </div>


    </div>
@endsection


@section('script')
    <script></script>
@endsection
