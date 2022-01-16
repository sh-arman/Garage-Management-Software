<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/app.min.css') }}">
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" media="all">
    <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}" media="all">
    <!-- datatables -->
    <link rel="stylesheet" href="{{ asset('assets/bundles/datatables/datatables.min.css') }}" media="all">
    <link rel="stylesheet"
        href="{{ asset('assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}"
        media="all">
    <!-- Custom style CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" media="all">

    <style>
        @page {
            margin-top: 0.5cm;
            margin-bottom: 0.5cm;
            margin-left: 0.5cm;
            margin-right: 0.5cm;
            height: 29.7cm;
            width: 21 cm;
        }

        body {
            margin-top: 0.5cm;
            margin-left: 0.5cm;
            margin-right: 0.5cm;
            /*margin-bottom: 3.5cm;*/
            font-family: 'Roboto', sans-serif;
            font-size: 10px;
            background-color: white !important;
        }

        .clearfix:after {
            content: "";
            display: table;
            clear: both;
        }

        a {
            color: #0087C3;
            text-decoration: none;
        }


        header {
            padding: 10px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #AAAAAA;
        }

        #logo {
            float: right;
            margin-top: 8px;
        }

        #logo img {
            height: 70px;
        }

        #company {
            float: left;
            text-align: left;
        }


        #details {
            margin-bottom: 50px;
        }

        #client {
            padding-left: 6px;
            border-left: 6px solid #0087C3;
            float: left;
        }

        #client .to {
            color: #777777;
        }

        h2.name {
            font-size: 1.4em;
            font-weight: normal;
            margin: 0;
        }

        .candidate_name {
            margin: 0px;
        }

        #invoice {
            float: right;
            text-align: right;
        }

        #invoice h1 {
            color: #0087C3;
            font-size: 2.4em;
            line-height: 1em;
            font-weight: normal;
            margin: 0 0 10px 0;
        }

        #invoice .date {
            font-size: 1.1em;
            color: #777777;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
            margin-bottom: 20px;
        }

        table th {
            padding: 10px;
            background: #a7a7a7;
            text-align: center;
            border-bottom: 1px solid #FFFFFF;
            color: #fff;
            font-size: 18px;
            text-transform: uppercase;
        }

        table td {
            padding: 10px;
            /*background: #EEEEEE;*/
            text-align: center;
            border-bottom: 1px solid #FFFFFF;
        }

        table th {
            /*white-space: nowrap;*/
            font-weight: normal;
        }

        table td h3 {
            color: #57B223;
            font-size: 1.2em;
            font-weight: normal;
            margin: 0 0 0.2em 0;
        }

        table .no {
            color: #FFFFFF;
            font-size: 1.6em;
            background: #57B223;
        }

        table .desc {
            text-align: left;
        }

        table .unit {
            background: #DDDDDD;
        }

        table .qty {}

        table .total {
            background: #57B223;
            color: #FFFFFF;
        }

        table td.unit,
        table td.qty,
        table td.total {
            font-size: 1.2em;
        }

        table tbody tr:last-child td {
            border: none;
        }

        table tfoot td {
            padding: 10px 20px;
            background: #FFFFFF;
            border-bottom: none;
            font-size: 1.2em;
            white-space: nowrap;
            border-top: 1px solid #AAAAAA;
        }

        table tfoot tr:first-child td {
            border-top: none;
        }

        table tfoot tr:last-child td {
            color: #57B223;
            font-size: 1.4em;
            border-top: 1px solid #57B223;

        }

        table tfoot tr td:first-child {
            border: none;
        }

        #thanks {
            font-size: 2em;
            margin-bottom: 50px;
        }

        #notices {
            padding-left: 6px;
            border-left: 6px solid #0087C3;
        }

        #notices .notice {
            font-size: 1.2em;
        }


        .d-flex {
            display: -webkit-box !important;
            display: -ms-flexbox !important;
            display: flex !important;
        }

        .align-items-center {
            -webkit-box-align: center !important;
            -ms-flex-align: center !important;
            align-items: center !important;
        }

        .justify-content-center {
            -webkit-box-pack: center !important;
            -ms-flex-pack: center !important;
            justify-content: center !important;
        }

        .text-center {
            text-align: center !important;
        }

        .text-left {
            text-align: left !important;
        }

        .text-right {
            text-align: right !important;
        }

        .mb-0 {
            margin-bottom: 0px;
        }

        .mt-0 {
            margin-top: 0px;
        }

        .p-0 {
            padding: 0px;
        }

        .p-2 {
            padding: 2px;
        }

        .py-3 {
            padding-top: 3px;
            padding-bottom: 3px;
        }

        .px-10 {
            padding-left: 10px;
            padding-right: 10px;
        }

        .px-8 {
            padding-left: 8px;
            padding-right: 8px;
        }

        .px-5 {
            padding-left: 5px;
            padding-right: 5px;
        }

        .w-100 {
            width: 100%;
        }

        .company-logo {
            margin-top: 35px;
            margin-right: 10px;
        }

        .header_text {
            padding: 5px;
            font-size: 18px;
            text-align: center;
            background-color: #dbeae0;
            color: #000;
        }

        .text-green {
            color: green;
        }

        .font-size30 {
            font-size: 30px;
        }

        .font-size24 {
            font-size: 24px;
        }

        .font-size22 {
            font-size: 22px;
        }

        .font-size20 {
            font-size: 20px;
        }

        .font-size18 {
            font-size: 18px;
        }

        .font-size16 {
            font-size: 16px;
        }

        .font-size14 {
            font-size: 14px;
        }

        .font-weight400 {
            font-weight: 400;
        }

        .font-weight500 {
            font-weight: 500;
        }

        .font-weight700 {
            font-weight: 700;
        }

        .border-bottom1 {
            border-bottom: 1px solid #222;
        }

        .border {
            border: 1px solid #222;
        }

    </style>
