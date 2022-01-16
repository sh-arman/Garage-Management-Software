<div class="modal fade add_new_brand" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myLargeModalLabel">Add New Brand</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span
                        aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('vehicle_brand_create') }}" method="POST">
                    @csrf
                    <div class="form-row">
                        <input name="name" type="text" class="form-control mb-2 ml-2 col" placeholder="Brand Name" required>
                    </div>
                    <button type="submit" value="submit" class="btn btn-primary">
                        <i class="fas fa-save">&nbsp;</i> Create Brand
                    </button>
                </form>
             </div>
        </div>
    </div>
</div>
