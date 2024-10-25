@extends('admin.layouts.app')

@section('template_title')
    Material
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

        .material-img {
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
        .attribute-list a:not(:last-child):after {
            content: ", ";
            margin-right: 2px;
        }
    </style>
@endsection

@section('breadcrumb')
    <div class="col">
        <div class="page-pretitle">
            Material management
        </div>
        <h2 class="page-title">
            All materials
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
                    <h3 class="card-title"> Material({{ $lists->total() }})</h3>
                    <div class="card-actions ">
                        <a href="" class="btn btn-sm btn-primary me-2" data-bs-toggle="modal"
                            data-bs-target="#bulkAttrModal">
                            <i class="ti ti-plus me-2"></i> Add bulk material details
                        </a>
                        <a href="" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#MaterialModal">
                            <i class="ti ti-plus ms-2"></i> Add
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
                                        <th>Image</th>
                                        <th>Type</th>
                                        <th>Attributes</th>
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
                                            <td><a class=" text-blue text-decoration-none "
                                                    href="{{ route('admin.material.edit', ['id' => $list->id]) }}">
                                                    {{ ucfirst($list->title) }}</a></td>

                                            <td class="">
                                                @if ($list->image)
                                                    <img src="{{ asset($list->image) }}" class=" material-img"
                                                        alt="Material Image">
                                                @endif

                                            </td>
                                            <td>{{ $list->type }}</td>
                                            <td>
                                                @if ($list->attributes_count)
                                                    <div class="attribute-list">
                                                        @foreach ($list->attributes->take(5) as $value)
                                                           <a href="#" class="text-dark text-decoration-none"> {{ $value['title'] }}</a>
                                                        @endforeach
                                                        @if ($list->attributes->count() > 5)
                                                       <a href="#" class="text-dark text-decoration-none"> <i class="ti ti-plus"></i> {{ $list->attributes_count - 5 }} more</a>
                                                        @endif
                                                    </div>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{!! getActiveStatusBadge($list->status) !!}</td>
                                            <td>{{ convertDate($list->updated_at) }}</td>
                                            <td>{{ convertDate($list->updated_at) }}</td>
                                            <td class="text-right w50">

                                                <div class="dropdown action-dropdown">
                                                    <button type="button" data-bs-toggle="dropdown"
                                                        class="btn btn-default dropdown-toggle border-0 shadow-none"><i
                                                            class="ti ti-dots-vertical"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a type="button" class="dropdown-item "
                                                            href="{{ route('admin.material.edit', ['id' => $list->id]) }}">
                                                            Edit
                                                        </a>
                                                        <button class="dropdown-item text-danger delete-btn" type="button"
                                                            data-bs-toggle="modal" data-bs-target="#confirmDelete"
                                                            data-id="{{ $list->id }}"
                                                            data-url="{{ route('admin.material.destroy', ['id' => $list->id]) }}">
                                                            Delete
                                                        </button>


                                                    </div>
                                                </div>

                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>
                            @endif


                        </table>
                        @if ($lists === null || count($lists) === 0)
                            <no-result title="No Material data are  available"
                                subtitle="Please add new Material data or try changing the filters."></no-result>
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
                                <input id="metalOptionInput"  name="options" autocomplete="off"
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
                                            <input type="file" class="form-control" name="attributes[0][image]" id="file">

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
    {{-- bulk add --}}
    <div class="modal modal-blur fade" id="bulkAttrModal" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form method="post" action="{{ route('bulk.data.update') }}" enctype="multipart/form-data">
                {{ csrf_field() }}

                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add bulk material details</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body ">

                        <div class="form-group mb-4">
                            <input type="file" class="form-control" name="excel_file" id="file">
                            <small class="noteColor">NOTE: Download excelsheet from below and upload it here after
                                inserting data
                            </small>
                        </div>
                        <a class="text-success text-decoration-underline fs-5" href="{{ route('download.excel.file') }}">
                            Download excelsheet from here
                        </a>

                    </div>
                    <div class="p-3 pt-0 text-end">
                        <button type="submit" class="btn btn-blue">Upload</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="confirmDelete" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <form id="MaterialForm" method="POST">
                {{ csrf_field() }}
                {{ method_field('DELETE') }}
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete this item?</p>
                    </div>
                    <div class="p-3 text-end pt-0">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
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
        $(document).ready(function() {
            let attributeIndex = 1;

            $('.delete-btn').on('click', function() {
                const id = $(this).data('id');
                const url = $(this).data('url');
                $('#MaterialForm').attr('action', url);
            });


            $('.add-attribute').on('click', function(e) {
                e.preventDefault();

                const newAttribute = `
            <div class="attribute-container row gy-3 mb-3">
                <div class="col-md-4">
                 <div class="form-group">
                    <input type="file" class="form-control" name="attributes[${attributeIndex}][image]" id="file">
                      
                            </div>
                            </div>
                <div class="col-md-4">
                    <input type="text"  name="attributes[${attributeIndex}][title]"
                        class="form-control" placeholder="Enter value (9K, 18K or 0.061 ct)" required>
                </div>
                <div class="col-md-3">
                    <input type="number" step="0.1" name="attributes[${attributeIndex}][price]"
                        autocomplete="off" class="form-control" placeholder="Enter metal price here" required>
                </div>
                <div class="col-1">
                    <a class="btn border-0 p-0 float-end remove-btn pt-2">
                        <i class="ti ti-trash fs-2 text-danger delete-btn"></i>
                    </a>
                </div>
            </div>
        `;

                $('#attributes-wrapper').append(newAttribute);
                attributeIndex++;
            });

            $('#attributes-wrapper').on('click', '.remove-btn', function(e) {
                e.preventDefault();
                $(this).closest('.attribute-container').remove();
            });
            // excel file upload
            $('#fileUploadInput').on('change', function() {
                const file = this.files[0];
                const filePreview = $('#filePreview');
                filePreview.empty();

                if (file) {
                    const fileDiv = $('<div class="file-preview-item"></div>');
                    fileDiv.text(file.name);

                    filePreview.append(fileDiv);
                }
            });
            if($('#metalOptionInput')){
                new TomSelect("#metalOptionInput",{
                    plugins: ['remove_button'],
                    create: true
                });
            }
        });
    </script>
@endsection
