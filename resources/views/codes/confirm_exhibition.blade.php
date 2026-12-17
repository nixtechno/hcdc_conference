<!DOCTYPE html>
<html lang="en">

<head>
    <title>Confirm Booking | N.I.E.S</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,100,300,700" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('brev2/css/bookroom.css')}}" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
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
        .legend-divider{
            height: 1px;
            width: 100%;
            background: #ccc;
            margin-bottom: 30px;
        }
        .exhibit-label{
            margin-top: 30px;
        }
        .required_txt{
            color: red !important;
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
                                    <h3 class="mb-1" style="text-transform: capitalize">Fill in your Booth information</h3>
                                    <form method="POST" action="{{ route('uploadexhibit') }}" enctype="multipart/form-data" class="contactForm">
                                        {{ csrf_field() }}
                                        <input type="text" hidden name="type" value="reserved" hidden />
                                        <input type="text" hidden name="track_id" value="{{$idd}}" hidden />
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Logo <span class="warn-txt">(Max 1MB)</span></label>
                                                    <input type="file" id="fileLogo" class="form-control" name="company_logo" required />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label">Video <span class="warn-txt">(Max 30MB)</span></label>
                                                    <input type="file" class="form-control" name="company_video" id="fileVideo" />
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Company Bio</label>
                                                    <textarea type="text" class="form-control" required name="company_bio" placeholder="Enter Bio Company"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Company Website</label>
                                                    <input type="text" class="form-control" required name="company_website"  />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Company Email</label>
                                                    <input type="email" class="form-control" required name="company_email"  />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Company Address</label>
                                                    <input type="text" class="form-control" required name="company_address"  />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Company Contact</label>
                                                    <input type="number" class="form-control" required name="company_contact"  />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label">Twitter link</label>
                                                    <input type="text" class="form-control" name="twitter"  />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label">LinkedIn link</label>
                                                    <input type="text" class="form-control" name="linkedin"  />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label">facebook link</label>
                                                    <input type="text" class="form-control" name="facebook"  />
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="exhibit-label">Exhibitor Details 1</div>
                                        <div class="legend-divider"></div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Exhibitor's Firstname</label>
                                                    <input type="text" class="form-control" required name="exhibitor_firstname[]"  />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Exhibitor's Lastname</label>
                                                    <input type="text" class="form-control" required name="exhibitor_lastname[]"  />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Exhibitor's Contact</label>
                                                    <input type="number" class="form-control" required name="exhibitor_contact[]"  />
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Exhibitor's Email</label>
                                                    <input type="email" class="form-control" required name="exhibitor_email[]"  />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Exhibitor's Address</label>
                                                    <input type="text" class="form-control" required name="exhibitor_address[]"  />
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="exhibit-label">Exhibitor Details 2</div>
                                        <div class="legend-divider"></div>
                                        
                                        <div class="row">
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Exhibitor's Firstname</label>
                                                    <input type="text" class="form-control" required name="exhibitor_firstname[]"  />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Exhibitor's Lastname</label>
                                                    <input type="text" class="form-control" required name="exhibitor_lastname[]"  />
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Exhibitor's Email</label>
                                                    <input type="email" class="form-control" required name="exhibitor_email[]"  />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Exhibitor's Contact</label>
                                                    <input type="number" class="form-control" required name="exhibitor_contact[]"  />
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="label"><span class="required_txt">*</span> Exhibitor's Address</label>
                                                    <input type="text" class="form-control" required name="exhibitor_address[]"  />
                                                </div>
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <button class="btn btn-danger" onclick="window.history.go(-1)">Back</button>
                                                <input type="submit" id="verifyFile" value="Register Booth" name="confirm_booth" class="btn btn-primary" />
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
    
    $('#fileLogo').on('change',function(){
        var file = this.files[0];
        validateUpload(file,1024, '#verifyFile',['jpg','jpeg','png']);
    });
    $('#fileVideo').on('change',function(){
        var file = this.files[0];
        validateUpload(file,30000, '#verifyFile',['mp4']);
    });
</script>