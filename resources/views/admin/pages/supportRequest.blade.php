@extends('admin.layouts.app')

@section('template_title')
    Support Request
@endsection

@section('head')
@endsection
@section('style')
    <style>
        .two-part-card {
            --small-card-width: 350px;
            display: flex;
        }

        .two-part-card .primary-card {
            flex: 1;
        }

        .two-part-card .secondary-card {
            width: var(--small-card-width);
        }

        @media (max-width: 892px) {
            .two-part-card {
                flex-direction: column;
            }

            .two-part-card .secondary-card {
                flex: 1;
                width: 100%;
            }
        }

        . {
            font-family: Poppins;

        }

        .mb20 {
            margin-bottom: 20px;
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

        .action-dropdown .dropdown-toggle {
            border-radius: 50%;
            box-shadow: none;
        }

        . {}


        .nav.nav-tabs .tab-btn {
            border: none;
            background-color: transparent;
            box-shadow: none;
            border-radius: 0;
            color: #909090;
            font-size: 16px;
        }

        .nav.nav-tabs .tab-btn.active {
            border-bottom: 2px solid #4038CA;
            background-color: transparent;
            box-shadow: none;
            color: #4038CA;
            font-size: 16px;
        }

        .list-inline-dots .list-inline-item+.list-inline-item {
            padding-left: 13px;
            position: relative;

            &:before {
                margin-inline-end: 0.5rem;
                height: 4px;
                width: 4px;
                border-radius: 50%;
                background: #cecfd1;
                content: " ";
                /* border: 2px solid #000; */
                display: block;
                position: absolute;
                left: 0px;
                top: 50%;
                margin-top: -2px;
            }
        }

        .no-cursor {
            pointer-events: none;
        }

        .basic-detail-listing .list-items {
            margin-bottom: 20px;
        }

        .attachment-item {
            padding: 11px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 4px;

            img {
                width: 30px;
            }
        }

        .rounded-circle-btn {
            border-radius: 50% !important;
            height: 20px;
            width: 20px;
        }

        .update-dropdown .update-dropdown-toggle {
            border-radius: 14px;
            padding: 4px 12px;
        }

        .steps-vertical .step-item:before {
            content: none;
            /* Removes the dot */
            display: none;
            /* Ensures it's not rendered */
        }

        .steps-vertical {
            --tblr-steps-dot-offset: 28px;
            flex-direction: column;
        }

        .steps {
            --tblr-steps-color: var(--tblr-primary);
            --tblr-steps-inactive-color: var(--tblr-border-color);
            --tblr-steps-dot-size: 1.5rem;
            --tblr-steps-border-width: 2px;
            display: flex;
            flex-wrap: nowrap;
            width: 100%;
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .steps-vertical {
            list-style: none;
            padding-left: 0;
        }

        .step-item {
            position: relative;
            padding-left: 50px;
        }

        .icon-wrapper {
            position: absolute;
            left: -3px;
            top: -4px;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #DBE0FF;
            color: #1F57C3
        }



        .mb60 {
            margin-bottom: 60px;
        }

        .unresolved {
            border-radius: 14px;
            padding: 4px 12px;
        }

        .steps-vertical .step-item:before,
        .steps-vertical .step-item:after {
            content: '';
            position: absolute;
            opacity: 0.3;
            background-color: #E4E5EB;
        }
        .send-btn{
            width: 32px;
            height: 32px;
            border-radius: 14px;

        }
    </style>
@endsection

@section('breadcrumb')
@endsection

@section('content')
    <div class="page page-center full-height-page">
        <div class="container-xl ">
            <div class="row">
                <div class="col-md-8 mb20">
                    <div class="card mb20">
                        <div class="card-body">
                            <div class="mb20">
                                <a href="#" class="text-decoration-none text-muted"> <i
                                        class="ti ti-arrow-left me-2"></i>Support Request
                                </a>
                            </div>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="">
                                    <div class="fs-3 lh15 fw5  mb-1">TEJ-2923833939-01 <i
                                            class="ti ti-chevrons-up text-danger ms-1"></i></div>
                                    <div class="">
                                        <div class="fs-5 fw4">Last updated-Few mins ago</div>

                                    </div>
                                </div>
                                <div class="align-items-center d-flex gap-4">
                                    <div class="dropdown update-dropdown">
                                        <button type="button"
                                            class="btn btn-primary fs-5 fw5 text-white update-dropdown-toggle"
                                            data-bs-toggle="dropdown">
                                            Update status <i class="ti ti-chevron-down ms-1"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            <a href="#" class="dropdown-item" data-url="">Mark active</a>
                                        </div>
                                    </div>

                                    <button type="button" class="btn btn-outline-primary fs-5 unresolved"><i
                                            class="ti ti-check me-1"></i>Mark as resolved</button>

                                    <div class=" dropdown action-dropdown">
                                        <button type="button" data-bs-toggle="dropdown" class="btn dropdown-toggle border">
                                            <i class="ti ti-dots-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu p-0 ">
                                            <a class="dropdown-item text-muted fw5 p-3" href="#"
                                                data-bs-toggle="modal" data-bs-target="#shippingDetailModal">
                                                Update shipping details
                                            </a>
                                            <div class="border-bottom"></div>

                                            <a class="dropdown-item text-muted fw5 p-3" href="#"
                                                data-bs-toggle="modal" data-bs-target="#updateRMADetailModal">
                                                Update RMA details
                                            </a>
                                            <div class="border-bottom"></div>

                                            <a class="dropdown-item text-muted fw5 p-3" href="#">
                                                Revalidate the request
                                            </a>
                                            <div class="border-bottom"></div>
                                            <a class="dropdown-item text-muted fw5 p-3" href="#">Discard Request</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="   mb20 lh1625">
                                We need to change the router because it has some issue in that so I suggest to change that
                                so that we can able to sort all the problem We need to change the router because it has some
                                issue in that so I suggest to change that so that we can able to sort all the problem
                            </div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <div>
                                    <span class="badge badge-default "> <i
                                            class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice of Router.pdf</span>
                                </div>
                                <div>
                                    <span class="badge badge-default"> <i
                                            class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice of Router.pdf</span>
                                </div>
                                <div>
                                    <span class="badge badge-default"> <i
                                            class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice of Router.pdf</span>
                                </div>
                                <div>
                                    <span class="badge badge-default"> <i
                                            class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice of Router.pdf</span>
                                </div>


                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="nav nav-tabs main-tab gap-2 mb20 " data-bs-toggle="tabs">
                                <a href="#internalTab" class="btn tab-btn br0 active ps-1 " data-bs-toggle="tab">
                                    Internal
                                </a>
                                <a href="#customerTab" class="btn  tab-btn br0  " data-bs-toggle="tab">
                                    Customer
                                </a>
                                <a href="#activityTab" class="btn  tab-btn br0  " data-bs-toggle="tab">
                                    Activity
                                </a>

                            </div>
                            <div class="tab-content page-tab-content">
                                <div class="tab-pane active" id="internalTab" role="tabpanel">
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
                                                <button type="button" class="btn btn-primary send-btn  rounded-circle">
                                                    <i class="ti ti-send fs-5"></i>

                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    @for ($i = 0; $i <= 9; $i++)
                                        <div class="mb-4">
                                            <div class=" mw1 mb20">
                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                    <img src="" alt=""
                                                        class="avatar avatar-sm rounded-circle">
                                                    <div class="col mw1">
                                                        <div class="text-black   text-ellipsis ">
                                                            <a href=""
                                                                class="text-black text-decoration-none link-highlight  ">
                                                                Brad simmons
                                                            </a>
                                                        </div>
                                                        <div class="list-inline list-inline-dots text-muted  fs-5">
                                                            <div class="list-inline-item">
                                                                IDFGHJS66545
                                                            </div>
                                                            <div class="list-inline-item">
                                                                South
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto fs-5  text-muted">
                                                        30/09/2024
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="lh1625   mb-2">
                                                We need to change the router because it has some issue in that so I suggest
                                                to
                                                change that so that we can able to sort all the problem
                                            </div>
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <div>
                                                    <a href="#" class="text-decoration-none"> <span
                                                            class="badge badge-default "> <i
                                                                class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice
                                                            of
                                                            Router.pdf</span></a>
                                                </div>
                                                <div>
                                                    <a href="#" class="text-decoration-none"> <span
                                                            class="badge badge-default"> <i
                                                                class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice
                                                            of
                                                            Router.pdf</span></a>
                                                </div>

                                            </div>
                                        </div>
                                    @endfor


                                </div>
                                {{-- customer --}}
                                <div class="tab-pane " id="customerTab" role="tabpanel">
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
                                                    class="btn btn-primary send-btn  rounded-circle">
                                                    <i class="ti ti-send fs-5"></i>

                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    @for ($i = 0; $i <= 4; $i++)
                                        <div class="mb-4">
                                            <div class=" mw1 mb20">
                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                    <img src="" alt=""
                                                        class="avatar avatar-sm rounded-circle">
                                                    <div class="col mw1">
                                                        <div class="text-black   text-ellipsis ">
                                                            <a href=""
                                                                class="text-black text-decoration-none link-highlight  ">
                                                                Brad simmons
                                                            </a>
                                                        </div>
                                                        {{-- <div class="list-inline list-inline-dots text-muted  fs-5">
                                                            <div class="list-inline-item">
                                                                IDFGHJS66545
                                                            </div>
                                                            <div class="list-inline-item">
                                                                South
                                                            </div>
                                                        </div> --}}
                                                    </div>
                                                    <div class="col-auto fs-5  text-muted">
                                                        30/09/2024
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="lh1625   mb-2">
                                                We need to change the router because it has some issue in that so I suggest
                                                to
                                                change that so that we can able to sort all the problem
                                            </div>
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <div>
                                                    <a href="#" class="text-decoration-none"> <span
                                                            class="badge badge-default "> <i
                                                                class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice
                                                            of
                                                            Router.pdf</span></a>
                                                </div>
                                                <div>
                                                    <a href="#" class="text-decoration-none"> <span
                                                            class="badge badge-default"> <i
                                                                class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice
                                                            of
                                                            Router.pdf</span></a>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="mb30">
                                            <div class=" mw1 mb20">
                                                <div class="d-flex align-items-center gap-2 mb-2">
                                                    <img src="/images/admin/bsnl.png" alt=""
                                                        class="avatar avatar-sm rounded-circle">
                                                    <div class="col mw1">
                                                        <div class="text-black   text-ellipsis ">
                                                            <a href=""
                                                                class="text-black text-decoration-none link-highlight  ">
                                                                Enrique Botsford
                                                            </a>
                                                        </div>
                                                        <div class="list-inline list-inline-dots text-muted  fs-5">
                                                            <div class="list-inline-item">
                                                                IDFGHJS66545
                                                            </div>
                                                            <div class="list-inline-item">
                                                                South
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-auto fs-5  text-muted">
                                                        30/09/2024
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="lh1625   mb-3">
                                                We need to change the router because it has some issue in that so I suggest
                                                to
                                                change that so that we can able to sort all the problem
                                            </div>
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <div>
                                                    <span class="badge badge-default "> <i
                                                            class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice of
                                                        Router.pdf</span>
                                                </div>
                                                <div>
                                                    <span class="badge badge-default"> <i
                                                            class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice of
                                                        Router.pdf</span>
                                                </div>

                                            </div>
                                        </div>
                                    @endfor
                                </div>
                                {{-- activity --}}
                                <div class="tab-pane " id="activityTab" role="tabpanel">
                                    <ul class="steps steps-vertical">
                                        <li class="step-item">
                                            <div class="icon-wrapper avatar avatar-sm  rounded-circle">
                                                <i class="ti ti-clipboard-text step-icon fs-2 "></i>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 mb-4">

                                                <div class="col mw1">
                                                    <div class="text-black   text-ellipsis ">
                                                        Support request was created
                                                    </div>

                                                </div>
                                                <div class="col-auto fs-5  text-muted">
                                                    30/09/2024
                                                </div>
                                            </div>
                                        </li>
                                        <li class="step-item">
                                            <div class="icon-wrapper avatar avatar-sm  rounded-circle">
                                                <img src="/images/admin/bsnl.png" alt=""
                                                    class="avatar avatar-sm rounded-circle step-icon">
                                            </div>
                                            <div class="mb-4">
                                                <div class=" mw1 mb20">
                                                    <div class="d-flex align-items-center gap-2 mb-2">

                                                        <div class="col mw1">
                                                            <div class="text-black   text-ellipsis ">
                                                                <a href=""
                                                                    class="text-black text-decoration-none link-highlight  ">
                                                                    Enrique Botsford
                                                                </a>
                                                            </div>
                                                            <div class="list-inline list-inline-dots text-muted  fs-5">
                                                                <div class="list-inline-item">
                                                                    IDFGHJS66545
                                                                </div>
                                                                <div class="list-inline-item">
                                                                    South
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto fs-5  text-muted">
                                                            30/09/2024
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="lh1625   mb-2">
                                                    We need to change the router because it has some issue in that so I
                                                    suggest
                                                    to
                                                    change that so that we can able to sort all the problem
                                                </div>
                                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                                    <div>
                                                        <a href="#" class="text-decoration-none"> <span
                                                                class="badge badge-default "> <i
                                                                    class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice
                                                                of
                                                                Router.pdf</span></a>
                                                    </div>
                                                    <div>
                                                        <a href="#" class="text-decoration-none"> <span
                                                                class="badge badge-default"> <i
                                                                    class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice
                                                                of
                                                                Router.pdf</span></a>
                                                    </div>

                                                </div>
                                            </div>
                                        </li>
                                        <li class="step-item">
                                            <div class="icon-wrapper avatar avatar-sm  rounded-circle">
                                                <i class="ti ti-corner-right-down step-icon fs-2 "></i>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 mb-4">

                                                <div class="col mw1">
                                                    <div class="text-black   text-ellipsis ">
                                                        Support request came to us
                                                    </div>

                                                </div>
                                                <div class="col-auto fs-5  text-muted">
                                                    30/09/2024
                                                </div>
                                            </div>
                                        </li>
                                        <li class="step-item">
                                            <div class="icon-wrapper avatar avatar-sm  rounded-circle">
                                                <img src="/images/admin/bsnl.png" alt=""
                                                    class="avatar avatar-sm rounded-circle step-icon">
                                            </div>
                                            <div class="mb-4">
                                                <div class=" mw1 mb20">
                                                    <div class="d-flex align-items-center gap-2 mb-2">

                                                        <div class="col mw1">
                                                            <div class="text-black   text-ellipsis ">
                                                                <a href=""
                                                                    class="text-black text-decoration-none link-highlight  ">
                                                                    Enrique Botsford
                                                                </a>
                                                            </div>
                                                            <div class="list-inline list-inline-dots text-muted  fs-5">
                                                                <div class="list-inline-item">
                                                                    IDFGHJS66545
                                                                </div>
                                                                <div class="list-inline-item">
                                                                    South
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto fs-5  text-muted">
                                                            30/09/2024
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="lh1625   mb-2">
                                                    We need to change the router because it has some issue in that so I
                                                    suggest
                                                    to
                                                    change that so that we can able to sort all the problem
                                                </div>
                                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                                    <div>
                                                        <a href="#" class="text-decoration-none"> <span
                                                                class="badge badge-default "> <i
                                                                    class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice
                                                                of
                                                                Router.pdf</span></a>
                                                    </div>
                                                    <div>
                                                        <a href="#" class="text-decoration-none"> <span
                                                                class="badge badge-default"> <i
                                                                    class="ti ti-paperclip text-primary fs-5 me-1 "></i>Invoice
                                                                of
                                                                Router.pdf</span></a>
                                                    </div>

                                                </div>
                                            </div>
                                        </li>
                                        <li class="step-item active">
                                            <div class="icon-wrapper avatar avatar-sm  rounded-circle">
                                                <i class="ti ti-packages step-icon fs-2 "></i>
                                            </div>
                                            <div class="mb-4">
                                                <div class=" mw1 mb20">
                                                    <div class="d-flex align-items-center gap-2 mb-2">

                                                        <div class="col mw1">
                                                            <div class="text-black text-ellipsis mb20">
                                                                <a href=""
                                                                    class="text-black text-decoration-none link-highlight  ">
                                                                    RMA Products has delivered to Node 43
                                                                </a>
                                                            </div>
                                                            <div class="d-flex align-items-center gap-5 text-muted  fs-5">
                                                                <div class="list-inline-item">
                                                                    No of items
                                                                </div>
                                                                <div class="list-inline-item">
                                                                    03
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto fs-5  text-muted">
                                                            30/09/2024
                                                        </div>
                                                    </div>
                                                </div>
                                                <table class="table table-vcenter  table-striped border-0">
                                                    <tbody class="border-0  ">
                                                        @for ($i = 0; $i <= 4; $i++)
                                                            <tr>
                                                                <td>Al-2022-10-0157</td>
                                                                <td class="text-secondary">
                                                                    RAM
                                                                </td>
                                                                <td class="text-secondary">
                                                                    1:2
                                                                </td>

                                                            </tr>
                                                        @endfor
                                                    </tbody>
                                                </table>
                                            </div>
                                        </li>
                                    </ul>


                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-md-4 ">
                    <div class="card mb20">
                        <div class="card-body pb-0">
                            <div class="accordion " id="accordion-example">
                                <div class="accordion-item border-0 ">
                                    <h2 class="accordion-header mb-2 " id="heading-1">
                                        <button class="accordion-button fs-3 fw5 mb-3 p-0" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#basicDetail" aria-expanded="true">
                                            Basic Details </button>
                                    </h2>
                                    <div id="basicDetail" class="accordion-collapse collapse show border-top"
                                        data-bs-parent="#accordion-example" style="">
                                        <div class="accordion-body pt-3 p-0">
                                            <div class="row mb20 text-muted">
                                                <div class="col-6 ">
                                                    <i class="ti ti-briefcase"></i> <span>Project</span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="">624 Railroad Avenue</div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted ">
                                                <div class="col-6">
                                                    <i class="ti ti-user"></i> <span>Assigned With</span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="badge badge-default fs-5"><span>Lindsay Treutel</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted ">
                                                <div class="col-6 ">
                                                    <i class="ti ti-wave-saw-tool"></i> <span>Status</span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="badge badge-default bg-info-lt fs-5 fw5 text-primary border-0">
                                                        <span>In prgress</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted">
                                                <div class="col-6 ">
                                                    <i class="ti ti-activity"></i> <span>Priority </span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="text-danger"><i class="ti ti-chevrons-up fs-3"></i> High
                                                        Priority</div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted">
                                                <div class="col-6 ">
                                                    <i class="ti ti-map-pin"></i> <span>Node Location </span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="">Chennai, India</div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted">
                                                <div class="col-6">
                                                    <i class="ti ti-subtask"></i> <span>Node Number </span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="">Node 02</div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted ">
                                                <div class="col-6">
                                                    <i class="ti ti-plug"></i> <span>Power Line </span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="">L53</div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted ">
                                                <div class="col-6">
                                                    <i class="ti ti-user-circle"></i> <span>Client</span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="">BSNL</div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted">
                                                <div class="col-6">
                                                    <i class="ti ti-plug"></i> <span>Working Line </span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="">L23</div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted">
                                                <div class="col-6">
                                                    <i class="ti ti-calendar"></i> <span>Incident type </span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="">30/06/24</div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted">
                                                <div class="col-6">
                                                    <i class="ti ti-calendar"></i> <span>Incident date </span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="">30/06/24</div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted">
                                                <div class="col-6">
                                                    <i class="ti ti-calendar"></i> <span>Requested On </span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="">Infra</div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted">
                                                <div class="col-6">
                                                    <i class="ti ti-info-circle"></i> <span>Issue Severity </span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="">Yes</div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted ">
                                                <div class="col-6">
                                                    <i class="ti ti-settings"></i> <span>Support warranty </span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="">Yes</div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted">
                                                <div class="col-6">
                                                    <i class="ti ti-settings"></i> <span>Service affected </span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="">Active</div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted">
                                                <div class="col-6">
                                                    <i class="ti ti-box"></i> <span>RMA No </span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="">978-1-75479-324-0</div>
                                                </div>
                                            </div>
                                            <div class="row mb20 text-muted">
                                                <div class="col-6">
                                                    <i class="ti ti-box"></i> <span>RMA Allocation on </span>
                                                </div>
                                                <div class="col-6 ">
                                                    <div class="">31/06/24</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="card mb20">
                        <div class="card-body pb-0">
                            <div class="accordion " id="accordion-example-2">
                                <div class="accordion-item border-0 ">
                                    <h2 class="accordion-header mb-2 ">
                                        <button class="accordion-button fs-3 fw5 mb-3 p-0" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#shippingDetail"
                                            aria-expanded="true">
                                            Shipping details </button>
                                    </h2>
                                    <div id="shippingDetail" class="accordion-collapse border-top "
                                        data-bs-parent="#accordion-example-2" style="">
                                        <div class="accordion-body pt-4 p-0 ">
                                            <div class="mb20">
                                                <div class="row mb20 text-muted">
                                                    <div class="col-6">
                                                        Shipped on
                                                    </div>
                                                    <div class="col-6 ">
                                                        30/06/24

                                                    </div>
                                                </div>
                                                <div class="row mb20 text-muted">
                                                    <div class="col-6">
                                                        Courier Name
                                                    </div>
                                                    <div class="col-6 ">
                                                        Blue Dart
                                                    </div>
                                                </div>
                                                <div class="row mb20 text-muted">
                                                    <div class="col-6">
                                                        Tracking ID


                                                    </div>
                                                    <div class="col-6 ">
                                                        978-1-75479-324-0

                                                    </div>
                                                </div>
                                                <div class="row mb20 text-muted">
                                                    <div class="col-6">
                                                        Shipping to


                                                    </div>
                                                    <div class="col-6 ">
                                                        Node 43

                                                    </div>
                                                </div>
                                                <div class="row mb20 text-muted">
                                                    <div class="col-6">
                                                        No of items
                                                    </div>
                                                    <div class="col-6 ">
                                                        43
                                                    </div>
                                                </div>
                                                <div class="row mb20 text-muted">
                                                    <div class="col-6">
                                                        Status
                                                    </div>
                                                    <div class="col-6 ">
                                                        <div class="list-items"><span
                                                                class="badge badge-default text-success bg-success-lt fs-5 border-0">Received</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="attachment-item bg-muted-lt mb20">
                                                <div class="d-flex gap-2">
                                                    <img src="{{ asset('/images/admin/formats.png') }}" alt="" />
                                                    <div>
                                                        <div class=" fw5">Invoice of shipping</div>
                                                        <div class="">313 KB.</div>
                                                    </div>
                                                </div>
                                                <button class="btn btn-transparent btn-sm bg-transparent ">
                                                    <i class="ti ti-download text-muted fs-2"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="card mb20">
                        <div class="card-body pb-0">
                            <div class="accordion " id="accordion-example-3">
                                <div class="accordion-item border-0 ">
                                    <h2 class="accordion-header mb-2 ">
                                        <button class="accordion-button fs-3 fw5 mb-3 p-0" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#itemDetail" aria-expanded="true">
                                            Item Details (3) </button>
                                    </h2>
                                    <div id="itemDetail" class="accordion-collapse border-top "
                                        data-bs-parent="#accordion-example-3" style="">
                                        <div class="accordion-body py-4 p-0 ">
                                            <table class="table table-vcenter  table-striped border-0">
                                                <tbody class="border-0">
                                                    @for ($i = 0; $i <= 4; $i++)
                                                        <tr>
                                                            <td>Al-2022-10-0157</td>
                                                            <td class="text-secondary">
                                                                RAM
                                                            </td>
                                                            <td class="text-secondary">
                                                                1:2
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
                    </div>
                </div>

            </div>
        </div>
        {{-- modal section start --}}
        {{-- shipping details --}}
        <div class="modal modal-blur fade" id="shippingDetailModal" tabindex="-1" style="display: none;"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Update Shipping details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Tracking ID / Waybill No</label>
                                    <input type="text" name="tracking_id" class="form-control"
                                        placeholder="Enter Tracking ID / Waybill No">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label">Courier name</label>
                                    <input type="text" name="courier_name" class="form-control"
                                        placeholder="Enter Courier name">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div>
                                    <label class="form-label">Remarks</label>
                                    <textarea rows="3" name="remarks" class="form-control no-resize" rows="3" placeholder="Enter Remarks"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer text-end">
                        <a href="#" class="btn btn-link link-secondary me-2 text-decoration-none"
                            data-bs-dismiss="modal">
                            Cancel
                        </a>
                        <a href="#" class="btn btn-primary " type="button">

                            Update
                        </a>
                    </div>
                </div>
            </div>
        </div>
        {{-- RMA details --}}
        <div class="modal modal-blur fade" id="updateRMADetailModal" tabindex="-1" style="display: none;"
            aria-hidden="true">
            <div class="modal-dialog  modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Update RMA details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">RMA requested no</label>
                                    <input type="text" name="rma_req_no" class="form-control"
                                        placeholder="Enter RMA requested no">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="mb-3">
                                    <label class="form-label">Attachments</label>
                                    <input type="file" name="image" class="form-control"
                                        placeholder="Insert Attachments">
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div>
                                    <label class="form-label">Additional Info</label>
                                    <textarea rows="3" name="additional_info" class="form-control no-resize" rows="3"
                                        placeholder="Enter Additional Information"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer text-end">
                        <a href="#" class="btn btn-link link-secondary me-2 text-decoration-none"
                            data-bs-dismiss="modal">
                            Cancel
                        </a>
                        <a href="#" class="btn btn-primary " type="button">

                            Update
                        </a>
                    </div>
                </div>
            </div>
        </div>
        {{-- modal end --}}
    </div>
@endsection


@section('script')
    <script></script>
@endsection
