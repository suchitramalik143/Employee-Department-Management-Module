@extends('admin.layouts.app')

@section('template_title')
    Task Management System
@endsection

@section('head')
@endsection
@section('style')
    <link rel="stylesheet" href="{{ asset('plugins/tomSelect/tomSelect.css') }}">

    <style>
        .table-card-header{
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #f6f8fb;
            color: #6c7a91;
        }
        .badge{
            background-color: #d8dadd;
            font-size: 10px;
        }
    </style>
@endsection

@section('breadcrumb')
    <div class="col">
        <div class="page-pretitle">
            Task management
        </div>
        <h2 class="page-title">
            All Tasks
        </h2>

    </div>
@endsection

@section('breadcrumb-action')
@endsection

@section('content')
    <div class="page page-center full-height-page">
        <div class="container-xl ">
            <div class="card">
                <div class="px-4 py-3">
                <div class="table-card-header px-4 py-2">
                    <div class="">To do <span class="badge badge-default text-blue ms-2 ">3</span></div>
                    <div class=""><i class="ti ti-plus"></i></div>
                   </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive ">
                        <table class="table table-vcenter card-table table-striped">
                            <thead>
                                <tr>
                                    <th class="checkbox-cell">
                                        <input type="checkbox" data-act="select-input" data-select-name="id[]"
                                            class="select-all-checkbox check-input form-check-input">
                                    </th>
                                    <th>Task Name</th>
                                    <th>Description</th>
                                    <th> <i class="ti ti-calendar fs-4"></i> Estimation</th>
                                    <th>Type</th>
                                    <th>People</th>
                                    <th>Priority</th>
                                    <th class="text-end"><i class="ti ti-plus fs-4"></i></th>
                                </tr>
                            </thead>
                            <tbody>


                            </tbody>


                        </table>

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('popup')
    {{-- pop up --}}
    <div class="modal modal-blur fade" id="MaterialModal" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form method="post" action="{{ route('admin.material.store') }}" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add new Material data</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body ">
                        <div class="row gy-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Metal title <em class="text-danger">*</em></label>
                                <input type="text" name="title" autocomplete="off" class="form-control"
                                    placeholder="e.g. Gold,Diamond" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Metal type <em class="text-danger">*</em></label>
                                <select name="type" id="" class="form-control ">
                                    <option value="">Select</option>
                                    <option value="metal">Metal</option>
                                    <option value="gems">Gems</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Code</label>
                                <input type="text" name="code" autocomplete="off" class="form-control"
                                    placeholder="Enter Code here" minlength="1" maxlength="10"
                                    oninput="this.value = this.value.toUpperCase()">
                                <small class="noteColor">
                                    For code reference, go through this URL:
                                    <b><a href="https://metalpriceapi.com/currencies#india_gold" target="_blank"
                                            rel="noopener noreferrer">https://metalpriceapi.com/currencies#india_gold</a></b>
                                </small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Unit <em class="text-danger">*</em></label>
                                <select name="unit" id="" class="form-control ">
                                    <option value="">Select</option>
                                    @foreach (config('setting.data.unit') as $unitValue => $unitLabel)
                                        <option value="{{ $unitValue }}">{{ $unitLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 metal-option-input">
                                <label class="form-label">Metal options</label>
                                <input id="metalOptionInput" name="options" autocomplete="off"
                                    placeholder="Add metal option eg: Yellow gold">

                            </div>
                        </div>
                        <div class="attributes-body">
                            <div class="form-label fs-3 ">Material attributes</div>
                            <div id="attributes-wrapper">
                                <div class="attribute-container row gy-3 mb-3">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="form-label"> Images</label>
                                            <input type="file" class="form-control" name="attributes[0][image]"
                                                id="file">

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label"> Purity <em class="text-danger">*</em></label>
                                        <input type="text" step="0.001" name="attributes[0][title]"
                                            class="form-control" placeholder="Enter value (9K, 18K or 0.061 ct)" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label"> Price per unit<em class="text-danger">*</em></label>
                                        <input type="number" step="0.1" name="attributes[0][price]"
                                            autocomplete="off" class="form-control" placeholder="Enter metal price here"
                                            required>
                                    </div>
                                    <div class="col-1">
                                        <a class="btn border-0 p-0 float-end remove-btn pt-5">
                                            <i class="ti ti-trash fs-2 text-danger delete-btn"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a
                            class="text-success btn btn-link text-decoration-none fw6 border-0 p-0 add-attribute text-start">
                            <i class="ti ti-plus me-1"></i> Add more
                        </a>

                        <div class="col-md-6">
                            <div class=" d-flex align-items-center pt-5">
                                <div class="form-label checkbox-label mb-0">Status</div>
                                <span class="">
                                    <label class="form-check form-check-single form-switch">
                                        <input class="form-check-input" type="checkbox" checked name="status">
                                    </label>
                                </span>
                            </div>
                        </div>

                    </div>
                    <div class="p-3 pt-0 text-end">
                        <button type="submit" class="btn btn-blue">Create</button>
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
@endsection
