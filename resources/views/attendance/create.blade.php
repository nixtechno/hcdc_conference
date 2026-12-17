@extends('layouts.master')

@section('content')
<div class="page-content">
<div class="header">
            <h2><strong>Attendance Clocking</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">NIPS SUMMIT CONFERENCE</a></li>
                <li class="active">Attendance</li>
              </ol>
            </div>
          </div>
          <div class="row">
            <div class="col-sm-6 col-sm-offset-3">
              <form method="post" action="{{route('attendance.store')}}" id="form-ui" class="form-horizontal" role="form">
              {{ csrf_field() }}<br>
                <div class="append-icon">
                  <input type="text" name="search" id="finder" class="form-control form-white input-lg" placeholder="Search..." autofocus="">
                  <i class="icon-magnifier"></i><br><br><br>
                  <input name="status" value="1" type="hidden">
                  <center><button class="btn btn-primary btn-lg">Submit</button></center>
                </div>
                {{-- <div class="form-group">
                    <select class="form-control form-white input-md" data-search="true" id="finder" name="search">
                      @foreach($profile as $item)  
                      <option value="{{$item->id}}">{{$item->firstname}}</option>
                      @endforeach
                    </select><br><br><br>
                  <center><button type="submit" class="btn btn-primary btn-lg">Submit</button></center>
                  </div> --}}
              </form>
            </div>
          </div><br>
          @isset($result)
          <div class="row" id="results">
            <div class="col-md-12">
              <div class="panel">
                <div class="panel-content">
                  <div class="row">
                    <div class="col-md-12">
                      <h3 class="m-t-0"><strong></strong></h3>
                    </div>
                    @foreach ($result as $item)
                    <div class="alert alert-success media fade in ">
                      <p><strong>{{$item->firstname.' '.$item->lastname}}</strong> has successfully checked-in.</p>
                    </div>
                      <div class="row">
                            <div class="col-lg-2">
                              <div class="sidebar-top big-img" style="display: block;">
                                <div class="user-image">
                                  <img src="{{asset('placeholder.jpg')}}" class="img-responsive img-square">
                                </div>
                              </div><br>
                            </div>
                            <div class="col-lg-10">
                                 
                                    <ul class="nav nav-tabs nav-primary">
                  <li class="active"><a href="#tab5_1" data-toggle="tab">Personal Details</a></li>
                </ul>
                <div class="tab-content">
                  <div class="tab-pane active" id="tab5_1">
                    <div class="row column-seperation">
                            <div class="col-md-6 line-separator">
                              <input class="form-control bg-default f-14" type="text" value="Type: {{$item->type}}" disabled><br><br>
                              <input class="form-control bg-default f-14" type="text" value="First Name: {{$item->firstname}}" disabled><br><br>
                              <input class="form-control bg-default f-14" type="text" value="Email: {{$item->email}}" disabled><br><br>
                              <input class="form-control bg-default f-14" type="text" value="Organisation: {{$item->organisation}}" disabled><br><br>
                            </div>
                            <div class="col-md-6">
                              <input class="form-control bg-default f-14" type="text" value="Title: {{$item->title}}" disabled><br><br>
                              <input class="form-control bg-default f-14" type="text" value="Last Name: {{$item->lastname}}" disabled><br><br>
                              <input class="form-control bg-default f-14" type="text" value="Contact Number: {{$item->contactnumber}}" disabled><br><br>
                              <input class="form-control bg-default f-14" type="text" value="Position: {{$item->position}}" disabled><br><br>
                            </div>
                    </div>
                  </div>
                </div>


                            </div>
                          </div>
                      @endforeach
                      
                    
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endisset
          
        </div>
        <script>
    $(document).ready(function() {
        var url = "{{URL('attendance')}}";
        $.ajax({
            url: "/getProfile",
            type: "POST",
            data:{ 
                _token:'{{ csrf_token() }}'
            },
            cache: false,
            dataType: 'json',
            success: function(dataResult){
                console.log(dataResult);
                var resultData = dataResult.data;
                var bodyData = '';
                var i=1;
                $.each(resultData,function(index,row){
                    // var editUrl = url+'/'+row.id+"/edit";
                    bodyData+="<option value='"+row.id+"'>"+row.firstname+"</option>";
                    
                })
                $("#bodyData").append(bodyData);
            }
        });
           @endsection