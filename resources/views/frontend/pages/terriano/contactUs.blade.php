@extends('frontend.layouts.app')

@section('template_title')
    Contact us
@endsection

@section('head')
@endsection
@section('style')
    <style>
        .mb98 {
            margin-bottom: 98px;
        }

        .card:has(.nav-link.active) {
            border-color: #D7B56D !important;
            border-width: 2px;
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

        @media (max-width: 406px) {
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

        .contact-us-grid {
            display: grid;
            grid-gap: 20px;
            grid-template-columns: repeat(auto-fill, minmax(366px, 1fr));
            height: 146px;
        }

        .ffr {
            font-family: Romelio Sans;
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
        .nav-link.active{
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
        @media (max-width: 768px) {
            .contact-us-card {
                padding: 15px;
            }

            .fs-2 {
                font-size: 1.25rem;
            }
        }

        @media (max-width: 406px) {
            .contact-us-card {
                padding: 10px;
            }


        }
    </style>
@endsection

@section('breadcrumb')
@endsection

@section('content')
    <div class="page  full-height-page">
        <div class="container-xl ">
            <div class=" mb20 px-200">
                <img class="" src="{{ asset('images/frontend/terriano_contact_us.png') }}" />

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
                <ul class="nav flex-column mb20" data-bs-toggle="tabs" role="tablist">
                    <li class="nav-item " role="presentation">
                        <div class="contact-us-grid">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center ffr mb-2">
                                        <div class="fs-2">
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

                            <div class="card border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center ffr mb-2">
                                        <div class="fs-2">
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

                            <div class="card border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center ffr mb-2">
                                        <div class="fs-2">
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
                        </div>
                    </li>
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
                        <div class="contact-us-card">
                            <div class="row align-items-center mb-4">
                                <div class="col">
                                    <div class="border-bottom"></div>
                                </div>
                                <div class="col-auto">
                                    <div class="fs-2 px-2 ">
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
                    {{-- discover tab --}}
                    <div class="tab-pane pt-3" id="discoverTab" role="tabpanel">
                        <div class="contact-us-card border-0 mb64">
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
                                <div class="row  mb-3 align-items-center  ">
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
                                        How can I order?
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
                        <div class="contact-us-card border-0 mb64">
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
                        <div class="contact-us-card border-0 mb64">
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
                        <div class="contact-us-card border-0 mb64">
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
                                        How do create an account?  </div>
                                </div>
                            </div>

                        </div>
                        <div class="contact-us-card border-0 mb64">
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
                                        Do I have to order online?   </div>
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
                                        What information should I input when ordering?    </div>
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
