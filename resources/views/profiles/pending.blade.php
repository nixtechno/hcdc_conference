@extends('layouts.master')
@section('content')
<div class="page-content">
<div class="header">
            <h2><strong class="m-10">Pending Profiles</strong></h2>
            <a class="btn btn-success btn-square m-b-0" href="{{ route('pexport') }}">Export Pending Profiles</a>
    
          </div>
          <div class="row">
              
            <div class="col-lg-12"> 
             <div class="row">
                 
                <div class="col-md-2"></div>
                <div class="col-md-6">
                  {{-- <div class="form-group"> --}}
                    {{-- <input type="text" style="border: 1px solid" name="email" class="form-control searchEmail" placeholder="Search for Email Only..."> --}}
                  {{-- </div> --}}
                </div>
                </div>
              </div>
              <table class="table table-striped data-table p-t-0" style="border: 1px solid #ccc;">
                <thead>
                <tr>
                  <th style="text-transform: capitalize;">S/N</th>
                  <th style="text-transform: capitalize;">Full Name</th>
                  <th style="text-transform: capitalize;">Email</th>
                  <th style="text-transform: capitalize;">Phone Number</th>
                  <th style="text-transform: capitalize;">Attendee Type</th>
                  <th style="text-transform: capitalize;">Organisation</th>
                  <th style="text-transform: capitalize;">Code</th>
                  <th style="text-transform: capitalize;">Date</th>
                </tr>
                </thead>
                <tbody>
                </tbody>
                <tfoot>
                  <tr>
                  <th style="text-transform: capitalize;">S/N</th>
                  <th style="text-transform: capitalize;">Full Name</th>
                  <th style="text-transform: capitalize;">Email</th>
                  <th style="text-transform: capitalize;">Phone Number</th>
                  <th style="text-transform: capitalize;">Attendee Type</th>
                  <th style="text-transform: capitalize;">Organisation</th>
                  <th style="text-transform: capitalize;">Code</th>
                  <th style="text-transform: capitalize;">Date</th>
                </tr>
                </tfoot>
            </table>
          </div>
        </div>
        <div class="modal fade" id="ajaxModel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modelHeading"></h4>
            </div>
            <div class="modal-body">
                <form id="productForm" name="productForm" class="form-horizontal">
                   <input type="" name="product_id" id="product_id">
                    <div class="form-group">
                        <label for="name" class="col-sm-2 control-label">Name</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" value="" maxlength="50" required="">
                        </div>
                    </div>
     
                    <div class="form-group">
                        <label class="col-sm-2 control-label">Details</label>
                        <div class="col-sm-12">
                            <textarea id="detail" name="detail" required="" placeholder="Enter Details" class="form-control"></textarea>
                        </div>
                    </div>
      
                    <div class="col-sm-offset-2 col-sm-10">
                     <button type="submit" class="btn btn-primary" id="saveBtn" value="create">Save changes
                     </button>
                    </div>
                </form>
            </div>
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
          url: "{{ route('temp.index') }}",
          data: function (d) {
                d.email = $('.searchEmail').val(),
                d.search = $('input[type="search"]').val()
            }
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
             {data: 'firstname', name: 'firstname',render:function(data, type, row){
    return "<span>"+ row.firstname +" "+row.lastname + 
    "</span>"
  }},
            {data: 'email', name: 'email'},
            {data: 'contactnumber', name: 'contactnumber'},
            {data: 'type', name: 'type'},
            {data: 'organisation', name: 'organisation'},
            {data: 'tracking_code', name: 'tracking_code'},
            {data: 'created_at', name: 'created_at'},
            // {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });
   
    $(".searchEmail").keyup(function(){
        table.draw();
    });
     
    
    
    $('body').on('click', '.deleteProduct', function () {
     
        var profile_id = $(this).data("id");
        var token = $("meta[name='csrf-token']").attr("content");
        confirm("Are You sure want to delete!");
      
        $.ajax({
            url: "profiles/"+profile_id,
            type: "DELETE",
            data: {
            "profile_id": profile_id,
            "_token": token,
        },
            success: function (data) {
                table.draw();
            },
            error: function (data) {
                console.log('Error:', data);
            }
        });
    });
     
  });
</script>

           @endsection