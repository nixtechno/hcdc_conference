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
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
    @if (request()->is('project/create'))
    <script>
       $(document).ready(function(){
        $("#exampleModal").modal({backdrop: "static"});
       });
    </script>
    @endif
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
          <div class="sidebar-top">   
            <h6 class="alert bg-primary">
              NIES 2022
            </h6>
          </div>
          <ul class="nav nav-sidebar">
            <li class="tm {{ (request()->is('dashboard_sales')) ? 'active' : '' }}"><a href="{{url('dashboard_sales')}}"><i class="glyphicon glyphicon-dashboard"></i><span data-translate="inbpx">Dashboard</span></a></li>
            <li class="tm {{ (request()->is('profiles_sales')) ? 'active' : '' }}"><a href="{{url('profiles_sales')}}"><i class="icons-faces-users-04"></i><span data-translate="portlets">Profiles</span></a></li>
            <li class="tm {{ (request()->is('coupon')) ? 'active' : '' }}"><a href="{{url('coupon')}}"><i class="icons-badges-votes-14"></i><span data-translate="portlets">Coupon</span></a></li>
            <li class="tm {{ (request()->is('sales_code')) ? 'active' : '' }}"><a href="{{url('sales_code')}}"><i class="fa fa-key"></i><span data-translate="portlets">Access Codes</span></a></li>
            <li class="nav-parent tm {{ (request()->is('sponsor*')) ? 'active' : '' }}">
              <a href=""><i class="icon-key"></i><span data-translate="profile">Sponsors</span>
              <span class="fa arrow"></span>
              </a>
              <ul class="children collapse" style="display:{{ (request()->is('sponsor*')) ? 'block' : '' }}">
                <li class="{{ (request()->is('sponsorsell')) ? 'active' : '' }}"><a href="{{url('sponsorsell')}}" data-translate="">Sponsors</a></li>
                <li class="{{ (request()->is('sponsorc*')) ? 'active' : '' }}"><a href="{{url('sponsorcsales')}}" data-translate="sms"> Sponsors Code Management</a></li>
              </ul>
            </li>
            
            <li class="nav-parent tm {{ (request()->is('attendance*')) ? 'active' : '' }}">
              <a href=""><i class="icon-calendar"></i><span data-translate="profile">Attendance</span>
              <span class="fa arrow"></span>
              </a>
              <ul class="children collapse" style="display:{{ (request()->is('attendance*')) ? 'block' : '' }}">
                <li class="{{ (request()->is('attendance')) ? 'active' : '' }}"><a href="{{url('attendance')}}" data-translate="sms"> Attendance</a></li>
                <li class=""><a href="{{url('general_attendance')}}" target="_blank" data-translate="">General Attendance</a></li>
                <li class=""><a href="{{url('plenary_attendance')}}" target="_blank" data-translate="">Plenary Attendance</a></li>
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
            <li class="nav-parent tm {{ (request()->is('communicate*')) ? 'active' : '' }}">
              <a href=""><i class="icons-chat-messages-16"></i><span data-translate="portlets">Communication</span>
              <span class="fa arrow"></span>
              </a>
              <ul class="children collapse" style="display:{{ (request()->is('communicate*')) ? 'block' : '' }};">
                <li class="{{ (request()->is('communicate/sms')) ? 'active' : '' }}"><a href="{{url('communicate/sms')}}" data-translate="sms"> SMS</a></li>
              </ul>
            </li>
          </ul>
          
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
    
    <a href="#" class="scrollup"><i class="fa fa-angle-up"></i></a> 
    {{-- <script src="{{ asset('assets/plugins/jquery/jquery-1.11.1.min.js') }}"></script> --}}
    <script src="{{ asset('assets/plugins/jquery/jquery-migrate-1.2.1.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/jquery-ui/jquery-ui-1.11.2.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/gsap/main-gsap.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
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
    <!-- END PAGE SCRIPT -->
  </body>
</html>
