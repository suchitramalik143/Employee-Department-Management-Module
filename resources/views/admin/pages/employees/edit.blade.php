<form method="post" action="{{ route('employees.update', ['id' => $detail->id]) }}"
    enctype="multipart/form-data">
    {{ csrf_field() }}
    <input type="hidden" name="_method" value="put" />

  <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title">Edit Employee</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body">
        <div class="row gy-3 mb-3">

            {{-- Name --}}
            <div class="col-md-6">
                <label class="form-label">Name <em class="text-danger">*</em></label>
                <input type="text" name="name" value="{{ $detail->name }}" class="form-control" required>
            </div>

            {{-- Email --}}
            <div class="col-md-6">
                <label class="form-label">Email <em class="text-danger">*</em></label>
                <input type="email" name="email" value="{{ $detail->email }}" class="form-control" required>
            </div>

            {{-- Salary --}}
            <div class="col-md-6">
                <label class="form-label">Salary <em class="text-danger">*</em></label>
                <input type="number" name="salary" value="{{ $detail->salary }}" class="form-control" min="1" required>
            </div>

            {{-- Joining Date --}}
            <div class="col-md-6">
                <label class="form-label">Joining Date <em class="text-danger">*</em></label>
                <input type="date" name="joining_date" value="{{ $detail->joining_date }}" class="form-control" required>
            </div>

            {{-- Department --}}
            <div class="col-md-12">
                <label class="form-label">Department <em class="text-danger">*</em></label>
                <select name="department_id" class="form-control" required>
                    <option value="">Select Department</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" 
                            {{ $detail->department_id == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>
    </div>

    <div class="p-3 pt-0 text-end">
        <button type="submit" class="btn btn-blue">Update</button>
    </div>
</div>

</form>

