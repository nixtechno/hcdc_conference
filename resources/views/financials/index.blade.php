@extends('layouts.master')
@section('project')
{{$projects->eventcode}}
@endsection
@section('content')
        <div class="page-content">
          <div class="header">
            <h2><strong>All Payments</strong>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li class="active">Financials</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <table class="table table-striped p-t-0 data-table" style="border: 1px solid #ccc;">
                <thead>
                  <tr>
                    <th  style="text-transform: capitalize;">#</th>
                    <th style="text-transform: capitalize;">Code</th>
                    <th  style="text-transform: capitalize;">Name</th>
                    <th  style="text-transform: capitalize;">Email</th>
                    <th  style="text-transform: capitalize;">Currency</th>
                    <th  style="text-transform: capitalize;">Amount</th>
                    <th  style="text-transform: capitalize;">Bank</th>
                    <th  style="text-transform: capitalize;">Payment Channel</th>
                    <th  style="text-transform: capitalize;">Gateway Response</th>
                    <th  style="text-transform: capitalize;">payment Date</th>
                    <th  style="text-transform: capitalize;">Approve</th>
                  </tr>
                </thead>
                <tbody>                      
                </tbody>
              </table>
            </div>
          </div>
        </div>



        
<script type="text/javascript">
function numberFormat(number, decimals = 2, decimalSeparator = '.', thousandsSeparator = ',') {
    number = parseFloat(number);

    if (isNaN(number) || !isFinite(number)) {
        return NaN;
    }

    decimals = Math.max(0, ~~decimals);

    var roundedNumber = Math.pow(10, decimals);
    var roundedValue = Math.round(number * roundedNumber) / roundedNumber;
    var parts = roundedValue.toFixed(decimals).toString().split('.');

    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousandsSeparator);

    return parts.join(decimalSeparator);
}

  $(function () {
     
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
    });
    
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('transactions.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'tracking_code', name: 'tracking_code'},
            {data: 'firstname', name: 'firstname',render:function(data, type, row){return row.firstname +" "+row.lastname}},
            {data: 'email', name: 'email'},
            {data: 'currency', name: 'currency'},
            {data: 'amount', name: 'amount',render:function(data, type, row){return "<span class='c-red'><b>" + row.amount + "</b></span>"}},
            // {
            //     data: 'amount',
            //     name: 'amount',
            //     render: function (data, type, row) {
            //         // Format the "amount" using numberFormat function
            //         var formattedAmount = numberFormat(row.amount, 2, '.', ',');

            //         return "<span class='c-red'><b>" + formattedAmount + "</b></span>";
            //     }
            // },
            {data: 'bank', name: 'bank'},
            {data: 'paymentchannel', name: 'paymentchannel'},
            {data: 'gatewayresponse', name: 'gatewayresponse'},
            {data: 'created_at', name: 'created_at'},
            // {
            //     // Add a new column for the approve button
            //     targets: -1,
            //     data: null,
            //     orderable: false,
            //     render: function (data, type, row, meta) {
            //         return '<a href="approve/' + row.tracking_code + '/payment" class="btn btn-primary" data-id="' + row.id + '">Approve</a>';
            //     }
            // }
            {
                // Add a new column for the approve button
                targets: -1,
                data: null,
                orderable: false,
                render: function (data, type, row, meta) {
                    return `
                        <form action="{{route('approvePayment')}}" method="POST">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="tracking_code" value="${row.tracking_code}">
                            <input type="hidden" name="amount" value="${row.amount}">
                            <input type="hidden" name="receipt" value="${row.references}">
                            <input type="hidden" name="currency" value="${row.currency}">
                            <input type="hidden" name="bank" value="${row.bank}">
                            <button type="submit" class="btn btn-primary" onclick="return confirm('sure you want to approve this tranaction?')">Approve</button>
                        </form>
                    `;
                }
            }
        ]
    });
  });
</script>
@endsection