@extends('admin.layouts.app')

@section('template_title')
    Node location
@endsection

@section('head')
@endsection
@section('style')
    <style>
        .br-14 {
            border-radius: 14px;
        }

        .badge-default {
            background-color: transparent;
            color: #576278;
            font-size: 14px;
            font-weight: 400;
            padding: 6px 12px;
            border-radius: 14px;
            display: block;
            border: 1px solid #e2e1e1;
        }

        .border {
            border-left: var(--tblr-border-width) var(--tblr-border-style) rgba(4, 32, 69, 0.1) !important;
            width: 0;
            height: 20px;
            margin: 0 10px;
        }

        .configuration-grid {
            display: grid;
            grid-gap: 6px;
            grid-template-columns: repeat(auto-fill, minmax(188px, 1fr));
        }

        .attachment-list {
            display: grid;
            grid-gap: 16px;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        }

        .attachment-item {
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 4px;

            img {
                width: 30px;
            }
        }

        .nodegrid {
            display: grid;
            grid-gap: 20px;
            grid-template-columns: repeat(auto-fill, minmax(188px, 1fr));
        }

        .datagrid-item {
            position: relative;
        }

        .datagrid-item:not(:first-child) {
            padding-left: 40px;
        }

        .datagrid-item:nth-child(n+2)::before {
            content: "";
            position: absolute;
            top: 0;
            left: -10px;
            bottom: 0;
            width: 1px;
            background-color: #ddd;
        }

        .text-muted-lt {
            color: #909090;
        }

        .fw-6 {
            font-weight: 600px !important;
        }

        .table-scrollable {
            max-height: 400px;
            overflow-y: auto;
        }



        /* .card-progress:after {
            content: attr(aria-valuenow) "% Complete";
            position: absolute;
            top: 100%;
            left: 50%;
            margin-top: 5px;

        } */
        .towers-2 {
            position: relative;

        }
        .card-progress-warning {
            position: relative;
        }

        .towers-2.card-progress-warning:before {
            content: "";
            position: absolute;
            top: -20px;
            left: 50%;
            z-index: 1;
        }


    </style>
@endsection

@section('breadcrumb')
@endsection

