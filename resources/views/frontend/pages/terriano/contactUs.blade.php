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
            background-image: url("/images/frontend/contact_us_banner.png");
            background-size: cover;
            background-repeat: no-repeat;
            background-position-x: -7px;
            display: flex;
            align-items: center;
            margin-bottom: 80px;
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
                font-size: 1.2rem;
                padding-right: 46px;
            }
            .tab-content {
                padding-top: 52px;
            }

            .contact-us-grid {
                grid-template-columns: repeat(auto-fill, minmax(364px, 1fr)) !important;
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
                font-size: 1.2rem;
                padding-right: 46px;
            }

            .tab-content {
                padding-top: 52px;
            }

            .contact-us-grid {
                grid-template-columns: repeat(auto-fill, minmax(267px, 1fr)) !important;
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
                font-size: 12px;
                padding-bottom: 41px;
                padding-left: 13px;
            }

            .tab-content {
                padding-top: 352px;
            }

            .contact-us-grid {
                grid-template-columns: repeat(auto-fill, minmax(267px, 1fr)) !important;
            }

        }

        .contact-us-grid {
            display: grid;
            grid-gap: 20px;
            grid-template-columns: repeat(auto-fill, minmax(363px, 1fr));
            height: 146px;
        }

        .dropdown-toggles:after {
            content: "";
            display: inline-block;
            vertical-align: 0.306em;
            width: 0.36em;
            height: 0.36em;
            border-bottom: 1px var(--tblr-border-style);
            border-left: 1px var(--tblr-border-style);
            margin-right: 0.1em;
            margin-left: 0.4em;
            transform: rotate(230deg);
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
                    <h2 class="banner-title ffr">Contact with us</h2>
                    <p class="fs-4">
                        FAQ section will help you find answers to all your questions, if your question is not in the list,
                        please contact the support chat room.
                    </p>
                </div>
            </div>

            <ul class="nav flex-column mb20" data-bs-toggle="tabs" role="tablist">

                <div class="contact-us-grid">
                    <li class="nav-item " role="presentation">
                        <div class="card border">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center ffr mb-2">
                                    <div class="fs-2 ffr">
                                        Where we are
                                    </div>
                                    <i class="ti ti-route text-gold fs-2"></i>
                                </div>
                                <div class="mb-2">
                                    Find out where we are located and our hours of operation and customer service.
                                </div>
                                <div class="mb-2">
                                    <a href="#mapTab" data-bs-toggle="tab" aria-selected="true" role="tab"
                                        class="shadow-none dropdown-toggle nav-link active">
                                        Go to map
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item " role="presentation">
                        <div class="card border">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center ffr mb-2">
                                    <div class="fs-2 ffr">
                                        Contact form
                                    </div>
                                    <i class="ti ti-messages text-gold fs-2"></i>
                                </div>
                                <div class="mb-2">
                                    You can email our friendly customer service team for any other issues or queries.
                                </div>
                                <div class="mb-2">
                                    <a href="#contactTab" data-bs-toggle="tab" aria-selected="true" role="tab"
                                        class="shadow-none dropdown-toggles nav-link">
                                        Go to chat with us
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item " role="presentation">
                        <div class="card border">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center ffr mb-2">
                                    <div class="fs-2 ffr">
                                        Main question
                                    </div>
                                    <i class="ti ti-help text-gold fs-2"></i>
                                </div>
                                <div class="mb-2">
                                    Search and read about any issue or question you have, with immediate solutions.
                                </div>
                                <div class="mb-2">
                                    <a href="#discoverTab" data-bs-toggle="tab" aria-selected="true" role="tab"
                                        class="shadow-none dropdown-toggles nav-link">
                                        Discover
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                </div>

            </ul>
            <div class="tab-content">
                <div class="tab-pane active show" id="mapTab" role="tabpanel">
                    <div class="card border">
                        <div class="card-header">
                            <div class="card-title">Map view</div>
                        </div>
                        <div class="card-body">

                        </div>
                    </div>
                </div>
                {{-- contact tab --}}
                <div class="tab-pane " id="contactTab" role="tabpanel">
                    <div class="row justify-content-center">

                        <div class="faq-section">
                            <div class="row align-items-center mb-4">
                                <div class="col">
                                    <div class="border-bottom"></div>
                                </div>
                                <div class="col-auto">
                                    <div class="fs-2 ffr">
                                        Any questions or suggestions?
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="border-bottom"></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-light-gray">First name</label>
                                        <input type="text" class="form-control" name="first_name"
                                            placeholder="Enter first name">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="text-light-gray">Second name</label>
                                        <input type="text" class="form-control" name="last_name"
                                            placeholder="Enter last name">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="text-light-gray">Email</label>
                                        <input type="text" class="form-control" name="email" placeholder="Enter Email">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="text-light-gray">Address</label>
                                        <textarea rows="4" type="text" class="form-control no-resize" name="address" placeholder="Enter Address"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <button class="btn send-btn full-width">Send</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- discover tab --}}

                <div class="tab-pane " id="discoverTab" role="tabpanel">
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
                                                to cart, login and go through the ordering process. After the order is
                                                ready,
                                                you
                                                will
                                                receive
                                                order summary to your email. Order summary will also be stored to your
                                                account.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item border-0">
                                    <div class="row mb20 align-items-center">
                                        <div class="col-auto">
                                            <button class="btn btn-outline-gold " type="button"
                                                data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="true">
                                                <i class="ti ti-plus fs-3"></i>
                                            </button>
                                        </div>
                                        <div class="col">
                                            <div class="ffr">
                                                How can I order?
                                            </div>
                                        </div>
                                    </div>
                                    <div id="faq2" class="accordion-collapse collapse"
                                        data-bs-parent="#accordion-example">
                                        <div class="accordion-body pt-0">
                                            <div class="ps-5-5 fw3 lh1625">
                                                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt
                                                beatae
                                                vero
                                                aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero
                                                ad.
                                                Architecto incidunt saepe asperiores illo sit?
                                                Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi
                                                fugiat
                                                veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo
                                                provident! Rem
                                                sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                                Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto,
                                                cumque
                                                nam
                                                non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque
                                                porro nobis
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
                                <div id="faq3" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-example">
                                    <div class="accordion-body pt-0">
                                        <div class="ps-5-5 fw3 lh1625">
                                            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt
                                            beatae
                                            vero
                                            aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                            Architecto incidunt saepe asperiores illo sit?
                                            Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                            veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident!
                                            Rem
                                            sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                            Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto,
                                            cumque
                                            nam
                                            non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro
                                            nobis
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
                                <div id="faq4" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-example">
                                    <div class="accordion-body pt-0">
                                        <div class="ps-5-5 fw3 lh1625">
                                            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt
                                            beatae
                                            vero
                                            aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                            Architecto incidunt saepe asperiores illo sit?
                                            Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                            veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident!
                                            Rem
                                            sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                            Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto,
                                            cumque
                                            nam
                                            non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro
                                            nobis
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
                                <div id="faq5" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-example">
                                    <div class="accordion-body pt-0">
                                        <div class="ps-5-5 fw3 lh1625">
                                            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt
                                            beatae
                                            vero
                                            aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                            Architecto incidunt saepe asperiores illo sit?
                                            Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                            veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident!
                                            Rem
                                            sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                            Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto,
                                            cumque
                                            nam
                                            non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro
                                            nobis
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
                                <div id="faq6" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-example">
                                    <div class="accordion-body pt-0">
                                        <div class="ps-5-5 fw3 lh1625">
                                            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt
                                            beatae
                                            vero
                                            aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                            Architecto incidunt saepe asperiores illo sit?
                                            Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                            veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident!
                                            Rem
                                            sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                            Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto,
                                            cumque
                                            nam
                                            non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro
                                            nobis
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
                                <div id="faq7" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-example">
                                    <div class="accordion-body pt-0">
                                        <div class="ps-5-5 fw3 lh1625">
                                            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt
                                            beatae
                                            vero
                                            aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                            Architecto incidunt saepe asperiores illo sit?
                                            Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                            veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident!
                                            Rem
                                            sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                            Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto,
                                            cumque
                                            nam
                                            non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro
                                            nobis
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
                                <div id="faq8" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-example">
                                    <div class="accordion-body pt-0">
                                        <div class="ps-5-5 fw3 lh1625">
                                            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt
                                            beatae
                                            vero
                                            aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                            Architecto incidunt saepe asperiores illo sit?
                                            Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                            veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident!
                                            Rem
                                            sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                            Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto,
                                            cumque
                                            nam
                                            non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro
                                            nobis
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
                                <div id="faq9" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-example">
                                    <div class="accordion-body pt-0">
                                        <div class="ps-5-5 fw3 lh1625">
                                            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt
                                            beatae
                                            vero
                                            aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                            Architecto incidunt saepe asperiores illo sit?
                                            Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                            veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident!
                                            Rem
                                            sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                            Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto,
                                            cumque
                                            nam
                                            non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro
                                            nobis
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
                                <div id="faq10" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-example">
                                    <div class="accordion-body pt-0">
                                        <div class="ps-5-5 fw3 lh1625">
                                            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt
                                            beatae
                                            vero
                                            aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                            Architecto incidunt saepe asperiores illo sit?
                                            Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                            veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident!
                                            Rem
                                            sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                            Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto,
                                            cumque
                                            nam
                                            non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro
                                            nobis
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
                                <div id="faq11" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-example">
                                    <div class="accordion-body pt-0">
                                        <div class="ps-5-5 fw3 lh1625">
                                            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt
                                            beatae
                                            vero
                                            aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                            Architecto incidunt saepe asperiores illo sit?
                                            Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                            veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident!
                                            Rem
                                            sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                            Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto,
                                            cumque
                                            nam
                                            non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro
                                            nobis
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
                                <div id="faq12" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-example">
                                    <div class="accordion-body pt-0">
                                        <div class="ps-5-5 fw3 lh1625">
                                            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt
                                            beatae
                                            vero
                                            aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                            Architecto incidunt saepe asperiores illo sit?
                                            Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                            veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident!
                                            Rem
                                            sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                            Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto,
                                            cumque
                                            nam
                                            non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro
                                            nobis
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
                                <div id="faq13" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-example">
                                    <div class="accordion-body pt-0">
                                        <div class="ps-5-5 fw3 lh1625">
                                            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt
                                            beatae
                                            vero
                                            aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                            Architecto incidunt saepe asperiores illo sit?
                                            Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                            veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident!
                                            Rem
                                            sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                            Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto,
                                            cumque
                                            nam
                                            non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro
                                            nobis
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
                                <div id="faq14" class="accordion-collapse collapse"
                                    data-bs-parent="#accordion-example">
                                    <div class="accordion-body pt-0">
                                        <div class="ps-5-5 fw3 lh1625">
                                            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt
                                            beatae
                                            vero
                                            aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                            Architecto incidunt saepe asperiores illo sit?
                                            Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                            veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident!
                                            Rem
                                            sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                            Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto,
                                            cumque
                                            nam
                                            non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro
                                            nobis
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
@endsection


@section('script')
    <script></script>
@endsection
