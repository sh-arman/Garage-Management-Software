<div class="modal fade " id="CreateNoteModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="myLargeModalLabel">Create</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body mt-4">
           <form action="{{ route('note_create') }}" method="POST">
               @csrf
            <div class="form-row">
                <div class="form-group col">
                    <select name="category_id" class="form-control col" required>
<<<<<<< HEAD
                        <option selected disabled value="">Select Category</option>
=======
                        <option value="" selected disabled>Select Category</option>
>>>>>>> development
                            <option value="1">Job Card</option>
                            <option value="2">Quotation</option>
                    </select>
                </div>

                <input name="note" type="text" class="form-control mb-2 ml-2 col" placeholder="Note" required>
            </div>
               <button type="submit"  class="btn btn-primary">
                   <i class="fas fa-save">&nbsp;</i> Save
               </button>
           </form>
        </div>
      </div>
    </div>
   </div>
