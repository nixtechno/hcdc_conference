<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    {{-- <meta http-equiv="refresh" content="3;url={{url('dashboard')}}" /> --}}
    <meta name="description" content="oraCode">
    <meta name="author" content="oraCode">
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
    
    <style>
    	.parent-bg {
              height: 550px;
              position: absolute;
              top: 35%;
              left: 30%;
              z-index: -1;
          }
    	body{
              background: url({{ asset('46766.jpg') }});
                background-size: cover;
                background-repeat: no-repeat;
                background-position: center
          }
    	.main-content .page-content{
            background: transparent
          }
    	.main-content{
            background: transparent
          }
  </style>
    
  </head>
  <body class="fixed-topbar fixed-sidebar theme-sdtd color-primary mailbox">
    <!--[if lt IE 7]>
    <p class="browsehappy">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
    <![endif]-->
    <section>
      <!-- BEGIN SIDEBAR -->
      
      <!-- END SIDEBAR -->
      <div class="main-content">
        <!-- BEGIN TOPBAR -->
        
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
