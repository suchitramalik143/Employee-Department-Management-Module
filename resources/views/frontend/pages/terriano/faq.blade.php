@extends('frontend.layouts.app')

@section('template_title')
    Faq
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
            background-image: url("/images/frontend/faq_banner.png");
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
                max-width: 25%;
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
                max-width: 25%;
                font-size: 1.2rem;
                padding-right: 46px;
            }
        }

        @media (max-width: 768px) {
            .banner-section {
                height: 382px;
                padding: 10px;
                background-position-x: 83%;
            }

            .overlay-text {
                max-width: 66%;
                font-size: 1.2rem;
                padding-bottom: 197px;
            }
        }
    </style>
@endsection

@section('breadcrumb')
@endsection

@section('content')
    <div class="page  full-height-page">
        <div class="container-xl ">
            {{-- <div class=" mb98 px-200">
                <img class="" src="{{ asset('images/frontend/faq_banner.png') }}" />

            </div> --}}
            <div class="banner-section">
                <div class="overlay-text ">
                    <h2 class="banner-title ffr">FAQ</h2>
                    <p class="fs-4">
                        The FAQ section will help you find answers to all your questions. If your question is not in the
                        list, please contact the support chat room.
                    </p>
                </div>
            </div>

            <div class="row justify-content-center mb-3">
                <div class="faq-section">
                    <div class="row align-items-center mb-4">
                        <div class="col">
                            <div class="border-bottom"></div>
                        </div>
                        <div class="col-auto">
                            <div class="fs-2 ffr">
                                Delivery
                            </div>
                        </div>
                        <div class="col">
                            <div class="border-bottom"></div>
                        </div>
                    </div>
                    <div class="mb20">
                        <div class="accordion-item border-0">
                            <div class="row  mb-3 align-items-center  ">
                                <div class="col-auto">
                                    <button class="btn btn-gold " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faq1" aria-expanded="true">
                                        <i class="ti ti-minus fs-3"></i>
                                    </button>
                                </div>
                                <div class="col">
                                    <div class="ffr ">Why should I buy online? </div>
                                </div>
                            </div>
                            <div id="faq1" class="accordion-collapse collapse show mb-3">
                                <div class="accordion-body pt-0">
                                    <div class="ps-5-5 fw3 lh1625">
                                        You can order easily using our online platform. When you find a product you
                                        need,
                                        you can
                                        add it
                                        to cart, login and go through the ordering process. After the order is ready,
                                        you
                                        will
                                        receive
                                        order summary to your email. Order summary will also be stored to your account.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0">
                            <div class="row mb20 align-items-center">
                                <div class="col-auto">
                                    <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faq2" aria-expanded="true">
                                        <i class="ti ti-plus fs-3"></i>
                                    </button>
                                </div>
                                <div class="col">
                                    <div class="ffr">
                                        How can I order?
                                    </div>
                                </div>
                            </div>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                                <div class="accordion-body pt-0">
                                    <div class="ps-5-5 fw3 lh1625">
                                        Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt beatae
                                        vero
                                        aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                        Architecto incidunt saepe asperiores illo sit?
                                        Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                        veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident! Rem
                                        sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                        Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto, cumque
                                        nam
                                        non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro nobis
                                        nulla voluptatem praesentium omnis.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0">
                        <div class="row mb20 align-items-center">
                            <div class="col-auto">
                                <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq3" aria-expanded="true">
                                    <i class="ti ti-plus fs-3"></i>
                                </button>
                            </div>
                            <div class="col">
                                <div class="ffr">
                                    What information should I input when ordering?
                                </div>
                            </div>
                        </div>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                            <div class="accordion-body pt-0">
                                <div class="ps-5-5 fw3 lh1625">
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt beatae
                                    vero
                                    aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                    Architecto incidunt saepe asperiores illo sit?
                                    Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                    veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident! Rem
                                    sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                    Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto, cumque
                                    nam
                                    non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro nobis
                                    nulla voluptatem praesentium omnis.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0">
                        <div class="row mb20 align-items-center">
                            <div class="col-auto">
                                <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq4" aria-expanded="true">
                                    <i class="ti ti-plus fs-3"></i>
                                </button>
                            </div>
                            <div class="col">
                                <div class="ffr">
                                    Can I use pro-forma invoice?
                                </div>
                            </div>
                        </div>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                            <div class="accordion-body pt-0">
                                <div class="ps-5-5 fw3 lh1625">
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt beatae
                                    vero
                                    aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                    Architecto incidunt saepe asperiores illo sit?
                                    Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                    veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident! Rem
                                    sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                    Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto, cumque
                                    nam
                                    non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro nobis
                                    nulla voluptatem praesentium omnis.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center mb-3">
                <div class="faq-section">
                    <div class="row align-items-center mb-4">
                        <div class="col">
                            <div class="border-bottom"></div>
                        </div>
                        <div class="col-auto">
                            <div class="fs-2 ffr">
                                Payment </div>
                        </div>
                        <div class="col">
                            <div class="border-bottom"></div>
                        </div>
                    </div>

                    <div class="accordion-item border-0">
                        <div class="row mb20 align-items-center">
                            <div class="col-auto">
                                <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq5" aria-expanded="true">
                                    <i class="ti ti-plus fs-3"></i>
                                </button>
                            </div>
                            <div class="col">
                                <div class="ffr">
                                    What should I do if the payment is not accepted?
                                </div>
                            </div>
                        </div>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                            <div class="accordion-body pt-0">
                                <div class="ps-5-5 fw3 lh1625">
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt beatae
                                    vero
                                    aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                    Architecto incidunt saepe asperiores illo sit?
                                    Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                    veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident! Rem
                                    sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                    Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto, cumque
                                    nam
                                    non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro nobis
                                    nulla voluptatem praesentium omnis.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0">
                        <div class="row mb20 align-items-center">
                            <div class="col-auto">
                                <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq6" aria-expanded="true">
                                    <i class="ti ti-plus fs-3"></i>
                                </button>
                            </div>
                            <div class="col">
                                <div class="ffr">
                                    How can I change delivery address?
                                </div>
                            </div>
                        </div>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                            <div class="accordion-body pt-0">
                                <div class="ps-5-5 fw3 lh1625">
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt beatae
                                    vero
                                    aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                    Architecto incidunt saepe asperiores illo sit?
                                    Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                    veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident! Rem
                                    sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                    Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto, cumque
                                    nam
                                    non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro nobis
                                    nulla voluptatem praesentium omnis.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0">
                        <div class="row mb20 align-items-center">
                            <div class="col-auto">
                                <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq7" aria-expanded="true">
                                    <i class="ti ti-plus fs-3"></i>
                                </button>
                            </div>
                            <div class="col">
                                <div class="ffr">
                                    What are the terms and conditions?
                                </div>
                            </div>
                        </div>
                        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                            <div class="accordion-body pt-0">
                                <div class="ps-5-5 fw3 lh1625">
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt beatae
                                    vero
                                    aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                    Architecto incidunt saepe asperiores illo sit?
                                    Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                    veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident! Rem
                                    sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                    Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto, cumque
                                    nam
                                    non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro nobis
                                    nulla voluptatem praesentium omnis.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center mb-3">
                <div class="faq-section">
                    <div class="row align-items-center mb-4">
                        <div class="col">
                            <div class="border-bottom"></div>
                        </div>
                        <div class="col-auto">
                            <div class="fs-2 ffr ">
                                Refund </div>
                        </div>
                        <div class="col">
                            <div class="border-bottom"></div>
                        </div>
                    </div>


                    <div class="accordion-item border-0">
                        <div class="row mb20 align-items-center">
                            <div class="col-auto">
                                <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq8" aria-expanded="true">
                                    <i class="ti ti-plus fs-3"></i>
                                </button>
                            </div>
                            <div class="col">
                                <div class="ffr">
                                    Do you have the product in stock?
                                </div>
                            </div>
                        </div>
                        <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                            <div class="accordion-body pt-0">
                                <div class="ps-5-5 fw3 lh1625">
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt beatae
                                    vero
                                    aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                    Architecto incidunt saepe asperiores illo sit?
                                    Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                    veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident! Rem
                                    sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                    Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto, cumque
                                    nam
                                    non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro nobis
                                    nulla voluptatem praesentium omnis.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0">
                        <div class="row mb20 align-items-center">
                            <div class="col-auto">
                                <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq9" aria-expanded="true">
                                    <i class="ti ti-plus fs-3"></i>
                                </button>
                            </div>
                            <div class="col">
                                <div class="ffr">
                                    How to contact customer service?
                                </div>
                            </div>
                        </div>
                        <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                            <div class="accordion-body pt-0">
                                <div class="ps-5-5 fw3 lh1625">
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt beatae
                                    vero
                                    aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                    Architecto incidunt saepe asperiores illo sit?
                                    Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                    veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident! Rem
                                    sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                    Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto, cumque
                                    nam
                                    non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro nobis
                                    nulla voluptatem praesentium omnis.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="row justify-content-center mb-3">
                <div class="faq-section">
                    <div class="row align-items-center mb-4">
                        <div class="col">
                            <div class="border-bottom"></div>
                        </div>
                        <div class="col-auto">
                            <div class="fs-2 ffr ">
                                Exchange </div>
                        </div>
                        <div class="col">
                            <div class="border-bottom"></div>
                        </div>
                    </div>

                    <div class="accordion-item border-0">
                        <div class="row mb20 align-items-center">
                            <div class="col-auto">
                                <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq10" aria-expanded="true">
                                    <i class="ti ti-plus fs-3"></i>
                                </button>
                            </div>
                            <div class="col">
                                <div class="ffr">
                                    How do I change my personal details or email address?
                                </div>
                            </div>
                        </div>
                        <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                            <div class="accordion-body pt-0">
                                <div class="ps-5-5 fw3 lh1625">
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt beatae
                                    vero
                                    aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                    Architecto incidunt saepe asperiores illo sit?
                                    Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                    veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident! Rem
                                    sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                    Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto, cumque
                                    nam
                                    non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro nobis
                                    nulla voluptatem praesentium omnis.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0">
                        <div class="row mb20 align-items-center">
                            <div class="col-auto">
                                <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq11" aria-expanded="true">
                                    <i class="ti ti-plus fs-3"></i>
                                </button>
                            </div>
                            <div class="col">
                                <div class="ffr">
                                    How do create an account?
                                </div>
                            </div>
                        </div>
                        <div id="faq11" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                            <div class="accordion-body pt-0">
                                <div class="ps-5-5 fw3 lh1625">
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt beatae
                                    vero
                                    aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                    Architecto incidunt saepe asperiores illo sit?
                                    Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                    veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident! Rem
                                    sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                    Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto, cumque
                                    nam
                                    non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro nobis
                                    nulla voluptatem praesentium omnis.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="row justify-content-center mb-3">
                <div class="faq-section">
                    <div class="row align-items-center mb-4">
                        <div class="col">
                            <div class="border-bottom"></div>
                        </div>
                        <div class="col-auto">
                            <div class="fs-2 ffr ">
                                Quality </div>
                        </div>
                        <div class="col">
                            <div class="border-bottom"></div>
                        </div>
                    </div>

                    <div class="accordion-item border-0">
                        <div class="row mb20 align-items-center">
                            <div class="col-auto">
                                <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq12" aria-expanded="true">
                                    <i class="ti ti-plus fs-3"></i>
                                </button>
                            </div>
                            <div class="col">
                                <div class="ffr">
                                    Changing the shipping address?
                                </div>
                            </div>
                        </div>
                        <div id="faq12" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                            <div class="accordion-body pt-0">
                                <div class="ps-5-5 fw3 lh1625">
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt beatae
                                    vero
                                    aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                    Architecto incidunt saepe asperiores illo sit?
                                    Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                    veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident! Rem
                                    sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                    Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto, cumque
                                    nam
                                    non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro nobis
                                    nulla voluptatem praesentium omnis.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0">
                        <div class="row mb20 align-items-center">
                            <div class="col-auto">
                                <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq13" aria-expanded="true">
                                    <i class="ti ti-plus fs-3"></i>
                                </button>
                            </div>
                            <div class="col">
                                <div class="ffr">
                                    Do I have to order online?
                                </div>
                            </div>
                        </div>
                        <div id="faq13" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                            <div class="accordion-body pt-0">
                                <div class="ps-5-5 fw3 lh1625">
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt beatae
                                    vero
                                    aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                    Architecto incidunt saepe asperiores illo sit?
                                    Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                    veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident! Rem
                                    sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                    Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto, cumque
                                    nam
                                    non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro nobis
                                    nulla voluptatem praesentium omnis.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0">
                        <div class="row mb20 align-items-center">
                            <div class="col-auto">
                                <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq14" aria-expanded="true">
                                    <i class="ti ti-plus fs-3"></i>
                                </button>
                            </div>
                            <div class="col">
                                <div class="ffr">
                                    What information should I input when ordering?
                                </div>
                            </div>
                        </div>
                        <div id="faq14" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                            <div class="accordion-body pt-0">
                                <div class="ps-5-5 fw3 lh1625">
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt beatae
                                    vero
                                    aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                    Architecto incidunt saepe asperiores illo sit?
                                    Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                    veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident! Rem
                                    sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                    Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto, cumque
                                    nam
                                    non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro nobis
                                    nulla voluptatem praesentium omnis.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection


@section('script')
    <script></script>
@endsection
