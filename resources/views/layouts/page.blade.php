<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Nigeria International Energy Summit</title>

	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	
	<!--Favicon-->
	<link rel="icon" href="{{ asset('brev2/favicon.png')}}" type="image/png" sizes="16x16">
	
	<!-- Font-->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="{{ asset('brev2/css/opensans-font.css')}}"> 
	<link rel="stylesheet" type="text/css" href="{{ asset('brev2/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css')}}">

	<!-- Main Style Css -->
	<link rel="stylesheet" type="text/css" href="{{ asset('brev2/css/style3.css')}}"/>
	<link rel="stylesheet" type="text/css" href="{{ asset('brev2/css/demo.css')}}"/>
	<link rel="stylesheet" type="text/css" href="{{ asset('brev2/css/style.css')}}"/>
	<link rel="stylesheet" type="text/css" href="{{ asset('brev2/css/footer.css')}}"/>
	<link rel="stylesheet" type="text/css" href="{{ asset('brev2/css/bar.css')}}"/>
	<link rel="stylesheet" type="text/css" href="{{ asset('brev/fonts/font-awesome/css/font-awesome.min.css')}}">

	<style>
    	html,body{
    	    background: #fff;
    	}
	    .social-media{
			background: green;
			margin-top: -10px;
			padding: 3px;
			display: flex;
			justify-content: flex-end;
			padding-right: 30px;
		}
		.social-media i{
			color: #fff;
			font-size: 14px;
			margin-left: 35px;
		}
		.button1 {
			background-color: #4CAF50; /* Green */
			border: none;
			color: white;
			padding: 15px 32px;
			text-align: center;
			text-decoration: none;
			display: inline-block;
			font-size: 16px;
			margin: 4px 2px;
			cursor: pointer;
			-webkit-transition-duration: 0.4s; /* Safari */
			transition-duration: 0.4s;
			}

			.button2 {
			    box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.19);
			}

			.button3:hover {
    			box-shadow: 0 12px 16px 0 rgba(0,0,0,0.24),0 17px 50px 0 rgba(0,0,0,0.19);
    			text-decoration: none;
    			color: white;
    			text-transform: uppercase;
			}

			.step-up {
				cursor: pointer;
			}

			.step-up:hover {
				box-shadow: 0 12px 16px 0 rgba(0,0,0,0.24),0 17px 50px 0 rgba(0,0,0,0.19);

			}
        	.pos-rl{
        	    position: relative !important;
        	}
        	.backBtn{
        	    padding: 13px 25px;
        	    background: #cc0505;
        	    border: 0px;
        	    margin-bottom: 5px;
        	    margin-right: 10px;
        	    margin-left: 10px;
        	    color: #fff;
        	    border-radius: 5px;
        	}
        	.backBtn:hover{
        	    text-decoration: none !important;
        	    color: #fff !important;
        	}
        	.required_txt{
        	    font-weight: bold !important;
        	    color: red !important;
        	}
        	.tacbox{
        	    display: flex;
        	    margin-top: 50px;
        	}
        	.tacbox input{
        	    margin-left: -120px !important;
        	}
        	.tacbox label{
        	    margin: 0px;
        	    margin-left: -120px !important;
        	    margin-top: -5px !important;
        	}
        	.h6,label{
        	    width: 100% !important;
        	}
        	.form-control{
        	    margin-top: 20px;
        	}
	</style>
	
	{!! NoCaptcha::renderJs() !!}

