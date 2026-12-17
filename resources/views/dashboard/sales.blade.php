@extends('layouts.sales')

@section('content')
<div class="page-content">
          <div class="header">
            <h2><strong>Dashboard</strong></h2>
            <div class="breadcrumb-wrapper">
              <ol class="breadcrumb">
                <li><a href="dashboard.html">SALES MANAGEMENT</a></li>
                <li class="active">Dashboard</li>
              </ol>
            </div>
          </div>
          <div class="row m-t-10"><a href="{{url('profiles_sales')}}">
            <div class="col-xlg-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <div class="panel">
                <div class="panel-content widget-info">
                  <div class="row">
                    <div class="left">
                      <i class="icon icons-faces-users-04 bg-green"></i>
                    </div>
                    <div class="right">
                      <p class="number">{{$count}}</p>
                      <p class="text">Approved Profiles</p>
                    </div>
                  </div>
                </div>
              </div>
            </div></a><a href="{{url('sponsors')}}">
            <div class="col-xlg-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <div class="panel">
                <div class="panel-content widget-info">
                  <div class="row">
                    <div class="left">
                      <i class="icon-key bg-dark"></i>
                    </div>
                    <div class="right">
                      <p class="number countup" data-from="0" data-to="52000">{{$scount}}</p>
                      <p class="text">Total Sponsors</p>
                    </div>
                  </div>
                </div>
              </div>
            </div></a><a href="{{url('profiles_trash')}}">
            <div class="col-xlg-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <div class="panel">
                <div class="panel-content widget-info">
                  <div class="row">
                    <div class="left">
                      <i class="icon-trash bg-red"></i>
                    </div>
                    <div class="right">
                      <p class="number countup" data-from="0" data-to="463" data-suffix="k">{{$trcount}}</p>
                      <p class="text">Trash Profiles</p>
                    </div>
                  </div>
                </div>
              </div>
            </div></a>
          </div>
          <div class="row m-t-10"><a href="{{url('attendance')}}">
            <div class="col-xlg-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <div class="panel">
                <div class="panel-content widget-info">
                  <div class="row">
                    <div class="left">
                      <i class="icon-calendar bg-yellow"></i>
                    </div>
                    <div class="right">
                      <p class="number countup" data-from="0" data-to="52000">{{$acount}}</p>
                      <p class="text">Total Attendees</p>
                    </div>
                  </div>
                </div>
              </div>
            </div></a><a href="{{url('badge_activity')}}">
            <div class="col-xlg-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <div class="panel">
                <div class="panel-content widget-info">
                  <div class="row">
                    <div class="left">
                      <i class="fa fa-qrcode bg-purple"></i>
                    </div>
                    <div class="right">
                      <p class="number countup" data-from="0" data-to="575" data-suffix="k">{{$bcount}}</p>
                      <p class="text">Total Printed Badges</p>
                    </div>
                  </div>
                </div>
              </div>
            </div></a><a href="{{url('communicate/sms')}}">
            <div class="col-xlg-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <div class="panel">
                <div class="panel-content widget-info">
                  <div class="row">
                    <div class="left">
                      <i class="icon-envelope bg-orange"></i>
                    </div>
                    <div class="right">
                      <p class="number countup" data-from="0" data-to="463" data-suffix="k">0</p>
                      <p class="text">Sent SMS</p>
                    </div>
                  </div>
                </div>
              </div>
            </div></a>
          </div>
          
          {{-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">Open modal</button> --}}


          

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        {{-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button> --}}
        <h4 class="modal-title" id="exampleModalLabel"><strong>New Project</strong></h4>
      </div>
      <div class="modal-body bg-primary">
        <form class="form-horizontal" role="form" action="{{route('project.store')}}" method="POST" >
          {{ csrf_field() }}
                <div class="row">
                  <div class="col-sm-6">
                    <label for="firstname" class="h6">Name</label>
                    <input type="text" name="pname" class="form-control form-white">
                  </div>
                  <div class="col-sm-6">
                    <label for="lastname" class="h6">Short Name</label>
                    <input type="text" name="sname" class="form-control form-white">
                  </div>
                </div>
                <div class="row">
                  <div class="col-sm-6">
                    <label for="email" class="h6">Event Start Date</label>
                    <input type="date" name="event_start" class="form-control form-white">
                  </div>
                  <div class="col-sm-6">
                    <label for="website" class="h6">Event End Date</label>
                    <input type="date" name="event_end" class="form-control form-white">
                  </div>
                </div>
                <div class="row">
                  <div class="col-sm-6">
                    <label for="email" class="h6">venue</label>
                    <input type="text" name="venue" class="form-control form-white">
                  </div>
                  <div class="col-sm-6">
                    <label for="website" class="h6">Location</label>
                    <input type="text" name="location" class="form-control form-white">
                  </div>
                </div>
                <div class="row">
                  <div class="col-sm-6">
                    <label for="email" class="h6">Upload file</label>
                    <input type="file" name="passport" class="form-control form-white">
                  </div>
                  <div class="col-sm-6">
                    <label for="website" class="h6">Event Code</label>
                    <input type="text" name="event_code" class="form-control form-white">
                  </div>
                </div>
                <label for="message" class="h6">Description</label>
                <textarea rows="7" name="description" class="form-control form-white"></textarea>
              
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Send message</button>
        </form>
      </div>
    </div>
  </div>
</div>


          {{-- <div class="row">
            <div class="col-md-4">
              <div class="panel">
                <div class="panel-header panel-controls">
                  <h3><strong>Attendance</strong></h3>
                <div class="control-btn"><a href="#" class="panel-reload hidden"><i class="icon-reload"></i></a><a class="hidden" id="dropdownMenu1" data-toggle="dropdown"><i class="icon-settings"></i></a><ul class="dropdown-menu pull-right" role="menu" aria-labelledby="dropdownMenu1"><li><a href="#">Action</a></li><li><a href="#">Another action</a></li><li><a href="#">Something else here</a></li></ul><a href="#" class="panel-popout hidden tt" title="Pop Out/In"><i class="icons-office-58"></i></a><a href="#" class="panel-maximize hidden"><i class="icon-size-fullscreen"></i></a><a href="#" class="panel-toggle"><i class="fa fa-angle-down"></i></a><a href="#" class="panel-close"><i class="icon-trash"></i></a></div></div>
                <div class="panel-content widget-table">
                  <div class="withScroll mCustomScrollbar _mCS_12" data-height="300" style="height: 300px;"><div class="mCustomScrollBox mCS-light" id="mCSB_12" style="position:relative; height:100%; overflow:hidden; max-width:100%;"><div class="mCSB_container" style="position:relative; top:0;">
                    <table class="table table-striped">
                      <tbody>
                        @foreach ($attend as $item)
                        <tr>
                          <td><i class="c-primary">{{$item->firstname.' '.$item->lastname}}</i> clocked in</td>
                          <td>
                            <div class="badge badge-primary"><i class="icon-clock"></i>{{ Carbon\Carbon::parse($item->created_at)->diffForHumans()}}</div>
                          </td>
                        </tr>
                        @endforeach
                        
                      </tbody>
                    </table>
                  </div><div class="mCSB_scrollTools" style="position: absolute; display: block; opacity: 0;"><div class="mCSB_draggerContainer"><div class="mCSB_dragger" style="position: absolute; height: 286px; top: 0px;" oncontextmenu="return false;"><div class="mCSB_dragger_bar" style="position: relative; line-height: 286px;"></div></div><div class="mCSB_draggerRail"></div></div></div></div></div>
                </div>
              </div>
            </div>
            <div class="col-md-8">
              <div class="panel">
                <div class="panel-header panel-controls">
                  <h3><strong>Badges</strong></h3>
                <div class="control-btn"><a href="#" class="panel-reload hidden"><i class="icon-reload"></i></a><a class="hidden" id="dropdownMenu1" data-toggle="dropdown"><i class="icon-settings"></i></a><ul class="dropdown-menu pull-right" role="menu" aria-labelledby="dropdownMenu1"><li><a href="#">Action</a></li><li><a href="#">Another action</a></li><li><a href="#">Something else here</a></li></ul><a href="#" class="panel-popout hidden tt" title="Pop Out/In"><i class="icons-office-58"></i></a><a href="#" class="panel-maximize hidden"><i class="icon-size-fullscreen"></i></a><a href="#" class="panel-toggle"><i class="fa fa-angle-down"></i></a><a href="#" class="panel-close"><i class="icon-trash"></i></a></div></div>
                <div class="panel-content widget-table">
                  <div class="withScroll mCustomScrollbar _mCS_12" data-height="300" style="height: 300px;"><div class="mCustomScrollBox mCS-light" id="mCSB_12" style="position:relative; height:100%; overflow:hidden; max-width:100%;"><div class="mCSB_container" style="position:relative; top:0;">
                    <table class="table table-striped">
                      
                      <tbody>
                        @if(!empty($badgeprint) && $badgeprint->count())
                        @foreach ($badgeprint as $item)
                        <tr>
                          <td><i class="c-primary">{{$item->name}}</i> printed Badge for {{$item->firstname.' '.$item->lastname}}</td>
                          <td>
                            <div class="badge badge-primary"><i class="icon-clock"></i>{{ Carbon\Carbon::parse($item->created_at)->diffForHumans()}}</div>
                          </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                        <td valign="top" colspan="3" class="">
                            <div align="center"><center>No data available in table</center><br> <br>
                                <center><img src="{{asset('addnewitem.svg')}}" width="150"></center><br><br>
                            <div>
                        </td>
                        </tr>
                        @endif
                      </tbody>
                    </table>
                  </div><div class="mCSB_scrollTools" style="position: absolute; display: block; opacity: 0;"><div class="mCSB_draggerContainer"><div class="mCSB_dragger" style="position: absolute; height: 286px; top: 0px;" oncontextmenu="return false;"><div class="mCSB_dragger_bar" style="position: relative; line-height: 286px;"></div></div><div class="mCSB_draggerRail"></div></div></div></div></div>
                </div>
              </div>
            </div>
          </div> --}}
          <br><br><br><br><br><br><br><br>
          <div class="footer">
            <div class="copyright">
              <p class="pull-left sm-pull-reset">
                <span>Copyright <span class="copyright">©</span> 2021 </span>
                <span>oraCode</span>.
                <span>All rights reserved. </span>
              </p>
              <p class="pull-right sm-pull-reset">
                <span><a href="#" class="m-r-10">Support</a> | <a href="#" class="m-l-10 m-r-10">Terms of use</a> | <a href="#" class="m-l-10">Privacy Policy</a></span>
              </p>
            </div>
          </div>
        </div>

        @endsection