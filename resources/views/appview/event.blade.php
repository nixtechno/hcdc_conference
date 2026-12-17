@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
    <h2><strong>Create App Event</strong></h2>
</div>
<div class="panel">
    <div class="panel-content">
      <ul class="nav nav-tabs nav-primary">
        <li class="active"><a href="#tab2_1" data-toggle="tab" aria-expanded="true"><i class="icon-home"></i> Events</a></li>
        <li class=""><a href="#tab2_2" data-toggle="tab" aria-expanded="false"><i class="icon-user"></i> Create Events</a></li>
        <li class=""><a href="#tab2_3" data-toggle="tab" aria-expanded="false"><i class="icon-cloud-download"></i> Add Sponsors</a></li>
        <li class=""><a href="#tab2_4" data-toggle="tab" aria-expanded="false"><i class="icon-diskette"></i> View Sponsors</a></li>
      </ul>
      <div class="tab-content">
          
        <div class="tab-pane fade active in" id="tab2_1">
            <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
                <thead>
                    <tr>
                        <th style="text-transform: capitalize;">Title</th>
                        <th style="text-transform: capitalize;">Description</th>
                        <th style="text-transform: capitalize;">Date of Event</th>
                        <th style="text-transform: capitalize;">Start Time</th>
                        <th style="text-transform: capitalize;">End Time</th>
                        <th style="text-transform: capitalize;">Location</th>
                        <th style="text-transform: capitalize;">Action</th>
                    </tr>
                </thead>
                
                <tbody>
                    
                    @if($events->isEmpty())
                    <tr class="item-row">
                        <td valign="top" colspan="7" class="">
                            <div align="center"><center>No Events Added Yet ...</center><br> <br>
                                <center><img src="{{asset('addnewitem.svg')}}" width="150"></center><br><br>
                            <div>
                        </td>
                    </tr>
                    @else
                        @foreach($events as $ct)
                        <tr>
                            <td>{{$ct->title}}</td>
                            <td>{{$ct->description}}</td>
                            <td>{{$ct->date_event}}</td>
                            <td>{{$ct->time}}</td>
                            <td>{{$ct->end_time}}</td>
                            <td>{{$ct->location}}</td>
                            <td style="display: flex">
                                <a class="btn btn-primary btn-sm" href="{{url('editevent',$ct->id)}}">Edit</a>
                                <a class="btn btn-danger btn-sm ml-3" href="{{url('deletevent',$ct->id)}}">Delete</a>
                            </td>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
                
            </table>
        </div>
        
        <div class="tab-pane fade" id="tab2_2">
            <div class="row column-seperation">
                <div class="col-md-12 line-separator">
                    <form class="form-horizontal" enctype="multipart/form-data" role="form" action="{{route('appeventcreate')}}" method="POST" >
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-sm-6">
                                <label for="website" class="h6">Title *</label>
                                <input type="text" name="title" class="form-control form-white" required>
                            </div>
                            <div class="col-sm-6">
                                <label for="website" class="h6">Date of Event *</label>
                                <input type="date" name="date_event" class="form-control form-white" required>
                            </div>
                            <div class="col-sm-12">
                                <label for="message" class="h6">Description of Event *</label>
                                <textarea rows="7" name="description" class="form-control form-white" required></textarea>
                            </div>
                            <div class="col-sm-12">
                                <label for="website" class="h6">Location *</label>
                                <input type="text" name="location" class="form-control form-white" required>
                            </div>
                            <div class="col-sm-6">
                                <label for="website" class="h6">Start Time *</label>
                                <input type="time" name="time_event" class="form-control form-white" required>
                            </div>
                            <div class="col-sm-6">
                                <label for="website" class="h6">End Time *</label>
                                <input type="time" name="end_time" class="form-control form-white">
                            </div>
                            <div class="col-sm-6">
                                <label for="website" class="h6">Event Image * (max 500kb)</label>
                                <input type="file" name="file_event" class="form-control form-white" required>
                            </div>
                        </div>
                        
                        <button type="submit" name="create_app_event" class="btn btn-primary m-t-20">Create Event</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="tab-pane fade" id="tab2_3">
            <div class="row column-seperation">
                <div class="col-md-12 line-separator">
                    <form class="form-horizontal" enctype="multipart/form-data" role="form" action="{{route('appsponsorcreate')}}" method="POST" >
                        {{ csrf_field() }}
                        <div class="row">
                            <div class="col-sm-12">
                                <label for="website" class="h6">Sponsor Type *</label>
                                <select name="type_sponsor" class="form-control form-white" required>
                                    <option value="">Select Sponsor Type</option>
                                    <option value="platinum">Platinum Sponsor</option>
                                    <option value="gold">Gold Sponsor</option>
                                    <option value="silver">Silver Sponsor</option>
                                    <option value="bronze">Bronze Sponsor</option>
                                </select>
                            </div>
                            <div class="col-sm-6">
                                <label for="website" class="h6">Sponsor Image *</label>
                                <input type="file" name="file_sponsor" class="form-control form-white" required>
                            </div>
                        </div>
                        
                        <button type="submit" name="create_app_event" class="btn btn-primary m-t-20">Create Sponsor</button>
                    </form>
                </div>
            </div>
        </div>
        
        
        <div class="tab-pane fade" id="tab2_4">
            <table class="table table-striped p-t-0" style="border: 1px solid #ccc;">
                <thead>
                    <tr>
                        <th style="text-transform: capitalize;">Sponsor Image</th>
                        <th style="text-transform: capitalize;">Sponsor Type</th>
                        <th style="text-transform: capitalize;">Action</th>
                    </tr>
                </thead>
                
                <tbody>
                    
                    @if($sponsors->isEmpty())
                    <tr class="item-row">
                        <td valign="top" colspan="7" class="">
                            <div align="center"><center>No Sponsors Added Yet ...</center><br> <br>
                                <center><img src="{{asset('addnewitem.svg')}}" width="150"></center><br><br>
                            <div>
                        </td>
                    </tr>
                    @else
                        @foreach($sponsors as $ct)
                        <tr>
                            <td><img src="https://nigeriaenergysummit.com/reg/register/public/{{ $ct->sponsor_img }}" width="50"/></td>
                            <td>{{$ct->type_sponsor}}</td>
                            <td style="display: flex">
                                <a class="btn btn-danger btn-sm ml-3" href="{{url('appsponsor/delete',$ct->id)}}">Delete</a>
                            </td>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
                
            </table>
        </div>
        
    </div>
    </div>
</div>
          
</div>
<script type="text/javascript">
    $(document).ready(function () {
       $('#category').change(function () {
         var id = $(this).val();

         $('#subCategory').find('option').not(':first').remove();

         $.ajax({
            url:'profiles/'+id,
            type:'get',
            dataType:'json',
            success:function (response) {
                var len = 0;
                if (response.data != null) {
                    len = response.data.length;
                }

                if (len>0) {
                    for (var i = 0; i<len; i++) {
                         var id = response.data[i].id;
                         var name = response.data[i].firstname;

                         var option = "<option value='"+id+"'>"+firstname+"</option>"; 

                         $("#subCategory").append(option);
                    }
                }
            }
         })
       });
    });
</script>
@endsection