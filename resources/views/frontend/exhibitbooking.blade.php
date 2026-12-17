<!DOCTYPE html>
<html lang="en">

<head>
    <title>Reserve A Room | N.I.P.S</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,100,300,700" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('brev2/css/bookroom.css')}}" />
    <style>
        .ftco-section{
            background-image: url();
        }
        .pos-absolute{
            position: fixed;
            top: 0px;
            left: 0px
        }
        .carousel-cover{
            position: fixed;
            height: 100%;
            width: 100%;
            background: rgba(0, 0, 0, 0.453);
            z-index: 9
        }
        .ftco-section{
            z-index: 999
        }
        .heading-section{
            color: #fff
        }
        .warn-txt{
            color: red
        }
        legend{
            font-size: 20px !important;
            margin-top: 30px;
            text-align: center;
        }
        fieldset{
            border: solid 0.5px #ccc;
            margin-bottom: 20px;
            margin-top: 30px;
            padding: 15px 10px;
        }
    </style>
</head>

<body>
    <div class="col-lg-12">
        <div id="carouselExampleSlidesOnly" class="carousel slide pos-absolute" data-ride="carousel">
        <div class="carousel-cover"></div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="d-block w-100" src="{{ asset('brev2/exhibit_img/OLS_2053.jpg')}}" alt="First slide">
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" src="{{ asset('brev2/exhibit_img/OLS_2058.jpg')}}" alt="Second slide">
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" src="{{ asset('brev2/exhibit_img/OLS_2311.jpg')}}" alt="Third slide">
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" src="{{ asset('brev2/exhibit_img/OLS_2245.jpg')}}" alt="Third slide">
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" src="{{ asset('brev2/exhibit_img/OLS_2350.jpg')}}" alt="Third slide">
                </div>
            </div>
        </div>
        
    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center">
            </div>
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <div class="wrapper">
                        <div class="row no-gutters">
                            <div class="col-lg-8 col-md-7 order-md-last d-flex align-items-stretch">
                                <div class="contact-wrap w-100 p-md-5 p-4">
                                    <h3 class="mb-1" style="text-transform: capitalize">Reserve Booth {{$idd}}</h3>
                                    <h5 style="color: red" class="mb-4">your booth will be reserved for 1 day Only</h5>
                                    <form method="POST" action="{{route('exhibitions.store')}}" class="contactForm">
                                        {{ csrf_field() }}
                                        <div class="row">
                                            <!-- block id -->
                                            <input type="text" hidden name="type" value="reserve" hidden />
                                            <input type="text" name="block_id" value="{{$idd}}" hidden />
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label">Company Name</label>
                                                    <input type="text" class="form-control" name="company_name" required />
                                                </div>
                                            </div>
                                            
                                            <!-- booking refrence input -->
                                            
                                            <fieldset class="col-lg-12">
                                                <legend>Company Representative info</legend>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="label">Title</label>
                                                            <select class="form-control" name="title">
                                                                <option value="">--- Select ---</option>
                                                                <option value="He">He</option>
                                                                <option value="Hon">Hon</option>
                                                                <option value="Engr">Engr</option>
                                                                <option value="Mr">Mr</option>
                                                                <option value="Mrs">Mrs</option>
                                                                <option value="Dr">Dr</option>
                                                                <option value="Professor">Professor</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="label">Firstname</label>
                                                            <input type="text" class="form-control" name="firstname" required />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="label">Lastname</label>
                                                            <input type="text" class="form-control" name="lastname" required />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="label">Email</label>
                                                            <input type="email" class="form-control" name="email" required />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="label">Contact Number</label>
                                                            <input type="number" class="form-control" name="contact" required />
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="label">Country</label>
                                                            <select class="selectCountry form-control" name="country" required >
                                                                <option value="">Select Country</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </fieldset>
                                            
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <button class="btn btn-danger" onclick="window.history.go(-1)">Back</button>
                                                    <input type="submit" value="Proceed" name="reserve_room" class="btn btn-primary" />
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-5 d-flex align-items-stretch">
                                <div class="info-wrap bg-primary w-100 p-md-5 p-4">
                                    <h3 class="mt-5">Kindly fill in the form</h3>
                                    <p class="mb-4">
                                        Please fill in your information correctly
                                    </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    </div>
</body>
</html>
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