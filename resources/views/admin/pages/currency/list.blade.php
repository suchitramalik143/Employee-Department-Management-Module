@extends('admin.layouts.app')

@section('template_title')
    Currency
@endsection

@section('head')
@endsection
@section('style')
    <style>
        .chart-card {
            max-height: 400px;
            overflow-y: auto;
        }

        .toast-message {
            color: red;
        }

        .text-transform-uppercase {
            text-transform: uppercase;
        }

        .modal-header {
            padding: 0 3.5rem 0 1rem !important;
        }

        .modal-body {
            padding: 1rem !important;
        }
    </style>
@endsection

@section('breadcrumb')
    <div class="col">
        <div class="page-pretitle">
            Currency management
        </div>
        <h2 class="page-title">
            All currencies
        </h2>

    </div>
@endsection

@section('breadcrumb-action')
    <div class="">

    </div>
@endsection

@section('content')
    <div class="page page-center full-height-page">
        <div class="container-xl ">
            <div class="card">
                <div class="card-header border-bottom-0">
                    <h3 class="card-title"> Currency({{ $lists->total() }})</h3>
                    <div class="card-actions">
                        <a href="" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#currencyModal">
                            <i class="ti ti-plus me-2"></i> Add
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive ">
                        <table class="table table-vcenter card-table table-striped">
                            @if ($lists && count($lists))
                                <thead>
                                    <tr>
                                        <th class="checkbox-cell">
                                            <input type="checkbox" data-act="select-input" data-select-name="id[]"
                                                class="select-all-checkbox check-input form-check-input">
                                        </th>
                                        <th>Name</th>
                                        <th>Code</th>
                                        <th>Symbol</th>
                                        <th>Conversion rate</th>
                                        <th>Status</th>
                                        <th>Created On</th>
                                        <th>Updated On</th>
                                        <th class="w50">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($lists as $list)
                                        <tr>
                                            <td class="checkbox-cell">
                                                <input type="checkbox" name="id[]"
                                                    class="td-checkbox check-input form-check-input"
                                                    value="{{ $list->id }}">
                                            </td>
                                            <td><a class=" text-blue text-decoration-none " href="#"
                                                    data-bs-toggle="modal" data-bs-target="#ajaxModal"
                                                    data-title="Edit Currency" data-method="get"
                                                    data-url="{{ route('currency.edit', ['id' => $list->id]) }}">
                                                    {{ ucfirst($list->name) }}</a></td>
                                            <td class=""> {{ $list->code }}</td>
                                            <td> {{ $list->symbol }}</td>
                                            <td> {{ $list->conversion_rate }}</td>
                                            {{-- <td> {{ getActiveStatusBadge($list->status) }}</td> --}}
                                            <td>
                                                @if ($list->status == true)
                                                    <i class="ti ti-circle-check-filled text-success"></i>
                                                @else
                                                    <i class="ti ti-circle-x-filled text-danger"></i>
                                                @endif
                                            </td>
                                            <td>{{ convertDate($list->updated_at) }}</td>
                                            <td>{{ convertDate($list->updated_at) }}</td>
                                            <td class="text-right w50">

                                                <div class="dropdown action-dropdown">
                                                    <button type="button" data-bs-toggle="dropdown"
                                                        class="btn btn-default dropdown-toggle border-0 shadow-none"><i
                                                            class="ti ti-dots-vertical"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a type="button" class="dropdown-item " href="#"
                                                            data-bs-toggle="modal" data-bs-target="#ajaxModal"
                                                            data-title="Edit Currency" data-method="get"
                                                            data-url="{{ route('currency.edit', ['id' => $list->id]) }}">
                                                            Edit
                                                        </a>
                                                        <form method="POST"
                                                        action="{{ route('currency.destroy', ['id' => $list->id]) }}">
                                                        {{ csrf_field() }}
                                                        <input name="_method" type="hidden" value="DELETE">
                                                        <button class="dropdown-item text-danger" type="button"
                                                            data-bs-toggle="modal" data-bs-target="#confirmDelete"
                                                            data-title="Confirm delete"
                                                            data-message="{{ ucfirst($list->name) }} will be deleted permanently from the system if not used anywhere.">
                                                            Delete
                                                        </button>
                                                    </form>
                                                    </div>
                                                </div>

                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>
                            @endif


                        </table>
                        @if ($lists === null || count($lists) === 0)
                            <no-result title="No Currency data are  available"
                                subtitle="Please add new Currency data or try changing the filters."></no-result>
                        @endif
                        <nav aria-label="Page navigation" class="center-pagination my-5">
                            {{ $lists->appends(request()->except('page'))->links() }}
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('popup')
    {{-- pop up --}}
    <div class="modal modal-blur fade" id="currencyModal" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form method="post" action="{{ route('currency.store') }}" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add new currency data</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body ">
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <label class="form-label">Name <em class="text-danger">*</em></label>
                                <input type="text" name="name" autocomplete="off" class="form-control"
                                    placeholder="Enter Name here" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Code <em class="text-danger">*</em></label>
                                <input type="text" name="code" autocomplete="off" class="form-control"
                                    placeholder="Enter Code here" required minlength="1" maxlength="3"
                                    oninput="this.value = this.value.toUpperCase()">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Symbol <em class="text-danger">*</em></label>
                                <input type="text" name="symbol" autocomplete="off" class="form-control "
                                    placeholder="Enter symbol here" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Conversion rate <em class="text-danger">*</em></label>
                                <input type="number" step="0.1" name="conversion_rate" autocomplete="off"
                                    class="form-control" placeholder="Enter Conversion rate here" required>
                            </div>
                            <div class="col-md-6">
                                <div class=" d-flex align-items-center">
                                    <div class="form-label checkbox-label mb-0">Status</div>
                                    <span class="">
                                        <label class="form-check form-check-single form-switch">
                                            <input class="form-check-input" type="checkbox" checked name="status">
                                        </label>
                                    </span>
                                </div>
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
    <script>
        $(document).ready(function() {
           
        });
    </script>
@endsection
