<div class="modal fade add_new_model"  style="overflow:hidden;" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myLargeModalLabel">Add New Model</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body mt-4">
                <form action="{{ route('vehicle_model_create') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="form-group col">
                            <select name="vehicle_brand_id" class="form-control select2" required>
                                <option selected disabled value="">Select Brand</option>
                                {{-- {{ dd($VechileBrands); }} --}}
                                @foreach ($VehicleBrands as $vb)
                                    <option value="{{ $vb->id }}" >{{ $vb->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col">
                            <input name="name" type="text" class="form-control" placeholder="Model Name" required>
                        </div>
                    </div>

                    <button type="submit" value="submit" class="btn btn-primary">
                        <i class="fas fa-save">&nbsp;</i> Create Model
                    </button>
                </form>
             </div>
        </div>
    </div>
</div>
