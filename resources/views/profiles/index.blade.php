@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong class="m-10">Active Profiles</strong>
            <!--<a href="javascript:void(0)" id="createNewProduct" class="btn btn-dark btn-square m-b-0">New</a>-->
            </h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li class="active">Profiles</li>
              </ol>
            </div>
          </div>
  
		 <form id="customSearchForm" onsubmit="return false;" class="form-inline">
            <div class="form-group" style="width: 60%">
              <input type="text" class="form-control" id="searchEmail" style="width: 100%" placeholder="Enter text to Search ...">
            </div>
            <button id="searchButton" type="button" style="margin-top: 8px;width: 20%" class="btn btn-default">Search</button>
          </form>
  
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
                  <th style="text-transform: capitalize;">Position</th>
                  <th style="text-transform: capitalize;">Attendee Type</th>
                  <th style="text-transform: capitalize;">Organisation</th>
                  <th style="text-transform: capitalize;">Code</th>
                  <th style="text-transform: capitalize;">Badge Count</th>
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
                  <th style="text-transform: capitalize;">Position</th>
                  <th style="text-transform: capitalize;">Attendee Type</th>
                  <th style="text-transform: capitalize;">Organisation</th>
                  <th style="text-transform: capitalize;">Code</th>
                  <th style="text-transform: capitalize;">Badge Count</th>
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
        dom: 'lrtip',
        ajax: {
            url: "{{ route('profile.index') }}",
            data: function (d) {
            	d.email = $('input[type="search"]').val();
              	d.search = $('#searchEmail').val();
              	//d.search = $('input[type="search"]').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex' },
            { 
              data: 'firstname', 
              name: 'firstname',
              render: function(data, type, row) {
                  return "<br><a href='/reg/profiles/" + row.id + "'>" + row.firstname + " " + row.lastname +
                         "</a><br> <p class='width-100p'><small><a href='/reg/profiles/" + row.id +
                         "'>View</a> | <a class='c-red deleteProduct' href='/reg/profile_p/" + row.id + 
                         "' onclick='return confirm(\"Confirm Delete?\")' data-id='" + row.id +
                         "' data-original-title='Delete'><i>Delete</i></a></small></p><br>";
              }
            },
            { data: 'email', name: 'email' },
            { data: 'position', name: 'position' },
            { data: 'type', name: 'type' },
            { data: 'organisation', name: 'organisation' },
            { data: 'tracking_code', name: 'tracking_code' },
            { data: 'badge_count', name: 'badge_count' },
            { data: 'created_at', name: 'created_at' },
        ]
    });

    $("#searchButton").on("click", function() {
        table.draw();
    });
    
    $('#searchEmail').on('keyup',function(){
      var emptyVal = $(this).val();
      if(emptyVal == null || emptyVal == ""){
        table.draw();
      }
    })

    // Delete handler remains unchanged
    $('body').on('click', '.deleteProduct', function () {
        var profile_id = $(this).data("id");
        var token = $("meta[name='csrf-token']").attr("content");
        if (confirm("Are you sure you want to delete?")) {
            $.ajax({
                url: "reg/profiles/" + profile_id,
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
        }
    });
});
</script>

           @endsection