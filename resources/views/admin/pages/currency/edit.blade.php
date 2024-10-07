@extends('admin.layouts.app')

@section('template_title')
    Edit Currency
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
<h3 class="card-title"> Edit currency</h3>
@endsection

@section('content')
    <div class="page page-center full-height-page">
        <div class="container-xl">
            <form method="post" action="{{ route('currency.update', ['id' => $detail->id]) }}" enctype="multipart/form-data">
                {{ csrf_field() }}
                <input type="hidden" name="_method" value="put"/>

                <div class="card border">
                    <div class="card-body">
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <label class="form-label">Name <em class="text-danger">*</em></label>
                                <input type="text" name="name" value="{{ $detail->name }}" autocomplete="off"
                                    class="form-control" placeholder="Enter Name here" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Code <em class="text-danger">*</em></label>
                                <input type="text" name="code" value="{{ $detail->code }}" minlength="1" maxlength="3" autocomplete="off"
                                    class="form-control" placeholder="Enter Code here" required
                                    oninput="this.value = this.value.toUpperCase()">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Symbol <em class="text-danger">*</em></label>
                                <input type="text" name="symbol" value="{{ $detail->symbol }}" autocomplete="off"
                                    class="form-control " placeholder="Enter symbol here" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Conversion rate <em class="text-danger">*</em></label>
                                <input type="number" step="0.1" value="{{ $detail->conversion_rate }}"
                                    name="conversion_rate" autocomplete="off" class="form-control"
                                    placeholder="Enter Conversion rate here" required>
                            </div>
                            <div class="col-md-6">
                                <div class=" d-flex align-items-center">
                                    <div class="form-label checkbox-label mb-0">Status</div>
                                    <span class="">
                                        <label class="form-check form-check-single form-switch">
                                            <input class="form-check-input" type="checkbox"
                                                {{ $detail->status ? 'checked' : '' }} name="status">
                                        </label>
                                    </span>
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
    @endsection
