<!-- Create modal -->
<div class="modal fade referrerModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myLargeModalLabel">Add Referrer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('store_referrer') }}" method="POST">
                    @csrf
                    <div class="form-row" id="form-1">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="name" type="text" class="form-control" placeholder="Name" required
                                    value="{{ old('name') }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="phone" type="text" class="form-control" placeholder="Contact No"
                                    value="{{ old('phone') }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="email" type="email" class="form-control" placeholder="email"
                                    value="{{ old('email') }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="nid" type="text" class="form-control" placeholder="Nid No"
                                    value="{{ old('nid') }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="bank_name" type="text" class="form-control" placeholder="Bank Name"
                                    value="{{ old('bank_name') }}">
                            </div>
                        </div>


                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="bank_branch" type="text" class="form-control" placeholder="Bank Branch"
                                    value="{{ old('bank_branch') }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="ac_no" type="Number" class="form-control" placeholder="Ac No"
                                    value="{{ old('ac_no') }}">
                            </div>
                        </div>
                    </div>
                    <button type="submit" value="submit" class="btn btn-primary">
                        <i class="fas fa-save">&nbsp;</i> Create Referrer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
