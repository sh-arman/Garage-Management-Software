@extends('layouts.main')

@section('title', 'Job Card Lists | Top Gear Auto Service BD Ltd')

@section('content')
<div class="card-header">
    <h4>2. Spare Part's</h4>
    <div class="card-header-action">
        {{-- <button type="button" class="btn btn-success" data-toggle="modal" data-target=".SparePartsModal">
            <i class="fas fa-plus">&nbsp;</i> Create Spare Parts
        </button> --}}
        <button type="button" class="btn btn-primary addRow">
            <i class="fas fa-plus">&nbsp;</i>Add
        </button>
    </div>
</div>
<div class="card-body">
    <table class="table">
        <tbody class="tbody_custom">
            <tr class="SparePartSelect" id="SparePartSelectID">
                <td>
                    <select name="spare_part_id[]" class="form-control">
                        <option value="" selected disabled>Select Spare Part</option>
                        @foreach ($customers as $sparePart)
                            <option value="{{ $sparePart->id }}_{{ $sparePart->price }}">
                                {{ $sparePart->name }}</option>
                        @endforeach
                    </select>
                </td>
                <td><input name="spare_part_quantity[]" type="text" class="form-control" onkeyup="calCulateTotal(this)" placeholder="QTY"></td>
                <td><input name="spare_part_unitprice[]" type="text" class="form-control unitPrice" placeholder="Unite Price"></td>
                <td><input name="spare_part_amount[]" type="text" class="form-control amount" placeholder="Amount"></td>
                <td><input name="spare_part_remarks[]" type="text" class="form-control" placeholder="Remarks"></td>
                <td class="col-1">
                    <button type="button" class="btn btn-warning form-control removeServiceCharge">
                        <i class="fas fa-trash-alt ">&nbsp;</i>
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
</div>

@endsection

@section('js')
<script>
//Spare Parts
        $('.addRow').on('click', function() {
            addRow();
        });
        $('tbody').on('click', '.removeRow', function() {
            $(this).parent().parent().remove();
        });

        function addRow() {
            $('#SparePartSelectID').clone().removeAttr('id').appendTo('.tbody_custom');
        }
    </script>

@endsection
