<head>
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Order confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    {{-- <link href="{{ mix('/frontend/css/app.css') }}" rel="stylesheet"> --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style type="text/css">
        .logo-img {
            margin-bottom: 60px;
        }

        .template-title {
            color: #2E2E2E;
            font-weight: bold;
            font-size: 24px;
            line-height: 28px;
            letter-spacing: 0.5px;
            margin: 0 0 50px;
        }

        .customer-name {
            color: #2E2E2E;
            font-weight: 400;
            font-size: 20px;
            line-height: 24px;
            letter-spacing: 1px;
            font-weight: bold;
            margin: 0 0 16px;
            text-align: left;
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
            color: var();
            font-weight: 400;
            font-size: 14px;
            line-height: 20px;
        }

        .order-link {
            color: #482E5B;
            text-decoration: underline;
        }



        .summary-card {
            background-color: #e0dbe5;

        }

        .order-summary-card {
            background-color: #e0dbe5;
            padding-left: 40px !important;
            padding-right: 40px !important;
            padding-top: 20px !important;
            padding-bottom: 40px !important;
        }


        .btn-full-width {
            width: 100%;
            font-size: 14px;
            border-radius: 0%;
            background-color: #9079A3;
            font-weight: bold;
        }

        .shipping-card {
            padding-left: 60px;
            padding-right: 60px;
            width: 700px;
            margin: auto;
        }

        .shipping-row {
            background-color: #9079A3;
            padding: 12px 16px;
            margin-bottom: 16px;
        }



        .category-card {
            max-width: 700px;
            padding: 20px;
            background-color: #F7F8F8;
            margin: auto;
        }

        .category-listing {
            margin-bottom: 10px;
        }



        .shipping-address {
            color: #2E2E2E;
            font-weight: 400;
            font-size: 16px;
            line-height: 20px;
            letter-spacing: 0.5px;
            padding: 0 0 24px;
        }

        .help-desk-heading {
            color: #2E2E2E;
            font-weight: bold;
            font-size: 24px;
            line-height: 28px;
            letter-spacing: 0.5px;
            margin: 24px 32px 7px;
        }

        .short-border {
            border-width: 0px;
            width: 40px;
            height: 2px !important;
            background-color: #2a1936;
            color: #301c3e;
            margin: auto;
            margin-bottom: 20px;
        }

        .support-link {
            color: #9079A3;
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
            width: 252px;
            margin: auto;
            padding: 16px 0;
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
            font-weight: 600;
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
            padding-top: 50px;
            padding-bottom: 50px;
        }




        .page {
            background-color: #f5f2f7
        }

        .product-link {
            color: #6A5573
        }

        .product-name {
            font-size: 14px;
            color: #6A5573;
            font-weight: bold;
        }

        .prd-details {

            color: #797979;
            font-weight: 500;
            font-size: 12px;
            line-height: 16px;
            letter-spacing: 0.5px;
            margin: 0px 0px 4px;

        }

        .assist-container {
            max-width: 470px;
            padding: 0 0 32px;
            margin: auto
        }

        .order-detail {
            font-size: 24px;
            font-weight: bold;
            padding: 24px 0 24px;
        }

        .address-details {
            color: #2E2E2E;
            font-weight: 400;
            font-size: 16px;
            line-height: 18px;
            letter-spacing: 0.5px;
            margin: 0;
        }

        .custom-para {
            color: #2E2E2E;
            font-weight: 400;
            font-size: 16px;
            line-height: 24px;
            letter-spacing: 0.5px;
            margin-bottom: 24px;
            text-align: left;
        }

        .prd-para {
            color: #737373;
            font-weight: 400;
            font-size: 15px;
            line-height: 20px;
            letter-spacing: 0.5px;
        }

        .short-para {
            color: #2E2E2E;
            font-weight: 400;
            font-size: 14px;
            line-height: 20px;
            letter-spacing: 0.5px;
            margin: 0px 32px 0;

        }

        .follow-heading {
            color: #2E2E2E;
            font-weight: bold;
            font-size: 24px;
            line-height: 32px;
            letter-spacing: 1.5px;
            margin: 0 56px 7px;
        }

        .template-container {
            max-width: 700px;

            margin: 0 auto;
        }

        .template-card {
    background-color: white;
    margin: 0 auto;
    width: 100%;
    max-width: 700px;
    padding: 60px;
        }
@media (max-width: 377px) {
    .template-card {
        padding: 16px;
    }
}

@media (min-width: 377px) {
    .category-listing .addressLink {
        font-size: 12px !important;
    }
}

    </style>


</head>

<body>
    <div class="page  full-height-page">
        <div class="container-xl ">
            <div class="order-template">
                <div class="template-container">
                    <div class="template-card pb-3 ">
                        <a href="{{ config('app.url') }}" target="_blank" class="text-decoration-none mb-5">
                            <img src="https://terrianojewels.com/images/logo.png" width="116" height="auto"
                                class="logo border-0 logo-img" alt="">
                        </a>
                        <div class="template-title ">We are getting your order ready</div>
                        <div class="">
                            <div class="customer-name">
                                Hi Smiles Davis,
                            </div>
                            <p class="custom-para">
                                We are processing your order now and will send updates as items are ready to
                                ship.
                            </p>
                        </div>
                        <div class="summary-card ">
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
                                    <div class="order-value text-end">600 Montgomery St<br> San Francisco, CA 94111
                                    </div>
                                </div>
                                <a href="#" class="btn  btn-full-width text-white ">VIEW ORDER
                                    ONLINE</a>

                            </div>

                        </div>
                        <div class="order-detail">
                            Order Details
                        </div>
                        <div class="shipping-row ">
                            <div class="align-items-center d-flex">
                                <img src="http://127.0.0.1:8002/images/frontend/cargo-truck.png" alt=" "
                                    width="20" class="me-4">
                                <div class="text-white ">
                                    Item(s) being shipped
                                </div>
                            </div>
                        </div>
                        <div class="text-start shipping-address">
                            <div class="mb-1 fw-bold">
                                Ships to
                            </div>
                            <div class="address-details">
                                600 Montgomery St<br />
                                San Francisco, CA 94111
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 mb-3">
                            <a href="#" target="_blank" class="text-decoration-none">
                                <img src="https://dks.scene7.com/is/image/dkscdn/24NIKANKPRMRTFBLKRCR_Black_White?$DSG_ShoppingCart$"
                                    alt=" " width="105" class="img imgBottom24">
                            </a>

                            <div class="text-start">
                                <a href="#" target="_blank" class="text-decoration-none product-name ">

                                    Nike Premier 3 Turf Soccer Cleats
                                </a>
                                <div class="prd-details">
                                    Color: Black/White
                                </div>

                                <div class="prd-details">
                                    Qty: 1
                                </div>
                                <div class="product-link">
                                    <strong>Price: $99.99</strong>
                                </div>
                            </div>

                        </div>
                        <hr class="mb-2">
                        <div class="prd-para">
                            If you did not make this purchase, please contact as soon as possible using one of
                            the
                            methods below.
                        </div>
                        <div class=" assist-container">
                            <h2 class=" help-desk-heading">
                                Need to get in touch?
                            </h2>
                            <hr class="short-border" />
                            <div class=" short-para text-dark">
                                We’re here to assist you in any way we can.
                            </div>

                        </div>
                        <div class=" d-flex justify-content-center gap-5  mb-4">
                            <a href="bb5pJUIsDUUBQcrfp07yZU5SSWHfeAXJZuq4xiqvkTKJ2WuxxoTNLWYQwmKiQIx1W-1kj40MEwD0oaVraOOS6j5CavXZXz5H03wFni3-yOkxR6C3N8NHus5x6mkf210MG7e-W_WiLmzSMn8hXGBTsQRU5eykj4o3xTBM1rVNQewrmuQ="
                                target="_blank" style="text-decoration:none;">
                                <img src="http://127.0.0.1:8002/images/frontend/chat.png" alt=" "
                                    width="24" class="mb-3">

                                <p class="support-link">
                                    <u>Chat Now</u>
                                </p>
                                <p class="support-link-text">
                                    Available 8am-midnight
                                </p>
                            </a>
                            <a href="http://notifications.dcsg.com/T/v6100000191e2b97e4584168b434b5c5940/8ac810f246504ea20000021ef3a0bcce/8ac810f2-4650-4ea2-ba0d-e5087702b153?__dU__=v0G4RBKTXg2Gs8NEX0-RpwlL2_Q96sIof5wvgkGa1VsPIAdb-6PwUuXUbOES4DYwVKlEBH4wAjEqvhvBlpUfxLCgwho1v8uViS&__F__=v0fUYvjHMDjRPMSh3tviDHXIoXcPxvDgUUVqO5iWM7DQy5kRuG88MgQnmY3zDjFsNOK62egPLDnLJ0WHwDQjMWjufwOhyqEFdxGjOHTdb8w-EEi-2McmvDYtVjYcqU9otjBHnHFLFxleuU53DQt7CaoexBZccJgvSvRNigPsDJy_3CvcKHp4zwQgIbL6eKioQtFtyAnwE8OjnUDq_NwqFABqkdB7-LVToPXC-wC6Ge7KoEuLfhnaXnZvL6dcRGdoWNJzj69o1Ob5yp2xEXXxOGH31eUPGepsg10hnpNDXuZO72tKhpBikxrx7FWg_afvbzZb26tc-5uk8p9zKImA0K6JghHV1At5CvQlTFKGyP-nRFj4vPkeoXerQj9mZL5OVXRadAeXRimMs="
                                target="_blank" style="text-decoration:none;">
                                <img src="http://127.0.0.1:8002/images/frontend/headset.png" alt=" "
                                    width="24" class="mb-3">

                                <p class="support-link">
                                    <u>Call Us</u>
                                </p>
                                <p class="support-link-text">

                                    +91877-846-9997
                                </p>
                            </a>
                            <a href="http://notifications.dcsg.com/T/v6100000191e2b97e4584168b434b5c5940/8ac810f246504ea20000021ef3a0bccf/8ac810f2-4650-4ea2-ba0d-e5087702b153?__dU__=v0G4RBKTXg2Gs8NEX0-RpwlL2_Q96sIof5wvgkGa1VsPIAdb-6PwUuXUbOES4DYwVKlEBH4wAjEqvhvBlpUfxLCgwho1v8uViS&__F__=v0fUYvjHMDjRPMSh3tviDHXIoXcPxvDgUUCCPvXMWoX_3eaFHlkq5FQxcMMAdQtDu3zvHuUd9sTu98qNcTXw0QuTgTKs4U7J7-5A8dtmqr4eiuvJpzvFoxMjy2QyHfD33EvWIL2slBcOPP5Gqnx_RiVoYCilOUNz83e4FPAMah9Af59RgkamC0mQKvhxZUQu4PbW1O-rc69Ny7k8ZB0eOgejgTxASB6kC8UxBky_h5jIuOBCybnoMH4hFVXA8bVyfQJUIsDUUBQcrfp07yZU5SSWHfeAXJZuq4xiqvkTKJ2WuxxoTNLWYQwmKiQIx1W-1kj40MEwD0oaVraOOS6j5CavXZXz5H03wFni3-yOkxR6CWUnlFDR_OSIOTbpEtSXZzFCx6QphFxj_YL6D14kWLCkxghUqYqbjg1rVNQewrmuQ="
                                target="_blank" style="text-decoration:none;">
                                <img src="http://127.0.0.1:8002/images/frontend/info.png" alt=" "
                                    width="24" class="mb-3">

                                <p class="support-link">
                                    <u>Help Desk</u>
                                </p>
                                <p class="support-link-text">
                                    Online Support
                                </p>
                            </a>
                        </div>

                    </div>
                    <div class="category-card">
                        <div class="d-flex flex-wrap justify-content-between flex-md-row flex-sm-column gap-4">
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

                    <div class="template-card py-4">
                        <div class="mb-3">
                            <div class="follow-heading">
                                Follow Us
                            </div>
                            <hr class="short-border" />
                            <div class="social-media-link ">
                                <div class="d-flex align-items-center justify-content-between">
                                    <a href="#"><img src="https://terrianojewels.com/images/icons/facebook.png"
                                            width="24" alt="Terriano Facebook page"></a><a href="#"><img
                                            src="https://terrianojewels.com/images/icons/insta.png" width="24"
                                            alt="Terriano insta page"></a><a href="#"><img
                                            src="https://terrianojewels.com/images/icons/google.png" width="24"
                                            alt="Terriano google page"></a><a href="#"><img
                                            src="https://terrianojewels.com/images/icons/youtube.png" width="24"
                                            alt="Terriano youtube page"></a><a href="#"><img
                                            src="https://terrianojewels.com/images/icons/telegram.png" width="24"
                                            alt="Terriano telegram"></a>

                                </div>
                            </div>
                        </div>
                        <div class="disclaimer mb-4 gap-2">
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
    </div>
</body>

</html>
