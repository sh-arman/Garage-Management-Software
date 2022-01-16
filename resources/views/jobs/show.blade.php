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

<body onload="window.print();">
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
                        <h3 class="candidate_name" style="color: black">{{ @$data->customer->name }}</h3>
                    </td>
                </tr>
                <tr>
                    <td class="text-left p-0"><b>Address</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ @$data->customer->address }}</td>
                </tr>
                <tr>
                    <td class="text-left p-0"><b>PHONE</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ $data->customer->phone }}</td>
                </tr>

                <tr>
                    <td class="text-left p-0"><b>EMAIL</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ $data->customer->email }}</td>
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
                    <td class="text-left p-0">{{ $data->vehicle->registration_number }}</td>
                </tr>

                <tr>
                    <td class="text-left p-0"><b>ENGINE NO</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ $data->vehicle->engine_number }}</td>
                </tr>

                <tr>
                    <td class="text-left p-0"><b>MILEAGE:</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ $data->odo }}</td>
                </tr>

                <tr>
                    <td class="text-left p-0"><b>CHESIS NO:</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ $data->vehicle->chesis_number }}
                    </td>
                </tr>

                <tr>
                    <td class="text-left p-0"><b>BRAND / MODEL / YEAR:</b></td>
                    <td class="text-left p-0 px-2">:</td>
                    <td class="text-left p-0">{{ $data->vehicle->brand->name }} /
                        {{ $data->vehicle->model->name }}
                        / {{ $data->vehicle->year }}
                    </td>
                </tr>
            </table>
        </div>

        <div id="" class="text-center " style="padding: 50px 30px;">
            <span class="font-size35 font-weight700 text-danger">JOB CARD</span> <br>
            <span class="font-size20"> Job Card No: {{ @$data->job_card_no }}</span>
        </div>
    </header>


    <main>
        <!-- {{-- Job Nature --}} -->
        <div class="">
            <div id="details" class="clearfix" style="margin-top: 10px">
                <div class="border">
                    <h2 style="font-size: 23px; font-weight: 700; padding: 15px 20px;margin-bottom: 0;border-bottom: 1px solid;">
                        Job Nature</h2>
                    <table class="mb-0">
                        <tbody class="">
                            {{-- <tr class="header_text">
                                    <td class="text-left py-3 px-5 font-size16 border-bottom1"><b>Code No.</b></td>
                                    <td class="text-left py-3 px-5 font-size16 border-bottom1"><b>Part Name</b></td>
                                    <td class="text-right py-3 px-5 font-size16 border-bottom1"><b>Unit Price</b></td>
                                    <td class="text-right py-3 px-5 font-size16 border-bottom1"><b>Quantity</b></td>
                                    <td class="text-right py-3 px-5 font-size16 border-bottom1"><b>Amount</b></td>
                                </tr> --}}
                            @foreach (json_decode($data->job_nature_id) as $nature_id)
                            @php
                            $job_nature = \App\Models\JobNature::where('id', $nature_id->job_nature_id)->first();
                            echo '<span class="h5" style="margin-bottom:5px; margin-left: 5px; padding: 5px;">' . $job_nature->name . '</span>' . ',';
                            @endphp
                            @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Third Party --}}
        <div>
            <div id="details" class="clearfix" style="margin-top: 10px">
                <div class="border pagebreak">
                    <h2 style="font-size: 23px; font-weight: 700; padding: 5px;margin-bottom: 0;border-bottom: 1px solid;">
                        Complains</h2>
                    <table class="mb-0">
                            <thead>
                                <tr class="header_text">
                                    <td class="text-left py-3 px-3 font-size16 border-bottom1"><b>Category</b></td>
                                    <td class="text-left py-3 px-3 font-size16 border-bottom1"><b>Sub Category</b></td>
                                    <td class="text-left py-3 px-3 font-size16 border-bottom1"><b>Remarks</b></td>
                                </tr>
                            </thead>

                            @foreach ($data->complains as $c)
                            <tr>
                                {{-- <th scope="row">1</th> --}}
                                <td class="text-left py-3 px-3  font-size20 border-bottom1">
                                    {{ $c->complainSubCategory->complainCategory->name }}
                                </td>
                                <td class="text-left py-3 px-3  font-size20 border-bottom1">
                                    {{ $c->complainSubCategory->name }}
                                </td>
                                <td class="text-left py-3 px-3  font-size20 border-bottom1">{{ $c->remarks }}
                                </td>
                            </tr>
                            @endforeach
                    </table>
                </div>
            </div>
        </div>




        <div class="row">
            <div class="col-md-12 col-12">
                <div class="border">
                    <table class="mb-0">
                        <tbody class="">
                            <tr class="header_text">
                                <td class= "text-left py-3 px-5 font-size16 border-bottom1"><b>Notes</b></td>
                            </tr>
                            <tr>
                                <td class="px-5 py-3 text-left font-size18 font-weight500">
                                    @php
                                        $num = 1;
                                    @endphp
                                    {{-- @if (is_null($data->note_id))
                                        No Notes
                                    @else --}}

                                       @foreach (json_decode($data->note_id) as $note)
                                            @php
                                            $notes = \App\Models\Note::where('id', $note->note_id)->where('category_id', 1)->first();
                                            echo '<p>' . $num++ . '. ' . $notes->note . '</p>';
                                            @endphp
                                        @endforeach
                                    {{-- @endif --}}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <div class="font-size22 text-justify" style=" padding-top:2rem; padding-bottom: 2rem; text-align:center;">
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
    </main>

</body>

</html>
<!-- General JS Scripts -->
<script src="{{ asset('assets/js/app.min.js') }}"></script>
<script type="text/javascript">

    // const recids = document.querySelectorAll('.rec_idd');

    // let recno = 0;
    // let recid = '';

    // Array.from(recids).forEach(rec_block => {
    //     recid = rec_block.getAttribute('data-recid')
    //     recno = rec_block.getAttribute('data-recno')

    //     if (parseInt(recno) == 15) {
    //         $('#rec_idd'+recno).css({'margin-top':'200px'})
    //     }
    //     if (parseInt(recno) != 15) {

    //         $('#rec_idd'+recno).parent().parent().remove();

    //     }

    // });
</script>
