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
            margin-bottom: 34px;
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
            .banner-section {}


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



        .send-btn {
            background-color: #9079A3;
            color: white;
        }

        .flex-block {
            display: -webkit-flex;
            display: flex;
            margin: 0 -10px;
        }

        .appoint-form {
            max-width: 940px;
            margin: 0 auto;
            margin-bottom: 40px !important;
        }

        .flex-item {
            -webkit-flex: 1 1 auto;
            flex: 1 1 auto;
            padding: 10px;
            box-sizing: border-box;
        }

        .selected-store-wrapper {
            padding-left: 20px;
            margin-bottom: 50px;
        }

        .country_code_edit {
            position: absolute;
            padding-top: 15px;
            padding-left: 9px;
        }

        #telephone {
            padding-left: 45px;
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
                    <div class="heading1 mb-3 ">Consult Terriano Expert</div>
                    <div class="text-violet-medium">
                        FAQ section will help you find answers to all your questions, if your question is not in the list,
                        please contact the support chat room.
                    </div>
                </div>
            </div>
            <div class="">
                <div class="terriano-section">
                    <div class="heading3 terriano-header-section">
                        <span>Book an appointment</span>
                    </div>

                </div>
                <form class="" method="post" action="{{ route('support.book.appointment') }}"
                    enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="row appoint-form">
                        <div class=" flex-item col-sm-7">
                            <div class="row gy-3">
                                <div class="form-group ">
                                    <label class="">Title (optional)</label>
                                    <div class="col-sm-12">
                                        <select class="form-control" name="gender" id="gender">
                                            <option value="male" selected="">Mr.</option>
                                            <option value="female"> Miss / Ms. / Mrs.</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <div class="col-12">
                                        <input type="text" class="form-control" name="first_name"
                                            placeholder="Enter first name" required>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <div class="col-12">
                                        <input type="text" class="form-control" name="last_name"
                                            placeholder="Enter last name" required>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <div class="col-md-12">
                                        <input type="text" class="form-control" name="email" placeholder="Enter Email"
                                            required>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <div class="col-md-12">
                                        <textarea rows="4" type="text" class="form-control no-resize" name="address" placeholder="Enter Address"></textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">What is your preferred contact method?</label>

                                    <label class="form-check">
                                        <input class="form-check-input" type="radio" checked="" name="contact_method"
                                            value="telephone">
                                        <span class="form-check-label">Telephone </span>
                                    </label>
                                    <label class="form-check">
                                        <input class="form-check-input" type="radio" name="contact_method"
                                            value="whatsapp">
                                        <span class="form-check-label">Whatsapp </span>
                                    </label>
                                    <div class="col-sm-12">
                                        <span class="country_code_edit">+91</span>
                                        <input type="tel" name="mobile_number" id="telephone" value=""
                                            placeholder="Telephone" class="form-control" maxlength="10" required>

                                    </div>
                                </div>
                                <div class="form-group gender custom-radio">
                                    <label class="form-label">What time would you prefer being contacted?</label>
                                    <label class="form-check">
                                        <input class="form-check-input" type="radio" name="prefferd_contact_time"
                                            value="11am_to_4pm" checked="">
                                        <span class="form-check-label">11.00 am- 4.00 pm </span>
                                    </label>
                                    <label class="form-check">
                                        <input class="form-check-input" type="radio" name="prefferd_contact_time"
                                            value="4pm_to_8pm">
                                        <span class="form-check-label">4.00 pm- 8.00 pm </span>
                                    </label>
                                </div>
                                <div class="col-md-12">
                                    <button class="btn send-btn full-width">Send</button>
                                </div>
                            </div>
                        </div>

                        <div class="flex-item col-sm-5">
                            <div class="selected-store-wrapper">
                                <h2 class="">Your Selected Store Location</h2>
                                <p>A - 706, SNS ATRIA, Beside Happy Excellencia, Vesu,Surat, Gujarat, India.
                                    Vesu,Surat Gujarat, India.<br>
                                    Vesu, Surat-395007 <br>
                                    +91-9876543210<br>
                                    Monday–Sunday: 11:00 AM - 09:00 PM
                                </p>
                            </div>

                        </div>
                    </div>
                </form>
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
