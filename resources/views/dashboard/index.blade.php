@extends('layouts.master')
@section('content')
<div class="page-content">
          <div class="header">
            <h2><strong>Dashboard</strong></h2>
          </div>
          <div class="row m-t-10"><a href="{{url('profiles')}}">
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
            </div></a><a href="{{url('profiles_approve')}}">
            <div class="col-xlg-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <div class="panel">
                <div class="panel-content widget-info bg-red">
                  <div class="row">
                    <div class="left">
                      <i class="icon-clock bg-light"></i>
                    </div>
                    <div class="right">
                      <p class="number">{{$napcount}}</p>
                      <p class="text" style="color: #fff"><strong>Pending Approval Profiles</strong></p>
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
          <div class="row m-t-10"><a href="{{url('feedback')}}">
            <div class="col-xlg-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <div class="panel">
                <div class="panel-content widget-info">
                  <div class="row">
                    <div class="left">
                      <i class="icon-microphone bg-pink"></i>
                    </div>
                    <div class="right">
                      <p class="number"></p>
                      <p class="text">Feedbacks</p>
                    </div>
                  </div>
                </div>
              </div>
            </div></a><a href="{{url('financials')}}">
            <div class="col-xlg-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <div class="panel">
                <div class="panel-content widget-info">
                  <div class="row">
                    <div class="left">
                      <i class="fa fa-credit-card bg-blue"></i>
                    </div>
                    <div class="right">
                      <p class="number countup" data-from="0" data-to="575" data-suffix="k">$0</p>
                      <p class="text">Received Payments</p>
                    </div>
                  </div>
                </div>
              </div>
            </div></a><a href="{{url('users')}}">
            <div class="col-xlg-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <div class="panel">
                <div class="panel-content widget-info">
                  <div class="row">
                    <div class="left">
                      <i class="icon-user bg-aero"></i>
                    </div>
                    <div class="right">
                      <p class="number countup" data-from="0" data-to="463" data-suffix="k">{{$ucount}}</p>
                      <p class="text">Administrators</p>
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
          <div class="row m-t-10"><a href="{{url('sponsors')}}">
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
            </div></a><a href="{{url('booking/hotel')}}">
            <div class="col-xlg-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <div class="panel">
                <div class="panel-content widget-info">
                  <div class="row">
                    <div class="left">
                      <i class="fa fa-umbrella bg-blue"></i>
                    </div>
                    <div class="right">
                      <p class="number">{{0}}</p>
                      <p class="text">Total Bookings</p>
                    </div>
                  </div>
                </div>
              </div>
            </div></a><a href="{{url('communicate/email')}}">
            <div class="col-xlg-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
              <div class="panel">
                <div class="panel-content widget-info">
                  <div class="row">
                    <div class="left">
                      <i class="icon-envelope bg-green"></i>
                    </div>
                    <div class="right">
                      <p class="number countup" data-from="0" data-to="463" data-suffix="k">0</p>
                      <p class="text">Sent Emails</p>
                    </div>
                  </div>
                </div>
              </div>
            </div></a>
          </div>
              <div class="widget-cash-in-hand">
                <div class="cash">
                  <div class="number c-primary">{{$vip}}</div>
                  <div class="txt">VIP</div>
                </div>
                <div class="cash">
                  <div class="number c-red">{{$speaker}}</div>
                  <div class="txt">SPEAKERS</div>
                </div>
                <div class="cash">
                  <div class="number c-green">{{$loc}}</div>
                  <div class="txt">LOC</div>
                </div>
                <div class="cash">
                  <div class="number c-purple">{{$staff}}</div>
                  <div class="txt">STAFF</div>
                </div>
                <div class="cash">
                  <div class="number c-blue">{{$attendee}}</div>
                  <div class="txt">ATTENDEE</div>
                </div>
                <div class="cash">
                  <div class="number c-orange">{{$delegate}}</div>
                  <div class="txt">DELEGATES</div>
                </div>
                <div class="cash">
                  <div class="number c-purple">{{$media}}</div>
                  <div class="txt">MEDIA</div>
                </div>
                <div class="cash">
                  <div class="number c-blue">{{$exhibitor}}</div>
                  <div class="txt">EXHIBITOR</div>
                </div>
                <div class="cash">
                  <div class="number c-orange">{{$visitor}}</div>
                  <div class="txt">VISITORS</div>
                </div>
                <div class="cash">
                  <div class="number c-orange">{{$guest}}</div>
                  <div class="txt">GUEST</div>
                </div>
                <div class="cash">
                  <div class="number c-orange">{{$support}}</div>
                  <div class="txt">SUPPORT</div>
                </div>
              </div>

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