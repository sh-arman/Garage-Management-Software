<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\LookupController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\CarPartController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\GatePassController;
use App\Http\Controllers\ReferrerController;
use App\Http\Controllers\CarLookUpController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\JobNatureController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\SparePartController;
use App\Http\Controllers\ThirdPartyController;
use App\Http\Controllers\CarInventoryController;
use App\Http\Controllers\VehicleBrandController;
use App\Http\Controllers\VehicleModelController;
use App\Http\Controllers\ServiceChargeController;
use App\Http\Controllers\ServiceCategoryController;
use App\Http\Controllers\ComplainCategoryController;
use App\Http\Controllers\ComplainSubCategoryController;
use App\Http\Controllers\ProfileController;

require __DIR__.'/auth.php';


Route::middleware(['auth'])->group(function () {
    // Pages
    // Route::view('/', 'dashboard')->name('dashboard');

    Route::get('profile',[ProfileController::class,'index'])->name('profile');
    Route::post('posfile-update',[ProfileController::class,'update'])->name('profile_update');

    // dashboard
    Route::get('/',[DashboardController::class, 'index'])->name('dashboard');

    // Customer
    Route::get('customers',[CustomerController::class, 'index'])->name('customer');
    Route::post('customer-create',[CustomerController::class, 'store'])->name('customer_create');
    Route::post('customer-update/{id}',[CustomerController::class, 'update'])->name('customer_update');
    Route::get('customer-delete/{id}',[CustomerController::class, 'delete'])->name('customer_delete');

    // Spare Part
    Route::get('spare-parts',[SparePartController::class, 'index'])->name('sparepart');
    Route::post('spare-part-create',[SparePartController::class, 'store'])->name('sparepart_create');
    Route::post('spare-part-update/{id}',[SparePartController::class, 'update'])->name('sparepart_update');
    Route::get('spare-part-delete/{id}',[SparePartController::class, 'delete'])->name('sparepart_delete');

    // Third Party
    Route::get('third-partys',[ThirdPartyController::class, 'index'])->name('third_party');
    Route::post('third-party-create',[ThirdPartyController::class, 'store'])->name('third_party_create');
    Route::post('third-party-update/{id}',[ThirdPartyController::class, 'update'])->name('third_party_update');
    Route::get('third-party-delete/{id}',[ThirdPartyController::class, 'delete'])->name('third_party_delete');

    // Service Charge
    Route::get('service-charge',[ServiceChargeController::class, 'index'])->name('service_charge');
    Route::post('service-create',[ServiceChargeController::class, 'store'])->name('service_charge_create');
    Route::post('service-update/{id}',[ServiceChargeController::class, 'update'])->name('service_charge_update');
    Route::get('service-delete/{id}',[ServiceChargeController::class, 'delete'])->name('service_charge_delete');


    // Service Category
    Route::get('service-category',[ServiceCategoryController::class, 'index'])->name('service_category');
    Route::get('service-category/{serviceCategory}',[ServiceCategoryController::class, 'show'])->name('service_category_show');
    Route::post('service-category-create',[ServiceCategoryController::class, 'store'])->name('service_category_create');
    Route::post('service-category-update/{id}',[ServiceCategoryController::class, 'update'])->name('service_category_update');
    Route::get('service-category-delete/{id}',[ServiceCategoryController::class, 'delete'])->name('service_category_delete');


    // Vehcile Brand
    Route::get('vehicle-brand',[VehicleBrandController::class, 'index'])->name('vehicle_brand');
    Route::post('vehicle-brand-create',[VehicleBrandController::class, 'store'])->name('vehicle_brand_create');
    Route::post('vehicle-brand-update/{id}',[VehicleBrandController::class, 'update'])->name('vehicle_brand_update');
    Route::get('vehicle-brand-delete/{id}',[VehicleBrandController::class, 'delete'])->name('vehicle_brand_delete');

    // Vehcile Model
    Route::get('vehicle-model',[VehicleModelController::class, 'index'])->name('vehicle_model');
    Route::post('vehicle-model-create',[VehicleModelController::class, 'store'])->name('vehicle_model_create');
    Route::post('vehicle-model-update/{id}',[VehicleModelController::class, 'update'])->name('vehicle_model_update');
    Route::get('vehicle-model-delete/{id}',[VehicleModelController::class, 'delete'])->name('vehicle_model_delete');

    // Vehcile
    Route::get('vehicle',[VehicleController::class, 'index'])->name('vehicle');
    Route::post('vehicle-create',[VehicleController::class, 'store'])->name('vehicle_create');
    Route::post('vehicle-update/{id}',[VehicleController::class, 'update'])->name('vehicle_update');
    Route::get('vehicle-delete/{id}',[VehicleController::class, 'delete'])->name('vehicle_delete');
    Route::get('brand_model/{brand_id}',[VehicleController::class, 'brand_model'])->name('brand_model');

    // Jobs
    Route::get('jobs',[JobController::class, 'index'])->name('job');
    Route::get('job-create',[JobController::class, 'create'])->name('job_create');
    Route::post('job-store',[JobController::class, 'store'])->name('job_store');
    Route::post('job-update/{id}',[JobController::class, 'update'])->name('job_update');
    Route::get('job-delete/{id}',[JobController::class, 'delete'])->name('job_delete');
    Route::get('job-print/{id}',[JobController::class, 'print'])->name('job_print');

    Route::get('customer-vehicle/{cust_id}',[JobController::class, 'customer_vehicle'])->name('customer-vehicle');



    //quotation
    Route::get('quotation',[QuotationController::class, 'index'])->name('quotation');
    Route::get('quotation-print/{id}',[QuotationController::class, 'show'])->name('quotation_print');
    Route::get('quotation-edit/{id}',[QuotationController::class, 'edit'])->name('quotation_edit');
    Route::post('quotation-update/{id}',[QuotationController::class, 'update'])->name('quotation_update');
    Route::get('quotation-create',[QuotationController::class, 'create'])->name('quotation_create');
    Route::post('quotation-store',[QuotationController::class, 'store'])->name('quotation_store');


    Route::get('customer-invoice/{id}',[QuotationController::class, 'customer_invoice'])->name('customer_invoice');
    Route::get('office-invoice/{id}',[QuotationController::class, 'office_invoice'])->name('office_invoice');
    Route::get('both-invoice/{id}',[QuotationController::class, 'both_invoice'])->name('both_invoice');

    // Inventory
    // Route::get('inventory-car-receive',[InventoryController::class, 'car_receive'])->name('inventory_car_receive');
    // Route::post('inventory-car-receive-create',[LookupController::class, 'car_store'])->name('inventory_car_receive_create');
    // Route::post('inventory-car-receive-update/{id}',[LookupController::class, 'car_update'])->name('inventory_car_receive_update');
    // Route::get('inventory-car-receive-delete/{id}',[LookupController::class, 'car_delete'])->name('inventory_car_receive_delete');

    // vendors
    Route::get('vendor',[VendorController::class, 'index'])->name('vendor');
    Route::post('vendor-create',[VendorController::class, 'store'])->name('vendor_create');
    Route::post('vendor-update/{id}',[VendorController::class, 'update'])->name('vendor_update');
    Route::get('vendor-delete/{id}',[VendorController::class, 'delete'])->name('vendor_delete');

    Route::get('complain-categories', [ComplainCategoryController::class, 'index'])->name('categories.index');
    Route::get('complain-categories/{complainCategory}', [ComplainCategoryController::class, 'show'])->name('categories.show');

    // Gatepass
    Route::get('gate-pass',[GatePassController::class, 'index'])->name('gatepass');
    Route::get('create-gate-pass',[GatePassController::class, 'create'])->name('create_gatepass');
    Route::post('store-gate-pass',[GatePassController::class, 'store'])->name('store_gatepass');
    Route::get('gatepass-print/{id}',[GatePassController::class, 'print'])->name('gatepass_print');
    Route::get('gatepass-pos-print/{id}',[GatePassController::class, 'posPrint'])->name('gatepass_pos_print');



    // Route::post('/third-party-create',[ThirdPartyController::class, 'store'])->name('third_party_create');
    // Route::post('/third-party-update/{id}',[ThirdPartyController::class, 'update'])->name('third_party_update');
    // Route::get('/third-party-delete/{id}',[ThirdPartyController::class, 'delete'])->name('third_party_delete');

    // look up
    // Car parts
    Route::get('car-part',[CarPartController::class, 'index'])->name('car_part');
    Route::post('car-part-create',[CarPartController::class, 'store'])->name('car_part_create');
    Route::post('car-part-update/{id}',[CarPartController::class, 'update'])->name('car_part_update');
    Route::get('car-part-delete/{id}',[CarPartController::class, 'delete'])->name('car_part_delete');


    // Complain category
    Route::get('complain-category-create',[ComplainCategoryController::class, 'create'])->name('complain_category_create');
    Route::post('complain-category-store',[ComplainCategoryController::class, 'store'])->name('complain_category_store');
    Route::post('complain-category-update/{id}',[ComplainCategoryController::class, 'update'])->name('complain_category_update');
    Route::get('complain-category-delete/{id}',[ComplainCategoryController::class, 'delete'])->name('complain_category_delete');


    //complain sub category
    Route::post('complain-sub-category-store',[ComplainSubCategoryController::class, 'store'])->name('complain_sub_category_store');
    Route::post('complain-sub-category-update/{id}',[ComplainSubCategoryController::class, 'update'])->name('complain_sub_category_update');
    Route::get('complain-sub-category-delete/{id}',[ComplainSubCategoryController::class, 'delete'])->name('complain_sub_category_delete');

    // Job Nature
    Route::get('job-nature',[JobNatureController::class, 'index'])->name('job_nature');
    Route::post('job-nature-create',[JobNatureController::class, 'store'])->name('job_nature_create');
    Route::post('job-nature-update/{id}',[JobNatureController::class, 'update'])->name('job_nature_update');
    Route::get('job-nature-delete/{id}',[JobNatureController::class, 'delete'])->name('job_nature_delete');


    // Notes
    Route::get('note',[NoteController::class, 'index'])->name('note');
    Route::post('note-create',[NoteController::class, 'store'])->name('note_create');
    Route::post('note-update/{id}',[NoteController::class, 'update'])->name('note_update');
    Route::get('note-delete/{id}',[NoteController::class, 'delete'])->name('note_delete');

    // Car inventory
    Route::get('car-inventory',[CarInventoryController::class, 'index'])->name('car_inventory');
    Route::get('car-inventory-create',[CarInventoryController::class, 'create'])->name('car_inventory_create');
    Route::post('car-inventory-store',[CarInventoryController::class, 'store'])->name('car_inventory_store');
    Route::get('car-inventory-edit/{carInventory}',[CarInventoryController::class, 'edit'])->name('car_inventory_edit');
    Route::post('car-inventory-update/{id}',[CarInventoryController::class, 'update'])->name('car_inventory_update');
    Route::get('car-inventory-delete/{id}',[CarInventoryController::class, 'delete'])->name('car_inventory_delete');
    Route::get('car-inventory-print/{id}',[CarInventoryController::class, 'print'])->name('car_inventory_print');

    //Invoice
    Route::get('invoice',[InvoiceController::class, 'index'])->name('invoice');
    Route::get('create-invoice',[InvoiceController::class, 'create'])->name('invoice_create');
    Route::post('store-invoice',[InvoiceController::class, 'store'])->name('invoice_store');
    Route::get('invoice-print/{id}',[InvoiceController::class, 'print'])->name('invoice_print');

    //Referrer

    Route::get('referrer',[ReferrerController::class, 'index'])->name('referrer');
    Route::post('store-referrer',[ReferrerController::class, 'store'])->name('store_referrer');
    Route::post('referrer-update/{id}',[ReferrerController::class, 'update'])->name('referrer_update');


    // Route::get('test',[TestController::class, 'index'])->name('note');



});
