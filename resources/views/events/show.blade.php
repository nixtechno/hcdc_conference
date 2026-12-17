@extends('layouts.master')

@section('content')
<div class="page-content">
  <div class="header">   
    <div class="row">
      <div class="col-lg-12">
        <h2 class="alert bg-primary">
          <center><strong>{{$event->event_name}}</strong>
        </h2>
      </div>
    </div><br>
    <div class="row">
      
      <div class="col-md-12">
        {{-- <div class="panel">
          <div class="panel-header">
            <div class="panel-content p-0 m-0">
              <div class="nav-tabs2">
                <ul class="nav nav-tabs nav-red">
                  <li><a href="#tab5_1" data-toggle="tab"><i class="icon-home"></i>Details</a></li>
                  <li class="active"><a href="#tab5_2" data-toggle="tab"><i class="icon-user"></i>Payment Statistics</a></li>
                  <li><a href="#tab5_3" data-toggle="tab"><i class="icon-cloud-download"></i>History</a></li>
                </ul>
                <div class="tab-content">
                  <div class="tab-pane" id="tab5_1">
                    <p>Raw denim you probably haven't heard of them jean shorts Austin. Nesciunt tofu stumptown aliqua, retro synth master cleanse. Mustache cliche tempor, williamsburg carles vegan helvetica. Reprehenderit butcher retro keffiyeh dreamcatcher synth. Cosby sweater eu banh mi, qui irure terry richardson ex squid. Aliquip placeat salvia cillum iphone. Seitan aliquip quis cardigan american apparel, butcher voluptate nisi qui.</p>
                  </div>
                  <div class="tab-pane active" id="tab5_2">
                    <p>Food truck fixie locavore, accusamus mcsweeney's marfa nulla single-origin coffee squid. Exercitation +1 labore velit, blog sartorial PBR leggings next level wes anderson artisan four loko farm-to-table craft beer twee. Qui photo booth letterpress, commodo enim craft beer mlkshk aliquip jean shorts ullamco ad vinyl cillum PBR. Homo nostrud organic, assumenda labore aesthetic magna delectus mollit. Keytar helvetica VHS salvia yr, vero magna velit sapiente labore stumptown. Vegan fanny pack odio cillum wes anderson 8-bit, sustainable jean shorts beard ut DIY ethical culpa terry richardson biodiesel. Art party scenester stumptown, tumblr butcher vero sint qui sapiente accusamus tattooed echo park.</p>
                  </div>
                  <div class="tab-pane" id="tab5_3">
                    <p>Etsy mixtape wayfarers, ethical wes anderson tofu before they sold out mcsweeney's organic lomo retro fanny pack lo-fi farm-to-table readymade. Messenger bag gentrify pitchfork tattooed craft beer, iphone skateboard locavore carles etsy salvia banksy hoodie helvetica. DIY synth PBR banksy irony. Leggings gentrify squid 8-bit cred pitchfork. Williamsburg banh mi whatever gluten-free, carles pitchfork biodiesel fixie etsy retro mlkshk vice blog. Scenester cred you probably haven't heard of them, vinyl craft beer blog stumptown. Pitchfork sustainable tofu synth chambray yr.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div> --}}
        
        {{-- <div class="nav nav-tabs nav-primary"> --}}
                <ul class="nav nav-tabs nav-primary">
                  <li class="active"><a href="#tab5_1" data-toggle="tab">Profiles for Event</a></li>
                  <li><a href="#tab5_2" data-toggle="tab">Assign Profiles</a></li>
                  <li><a href="#tab5_3" data-toggle="tab">Update Event</a></li>
                </ul>
                <div class="tab-content">
                  <div class="tab-pane active" id="tab5_1">
                    <table class="table table-striped p-t-0">
                    <thead>
                      <tr>
                        <th></th>
                        <th style="text-transform: capitalize;">Name</th>
                        <th style="text-transform: capitalize;">Organisation</th>
                        <th style="text-transform: capitalize;">Description</th>
                      </tr>
                    </thead>
                    <tbody><?php $i = 1;?>
                      @foreach ($attendees as $item)
                       <tr>
                         <td>{{$i++}}</td>
                         <td>{{$item->title.' '.$item->firstname.' '.$item->lastname}}</td>
                         <td>{{$item->organisation}}</td>
                         <td>{{$item->position}}</td>
                       </tr>   
                      @endforeach                     
                    </tbody>
                  </table>
                  </div>
                  <div class="tab-pane p-0" id="tab5_2">
                      <div class="row">
                            <form class="form-horizontal" role="form" action="{{ route('eimport') }}" method="POST" enctype="multipart/form-data">
                             {{ csrf_field() }}
                             <div class="row">
                                <div class="col-sm-2"></div>
                                <div class="col-sm-8">
                                     @csrf
                                    <label class="h6">upload csv</label>
                                    <input class="form-control" name="file" type="file">
                                    <input type="hidden" value="{{$event->id}}" name="event_id">
                                    <center><button type="submit" class="btn btn-primary m-t-20">Save Profiles</button></center>
                                </div>
                                <div class="col-sm-2"></div>
                             </div>
                            </form>
                          </div>
                  </div>
                  <div class="tab-pane" id="tab5_3">
                    <div class="row column-seperation">
                      <form action="{{ route('events.update',$event->id) }}" method="POST">
                          @csrf
                          @method('PUT')
                            <div class="col-md-6 line-separator">
                              <label>Event Name</label>
                              <input class="form-control bg-default f-14" type="text" name="event_name" value="{{$event->event_name}}"><br><br>
                              <label>Event Capacity</label>
                              <input class="form-control bg-default f-14" type="text" name="capacity" value="{{$event->capacity}}"><br><br>
                            </div>
                            <div class="col-md-6">
                              <label>Scheduled Date</label>
                              <input class="form-control bg-default f-14" type="text" name="scheduled_date" value="{{$event->scheduled_date}}"><br><br>
                              <label>Description</label>
                              <input class="form-control bg-default f-14" type="text" name="description" value="{{$event->description}}"><br><br>
                            </div>
                            <center><button type="submit" class="btn btn-primary btn-lg">Update</button></center>
                      </form>
                    </div>
                  </div>
                  <div class="tab-pane p-0"  id="tab5_4">
                    <table class="table table-striped p-t-0">
                     <thead>
                      <tr>
                        <th style="text-transform: capitalize;">Date</th>
                        <th style="text-transform: capitalize;">Activity Log</th>
                        <th style="text-transform: capitalize;">Actioned By</th>
                      </tr>
                     </thead>
                     <tbody>
                      
                      <tr class="item-row">
                        <td valign="top" colspan="3" class="">
                            <div align="center"><center>No data available in table</center><br> <br>
                                <center><img src="http://localhost:8000/addnewitem.svg" width="150"></center><br><br>
                            </div>
                        </td>
                      </tr>                      
                     </tbody>
                    </table>
                  </div>
                  <div class="tab-pane p-0"  id="tab5_5">
                    <br><br>

</div>
</center>
                  </div>
                  <div class="tab-pane p-0"  id="tab5_6">
                    <div class="center">
                      
                    </div>
                  </div>
                </div>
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
        ajax: "{{ route('profiles.index') }}",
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
            
        ]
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