@extends('frontend.layouts.app')

@section('template_title')
    Contact us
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
            background-image: url("/images/frontend/contact_us_banner.webp");
            background-size: cover;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .mb80 {
            margin-bottom: 80px;
        }

        .fw3 {
            font-weight: 300px;
        }

        .overlay-text {
            max-width: 25%;
        }

        @media (max-width: 1550px) {
            .banner-section {
            }


        }

        @media (max-width: 1046px) {
            .banner-section {
                background-position-x: 50%;
             }


        }

        @media (max-width: 768px) {
            .banner-section {
                padding: 50px 13px;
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



        .terriano-button {
            height: 44px;
            width: 44px;
            border-radius: 50%;
            background-color: var(--gray-10);
            color: var(--gold);
            border: none;
        }

        .faq-button[aria-expanded="true"] {
            background-color: var(--gold);
            color: white;
        }

        .faq-button[aria-expanded="true"] .ti::before {
            content: "\eaf2";
        }

        .faq-button[aria-expanded="false"] .ti::before {
            content: "\eb0b";
        }

        .faq-button {
            height: 44px;
            width: 44px;
            border-radius: 50%;
            background-color: var(--gray-10);
            color: var(--gold);
            border: none;
        }


        .card:has(.nav-link.active) {
            border-color: #D7B56D !important;
            border-width: 2px;
        }

        .send-btn {
            background-color: #9079A3;
            color: white;
        }

        .contact-us-grid {
            display: grid;
            grid-gap: 20px;
            grid-template-columns: repeat(auto-fill, minmax(358px, 1fr));
        }

        .map-view {
            width: 100%;
            height: 640px;
        }

        .map-info-card {
            padding: 20px;
            background-color: #9079A3 !important;
            max-width: 648px !important;
            max-height: 469px !important;
            color: #E8E4EC;
            font-family: 'Nunito Sans';
        }

        .gm-style-iw-d {
            overflow: hidden !important;
        }

        .gm-style-iw-chr {
            display: none !important;

        }
        .gm-style-iw-c {
            background-color: #9079A3 !important;

        }
        .gm-style .transit-container {
            background-color: #9079A3 !important;
        }
        .gm-style .gm-style-iw-c {

            left: -92px !important;
        }

        .gm-style .gm-style-iw-tc::after {
            background: #9079A3 !important;

        }
        .gm-style-iw-chr {
            display: none !important;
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
                    <div class="heading1 mb-3 ">Contact with us</div>
                    <div class="text-violet-medium">
                        FAQ section will help you find answers to all your questions, if your question is not in the list,
                        please contact the support chat room.
                    </div>
                </div>
            </div>
            <div class=" mb20">
                <div class="contact-us-grid ">
                    <div class="card border br1" data-target="#mapTab">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center ffr mb10">
                                <div class="heading3 text-violet-hard">
                                    Where we are
                                </div>
                                <i class="ti ti-route text-gold fs-2"></i>
                            </div>
                            <div class="mb-3 text-violet-light">
                                Find out where we are located and our hours of operation and customer service.
                            </div>
                            <div class="w-auto d-inline-block text-violet-hard">
                                Go to map
                            </div>
                        </div>
                    </div>
                    <div class="card border br1" data-target="#contactTab">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center ffr mb10">
                                <div class="heading3 text-violet-hard">
                                    Contact form
                                </div>
                                <i class="ti ti-messages text-gold fs-2"></i>
                            </div>
                            <div class="mb-3 text-violet-light">
                                You can email our friendly customer service team for any other issues or queries.
                            </div>
                            <div class="w-auto d-inline-block text-violet-hard">
                                Go to chat with us
                            </div>
                        </div>
                    </div>
                    <div class="card border br1" data-target="#discoverTab">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center ffr mb10">
                                <div class="heading3 text-violet-hard">
                                    Main question
                                </div>
                                <i class="ti ti-help text-gold fs-2"></i>
                            </div>
                            <div class="mb-3 text-violet-light">
                                Search and read about any issue or question you have, with immediate solutions.
                            </div>
                            <div class="w-auto d-inline-block text-violet-hard">
                                Discover
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-content">
                <div class="tab-pane active show " id="mapTab" role="tabpanel">
                    <div class="card border br1 mb20">
                        <div id="map" class="map-view"></div>
                    </div>
                </div>

                {{-- contact tab --}}
                <div class="tab-pane pt20 " id="contactTab" role="tabpanel">
                    <div class="row justify-content-center">
                        <div class="terriano-section">
                            <div class="heading3 terriano-header-section mb-4">
                                <span>Any questions or suggestions?</span>
                            </div>

                            <div class="row gy-3">
                                <div class="col-md-6">
                                    <label class="text-gray">First name</label>
                                    <input type="text" class="form-control" name="first_name"
                                        placeholder="Enter first name">
                                </div>
                                <div class="col-md-6">
                                    <label class="text-gray">Second name</label>
                                    <input type="text" class="form-control" name="last_name"
                                        placeholder="Enter last name">
                                </div>
                                <div class="col-md-12">
                                    <label class="text-gray">Email</label>
                                    <input type="text" class="form-control" name="email" placeholder="Enter Email">
                                </div>
                                <div class="col-md-12">
                                    <label class="text-gray">Address</label>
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
                    <div class="terriano-section">
                        <div class="heading3 terriano-header-section mb-4">
                            <span>Delivery</span>
                        </div>
                        <div class="accordion-item ">
                            <div class="accordion-header  ">
                                <button class="btn faq-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq1" aria-label="Expand FAQ item" aria-expanded="true">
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
                                <button class="btn  faq-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq2" aria-label="Expand FAQ item" aria-expanded="false">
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
                                <button class="btn faq-button " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq3" aria-label="Expand FAQ item" aria-expanded="false">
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
                                <button class="btn faq-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq4" aria-label="Expand FAQ item" aria-expanded="false">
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
                                <button class="btn faq-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq5" aria-label="Expand FAQ item" aria-expanded="false">
                                    <i class="ti fs-3"></i>
                                </button>
                                <div class="heading4 ">What should I do if the payment is not accepted? </div>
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
                                <button class="btn  faq-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq6" aria-label="Expand FAQ item" aria-expanded="false">
                                    <i class="ti  fs-3"></i>
                                </button>
                                <div class="heading4 ">How can I change delivery address? </div>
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
                                <button class="btn faq-button " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq7" aria-label="Expand FAQ item" aria-expanded="false">
                                    <i class="ti fs-3"></i>
                                </button>
                                <div class="heading4 "> What are the terms and conditions? </div>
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
                                <button class="btn faq-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq8" aria-label="Expand FAQ item" aria-expanded="false">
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
                                <button class="btn  faq-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq9" aria-label="Expand FAQ item" aria-expanded="false">
                                    <i class="ti  fs-3"></i>
                                </button>
                                <div class="heading4 ">How do create an account? </div>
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
                                <button class="btn faq-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq10" aria-label="Expand FAQ item" aria-expanded="false">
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
                                <button class="btn  faq-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq11" aria-label="Expand FAQ item" aria-expanded="false">
                                    <i class="ti fs-3"></i>
                                </button>
                                <div class="heading4 ">Do I have to order online? </div>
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
                                <button class="btn faq-button " type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq12" aria-label="Expand FAQ item" aria-expanded="false">
                                    <i class="ti fs-3"></i>
                                </button>
                                <div class="heading4 ">What information should I input when ordering? </div>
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

            </div>


        </div>
    @endsection


    @section('script')
        <script>
            //  function initMap() {
            //     var options = {
            //         zoom: 3,
            //         center: { lat: 21.7679, lng: 78.8718 },
            //     };
            //     var map = new google.maps.Map(document.getElementById('map'), options);
            //     var marker = new google.maps.Marker({
            //         position: { lat: 21.7679, lng: 78.8718 },
            //         map: map,
            //         });
            // }

            function initMap() {
                var location = {
                    lat: 28.6139,
                    lng: 77.2090
                };

                var mapOptions = {
                    zoom: 15,
                    center: location,
                    disableDefaultUI: true,
                    draggable: false,
                    scrollwheel: false,
                    disableDoubleClickZoom: true,
                };

                var map = new google.maps.Map(document.getElementById("map"), mapOptions);

                const image = "/images/frontend/map_marker.png";

                const beachMarker = new google.maps.Marker({
                    position: location,
                    map: map,
                    icon: image,
                });

                var infoWindow = new google.maps.InfoWindow({
                    content: `
                  <div class="map-info-card">
                  <div class="mb-2 fw3 fs-4">M-F:</div>
                  <div class="mb-3 fs-4 fw5 ">(9am-5pm PST)</div>
                  <div class="mb-3 fw3  fs-4">Location: </div>
                  <div class="mb-3 fs-4 fw5">2685 California Street, Mountain View, CA 94040</div>
                  </div>`
                });

                beachMarker.addListener('click', function() {
                    infoWindow.open(map, beachMarker);
                });

                var panorama = new google.maps.StreetViewPanorama(document.getElementById("pano"), {
                    position: location,
                    pov: {
                        heading: 34,
                        pitch: 10,
                    },
                    zoom: 0,
                    clickable: false,
                });

                map.setStreetView(panorama);
            }

            window.initMap = initMap;

            $(document).ready(function() {
                $('.contact-us-grid .card').on('click', function() {
                    var target = $(this).data('target');
                    $('.tab-pane').removeClass('active show');
                    $(target).addClass('active show');
                });
            });
        </script>

        <script async defer
            src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA3ImGOSuWCN1oTapVxOySY7-yv7IlDbTU&callback=initMap"></script>
    @endsection
