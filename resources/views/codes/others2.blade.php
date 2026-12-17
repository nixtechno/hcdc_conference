@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong>Generated Codes</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIES 2022</a></li>
                <li class="active">other Codes</li>
              </ol>
            </div>
          </div>
          <div class="row">
            
            <div class="col-lg-12">
                <h4 class="width-100p">Generated Codes</h4>
                <!--<table class="table table-striped">-->
                <table class="table table-striped data-table p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                        <tr>
                        <th style="text-transform: capitalize;">S/N</th>
                        <th style="text-transform: capitalize;">Generated Code</th>
                        <th style="text-transform: capitalize;">Category</th>
                        <th style="text-transform: capitalize;">Quantity</th>
                        <!--<th style="text-transform: capitalize;">Actioned By</th>-->
                        <th style="text-transform: capitalize;">Date</th>
                        <th style="text-transform: capitalize;"></th>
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
        ajax: {
          url: "{{ route('code.king') }}",
          data: function (d) {
                d.email = $('.searchEmail').val(),
                d.search = $('input[type="search"]').val()
            }
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'generated_code', name: 'generated_code'},
            {data: 'type', name: 'type'},
            {data: 'qty', name: 'qty'},
            // {data: 'name', name: 'name'},
            {data: 'created_at', name: 'created_at'},
            {data: 'id', name: 'id',render:function(data, type, row){return "<a href='/profiles/"+ row.id +"'>Edit</a>" }},
        ]
    });
     
  });
</script>
    @endsection