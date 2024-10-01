@extends('frontend.layouts.app')

@section('template_title')
    Faq
@endsection

@section('head')
@endsection
@section('style')
    <link href="https://fonts.cdnfonts.com/css/romelio-sans" rel="stylesheet">

    <style>
        .terriano-section {
            max-width: 640px;
            margin: 0 auto;
            margin-bottom: 64px;
        }
        .banner-section {
            padding: 120px 60px;
            background-image: url("/images/frontend/faq_banner.webp");
            background-size: cover;
            background-repeat: no-repeat;
            background-position-x: 40px;
            display: flex;
            align-items: center;
            margin-bottom: 80px;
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

        .faq-button[aria-expanded="true"] {
            background-color: var(--gold);
            color: white;
        }

        .faq-button[aria-expanded="true"] .ti::before {
            content: "\eaf2";
        }

        .faq-button {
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
    </style>
@endsection

@section('breadcrumb')
@endsection

@section('content')
    <div class="page  full-height-page">
        <div class="container-xl ">
            <div class="banner-section">
                <div class="overlay-text ">
                    <div class="heading1 mb-3 ">FAQ</div>
                    <div class="text-violet-medium">
                        The FAQ section will help you find answers to all your questions. If your question is not in the
                        list, please contact the support chat room.
                    </div>
                </div>
            </div>
            <div class="terriano-section">
                <div class="heading3 terriano-header-section mb-4">
                    <span>Delivery</span>
                </div>
                <div class="accordion-item ">
                    <div class="accordion-header  ">
                        <button class="btn faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-label="Expand FAQ item"
                            aria-expanded="true">
                            <i class="ti fs-3"></i>
                        </button>
                        <div class="heading4 ">Why should I buy online? </div>
                    </div>
                    <div id="faq1" class="accordion-collapse collapse show">
                        <div class="accordion-body ">
                            <div class="">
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
                <div class="accordion-item ">
                    <div class="accordion-header  ">
                        <button class="btn  faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-label="Expand FAQ item"
                            aria-expanded="false">
                            <i class="ti  fs-3"></i>
                        </button>
                        <div class="heading4 ">How can I order? </div>
                    </div>
                    <div id="faq2" class="accordion-collapse collapse ">
                        <div class="accordion-body ">
                            <div class="">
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
                <div class="accordion-item ">
                    <div class="accordion-header  ">
                        <button class="btn faq-button " type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-label="Expand FAQ item"
                            aria-expanded="false">
                            <i class="ti fs-3"></i>
                        </button>
                        <div class="heading4 ">What information should I input when ordering? </div>
                    </div>
                    <div id="faq3" class="accordion-collapse collapse  ">
                        <div class="accordion-body ">
                            <div class="">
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
                <div class="accordion-item ">
                    <div class="accordion-header  ">
                        <button class="btn faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-label="Expand FAQ item"
                            aria-expanded="false">
                            <i class="ti  fs-3"></i>
                        </button>
                        <div class="heading4 ">Can I use pro-forma invoice?</div>
                    </div>
                    <div id="faq4" class="accordion-collapse collapse">
                        <div class="accordion-body ">
                            <div class="">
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
            </div>
            <div class="terriano-section">
                <div class="heading3 terriano-header-section mb-4">
                    <span>Payment</span>
                </div>
                <div class="accordion-item ">
                    <div class="accordion-header  ">
                        <button class="btn faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-label="Expand FAQ item"
                            aria-expanded="false">
                            <i class="ti fs-3"></i>
                        </button>
                        <div class="heading4 ">What should I do if the payment is not accepted?  </div>
                    </div>
                    <div id="faq5" class="accordion-collapse collapse ">
                        <div class="accordion-body ">
                            <div class="">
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
                <div class="accordion-item ">
                    <div class="accordion-header  ">
                        <button class="btn  faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq6" aria-label="Expand FAQ item"
                            aria-expanded="false">
                            <i class="ti  fs-3"></i>
                        </button>
                        <div class="heading4 ">How can I change delivery address?  </div>
                    </div>
                    <div id="faq6" class="accordion-collapse collapse ">
                        <div class="accordion-body ">
                            <div class="">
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
                <div class="accordion-item ">
                    <div class="accordion-header  ">
                        <button class="btn faq-button " type="button" data-bs-toggle="collapse" data-bs-target="#faq7" aria-label="Expand FAQ item"
                            aria-expanded="false">
                            <i class="ti fs-3"></i>
                        </button>
                        <div class="heading4 "> What are the terms and conditions?  </div>
                    </div>
                    <div id="faq7" class="accordion-collapse collapse  ">
                        <div class="accordion-body ">
                            <div class="">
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

            </div>
            <div class="terriano-section">
                <div class="heading3 terriano-header-section mb-4">
                    <span>Exchange</span>
                </div>
                <div class="accordion-item ">
                    <div class="accordion-header  ">
                        <button class="btn faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq8" aria-label="Expand FAQ item"
                            aria-expanded="false">
                            <i class="ti fs-3"></i>
                        </button>
                        <div class="heading4 ">How do I change my personal details or email address?</div>
                    </div>
                    <div id="faq8" class="accordion-collapse collapse ">
                        <div class="accordion-body ">
                            <div class="">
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
                <div class="accordion-item ">
                    <div class="accordion-header  ">
                        <button class="btn  faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq9" aria-label="Expand FAQ item"
                            aria-expanded="false">
                            <i class="ti  fs-3"></i>
                        </button>
                        <div class="heading4 ">How do create an account?   </div>
                    </div>
                    <div id="faq9" class="accordion-collapse collapse ">
                        <div class="accordion-body ">
                            <div class="">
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
            </div>
            <div class="terriano-section">
                <div class="heading3 terriano-header-section mb-4">
                    <span>Quality</span>
                </div>
                <div class="accordion-item ">
                    <div class="accordion-header  ">
                        <button class="btn faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq10" aria-label="Expand FAQ item"
                            aria-expanded="false">
                            <i class="ti fs-3"></i>
                        </button>
                        <div class="heading4 ">Changing the shipping address? </div>
                    </div>
                    <div id="faq10" class="accordion-collapse collapse ">
                        <div class="accordion-body ">
                            <div class="">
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
                <div class="accordion-item ">
                    <div class="accordion-header  ">
                        <button class="btn  faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq11" aria-label="Expand FAQ item"
                            aria-expanded="false">
                            <i class="ti fs-3"></i>
                        </button>
                        <div class="heading4 ">Do I have to order online?    </div>
                    </div>
                    <div id="faq11" class="accordion-collapse collapse ">
                        <div class="accordion-body ">
                            <div class="">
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
                <div class="accordion-item ">
                    <div class="accordion-header  ">
                        <button class="btn faq-button " type="button" data-bs-toggle="collapse" data-bs-target="#faq12" aria-label="Expand FAQ item"
                            aria-expanded="false">
                            <i class="ti fs-3"></i>
                        </button>
                        <div class="heading4 ">What information should I input when ordering?  </div>
                    </div>
                    <div id="faq12" class="accordion-collapse collapse  ">
                        <div class="accordion-body ">
                            <div class="">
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

            </div>

    </div>
@endsection


@section('script')
    <script></script>
@endsection
