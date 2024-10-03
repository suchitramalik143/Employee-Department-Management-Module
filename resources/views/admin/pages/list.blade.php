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

        .table thead th,
        .markdown>table thead th {
            color: black;
            font-weight: 500px;
            font-size: small;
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
                    <div class="mb-5">
                        <div class="row mb-3">
                            <div class="col">
                                <a href="#" class="text-decoration-none fs-2 fw5 text-dark">Support Request
                                </a>
                            </div>
                            <a href="#" class="col-auto btn btn-outline-primary br-14 fs-5 fw5 px-2 py-1"> <i
                                    class="ti ti-file-export me-2 text-primary"></i>Export
                            </a>
                        </div>

                        <div class="table-responsive pt-3 mb20">
                            <table class="table table-bordered table-vcenter text-nowrap datatable">
                                <thead>
                                    <tr>
                                        <th class="w-1"><input class="form-check-input m-0 align-middle" type="checkbox"
                                                aria-label="Select all invoices"></th>
                                        <th>SR Token Number</th>
                                        <th>Project</th>
                                        <th>Client</th>
                                        <th>Assigned with</th>
                                        <th>Node location</th>
                                        <th>Node Name</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @for ($i = 0; $i <= 10; $i++)
                                        <tr>
                                            <td><input class="form-check-input m-0 align-middle" type="checkbox"
                                                    aria-label="Select invoice"></td>
                                            <td><span class="text-secondary">TEJ-20240624-01</span></td>
                                            <td>624 Railroad Avenue</td>
                                            <td>

                                                <img src="/images/admin/bsnl.png" alt="">
                                            </td>
                                            <td>
                                                Lindsay Treutel
                                            </td>
                                            <td>
                                                <i class="ti ti-map-pin me-1"></i>Chennai, India
                                            </td>
                                            <td>
                                                SZ_CHENNAI_NGM_01
                                            </td>

                                        </tr>
                                    @endfor

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="border-bottom"></div>
                    <div class="row mb-3 mt-5">
                        <div class="col"> <a href="#" class=" text-decoration-none fs-2 fw5 text-dark">Nodes
                                Location
                            </a></div>
                        <a href="#" class="col-auto btn btn-outline-primary br-14 fs-5 fw5 px-2 py-1"> <i
                                class="ti ti-file-export me-2 text-primary"></i>Export
                        </a>
                    </div>

                    <div class="table-responsive pt-3 mb20">
                        <table class="table table-bordered table-vcenter text-nowrap datatable">
                            <thead>
                                <tr class="text-dark fw-bold">
                                    <th class="w-1"><input class="form-check-input m-0 align-middle" type="checkbox"
                                            aria-label="Select all invoices"></th>
                                    <th>Location name</th>
                                    <th>State</th>
                                    <th>Circle</th>
                                    <th>Region</th>
                                    <th>Node manger</th>
                                    <th>No of nodes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for ($i = 0; $i <= 10; $i++)
                                    <tr>
                                        <td><input class="form-check-input m-0 align-middle" type="checkbox"
                                                aria-label="Select invoice"></td>
                                        <td><span class="text-secondary">SZ_CHENNAI_NGM_01</span></td>
                                        <td>Tamilnadu</td>
                                        <td>

                                            Chennai
                                        </td>
                                        <td>
                                            Chennai, India
                                        </td>
                                        <td>
                                            Lindsay Treutel
                                        </td>
                                        <td>
                                            2
                                        </td>

                                    </tr>
                                @endfor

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
