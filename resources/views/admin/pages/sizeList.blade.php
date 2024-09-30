@extends('admin.layouts.app')

@section('template_title')
    Size chart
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
    </style>
@endsection

@section('breadcrumb')
@endsection

@section('content')
    <div class="page page-center full-height-page">
        <div class="container-xl ">
            <div class="card">
                <div class="card-header border-bottom-0">
                    <h3 class="card-title"> Size charts({{ $lists->total() }})</h3>
                    <div class="card-actions">
                        <a href="" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#sizeChart">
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
                                                    href="{{ route('edit.size.chart', ['id' => $list->id]) }}">
                                                    {{ ucfirst($list->name) }}</a></td>

                                            <td>{{ $list->updated_at }}</td>
                                            <td>{{ $list->updated_at }}</td>
                                            <td class="text-right w50">

                                                <div class="dropdown action-dropdown">
                                                    <button type="button" data-bs-toggle="dropdown"
                                                        class="btn btn-default dropdown-toggle border-0 shadow-none"><i
                                                            class="ti ti-dots-vertical"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a type="button" class="dropdown-item "
                                                            href="{{ route('edit.size.chart', ['id' => $list->id]) }}">
                                                            Edit
                                                        </a>
                                                        <form method="POST"
                                                            action="{{ route('delete.size.chart', ['id' => $list->id]) }}"
                                                            id="deleteForm-{{ $list->id }}">
                                                            {{ csrf_field() }}
                                                            <input name="_method" type="hidden" value="DELETE">
                                                            <button class="dropdown-item text-danger" type="button"
                                                                data-bs-toggle="modal" data-bs-target="#confirmDelete"
                                                                data-title="Confirm delete"
                                                                data-message="{{ $list->name }} will be deleted permanently from the system if not used anywhere."
                                                                data-id="{{ $list->id }}">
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
                            @if ($lists === null || count($lists) === 0)
                                <no-result title="No chart data are  available"
                                    subtitle="Please add new chart or try changing the filters."></no-result>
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
    <div class="modal modal-blur fade" id="sizeChart" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form method="post" action="{{ route('store.size.chart') }}" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Create new Chart</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
    
                    <div class="modal-body chart-card">
                        <div class="mb-3">
                            <label class="form-label">Name <em class="text-danger">*</em></label>
                            <input type="text" name="name" autocomplete="off" class="form-control" placeholder="Enter Name here" required>
                        </div>
                        <div id="chartContainer">
                            <input type="hidden" name="size" class="form-control">
                            <div class="row mb-3 chart-container">
                                <div class="col">
                                    <label class="form-label">Internal diameter <em class="text-danger">*</em></label>
                                    <input type="number" step="0.1" autocomplete="off" name="size[0][internal_dia]" class="form-control" placeholder="Enter Internal diameter values" required>
                                </div>
                                <div class="col">
                                    <label class="form-label">Circumference <em class="text-danger">*</em></label>
                                    <input type="number" step="0.1" autocomplete="off" name="size[0][circumference]" class="form-control" placeholder="Enter Circumference values" required>
                                </div>
                                <div class="col-auto text-end pt-5">
                                    <button type="button" class="btn remove-row border-0 shadow-none">
                                        <i class="ti ti-trash text-danger"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-link ps-0 border-0 text-decoration-none" id="addMore">
                            <i class="ti ti-plus me-1"></i>Add
                        </button>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-blue">Create</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Delete  Modal -->
    <div class="modal fade" id="confirmDelete" tabindex="-1" aria-labelledby="confirmDeleteLabel" tabindex="-1"
        aria-hidden="true" style="display: none;">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('delete.size.chart', ['id' => $list->id]) }}">
                {{ csrf_field() }}
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmDeleteLabel">Confirm delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p id="modalMessage">Are you sure you want to delete this item?</p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    @section('additional_scripts')
        <script>
           $(document).ready(function() {
    let containerCount = 1;

    $('#addMore').on('click', function() {
        if (containerCount < 15) {
            const newIndex = containerCount;
            containerCount++;
            const newChartContainer = `
                <div class="row mb-3 chart-container">
                    <div class="col">
                        <label class="form-label">Internal diameter <em class="text-danger">*</em></label>
                        <input type="number" autocomplete="off" step="0.1" name="size[${newIndex}][internal_dia]" class="form-control" placeholder="Enter Internal diameter values" required>
                    </div>
                    <div class="col">
                        <label class="form-label">Circumference <em class="text-danger">*</em></label>
                        <input type="number" autocomplete="off" step="0.1" name="size[${newIndex}][circumference]" class="form-control" placeholder="Enter Circumference values" required>
                    </div>
                    <div class="col-auto text-center pt-1">
                        <button type="button" class="btn remove-row border-0 shadow-none">
                            <i class="ti ti-trash text-danger"></i>
                        </button>
                    </div>
                </div>
            `;
            $('#chartContainer').append(newChartContainer);
        } else {
            toastr.error('Maximum of 15 containers can be added.');
        }
    });

    $('#chartContainer').on('click', '.remove-row', function() {
        $(this).closest('.chart-container').remove();
        containerCount--;
        updateIndices(); 
    });

    function updateIndices() {
        $('#chartContainer .chart-container').each(function(index) {
            $(this).find('input[name^="size"]').each(function() {
                const name = $(this).attr('name');
                const newName = name.replace(/\[\d+\]/, `[${index}]`); 
                $(this).attr('name', newName);
            });
        });
    }
});

        </script>
    @endsection
