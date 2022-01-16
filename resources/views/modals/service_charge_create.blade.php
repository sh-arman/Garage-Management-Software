<div class="modal fade ServiceChargeModal" style="overflow: hiden" role="dialog" aria-labelledby="myLargeModalLabel"
aria-hidden="true">
<div class="modal-dialog modal-lg">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="myLargeModalLabel">Create Service </h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="modal-body mt-4">
       <form action="{{ route('service_charge_create') }}" method="POST">
           @csrf
           <div class="form-row">
                <div class="form-group col">
                    <select name="service_category_id" class="form-control select2" required>
                        <option selected disabled value="">Select Service Category</option>
                        @foreach ($serviceCategories as $serviceCategory)
                            <option value="{{ $serviceCategory->id }}">{{ $serviceCategory->name }}</option>
                        @endforeach
                    </select>
                </div>
                <input name="description" type="text" class="form-control mb-2 ml-2 col" placeholder="Description" value="{{ old('description') }}" required>
                <input name="amount" type="text" class="form-control mb-2 ml-2 col" placeholder="Amount" value="{{ old('amount') }}" required>
            </div>

           <button type="submit" value="submit" class="btn btn-primary">
               <i class="fas fa-save">&nbsp;</i> Create
           </button>
       </form>
    </div>
  </div>
</div>
</div>
