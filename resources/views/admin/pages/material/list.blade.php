@extends('admin.layouts.app')

@section('template_title')
    Material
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

        .material-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
    </style>
@endsection

@section('breadcrumb')
@endsection

@section('content')
    <div class="page page-center full-height-page">
        <div class="container-xl ">
            <div class="card">
                <div class="card-header border-bottom-0">
                    <h3 class="card-title"> Material({{ $lists->total() }})</h3>
                    <div class="card-actions">
                        <a href="" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#MaterialModal">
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
                                        <th>Image</th>
                                        <th>Status</th>
                                        <th>Unit</th>
                                        <th>Unit Price</th>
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
                                                    href="{{ route('edit.materials', ['id' => $list->id]) }}">
                                                    {{ ucfirst($list->name) }}</a></td>
                                            <td class=""> <img src="{{ asset($list->image) }}" class=" material-img"
                                                    alt="Material Image">
                                            </td>
                                            {{-- <td> {{ getActiveStatusBadge($list->status) }}</td> --}}
                                            <td>
                                                @if ($list->status == true)
                                                    <i class="ti ti-circle-check-filled text-success"></i>
                                                @else
                                                    <i class="ti ti-circle-x-filled text-danger"></i>
                                                @endif
                                            </td>
                                            <td> {{ $list->unit }}</td>
                                            <td> {{ $list->unit_price }}</td>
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
                                                            href="{{ route('edit.materials', ['id' => $list->id]) }}">
                                                            Edit
                                                        </a>
                                                        <button class="dropdown-item text-danger delete-btn" type="button"
                                                            data-bs-toggle="modal" data-bs-target="#confirmDelete"
                                                            data-id="{{ $list->id }}"
                                                            data-url="{{ route('delete.materials', ['id' => $list->id]) }}">
                                                            Delete
                                                        </button>


                                                    </div>
                                                </div>

                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>
                            @endif
                            @if ($lists === null || count($lists) === 0)
                                <no-result title="No Material data are  available"
                                    subtitle="Please add new Material data or try changing the filters."></no-result>
                            @endif
                            <nav aria-label="Page navigation" class="center-pagination my-5">
                                {{ $lists->appends(request()->except('page'))->links() }}
                            </nav>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    {{-- pop up --}}
    <div class="modal modal-blur fade" id="MaterialModal" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form method="post" action="{{ route('store.materials') }}" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Add new Material data</h4>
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
                                <label class="form-label">Unit <em class="text-danger">*</em></label>
                                <select name="unit" id="" class="form-control ">
                                    <option value="">Select</option>
                                    @foreach (config('setting.data.unit') as $unitValue => $unitLabel)
                                        <option value="{{ $unitValue }}">{{ $unitLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label"> Images</label>
                                    <input type="file" class="form-control" name="image" id="file">
                                    <small class="noteColor">NOTE: Image size should not be greater than
                                        <b>5MB</b>.</small>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <label class="form-label">Unit price <em class="text-danger">*</em></label>
                                <input type="number" step="0.1" name="unit_price" autocomplete="off"
                                    class="form-control " placeholder="Enter Unit price here" required>
                            </div>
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
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-blue">Create</button>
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
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @section('additional_scripts')
        <script>
            $(document).ready(function() {
                $('.delete-btn').on('click', function() {
                    const id = $(this).data('id');
                    const url = $(this).data('url');
                    $('#MaterialForm').attr('action', url);
                });
            });
        </script>
    @endsection
