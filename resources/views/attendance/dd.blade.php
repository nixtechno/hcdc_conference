<!DOCTYPE html>
<html>
<head>
    <title>Custom filter/Search with Laravel Datatables Example</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
    <link href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>  
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
    <script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>
</head>
<body>
  
<div class="container">
    <h1>Custom filter/Search with Laravel Datatables Example</h1>
   
    <input type="text" name="email" class="form-control searchEmail" placeholder="Search for Email Only...">
    <br>
   
    <table class="table table-striped data-table p-t-0" style="border: 1px solid #ccc;">
                <thead>
                <tr>
                  <th style="text-transform: capitalize;">S/N</th>
                  <th style="text-transform: capitalize;">Full Name</th>
                  <th style="text-transform: capitalize;">Email</th>
                  <th style="text-transform: capitalize;">Attendee Type</th>
                  <th style="text-transform: capitalize;">Organisation</th>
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
                  <th style="text-transform: capitalize;">Attendee Type</th>
                  <th style="text-transform: capitalize;">Organisation</th>
                  <th style="text-transform: capitalize;">Badge Count</th>
                  <th style="text-transform: capitalize;">Date</th>
                </tr>
                </tfoot>
            </table>
</div>
  
</body>
  
<script type="text/javascript">
  $(function () {
   
    var table = $('.data-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
          url: "{{ route('us.index') }}",
          data: function (d) {
                d.email = $('.searchEmail').val(),
                d.search = $('input[type="search"]').val()
            }
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
             {data: 'firstname', name: 'firstname',render:function(data, type, row){
    return "<br><a href='/profiles/"+ row.id +"'>"+ row.firstname +" "+row.lastname + 
    "</a><br> <p class='width-100p'><small><a href='/profiles/"+ row.id +
    "'>View</a> | <a class='c-red deleteProduct' href='javascript:void(0)' data-toggle='tooltip' data-id='' data-original-title='Delete'><i>Delete</i></a></small></p><br>"
  }},
            {data: 'email', name: 'email'},
            {data: 'type', name: 'type'},
            {data: 'organisation', name: 'organisation'},
            {data: 'badge_count', name: 'badge_count'},
            {data: 'created_at', name: 'created_at'},
            // {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
    });
   
    $(".searchEmail").keyup(function(){
        table.draw();
    });
  
  });
</script>
</html>