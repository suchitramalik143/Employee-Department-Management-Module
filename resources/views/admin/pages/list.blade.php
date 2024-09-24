@extends('admin.layouts.app')

@section('template_title')
    Lists
@endsection

@section('head')
@endsection
@section('style')
<style>
    .page-wrapper{
        background-color: white;
    }
    .br-14{
        border-radius: 14px;
    }
</style>
@endsection

@section('breadcrumb')
@endsection

@section('content')
    <div class="page page-center full-height-page ">
        <div class="container-xl  ">
            <div class="card mb20">

                <div class="card-body pt-0">
                    <div class="row mb-3">
                        <a href="#" class="col text-decoration-none fs-2 fw5 text-dark">Support Request
                        </a>
                        <a href="#" class="col-auto btn btn-outline-primary br-14 fs-5 fw5 px-2 py-1"> <i
                                class="ti ti-file-export me-2 text-primary"></i>Export
                        </a>
                    </div>
                    <div class="row">
                        <div class="col">
                            <label class="input-icon mb-3">
                                <span class="input-icon-addon">
                                    <i class="ti ti-search ms-4"></i>
                                </span>
                                <input type="text" value=""
                                    class="form-control bg-white search-input" name="keyword" placeholder="Search ...">
                            </label>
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
