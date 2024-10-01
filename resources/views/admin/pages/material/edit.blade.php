@extends('admin.layouts.app')

@section('template_title')
    Edit Materials
@endsection

@section('head')
@endsection

@section('style')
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
@endsection

@section('content')
    <div class="page page-center full-height-page">
        <div class="container-xl">
            <form method="post" action="{{ route('update.materials', ['id' => $detail->id]) }}" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="card border">
                    <div class="card-header border-bottom-0">
                        <h3 class="card-title"> Edit Material</h3>
                        <div class="card-actions">
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <label class="form-label">Name <em class="text-danger">*</em></label>
                                <input type="text" name="name" value="{{ $detail->name }}" autocomplete="off"
                                    class="form-control" placeholder="Enter Name here" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Unit <em class="text-danger">*</em></label>
                                <select name="unit" id="" class="form-control ">
                                    <option value="">Select</option>
                                    @foreach (config('setting.data.unit') as $unitValue => $unitLabel)
                                    <option value="{{ $unitValue }}" {{ $detail->unit == $unitValue ? 'selected' : '' }}>
                                        {{ $unitLabel }}
                                    </option>
                                @endforeach
                                </select>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label"> Images</label>
                                    <div class="row">
                                        <div class="col-auto">
                                            @if (!empty($detail->image))
                                                <img src="{{ asset($detail->image) }}" alt="Image"
                                                    class=" material-img  mb-2 ">
                                            @endif
                                        </div>
                                        <div class="col pt-md-5">
                                            <input type="file" class="form-control" name="image" id="file">
                                            <small class="noteColor">NOTE: Image size should not be greater than
                                                <b>5MB</b>.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <label class="form-label">Unit price <em class="text-danger">*</em></label>
                                <input type="number" step="0.1" value="{{ $detail->unit_price }}" name="unit_price"
                                    autocomplete="off" class="form-control " placeholder="Enter Unit price here" required>
                            </div>
                            <div class="col-md-6">
                                <div class=" d-flex align-items-center pt-5">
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
                    <div class="card-footer bg-white">
                        <button type="submit" class="btn btn-blue float-end">Update</button>

                    </div>

                </div>
            </form>
        </div>
    @endsection

    @section('additional_scripts')
    @endsection
