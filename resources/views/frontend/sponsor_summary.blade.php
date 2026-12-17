<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nigeria International Energy Summit</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0px;
            font-family: Montserrat;
        }

        .nav-menu {
            height: 70px;
            width: 100%;
            background-color: #fff;
            position: fixed;
            display: flex;
            justify-content: space-between;
            padding: 10px 5px;
            border: solid 0.3px rgba(19, 126, 28, 0.096);
            z-index: 9999;
        }

        .nav-menu>.nav-header {
            display: inline;
        }

        .nav-menu>.nav-header>.nav-title {
            display: inline-block;
            font-size: 22px;
            color: #fff;
            font-weight: 550;
            font-family: Arial, Helvetica, sans-serif;
            padding: 10px 10px 10px 10px;
        }
        
        .alert-bg{
            background: rgb(172, 4, 4);
            padding: 3px 6px;
            color: #fff;
            border-radius: 50%;
            font-size: 10px;
            position: relative;
            top: -2px;
        }
        .ps-rl{
            position: relative
        }
        .custom-tabs{
            background: transparent;
            margin-top: 80px;
        }
        .nav-title{
            color: #137e1c !important;
            font-family: Montserrat !important;
            font-size: 20px !important;
        }
        .logo{
            height: 50px;
            width: 50px;
            border-radius: 50%;
            margin-top: 0px;
        }
        .center-txt{
            font-size: 20px;
            color: #137e1c;
            margin-top: 15px;
        }
        .tab-click{
            border-radius: 0px !important;
            color: #137e1c !important;
            padding: 5px 19px;
            border-top-left-radius: 20px !important;
            border-top-right-radius: 20px !important;
            border-bottom: 0px !important;
        }
        .tab-click.active{
            border-radius: 0px !important;
            border-top: solid 2px #b9b9b9 !important;
            background: #137e1c !important;
            color: #fff !important;
            border-top-left-radius: 20px !important;
            border-top-right-radius: 20px !important;
        }
        .sponsor-box{
            position: fixed;
            height: 100%;
            background: #fff;
            width: 20%;
            box-shadow: -4px 14px 12px 0px rgb(0 ,0 ,0, 0.3);
            z-index: 999;
            transition: .3s ease;
            left: 0px;
            top: 0px;
            padding-top: 60px;
        }
        .sponsor-box.active{
            left: 0px;
        }

        .nav-btn{
            margin-top: 10px;
            display: none;
            cursor: pointer;
        }
        .nav-btn div{
            width: 25px;
            height: 2px;
            background: black;
            margin-top: 5px;
        }
        .profile-logo{
            margin-top: 50px;
            height: 150px;
        }
        .nav-header{
            margin-left: 10px;
        }
        .card-form{
            padding: 20px;
            background: #fff;
            box-shadow: 0px 1px 12px 0px rgba(0,0,0,.15);
            margin-top: 20px;
        }
        .h6{
            font-size: 14px;
            margin-top: 12px;
        }

        /* responsive controls */
        @media only screen and (min-width: 320px) and (max-width: 479px){
            .center-txt{
                font-size: 16px
            }
            .nav-btn{
                display: block;
            }
            .sponsor-box{
                width: 60%;
                left: -1500px;
            }
        }

        @media only screen and (min-width: 479px) and (max-width: 768px){
            .nav-links{
                display: none;
            }
            .nav-links .btn-logout{
                display: block !important
            }
            .nav-btn{
                display: block;
            }
            .sponsor-box{
                width: 80%;
                left: -1000px;
            }
            .nav-header{
                margin-left: 20px;
            }
            .nav-title{
                font-size: 17px !important;
            }
        }

        @media only screen and (min-width: 768px) and (max-width: 991px){
            .nav-links{
                display: none;
            }
            .nav-links .btn-logout{
                display: block !important
            }
            .nav-btn{
                display: block;
            }
            .sponsor-box{
                width: 80%;
                left: -1500px;
            }
            .nav-header{
                margin-left: 20px;
            }
            .nav-title{
                font-size: 17px !important;
            }
        }
        .phoneCount{
            width: 100% !important;
        }
        .iti{
            width: 100%;
        }
        .sponsor-title{
            font-size: 16px;
            text-transform: uppercase;
            font-weight: 900;
            margin-top: 40px
        }
        .summary-label{
            font-size: 15px;
            font-weight: bold
        }
        .btn-logout{
            margin-right: 20px;
            margin-top: -10px;
            color: #fff !important;
            border-radius: 0px;
        }
    </style>
</head>

