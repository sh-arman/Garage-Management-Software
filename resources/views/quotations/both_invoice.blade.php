<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/app.min.css') }}">
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
    <!-- datatables -->
    <link rel="stylesheet" href="{{ asset('assets/bundles/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
    <!-- Custom style CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

    <style>
        @page {
            margin-top: 4.5cm;
            margin-bottom: 5cm;
            margin-left: 2.5cm;
            margin-right: 0.5cm;
            height: 29.7cm;
            width: 21 cm;
        }

        @font-face {
            font-family: amarta;
            src: url(../../../public/assets/font_topgear/amarta.ttf);
        }

        body {
            margin-top: 0.5cm;
            margin-bottom: 0.5cm;
            margin-left: 0.5cm;
            margin-right: 0.5cm;
            font-family: 'amarta';
            font-size: 14px;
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
            margin-top: 8px;
        }

        #logo img {
            /*height: 70px;*/
            width: 150px;
        }

        #company {
            /*float: left;*/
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
            font-size: 34px;
            font-weight: 500;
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

        .font-size35 {
            font-size: 35px;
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

        .card_part_name {
            width: 24%;
            display: inline-block;
            font-size: 20px;
            padding: 5px 10px;
            border-bottom: 1px solid #e7e7e7;
            margin: 0px 4px;
            color: #222;
        }

        header #company {
            width: 38%;
            display: inline-block;
        }

        header #logo {
            width: 20%;
            display: inline-block;
        }


    </style>
</head>

