<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    {{-- <meta http-equiv="refresh" content="3;url={{url('dashboard')}}" /> --}}
    <meta name="description" content="oraCode">
    <meta name="author" content="oraCode">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png')}}" type="image/png">
    <title>Brevity Anderson</title>
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" /> --}}
    {{-- <link href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css" rel="stylesheet"> --}}
    {{-- <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet"> --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>  
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
    <script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
    {{-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script> --}}
    <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>


    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" /> --}}
    {{-- <link href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css" rel="stylesheet"> --}}
    {{-- <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet"> --}}
    {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>  
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
    <script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script> --}}
    {{-- <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script> --}}
    {{-- <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script> --}}
    {{-- <script src="https://cdn.datatables.net/buttons/1.0.3/js/dataTables.buttons.min.js"></script> --}}
    {{-- <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.0.3/css/buttons.dataTables.min.css"> --}}
    
    {{-- <script src="/vendor/datatables/buttons.server-side.js"></script> --}}


    <link href='http://fonts.googleapis.com/css?family=Merriweather' rel='stylesheet' type='text/css'>
    <link href="{{ asset('assets/css/style.css')}}" rel="stylesheet">
    <link href="{{ asset('assets/css/theme.css')}}" rel="stylesheet">
    <link href="{{ asset('assets/css/ui.css')}}" rel="stylesheet">
    <script src="{{ asset('assets/plugins/modernizr/modernizr-2.6.2-respond-1.1.0.min.js')}}"></script>
    <!-- BEGIN PAGE STYLE -->
    <link href="{{ asset('assets/plugins/charts-morris/morris.min.css')}}" rel="stylesheet">
    <!-- END PAGE STYLE -->

    {{-- <script src="{{ asset('assets/plugins/jquery/jquery-1.11.1.min.js') }}"></script> --}}
    <script src="{{ asset('assets/plugins/jquery/jquery-migrate-1.2.1.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/jquery-ui/jquery-ui-1.11.2.min.js') }}"></script>
  </head>
  <body class="fixed-topbar fixed-sidebar theme-sdtd color-primary mailbox">
    <!--[if lt IE 7]>
    <p class="browsehappy">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->
    <section>
      <!-- BEGIN SIDEBAR -->
      <div class="sidebar sidebar-mailbox">
        <div class="logopanel">
          <h1>
            Bcomms
          </h1>
        </div>
        <div class="sidebar-inner">
          
          @if(request()->is('vip*'))
            @include('vip.partials.sidebar')
          @elseif(request()->is('virtual-attendance*'))
            @include('virtual-attendance.partials.sidebar')
          @else
          <ul class="nav nav-sidebar">
            <li class="tm {{ (request()->is('dashboard')) ? 'active' : '' }}"><a href="
              @if(Auth::user()->role =='Admin')
              {{url('dashboard')}}
              @else
              {{url('dashboard')}}
              @endif
              "><i class="glyphicon glyphicon-dashboard"></i><span data-translate="inbpx">Dashboard</span></a></li>
            <li class="tm {{ (request()->is('project')) ? 'active' : '' }}"><a href="{{url('project')}}"><i class="fa fa-ioxhost"></i><span data-translate="portlets">Project Info</span></a></li>
            <li class="nav-parent tm {{ (request()->is('profiles*')) ? 'active' : '' }}">
              <a href=""><i class="icons-faces-users-04"></i><span data-translate="profile">Profiles</span>
              <span class="fa arrow"></span>
              </a>
              <ul class="children collapse" style="display:{{ (request()->is('profiles*')) ? 'block' : '' }}">
                <li class="{{ (request()->is('profiles')) ? 'active' : '' }}"><a href="{{url('profiles')}}"> Active Profiles</a></li>
                <li class="{{ (request()->is('profiles/create')) ? 'active' : '' }}"><a href="{{url('profiles/create')}}"> New Profile</a></li>
                <li class="{{ (request()->is('profiles_approve')) ? 'active' : '' }}"><a href="{{url('profiles_approve')}}" data-translate="email">Pending Approval<span class="badge-rounded bg-red pull-right">
                  {{ DB::table('temp_profiles')->where('project_id',env('PROJECT_ID'))->count('id'); }}
                </span></a></li>
                <li class="{{ (request()->is('profiles/pregistration')) ? 'active' : '' }}"><a href="{{url('/pregistration')}}"> Pre Registrations</a></li>
                <li class="{{ (request()->is('profiles_trash')) ? 'active' : '' }}"><a href="{{url('profiles_trash')}}" data-translate="email"> Trash</a></li>
                <!--<li class=""><a href="{{url('email')}}" data-translate="email"> Logs</a></li>-->
              </ul>
            </li>
            {{-- <li class="tm"><a href="{{url('badges')}}"><i class="icons-badges-votes-14"></i><span data-translate="portlets">Badges</span></a></li> --}}
            
            
            
            <!--<li class="nav-parent tm {{ (request()->is('finance*')) ? 'active' : '' }}">-->
            <!--  <a href=""><i class="fa fa-credit-card"></i><span data-translate="profile">Financials</span>-->
            <!--  <span class="fa arrow"></span>-->
            <!--  </a>-->
            <!--  <ul class="children collapse" style="display:{{ (request()->is('finance*')) ? 'block' : '' }}">-->
            <!--    <li class="{{ (request()->is('finance_approve')) ? '' : '' }}"><a href="{{url('finance_approve')}}" >Pending Confirmation</a></li>-->
            <!--    <li class="tm {{ (request()->is('finance_transactions')) ? 'active' : '' }}"><a href="{{url('finance_transactions')}}"><span data-translate="portlets">Bank Payments</span></a></li>-->
                <!--<li class="tm {{ (request()->is('temp')) ? 'active' : '' }}"><a href="{{url('temp')}}"><span data-translate="portlets">Confirm Payments</span></a></li>-->
            <!--    <li class="tm {{ (request()->is('finance_transactions')) ? 'active' : '' }}"><a href="{{url('finance_transactions')}}"><span data-translate="portlets">All Payments</span></a></li>-->
            <!--    <li class="tm"><a href="{{url('finance_exchange')}}"><span data-translate="portlets">Exchange Rate </span></a></li>-->
            <!--    <li class="tm"><a href="{{url('finance_coupon')}}"><span data-translate="portlets">Coupon </span></a></li>-->
            <!--  </ul>-->
            <!--</li>-->
             <li class="nav-parent tm {{ (request()->is('finance*')) ? 'active' : '' }}">
              <a href=""><i class="fa fa-credit-card"></i><span data-translate="profile">Financials</span>
              <span class="fa arrow"></span>
              </a>
              <ul class="children collapse" style="display:{{ (request()->is('finance*')) ? 'block' : '' }}">
                <!--<li class="{{ (request()->is('finance_approve')) ? '' : '' }}"><a href="{{url('finance_approve')}}" >Pending Confirmation</a></li>-->
                <li class="tm {{ (request()->is('temp')) ? 'active' : '' }}"><a href="{{url('temp')}}"><span data-translate="portlets">Confirm Payments</span></a></li>
                <li class="tm {{ (request()->is('finance_transactions')) ? 'active' : '' }}"><a href="{{url('finance_transactions')}}"><span data-translate="portlets">Card Payments</span></a></li>
                <li class="tm"><a href="{{url('finance_exchange')}}"><span data-translate="portlets">Exchange Rate </span></a></li>
                <li class="tm"><a href="{{url('finance_coupon')}}"><span data-translate="portlets">Coupon </span></a></li>
                <li class="tm"><a href="{{url('finance_prices')}}"><span data-translate="portlets">Event Prices </span></a></li>
                <li class="tm"><a href="{{url('special_events')}}"><span data-translate="portlets">Special Event Payments </span></a></li>
              </ul>
            </li>
            
            <!--<li class="tm {{ (request()->is('code')) ? 'active' : '' }}"><a href="{{url('code')}}"><i class="fa fa-calendar"></i><span data-translate="portlets">Access Codes</span></a></li>-->
            
            <li class="nav-parent tm {{ (request()->is('code*')) ? 'active' : '' }}">
              <a href=""><i class="fa fa-key"></i><span data-translate="profile">Access Codes</span>
              <span class="fa arrow"></span>
              </a>
              <ul class="children collapse" style="display:{{ (request()->is('code*')) ? 'block' : '' }}">
                <li class="{{ (request()->is('code')) ? 'active' : '' }}"><a href="{{url('code')}}" data-translate="sms"> Sponsors/Partners Code Mgt</a></li>
                <li class="{{ (request()->is('code_others')) ? 'active' : '' }}"><a href="{{url('code_others')}}" data-translate="">Others</a></li>
              </ul>
            </li>

            @can('invite-manage')
            <li class="tm {{ request()->is('invites*') ? 'active' : '' }}"><a href="{{ route('invites.index') }}"><i class="fa fa-envelope-o"></i><span>Invitations</span></a></li>
            @endcan
            
            <li class="nav-parent tm {{ (request()->is('attendance*')) ? 'active' : '' }}">
              <a href=""><i class="icon-calendar"></i><span data-translate="profile">Attendance</span>
              <span class="fa arrow"></span>
              </a>
              <ul class="children collapse" style="display:{{ (request()->is('attendance*')) ? 'block' : '' }}">
                <li class="{{ (request()->is('attendance')) ? 'active' : '' }}"><a href="{{url('attendance')}}" data-translate="sms"> Attendance</a></li>
                <li class=""><a href="{{url('general_attendance')}}" target="_blank" data-translate="">General Attendance</a></li>               
                <!--<li class=""><a href="{{url('plenary_attendance')}}" target="_blank" data-translate="">Plenary Attendance</a></li>-->
              </ul>
            </li>
            
            <li class="{{ (request()->is('badgescan*')) ? 'active' : '' }}">
              <a href="{{url('onsitebadge')}}">
                <i class="icon-calendar"></i>
                <span data-translate="profile">Badge Printing</span>
              </a>
            </li>
            
            
             <li class="nav-parent tm {{ (request()->is('upload*')) ? 'active' : '' }}">
              <a href=""><i class="icon-picture"></i><span data-translate="profile">Uploads</span>
              <span class="fa arrow"></span>
              </a>
              <ul class="children collapse" style="display:{{ (request()->is('upload*')) ? 'block' : '' }}">
                <li class="{{ (request()->is('upload_invoice')) ? 'active' : '' }}"><a href="{{url('upload_invoice')}}" data-translate="sms">Invoice</a></li>
                <!--<li class="{{ (request()->is('upload_speaker')) ? 'active' : '' }}"><a href="{{url('upload_speaker')}}" data-translate="">Speakers</a></li>-->
                <li class="{{ (request()->is('upload_media')) ? 'active' : '' }}"><a href="{{url('upload_media')}}" data-translate="">Media</a></li>
                <!--<li class="{{ (request()->is('upload_exhibitor')) ? 'active' : '' }}"><a href="{{url('upload_exhibitor')}}"  data-translate="">Exhibitors</a></li>-->
                <!--<li class="{{ (request()->is('upload_others')) ? 'active' : '' }}"><a href="#" data-translate="">others</a></li>-->
              </ul>
            </li>
            <li class="{{ (request()->is('booth_summary')) ? 'active' : '' }}">
              <a href="{{url('booth_summary')}}"><i class="icons-documents-bookmarks-15"></i><span data-translate="profile">Booth Management</span></a>
              <!--<ul class="children collapse" style="display:{{ (request()->is('booth*')) ? 'block' : '' }}">-->
              <!--  <li class=""><a href="{{url('booth_summary')}}" data-translate="">Booth summary</a></li>-->
              <!--  <li class=""><a href="{{url('space_media')}}" data-translate="">Booth Status</a></li>-->
                <!--<li class=""><a href="{{url('space_exhibitor')}}"  data-translate=""></a></li>-->
                <!--<li class=""><a href="{{url('space_exhibitor')}}"  data-translate=""></a></li>-->
                <!--<li class=""><a href="#" data-translate="">others</a></li>-->
              <!--</ul>-->
            </li>
            <!--<li class="tm {{ (request()->is('users')) ? 'active' : '' }}"><a href="{{url('space')}}"><i class="icons-documents-bookmarks-15"></i><span data-translate="portlets">Booth Management</span></a></li>-->
            <li class="tm {{ (request()->is('sponsors*')) ? 'active' : '' }}"><a href="{{url('sponsors')}}"><i class="icon-key"></i><span data-translate="portlets">Sponsors/Partners </span></a></li>
            <li class="tm {{ (request()->is('speakers')) ? 'active' : '' }}"><a href="{{url('speakers')}}"><i class="fa fa-bullhorn"></i><span data-translate="portlets">Speakers </span></a></li>
            <li class="tm {{ (request()->is('media')) ? 'active' : '' }}"><a href="{{url('media')}}"><i class="icon-music-tone-alt"></i><span data-translate="portlets">Media </span></a></li>
            {{-- <li class="tm {{ (request()->is('users')) ? 'active' : '' }}"><a href="#"><i class="icon-list"></i><span data-translate="portlets">Hotel Bookings </span></a></li> --}}
            <li class="nav-parent tm {{ (request()->is('app*')) ? 'active' : '' }}">
              <a href=""><i class="icon-puzzle"></i><span data-translate="portlets">Mobile App</span>
              <span class="fa arrow"></span>
              </a>
              <ul class="children collapse" style="display:{{ (request()->is('app*')) ? 'block' : '' }};">
                <li class="{{ (request()->is('app/event')) ? 'active' : '' }}"><a href="{{url('app/event')}}" data-translate="sms"> Events</a></li>
                <li class="{{ (request()->is('app/speaker')) ? 'active' : '' }}"><a href="{{url('app/speaker')}}" data-translate="sms"> Speakers</a></li>
                <li class="{{ (request()->is('app/stream')) ? 'active' : '' }}"><a href="{{url('app/stream')}}" data-translate="sms"> Streams</a></li>
                <li class="{{ (request()->is('app/news')) ? 'active' : '' }}"><a href="{{url('app/news')}}" data-translate="sms"> News</a></li>
                <li class="{{ (request()->is('app/notify')) ? 'active' : '' }}"><a href="{{url('app/notify')}}" data-translate="sms"> Push Notifications</a></li>
              </ul>
            </li>
            <li class="nav-parent tm {{ (request()->is('booking*')) ? 'active' : '' }}">
              <a href=""><i class="icon-list"></i><span data-translate="profile">Hotel Bookings</span>
              <span class="fa arrow"></span>
              </a>
              <ul class="children collapse" style="display:{{ (request()->is('booking*')) ? 'block' : '' }}">
                <li class="{{ (request()->is('bookings')) ? 'active' : '' }}"><a href="{{url('bookings')}}" data-translate="sms">Hotel</a></li>
                <li class="{{ (request()->is('booking/hotel')) ? 'active' : '' }}"><a href="{{url('booking/hotel')}}" data-translate="">Bookings</a></li>
              </ul>
            </li>
            <li class="tm {{ (request()->is('vip*')) ? 'active' : '' }}">
              <a href="{{route('vip.dashboard')}}">
                <i class="icon-star"></i>
                <span data-translate="portlets">VIP Workflow</span>
              </a>
            </li>
            <li class="tm {{ (request()->is('virtual-attendance*')) ? 'active' : '' }}">
              <a href="{{ route('va.dashboard') }}">
                <i class="fa fa-ticket"></i>
                <span>Virtual Attendance</span>
              </a>
            </li>
            <li class="tm {{ (request()->is('roles*')) ? 'active' : '' }}"><a href="{{url('roles')}}"><i class="icon-user-following"></i><span data-translate="portlets">Roles </span></a></li>
            <li class="tm {{ (request()->is('users*')) ? 'active' : '' }}"><a href="{{url('users')}}"><i class="icon-users"></i><span data-translate="portlets">Users </span></a></li>
            <li class="nav-parent tm {{ (request()->is('communicate*')) ? 'active' : '' }}">
              <a href=""><i class="icons-chat-messages-16"></i><span data-translate="portlets">Communication</span>
              <span class="fa arrow"></span>
              </a>
              <ul class="children collapse" style="display:{{ (request()->is('communicate*')) ? 'block' : '' }};">
                <li class="{{ (request()->is('communicate/sms')) ? 'active' : '' }}"><a href="{{url('communicate/sms')}}" data-translate="sms"> SMS</a></li>
                <li class="{{ (request()->is('communicate/email')) ? 'active' : '' }}"><a href="{{url('communicate/email')}}" data-translate="email"> Email</a></li>
              </ul>
            </li>
            <li class="tm"><a href="{{url('onsite')}}" target="_blank"><i class="fa fa-graduation-cap"></i><span data-translate="portlets">Certificate Printing</span></a></li>
            <li class="tm {{ (request()->is('bulk_print')) ? 'active' : '' }}"><a href="{{url('bulk_print')}}"><i class="fa fa-building-o"></i><span data-translate="portlets">Bulk Print</span></a></li>
            <li class="tm {{ (request()->is('activity')) ? 'active' : '' }}"><a href="{{url('activity')}}"><i class="fa fa-history"></i><span data-translate="portlets">Activity log</span></a></li>
            <li class="tm {{ (request()->is('badge_activity')) ? 'active' : '' }}"><a href="{{url('badge_activity')}}"><i class="fa fa-qrcode"></i><span data-translate="portlets">Badge log</span></a></li>
          </ul>
          @endif
          {{-- <div class="sidebar-widgets m-b-30">
            <p class="menu-title widget-title">Labels <span class="pull-right"><a href="#" class="new-label"> <i class="icon-plus"></i></a></span></p>
            <ul class="labels">
              <li>
                <a href="#"><i class="fa fa-circle-o c-red"></i> Business</a> 
              </li>
              <li>
                <a href="#"><i class="fa fa-circle-o c-blue"></i> Family</a> 
              </li>
              <li>
                <a href="#"><i class="fa fa-circle-o c-green"></i> Friends</a> 
              </li>
              <li>
                <a href="#"><i class="fa fa-circle-o c-yellow"></i> Personal</a> 
              </li>
              <li class="add-label">
                <input type="text" placeholder="Label's name..." class="form-control input-sm">
              </li>
            </ul>
          </div> --}}
          {{-- <div class="sidebar-charts">
            <div id="chart-legend"></div>
            <div id="morris-chart-network" class="morris-full-content"></div>
          </div> --}}
          <div class="sidebar-footer clearfix">
            <a class="pull-left footer-settings" href="#" data-rel="tooltip" data-original-title="Settings">
            <i class="icon-settings"></i></a>
            <a class="pull-left toggle_fullscreen" href="#" data-rel="tooltip" data-original-title="Fullscreen">
            <i class="icon-size-fullscreen"></i></a>
            <a class="pull-left" href="#" data-rel="tooltip" data-original-title="Lockscreen">
            <i class="icon-lock"></i></a>
             <a class="pull-left btn-effect" data-modal="modal-1" data-rel="tooltip" data-original-title="Logout" href="{{ route('logout') }}" onclick="event.preventDefault();
             document.getElementById('logout-form').submit();"><i class="icon-power"></i>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
              
          </div>
        </div>
      </div>
      <!-- END SIDEBAR -->
      <div class="main-content">
        <!-- BEGIN TOPBAR -->
        <div class="topbar">
          <div class="header-left">
            <div class="topnav">
              <a class="menutoggle" href="#" data-toggle="sidebar-collapsed"><span class="menu__handle"><span>Menu</span></span></a>
              {{-- <ul class="nav nav-icons">
                <li><a href="#" class="toggle-sidebar-top"><span class="icon-user-following"></span></a></li>
              </ul> --}}
            </div>
          </div>
          <div class="header-right">
            <ul class="header-menu nav navbar-nav">
              <!-- BEGIN NOTIFICATION DROPDOWN -->
              <li class="dropdown" id="notifications-header">
                <a href="#" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                <i class="icon-bell"></i>
                <span class="badge badge-danger badge-header">{{ DB::table('activitylogs')->where('user_id', Auth::user()->id)->count('id') }}</span>
                </a>
                @if (DB::table('activitylogs')->where('user_id', Auth::user()->id)->count('id'))
                <ul class="dropdown-menu">
                  <li>
                    <ul class="dropdown-menu-list withScroll" data-height="220">
                      {{$items = DB::table('activitylogs')

                      ->where('user_id', Auth::user()->id)
                      ->paginate(20)

                      }}
                      @foreach ($items as $item)

                      <li>

                        <a href="#">
                        {{$item->activity}}

                        <span class="dropdown-time">{{$item->created_at}}</span>

                        </a>

                      </li>

                      @endforeach
                    </ul>
                  </li>
                  <li class="dropdown-footer clearfix">
                    <a href="#" class="pull-left">See all notifications</a>
                    <a href="#" class="pull-right">
                    <i class="icon-settings"></i>
                    </a>
                  </li>
                </ul>
                @endif
              </li>
              <!-- END NOTIFICATION DROPDOWN -->
    
              <!-- BEGIN USER DROPDOWN -->
              <li class="dropdown" id="user-header">
                <a href="#" data-toggle="dropdown" data-hover="dropdown" data-close-others="true">
                {{-- <img src="{{asset('images.png')}}" alt="user image"> --}}
                <i class="icon-user"></i> <span class="username">{{ Auth::user()->name }}</span>
                </a>
                <ul class="dropdown-menu">
                  <li>

                    <a href="{{ route('logout') }}" onclick="event.preventDefault();

                                                     document.getElementById('logout-form').submit();"><i class="icon-logout"></i><span>Logout</span></a>

                                                     <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">

                                        @csrf

                                    </form>

                  </li>
                </ul>
              </li>
              <!-- END USER DROPDOWN -->
            </ul>
          </div>
          <!-- header-right -->
        </div>
        <!-- END TOPBAR -->
        <!-- BEGIN PAGE CONTENT -->
        {{-- <div class="page-content page-app mailbox"> --}}
        {{-- <div class="page-content page-app mailbox"> --}}
          {{-- <section class="app"> --}}
            @yield('content')
          {{-- </section> --}}
          {{-- <div class="footer">
            <div class="copyright">
              <p class="pull-left sm-pull-reset">
                <span>Copyright <span class="copyright">©</span> 2021 </span>
                <span><a href="https://oracode.net">oraCode</a></span>.
                <span>All rights reserved. </span>
              </p>
              <p class="pull-right sm-pull-reset">
                <span><a href="#" class="m-r-10">Support</a> | <a href="#" class="m-l-10 m-r-10">Terms of use</a> | <a href="#" class="m-l-10">Privacy Policy</a></span>
              </p>
            </div>
          </div> --}}
        {{-- </div> --}}
        <!-- END PAGE CONTENT -->
      </div>
      <!-- END MAIN CONTENT -->
    </section>
    <script src="assets/plugins/noty/jquery.noty.packaged.min.js"></script>
    <a href="#" class="scrollup"><i class="fa fa-angle-up"></i></a> 
    {{-- <script src="{{ asset('assets/plugins/jquery/jquery-1.11.1.min.js') }}"></script> --}}
    <script src="{{ asset('assets/plugins/jquery/jquery-migrate-1.2.1.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/jquery-ui/jquery-ui-1.11.2.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/gsap/main-gsap.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
    @if (request()->is('project/create'))
    <script>
       $(document).ready(function(){
        $("#exampleModal").modal({backdrop: "static"});
       });
    </script>
    @endif
    <script src="{{ asset('assets/plugins/jquery-cookies/jquery.cookies.min.js') }}"></script> <!-- Jquery Cookies, for theme -->
    <script src="{{ asset('assets/plugins/jquery-block-ui/jquery.blockUI.min.js') }}"></script> <!-- simulate synchronous behavior when using AJAX -->
    <script src="{{ asset('assets/plugins/translate/jqueryTranslator.min.js') }}"></script> <!-- Translate Plugin with JSON data -->
    <script src="{{ asset('assets/plugins/bootbox/bootbox.min.js') }}"></script> <!-- Modal with Validation -->
    <script src="{{ asset('assets/plugins/mcustom-scrollbar/jquery.mCustomScrollbar.concat.min.js') }}"></script> <!-- Custom Scrollbar sidebar -->
    <script src="{{ asset('assets/plugins/bootstrap-dropdown/bootstrap-hover-dropdown.min.js') }}"></script> <!-- Show Dropdown on Mouseover -->
    <script src="{{ asset('assets/plugins/charts-sparkline/sparkline.min.js') }}"></script> <!-- Charts Sparkline -->
    <script src="{{ asset('assets/plugins/retina/retina.min.js') }}"></script> <!-- Retina Display -->
    <script src="{{ asset('assets/plugins/select2/select2.min.js') }}"></script> <!-- Select Inputs -->
    <script src="{{ asset('assets/plugins/icheck/icheck.min.js') }}"></script> <!-- Checkbox & Radio Inputs -->
    <script src="{{ asset('assets/plugins/backstretch/backstretch.min.js') }}"></script> <!-- Background Image -->
    <script src="{{ asset('assets/plugins/bootstrap-progressbar/bootstrap-progressbar.min.js') }}"></script> <!-- Animated Progress Bar -->
    <script src="{{ asset('assets/plugins/charts-chartjs/Chart.min.js') }}"></script>
    <script src="{{ asset('assets/js/builder.js') }}"></script> <!-- Theme Builder -->
    <script src="{{ asset('assets/js/sidebar_hover.js') }}"></script> <!-- Sidebar on Hover -->
    <script src="{{ asset('assets/js/application.js') }}"></script> <!-- Main Application Script -->
    <script src="{{ asset('assets/js/plugins.js') }}"></script> <!-- Main Plugin Initialization Script -->
    <script src="{{ asset('assets/js/widgets/notes.js') }}"></script> <!-- Notes Widget -->
    <script src="{{ asset('assets/js/quickview.js') }}"></script> <!-- Chat Script -->
    <script src="{{ asset('assets/js/pages/search.js') }}"></script> <!-- Search Script -->
    <!-- BEGIN PAGE SCRIPT -->
     <!-- BEGIN PAGE SCRIPT -->
     <script src="{{ asset('assets/plugins/switchery/switchery.min.js') }}"></script> <!-- IOS Switch -->
     <script src="{{ asset('assets/plugins/bootstrap-tags-input/bootstrap-tagsinput.min.js') }}"></script> <!-- Select Inputs -->
     <script src="{{ asset('assets/plugins/dropzone/dropzone.min.js') }}"></script>  <!-- Upload Image & File in dropzone -->
     <script src="{{ asset('assets/js/pages/form_icheck.js') }}"></script>  <!-- Change Icheck Color - DEMO PURPOSE - OPTIONAL -->
     <!-- END PAGE SCRIPT -->
    <script src="{{ asset('assets/plugins/slick/slick.min.js') }}"></script> <!-- Slider -->
    <script src="{{ asset('assets/plugins/skycons/skycons.min.js') }}"></script> <!-- Animated Weather Icons -->
    <script src="{{ asset('assets/plugins/quicksearch/quicksearch.min.js') }}"></script> <!-- Search in HTML -->
    <script src="{{ asset('assets/js/pages/icons.js') }}"></script>
    @stack('scripts')
    <!-- END PAGE SCRIPT -->
  </body>
</html>