<body>
    <div class="nav-menu">
        <div class="nav-header">
            <img src="https://reg.nigeriaenergysummit.com/uploads/nies2022.png" class="logo" alt="">
            <h5 class="nav-title">Nigeria International Energy Summit</h5>
        </div>


        <div class="nav-links">
            <h1 class="center-txt"><b></b>Company Name</b></h1>
        </div>
        
        
        <div class="nav-links logout">
            <h1 class="center-txt"><a class="btn btn-danger btn-logout">Logout</a></h1>
        </div>

        <div class="nav-btn">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    <div class="col-lg-12" style="padding: 15px">
        <div class="row">
            <div class="col-lg-3">
                <div class="sponsor-box">
                    <div class="d-flex justify-content-center">
                        <img src="https://reg.nigeriaenergysummit.com/uploads/nies2022.png" class="profile-logo" alt="">
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        <h6>Company Name</h6>
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        <form method="POST" action="{{route('sponsor_save_final')}}">{{ csrf_field() }} 
                            <div class="d-block">
                                <a href="#" class="backBtn btn-danger mr-2 btn">Back</a>
                                <input type="text" hidden value="{{ $codes }}" name="code_gen">
                                <button class="btn btn-primary"  name="sponsor_save_final">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <div class="card-form mt-5 mr-sm-5">
@if(isset($company))
                    <h1 class="sponsor-title">uploaded company details</h1>
                    <div class="row" style="margin-top: 40px">
                        <div class="col-sm-6 mt-2">
                            <label for="website" class="h6">Company Profile</label>
                            <h3 class="summary-label">{{$fileup->company}}</h3>
                        </div>
                        <div class="col-sm-6 mt-2">
                            <label for="website" class="h6">Upload your CEO Bio/profile</label>
                            <h3 class="summary-label">{{$fileup->ceobio}}</h3>
                        </div>
                        <div class="col-sm-6 mt-2">
                            <label for="website" class="h6">Upload Advert Design for publication</label>
                            <h3 class="summary-label">{{$fileup->advert}}</h3>
                        </div>
                        <div class="col-sm-6 mt-2">
                            <label for="website" class="h6">Upload Video about your Company (maximum of 2mins)</label>
                            <h3 class="summary-label">{{$fileup->video}}</h3>
                        </div>
                        <div class="col-sm-6 mt-2">
                            <label for="website" class="h6">Country</label>
                            <h3 class="summary-label">{{$country->country}}</h3>
                        </div>
                    </div>
                    @endif
                @foreach($getdetails as $there)
                    <h1 class="sponsor-title">{{$there->type}}</h1>
                    <div class="row" style="margin-top: 40px">
                        <div class="col-sm-6 mt-2">
                            <label for="website" class="h6">position</label>
                            <h3 class="summary-label">{{$there->position}}</h3>
                        </div>
                        <div class="col-sm-6 mt-2">
                            <label for="website" class="h6">Title</label>
                            <h3 class="summary-label">{{$there->title}}</h3>
                        </div>
                        <div class="col-sm-6 mt-2">
                            <label for="website" class="h6">First Name</label>
                            <h3 class="summary-label">{{$there->firstname}}</h3>
                        </div>
                        <div class="col-sm-6 mt-2">
                            <label for="website" class="h6">Last Name</label>
                            <h3 class="summary-label">{{$there->lastname}}</h3>
                        </div>
                        <div class="col-sm-6 mt-2">
                            <label for="website" class="h6">E-mail</label>
                            <h3 class="summary-label">{{$there->email}}</h3>
                        </div>
                        <div class="col-sm-6 mt-2">
                            <label for="website" class="h6">Contact Number</label>
                            <h3 class="summary-label">{{$there->contactnumber}}</h3>
                        </div>
                        
                    </div>
                @endforeach
                </div>
            </div>
        </div>
    </div>
</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<script>
    var u = 0;
    $('.nav-btn').click(function(){
        if(u == 0){
            $('.sponsor-box').addClass('active');
            u = 1
        }else{
            $('.sponsor-box').removeClass('active');
            u = 0;
        }
    });
</script>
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
</script>
<script>
	var countriesi = new Array('Nigeria',"Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria", "Burkina Faso", "Burma", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Central African Republic", "Chad", "Chile", "China", "Colombia", "Comoros", "Congo, Democratic Republic", "Congo, Republic of the", "Costa Rica", "Cote d'Ivoire", "Croatia", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Fiji", "Finland", "France", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Greece", "Greenland", "Grenada", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, North", "Korea, South", "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania", "Luxembourg", "Macedonia", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Mauritania", "Mauritius", "Mexico", "Micronesia", "Moldova", "Mongolia", "Morocco", "Monaco", "Mozambique", "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Norway", "Oman", "Pakistan", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Poland", "Portugal", "Qatar", "Romania", "Russia", "Rwanda", "Samoa", "San Marino", " Sao Tome", "Saudi Arabia", "Senegal", "Serbia and Montenegro", "Seychelles", "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "Spain", "Sri Lanka", "Sudan", "Suriname", "Swaziland", "Sweden", "Switzerland", "Syria", "Taiwan", "Tajikistan", "Tanzania", "Thailand", "Togo", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe");
	var selectore = document.getElementsByClassName("selectCountry");
	for (let u = 0; u < selectore.length; u++) {
		const element = selectore[u];
		for (var i = 0; i < countriesi.length; i++) {
			var option = document.createElement("option"); 
			var txt = document.createTextNode(countriesi[i]);
			option.appendChild(txt);
			option.setAttribute("value",countriesi[i]);
			element.insertBefore(option,element.lastChild);
		}
	}
	$('.backBtn').click(function(e){
	    e.preventDefault();
	    window.history.go(-1);
	    return false
	})
</script>
</html>