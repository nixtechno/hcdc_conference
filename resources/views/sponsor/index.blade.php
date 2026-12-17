@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong class="m-10">Sponsors/Partners</strong> <a href="{{url('/sponsors/create')}}" class="btn btn-dark btn-square m-b-0">New</a></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIES CONFERENCE</a></li>
                <li class="active">Sponsors</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-lg-12">
                  <p class="width-100p"><a href="#">All({{$count}}) </a>
                    | <a href="{{url('sponsors_trash')}}"> Trash({{$tcount}})</a>
                    </p>
                  <table class="table table-striped data-table p-t-0" style="border: 1px solid #ccc;">
                    <thead>
                      <tr>
                        <th style="width:" class="unseen text-center">S/N</th>
                        <th  style="text-transform: capitalize;">Title</th>
                        <th  style="text-transform: capitalize;">Company's Rep</th>
                        <th  style="text-transform: capitalize;">Sales Rep</th>
                        <th  style="text-transform: capitalize;">Categories</th>
                        <th  style="text-transform: capitalize;">Date</th>
                      </tr>
                    </thead>
                    <tbody>
                    </tbody>
                    <tfoot>
                      <tr>
                        <th style="width:" class="unseen text-center">S/N</th>
                        <th  style="text-transform: capitalize;">Title</th>
                        <th  style="text-transform: capitalize;">Company's Rep</th>
                        <th  style="text-transform: capitalize;">Sales Rep</th>
                        <th  style="text-transform: capitalize;">Categories</th>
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
        ajax: "{{ route('spon.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
             {data: 'company_name', name: 'company_name',render:function(data, type, row){
    return "<a href='/sponsors/"+ row.id +"'>" + row.company_name +
    "</a><br> <p class='width-100p'><small><a href='/sponsors/"+ row.id +
    "'>View</a> | <a class='c-red deleteProduct' href='javascript:void(0)' data-toggle='tooltip' data-id='"+row.id+
    "' data-original-title='Delete'><i>Delete</i></a> | <small><a href='/sponsors/"+ row.id +
    "/edit'>Edit</a></small></p>"
  }},
            {data: 'cperson', name: 'cperson'},
            {data: 'sperson', name: 'sperson'},
            {data: 'category', name: 'category'},
            {data: 'created_at', name: 'created_at'},
        ]
    });
     
    
    
    $('body').on('click', '.deleteProduct', function () {
     
        var sponsor_id = $(this).data("id");
        var token = $("meta[name='csrf-token']").attr("content");
        confirm("Are You sure want to delete!");
      
        $.ajax({
            url: "sponsors/"+sponsor_id,
            type: "DELETE",
            data: {
            "sponsor_id": sponsor_id,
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