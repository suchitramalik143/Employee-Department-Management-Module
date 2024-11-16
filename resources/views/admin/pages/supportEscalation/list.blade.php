@extends('admin.layouts.app')

@section('template_title')
    Support Escalation rule
@endsection

@section('head')
@endsection
@section('style')
    <link rel="stylesheet" href="{{ asset('plugins/tomSelect/tomSelect.css') }}">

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

        .Support Escalation-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }

        .attributes-body {
            max-height: 285px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .form-item-row {
            margin-bottom: 20px;
            max-width: 850px;
        }

        .upload-icon {
            font-size: 50px;
        }

        .file-upload-holder {
            display: flex;
            justify-content: center;
            align-items: center;
            border: 1px dotted var(--tblr-success);
            flex-direction: column;
            padding: 20px 13px;
            border-radius: 10px;
        }


        .value-list a:not(:last-child):after {
            content: ", ";
            margin-right: 2px;
        }
    </style>
@endsection

@section('breadcrumb')
    <div class="col">
        <div class="page-pretitle">
            Support Escalation management rule
        </div>
        <h2 class="page-title">
            All Support Escalations rule
        </h2>

    </div>
@endsection

@section('breadcrumb-action')
@endsection

@section('content')
    <div class="page page-center full-height-page">
        <div class="container-xl ">
            <div class="card">
                <div class="card-header border-bottom-0">
                    <h3 class="card-title"> Support Escalation rule({{ $lists->total() }})</h3>
                    <div class="card-actions ">

                        <a href="" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#SupportEscalationModal">
                            <i class="ti ti-plus ms-2"></i> Add Support Escalation rule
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
                                        <th>To address</th>
                                        <th>Cc address</th>
                                        <th>unit</th>
                                        <th>value</th>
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
                                            <td><a class=" text-blue text-decoration-none " data-bs-toggle="modal"
                                                    data-bs-target="#ajaxModal" data-title=" Edit Support Escalation rule"
                                                    data-method="get" href="#"
                                                    data-url="{{ route('admin.support-rule.edit', ['id' => $list->id]) }}">
                                                    {{ ucfirst($list->to_address) }}</a>
                                            </td>

                                            <td>
                                                @if ($list->values_count)
                                                    <div class="value-list">
                                                        @foreach ($list->values as $value)
                                                            <a href="" class="text-decoration-none text-dark">
                                                                {{ $value['cc_address'] }}</a>
                                                        @endforeach

                                                    </div>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ $list->unit }}</td>

                                            <td>{{ $list->value }}</td>
                                            <td>{{ convertDate($list->updated_at) }}</td>
                                            <td>{{ convertDate($list->updated_at) }}</td>
                                            <td class="text-right w50">

                                                <div class="dropdown action-dropdown">
                                                    <button type="button" data-bs-toggle="dropdown"
                                                        class="btn btn-default dropdown-toggle border-0 shadow-none"><i
                                                            class="ti ti-dots-vertical"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <button type="button" class="dropdown-item " data-bs-toggle="modal"
                                                            data-bs-target="#ajaxModal"
                                                            data-title=" Edit Support Escalation rule" data-method="get"
                                                            data-url="{{ route('admin.support-rule.edit', ['id' => $list->id]) }}">
                                                            Edit
                                                        </button>
                                                        <form method="POST"
                                                            action="{{ route('admin.support-rule.destroy', ['id' => $list->id]) }}">
                                                            {{ csrf_field() }}
                                                            <input name="_method" type="hidden" value="DELETE">
                                                            <button class=" dropdown-item  text-danger" type="button"
                                                                data-bs-toggle="modal" data-bs-target="#confirmDelete"
                                                                data-title="Confirm delete"
                                                                data-message="{{ ucfirst($list->to_address) }} will be deleted permanently from the system if not used anywhere.">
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
                            <no-result title="Support Escalation Rule data are not available"
                                subtitle="Please add new Support Escalation rule data or try changing the filters."></no-result>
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
    <div class="modal modal-blur fade" id="SupportEscalationModal" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form method="post" action="{{ route('admin.support-rule.store') }}" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add new Support Escalation rule</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body ">
                        <div class="row gy-3 mb-3">
                            <div class="col-12">
                                <label class="form-label">To address <em class="text-danger">*</em></label>
                                <input type="text" name="to_address" autocomplete="off" class="form-control"
                                    placeholder="Enter to address" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Cc address(optional)</label>
                                <input type="text" id="ccAddressInput" name="cc_address" autocomplete="off"
                                    class="">
                            </div>
                            <div class="col-12">
                                <div class="input-group">
                                    <input type="number" name="value" autocomplete="off" class="form-control"
                                        placeholder="Enter value here" min="1" max="999"
                                        oninput="if(this.value.length > 3) this.value = this.value.slice(0, 3);" required>

                                    <select name="unit" id="" class="input-group-text " required>
                                        <option value="hours">Hours</option>
                                        <option value="minutes">Minutes</option>
                                        <option value="days">Days</option>

                                    </select>
                                </div>
                            </div>
                            {{-- <div class="col-md-6">
                                <label class="form-label">Unit<em class="text-danger">*</em></label>
                                <select name="unit" id="" class="form-control " required>
                                    <option value="">Select</option>
                                    <option value="hours">Hours</option>
                                    <option value="minutes">Minutes</option>
                                    <option value="days">Days</option>

                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Value<em class="text-danger">*</em></label>
                                <input type="number" name="value" autocomplete="off" class="form-control"
                                    placeholder="Enter value here" maxlength="3" min="1" required>
                            </div> --}}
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

    <script>
        new TomSelect("#ccAddressInput", {
            plugins: ['remove_button'],
            placeholder: "Add values separated by comma , ",
            persist: false,
            createOnBlur: true,
            create: true
        });
    </script>
@endsection
