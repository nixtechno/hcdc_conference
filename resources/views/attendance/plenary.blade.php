@extends('layouts.onsite')

@section('content')
<div class="page-content">
    <div class="header">
      <h2><strong class="m-10">Plenary Attendance Clocking</strong></h2>
    </div>
    <div class="row">
        <div class="col-md-10">
            <div class="panel">
                <div class="panel-content">
                    <div class="nav nav-tabs">
                        <ul class="nav nav-tabs nav-red">
                          <li class="active"><a href="#tab3_1" data-toggle="tab">Scan Qrcode</a></li>
                          <li><a href="#tab3_2" data-toggle="tab"> Search By Name</a></li>
                        </ul>
                        <div class="tab-content">
                          <div class="tab-pane active in" id="tab3_1">
                              <a href="#"><div class="col-sm-2">
                                  <image class="" src="{{asset('scan.png')}}" height="100">
                              </div>
                              <div class="col-sm-10">
                                  <form method="post" action="{{route('attendance.store')}}" id="form-ui" class="form-horizontal" role="form">
              {{ csrf_field() }}<br>
                <div class="append-icon">
                  <input type="password" name="search" id="finder" class="form-control form-white input-lg" placeholder="Click to Scan" autofocus="">
                  <i class="icon-magnifier"></i><br><br><br>
                  <input name="status" value="2" type="hidden">
                  {{-- <center><button class="btn btn-primary btn-lg">Submit</button></center> --}}
                </div>
              </form>
                              </div></a>
                          </div>
                          <div class="tab-pane" id="tab3_2">
                              <div class="col-sm-2">
                                  <image class="" src="{{asset('scan.png')}}" height="100">
                              </div>  
                              <div class="col-sm-10">
                                 <form method="post" action="{{route('attendance.store')}}" id="form-ui" class="form-horizontal" role="form">
                                {{ csrf_field() }}
                                <div class="form-group">
                    <select class="form-control form-white input-md" data-search="true" id="finder" name="search">
                      <option value="">Search by Name</option>  
                                    @foreach($profile as $item)  
                                      <option value="{{$item->id}}">{{$item->title.' '.$item->firstname.' '.$item->lastname}}</option>
                                      @endforeach
                    </select>
                    <input name="status" value="2" type="hidden">
                    <br><br><br>
                  <center><button type="submit" class="btn btn-primary btn-lg">Submit</button></center>
                  </div>
                                 </form>
                              </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
            @isset($result2)
            <h1 class="bg-primary">{{$error}}</h1>
            @endisset
        </div>
    </div>
    

    @if (@isset($result))
          <div class="row" id="results">
            <div class="col-md-10">
              <div class="panel">
                <div class="panel-content">
                  <div class="row">
                    <div class="col-md-12">
                      <h3 class="m-t-0"><strong></strong></h3>
                    </div>
                    @foreach ($result as $item)
                    <div class="alert alert-success media fade in ">
                      {{-- <audio src="{{asset('bg.mp3')}}" autoplay="autoplay" loop="loop"></audio> --}}
                      <audio autoplay>
                         <source src="{{asset('bg.mp3')}}" type="audio/mpeg">
                      </audio>
                      <p><strong>{{$item->title.' '.$item->firstname.' '.$item->lastname}}</strong> has successfully checked-in.</p>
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
          @else
          <div class="row">
            <div class="col-md-10">
              <?php echo $mssg; ?>
            </div>
          </div>
        
    @endif
</div>
@endsection