</head>
<body>
	
	<!-- top bar section -->
	<div class="top-bar">
	    <div class="social-media">
			<div></div>
			<div></div>
			<div class="d-flex">
				<a href="https://www.facebook.com/EnergySummitNGR"><i class="fa fa-facebook"></i></a>
				<a href="https://twitter.com/EnergySummitNGR"><i class="fa fa-twitter"></i></a>
				<a href="https://www.linkedin.com/company/nigeria-international-energy-summit"><i class="fa fa-linkedin"></i></a>
				<a href="https://www.youtube.com/c/NigeriaInternationalEnergySummit"><i class="fa fa-youtube"></i></a>
			</div>
		</div>
		<div class="img-bar">
			<img src="{{ asset('2023_banner.png')}}" alt="">
		</div>
		<div class="responsive-control">
			<div class="bar-holder"><i class="fa fa-bars"></i></div>
		</div>
		<div class="top-bar-links" id="topbar">
			<div class="bar-holder">
				<a href="https://nigeriaenergysummit.com/">
					<div class="link-box">Home</div>
				</a>
				<a href="https://nigeriaenergysummit.com/about/">
					<div class="link-box">about</div>
				</a>
				<a href="https://nigeriaenergysummit.com/conference-agenda-2/">
					<div class="link-box">conference agenda</div>
				</a>
				<a href="https://nigeriaenergysummit.com/n-i-p-s-2021-post-event-summary/">
					<div class="link-box">post event report
					
						<div class="nies-dropdown">
							<div><a href="">NIES 2022</a></div>
							<div><a href="">NIPS 2021</a></div>
							<div><a href="">the decade of gas</a></div>
						</div>
					</div>
				</a>
				<a href="http://reg.nigeriaenergysummit.com/">
					<div class="link-box active">2023 Registration
						<div class="nies-dropdown">
							<div><a href="https://reg.nigeriaenergysummit.com/">2022 registration</a></div>
							<div><a href="https://reg.nigeriaenergysummit.com/preupload">track booking</a></div>
						</div>
					</div>
				</a>
				<a target="_blank" href="https://exhibition.nigeriaenergysummit.com/">
					<div class="link-box">2023 exhibition</div>
				</a>
				<a href="https://nigeriaenergysummit.com/sponsor/">
					<div class="link-box"> SPONSORSHIP </div>
				</a>
				<a href="https://www.smartsurvey.co.uk/s/D2OTZU/">
					<div class="link-box"> GALLERY</div>
				</a>
			</div>
		</div>
	</div>
	<!-- top bar section -->
	
	<div class="page-content">
		@yield('header')

		<div class="wizard-v6-content">
			<div class="wizard-form">
		        @yield('content')
			</div>
		</div>
	</div>

	<footer class="footer-nips">
		<div class="footer-link-box">
			<h6 class="big-follow">follow us on</h6>
			<div class="media-links">
				<a href="https://twitter.com/EnergySummitNGR">
					<i class="fa fa-twitter"></i>
				</a>
				<a href="https://www.facebook.com/EnergySummitNGR">
					<i class="fa fa-facebook"></i>
				</a>
				<a href="https://www.linkedin.com/company/nigeria-international-energy-summit">
					<i class="fa fa-linkedin"></i>
				</a>
				<a href="https://www.youtube.com/c/NigeriaInternationalEnergySummit">
					<i class="fa fa-youtube"></i>
				</a>
			</div>
		</div>
		<div class="footer-link-box">
			<h6 class="footer-header">mayfair, london</h6>
			<div class="inward-links">
				<h6>
					15 stratton street,<br> W1J 8LQ united Kingdom<br> +44 (0)203 890 8574
				</h6>
			</div>
		</div>
		<div class="footer-link-box">
			<h6 class="footer-header">wuse ii, abuja</h6>
			<div class="inward-links">
				<h6>
					No. 4 masuku close,
					<br>durban street, ademola adetokunbo
					<br>abuja, nigeria<br>
					+234 815 955 8287<br> 
                    +234 802 324 1280<br>
                    +234 706 334 5050
				</h6>
			</div>
		</div>
		<div class="footer-link-box">
			<h6 class="footer-header">office of the permanent secretary</h6>
			<div class="inward-links">
				<h6>
					Federal Ministry of Petroleum <br> Resources<br> Block D, 6th floor NNPC Towers
					Central Business District, Abuja
				</h6>
			</div>
		</div>
	</footer>
	<div class="bottom-bar">
		<h6>Copyrights 2021 - All Rights Reserved 
			<a href="http://www.brevityanderson.com/" class="highlighted-link">Brevity Anderson</a>
			| Web Development by <a href="http://www.brevityanderson.com/" class="highlighted-link">Brevity Anderson</a>
		</h6>
	</div>

	<script src="{{ asset('brev2/js/jquery-3.3.1.min.js')}}"></script>
	<script src="{{ asset('brev2/js/jquery.steps.js')}}"></script>
	<script src="{{ asset('brev2/js/jquery-ui.min.js')}}"></script>
	<script src="{{ asset('brev2/js/main.js')}}"></script>
	<script>
		$(window).on('scroll', function () {
			var scroll = $(window).scrollTop(),
			mainHeader = $('#topbar');
			// menubar switch/changes with scroll action
			if (scroll > 150) {
				mainHeader.addClass("fixed-top");
			} else {
				mainHeader.removeClass("fixed-top");
			}
		});
		
        $('.backBtn').click(function(){
            window.history.go(-1); return false;
        })
        var bn = 0;
        $('.bar-holder').click(function () {
            if(bn == 0){
                $('#topbar').css('display','block')
                bn = 1;
            }else{
                $('#topbar').css('display','none')
                bn = 0;
            }
        })
	</script>
	
	<script>
    	var countries = new Array("Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria", "Burkina Faso", "Burma", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Central African Republic", "Chad", "Chile", "China", "Colombia", "Comoros", "Congo, Democratic Republic", "Congo, Republic of the", "Costa Rica", "Cote d'Ivoire", "Croatia", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Fiji", "Finland", "France", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Greece", "Greenland", "Grenada", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, North", "Korea, South", "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania", "Luxembourg", "Macedonia", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Mauritania", "Mauritius", "Mexico", "Micronesia", "Moldova", "Mongolia", "Morocco", "Monaco", "Mozambique", "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Norway", "Oman", "Pakistan", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Poland", "Portugal", "Qatar", "Romania", "Russia", "Rwanda", "Samoa", "San Marino", " Sao Tome", "Saudi Arabia", "Senegal", "Serbia and Montenegro", "Seychelles", "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "Spain", "Sri Lanka", "Sudan", "Suriname", "Swaziland", "Sweden", "Switzerland", "Syria", "Taiwan", "Tajikistan", "Tanzania", "Thailand", "Togo", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe");
    	var selector = document.getElementsByClassName("selectCountry");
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
    </script>
    
    <script>
        
        
        function validateUpload(files,file_size, btn_id,extensions){
            var sz = files;
            var size = sz.size;
            var r_size = Math.round(size / 1024);
            var r_type = sz.type;
            var alert_wrong_file = 0;
            var newSelect;
            
            if (r_size >= file_size) {
                var mb = r_size/1000;
                if(r_size < 1000){
                    newSelect = r_size+'kb';
                }else{
                    newSelect = r_size/1000+'mb';
                }
                
                if(mb > 1000){
                    alert('invalid file size, maximum of '+ mb + 'mb' + ', You selected a file size of' + newSelect);
                }else{
                    alert('invalid file size, maximum of '+ file_size + 'kb' + ', You selected a file size of ' + newSelect);
                }
                $(btn_id).attr('disabled','true');
            }else{
                if(extensions !== null){
                    var file_n = sz.name;
                    var raw_name = file_n.split(".");
                    var ext = raw_name[1];
                    if($.inArray(ext,extensions)===-1){
                        $(btn_id).attr('disabled','true');
                        alert('invalid file extension, only ' + extensions + ' file formats are accepted');
                    }else{
                        $(btn_id).removeAttr('disabled');
                    }
                }else{
                    alert('file extensions not set');
                }
            }
        }
        
        $('#file_btn').on('change',function(){
            var file = this.files[0];
            validateUpload(file,4500, '#upload_btn',['jpg','jpeg','png','pdf']);
        })
        
        // $('form').on('submit',function(){
        //     var selections = $('select').val();
        //     if(selections == '' || selections == "-- Select title --" || selections == '-- select country --' || selections == '-- Select country --' 
        //     || selections == '-- Select --' || selections == null || selections == '-- Select Country' || selections == 'Select title' || selection == '--Select--'){
        //         alert('invalid select value');
        //         return false;
        //     }else{
        //         return true;
        //     }
        // })
    </script>
	

</body>
</html>