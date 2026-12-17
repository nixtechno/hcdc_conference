<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Nigeria International Energy Summit 2026</title>
	<link rel="icon" href="{{ asset('brev2/favicon.png')}}" type="image/png" sizes="16x16">
    @include('includes2023.css')
	{!! NoCaptcha::renderJs() !!}
	<style>
	    .h6{
	        font-weight: bold;
	        letter-spacing: 1.5px;
	    }
	    .tacbox{
	        font-weight: bold !important;
	        letter-spacing: 1.5px;
	        margin-top: 20px;
	    }
	</style>
	@yield('local_css')
</head>
<body>
    @include('includes2023.topbar')
    @yield('header')
    @yield('content')
    @include('includes2023.footer')

    @include('includes2023.script')
    <script src="{{ asset('brev/js/jquery.steps.js')}}"></script>
    <script src="{{ asset('brev/js/jquery-ui.min.js')}}"></script>
    <script src="{{ asset('brev/js/main.js')}}"></script>
    <script>
        $('.backBtn').click(function(e){
            e.preventDefault();
            window.history.back();
        });
    </script>
    <script>
        var selector = document.getElementsByClassName("selectCountry");
        if (typeof countries !== 'undefined') {
            for (let u = 0; u < selector.length; u++) {
                const element = selector[u];
                for (var i = 0; i < countries.length; i++) {
                    var option = document.createElement("option"); 
                    var txt = document.createTextNode(countries[i]);
                    option.appendChild(txt);
                    option.setAttribute("value",countries[i]);
                    element.insertBefore(option,element.lastChild);
                }
            }
        }
    </script>
    <script>
        var inputv = document.getElementsByClassName("phoneCount");
        
        if (inputv.length > 0 && typeof window.intlTelInput !== 'undefined') {
            for (let u = 0; u < inputv.length; u++) {
                const cont_drop = inputv[u];
                window.intlTelInput(cont_drop, {
                  utilsScript: "{{ asset('brev/build_no/js/utils.js') }}",
                });
            }
            
            $('#experienceNo').on('change',function(){
                for (let u = 0; u < inputv.length; u++) {
                    const cont_drop = inputv[u];
                    window.intlTelInput(cont_drop, {
                      utilsScript: "{{ asset('brev/build_no/js/utils.js') }}",
                    });
                }   
            })
        }
    </script>
    @yield('local_script')
</body>
</html>
