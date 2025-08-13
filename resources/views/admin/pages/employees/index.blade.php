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
        <h1 class="">Employee List</h1>

    </div>
    <div class="col-auto">
        <a href="" class="btn btn-sm btn-primary" data-bs-toggle="modal"
            data-bs-target="#MaterialModal">
            <i class="ti ti-plus ms-2"></i> Add Employee
        </a>
    </div>
</div>

@endsection


@section('content')
<div class="page page-center full-height-page">
    <div class="container-xl">


        <form method="GET" action="{{ route('employees.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search by name or email"
                    value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="department_id" class="form-control">
                    <option value="">All Departments</option>
                    @foreach($departments as $department)
                    <option value="{{ $department->id }}"
                        {{ request('department_id') == $department->id ? 'selected' : '' }}>
                        {{ $department->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary me-5">Filter</button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Salary</th>
                        <th>Joining Date</th>
                        <th>Department</th>
                        <th>Actions</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                    <tr>
                        <td>{{ $employee->id }}</td>
                        <td>{{ $employee->name }}</td>
                        <td>{{ $employee->email }}</td>
                        <td>₹{{ number_format($employee->salary, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($employee->joining_date)->format('d M Y') }}</td>
                        <td>{{ $employee->department->name ?? 'N/A' }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">

                                <a class=" text-blue text-decoration-none " data-bs-toggle="modal"
                                    data-bs-target="#ajaxModal" data-title=" Edit employee data"
                                    data-method="get" href="#"
                                    data-url="{{ route('employees.edit', ['id' => $employee->id]) }}">
                                    <i class="ti ti-pencil"></i></a>

                                <form method="POST"
                                    action="{{ route('employees.destroy', ['id' => $employee->id]) }}">
                                    {{ csrf_field() }}
                                    <input name="_method" type="hidden" value="DELETE">
                                    <button class=" dropdown-item  text-danger" type="button"
                                        data-bs-toggle="modal" data-bs-target="#confirmDelete"
                                        data-title="Confirm delete"
                                        data-message="{{ ucfirst($employee->name) }} will be deleted permanently from the system if not used anywhere.">
                                        <i class="ti ti-x text-danger "></i>
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No employees found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center">
            {{ $employees->withQueryString()->links() }}
        </div>

    </div>
</div>

@endsection
@section('popup')
{{-- pop up --}}
<div class="modal modal-blur fade" id="MaterialModal" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form method="post" action="{{ route('employees.store') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add New Employee</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('employees.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row gy-3 mb-3">

                            {{-- Name --}}
                            <div class="col-md-6">
                                <label class="form-label">Name <em class="text-danger">*</em></label>
                                <input type="text" name="name" autocomplete="off" class="form-control"
                                    placeholder="Enter employee name" value="{{ old('name') }}" required>
                            </div>

                            {{-- Email --}}
                            <div class="col-md-6">
                                <label class="form-label">Email <em class="text-danger">*</em></label>
                                <input type="email" name="email" autocomplete="off" class="form-control"
                                    placeholder="Enter employee email" value="{{ old('email') }}" required>
                            </div>

                            {{-- Salary --}}
                            <div class="col-md-6">
                                <label class="form-label">Salary <em class="text-danger">*</em></label>
                                <input type="number" name="salary" step="0.01" min="1" class="form-control"
                                    placeholder="Enter salary" value="{{ old('salary') }}" required>
                            </div>

                            {{-- Joining Date --}}
                            <div class="col-md-6">
                                <label class="form-label">Joining Date <em class="text-danger">*</em></label>
                                <input type="date" name="joining_date" class="form-control"
                                    max="{{ date('Y-m-d') }}" value="{{ old('joining_date') }}" required>
                            </div>

                            {{-- Department --}}
                            <div class="col-md-12">
                                <label class="form-label">Department <em class="text-danger">*</em></label>
                                <select name="department_id" class="form-control" required>
                                    <option value="">Select Department</option>
                                    @foreach($departments as $department)
                                    <option value="{{ $department->id }}"
                                        {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                    @endforeach
                                </select>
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