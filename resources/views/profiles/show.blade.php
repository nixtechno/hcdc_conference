@extends('layouts.master')

@section('content')
<div class="page-content">
  <div class="header">   
    <div class="row">
      <div class="col-lg-12">
        <h2 class="alert bg-primary">
          <center><strong>{{$profile->title.' '.$profile->firstname.' '.$profile->lastname}}</strong>
        </h2>
      </div>
    </div><br>
    <div class="row">
      <div class="col-lg-2">
        <div class="sidebar-top big-img" style="display: block;">
            <div class="user-image">
              <img src="{{asset('placeholder.jpg')}}" class="img-responsive img-square">
            </div>
        </div><br>
        <a href="{{ url('printBadge',$profile->id) }}" class="btn btn-block btn-primary" target="_blank">Print Badge</a>
      </div>
      
      <div class="col-md-10">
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
                  <li class="active"><a href="#tab5_1" data-toggle="tab">Personal Details</a></li>
                  <li><a href="#tab5_2" data-toggle="tab">Payment Statistics</a></li>
                  <li><a href="#tab5_3" data-toggle="tab">Update Profile</a></li>
                  <li><a href="#tab5_4" data-toggle="tab">Activity Logs</a></li>
                  {{-- <li><a href="#tab5_5" data-toggle="tab">Badge</a></li> --}}
                  <li><a href="#tab5_6" data-toggle="tab">Messaging</a></li>
                  <li><a href="#tab5_6" data-toggle="tab">Profile Status</a></li>
                </ul>
                <div class="tab-content">
                  <div class="tab-pane active" id="tab5_1">
                    <div class="row column-seperation">
                        <div class="col-md-6 line-separator">
                          <input class="form-control bg-default f-14" type="text" value="Type: {{$profile->type}}" disabled><br><br>
                          <input class="form-control bg-default f-14" type="text" value="First Name: {{$profile->firstname}}" disabled><br><br>
                          <input class="form-control bg-default f-14" type="text" value="Email: {{$profile->email}}" disabled><br><br>
                          <input class="form-control bg-default f-14" type="text" value="Organisation: {{$profile->organisation}}" disabled><br><br>
                        </div>
                        <div class="col-md-6">
                          <input class="form-control bg-default f-14" type="text" value="Title: {{$profile->title}}" disabled><br><br>
                          <input class="form-control bg-default f-14" type="text" value="Last Name: {{$profile->lastname}}" disabled><br><br>
                          <input class="form-control bg-default f-14" type="text" value="Contact Number: {{$profile->contactnumber}}" disabled><br><br>
                          <input class="form-control bg-default f-14" type="text" value="Position: {{$profile->position}}" disabled><br><br>
                        </div>
                        <!--{{ var_dump($events) }}-->
                    </div>
                  </div>
                  <div class="tab-pane p-0" id="tab5_2">
                    <table class="table table-striped p-t-0">
                    <thead>
                      <tr>
                        <th style="text-transform: capitalize;">Date</th>
                        <th style="text-transform: capitalize;">Description</th>
                        <th style="text-transform: capitalize;">Actioned By</th>
                      </tr>
                    </thead>
                    <tbody>
                      
                      <tr class="item-row">
                        <td valign="top" colspan="3" class="">
                            <div align="center"><center>No data available in table</center><br> <br>
                                <center><img src="http://localhost:8000/addnewitem.svg" width="150"></center><br><br>
                            <div>
                        </td>
                      </tr>                      
                    </tbody>
                  </table>
                  </div>
                  <div class="tab-pane" id="tab5_3">
                    <div class="row column-seperation">
                      <form action="{{ route('profiles.update',$profile->id) }}" method="POST">
                          @csrf
                          @method('PUT')
                            <div class="col-md-6 line-separator">
                              <label>Type</label>
                              <select name="type" class="form-control">
                                <option>{{$profile->type}}</option>
                                <option>AD HOC</option>
                                <option>ATTENDEE</option>
                                <option>BREVITY ANDERSON</option>
                                <option>BRANDING TEAM</option>
                                <option>DELEGATE</option>
                                <option>DIPLOMAT</option>
                                <option>EXECUTIVE HOST</option>
                                <option>EXHIBITOR</option>
                                <option>GUEST</option>
                                <option>HEALTH & SAFETY MARSHAL</option>
                                <option>JOURNALIST</option>
                                <option>LIVE BROADCAST TEAM</option>
                                <option>LOC</option>
                                <option>MEDIA</option>
                                <option>MEDIC</option>
                                <option>PROTOCOL</option>
                                <option>RAPPORTEUR</option>
                                <option>SECURITY</option>
                                <option>SHELL MEDICAL TEAM</option>
                                <option>SPECIAL GUEST</option>
                                <option>SPONSOR</option>
                                <option>SPEAKER</option>
                                <option>STAFF</option>
                                <option>SUPPLIER</option>
                                <option>SUPPORT</option>
                                <option>TEAM</option>
                                <option>TECHNICAL SUPPORT</option>
                                <option>VENDOR</option>
                                <option>VIP</option>
                                <option>VISITOR</option>
                                <option>VIRTUAL ATTENDEE</option>
                                <option>WORKSHOP TEAM</option>
                             </select>
                              <label>First Name</label>
                              <input class="form-control bg-default f-14" type="text" name="firstname" value="{{$profile->firstname}}"><br><br>
                              <label>Email</label>
                              <input class="form-control bg-default f-14" type="text" name="email" value="{{$profile->email}}"><br><br>
                              <label>Organisation</label>
                              <input class="form-control bg-default f-14" type="text" name="organisation" value="{{$profile->organisation}}"><br><br>
                            </div>
                            <div class="col-md-6">
                              <label>Title</label>
                              <input class="form-control bg-default f-14" type="text" name="title" value="{{$profile->title}}">
                              
                              <label>lastname</label>
                              <input class="form-control bg-default f-14" type="text" name="lastname" value="{{$profile->lastname}}"><br><br>
                              <label>Contact Number</label>
                              <input class="form-control bg-default f-14" type="text" name="contactnumber" value="{{$profile->contactnumber}}"><br><br>
                              <label>Position</label>
                              <input class="form-control bg-default f-14" type="text" name="position" value="{{$profile->position}}"><br><br>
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
<center>
<div style="
width: 366.614173228px;
  height: 521px;
  /* background-color: powderblue; */
  background-color: white;
  border: 1px solid;
