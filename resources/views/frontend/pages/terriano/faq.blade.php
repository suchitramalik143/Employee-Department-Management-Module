@extends('frontend.layouts.app')

@section('template_title')
    Faq
@endsection

@section('head')
@endsection
@section('style')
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
            width: 640px;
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

        @media (max-width: 768px) {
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
                <img class="" src="{{ asset('images/frontend/terriano_banner.png') }}" />

            </div>
            <div class="faq-card border-0 mb64">
                <div class="row align-items-center mb-4">
                    <div class="col">
                        <div class="border-bottom"></div>
                    </div>
                    <div class="col-auto">
                        <div class="fs-2 px-2 ">
                            Delivery
                        </div>
                    </div>
                    <div class="col">
                        <div class="border-bottom"></div>
                    </div>
                </div>
                <div class="mb20">
                    <div class="accordion" id="accordion-example">
                        <div class="accordion-item border-0">
                            <div class="row  mb-3 align-items-center  ">
                                <div class="col-auto">
                                    <button class="btn btn-gold " type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse-1" aria-expanded="true">
                                        <i class="ti ti-minus fs-3"></i>
                                    </button>

                                </div>
                                <div class="col">
                                    <div class="">Why should I buy online? </div>
                                </div>
                            </div>
                            <div id="collapse-1" class="accordion-collapse collapse show"
                                data-bs-parent="#accordion-example" style="">
                                <div class="accordion-body pt-0">
                                    <div class="ps-5-5 fw3 lh1625">
                                        You can order easily using our online platform. When you find a product you need,
                                        you can
                                        add it
                                        to cart, login and go through the ordering process. After the order is ready, you
                                        will
                                        receive
                                        order summary to your email. Order summary will also be stored to your account.
                                    </div>
                                </div>
                            </div>
                        </div>


                    {{-- <div class="row  mb-3 align-items-center  ">
                        <div class="col-auto">
                            <div class=" avatar avatar-sm bg-gold rounded-circle">
                                <i class="ti ti-minus text-white fs-3"></i>
                            </div>
                        </div>
                        <div class="col">
                            <div class="">Why should I buy online? </div>
                        </div>
                    </div>
                    <div class="ps-5-5 fw3 lh1625">
                        You can order easily using our online platform. When you find a product you need, you can
                        add it
                        to cart, login and go through the ordering process. After the order is ready, you will
                        receive
                        order summary to your email. Order summary will also be stored to your account.
                    </div> --}}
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
                                <div class="">
                                    How can I order?
                                </div>
                            </div>
                        </div>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordion-example">
                            <div class="accordion-body pt-0">
                                <div class="ps-5-5 fw3 lh1625">
                                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Inventore deserunt beatae vero
                                    aliquam, cupiditate, quidem ex fugit tempore amet voluptas aut fuga, libero ad.
                                    Architecto incidunt saepe asperiores illo sit?
                                    Iure perspiciatis ab ex illo cum ipsum? Facere nobis praesentium commodi fugiat
                                    veritatis beatae quasi rerum dignissimos incidunt? Inventore, illo provident! Rem
                                    sapiente consequatur expedita earum odio provident unde. Laboriosam!
                                    Soluta error rerum eaque iusto blanditiis labore numquam possimus. In iusto, cumque nam
                                    non reprehenderit id, enim cum a officiis amet pariatur veritatis eaque porro nobis
                                    nulla voluptatem praesentium omnis.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb20 align-items-center">
                    <div class="col-auto">
                        <div class=" avatar avatar-sm bg-light-gray rounded-circle shadow-none">
                            <i class="ti ti-plus text-gold fs-3"></i>
                        </div>
                    </div>
                    <div class="col">
                        <div class="">
                            What information should I input when ordering? </div>
                    </div>
                </div>
                <div class="row mb20 align-items-center">
                    <div class="col-auto">
                        <div class=" avatar avatar-sm bg-light-gray rounded-circle shadow-none">
                            <i class="ti ti-plus text-gold fs-3"></i>
                        </div>
                    </div>
                    <div class="col">
                        <div class="">
                            Can I use pro-forma invoice? </div>
                    </div>
                </div>
            </div>
            <div class="faq-card border-0 mb64">
                <div class="row align-items-center mb-4">
                    <div class="col">
                        <div class="border-bottom"></div>
                    </div>
                    <div class="col-auto">
                        <div class="fs-2 px-2 ">
                            Payment </div>
                    </div>
                    <div class="col">
                        <div class="border-bottom"></div>
                    </div>
                </div>

                <div class="row mb20 align-items-center">
                    <div class="col-auto">
                        <div class=" avatar avatar-sm bg-light-gray rounded-circle shadow-none">
                            <i class="ti ti-plus text-gold fs-3"></i>
                        </div>
                    </div>
                    <div class="col">
                        <div class="">
                            What should I do if the payment is not accepted?
                        </div>
                    </div>
                </div>
                <div class="row mb20 align-items-center">
                    <div class="col-auto">
                        <div class=" avatar avatar-sm bg-light-gray rounded-circle shadow-none">
                            <i class="ti ti-plus text-gold fs-3"></i>
                        </div>
                    </div>
                    <div class="col">
                        <div class="">
                            How can I change delivery address? </div>
                    </div>
                </div>
                <div class="row mb20 align-items-center">
                    <div class="col-auto">
                        <div class=" avatar avatar-sm bg-light-gray rounded-circle shadow-none">
                            <i class="ti ti-plus text-gold fs-3"></i>
                        </div>
                    </div>
                    <div class="col">
                        <div class="">
                            What are the terms and conditions? </div>
                    </div>
                </div>
            </div>
            <div class="faq-card border-0 mb64">
                <div class="row align-items-center mb-4">
                    <div class="col">
                        <div class="border-bottom"></div>
                    </div>
                    <div class="col-auto">
                        <div class="fs-2 px-2 ">
                            Refund </div>
                    </div>
                    <div class="col">
                        <div class="border-bottom"></div>
                    </div>
                </div>

                <div class="row mb20 align-items-center">
                    <div class="col-auto">
                        <div class=" avatar avatar-sm bg-light-gray rounded-circle shadow-none">
                            <i class="ti ti-plus text-gold fs-3"></i>
                        </div>
                    </div>
                    <div class="col">
                        <div class="">
                            Do you have the product in stock?
                        </div>
                    </div>
                </div>
                <div class="row mb20 align-items-center">
                    <div class="col-auto">
                        <div class=" avatar avatar-sm bg-light-gray rounded-circle shadow-none">
                            <i class="ti ti-plus text-gold fs-3"></i>
                        </div>
                    </div>
                    <div class="col">
                        <div class="">
                            How to contact customer service? </div>
                    </div>
                </div>

            </div>
            <div class="faq-card border-0 mb64">
                <div class="row align-items-center mb-4">
                    <div class="col">
                        <div class="border-bottom"></div>
                    </div>
                    <div class="col-auto">
                        <div class="fs-2 px-2 ">
                            Exchange </div>
                    </div>
                    <div class="col">
                        <div class="border-bottom"></div>
                    </div>
                </div>

                <div class="row mb20 align-items-center">
                    <div class="col-auto">
                        <div class=" avatar avatar-sm bg-light-gray rounded-circle shadow-none">
                            <i class="ti ti-plus text-gold fs-3"></i>
                        </div>
                    </div>
                    <div class="col">
                        <div class="">
                            How do I change my personal details or email address?
                        </div>
                    </div>
                </div>
                <div class="row mb20 align-items-center">
                    <div class="col-auto">
                        <div class=" avatar avatar-sm bg-light-gray rounded-circle shadow-none">
                            <i class="ti ti-plus text-gold fs-3"></i>
                        </div>
                    </div>
                    <div class="col">
                        <div class="">
                            How do create an account? </div>
                    </div>
                </div>

            </div>
            <div class="faq-card border-0 mb64">
                <div class="row align-items-center mb-4">
                    <div class="col">
                        <div class="border-bottom"></div>
                    </div>
                    <div class="col-auto">
                        <div class="fs-2 px-2 ">
                            Quality </div>
                    </div>
                    <div class="col">
                        <div class="border-bottom"></div>
                    </div>
                </div>

                <div class="row mb20 align-items-center">
                    <div class="col-auto">
                        <div class=" avatar avatar-sm bg-light-gray rounded-circle shadow-none">
                            <i class="ti ti-plus text-gold fs-3"></i>
                        </div>
                    </div>
                    <div class="col">
                        <div class="">
                            Changing the shipping address?
                        </div>
                    </div>
                </div>
                <div class="row mb20 align-items-center">
                    <div class="col-auto">
                        <div class=" avatar avatar-sm bg-light-gray rounded-circle shadow-none">
                            <i class="ti ti-plus text-gold fs-3"></i>
                        </div>
                    </div>
                    <div class="col">
                        <div class="">
                            Do I have to order online? </div>
                    </div>
                </div>
                <div class="row mb20 align-items-center">
                    <div class="col-auto">
                        <div class=" avatar avatar-sm bg-light-gray rounded-circle shadow-none">
                            <i class="ti ti-plus text-gold fs-3"></i>
                        </div>
                    </div>
                    <div class="col">
                        <div class="">
                            What information should I input when ordering? </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection


@section('script')
    <script></script>
@endsection