@section('content')
    <div class="page page-center full-height-page">
        <div class="container-xl ">
            <div class="card mb20">

                <div class="card-body">
                    <div class="row mb-3">
                        <a href="#" class="col text-decoration-none text-muted"> <i
                                class="ti ti-arrow-left me-2 fs-2"></i>Nodes
                            location
                        </a>
                        <a href="#" class="col-auto btn btn-outline-primary br-14 fs-5 fw5 px-2 py-1"> <i
                                class="ti ti-file-export me-2 text-primary"></i>Export
                        </a>
                    </div>
                    <div class="row mb20">
                        <div class="col-md-8">
                            <div class="fs-3 fw5">SZ_CHENNAI_NGM_01</div>
                        </div>
                        <div class="col-md-4 ">
                            <div class="align-items-center d-flex float-md-end float-start ">
                                <div class="fs-5 text-muted align-items-center d-flex">
                                    Current Stage:
                                    <span class="badge badge-default border-0 text-primary bg-info-lt fs-5 fw5 ms-1">OTN
                                        Supplied</span>
                                </div>
                                <div class="border"></div>
                                <div class="fs-5 text-muted align-items-center d-flex">
                                    Status:
                                    <i class="ti ti-point-filled fs-2 text-primary"></i>
                                    <span class="text-primary fs-5 fw5">In Progress</span>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="nodegrid mb20">
                        <div class="datagrid-item ">
                            <div class="mb-1 text-muted">Node Location</div>
                            <div class="text-dark fw5 mb-3">
                                <i class="ti ti-map-pin text-muted-lt"></i> Chennai, India
                            </div>
                        </div>
                        <div class="datagrid-item ">
                            <div class="datagrid-item-list mb-1 text-muted">Project</div>
                            <div class="datagrid-item-list text-dark fw5 mb-3">94468 Crystel Cliff</div>
                        </div>
                        <div class="datagrid-item  ">
                            <div class="datagrid-item-list mb-1 text-muted">Client</div>
                            <div class="datagrid-item-list text-dark fw5 mb-3">BSNL</div>
                        </div>
                        <div class="datagrid-item  ">
                            <div class="datagrid-item-list mb-1 text-muted">Circle</div>
                            <div class="datagrid-item-list text-dark fw5 mb-3">Chennai, India</div>
                        </div>

                        <div class="datagrid-item ">
                            <div class="datagrid-item-list mb-1 text-muted fs-5">State</div>
                            <div class="datagrid-item-list text-dark fw5 mb-3">Tamilnadu</div>
                        </div>
                    </div>
                    <div class="nodegrid">
                        <div class="datagrid-item  ">
                            <div class="mb-1 text-muted">Node manger</div>
                            <div class="text-dark fw5 mb-3">
                                Node manger
                            </div>
                        </div>
                        <div class="datagrid-item   ">
                            <div class="datagrid-item-list mb-1 text-muted">Router ID</div>
                            <div class="datagrid-item-list text-dark fw5 mb-3">978-1-75479-324-0</div>
                        </div>
                        <div class="datagrid-item  ">
                            <div class="datagrid-item-list mb-1 text-muted">IP Address</div>
                            <div class="datagrid-item-list text-dark fw5 mb-3">600-385-1369 x23789</div>
                        </div>
                        <div class="datagrid-item ">
                            <div class="datagrid-item-list mb-1 text-muted">Power available</div>
                            <div class="datagrid-item-list text-dark fw5 mb-3">Yes</div>
                        </div>

                        <div class="datagrid-item ">
                            <div class="datagrid-item-list mb-1 text-muted fs-5">MCB Availability </div>
                            <div class="datagrid-item-list text-dark fw5 mb-3">No</div>
                        </div>


                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-7">
                    <div class="card mb20">
                        <div class="card-body">
                            <div class=" border-bottom mb20">
                                <div class="fs-3 fw5 mb-3">Configuration Details</div>
                            </div>
                            <div class="configuration-grid">
                                <div class="configuration-grid-item fs-5 ">
                                    <div class=" mb-1 text-muted">Router ID</div>
                                    <div class=" text-dark fw5 ">978-1-75479-324-0</div>
                                </div>
                                <div class="configuration-grid-item fs-5 ">
                                    <div class=" mb-1 text-muted">IP address</div>
                                    <div class=" text-dark fw5 ">978-1-75479-324-0978-1-75479-324-0</div>
                                </div>
                                <div class="configuration-grid-item  fs-5">
                                    <div class="mb-1 text-muted">Software version</div>
                                    <div class="text-dark fw5 ">
                                        10.5
                                    </div>
                                </div>
                                <div class="configuration-grid-item fs-5 ">
                                    <div class=" mb-1 text-muted">Main Path</div>
                                    <div class=" text-dark fw5 "> Cliff</div>
                                </div>
                                <div class="configuration-grid-item fs-5 ">
                                    <div class=" mb-1 text-muted">Protective Path</div>
                                    <div class=" text-dark fw5 ">L25</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card mb20">
                        <div class="card-body">
                            <div class=" border-bottom mb20">
                                <div class="fs-3 fw5 mb-3">Hardware Details </div>
                            </div>
                            <div class="table-scrollable">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr class="bg-secondary ">
                                            <th scope="col" class="fw-6 text-black">Product Code</th>
                                            <th scope="col" class="fw-6 text-black">Card Type</th>
                                            <th scope="col" class="fw-6 text-black">Selff-Solt</th>
                                            <th scope="col" class="fw-6 text-black">Serial Number</th>
                                        </tr>
                                    </thead>
                                    <tbody class="border-0 fw-normal fs-4">
                                        @for ($i = 0; $i <= 10; $i++)
                                            <tr>
                                                <td>611-PCA000033-E</td>
                                                <td>
                                                    BackPlane
                                                </td>
                                                <td>
                                                    1-0
                                                </td>
                                                <td>
                                                    Al-2022-10-0157
                                                </td>

                                            </tr>
                                        @endfor
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="card mb20">
                        <div class="card-body">
                            <div class=" border-bottom mb20">
                                <div class="fs-3 fw5 mb-3">Feedbacks </div>
                            </div>
                            <div class=" mw1 mb20 border-bottom">
                                <div class="d-flex align-items-center gap-2 mb20">
                                    <img src="/images/admin/user.png" alt=""
                                        class="avatar avatar-md rounded-circle ">
                                    <div class="col mw1">
                                        <input type="text" class="form-control" name="example-text-input"
                                            placeholder="Input placeholder" fdprocessedid="h6my1">
                                    </div>
                                    <div class="col-auto text-muted d-flex align-items-center gap-2 ms-2">
                                        <i class="ti ti-paperclip fs-2"></i>
                                        <button type="button"
                                            class="btn btn-primary avatar avatar-sm rounded-circle bg-primary">
                                            <i class="ti ti-send fs-5 text-white"></i>

                                        </button>
                                    </div>
                                </div>
                            </div>
                            @for ($i = 0; $i <= 4; $i++)
                                <div class="mb30">
                                    <div class=" mw1 mb20">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <img src="" alt="" class="avatar avatar-sm rounded-circle">
                                            <div class="col mw1">
                                                <div class="text-black   text-ellipsis ">
                                                    <a href=""
                                                        class="text-black text-decoration-none link-highlight fw-normal ">
                                                        Brad simmons
                                                    </a>
                                                </div>
                                                <div class="list-inline list-inline-dots text-muted fw-normal fs-5">
                                                    <div class="list-inline-item">
                                                        IDFGHJS66545
                                                    </div>
                                                    <div class="list-inline-item">
                                                        South
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-auto fs-5 fw-normal text-muted">
                                                30/09/2024
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3 lh1625">
                                        We need to change the router because it has some issue in that so I suggest
                                        to
                                        change that so that we can able to sort all the problem
                                    </div>
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <div>
                                            <a href="#" class="text-decoration-none"><span
                                                    class="badge badge-default fs-5 "> <i
                                                        class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice of
                                                    Router.pdf</span></a>
                                        </div>
                                        <div>
                                            <a href="#" class="text-decoration-none"><span
                                                    class="badge badge-default fs-5"> <i
                                                        class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice of
                                                    Router.pdf</span></a>
                                        </div>

                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="card mb20">
                        <div class="card-body">
                            <div class=" border-bottom mb20">
                                <div class="fs-3 fw5 mb-3">Installation Details </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-between  mb20 ">
                                <div class=" d-flex align-items-center">
                                    <div class="">
                                        <div class="fs-5 mb-3">Chennai FNF</div>
                                        <img src="/images/admin/towers.png" alt="">
                                    </div>
                                    <div class="progress card-progress" style="width: 120px;">
                                        <div class="progress-bar bg-primary" style="width: 100%;" role="progressbar"
                                            aria-valuenow="76" aria-valuemin="0" aria-valuemax="100"
                                            aria-label="76% Complete"></div>
                                    </div>
                                    <div class="px-4">L67</div>
                                    <div class="progress card-progress" style="width: 120px;">
                                        <div class="progress-bar bg-primary" style="width: 152%;" role="progressbar"
                                            aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                            aria-label="20% Complete">
                                            <span class="visually-hidden">20% Complete</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-progress-warning d-flex align-items-center">
                                    <div class=" d-flex align-items-center pt-0 ">
                                        <div class="progress card-progress " style="width: 120px;">
                                            <div class="progress-bar bg-yellow" style="width: 100%;" role="progressbar"
                                                aria-valuenow="76" aria-valuemin="0" aria-valuemax="100"
                                                aria-label="76% Complete">
                                            </div>
                                        </div>
                                        <div class="px-4">L67</div>
                                        <div class="progress card-progress" style="width: 120px;">
                                            <div class="progress-bar bg-yellow" style="width: 152%;" role="progressbar"
                                                aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"
                                                aria-label="20% Complete">
                                                <span class="visually-hidden">20% Complete</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="towers-2">
                                        <div class="fs-5 mb-3">Kolkata FNF</div>
                                        <img src="/images/admin/towers.png" alt="">
                                    </div>
                                </div>


                            </div>

                            <div class="row mb20 ">
                                <div class="col-6 ">
                                    <div class="mb-2">OTN Supplied Date</div>
                                    <div class="text-muted">16/06/24</div>
                                </div>
                                <div class="col-6 ">
                                    <div class="mb-2">Rack Supplied Date</div>
                                    <div class="text-muted">16/06/24</div>
                                </div>
                            </div>
                            <div class="row mb20 ">
                                <div class="col-6 ">
                                    <div class="mb-2">Installation Date</div>
                                    <div class="text-muted">16/06/24</div>
                                </div>
                                <div class="col-6 ">
                                    <div class="mb-2">Powered On date</div>
                                    <div class="text-muted">16/06/24</div>
                                </div>
                            </div>
                            <div class="row mb20 ">
                                <div class="col-6 ">
                                    <div class="mb-2">Integration Date</div>
                                    <div class="text-muted">16/06/24</div>
                                </div>
                                <div class="col-6 ">
                                    <div class="mb-2">Commissioned Date</div>
                                    <div class="text-muted">16/06/24</div>
                                </div>
                            </div>

                            <div class="row mb20 ">
                                <div class="col-6 ">
                                    <div class="mb-2">48hrs Stability Date</div>
                                    <div class="text-muted">16/06/24</div>
                                </div>
                                <div class="col-6 ">
                                    <div class="mb-2">AT Date</div>
                                    <div class="text-muted">16/06/24</div>
                                </div>
                            </div>
                            <div class="row mb20 ">
                                <div class="col-6 ">
                                    <div class="mb-2">AT Sign off Date</div>
                                    <div class="text-muted">N/A</div>
                                </div>

                            </div>


                        </div>
                    </div>
                    <div class="card mb20">
                        <div class="card-body">
                            <div class=" border-bottom mb20">
                                <div class="fs-3 fw5 mb-3">Attachments </div>
                            </div>
                            <div class="attachment-list">
                                @for ($i = 0; $i <= 4; $i++)
                                    <div class="attachment-item bg-muted-lt ">
                                        <div class="d-flex gap-2">
                                            <img src="{{ asset('/images/admin/formats.png') }}" alt="" />
                                            <div>
                                                <div class=" fw5">Invoice of shipping</div>
                                                <div class="">313 KB.</div>
                                            </div>
                                        </div>
                                        <button class="btn btn-transparent btn-sm">
                                            <i class="ti ti-download text-muted fs-2"></i>
                                        </button>
                                    </div>
                                @endfor
                            </div>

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
