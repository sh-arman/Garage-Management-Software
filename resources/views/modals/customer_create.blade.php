<!-- Create modal -->
<div class="modal fade customerModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myLargeModalLabel">Add Customer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('customer_create') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="custom-switch mt-2">
                            <input type="checkbox" value="1" name="is_company" class="custom-switch-input" onchange="toggleForm()">
                            <span class="custom-switch-indicator"></span>
                            <span class="custom-switch-description">Company</span>
                        </label>
                    </div>

                    <div class="form-row" id="form-1">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="name" type="text" class="form-control" placeholder="Name" required value="{{ old('name') }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="address" type="text" class="form-control" placeholder="Address" value="{{ old('address') }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="phone" type="text" class="form-control" placeholder="Contanct No"  value="{{ old('phone') }}" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <select name="gender" class="form-control" required>
                                <option selected disabled>Select Gender</option>
                                <option value="0">Male</option>
                                <option value="1">Female</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="email" type="email" class="form-control" placeholder="Email Address" value="{{ old('email') }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-row toggled" id="form-2">
                        <div class="col-12">
                            <h6>Company</h6>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="company_name" type="text" class="form-control" placeholder="Company Name" value="">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="company_owner" type="text" class="form-control" placeholder="Company owner" value="">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="contact_number" type="text" class="form-control" placeholder="Contact Number" value="">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="compnay_address" type="text" class="form-control" placeholder="Company Address" value="">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input name="contact_person_name" type="text" class="form-control" placeholder="Contact Person Name" value="">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">

                                <input name="contact_person_phone" type="text" class="form-control" placeholder="Contact Person Phone" value="">
                            </div>
                        </div>
                    </div>




                    <button type="submit" value="submit" class="btn btn-primary">
                        <i class="fas fa-save">&nbsp;</i> Create Customer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    function toggleForm() {
        var element = document.getElementById("form-2");
        element.classList.toggle("toggled");
    }
</script>

