<?php
$units = [
    'grams' => 'gm',
    'ct' => 'ct',
];

?>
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
    <h3 class="card-title"> Edit Material</h3>
@endsection

@section('content')
    <div class="page page-center full-height-page">
        <div class="container-xl">
            <form method="post" action="{{ route('admin.material.update', ['id' => $detail->id]) }}"
                enctype="multipart/form-data">
                {{ csrf_field() }}
                <input type="hidden" name="_method" value="put" />

                <div class="card border">
                    <div class="card-body">
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <label class="form-label">Metal title <em class="text-danger">*</em></label>
                                <input type="text" name="title" value="{{ $detail->title }}" autocomplete="off"
                                    class="form-control" placeholder="e.g. Gold, Diamond" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Code </label>
                                <input type="text" name="code" autocomplete="off" class="form-control"
                                    placeholder="Enter Code here" minlength="1" maxlength="10" value="{{ $detail->code }}"
                                    oninput="this.value = this.value.toUpperCase()">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Unit <em class="text-danger">*</em></label>
                                <select name="unit" id="" class="form-control">
                                    <option value="">Select</option>
                                    @foreach ($units as $unitValue => $unitLabel)
                                        <option value="{{ $unitValue }}"
                                            {{ $detail->unit == $unitValue ? 'selected' : '' }}>
                                            {{ $unitLabel }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- @if ($detail->type == 'metal')
                                <div class="col-md-12 metal-option-input">
                                    <label class="form-label">Metal options</label>
                                    <input id="metalOptionInput"
                                        value="{{ count($detail->options) ? join(',', $detail->options->pluck('title')->toArray()) : '' }}"
                                        name="options" autocomplete="off" placeholder="Add metal option eg: Yellow gold">

                                </div>
                            @endif --}}

                            {{--                            <div class="col-md-12"> --}}
                            {{--                                <div class="form-group"> --}}
                            {{--                                    <label class="form-label"> Images</label> --}}
                            {{--                                    <div class="row"> --}}
                            {{--                                        @if (!empty($detail->image)) --}}
                            {{--                                            <div class="col-auto"> --}}

                            {{--                                                <img src="{{ asset($detail->image) }}" alt="Image" --}}
                            {{--                                                     class="material-img mb-2"> --}}

                            {{--                                            </div> --}}
                            {{--                                        @endif --}}
                            {{--                                        <div class="col pt-md-5"> --}}
                            {{--                                            <input type="file" class="form-control" name="image" id="file"> --}}
                            {{--                                            <small class="noteColor">NOTE: Image size should not be greater than --}}
                            {{--                                                <b>5MB</b>.</small> --}}
                            {{--                                        </div> --}}
                            {{--                                    </div> --}}
                            {{--                                </div> --}}
                            {{--                            </div> --}}
                            <div class="col-md-12">
                                <div class="form-label fs-3">Material attributes</div>
                                <div id="attributes-wrapper">
                                    @foreach ($detail->attributes as $index => $attribute)
                                        <div class="attribute-container row gy-3 mb-3">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="form-label"> Images</label>
                                                    <input type="file" class="form-control" name="attributes[0][image]"
                                                        id="file">

                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label"> PusupportEscalationrity <em class="text-danger">*</em></label>
                                                <input type="hidden" name="attributes[{{ $index }}][id]"
                                                    value="{{ $attribute->id }}">
                                                <input type="text" step="0.001"
                                                    name="attributes[{{ $index }}][title]"
                                                    value="{{ $attribute->title }}" class="form-control"
                                                    placeholder="Enter value (9K, 18K or 0.061 ct)" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label"> Price per unit <em
                                                        class="text-danger">*</em></label>
                                                <input type="number" step="0.1"
                                                    name="attributes[{{ $index }}][price]"
                                                    value="{{ $attribute->price }}" autocomplete="off" class="form-control"
                                                    placeholder="Enter metal price here" required>
                                            </div>
                                            <div class="col-1">
                                                <a class="btn border-0 p-0 float-end remove-btn pt-5"
                                                    data-index="{{ $index }}">
                                                    <i class="ti ti-trash fs-2 text-danger delete-btn"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <a
                                    class="text-success btn btn-link text-decoration-none fw6 border-0 p-0 add-attribute text-start">
                                    <i class="ti ti-plus me-1"></i> Add more
                                </a>

                                <div class="col-md-6">
                                    <div class="d-flex align-items-center pt-5">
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
    <script src="{{ asset('plugins/tomSelect/tomSelect.js') }}"></script>

    <script>
        $(document).ready(function() {
            let attributeIndex = {{ count($detail->attributes) }};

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
                            <input type="text" step="0.001" name="attributes[${attributeIndex}][title]"
                                class="form-control" placeholder="Enter value (9K, 18K or 0.061 ct)" required>
                        </div>
                        <div class="col-md-3">
                            <input type="number" step="0.1" name="attributes[${attributeIndex}][price]"
                                autocomplete="off" class="form-control" placeholder="Enter metal price here" required>
                        </div>
                        <div class="col-1">
                            <a class="btn border-0 p-0 float-end remove-btn pt-2" data-index="${attributeIndex}">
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

                $('#attributes-wrapper .attribute-container').each(function(i) {
                    $(this).find('input[name^="attributes"]').each(function() {
                        const name = $(this).attr('title').replace(/\[\d+\]/, `[${i}]`);
                        $(this).attr('title', name);
                    });

                    $(this).find('.remove-btn').data('index', i);
                });


                attributeIndex = $('#attributes-wrapper .attribute-container').length;
            });

            if ($('#metalOptionInput')) {
                new TomSelect("#metalOptionInput", {
                    plugins: ['remove_button'],
                    create: true
                });
            }

        });
    </script>
@endsection
