@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
    <h2><strong>Edit Event</strong></h2>
</div>
<div class="panel">
    <div class="panel-content">
      <ul class="nav nav-tabs nav-primary">
        <li class="active"><a href="#tab2_1" data-toggle="tab" aria-expanded="true"><i class="icon-home"></i> Event</a></li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade active in" id="tab2_1">
            <div class="row column-seperation">
                <div class="col-md-12 line-separator">
                    <form class="form-horizontal" enctype="multipart/form-data" role="form" action="{{route('updateshowevent')}}" method="POST" >
                        {{ csrf_field() }}
                        <input type="text" value="{{$events[0]->id}}" hidden style="display: none" name="event_id" class="form-control form-white" required>
                        <div class="row">
                            <div class="col-sm-12">
                                <label for="website" class="h6">Title *</label>
                                <input type="text" value="{{$events[0]->title}}" name="title" class="form-control form-white" required>
                            </div>
                            <div class="col-sm-12">
                                <label for="message" class="h6">Description of Event *</label>
                                <textarea rows="7" name="description" class="form-control form-white" required>{{$events[0]->description}}</textarea>
                            </div>
                            <div class="col-sm-6">
                                <label for="website" class="h6">Date of Event *</label>
                                <input type="date" name="date_event" value="{{$events[0]->date_event}}" class="form-control form-white" required>
                            </div>
                            <div class="col-sm-6">
                                <label for="website" class="h6">Start Time *</label>
                                <input type="time" name="time_event" value="{{$events[0]->time}}" class="form-control form-white" required>
                            </div>
                            <div class="col-sm-6">
                                <label for="website" class="h6">End Time *</label>
                                <input type="time" name="end_time" value="{{$events[0]->end_time}}" class="form-control form-white">
                            </div>
                            <div class="col-sm-6">
                                <label for="website" class="h6">Event Image *</label>
                                <img src="https://nigeriaenergysummit.com/king/appupload/{{$events[0]->image}}" height="50" />
                            </div>
                            <div class="col-sm-6">
                                <label for="website" class="h6">Location *</label>
                                <input type="text" value="{{$events[0]->location}}" name="location" class="form-control form-white" required>
                            </div>
                        </div>
                        
                        <button type="submit" name="updateappevent" class="btn btn-success m-t-20">Update Event</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
          
</div>
@endsection