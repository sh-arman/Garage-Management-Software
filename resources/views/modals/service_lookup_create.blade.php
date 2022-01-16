<div class="modal fade ServiceLoopUpCreateModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
aria-hidden="true">
<div class="modal-dialog modal-sm">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="myLargeModalLabel">Create Service look Up</h5>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="modal-body mt-2">
       <form action="{{ route('service_category_create') }}" method="POST">
        @csrf
        <div class="form-group">
            <input name="name" type="text" class="form-control mb-2 mr-2 col" placeholder="Services" required>
            <button type="submit" value="submit" class="btn btn-primary">
                <i class="fas fa-save">&nbsp;</i> Save
            </button>
        </div>
       </form>
    </div>
  </div>
</div>
</div>
