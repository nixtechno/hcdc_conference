@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong>ATTENDANCE</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIES 2022</a></li>
                <li class="active">Attendance</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">    
              <div class="row">
                <div class="col-md-4"></div>
                <div class="col-md-4">
                  <!--<div class="form-group">-->
                  <!--  <label><strong>Category :</strong></label>-->
                  <!--  <select id='status' class="form-control" style="width: 100%">-->
                  <!--    <option value="">--Select Category--</option>-->
                  <!--    <option value="1">General</option>-->
                  <!--    <option value="2">Plenary</option>-->
                  <!--    <option value="3">HMSPR</option>-->
                  <!--  </select>-->
                  <!--</div>-->
                </div>
                </div>
              </div>
              <p class="width-100p"> All({{$count}})</a></p>
            <table class="table table-striped data-table p-t-0" style="border: 1px solid #ccc;">
                <thead>
                  <tr>
                    
                    <th style="text-transform: capitalize;">Full Name</th>
                    <th style="text-transform: capitalize;">Email</th>
                    <th style="text-transform: capitalize;">Attendee Type</th>
                    <th style="text-transform: capitalize;">Organisation</th>
                    <th style="text-transform: capitalize;">Date</th>
                    <th style="text-transform: capitalize;">Category</th>
                  </tr>
                </thead>
              <tbody>
              </tbody>
            </table>
                <!-- </div> -->
              <!-- </div> -->
            </div>
          </div>
        </div>
           

<script type="text/javascript">
  $(function () {
      
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
          url: "{{ route('attnd.index') }}",
          data: function (d) {
                d.status = $('#status').val(),
                d.search = $('input[type="search"]').val()
            }
        },
        columns: [
            // {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'firstname', name: 'firstname',render:function(data, type, row){
             return "<a href='/profiles/"+ row.id +"'> "+ row.firstname +" "+row.lastname + 
             "</a><br><br>"
              }},
            {data: 'email', name: 'email'},
            {data: 'type', name: 'type'},
            {data: 'organisation', name: 'organisation'},
            {data: 'time', name: 'time'},
            {data: 'status', name: 'status'},
        ]
    });
  
    $('#status').change(function(){
        table.draw();
    });
      
  });
</script>
@endsection