</head>

<body>
    <header class="clearfix">
        <div id="company" class="mr-4 x font-size14">
            <h2 class="name">Customer Information</h2>

            <div>
                <h3 class="candidate_name"> @if ($job->customer->gender == 0)  Mr.  @else Mrs. @endif {{ $job->customer->name }}</h3>
            </div>
            <div><b>Phone:</b> {{ $job->customer->phone }}</div>
            <div><b>Email:</b> <a href="#">{{ $job->customer->email }}</a></div>
            <div><b>Address:</b> {{ $job->customer->address }}</div>
        </div>

        <div id="company" class="mr-4 font-size14 ">
            <h2 class="name">Vehicle Information</h2>

            <div><b>REGISTRATION No:</b>{{ $job->vehicle->registration_number }}</div>
            <div><b>MILEAGE:</b> {{ $job->vehicle->odo }}</div>
            <div><b>CHESIS NO:</b> <a href="#">{{ $job->vehicle->chesis_number }}</a></div>
            <div><b>ENGINE NO:</b> <a href="#">{{ $job->vehicle->engine_number}}</a></div>
            <div><b>MODEL / YEAR:</b> <a href="#">{{ $job->vehicle->model->name }}/
                    {{ $job->vehicle->year }}</a></div>
        </div>

        <div id="logo">
            <img src="{{ asset('assets/img/logo.png') }}" alt="TOP GEAR " />
        </div>
    </header>


    <main>
        <table class="mb-0" style="border-bottom: 1px solid #AAAAAA; border-top: 1px solid #AAAAAA;">
            <tr>
                <td class="text-center px-5"><span class="font-size30 font-weight700 text-danger">Gate Pass</span></td>
            </tr>
        </table>

        <table class="mb-0">
            <tr>
                <td class="text-left px-5 font-size20 font-weight500 "> <strong> Job Card No: {{ $job->job_card_no }}</strong></td>
                <td class="text-left px-5 font-size20 font-weight500 "> <strong> Gate Pass No: {{ $gatepass->id }}</strong></td>


                       <td class="text-right px-5 font-size14 font-weight500"><button type="submit" onclick="window.print()"
                        class="btn "><i class="fas fa-save">&nbsp;</i> Print</button></td>
            </tr>

        </table>

        <table class="mb-0" style="border-bottom: 1px solid #AAAAAA; border-top: 1px solid #AAAAAA;">
            <td class="text-center px-5"><span class="font-size30 font-weight700 text-primary">In Time : {{ $job->intime }}</span></td>

            <tr>
                <td class="text-center px-5"><span class="font-size30 font-weight700 text-primary">Out Time : {{ $gatepass->outtime }}</span></td>
            </tr>
        </table>


        <div class="row">
            <div class="col-md-12 col-12">
                <div class="border">
                    <table class="mb-0">
                        <tbody class="">
                            <tr class="header_text">
                                <td class="text-left py-3 px-5 font-size16 border-bottom1"><b>Notes</b></td>
                            </tr>

                            <tr>
                                <td class="px-5 py-3 text-left font-size14 font-weight500">
                                    {{-- <p>1. This quotation is valid for next 15 days only.</p> --}}
                                    <p>1. Please send your car for servicing after every 3000 KM or another 3
                                        months, whichever comes rst.</p>
                                    <p>2. For genuine parts the warranty will be 6 months.</p>

                                    <p>3. This job card is prepared as per your descriptions. please feel free to
                                        contact with with us for any more queries.</p>

                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <div class="font-size16"
            style="margin-left:12rem; padding-top:8rem; padding-bottom: 2rem; text-aling:center;">
            <div class="row ">
                <div class="col">
                    PREPARED BY
                </div>
                <div class="col">
                    CHECKED BY
                </div>
                <div class="col">
                    APPROVED BY
                </div>
                <div class="col">
                    Received BY
                </div>
            </div>
        </div>
    </main>
    <footer>
        <p class="font-size14 text-center">Job Card was created in top gear and is valid without the signature and seal.
        </p>
    </footer>

</body>

</html>
