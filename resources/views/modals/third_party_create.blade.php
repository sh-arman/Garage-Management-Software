<div class="modal fade " id="CreateThirdPartyModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="myLargeModalLabel">Create ThirdParty</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body mt-4">
           <form action="{{ route('third_party_create') }}" method="POST">
               @csrf
            <div class="form-row">
                <div class="form-group col">
                    <select name="vendor_id" class="form-control col" required>
                        <option selected disabled value="">Select Vendor</option>
                        @foreach ($vendors as $vendor)
                            <option value="{{ $vendor->id }}">{{ $vendor->company_name }}</option>
                        @endforeach
                    </select>
                </div>

                <input name="description" type="text" class="form-control mb-2 ml-2 col" placeholder="Description" required>
                {{-- <input name="amount" type="text" class="form-control mb-2 ml-2 col"  placeholder="Amount"> --}}
            </div>
               <button type="submit"  class="btn btn-primary">
                   <i class="fas fa-save">&nbsp;</i> Save
               </button>
           </form>
        </div>
      </div>
    </div>
   </div>
