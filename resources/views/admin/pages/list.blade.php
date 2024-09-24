@extends('admin.layouts.app')

@section('template_title')
Lists
@endsection

@section('head')
@endsection
@section('style')
<style>
    .page-wrapper {
        background-color: white;
    }

    .br-14 {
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
                <div class="row border-bottom mb20">
                    <div class="col">
                        <label class="input-icon mb-3">
                            <span class="input-icon-addon">
                                <i class="ti ti-search me-1"></i>
                            </span>
                            <input type="text" value=""
                                class="form-control bg-white search-input" name="keyword" placeholder="Search ...">
                        </label>
                    </div>
                </div>
                <div class="table-responsive pt-3">
                    <table class="table card-table table-vcenter text-nowrap datatable">
                        <thead>
                            <tr>
                                <th class="w-1"><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select all invoices"></th>                              
                                <th>SR Token Number</th>
                                <th>Project</th>
                                <th>Client</th>
                                <th>Assigned with</th>
                                <th>Node location</th>
                                <th>Node Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select invoice"></td>
                                <td><span class="text-secondary">001401</span></td>
                                <td><a href="invoice.html" class="text-reset" tabindex="-1">Design Works</a></td>
                                <td>
                                    <span class="flag flag-xs flag-country-us me-2"></span>
                                    Carlson Limited
                                </td>
                                <td>
                                    87956621
                                </td>
                                <td>
                                    87956621
                                </td>
                                <td>
                                    87956621
                                </td>
                                
                            </tr>
                            
                        </tbody>
                    </table>
                </div>

            </div>
        </div>


    </div>
</div>
@endsection


@section('script')
<script></script>
@endsection