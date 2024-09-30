@extends('admin.layouts.base')
@section('base_content')

    <div class="page">

        @include('admin.partials.sidebar')

        @include('admin.partials.header')

        {{--Page content--}}
        <div class="page-wrapper">

            {{--Page body--}}
            <div class="page-body">

                @yield('content')
            </div>

        </div>
    </div>
    
@endsection

