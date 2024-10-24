@extends('frontend.layouts.app')

@section('template_title')
    Privacy Policies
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

        .text-style-italic {
            font-style: italic;
        }

        .repair-heading {
            font-weight: 100;
        }

        .heading1 {
            font-weight: 100;
        }
    </style>
@endsection

@section('breadcrumb')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Privacy Policies</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="page full-height-page">
        <div class="container-xl">
            <div class="banner-section">
                <div class="overlay-text">
                    <h1 class="heading1 mb-3">Privacy Policies</h1>
                    <div class="text-violet-medium">
                        The Privacy Policies section will help you find answers to all your questions. If your question is
                        not in the list, please contact the support chat room.
                    </div>
                </div>
            </div>

            @if (isset($faqData) && is_array($faqData))
                @foreach ($faqData as $section)
                    <div class="terriano-section">
                        <h3 class="heading3 terriano-header-section mb-4">
                            <span>{{ $section['heading'] }}</span>
                        </h3>

                        <p>
                            @if (is_array($section['introduction']))
                                {!! implode('<br>', $section['introduction']) !!}
                            @else
                                {{ $section['introduction'] }}
                            @endif
                        </p>

                        <p>
                            @if (is_array($section['information_collection']))
                                {!! implode('<br>', $section['information_collection']) !!}
                            @else
                                {{ $section['information_collection'] }}
                            @endif
                        </p>

                        <p>
                            @if (is_array($section['information_use']))
                                {!! implode('<br>', $section['information_use']) !!}
                            @else
                                {{ $section['information_use'] }}
                            @endif
                        </p>

                        <p>{{ $section['cookies'] }}</p>
                        <p>{{ $section['changes_to_policy'] }}</p>
                    </div>
                @endforeach
            @else
                <p>No data available.</p>
            @endif
        </div>
    </div>
@endsection

@section('script')
    <script>
    </script>
@endsection
