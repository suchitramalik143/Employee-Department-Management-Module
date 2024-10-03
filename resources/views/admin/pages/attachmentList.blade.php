<div class="card mb20">
    <div class="card-body">
        <div class=" border-bottom mb20">
            <div class="fs-3 fw5 mb-3">Attachments </div>
        </div>
        <div class="attachment-list">
            @for ($i = 0; $i <= 4; $i++)
                <div class="attachment-item bg-muted-lt ">
                    <div class="d-flex gap-2">
                        <img src="{{ asset('/images/admin/formats.png') }}" alt="" />
                        <div>
                            <div class=" fw5">Invoice of shipping</div>
                            <div class="">313 KB.</div>
                        </div>
                    </div>
                    <button class="btn btn-transparent btn-sm bg-transparent">
                        <i class="ti ti-download text-muted fs-2"></i>
                    </button>
                </div>
            @endfor
        </div>

    </div>
</div>