<body onload="window.print()">

    <table class="mb-0" style="height: 4.5cm; position:absolute; top:-0.5cm; left:0px;">
        <thead>
            <tr>
                <td style="width: 300px;"></td>
                <td class="text-center px-5"></td>
                <td class="text-center px-5 font-size20 font-weight700 "></td>
            </tr>

        </thead>
    </table>
    <header class="clearfix" style="display:flex; align-items:center;">
        <!-- {{-- <div id="logo" class="text-left"><img src="{{ asset('assets/img/logo.png') }}" alt="TOP GEAR " /></div> --}} -->
        <div id="company" class="font-size14">
            <h2 class="name">Customer Information</h2>

            <table>
                <tr>
                    <td class="text-left p-0" colspan="3">
                        <h3 class="candidate_name" style="color: black">{{ @$data->job->customer->name }}</h3>
                    </td>
                </tr>
                <tr>
                    <td class="text-left p-0"><b>Address</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ @$data->job->customer->address }}</td>
                </tr>
                <tr>
                    <td class="text-left p-0"><b>PHONE</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ $data->job->customer->phone }}</td>
                </tr>

                <tr>
                    <td class="text-left p-0"><b>EMAIL</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ $data->job->customer->email }}</td>
                </tr>
            </table>
        </div>

        <div id="company" class="font-size14 ">
            <table>
                <tr>
                    <td class="text-left">
                        <h2 class="name">Vehicle Information</h2>
                    </td>
                </tr>
                <tr>
                    <td class="text-left p-0"><b>REGISTRATION NO</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ $data->job->vehicle->registration_number }}</td>
                </tr>

                <tr>
                    <td class="text-left p-0"><b>ENGINE NO</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ $data->job->vehicle->engine_number }}</td>
                </tr>

                <tr>
                    <td class="text-left p-0"><b>MILEAGE:</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ $data->job->odo }}</td>
                </tr>

                <tr>
                    <td class="text-left p-0"><b>CHESIS NO:</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ $data->job->vehicle->chesis_number }}
                    </td>
                </tr>

                <tr>
                    <td class="text-left p-0"><b>BRAND / MODEL / YEAR:</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ $data->job->vehicle->brand->name }} /
                        {{ $data->job->vehicle->model->name }}
                        / {{ $data->job->vehicle->year }}
                    </td>
                </tr>
            </table>
        </div>

        <div id="" class="text-center " style="padding: 50px 30px;">
            <span class="font-size35 font-weight700 text-danger">INVOICE</span> <br>
            <span class="font-size20"> Job Card No: {{ @$data->job->job_card_no }}</span><br>
            <span class="font-size18"> Customer Copy</span>
        </div>
    </header>


    <main>
        <div>

        <table class="mb-0">
            <tr>
                {{-- <td class="text-left px-5 font-size14 font-weight500">JOB CARD NO: JOB-{{ $data->job->job_card_no}} </td> --}}
                {{-- <td class="text-center px-5 font-size18 font-weight500">JOB-{{ $job->id }}</td> --}}
                {{-- <td class="text-center px-5 font-size18 font-weight500">AN: A1802000027</td>
                    <td class="text-right px-5 font-size18 font-weight500">Barcode</td> --}}
                    {{-- <td class="text-right px-5 font-size14 font-weight500"><button type="submit" onclick="window.print()" class="btn "><i class="fas fa-save">&nbsp;</i> Print</button></td> --}}
            </tr>
        </table>

        {{-- Spare parts --}}
        <div class="">
            <div id="details" class="clearfix" style="margin-top: 10px">
                <div class="border">
                    <h2 style="font-size: 23px; font-weight: 700; padding: 15px 20px;margin-bottom: 0;border-bottom: 1px solid;">Spare Parts</h2>
                    <table class="mb-0">
                        <tbody class="">
                            <tr class="header_text">
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Code No.</b></td>
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Part Name</b></td>
                                <td class="text-right py-3 px-5 font-size20 border-bottom1"><b>Unit Price</b></td>
                                <td class="text-right py-3 px-5 font-size20 border-bottom1"><b>Quantity</b></td>
                                <td class="text-right py-3 px-5 font-size20 border-bottom1"><b>Amount</b></td>
                            </tr>
                            @php
                                $totalSparePart = 0;
                            @endphp
                            @foreach ($data->spareParts as $sp)
                                <tr>
                                    <td class="text-left py-3 px-5 font-size20 border-bottom1 font-weight500">{{ $sp->code_no }}</td>
                                    <td class="text-left py-3 px-5 font-size20 border-bottom1 font-weight500">{{ $sp->name }}</td>
                                    <td class="text-right py-3 px-5 font-size20 border-bottom1">{{ $sp->pivot->spare_part_unitprice }}</td>
                                    <td class="text-right py-3 px-5 font-size20 border-bottom1">{{ $sp->pivot->spare_part_quantity }} </td>
                                    <td class="text-right py-3 px-5 font-size20 border-bottom1" style="width:250px;"> {{ number_format($sp->pivot->spare_part_unitprice * $sp->pivot->spare_part_quantity) }} BDT</td>
                                  </tr>
                                @php
                                    $totalSparePart += $sp->pivot->spare_part_unitprice * $sp->pivot->spare_part_quantity;
                                @endphp
                            @endforeach
                            <tr>
                                <td class="px-5 py-3 text-left font-size20 font-weight500"></td>
                                <td class="px-5 py-3 text-left font-size20 font-weight500"></td>
                                <td class="px-5 py-3 text-left font-size20 font-weight500"></td>
                                <td class="px-5 py-3 text-right font-size20 font-weight500 border-bottom1">Item Total :</td>
                                <td class="px-5 py-3 text-right font-size20 font-weight500 border-bottom1" style="width:250px;"> {{ number_format($totalSparePart) }} BDT</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


         {{-- Third Party  --}}
         <div class="">
            <div id="details" class="clearfix" style="margin-top: 10px">
                <div class="border">
                    <h2 style="font-size: 23px; font-weight: 700; padding: 15px 20px;margin-bottom: 0;border-bottom: 1px solid;">Third Party Work</h2>
                    <table class="mb-0">
                        <thead>
                            <tr class="header_text">
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Description</b></td>
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Unit Price</b></td>
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Quantity</b></td>
                                <td class="text-right py-3 px-5 font-size20 border-bottom1" style="width:250px;"><b>Amount</b></td>
                            </tr>
                        </thead>
                        <tbody class="">
                            @php
                                $totalParty = 0;
                            @endphp
                            @foreach ($data->thirdParties as $tp)
                                <tr>
                                    <td class="text-left py-3 px-5 font-size20 border-bottom1 font-weight500">{{ $tp->description }}</td>
                                    <td class="text-left py-3 px-5 font-size20 border-bottom1">{{ $tp->pivot->third_party_unitprice}} </td>
                                    <td class="text-left py-3 px-5 font-size20 border-bottom1">{{ $tp->pivot->third_party_quantity}} </td>
                                    <td class="text-right py-3 px-5 font-size20 border-bottom1" style="width:250px;">{{ $tp->pivot->third_party_amount }} BDT</td>
                                </tr>
                                @php
                                    $totalParty += $tp->pivot->third_party_amount;
                                @endphp
                            @endforeach
                            <tr>
                                <td class="px-5 py-3 text-left font-size20 font-weight500"></td>
                                <td class="px-5 py-3 text-left font-size20 font-weight500"></td>
                                <td class="px-5 py-3 text-right font-size20 font-weight500 border-bottom1">Item Total :</td>
                                <td class="px-5 py-3 text-right font-size20 font-weight500 border-bottom1" style="width:250px;">{{ number_format($totalParty) }} BDT</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- service charge --}}
        <div class="">
            <div id="details" class="clearfix" style="margin-top: 10px">
                <div class="border">
                    <h2 style="font-size: 23px; font-weight: 700; padding: 15px 20px;margin-bottom: 0;border-bottom: 1px solid;">Service Charge</h2>
                    <table class="mb-0">
                        <thead>
                            <tr class="header_text">
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Services</b></td>
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Remarks</b></td>
                                <td class="text-right py-3 px-5 font-size20 border-bottom1" style="width:250px;"><b>Amount</b></td>
                            </tr>
                        </thead>
                        <tbody class="">
                            @php
                                $totalService = 0;
                            @endphp
                            @foreach ($data->serviceCharges as $serv)
                                <tr>
                                    <td class="text-left py-3 px-5 font-size20 border-bottom1 font-weight500">{{ $serv->description }}</td>
                                    <td class="text-left py-3 px-5 font-size20 border-bottom1">{{ $serv->pivot->service_charge_remarks}} </td>
                                    <td class="text-right py-3 px-5 font-size20 border-bottom1" style="width:250px;"> {{ number_format($serv->amount) }} BDT</td>
                                </tr>
                                @php
                                    $totalService += $serv->amount;
                                @endphp
                            @endforeach
                            <tr>
                                <td class="px-5 py-3 text-left font-size20 font-weight500"></td>
                                <td class="px-5 py-3 text-right font-size20 font-weight500 border-bottom1">Item Total :</td>
                                <td class="px-5 py-3 text-right font-size20 font-weight500 border-bottom1" style="width:250px;">{{ number_format($totalService) }} BDT</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>



        <div class="row">
            <div class="col-md-8 col-8">
                <div class="border">
                    <table class="mb-0">
                        <tbody class="">
                            <tr class="header_text">
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Notes</b></td>
                            </tr>

                            <tr>
                                <td class="px-5 py-3 text-left font-size20 font-weight500">
                                    @php
                                    $num = 1;
                                    @endphp
                                    @foreach (json_decode($data->note_id) as $note)
                                        @php
                                            $notes = \App\Models\Note::where('id', $note->note_id)
                                                ->where('category_id', 2)->first();
                                            echo '<strong> <p>' . $num++ . '. ' . $notes->note . '</p> </strong>';
                                        @endphp
                                    @endforeach
                                </td>
                            </tr>
                        </tbody>
                    </table><br><br><br>

                    <table class="mb-0">
                        <tbody class="">
                            <tr class="header_text">
                                <td class="text-left py-3 px-5 font-size20 border-bottom1">
                                    <b>In Word : </b>
                                    @php
                                        $total_payable1 = $totalParty + $totalSparePart + $totalService;
                                        $amt=   NumConvert::word($total_payable1);
                                        echo  strtoupper($amt);
                                    @endphp
                                    Tk Only
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-4 col-4">
                <div class="border">
                    <table class="mb-0">
                        <tbody class="">
                            <tr>
                                <td class="p-1 text-right font-size20 font-weight500  header_text" style="width:150px;">Total Bill: </td>
                                <td class="p-1 text-right font-size20 font-weight500 "> {{ number_format($totalParty + $totalSparePart + $totalService) }}</td>
                            </tr>

                            <tr>
                                <td class="p-1 text-right font-size20 font-weight500  header_text">Tax : </td>
                                <td class="p-1 text-right font-size20 font-weight500 "> 0 BDT </td>
                            </tr>

                            <tr>
                                <td class="p-1 text-right font-size20 font-weight500  header_text">VAT : </td>
                                <td class="p-1 text-right font-size20 font-weight500 "> 0 BDT</td>
                            </tr>

                            <tr>
                                <td class="p-1 text-right font-size20 font-weight500  header_text">Total
                                Payable: </td>
                                <td class="p-1 text-right font-size20 font-weight500 ">
                                    {{ number_format($totalParty + $totalSparePart + $totalService) }} BDT
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="font-size20 text-justify" style=" padding-top:2rem; padding-bottom: 2rem; text-alin:center;">
        <div class="row ">
            <div class="col">
                <p>&nbsp;{{ Auth::user()->name }}</p>
                <div>PREPARED BY</div>
            </div>
            <div class="col">
                <p>&nbsp;</p>
                CHECKED BY
            </div>
            <div class="col">
                <p>&nbsp;</p>
                APPROVED BY
            </div>

            <div class="col">
                <p>&nbsp;</p>
                Received BY
            </div>
        </div>
    </div>
    </div>



