@extends('admin.layouts.app')

@section('template_title')
    Edit Size chart
@endsection

@section('head')
@endsection

@section('style')
    <style>
        .toast-message {
            color: red;
        }
    </style>
@endsection

@section('breadcrumb')
@endsection

@section('content')
    <div class="page page-center full-height-page">
        <div class="container-xl">
            <div class="card">
                <div class="card-header border-bottom-0">
                    <h3 class="card-title"> Edit Size charts</h3>
                    <div class="card-actions">
                       
                    </div>
                </div>

                <div class="card-body">
                    <form method="post" action="{{ route('update.size.chart', ['id' => $lists->id]) }}" enctype="multipart/form-data">
                        {{ csrf_field() }}
                        <div class="modal-body chart-card">
                            <div class="mb-3">
                                <label class="form-label">Name <em class="text-danger">*</em></label>
                                <input type="text" value="{{ $lists->name }}" name="name" autocomplete="off"
                                       class="form-control" placeholder="Enter Name here" required>
                            </div>
                            <div id="chartContainer">
                                @foreach ($lists->details as $detail)
                                
                                    <div class="row mb-3 chart-container existing-container" data-index="{{ $loop->index }}" data-id="{{ $detail->id }}">
                                        <div class="col">
                                            <label class="form-label">Internal diameter <em class="text-danger">*</em></label>
                                            <input type="number" value="{{ $detail->internal_dia }}" step="0.1"
                                                   name="internal_dia[]" class="form-control" required>
                                            <input type="hidden" name="details_ids[]" value="{{ $detail->id }}">
                                        </div>
                                        <div class="col">
                                            <label class="form-label">Circumference <em class="text-danger">*</em></label>
                                            <input type="number" value="{{ $detail->circumference }}" step="0.1"
                                                   name="circumference[]" class="form-control" required>
                                        </div>
                                        <div class="col-auto text-end pt-5">
                                            <button type="button" class="btn remove-existing-row border-0 shadow-none" value="{{ $detail->id }}">
                                                <i class="ti ti-trash text-danger"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" class="btn btn-link ps-0 border-0 text-decoration-none"
                                    id="addMore">
                                <i class="ti ti-plus me-1"></i>Add
                            </button>
                        </div>
                        <input type="hidden" name="remove_ids" id="remove_ids">
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-blue">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
@endsection

@section('additional_scripts')
    <script>
        $(document).ready(function () {
            let containerCount = {{ count($lists->details) }};
            let removeIds = [];

            $('#addMore').on('click', function () {
                if (containerCount < 15) {
                    containerCount++;
                    const newChartContainer = `
                      <div class="row mb-3 chart-container">
                        <div class="col">
                            <input type="number" autocomplete="off" step="0.1" name="internal_dia[]" class="form-control"
                                placeholder="Enter Internal diameter values" required>
                        </div>
                        <div class="col">
                            <input type="number" autocomplete="off" step="0.1" name="circumference[]" class="form-control"
                                placeholder="Enter Circumference values" required>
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

            $('#chartContainer').on('click', '.remove-row', function () {
                $(this).closest('.chart-container').remove();
                containerCount--;
            });

            $('#chartContainer').on('click', '.remove-existing-row', function () {
                const rowId = $(this).val();
                if (rowId) {
                    removeIds.push(rowId);
                    $('#remove_ids').val(removeIds.join(','));
                }
                $(this).closest('.chart-container').remove();
                containerCount--;
            });
        });
    </script>
@endsection