"><br>
    <img src="{{asset('online2.jpeg')}}" width="100%">
    <center><h1 style="color:#319DB5 !important;"><strong>{{$profile->firstname.' '.$profile->lastname}}</strong></h1>
    <h3>{{$profile->organisation}}</h3>

    {!! QrCode::size(100)->generate($profile->id); !!}
    <br><br>

    @if ($msg == 'vip')
        <h2 style="font-family: 'Lato';
    font-size: 28px;
    letter-spacing: -0.5px;
    margin: 0;
    padding-bottom: 7px;
    font-weight: 100;
    background-color: #fff !important;
    color: #000 !important;
    border: 1px solid transparent;">{{$profile->type}}</h2>
    @elseif($msg == 'delegate')
    <h2 style="font-family: 'Lato';
    font-size: 28px;
    letter-spacing: -0.5px;
    margin: 0;
    padding-bottom: 7px;
    font-weight: 100;
    background-color:green !important;
    color: #fff !important;
    border: 1px solid transparent;">{{$profile->type}}</h2>
    @elseif($msg == 'team')
    <h2 style="font-family: 'Lato';
    font-size: 28px;
    letter-spacing: -0.5px;
    margin: 0;
    padding-bottom: 7px;
    font-weight: 100;
    background-color: #bebe00 !important;
    color: #fff !important;
    border: 1px solid transparent;">{{$profile->type}}</h2>
    @elseif($msg == 'staff')
    <h2 style="font-family: 'Lato';
    font-size: 28px;
    letter-spacing: -0.5px;
    margin: 0;
    padding-bottom: 7px;
    font-weight: 100;
    background-color:#00009e !important;
    color: #fff !important;
    border: 1px solid transparent;">{{$profile->type}}</h2>
    @elseif($msg == 'support')
    <h2 style="font-family: 'Lato';
    font-size: 28px;
    letter-spacing: -0.5px;
    margin: 0;
    padding-bottom: 7px;
    font-weight: 100;
    background-color: #ff9bab !important;
    color: #fff !important;
    border: 1px solid transparent;">{{$profile->type}}</h2>
    @elseif($msg == 'medical')
    <h2 style="font-family: 'Lato';
    font-size: 28px;
    letter-spacing: -0.5px;
    margin: 0;
    padding-bottom: 7px;
    font-weight: 100;
    background-color:#fff !important;
    color: green !important;
    border: 1px solid transparent;">{{$profile->type}}</h2>
    @else
    <h2 style="font-family: 'Lato';
    font-size: 28px;
    letter-spacing: -0.5px;
    margin: 0;
    padding-bottom: 7px;
    font-weight: 100;
    background-color: rgb(91, 121, 171) !important;
    color: rgb(255, 255, 255) !important;
    border: 1px solid transparent;">{{$profile->type}}</h2>
    @endif
    </center>
</div>
</center>
                  </div>
                  <div class="tab-pane p-0"  id="tab5_6">
                    <div class="center">
                      @if ($profile->approval !=1)
                          <h3><span id="404-txt">This profile is currently <span class="c-red"><strong>Disabled and is inactive</strong></span>, verify the profile carefully and proceed to activate it in the following link
                          <a href="{{url('profiles_approve')}}">Click here to activate</a></span><span class="typed-cursor" style="animation: 0s ease 0s 1 normal none running none; opacity: 0;">|</span></h3>    
                      @elseif ($profile->deleted_at !=null)
                          <h3><span id="404-txt">This profile has been <span class="c-red"><strong>Deleted!!</strong></span>, verify the profile carefully and proceed to Recycle bin in the following link
                          <a href="{{url('profiles_approve')}}">Click here to recover profile</a></span><span class="typed-cursor" style="animation: 0s ease 0s 1 normal none running none; opacity: 0;">|</span></h3>
                      @elseif($profile->deleted_at ==null && $profile->approval ==1)
                          <h3><span id="404-txt">This profile is currently <span class="c-green"><strong>Active and is Live!!</strong></span><span class="typed-cursor" style="animation: 0s ease 0s 1 normal none running none; opacity: 0;">|</span></h3>
                      @endif
                    </div>
                  </div>
                </div>
      </div>
    </div>
  </div>
</div>
<script src="{{asset('assets/plugins/typed/typed.js')}}"></script>
@endsection
