@extends('admin.layouts.app')

@section('template_title')
    Bulk Action
@endsection

@section('head')
@endsection
@section('style')
    <link rel="stylesheet" href="{{ asset('plugins/tomSelect/tomSelect.css') }}">

    <style>
      .bulk-action-card {
    max-width: 950px;
    margin: 0 auto;
}
    </style>
@endsection

@section('breadcrumb')
    <div class="col">
        <div class="page-pretitle">
            Bulk Action management
        </div>
        <h2 class="page-title">
            All Bulk action
        </h2>

    </div>
@endsection

@section('breadcrumb-action')
@endsection

@section('content')
    <div class="page page-center full-height-page">
        <div class="container-xl ">
            <form method="post" action="{{ route('bulk.product.data.update') }}" enctype="multipart/form-data">
                {{ csrf_field() }}

                <div class="card">
                    <div class="card-header border-bottom-0">
                        <h3 class="card-title"> Bulk Action</h3>
                    </div>
                    <div class="card-body">
                        <div class="row ">
                            <div class="bulk-action-card">
                                <div class="form-group mb-4">
                                    <div class="form-label">File Upload </div>
                                    <input type="file" class="form-control" name="excel_file" id="file">
                                    <small class="noteColor">NOTE: Download excelsheet from below and upload it here after
                                        inserting data
                                    </small>
                                </div>
                                <a class="text-success text-decoration-underline fs-5"
                                    href="{{ route('download.bulk.action.excel.file') }}">
                                    Download excelsheet from here
                                </a>
                                <div class="float-end">
                                    <button type="submit" class="btn btn-blue">Upload</button>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </form>
        </div>
    </div>
@endsection


@section('additional_scripts')
    <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
    <script src="{{ asset('plugins/tomSelect/tomSelect.js') }}"></script>
    <script></script>
@endsection
