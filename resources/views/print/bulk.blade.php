@extends('layouts.master')

@section('content')
<div class="page-content">
    <div class="header">
      <h2><strong class="m-10">Bulk Printing</strong></h2>
    </div>
    <div class="row">
        <div class="col-md-12">
            <table class="table data-table table-striped p-t-0" style="border: 1px solid #ccc;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Organisaton</th>
                                        <th>Profiles</th>
                                        <th width="100px">Action</th>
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
   
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
          url: "{{ route('bulk.print') }}",
          data: function (d) {
                d.email = $('.searchEmail').val(),
                d.search = $('input[type="search"]').val()
            }
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'organisation', name: 'organisation'},
            {data: 'number_profiles', name: 'number_profiles'},
            {data: 'organisation', name: 'organisation',render:function(data, type, row){
              return "<a class='btn btn-primary btn-xs' target='_blank' href='printBulk/" + row.organisation +"'><i class='fa fa-qrcode'></i>Print Bulk Badges</a>"
  }},
        ]
    });
   
    $(".searchEmail").keyup(function(){
        table.draw();
    });
  
  });
</script>
@endsection
