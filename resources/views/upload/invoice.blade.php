@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong class="m-10">Invoice Upload</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIES 2022</a></li>
                <li class="active">Uploads</li>
              </ol>
            </div>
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
                  <th style="text-transform: capitalize;">File</th>
                  <th style="text-transform: capitalize;">Size</th>
                </tr>
                </thead>
                <tbody>
                </tbody>
                <tfoot>
                  <tr>
                  <th style="text-transform: capitalize;">S/N</th>
                  <th style="text-transform: capitalize;">File</th>
                  <th style="text-transform: capitalize;">Size</th>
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
          url: "{{ route('upload.invoice') }}",
          data: function (d) {
                d.email = $('.searchEmail').val(),
                d.search = $('input[type="search"]').val()
            }
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'title', name: 'title',render:function(data, type, row){return "<a target='_blank' href='{{asset('assets/uploads/invoice/') }}/"+ row.title + " '>"+ row.title + "</a>"}},
            {data: 'size', name: 'size',render:function(data, type, row){return row.size + "MB"}},
        ]
    });
   
    $(".searchEmail").keyup(function(){
        table.draw();
    });
     
    
     
  });
</script>

           @endsection