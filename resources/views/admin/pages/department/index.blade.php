@extends('admin.layouts.app')

@section('template_title')
Lists
@endsection

@section('head')
@endsection
@section('style')

@endsection

@section('breadcrumb')
<div class="row">
    <div class="col">
        <h1 class="">Department List</h1>

    </div>
    <div class="col-auto">
        <a href="" class="btn btn-sm btn-primary" data-bs-toggle="modal"
            data-bs-target="#MaterialModal">
            <i class="ti ti-plus ms-2"></i> Add Department
        </a>
    </div>
</div>

@endsection


@section('content')
<div class="page page-center full-height-page">
    <div class="container-xl">


        <form method="GET" action="{{ route('department.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search by name or email"
                    value="{{ request('search') }}">
            </div>

            <div class="col-md-4">
                <button type="submit" class="btn btn-primary me-5">Filter</button>
                <a href="{{ route('department.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Actions</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $department)
                    <tr>
                        <td>{{ $department->id }}</td>
                        <td>{{ $department->name }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">

                                <a class=" text-blue text-decoration-none " data-bs-toggle="modal"
                                    data-bs-target="#ajaxModal" data-title=" Edit department data"
                                    data-method="get" href="#"
                                    data-url="{{ route('department.edit', ['id' => $department->id]) }}">
                                    <i class="ti ti-pencil"></i></a>

                                <form method="POST"
                                    action="{{ route('department.destroy', ['id' => $department->id]) }}">
                                    {{ csrf_field() }}
                                    <input name="_method" type="hidden" value="DELETE">
                                    <button class=" dropdown-item  text-danger" type="button"
                                        data-bs-toggle="modal" data-bs-target="#confirmDelete"
                                        data-title="Confirm delete"
                                        data-message="{{ ucfirst($department->name) }} will be deleted permanently from the system if not used anywhere.">
                                        <i class="ti ti-x text-danger "></i>
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No department found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
@section('popup')
{{-- pop up --}}
<div class="modal modal-blur fade" id="MaterialModal" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form method="post" action="{{ route('department.store') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add New department</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('department.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row gy-3 mb-3">

                            {{-- Name --}}
                            <div class="col-md-12">
                                <label class="form-label">Name <em class="text-danger">*</em></label>
                                <input type="text" name="name" autocomplete="off" class="form-control"
                                    placeholder="Enter department name" value="{{ old('name') }}" required>
                            </div>

                          
                        </div>
                    </div>

                    <div class="p-3 pt-0 text-end">
                        <button type="submit" class="btn btn-primary">Create</button>
                    </div>
                </form>
            </div>

        </form>
    </div>
</div>
@endsection
@section('script')
<script></script>
@endsection