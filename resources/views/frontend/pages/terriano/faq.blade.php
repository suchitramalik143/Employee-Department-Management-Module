@extends('frontend.layouts.app')

@section('template_title')
    FAQ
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
            <li class="breadcrumb-item active" aria-current="page">FAQ</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="page full-height-page">
        <div class="container-xl">
            <div class="banner-section">
                <div class="overlay-text">
                    <h1 class="heading1 mb-3">FAQ</h1>
                    <div class="text-violet-medium">
                        The FAQ section will help you find answers to all your questions. If your question is not in the list, please contact the support chat room.
                    </div>
                </div>
            </div>

            @if (isset($faqData) && is_array($faqData))
                @foreach ($faqData as $section)
                    <div class="terriano-section">
                        <h3 class="heading3 terriano-header-section mb-4">
                            <span>{{ $section['heading'] }}</span>
                        </h3>

                        @foreach ($section['content'] as $index => $item)
                            <div class="accordion-item">
                                <div class="accordion-header">
                                    <button class="btn faq-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#faq{{ $loop->parent->index }}{{ $index }}"
                                            aria-label="Expand FAQ item" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                                        <i class="ti fs-3"></i>
                                    </button>
                                    <div class="heading4">{{ $item['question'] }}</div>
                                </div>
                                <div id="faq{{ $loop->parent->index }}{{ $index }}"
                                     class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}">
                                    <div class="accordion-body">
                                        <div>
                                            @foreach ($item['answer'] as $answer)
                                                <p>{{ $answer }}</p>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            @else
                <p>No FAQ data available.</p>
            @endif
        </div>
    </div>
@endsection

@section('script')
    <script>
    </script>
@endsection
