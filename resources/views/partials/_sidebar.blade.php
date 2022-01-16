<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}">
                <img alt="image" src="{{ asset('assets/img/logo.png') }}" class="header-logo mt-2" />
            </a>
        </div>
        <ul class="sidebar-menu">

            {{-- dashboard --}}
            <li class="dropdown">
                <a href="{{ route('dashboard') }}" class="nav-link"><i
                        data-feather="monitor"></i><span>Dashboard</span></a>
            </li>

            {{-- jobs --}}
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="sliders"></i><span>Jobs</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('job_create') }}">Create Job Card</a></li>
                    <li><a class="nav-link" href="{{ route('job') }}">Job Card List</a></li>
                    <li><a class="nav-link" href="{{ route('car_inventory_create') }}">Create Car Inventory</a>
                    </li>
                    <li><a class="nav-link" href="{{ route('car_inventory') }}">Car Inventory List</a></li>
                    <li><a class="nav-link" href="{{ route('create_gatepass') }}">Create Gate Pass</a></li>
                    <li><a class="nav-link" href="{{ route('gatepass') }}">Gate Pass</a></li>
                </ul>
            </li>

            {{-- quotation --}}
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="printer"></i><span>Quotation</span></a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('quotation_create') }}" class="nav-link">Quotation Create</a></li>
                    <li><a class="nav-link" href="{{ route('quotation') }}">Quotation List</a></li>
                </ul>
            </li>

            {{-- Invoice --}}
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="printer"></i><span>Serive Invoice</span></a>
                <ul class="dropdown-menu">
                    <li><a href="{{ route('invoice_create') }}" class="nav-link">Invoice Create</a></li>
                    <li><a class="nav-link" href="{{ route('invoice') }}">Invoice List</a></li>
                </ul>
            </li>
            {{-- Users --}}
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="users"></i><span>Users</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('customer') }}">Customers</a></li>
                    <li><a class="nav-link" href="{{ route('referrer') }}">Rferrer</a></li>

                </ul>
            </li>

            {{-- Vehicle --}}
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="truck"></i><span>Vehicles</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('vehicle_brand') }}">Brand</a></li>
                    <li><a class="nav-link" href="{{ route('vehicle_model') }}">Model</a></li>
                    <li><a class="nav-link" href="{{ route('vehicle') }}">Vehicle</a></li>

                </ul>
            </li>

            {{-- Inventory --}}
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="package"></i><span>Inventory</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('sparepart') }}">Spare Parts</a></li>
                    <li><a class="nav-link" href="{{ route('third_party') }}">Third Party</a></li>
                    <li><a class="nav-link" href="{{ route('service_charge') }}">Service</a></li>
                </ul>
            </li>

            {{-- Vendors --}}
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="command"></i><span>Vendors</span></a>
                <ul class="dropdown-menu">
                    {{-- <li><a class="nav-link" href="{{ route('vendor_type') }}">Type</a></li> --}}
                    <li><a class="nav-link" href="{{ route('vendor') }}">Vendor</a></li>
                </ul>
            </li>

            {{-- Look Up --}}
            <li class="dropdown">
                <a href="#" class="menu-toggle nav-link has-dropdown">
                    <i data-feather="command"></i><span>Look Up</span></a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="{{ route('car_part') }}">Car Parts</a></li>
                    <li><a class="nav-link" href="{{ route('complain_category_create') }}">Complain Category</a></li>
                    <li><a class="nav-link" href="{{ route('job_nature') }}">Nature</a></li>
                    <li><a class="nav-link" href="{{ route('note') }}">Notes</a></li>
                    <li><a class="nav-link" href="{{ route('service_category') }}">Service Category</a></li>
                </ul>
            </li>

    </aside>
</div>
