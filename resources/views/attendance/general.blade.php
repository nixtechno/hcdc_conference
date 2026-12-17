@extends('layouts.onsiteup')

@section('content')
 
<div class="page-content">
    <div class="header">
      <h2><strong class="m-10">General Attendance Clocking</strong></h2>
    </div>
    
  <audio id="audio">
     <source src="{{asset('bg.mp3')}}" type="audio/mpeg">
  </audio>
  <audio id="audio2">
     <source src="{{asset('nies_error.mp3')}}" type="audio/mpeg">
  </audio>
    <div class="row">
        <div class="logo">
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
                                    <!--{{ csrf_field() }}<br>-->
                                    <div class="append-icon">
                                      <input type="password" name="search" id="finderscan" class="form-control form-white input-lg" placeholder="Click to Scan" autofocus>
                                      <i class="icon-magnifier"></i><br><br><br>
                                      <div id="scan_res" style="margin-bottom: 15px"></div>
                                    </div>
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
          
          
        <script>
            function play() {
                var audio = document.getElementById("audio");
                audio.play();
            }
            function play2() {
                var audio = document.getElementById("audio2");
                audio.play();
            }
            //setup before functions
            var typingTimer;
            var doneTypingInterval = 200;
            var $input = $('#finderscan');
            
            //on keyup, start the countdown
            $input.on('keyup', function () {
              clearTimeout(typingTimer);
              typingTimer = setTimeout(doneTyping, doneTypingInterval);
            });
            
            //on keydown, clear the countdown 
            $input.on('keydown', function () {
              clearTimeout(typingTimer);
            });
            
            //user is "finished typing," do something
            function doneTyping () {
                var query = $('#finderscan').val();
                if(!query && query !== null){
                    $('#scan_res').html("Please rescan")
                }else{
                    $.ajax({
                        url:"{{ route('scanajax') }}",
                        method:'GET',
                        data:{query:query},
                        dataType:'html',
                        cache: true,
                        beforeSend: function() {
                            $('#scan_res').html('verifying scan ...')
                        },
                        success:function(data){
                            $('#finderscan').val('');
                            if(data == "invalid"){
                                $('#scan_res').html('<div style="margin-top: -15px" class="alert alert-danger" role="alert"><b>Invalid Badge</b></div>');
                                play2();
                            }else{
                                var det = JSON.parse(data);
                                $('#scan_res').html('<div style="margin-top: -15px" class="alert alert-success" role="alert"><span>Valid Profile </span><br/> <b>'+det[0]['title']+' '+det[0]['firstname']+" "+det[0]['lastname']+'</b> found</div>');
                                play();
                                console.log(det)
                            }
                        }
                    })
                }
            }
        </script>
    @endif
</div>
@endsection