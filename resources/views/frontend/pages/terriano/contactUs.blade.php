@extends('frontend.layouts.app')

@section('template_title')
    Contact us
@endsection

@section('head')
@endsection
@section('style')
    <link href="https://fonts.cdnfonts.com/css/romelio-sans" rel="stylesheet">

    <style>
          .btn-gold {
            --tblr-btn-border-color: var(--gray-10);
            --tblr-btn-hover-border-color: var(--gray-10);
            --tblr-btn-active-border-color: transparent;
            --tblr-btn-color: var(--tblr-yellow-fg);
            --tblr-btn-bg: var(--gold);
            --tblr-btn-hover-color: var(--gold);
            --tblr-btn-hover-bg: rgba(var(--gold), .8);
            --tblr-btn-active-color: var(--tblr-yellow-fg);
            --tblr-btn-active-bg: rgba(var(--gold));
            --tblr-btn-disabled-bg: var(--gold);
            --tblr-btn-disabled-color: var(--tblr-yellow-fg);
            --tblr-btn-box-shadow: var(--tblr-box-shadow-input);
            height: 44px;
            width: 44px;
            border-radius: 50%;
        }



        .btn-outline-gold {
            --tblr-btn-color: var(--gold);
            --tblr-btn-bg: var(--gray-10);
            --tblr-btn-hover-color: var(--gold);
            --tblr-btn-hover-border-color: transparent;
            --tblr-btn-hover-bg: var(--gold);
            --tblr-btn-active-color: var(--tblr-yellow-fg);
            --tblr-btn-active-bg: var(--gold);
            --tblr-btn-disabled-color: var(--gold);
            --tblr-btn-disabled-border-color: var(--gold);
            height: 44px;
            width: 44px;
            border-radius: 50%;
            border: none;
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

        .mb98 {
            margin-bottom: 40px;
        }

        .card:has(.nav-link.active) {
            border-color: #D7B56D !important;
            border-width: 2px;
        }

        .send-btn {
            background-color: #9079A3;
            color: white;
        }



        .pt20 {
            padding-top: 20px;
        }

        .banner-section {
            height: 360px;
            background-image: url("/images/frontend/contact_us_banner.png");
            background-size: cover;
            background-repeat: no-repeat;
            background-position-x: -7px;
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .banner-title {
            font-size: 28px;
            font-weight: 400;
        }

        .faq-section {
            width: 640px;
        }

        .mb80 {
            margin-bottom: 80px;
        }

        .fw3 {
            font-weight: 300;
        }

        .overlay-text {
            color: #9079A3;
            max-width: 40%;
            font-size: 1.5rem;
            padding-left: 59px;

        }

        @media (max-width: 1550px) {
            .banner-section {
                height: 360px;
                padding: 10px;
                background-position-x: 79%;
            }

            .overlay-text {
                max-width: 25%;
                padding-right: 46px;
            }


        }

        @media (max-width: 1046px) {
            .banner-section {
                height: 360px;
                padding: 10px;
                background-position-x: 50%;
            }

            .overlay-text {
                max-width: 40%;
                padding-right: 46px;
            }


        }

        @media (max-width: 768px) {
            .banner-section {
                height: 339px;
                padding: 10px;
                background-position-x: 41%;
            }

            .overlay-text {
                max-width: 55%;
                padding-bottom: 41px;
                padding-left: 13px;
            }


        }

        .contact-us-grid {
            display: grid;
            grid-gap: 20px;
            grid-template-columns: repeat(auto-fill, minmax(363px, 1fr));
            height: 146px;
        }

        .dropdown-toggles:after {
            display: inline-block;
            margin-left: .255em;
            vertical-align: .255em;
            content: "";
            border-top: .3em solid;
            border-right: .3em solid transparent;
            border-bottom: 0;
            border-left: .3em solid transparent;
            margin-right: 0.1em;
            margin-left: 1.4em;
            transform: rotate(269deg);
        }

        .dropdown-toggle::after {
            display: inline-block;
            margin-left: .255em;
            vertical-align: .255em;
            content: "";
            border-top: .3em solid;
            border-right: .3em solid transparent;
            border-bottom: 0;
            margin-left: 1.4em;
            border-left: .3em solid transparent;
            transform: rotate(3deg);
        }

        .nav-tabs .nav-link.active,
        .nav-tabs .nav-item.show .nav-link {
            color: #9079A3;
            background-color: transparent;
            border-color: transparent;
            padding: 0px;
        }

        .nav-link {
            padding: 0px;
            color: #9079A3;
        }

        .nav-link.active {
            color: #9079A3;
        }

        .card-body {
            color: #9079A3;
        }

        .send-btn {
            background-color: #9079A3;
            color: white;
        }


        .contact-us-card {
            width: 100%;
            max-width: 640px;
            margin: 0 auto;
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
                    <div class="heading1 mb-3">Contact with us</div>
                    <p class="fs-4 paragraph">
                        FAQ section will help you find answers to all your questions, if your question is not in the list,
                        please contact the support chat room.
                    </p>
                </div>
            </div>

            <ul class="nav " data-bs-toggle="tabs" role="tablist">
                <div class="row  mb20">
                    <div class="col-md-4 col-sm-6 mb-md-0 mb-4 ">
                        <li class="nav-item " role="presentation">
                            <div class="card border br1">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center ffr mb10">
                                        <div class="heading3">
                                            Where we are
                                        </div>
                                        <i class="ti ti-route text-gold fs-2"></i>
                                    </div>
                                    <div class="mb-3 paragraph">
                                        Find out where we are located and our hours of operation and customer service.
                                    </div>
                                    <div class="w-auto d-inline-block">
                                        <a href="#mapTab" data-bs-toggle="tab" aria-selected="true" role="tab"
                                            class="shadow-none dropdown-toggle nav-link active fs-4 fw3">
                                            Go to map
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </li>
                    </div>
                    <div class="col-md-4 col-sm-6  mb-md-0 mb-4">
                        <li class="nav-item " role="presentation">
                            <div class="card border br1">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center ffr mb10">
                                        <div class="heading3">
                                            Contact form
                                        </div>
                                        <i class="ti ti-messages text-gold fs-2"></i>
                                    </div>
                                    <div class="mb-3 paragraph">
                                        You can email our friendly customer service team for any other issues or queries.
                                    </div>
                                    <div class=" w-auto d-inline-block">
                                        <a href="#contactTab" data-bs-toggle="tab" aria-selected="true" role="tab"
                                            class="shadow-none dropdown-toggles nav-link fs-4 fw3">
                                            Go to chat with us
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </div>
                    <div class="col-md-4 col-sm-6 mb-md-0 mb-1">
                        <li class="nav-item " role="presentation">
                            <div class="card border br1">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center ffr mb10">
                                        <div class="heading3">
                                            Main question
                                        </div>
                                        <i class="ti ti-help text-gold fs-2"></i>
                                    </div>
                                    <div class="mb-3 paragraph">
                                        Search and read about any issue or question you have, with immediate solutions.
                                    </div>
                                    <div class="w-auto d-inline-block">
                                        <a href="#discoverTab" data-bs-toggle="tab" aria-selected="true" role="tab"
                                            class="shadow-none dropdown-toggles nav-link fs-4 fw3">
                                            Discover
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </div>
                </div>
            </ul>
            <div class="row ">
                <div class="tab-content">
                    <div class="tab-pane active show" id="mapTab" role="tabpanel">
                        <div class="card border br1">
                            <div class="card-header">
                                <div class="card-title">Map view</div>
                            </div>
                            <div class="card-body">

                            </div>
                        </div>
                    </div>
                    {{-- contact tab --}}
                    <div class="tab-pane pt20 " id="contactTab" role="tabpanel">
                        <div class="row justify-content-center">
                            <div class="faq-section">
                                <div class="row align-items-center mb-4">
                                    <div class="col">
                                        <div class="border-bottom"></div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="heading3">
                                            Any questions or suggestions?
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="border-bottom"></div>
                                    </div>
                                </div>
                                <div class="row gy-3">
                                    <div class="col-md-6">
                                        <label class="text-light-gray">First name</label>
                                        <input type="text" class="form-control" name="first_name"
                                            placeholder="Enter first name">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-light-gray">Second name</label>
                                        <input type="text" class="form-control" name="last_name"
                                            placeholder="Enter last name">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="text-light-gray">Email</label>
                                        <input type="text" class="form-control" name="email" placeholder="Enter Email">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="text-light-gray">Address</label>
                                        <textarea rows="4" type="text" class="form-control no-resize" name="address" placeholder="Enter Address"></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <button class="btn send-btn full-width">Send</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- discover tab --}}

                    <div class="tab-pane pt20" id="discoverTab" role="tabpanel">
                        <div class="row justify-content-center mb60">
                            <div class="faq-section">
                                <div class="row align-items-center mb-4">
                                    <div class="col">
                                        <div class="border-bottom"></div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="heading3">
                                            Delivery
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="border-bottom"></div>
                                    </div>
                                </div>
                                <div class="accordion-item border-0 mb-3">
                                    <div class="row  mb-3 align-items-center  ">
                                        <div class="col-auto">
                                            <button class="btn btn-gold " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq1" aria-expanded="true">
                                                <i class="ti ti-minus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="heading4  p-2  p-2 ">Why should I buy online? </div>
                                        </div>
                                    </div>
                                    <div id="faq1" class="accordion-collapse collapse show ">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5 paragraph">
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
                                <div class="accordion-item border-0 mb-3">
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-auto">
                                            <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq2" aria-expanded="true">
                                                <i class="ti ti-plus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="heading4  p-2  p-2">
                                                How can I order?
                                            </div>
                                        </div>
                                    </div>
                                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5  paragraph">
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
                                <div class="accordion-item border-0 mb-3">
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-auto">
                                            <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq3" aria-expanded="true">
                                                <i class="ti ti-plus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="heading4  p-2  p-2">
                                                What information should I input when ordering?
                                            </div>
                                        </div>
                                    </div>
                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5 paragraph">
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
                                <div class="accordion-item border-0 mb-3">
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-auto">
                                            <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq4" aria-expanded="true">
                                                <i class="ti ti-plus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="heading4  p-2  p-2">
                                                Can I use pro-forma invoice?
                                            </div>
                                        </div>
                                    </div>
                                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5 paragraph">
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
                        <div class="row justify-content-center mb60">
                            <div class="faq-section">
                                <div class="row align-items-center mb-4">
                                    <div class="col">
                                        <div class="border-bottom"></div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="heading3">
                                            Payment </div>
                                    </div>
                                    <div class="col">
                                        <div class="border-bottom"></div>
                                    </div>
                                </div>

                                <div class="accordion-item border-0 mb-3">
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-auto">
                                            <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq5" aria-expanded="true">
                                                <i class="ti ti-plus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="heading4  p-2  p-2">
                                                What should I do if the payment is not accepted?
                                            </div>
                                        </div>
                                    </div>
                                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5 paragraph">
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

                                <div class="accordion-item border-0 mb-3">
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-auto">
                                            <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq6" aria-expanded="true">
                                                <i class="ti ti-plus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="heading4  p-2  p-2">
                                                How can I change delivery address?
                                            </div>
                                        </div>
                                    </div>
                                    <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5 paragraph">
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
                                <div class="accordion-item border-0 mb-3">
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-auto">
                                            <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq7" aria-expanded="true">
                                                <i class="ti ti-plus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="heading4  p-2  p-2">
                                                What are the terms and conditions?
                                            </div>
                                        </div>
                                    </div>
                                    <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5 paragraph">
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
                        <div class="row justify-content-center mb60">
                            <div class="faq-section">
                                <div class="row align-items-center mb-4">
                                    <div class="col">
                                        <div class="border-bottom"></div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="heading3 ">
                                            Refund </div>
                                    </div>
                                    <div class="col">
                                        <div class="border-bottom"></div>
                                    </div>
                                </div>


                                <div class="accordion-item border-0 mb-3">
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-auto">
                                            <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq8" aria-expanded="true">
                                                <i class="ti ti-plus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="heading4  p-2  p-2">
                                                Do you have the product in stock?
                                            </div>
                                        </div>
                                    </div>
                                    <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5 paragraph">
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
                                <div class="accordion-item border-0 mb-3">
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-auto">
                                            <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq9" aria-expanded="true">
                                                <i class="ti ti-plus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="heading4  p-2  p-2">
                                                How to contact customer service?
                                            </div>
                                        </div>
                                    </div>
                                    <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5 paragraph">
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
                        <div class="row justify-content-center mb60">
                            <div class="faq-section">
                                <div class="row align-items-center mb-4">
                                    <div class="col">
                                        <div class="border-bottom"></div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="heading3 ">
                                            Exchange </div>
                                    </div>
                                    <div class="col">
                                        <div class="border-bottom"></div>
                                    </div>
                                </div>

                                <div class="accordion-item border-0 mb-3">
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-auto">
                                            <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq10" aria-expanded="true">
                                                <i class="ti ti-plus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="heading4  p-2  p-2">
                                                How do I change my personal details or email address?
                                            </div>
                                        </div>
                                    </div>
                                    <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5 paragraph">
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
                                <div class="accordion-item border-0 mb-3">
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-auto">
                                            <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq11" aria-expanded="true">
                                                <i class="ti ti-plus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="heading4  p-2  p-2">
                                                How do create an account?
                                            </div>
                                        </div>
                                    </div>
                                    <div id="faq11" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5 paragraph">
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
                        <div class="row justify-content-center mb80">
                            <div class="faq-section">
                                <div class="row align-items-center mb-4">
                                    <div class="col">
                                        <div class="border-bottom"></div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="heading3 ">
                                            Quality </div>
                                    </div>
                                    <div class="col">
                                        <div class="border-bottom"></div>
                                    </div>
                                </div>

                                <div class="accordion-item border-0 mb-3">
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-auto">
                                            <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq12" aria-expanded="true">
                                                <i class="ti ti-plus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="heading4  p-2  p-2">
                                                Changing the shipping address?
                                            </div>
                                        </div>
                                    </div>
                                    <div id="faq12" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5 paragraph">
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
                                <div class="accordion-item border-0 mb-3">
                                    <div class="row mb20 align-items-center">
                                        <div class="col-auto">
                                            <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq13" aria-expanded="true">
                                                <i class="ti ti-plus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="heading4  p-2  p-2">
                                                Do I have to order online?
                                            </div>
                                        </div>
                                    </div>
                                    <div id="faq13" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5 paragraph">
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
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-auto">
                                            <button class="btn btn-outline-gold " type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq14" aria-expanded="true">
                                                <i class="ti ti-plus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="heading4  p-2  p-2">
                                                What information should I input when ordering?
                                            </div>
                                        </div>
                                    </div>
                                    <div id="faq14" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5 paragraph">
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
            </div>
        </div>
    </div>
@endsection


@section('script')
    <script></script>
@endsection