<div class="" style="page-break-before: always"></div>

{{-- Office Invoice --}}
    <div>

        <table class="mb-0" style="height: 4.5cm; position:absolute; top:-0.5cm; left:0px;">
            <thead>
                <tr>
                    <td style="width: 300px;"></td>
                    <td class="text-center px-5"></td>
                    <td class="text-center px-5 font-size20 font-weight700 "></td>
                </tr>

            </thead>
        </table>
        <header class="clearfix" style="display:flex; align-items:center;">
            <!-- {{-- <div id="logo" class="text-left"><img src="{{ asset('assets/img/logo.png') }}" alt="TOP GEAR " /></div> --}} -->
            <div id="company" class="font-size14">
                <h2 class="name">Customer Information</h2>

                <table>
                    <tr>
                        <td class="text-left p-0" colspan="3">
                            <h3 class="candidate_name" style="color: black">{{ @$data->job->customer->name }}</h3>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-left p-0"><b>Address</b></td>
                        <td class="text-left p-0 px-2">:</td>
                        <td class="text-left p-0">{{ @$data->job->customer->address }}</td>
                    </tr>
                    <tr>
                        <td class="text-left p-0"><b>PHONE</b></td>
                        <td class="text-left p-0 px-2">:</td>
                        <td class="text-left p-0">{{ $data->job->customer->phone }}</td>
                    </tr>

                    <tr>
                        <td class="text-left p-0"><b>EMAIL</b></td>
                        <td class="text-left p-0 px-2">:</td>
                        <td class="text-left p-0">{{ $data->job->customer->email }}</td>
                    </tr>
                </table>
            </div>

            <div id="company" class="font-size14 ">
                <table>
                    <tr>
                        <td class="text-left">
                            <h2 class="name">Vehicle Information</h2>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-left p-0"><b>REGISTRATION NO</b></td>
                        <td class="text-left p-0 px-2">:</td>
                        <td class="text-left p-0">{{ $data->job->vehicle->registration_number }}</td>
                    </tr>

                    <tr>
                        <td class="text-left p-0"><b>ENGINE NO</b></td>
                        <td class="text-left p-0 px-2">:</td>
                        <td class="text-left p-0">{{ $data->job->vehicle->engine_number }}</td>
                    </tr>

                    <tr>
                        <td class="text-left p-0"><b>MILEAGE:</b></td>
                        <td class="text-left p-0 px-2">:</td>
                        <td class="text-left p-0">{{ $data->job->odo }}</td>
                    </tr>

                    <tr>
                        <td class="text-left p-0"><b>CHESIS NO:</b></td>
                        <td class="text-left p-0 px-2">:</td>
                        <td class="text-left p-0">{{ $data->job->vehicle->chesis_number }}
                        </td>
                    </tr>

                    <tr>
                        <td class="text-left p-0"><b>BRAND / MODEL / YEAR:</b></td>
                        <td class="text-left p-0 px-2">:</td>
                        <td class="text-left p-0">{{ $data->job->vehicle->brand->name }} /
                            {{ $data->job->vehicle->model->name }}
                            / {{ $data->job->vehicle->year }}
                        </td>
                    </tr>
                </table>
            </div>

            <div id="" class="text-center " style="padding: 50px 30px;">
                <span class="font-size35 font-weight700 text-danger">INVOICE</span> <br>
                <span class="font-size20"> Job Card No: {{ @$data->job->job_card_no }}</span><br>
                <span class="font-size18"> Office Copy</span>
            </div>
        </header>

        <table class="mb-0">
            <tr>
                {{-- <td class="text-left px-5 font-size14 font-weight500">JOB CARD NO: JOB-{{ $data->job->job_card_no}} </td> --}}
                {{-- <td class="text-center px-5 font-size18 font-weight500">JOB-{{ $job->id }}</td> --}}
                {{-- <td class="text-center px-5 font-size18 font-weight500">AN: A1802000027</td>
                    <td class="text-right px-5 font-size18 font-weight500">Barcode</td> --}}
                    {{-- <td class="text-right px-5 font-size14 font-weight500"><button type="submit" onclick="window.print()" class="btn "><i class="fas fa-save">&nbsp;</i> Print</button></td> --}}
            </tr>
        </table>

        {{-- Spare parts --}}
        <div class="">
            <div id="details" class="clearfix" style="margin-top: 10px">
                <div class="border">
                    <h2 style="font-size: 23px; font-weight: 700; padding: 15px 20px;margin-bottom: 0;border-bottom: 1px solid;">Spare Parts</h2>
                    <table class="mb-0">
                        <tbody class="">
                            <tr class="header_text">
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Code No.</b></td>
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Part Name</b></td>
                                <td class="text-right py-3 px-5 font-size20 border-bottom1"><b>Unit Price</b></td>
                                <td class="text-right py-3 px-5 font-size20 border-bottom1"><b>Quantity</b></td>
                                <td class="text-right py-3 px-5 font-size20 border-bottom1"><b>Amount</b></td>
                            </tr>
                            @php
                                $totalSparePart = 0;
                            @endphp
                            @foreach ($data->spareParts as $sp)
                                <tr>
                                    <td class="text-left py-3 px-5 font-size20 border-bottom1 font-weight500">{{ $sp->code_no }}</td>
                                    <td class="text-left py-3 px-5 font-size20 border-bottom1 font-weight500">{{ $sp->name }}</td>
                                    <td class="text-right py-3 px-5 font-size20 border-bottom1">{{ $sp->pivot->spare_part_unitprice }}</td>
                                    <td class="text-right py-3 px-5 font-size20 border-bottom1">{{ $sp->pivot->spare_part_quantity }} </td>
                                    <td class="text-right py-3 px-5 font-size20 border-bottom1" style="width:250px;"> {{ number_format($sp->pivot->spare_part_unitprice * $sp->pivot->spare_part_quantity) }} BDT</td>
                                </tr>
                                @php
                                    $totalSparePart += $sp->pivot->spare_part_unitprice * $sp->pivot->spare_part_quantity;
                                @endphp
                            @endforeach
                            <tr>
                                <td class="px-5 py-3 text-left font-size20 font-weight500"></td>
                                <td class="px-5 py-3 text-left font-size20 font-weight500"></td>
                                <td class="px-5 py-3 text-left font-size20 font-weight500"></td>
                                <td class="px-5 py-3 text-right font-size20 font-weight500 border-bottom1">Item Total :</td>
                                <td class="px-5 py-3 text-right font-size20 font-weight500 border-bottom1" style="width:250px;">{{ number_format($totalSparePart) }} BDT</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


         {{-- Third Party  --}}
         <div class="">
            <div id="details" class="clearfix" style="margin-top: 10px">
                <div class="border">
                    <h2 style="font-size: 23px; font-weight: 700; padding: 15px 20px;margin-bottom: 0;border-bottom: 1px solid;">Third Party Work</h2>
                    <table class="mb-0">
                        <thead>
                            <tr class="header_text">
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Description</b></td>
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Unit Price</b></td>
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Quantity</b></td>
                                <td class="text-right py-3 px-5 font-size20 border-bottom1" style="width:150px;"><b>Amount</b></td>
                            </tr>
                        </thead>
                        <tbody class="">
                            @php
                                $totalParty = 0;
                            @endphp
                            @foreach ($data->thirdParties as $tp)
                                <tr>
                                    <td class="text-left py-3 px-5 font-size20 border-bottom1 font-weight500">{{ $tp->description }}</td>
                                    <td class="text-left py-3 px-5 font-size20 border-bottom1">{{ $tp->pivot->third_party_unitprice}} </td>
                                    <td class="text-left py-3 px-5 font-size20 border-bottom1">{{ $tp->pivot->third_party_quantity}} </td>
                                    <td class="text-right py-3 px-5 font-size20 border-bottom1" style="width:250px;">{{ $tp->pivot->third_party_amount }} BDT</td>
                                </tr>
                                @php
                                    $totalParty += $tp->pivot->third_party_amount;
                                @endphp
                            @endforeach
                            <tr>
                                <td class="px-5 py-3 text-left font-size20 font-weight500"></td>
                                <td class="px-5 py-3 text-left font-size20 font-weight500"></td>
                                <td class="px-5 py-3 text-right font-size20 font-weight500 border-bottom1">Item Total :</td>
                                <td class="px-5 py-3 text-right font-size20 font-weight500 border-bottom1" style="width:250px;">{{ number_format($totalParty) }} BDT</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- service charge --}}
        <div class="">
            <div id="details" class="clearfix" style="margin-top: 10px">
                <div class="border">
                    <h2 style="font-size: 23px; font-weight: 700; padding: 15px 20px;margin-bottom: 0;border-bottom: 1px solid;">Service Charge</h2>
                    <table class="mb-0">
                        <thead>
                            <tr class="header_text">
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Services</b></td>
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Remarks</b></td>
                                <td class="text-right py-3 px-5 font-size20 border-bottom1" style="width:150px;"><b>Amount</b></td>
                            </tr>
                        </thead>
                        <tbody class="">
                            @php
                                $totalService = 0;
                            @endphp
                            @foreach ($data->serviceCharges as $serv)
                                <tr>
                                    <td class="text-left py-3 px-5 font-size20 border-bottom1 font-weight500">{{ $serv->description }}</td>
                                    <td class="text-left py-3 px-5 font-size20 border-bottom1">{{ $serv->pivot->service_charge_remarks}} </td>
                                    <td class="text-right py-3 px-5 font-size20 border-bottom1" style="width:250px;">{{ number_format($serv->amount) }} BDT</td>
                                </tr>
                                @php
                                    $totalService += $serv->amount;
                                @endphp
                            @endforeach
                            <tr>
                                <td class="px-5 py-3 text-left font-size20 font-weight500"></td>
                                <td class="px-5 py-3 text-right font-size20 font-weight500 border-bottom1">Item Total :</td>
                                <td class="px-5 py-3 text-right font-size20 font-weight500 border-bottom1" style="width:250px;">{{ number_format($totalService) }} BDT</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>



        <div class="row">
            <div class="col-md-8 col-8">
                <div class="border">
                    <table class="mb-0">
                        <tbody class="">
                            <tr class="header_text">
                                <td class="text-left py-3 px-5 font-size20 border-bottom1"><b>Notes</b></td>
                            </tr>

                            <tr>
                                <td class="px-5 py-3 text-left font-size20 font-weight500">
                                    @php
                                    $num = 1;
                                    @endphp
                                    @foreach (json_decode($data->note_id) as $note)
                                        @php
                                            $notes = \App\Models\Note::where('id', $note->note_id)
                                                ->where('category_id', 2)
                                                ->first();
                                            echo '<strong> <p>' . $num++ . '. ' . $notes->note . '</p> </strong>';
                                        @endphp
                                    @endforeach
                                </td>
                            </tr>
                        </tbody>
                    </table><br><br><br>

                    <table class="mb-0">
                        <tbody class="">
                            <tr class="header_text">
                                <td class="text-left py-3 px-5 font-size20 border-bottom1">
                                    <b>In Word : </b>
                                    @php
                                        $total_payable2 = $totalParty + $totalSparePart + $totalService;
                                        $amt=   NumConvert::word($total_payable2);
                                        echo  strtoupper($amt);
                                    @endphp
                                    Tk Only
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-4 col-4">
                <div class="border">
                    <table class="mb-0">
                        <tbody class="">
                            <tr>
                                <td class="p-1 text-right font-size20 font-weight500  header_text" style="width:150px;">Total Bill: </td>
                                <td class="p-1 text-right font-size20 font-weight500 "> {{ number_format($totalParty + $totalSparePart + $totalService) }} BDT</td>
                            </tr>

                            <tr>
                                <td class="p-1 text-right font-size20 font-weight500  header_text">Tax : </td>
                                <td class="p-1 text-right font-size20 font-weight500 "> 0 BDT</td>
                            </tr>

                            <tr>
                                <td class="p-1 text-right font-size20 font-weight500  header_text">VAT : </td>
                                <td class="p-1 text-right font-size20 font-weight500 "> 0 BDT</td>
                            </tr>

                            <tr>
                                <td class="p-1 text-right font-size20 font-weight500  header_text">Total
                                Payable: </td>
                                <td class="p-1 text-right font-size20 font-weight500 ">
                                    {{ number_format($totalParty + $totalSparePart + $totalService) }} BDT
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <div class="font-size20 text-justify" style=" padding-top:2rem; padding-bottom: 2rem; text-alin:center;">
            <div class="row ">
                <div class="col">
                    <p>&nbsp;{{ Auth::user()->name }}</p>
                    <div>PREPARED BY</div>
                </div>
                <div class="col">
                    <p>&nbsp;</p>
                    CHECKED BY
                </div>
                <div class="col">
                    <p>&nbsp;</p>
                    APPROVED BY
                </div>

                <div class="col">
                    <p>&nbsp;</p>
                    Received BY
                </div>
            </div>
        </div>

    </div>

    </main>
</body>


</html>


