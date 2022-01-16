<div class="modal fade VendorCreateModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
aria-hidden="true">
<div class="modal-dialog modal-lg">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="myLargeModalLabel">Create Vendor</h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="modal-body">
       <form action="{{ route('vendor_create') }}" method="POST">
           @csrf
        <div class="form-group mt-2">
        <label for="" class="d-block">Select Vendor Type <span class="text-danger">*</span></label>
            <div class="input-group mb-3" >
                <select name="vendor_type" class="form-control" required>
                    <option selected disabled value="">Select Type</option>
                    <option value="topgear">Top Gear</option>
                    <option value="thirdparty">Third Party</option>
                    <option value="sparepart">Spare Part</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col">
                <label for="inputEmail4">Company Name</label>
                <input name="company_name" type="text" class="form-control " placeholder="Company Name" >
            </div>
            <div class="form-group col">
                <label for="inputEmail4">Company Phone Number</label>
                <input name="company_phone" type="text" class="form-control " placeholder="Company Phone Number">
            </div>
            <div class="form-group col">
                <label for="inputEmail4">Company Email Address</label>
                <input name="company_email" type="text" class="form-control " placeholder="Company Email Address" >
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col">
                <label for="inputEmail4">Company Website Link</label>
                <input name="company_website" type="text" class="form-control mb-2 mr-2 col" placeholder="Company Website List" >
            </div>
            <div class="form-group col">
                <label for="inputEmail4">Company Address</label>
                <input name="company_address" type="text" class="form-control mb-2 ml-2 col" placeholder="Company Address">
            </div>
            <div class="form-group col">
                <label for="inputEmail4">Company Postal Code</label>
                <input name="company_postal_code" type="text" class="form-control mb-2 ml-2 col" placeholder="Company Postal Code" >
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col">
                <label for="inputEmail4">Supplier Name <span class="text-danger">*</span></label>
                <input name="supplier_name" type="text" class="form-control mb-2 mr-2 col" placeholder="Supplier Name" required>
            </div>
            <div class="form-group col">
                <label for="inputEmail4">Supplier Phone Number <span class="text-danger">*</span></label>
                <input name="supplier_phone" type="text" class="form-control mb-2 ml-2 col" placeholder="Supplier Phone Number" required>
            </div>
            <div class="form-group col">
                <label for="inputEmail4">Supplier Email</label>
                <input name="supplier_email" type="text" class="form-control mb-2 ml-2 col" placeholder="Supplier Email" >
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col">
                <label for="inputEmail4">Supplier NID</label>
                <input name="supplier_nid" type="text" class="form-control mb-2 mr-2 col" placeholder="Supplier NID">
            </div>
            <div class="form-group col">
                <label for="inputEmail4">Supplier Trade Licence</label>
                <input name="supplier_trade_licence" type="text" class="form-control mb-2 ml-2 col" placeholder="Supplier Trade Licence">
            </div>
            <div class="form-group col">
                <label for="inputEmail4">Supplier ETIN</label>
                <input name="supplier_etin" type="text" class="form-control mb-2 ml-2 col" placeholder="Supplier ETIN" >
            </div>
        </div>

           <button type="submit" value="submit" class="btn btn-primary">
               <i class="fas fa-save">&nbsp;</i> Save
           </button>
       </form>
    </div>
  </div>
</div>
</div>
