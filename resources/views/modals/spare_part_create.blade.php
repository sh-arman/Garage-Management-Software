<div class="modal fade SparePartsModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
aria-hidden="true">
<div class="modal-dialog modal-lg">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="myLargeModalLabel">Create Spare Parts</h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="modal-body mt-4">
       <form action="{{ route('sparepart_create') }}" method="POST">
           @csrf
           <div class="form-row">
               <div class="form-group col">
                   <select name="vendor_id" class="form-control" required>
                     <option selected disabled value="">Select Vendor</option>
                     @foreach ($vendors as $vendor)
                     <option value="{{ $vendor->id }}">{{ $vendor->company_name }}</option>
                     @endforeach
                   </select>
               </div>
               {{-- <input name="code_no" type="text" class="form-control mb-2 mr-2 col" placeholder="Parts Code." value="{{old('code_no')}}"> --}}
               <input name="name" type="text" class="form-control mb-2 ml-2 col" placeholder="Parts Name" value="{{old('name')}}" required>
               {{-- <input name="price" type="text" class="form-control mb-2 ml-2 col" placeholder="Unit Price" value="{{old('price')}}"> --}}
           </div>
           <button type="submit" value="submit" class="btn btn-primary">
               <i class="fas fa-save">&nbsp;</i> Create
           </button>
       </form>
    </div>
  </div>
</div>
</div>
