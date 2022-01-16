<div class="modal fade VehicleCreateModal" role="dialog" aria-labelledby="myLargeModalLabel" style="overflow: hidden"
    aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="myLargeModalLabel">Create Vehicle</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"> <span
                        aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body mt-2">
                <form action="{{ route('vehicle_create') }}" method="POST">
                    @csrf
                    @include('layouts.error')
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="">Select Customer <span class="text-danger">*</span></label>
                            <select name="customer_id" class="form-control select2" required>
                                <option value="" selected disabled>Select Customer</option>
                                @foreach ($Customers as $Customer)
                                    <option value="{{ $Customer->id }}">{{ $Customer->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group col-md-4">
                            <label for="" class="d-block">Select Brand
                                {{-- <span class="badge ml-auto badge-primary cursor-pointer" data-toggle="modal" data-target=".add_new_brand">+</span> --}}
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <select name="brand_id" id="brand_id" class="form-control select2" required>
                                    <option value="" selected disabled>Select Brand</option>
                                    @foreach ($VehicleBrands as $VehicleBrand)
                                        <option value="{{ $VehicleBrand->id }}">{{ $VehicleBrand->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <label for="" class="d-block">Select Model
                                {{-- <span  class="badge ml-auto badge-primary cursor-pointer" data-toggle="modal" data-target=".add_new_model">+</span> --}}
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <select name="model_id" id="model_id" class="form-control select2" required>
                                    <option value="" selected disabled>Select Model</option>
                                    {{-- @foreach ($VehicleModels as $VehicleModel)
                                        <option value="{{ $VehicleModel->id }}">{{ $VehicleModel->name }}</option>
                                    @endforeach --}}
                                </select>
                            </div>
                        </div><br><br><br><br>

                        <div class="form-group col-md-12">
                            <label for="inputPassword4">Registration Number <span class="text-danger">*</span></label>
                            <div class="row">
                                <div class="input-group mb-3 ">
                                    <div class="input-group-prepend" style="margin-left: 16px;">
                                        <select name="metro" class="form-control" required>
                                            <option disabled selected="" value="">Metro</option>

                                            <option value="Barishal Metro">Barishal Metro</option>
                                            <option value="Bandarban Metro">Bandarban Metro</option>
                                            <option value="Chotto Metro">Chotto Metro</option>
                                            <option value="Dhaka Metro">Dhaka Metro</option>
                                            <option value="Narayanganj Metro">Narayanganj Metro</option>
                                            <option value="Mymensingh Metro">Mymensingh Metro</option>
                                            <option value="Rajshahi Metro">Rajshahi Metro</option>
                                            <option value="Rongpur Metro">Rongpur Metro</option>
                                            <option value="Khulna Metro">Khulna Metro</option>
                                            <option value="Unregister">Unregister</option>
                                        </select>
                                    </div>
                                    <select name="serial" class="form-control" required>
                                        <option disabled="" selected="" value="">Category</option>

                                        <option value="A">A</option>
                                        <option value="BA">BA</option>
                                        <option value="BHA">BHA</option>
                                        <option value="CA">CA</option>
                                        <option value="CHA">CHA</option>
                                        <option value="DA">DA</option>
                                        <option value="DHA">DHA</option>
                                        <option value="E">E</option>
                                        <option value="FA">FA</option>
                                        <option value="GA">GA</option>
                                        <option value="GHA">GHA</option>
                                        <option value="HA">HA</option>
                                        <option value="JA">JA</option>
                                        <option value="JHA">JHA</option>
                                        <option value="KA">KA</option>
                                        <option value="KHA">KHA</option>
                                        <option value="LA">LA</option>
                                        <option value="NA">NA</option>
                                        <option value="PA">PA</option>
                                        <option value="SA">SA</option>
                                        <option value="SHA">SHA</option>
                                        <option value="TA">TA</option>
                                        <option value="THA">THA</option>
                                        <option value="U">U</option>
                                        <option value="Unregister">Unregister</option>
                                    </select>
                                    <div class="input-group-append" style="margin-right: 20px;">
                                        <input class="form-control" name="number_plate" type="text" placeholder="Serial Number" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group col-md-3">
                            <label for="inputEmail4">Year</label>
                            <input name="year" type="text" class="form-control" placeholder="Year"
                                value="{{ old('year') }}">
                        </div>

                        <div class="form-group col-md-3">
                            <label for="inputPassword4">Seats Number</label>
                            <input name="seats" type="number" class="form-control" placeholder="Seats Number"
                                value="{{ old('seats') }}">
                        </div>

                        <div class="form-group col-md-3">
                            <label for="inputPassword4">Colour</label>
                            <input name="colour" type="text" class="form-control" placeholder="Colour"
                                value="{{ old('colour') }}">
                        </div>

                        <div class="form-group col-md-3">
                            <label for="inputEmail4">Body Style </label>
                            <input name="body_style" type="text" class="form-control" placeholder="Body Style"
                                value="{{ old('body_style') }}">
                        </div>

                        <div class="form-group col-md-3">
                            <label for="inputPassword4">Vehicle Type</label>
                            <input name="vehicle_type" type="text" class="form-control" placeholder="Vehicle Type"
                                value="{{ old('vehicle_type') }}">
                        </div>

                        <div class="form-group col-md-3">
                            <label for="inputPassword4">Fuel Type</label>
                            <input name="fuel_type" type="text" class="form-control" placeholder="Fuel Type"
                                value="{{ old('fuel_type') }}">
                        </div>

                        <div class="form-group col-md-3">
                            <label for="inputEmail4">CC </label>
                            <input name="cc" type="number" class="form-control" placeholder="CC"
                                value="{{ old('cc') }}">
                        </div>

                        <div class="form-group col-md-3">
                            <label for="inputPassword4">Country Origin</label>
                            <input name="country_origin" type="text" class="form-control" placeholder="Country Origin"
                                value="{{ old('country_origin') }}">
                        </div>

                        <div class="form-group col-md-3">
                            <label for="inputEmail4">Chesis Number <span class="text-danger">*</span></label>
                            <input name="chesis_number" type="text" class="form-control" placeholder="Chesis Number"
                                value="{{ old('chesis_number') }}" required>
                        </div>

                        <div class="form-group col-md-3">
                            <label for="inputPassword4">Engine Number <span class="text-danger">*</span></label>
                            <input name="engine_number" type="text" class="form-control" placeholder="Engine Number"
                                value="{{ old('engine_number') }}" required>
                        </div>

                    </div>
                    <button type="submit" value="submit" class="btn btn-primary">
                        <i class="fas fa-save">&nbsp;</i> Create Vehicle
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
