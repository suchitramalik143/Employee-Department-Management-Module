@extends('frontend.layouts.app')

@section('template_title')
    Order
@endsection

@section('head')
@endsection
@section('style')
    <link href="https://fonts.cdnfonts.com/css/romelio-sans" rel="stylesheet">
    <style>
        .logo-card {
            width: 100%;
            max-width: 600px;
            margin-bottom: 60px;
            margin-top: 100px;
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

        .btn-success {
            background-color: #006554;
            border: none;
        }

        .order-summary-card {
            background-color: #E0F1EE;
            padding: 40px !important;
        }


        .btn-full-width {
            width: 100%;
            font-weight: 600;
            background-color: #006554;
        }

        .shipping-row {
            background-color: #006554;
            height: 50px;


        }

        .template-card {
            max-width: 900px;
            padding: 60px;
            background-color: red;
        }
    </style>
@endsection

@section('breadcrumb')
@endsection

@section('content')
    <div class="page  full-height-page">
        <div class="container-xl ">
            <center>
                <div class="template-card ">
                    <div class="card-body ">
                        <div class="logo-card">
                            <a href="{{ config('app.url') }}" target="_blank" class="text-decoration-none mb-5">
                                <img src="https://terrianojewels.com/images/logo.png" width="116" height="auto"
                                    style="border:none; display:block;" class="logo border-0" alt="">
                            </a>
                        </div>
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
                        <div class="order-summary-card mb-4">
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
                            <a href="#" class="btn  btn-full-width text-white">VIEW ORDER ONLINE</a>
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
                        <div class=" ">
                            <div class="fw-bold text-dark text-start">Ships to</div>
                        </div>


                    </div>
                </div>

            </center>
        </div>
    @endsection


    @section('script')
        <script></script>
    @endsection
