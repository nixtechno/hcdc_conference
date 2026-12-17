@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong class="m-10">Badge Log</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li class="active">Badge Log</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
                  
                  <table class="table table-striped data-table p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                      <tr>
                        {{-- <th style="width:">S/N</th> --}}
                        <th  style="text-transform: capitalize;">Name</th>
                        <th  style="text-transform: capitalize;">Issued By</th>
                        <th  style="text-transform: capitalize;">Print Date</th>
                        {{-- <th  style="text-transform: capitalize;">Activity</th> --}}
                      </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot>
                     <tr>
                        {{-- <th style="width:">S/N</th> --}}
                        <th  style="text-transform: capitalize;">Name</th>
                        <th  style="text-transform: capitalize;">Issued By</th>
                        <th  style="text-transform: capitalize;">Print Date</th>
                        {{-- <th  style="text-transform: capitalize;">Activity</th> --}}
                      </tr>
                    </tfoot> 
                  </table>
                <!-- </div> -->
              <!-- </div> -->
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
        ajax: "{{ route('btch.index') }}",
        columns: [
            // {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'firstname', name: 'firstname',render:function(data, type, row){
    return "<br><a href='/profiles/"+ row.profile_id +"'>" + row.title +" "+ row.firstname +" "+row.lastname + 
    "</a></p>"
  }},
            {data: 'name', name: 'name'},
            {data: 'created_at', name: 'created_at'},
            // {data: 'name', name: 'name'},
        ]
    });
     
  
  });
</script>
           @endsection