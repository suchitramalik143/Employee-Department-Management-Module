@extends('frontend.layouts.app')

@section('template_title')
    Order
@endsection

@section('head')
@endsection
@section('style')
    <link href="https://fonts.cdnfonts.com/css/romelio-sans" rel="stylesheet">
    <style>
        .logo-img {
            margin-bottom: 60px;
        }

        .template-title {
            font-size: 24px;
            line-height: 24px;
            margin: 0;
            padding: 0;
            color: black;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .customer-name {
            color: #2E2E2E;
            font-weight: 400;
            font-size: 20px;
            line-height: 24px;
            letter-spacing: 1px;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .order-summary-heading {
            color: #2E2E2E;
            font-weight: 700;
            font-size: 24px;
            line-height: 32px;
            letter-spacing: 0.5px;
        }

        .order-info p {

            margin-bottom: 20px;
        }

        .order-label {
            color: #2E2E2E;
            font-weight: 400;
            font-size: 14px;
            line-height: 20px;
        }

        .order-value {
            color: #006554;
            font-weight: 400;
            font-size: 14px;
            line-height: 20px;
        }

        .order-link {
            color: #006554;
            text-decoration: underline;
        }



        .summary-card {
            background-color: var(--violet-nude);

        }

        .order-summary-card {
            background-color: var(--violet-nude);
            padding: 40px !important;
        }


        .btn-full-width {
            width: 100%;
            font-weight: 600;
            border-radius: 0%;
        }

        .shipping-card {
            padding-left: 60px;
            padding-right: 60px;
            width: 700px;
            margin: auto;
        }

        .shipping-row {
            background-color: #006554;
            height: 50px;
        }

        .template-card {
            max-width: 900px;
            padding: 60px;
            background-color: white;
        }

        .shipping-address {
            color: #2E2E2E;
            font-weight: 400;
            font-size: 16px;
            line-height: 20px;
            letter-spacing: 0.5px;
            margin: 0 0 4px;
        }

        .help-desk-heading {
            color: #2E2E2E;
            font-weight: 400;
            font-size: 24px;
            line-height: 28px;
            letter-spacing: 0.5px;
            margin-bottom: 7px;
        }

        .short-border {
            border-width: 0px;
            width: 40px;
            height: 2px;
            background-color: #BB5811;
            color: #BB5811;
            margin: auto;
            margin-bottom: 20px;
        }

        .support-link {
            color: #006554;
            font-weight: 800;
            font-size: 14px;
            line-height: 20px;
            letter-spacing: 0.5px;
            margin: 0px 0px 8px;
        }

        .support-link-text {
            color: #2E2E2E;
            font-weight: 400;
            font-size: 10px;
            line-height: 16px;
            letter-spacing: 0px;
            margin: 0;
        }

        .category-listing {
            font-family: 'Archivo', Arial, sans-serif !important;
            font-size: 14px;
            font-weight: 700;
            display: inline-block;
            text-decoration: none;
            width: auto;
            color: #333333;
        }

        .social-media-link {
            border-collapse: collapse;
            border: 0;
            border-color: #333333;
            max-width: 260px;
            width: 260px;
            margin: auto;
        }

        .disclaimer {
            color: #2E2E2E !important;
            font-size: 12px;
            line-height: 20px;
            font-weight: 400;
            margin: 0 10px;
        }

        .disclaimer-list {
            display: inline;
            text-decoration: underline !important;
            color: #2E2E2E;

        }

        .product-origin {
            color: #2E2E2E !important;
            font-size: 14px;
            line-height: 18px;
            margin: 0 0 4px;
            padding: 0;
        }

        .order-template {
            text-align: center;
            margin: 0 auto;
        }

        .template-card {
            background-color: white;
            padding-bottom: 1rem;
            margin: 0 auto;
            width: 100%;
            max-width: 700px;
        }

        .category-card {
            max-width: 700px;
            padding: 20px;
        }
    </style>
@endsection

@section('breadcrumb')
@endsection

@section('content')
    <div class="page  full-height-page">
        <div class="container-xl bg-muted">
            <div class="order-template">
                <div class="template-card pb-1 ">
                    <div class=" ">
                        <a href="{{ config('app.url') }}" target="_blank" class="text-decoration-none mb-5">
                            <img src="https://terrianojewels.com/images/logo.png" width="116" height="auto"
                                class="logo border-0 logo-img" alt="">
                        </a>
                        <div class="pb-3">
                            <div class="template-title ">We are getting your order ready</div>
                            <div class="">
                                <div class="customer-name">
                                    Hi Smiles Davis,
                                </div>
                                <p class="text-dark">
                                    We are processing your order now and will send updates as items are ready to
                                    ship.
                                </p>
                            </div>
                        </div>
                        <div class="summary-card mb-4">
                            <div class="order-summary-card ">
                                <div class="text-center mb-4 order-summary-heading">
                                    ORDER SUMMARY
                                </div>
                                <!-- Order Info -->
                                <div class="d-flex justify-content-between mb-3 ">
                                    <div class="text-left order-label">Order Number</div>
                                    <a href="#" class="order-link">65005000050</a>
                                </div>
                                <div class=" d-flex justify-content-between mb-3">
                                    <div class="text-left order-label">Order Date</div>
                                    <div class="order-value">09/11/24</div>
                                </div>
                                <!-- Order Totals -->
                                <div class="d-flex justify-content-between mb-3">
                                    <div class="text-left order-label">Order Subtotal</div>
                                    <div class="order-value">$99.99</div>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <div class="text-left order-label">Estimated Shipping</div>
                                    <div class="order-value">$8.99</div>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <div class="text-left order-label">Estimated Tax</div>
                                    <div class="order-value">$8.99</div>
                                </div>
                                <!-- Adjustments -->
                                <hr class="my-3 ">
                                <div class="d-flex justify-content-between mb-3">
                                    <div class="text-left order-label">Free Shipping Applied</div>
                                    <div class="order-value">$8.99</div>
                                </div>
                                <!-- Order Total -->
                                <hr class="my-3">
                                <div class="d-flex justify-content-between mb-3">
                                    <div class="fw-bold order-label">Estimated Order Total</div>
                                    <div class="order-value">$8.99</div>
                                </div>
                                <!-- Payment Info -->
                                <div class="d-flex justify-content-between mb-3">
                                    <div class="text-start">
                                        <div class=" order-label">Charged to Mastercard</div>
                                        <div class="order-label">Ending in xxxx-xxxx-xxxx-3712</div>
                                    </div>
                                    <div class="order-value">$8.99</div>
                                </div>
                                <!-- Billing Address -->
                                <div class="d-flex justify-content-between mb-3">
                                    <div class=" order-label">Billing Address</div>
                                    <div class="order-value text-end">600 Montgomery St<br> San Francisco, CA 94111</div>
                                </div>

                            </div>
                            <a href="#" class="btn btn-primary btn-full-width text-white mb-4">VIEW ORDER ONLINE</a>
                        </div>
                        <div class="mb-4  text-dark fs-1 fw6">
                            Order Details
                        </div>
                        <div class="shipping-row ">
                            <div class="align-items-center gap-2 d-flex px-3 pt-3">
                                <i class="ti ti-truck fs-2 fw6 text-white me-3"></i>
                                <div class="text-white ">
                                    Item(s) being shipped
                                </div>
                            </div>
                        </div>
                        <div class="text-start shipping-address mb-5">
                            <div class="">
                                Ships to
                            </div>
                            <div>
                                600 Montgomery St<br />
                                San Francisco, CA 94111
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 mb-4">
                            <a href="#" target="_blank" class="text-decoration-none">
                                <img src="https://dks.scene7.com/is/image/dkscdn/24NIKANKPRMRTFBLKRCR_Black_White?$DSG_ShoppingCart$"
                                    alt=" " width="105" class="img imgBottom24">
                            </a>

                            <div class="text-start">
                                <a href="#" target="_blank" class="text-decoration-underline text-black fw-bold">

                                    Nike Premier 3 Turf Soccer Cleats
                                </a>
                                <div class="text-muted">
                                    Color: Black/White
                                </div>

                                <div class="text-muted">
                                    Qty: 1
                                </div>
                                <div class="text-black">
                                    <strong>Price: $99.99</strong>
                                </div>
                            </div>

                        </div>
                        <hr class="mb-3 ">
                        <p class="copymargin16 text-black">
                            If you did not make this purchase, please contact as soon as possible using one of
                            the
                            methods below.
                        </p>
                        <div class="mb-4 ">
                            <h2 class=" help-desk-heading">
                                <b>Need to get in touch?</b>
                            </h2>
                            <hr class="short-border" />
                            <p class="copyMargin16"
                                style="color:#2E2E2E;font-weight:400;font-size:14px;line-height:20px;letter-spacing:0.5px;margin:0px 32px 0;">
                                We’re here to assist you in any way we can.
                            </p>
                        </div>
                        <div class="align-items-center d-flex gap-4 justify-content-center mb-4">
                            <a href="bb5pJUIsDUUBQcrfp07yZU5SSWHfeAXJZuq4xiqvkTKJ2WuxxoTNLWYQwmKiQIx1W-1kj40MEwD0oaVraOOS6j5CavXZXz5H03wFni3-yOkxR6C3N8NHus5x6mkf210MG7e-W_WiLmzSMn8hXGBTsQRU5eykj4o3xTBM1rVNQewrmuQ="
                                target="_blank" style="text-decoration:none;">
                                <img src="https://dsg.images.harmony.epsilon.com/_phoenix/_dev/triggers/dks/img/icon_chat_dks.png"
                                    alt=" " width="20" class="mb-3">

                                <p class="support-link">
                                    <u>Chat Now</u>
                                </p>
                                <p class="support-link-text">
                                    Available 8am-midnight
                                </p>
                            </a>
                            <a href="http://notifications.dcsg.com/T/v6100000191e2b97e4584168b434b5c5940/8ac810f246504ea20000021ef3a0bcce/8ac810f2-4650-4ea2-ba0d-e5087702b153?__dU__=v0G4RBKTXg2Gs8NEX0-RpwlL2_Q96sIof5wvgkGa1VsPIAdb-6PwUuXUbOES4DYwVKlEBH4wAjEqvhvBlpUfxLCgwho1v8uViS&__F__=v0fUYvjHMDjRPMSh3tviDHXIoXcPxvDgUUVqO5iWM7DQy5kRuG88MgQnmY3zDjFsNOK62egPLDnLJ0WHwDQjMWjufwOhyqEFdxGjOHTdb8w-EEi-2McmvDYtVjYcqU9otjBHnHFLFxleuU53DQt7CaoexBZccJgvSvRNigPsDJy_3CvcKHp4zwQgIbL6eKioQtFtyAnwE8OjnUDq_NwqFABqkdB7-LVToPXC-wC6Ge7KoEuLfhnaXnZvL6dcRGdoWNJzj69o1Ob5yp2xEXXxOGH31eUPGepsg10hnpNDXuZO72tKhpBikxrx7FWg_afvbzZb26tc-5uk8p9zKImA0K6JghHV1At5CvQlTFKGyP-nRFj4vPkeoXerQj9mZL5OVXRadAeXRimMs="
                                target="_blank" style="text-decoration:none;">
                                <img src="https://dsg.images.harmony.epsilon.com/_phoenix/_dev/triggers/dks/img/icon_call_dks.png"
                                    alt=" " width="20" class="mb-3">

                                <p class="support-link">
                                    <u>Call Us</u>
                                </p>
                                <p class="support-link-text">

                                    877-846-9997
                                </p>
                            </a>
                            <a href="http://notifications.dcsg.com/T/v6100000191e2b97e4584168b434b5c5940/8ac810f246504ea20000021ef3a0bccf/8ac810f2-4650-4ea2-ba0d-e5087702b153?__dU__=v0G4RBKTXg2Gs8NEX0-RpwlL2_Q96sIof5wvgkGa1VsPIAdb-6PwUuXUbOES4DYwVKlEBH4wAjEqvhvBlpUfxLCgwho1v8uViS&__F__=v0fUYvjHMDjRPMSh3tviDHXIoXcPxvDgUUCCPvXMWoX_3eaFHlkq5FQxcMMAdQtDu3zvHuUd9sTu98qNcTXw0QuTgTKs4U7J7-5A8dtmqr4eiuvJpzvFoxMjy2QyHfD33EvWIL2slBcOPP5Gqnx_RiVoYCilOUNz83e4FPAMah9Af59RgkamC0mQKvhxZUQu4PbW1O-rc69Ny7k8ZB0eOgejgTxASB6kC8UxBky_h5jIuOBCybnoMH4hFVXA8bVyfQJUIsDUUBQcrfp07yZU5SSWHfeAXJZuq4xiqvkTKJ2WuxxoTNLWYQwmKiQIx1W-1kj40MEwD0oaVraOOS6j5CavXZXz5H03wFni3-yOkxR6CWUnlFDR_OSIOTbpEtSXZzFCx6QphFxj_YL6D14kWLCkxghUqYqbjg1rVNQewrmuQ="
                                target="_blank" style="text-decoration:none;">
                                <img src="https://dsg.images.harmony.epsilon.com/_phoenix/_dev/triggers/dks/img/icon_help_dks.png"
                                    alt=" " width="20" class="mb-3">

                                <p class="support-link">
                                    <u>Help Desk</u>
                                </p>
                                <p class="support-link-text">
                                    Online Support
                                </p>
                            </a>
                        </div>

                    </div>
                    <div class="py-3 ">
                        <div class="d-flex justify-content-between ">
                            <a href="#" target="_blank" class="category-listing">
                                <span class="addressLink">SHOP BY SPORT</span>
                            </a>
                            <a href="#" target="_blank" class="category-listing">
                                <span class="addressLink">FOOTWEAR</span>
                            </a>
                            <a href="#" target="_blank" class="category-listing">
                                <span class="addressLink">APPAREL</span>
                            </a>
                            <a href="#" target="_blank" class="category-listing">
                                <span class="addressLink">ACCESSORIES</span>
                            </a>
                            <a href="#" target="_blank" class="category-listing">
                                <span class="addressLink">FAN SHOP</span>
                            </a>
                            <a href="#" target="_blank" class="category-listing">
                                <span class="addressLink">CLEARANCE</span>
                            </a>
                        </div>
                    </div>
                    <div class="">
                        <div class="">
                            <div class="help-desk-heading">
                                Follow Us
                            </div>
                            <hr class="short-border" />
                            <div class="social-media-link mb-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <a href="#" target="_blank">
                                        <img src="https://dsg.images.harmony.epsilon.com/_phoenix/_dev/ext_comm_imghost/DSG/social_youtube.png"
                                            alt="Youtube." width="26" height="26" class="border-0">
                                    </a>
                                    <a href="#" target="_blank">
                                        <img src="http://images.harmony.epsilon.com/ContentHandler/images?id=507335d2-385d-48b6-811b-7a1bd6878027"
                                            alt="Twitter." width="26" height="26" class="border-0">
                                    </a>

                                    <a href="#" target="_blank">
                                        <img src="https://dsg.images.harmony.epsilon.com/_phoenix/_dev/ext_comm_imghost/DSG/social_facebook.png"
                                            alt="Facebook." width="26" height="26" class="border-0">
                                    </a>

                                    <a href="#" target="_blank">
                                        <img src="https://dsg.images.harmony.epsilon.com/_phoenix/_dev/ext_comm_imghost/DSG/social_pinterest.png"
                                            alt="Pinterest." width="26" height="26" class="border-0">
                                    </a>

                                    <a href="#" target="_blank">
                                        <img src="https://dsg.images.harmony.epsilon.com/_phoenix/_dev/ext_comm_imghost/DSG/social_instagram.png"
                                            alt="Instagram." width="26" height="26" class="border-0">
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="disclaimer mb-4">
                            <a href="#" target="_blank" class="me-2 disclaimer-list">Returns
                                & Exchanges</a>
                            |
                            <a href="#" target="_blank" class="ms-2 me-2 disclaimer-list">Privacy Policy</a>
                            |
                            <a href="#" class="ms-2 disclaimer-list">View Web Version</a>
                        </div>

                        <!--# corporate-->
                        <div>
                            <p class="product-origin">
                                <b>{{ config('app.name') }}</b>
                            </p>
                            <p class="product-origin">
                                345 RBI Layout, JP Nagar, Bangalore KA 56076<br>
                                <a class="product-origin">+91
                                    999-999-9999</a>
                            </p>
                        </div>
                    </div>
                </div>




            </div>


        </div>
    @endsection


    @section('script')
        <script></script>
    @endsection
