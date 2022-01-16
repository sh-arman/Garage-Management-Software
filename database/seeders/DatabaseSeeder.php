<?php

namespace Database\Seeders;

use App\Http\Requests\SparePartVendor\SparePartVendorRequest;
use App\Models\CarPart;
use App\Models\ComplainCategory;
use App\Models\ComplainSubCategory;
use App\Models\Customer;
use App\Models\Job;
use App\Models\JobNature;
use App\Models\Note;
use App\Models\Referrer;
use App\Models\ServiceCategory;
use App\Models\ServiceCharge;
use App\Models\SparePart;
use App\Models\SparePartVendor;
use App\Models\ThirdParty;
use App\Models\ThirdPartyVendor;
use App\Models\Vehicle;
use App\Models\VehicleBrand;
use App\Models\VehicleModel;
use App\Models\Vendor;
use Database\Factories\BrandFactory;
use Database\Factories\ModelFactory;
use Database\Factories\ModelFatory;
use Database\Factories\ModelFatoryFactory;
use Database\Factories\ServiceChargeFactory;
use Database\Factories\SparePartsVendorFactory;
use Database\Factories\SparePartVendorFactory;
use Database\Factories\ThirdPartyVendorFactory;
use Database\Factories\VehicleBrandFactory;
use Database\Factories\VehicleModelFactory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\User::factory(1)->create();
            // Job::factory(10)->create();
            VehicleBrand::factory(10)->create();
            VehicleModel::factory(10)->create();
            ServiceCategory::factory(10)->create();
            ServiceCharge::factory(10)->create();
            Vendor::factory(10)->create();

            // SparePartVendor::factory(10)->create();
            // ThirdPartyVendor::factory(10)->create();
            // ComplainCategory::factory(10)->create();
            JobNature::factory(10)->create();
            Note::factory(10)->create();
            SparePart::factory(10)->create();
            ThirdParty::factory(10) ->create();
            ComplainSubCategory::factory(10)->create();
            Customer::factory(10)->create();
            Vehicle::factory(10)->create();
            CarPart::factory(50)->create();
            Referrer::factory(10)->create();
            // Referrer:factory(10)->create();

    }
}
