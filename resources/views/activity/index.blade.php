@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong>Activity Log</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li class="active">Activity Logs</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
                  <table class="table table-striped data-table p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                      <tr>
                        {{-- <th>S/N</th> --}}
                        <th  style="text-transform: capitalize;">User</th>
                        <th  style="text-transform: capitalize;">Activity</th>
                        <th  style="text-transform: capitalize;">Date</th>
                      </tr>
                    </thead>
                    <tbody> </tbody>
                    <tfoot>
                     <tr>
                        {{-- <th>S/N</th> --}}
                        <th  style="text-transform: capitalize;">User</th>
                        <th  style="text-transform: capitalize;">Activity</th>
                        <th  style="text-transform: capitalize;">Date</th>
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
        ajax: "{{ route('ative.index') }}",
        columns: [
            // {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'name', name: 'name'},
            {data: 'activity', name: 'activity'},
            {data: 'time', name: 'time'},
        ]
    });
     
  
  });
</script>
           @endsection