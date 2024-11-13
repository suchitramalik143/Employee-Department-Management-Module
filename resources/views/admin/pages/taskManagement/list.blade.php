@extends('admin.layouts.app')

@section('template_title')
    Task Management System
@endsection

@section('head')
@endsection
@section('style')
    <link rel="stylesheet" href="{{ asset('plugins/tomSelect/tomSelect.css') }}">
    <link href="path/to/select2.min.css" rel="stylesheet" />
    <style>
        .table-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #f6f8fb;
            color: #6c7a91;
            border-radius: 4px;
        }

        .badge {
            background-color: #d8dadd;
            font-size: 10px;
        }

        .offcanvas.offcanvas-end {
            width: 100%;
            max-width: 650px;
        }

        #taskName {
            width: 100%;
            padding: 10px;
            border: none;
            font-size: 24px;
            box-shadow: none;
        }

        .task-form-select {
            border: none;
            background-color: #ffffff;
            padding: 14px;
            font-size: 12px;
            border-radius: 4px;
            box-shadow: none;
        }

        .custom-select-wrapper select {
            appearance: none;
            padding: 8px;
            border-radius: 4px;
        }

        .custom-select-wrapper select option[data-badge="low"] {
            background-color: #d0e8ff;
            color: #0056b3;
        }

        .custom-select-wrapper select option[data-badge="medium"] {
            background-color: #ffc107;
            color: #856404;
        }

        .custom-select-wrapper select option[data-badge="high"] {
            background-color: #f8d7da;
            color: #721c24;
        }

        .form-select {
            background-image: none !important;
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

                <div class="card-header border-bottom ">

                    <h3 class="card-title"> </h3>
                    <div class="card-actions card-actions d-flex gap-1">
                        <div class="input-icon">
                            <input type="text" value="" name="keyword" autocomplete="off" class="form-control mb-0"
                                placeholder="Search by title">
                            <button type="submit" class="input-icon-addon btn btn-transparent d-action">
                                <i class="ti ti-search"></i>
                            </button>
                        </div>
                        <button class="btn "> <i class="ti ti-filter me-1"></i> Filter</button>

                        <button class="btn  btn-dark" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#newTaskModal" aria-controls="offcanvasRight"> <i class="ti ti-plus me-2"></i>
                            New task</button>

                    </div>
                </div>
                <div class="card-body">
                    <div class="py-3">
                        <div class="table-card-header ps-2 pe-4 py-2">
                            <div class=""> <i class="ti ti-chevron-down me-1"></i> <span>To do</span> <span
                                    class="badge badge-default text-blue ms-2 ">3</span></div>
                            <div class=""><i class="ti ti-plus"></i></div>
                        </div>
                    </div>
                    <div class="table-responsive ">
                        <table class="table   ">
                            <thead>
                                <tr>
                                    <th class="checkbox-cell">
                                        <input type="checkbox" data-act="select-input" data-select-name="id[]"
                                            class="select-all-checkbox check-input form-check-input">
                                    </th>
                                    <th>
                                        <div class="align-items-center d-flex">
                                            <i class="ti ti-target-arrow me-2 fs-3"></i><span> Task Name</span>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="align-items-center d-flex">
                                            <i class="ti ti-text-caption me-2 fs-3"></i><span> Description</span>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="align-items-center d-flex">
                                            <i class="ti ti-text-calendar me-2 fs-3"></i><span> Estimation</span>
                                        </div>

                                    </th>
                                    <th>
                                        <div class="align-items-center d-flex">
                                            <i class="ti ti-devices me-2 fs-3"></i><span> Type</span>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="align-items-center d-flex">
                                            <i class="ti ti-users me-2 fs-3"></i><span> People</span>
                                        </div>
                                    </th>
                                    <th>
                                        <div class="align-items-center d-flex">
                                            <i class="ti ti-select me-2 fs-3"></i><span> Priority</span>
                                        </div>
                                    </th>
                                    <th class="text-end"><i class="ti ti-plus fs-4"></i></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="checkbox-cell">
                                        <input type="checkbox" name="id[]"
                                            class="td-checkbox check-input form-check-input">
                                    </td>
                                    <td>fgfgh</td>
                                    <td>gfgf</td>
                                    <td>fg</td>
                                    <td>gf</td>
                                    <td>g</td>
                                    <td>gh</td>
                                    <td class="text-end">...</td>
                                </tr>
                                <tr>
                                    <td class="checkbox-cell">
                                        <input type="checkbox" name="id[]"
                                            class="td-checkbox check-input form-check-input">
                                    </td>
                                    <td>fgfgh</td>
                                    <td>gfgf</td>
                                    <td>fg</td>
                                    <td>gf</td>
                                    <td>g</td>
                                    <td>gh</td>
                                    <td class="text-end">...</td>
                                </tr>

                            </tbody>


                        </table>

                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@section('popup')
    <div class="offcanvas offcanvas-end" tabindex="-1" id="newTaskModal" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header">
            <h2 class="mb-0">New task</h2>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <form>
                <div class="mb-3">
                    <label for="taskName" class="form-label">Task name</label>
                    <input type="text" class="form-control bg-white" placeholder="Enter task name" id="taskName"
                        name="task">
                </div>
                <div class="mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <span> Priority:</span>
                        <div class="custom-select-wrapper">
                            <select class="form-select ms-2 task-form-select" id="priority" name="priority">
                                <option value="low" data-badge="low"></option>
                                <option value="medium" data-badge="medium">Medium</option>
                                <option value="high" data-badge="high">High</option>
                            </select>
                        </div>
                    </div>
                </div>
        </div>
    </div>
@endsection

@section('additional_scripts')
    <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>
    <script src="{{ asset('plugins/tomSelect/tomSelect.js') }}"></script>
    <script src="path/to/select2.min.js"></script>
@endsection
