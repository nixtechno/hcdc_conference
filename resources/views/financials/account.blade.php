@extends('layouts.account')

@section('content')
        <div class="page-content">
          <div class="header">
            <h2><strong>All Financial Transactions</strong>   <a href="{{url('confirm_temp')}}" class="btn btn-dark btn-square m-b-0">Confirm Payments</a>
            <!--<a class="btn btn-success btn-square m-b-0" href="{{ route('texport') }}">Export Financials</a></h2>-->
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">ACCOUNTS</a></li>
                <li class="active">Financials</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
              <table class="table table-striped p-t-0 data-table" style="border: 1px solid #ccc;">
                <thead>
                  <tr>
                    <th  style="text-transform: capitalize;">S/N</th>
                    <th style="text-transform: capitalize;">Code</th>
                    <th  style="text-transform: capitalize;">Name</th>
                    <th  style="text-transform: capitalize;">Email</th>
                    <th  style="text-transform: capitalize;">Currency</th>
                    <th  style="text-transform: capitalize;">Amount</th>
                    <th  style="text-transform: capitalize;">Bank</th>
                    <th  style="text-transform: capitalize;">Payment Channel</th>
                    <th  style="text-transform: capitalize;">Gateway Response</th>
                    <th  style="text-transform: capitalize;">payment Date</th>
                  </tr>
                </thead>
                <tbody>                      
                </tbody>
              </table>
            </div>
          </div>
        </div>



        
        <script type="text/javascript">
  $(function () {
     
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
    });
    
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('acct.confirm') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'tracking_code', name: 'tracking_code'},
            {data: 'firstname', name: 'firstname',render:function(data, type, row){return row.firstname +" "+row.lastname}},
            {data: 'email', name: 'email'},
            {data: 'currency', name: 'currency'},
            {data: 'amount', name: 'amount',render:function(data, type, row){return "<span class='c-red'><b>" + "&#8358;" + row.amount + "</b></span>"}},
            {data: 'bank', name: 'bank'},
            {data: 'paymentchannel', name: 'paymentchannel'},
            {data: 'gatewayresponse', name: 'gatewayresponse'},
            {data: 'created_at', name: 'created_at'},
        ]
    });
  });
</script>
@endsection