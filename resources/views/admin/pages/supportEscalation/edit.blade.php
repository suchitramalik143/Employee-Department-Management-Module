
@extends('admin.layouts.app')

@section('template_title')
    Edit Materials
@endsection

@section('head')
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('plugins/tomSelect/tomSelect.css') }}">

    <style>
        .toast-message {
            color: red;
        }

        .material-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
    </style>
@endsection

@section('breadcrumb')
    <h3 class="card-title"> Edit Support Escalation Rule</h3>
@endsection

@section('content')
    <div class="page page-center full-height-page">
        <div class="container-xl">
            <form method="post" action="{{ route('admin.support-role.update', ['id' => $detail->id]) }}"
                enctype="multipart/form-data">
                {{ csrf_field() }}
                <input type="hidden" name="_method" value="put" />

                <div class="card border">
                    <div class="card-body">
                        <div class="row gy-3 mb-3">
                            <div class="col-12">
                                <label class="form-label">To address <em class="text-danger">*</em></label>
                                <input type="text" name="to_address" value="{{ $detail->to_address }}" autocomplete="off" class="form-control"
                                    placeholder="Enter to address" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Cc address(optional)</label>
                                <input type="text" name="cc_address" id="metalOptionInput"
                                value="{{$detail->values? join(',',$detail->values->pluck('cc_address')->toArray()):"-" }}"
                                class="edit-option-value" autocomplete="off" placeholder="Enter values (comma-separated)">

                            </div>
                            <div class="col-12">
                                <div class="input-group">
                                    <input type="number" name="value" value="{{ $detail->value }}" autocomplete="off" class="form-control"
                                    placeholder="Enter value here" min="1" max="999" oninput="if(this.value.length > 3) this.value = this.value.slice(0, 3);" required>


                                    <select name="unit" id="" class="input-group-text" required>
                                        <option value="hours" {{ $detail->unit == 'hours' ? 'selected' : '' }}>Hours</option>
                                        <option value="minutes" {{ $detail->unit == 'minutes' ? 'selected' : '' }}>Minutes</option>
                                        <option value="days" {{ $detail->unit == 'days' ? 'selected' : '' }}>Days</option>
                                    </select>

                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="p-3 pt-0">
                        <button type="submit" class="btn btn-blue float-end">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('additional_scripts')
<link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>

    <script>
        $(document).ready(function() {


            if ($('#metalOptionInput')) {
                new TomSelect("#metalOptionInput", {
                    plugins: ['remove_button'],
                    create: true
                });
            }

        });
    </script>
@endsection
