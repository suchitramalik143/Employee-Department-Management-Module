@extends('frontend.layouts.app')

@section('template_title')
    About us
@endsection

@section('head')
@endsection
@section('style')
    <style>
        .mb98 {
            margin-bottom: 98px;
        }

        .mb64 {
            margin-bottom: 64px;
        }

        .ps-5-5 {
            padding-left: 2.5rem !important;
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

        .full-height-page {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }

        .container-xl {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 0 15px;
        }

        .faq-card {
            width: 1520px;
            margin-bottom: 30px;
        }

        /* .delivery::after {
            content: "";
            height: 2px;
            width: 22%;
            position: absolute;
            background: #E8E4EC;
            top: 71%;
            right: 24%;
            z-index: 0;
        }

        .delivery::before {
            content: "";
            height: 2px;
            width: 22%;
            position: absolute;
            background: #E8E4EC;
            bottom: 29%;
            left: 24%;
            z-index: 0;
        } */

        @media (max-width: 1520px) {
            .faq-card {
                width: 100%;
                padding: 20px;
            }

            .ps-5-5 {
                padding-left: 1rem !important;
            }

            .mb98 {
                margin-bottom: 40px;
            }

            .mb64 {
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
                padding-left: 0.5rem !important;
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
    </style>
@endsection

@section('breadcrumb')
@endsection

@section('content')
    <div class="page  full-height-page">
        <div class="container-xl ">
            <div class=" mb98 px-200">
                <img class="" src="{{ asset('images/frontend/terriano_about_us.png') }}" />

            </div>
            <div class="faq-card border-0 mb64">
                <div class="row align-items-center mb-4">
                    <div class="col">
                        <div class="border-bottom"></div>
                    </div>
                    <div class="col-auto">
                        <div class="fs-2 px-2 ">
                            Our story
                        </div>
                    </div>
                    <div class="col">
                        <div class="border-bottom"></div>
                    </div>
                </div>
                <div class="mb20 text-center">
                    <div class=" fw3 lh1625">
                        Jewelry from this collection embodies elegance and classic style. They can be decorated with
                        beautiful stones, beads, pearls and other elements. Thanks to this, we offer unique bracelets in
                        Ukraine that look harmoniously with different looks and are suitable for a variety of celebrations -
                        from a wedding to a romantic dinner in a restaurant. Given the attractive price of Pandora Timeless
                        bracelets, you can easily combine them with other accessories from the same collection. This will
                        allow you to create original combinations of jewelry that will help you express your personality. A
                        distinctive feature of the jewelry in this collection is the base in the form of large chain links.
                        They symbolize resilience, strength of spirit and reliability. By choosing bracelets through our
                        jewelry catalog, you can reflect a close relationship with another person or emphasize a strong
                        connection with a significant moment or event.
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection


@section('script')
    <script></script>
@endsection
