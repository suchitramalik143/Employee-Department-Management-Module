<form method="post" action="{{ route('department.update', ['id' => $detail->id]) }}"
    enctype="multipart/form-data">
    {{ csrf_field() }}
    <input type="hidden" name="_method" value="put" />

  <div class="modal-content">
    <div class="modal-header">
        <h4 class="modal-title">Edit department</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body">
        <div class="row gy-3 mb-3">

            {{-- Name --}}
            <div class="col-md-6">
                <label class="form-label">Name <em class="text-danger">*</em></label>
                <input type="text" name="name" value="{{ $detail->name }}" class="form-control" required>
            </div>

        
        </div>
    </div>

    <div class="p-3 pt-0 text-end">
        <button type="submit" class="btn btn-blue">Update</button>
    </div>
</div>

</form>

