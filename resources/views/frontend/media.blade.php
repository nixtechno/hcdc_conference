@extends('layouts.frontend2023') 

@section('content')
<style>
    .card-parent{
        padding: 25px 13%;
    }
    .mode-card{
        background: #f1f1f1;
        padding: 30px 25px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,.2);
    }
    .form_title{
        text-align: center;
        font-size: 28px;
    }
    
    /* The Modal (background) */
    .modal {
        display: none; /* Hidden by default */
        position: fixed; /* Stay in place */
        z-index: 1; /* Sit on top */
        padding-top: 100px; /* Location of the box */
        left: 0;
        top: 0;
        width: 100%; /* Full width */
        height: 100%; /* Full height */
        overflow: auto; /* Enable scroll if needed */
        background-color: rgb(0,0,0); /* Fallback color */
        background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
    }
    
    .modal2 {
      display: none; /* Hidden by default */
      position: fixed; /* Stay in place */
      z-index: 1; /* Sit on top */
      padding-top: 100px; /* Location of the box */
      left: 0;
      top: 0;
      width: 100%; /* Full width */
      height: 100%; /* Full height */
      overflow: auto; /* Enable scroll if needed */
      background-color: rgb(0,0,0); /* Fallback color */
      background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
    }
    
    /* Modal Content */
    .modal-content {
      position: relative;
      font-size:18px;
      background-color: #fefefe;
      margin: auto;
      padding: 0;
      border: 1px solid #888;
      width: 80%;
      box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2),0 6px 20px 0 rgba(0,0,0,0.19);
      -webkit-animation-name: animatetop;
      -webkit-animation-duration: 0.4s;
      animation-name: animatetop;
      animation-duration: 0.4s
        }
        
    /* Add Animation */
    @-webkit-keyframes animatetop {
      from {top:-300px; opacity:0} 
      to {top:0; opacity:1}
    }
    
    @keyframes animatetop {
      from {top:-300px; opacity:0}
      to {top:0; opacity:1}
    }
        
        
       
    /* The Close Button */
    .close {
      color: white;
      float: right;
      font-size: 28px;
      font-weight: bold;
    }
    
    .close:hover,
    .close:focus {
      color: #000;
      text-decoration: none;
      cursor: pointer;
    }
    
    .close2 {
      color: white;
      float: right;
      font-size: 28px;
      font-weight: bold;
    }
    
    .close2:hover,
    .close2:focus {
      color: #000;
      text-decoration: none;
      cursor: pointer;
    }
    
    .modal-head {
      padding: 2px 16px;
      background-color: #5cb85c;
      color: white;
    }
    
    .modal-body {padding: 2px 16px;}
    
    .modal-foot {
      padding: 2px 16px;
      background-color: #5cb85c;
      color: white;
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
</style>
<div class="page-content" style="max-width: 100%;">
    <br><br>
    <div class="wizard-v6-content2">
        <div class="wizard-form">
            <h4 class="form_title">Media Registration Form</h4>
            <div class="card-parent">
                <div class="mode-card">
                <div class="d-flex justify-content-center">
                <form class="form-horizontal" role="form"  action="{{route('profile_front')}}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="col-sm-9 offset-lg-2"><br>
    
                        <div class="row">
                            <div class="col-sm-6 mt-3">
                                <label for="email" class="h6"><span class="required_txt">*</span> Number of forms</label>
                                <input type="hidden" value="MEDIA" name="type">
                                <select class="form-control" name="experienceNo" id="experienceNo" required="">
                                    <option value="1">1</option>
                                </select>
                            </div>
                            <div class="col-sm-6 mt-3">
                                <label for="email" class="h6"><span class="required_txt">*</span> Organisation</label>
                                <input type="text" required="" id="organisation" class="form-control form-white"
                                    name="organisation">
                            </div>
                        </div>
                        <div class="row" style="margin-top: 40px">
                            
                            <div class="col-sm-12"><b>Qty 1</b></div>
                            <div class="col-sm-6 mt-2">
                                <label for="firstname" class="h6"><span class="required_txt">*</span> Title</label>
                                <select class="form-control" required="" name="title[]">
                                    <option selected="" value=""></option>
                                    <option>HE</option>
                                    <option>Hon</option>
                                    <option>Engr</option>
                                    <option>Mrs</option>
                                    <option>Ms</option>
                                    <option>Mr</option>
                                    <option>Dr</option>
                                    <option>Professor</option>
                                    <option>Dame</option>
                                    <option>Sir</option>
                                    <option>Other</option>
                                </select>
                            </div>
        
                            <div class="col-sm-6 mt-2">
                                <label for="firstname" class="h6"><span class="required_txt">*</span> First Name</label>
                                <input type="text" required="" id="firstname" class="form-control form-white"
                                    name="firstname[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="lastname" class="h6"><span class="required_txt">*</span> Last Name</label>
                                <input type="text" required="" id="lastname" class="form-control form-white"
                                    name="lastname[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6"><span class="required_txt">*</span> Job title</label>
                                <input type="text" required="" id="position" class="form-control form-white"
                                    name="position[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="email" class="h6"><span class="required_txt">*</span> E-mail</label>
                                <input type="text" required="" id="email" class="form-control form-white emailVerify" name="email[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6"><span class="required_txt">*</span> Contact Number</label>
                                <input class="phoneCount form-control form-white" name="contactnumber[]" required="" type="tel">
                            </div>
                    
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">Twitter handle</label>
                                <input class="form-control form-white" name="twitter[]" type="text">
                                <input value="NULL" name="abstractq[]" type="hidden">
                            </div>
                            
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">LinkedIn handle</label>
                                <input class="form-control form-white" name="linkedin[]" type="text">
                            </div>
                            
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">Facebook handle</label>
                                <input class=" form-control form-white" name="facebook[]" type="text">
                            </div>
                            
                            
                            <div class="col-sm-6 mt-3">
                                
                            </div>
                            
        
                        </div>
                        
                        <div id="newinputcontainer">
                            
                        </div>
                        <div class="row">
                            <div class="col-sm-12 mt-5">
                                <label for="website" class="h6"><span class="required_txt">*</span> Media Bio (Maximum of 300 words)</label>
                                <textarea name="bio" id="bioTxt" rows="3" class="form-control verifyCount3" placeholder="Enter Bio here ..."></textarea>
                                <span id="countBioTxt3">0</span>/300
                            </div>
                            
                            <div class="col-sm-6 mt-5">
                                <label for="website" class="h6"><span class="required_txt">*</span> Upload Media House ID <span style="color:red">(Max. Size: 512kb)</span></label>
                                <input class="form-control form-white" name="media_id" type="file" required id="fileMedia">
                            </div>
                            <div class="col-sm-6 mt-5">
                                <label for="website" class="h6"><span class="required_txt">*</span> Country</label>
                                <select id="country" name="location" required="" class="form-control selectCountry">
                                    <option val="">select country</option>
                                </select>
                            </div>
                        </div>
                        <!-- new section  -->
                        <div class="tacbox">
                            <input id="checkbox" type="checkbox" required>
                            <label for="checkbox"> I agree to the <a href="#" id="myBtn">Privacy Policy</a></label>
                        </div>
                        <!-- new section -->
                        
                        <!--Captcha Session-->
                        <div class="form-group{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
                            <br>
                            <label class="col-md-4 control-label">Captcha</label>
                            <div class="col-md-6">
                                {!! app('captcha')->display() !!}
                                @if ($errors->has('g-recaptcha-response'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                        <!--End Captcha Session-->
                        
                        <!-- Privacy Policy Modal -->
                            <div id="myModal" class="modal">
                                  <!-- Modal content -->
                                  <div class="modal-content">
                                    <div class="modal-head">
                                      <span class="close">&times;</span>
                                      <h2>PRIVACY POLICY</h2>
                                    </div>
                                    <div class="modal-body">
                                      <p>N.I.E.S complies with applicable privacy laws, including GDPR, in collecting and processing your data. 
                                          <br>The online platform includes a robust networking function, which allows all registered participants to find and connect with each other through the platform. 
                                          <br>Basic information that you share during registration will be used to create your profile on the platform: this does not include any contact information. 
                                          <br>You will have the ability to edit your profile if you join the online Application platform. 
                                          <br>NIES collects and processes data for the purposes of fulfilling your registration order, analyzing how this site performs and is used, and marketing for future related NIES events. 
                                          <br>All users maintain the right of erasure and can withdraw their consent at any time. Please see NIES privacy policy for additional information.

                                            <br>By engaging with exhibition stands or sponsor content, users are consenting to exhibiting and sponsoring companies having access to the personal data that is public in their personal profile. 
                                            <br>You may also be contacted, through the platform only, by other registrants including attendees, speakers, and poster presenters looking to connect with you. 
                                            <br>The networking function is the mechanism by which you can interact with others in the platform. 
                                            <br>Please indicate below your participation in the networking aspect of the online meeting.
                                            
                                            
                                    </p>
                                      
                                    </div>
                                    <div class="modal-foot">
                                      <!--<h3>Modal Footer</h3>-->
                                    </div>
                                  </div>
                                
                            </div>
                        <!-- @ End Privacy Policy Modal-->
                        
                        
                        
                    </div>
                    <div class="d-flex justify-content-center">
                        <a href="#" class="backBtn mt-5">Back</a>
                        <button type="submit" name="media_pass" id="verifyFile" class="btn button1 button3 btn-success btn-lg mt-5 col-lg-3">Next</button>
                    </div>
                </form>
            </div>
            </div>
            </div>
            <br>
        </div>
        
    </div>
</div>
@endsection
@section('local_script')
<script>
    
    $(window).ready(function(){
        genLoopPass();
    });
    
    

    function genLoopPass(){
        var MaxNo = 101;
        var text = '';
        var i = 1;
        while (i < MaxNo) {
            text += `<option value="${i}" >${i}</option>`;
            i++;
        }
        $('#experienceNo').html(text);
    }
    

    $('#experienceNo').on('change',function(){
        var noOfInp = ($(this).val()) - 1;
        var i = 0;
        var y = 2;
        var newInput= '';
        while (i < noOfInp) {
            newInput += `
                <div class="row" style="margin-top: 40px">
                    <div class="mt-2 col-sm-12"><b>Qty ${y++}</b></div>
                    <br/><br/>
                    <div class="col-sm-6 mt-2">
                        <label for="firstname" class="h6"><span class="required_txt">*</span> Title</label>
                        <select class="form-control" required="" name="title[]">
                            <option selected="" value="">--- Select ---</option>
                            <option>HE</option>
                            <option>Hon</option>
                            <option>Engr</option>
                            <option>Mrs</option>
                            <option>Ms</option>
                            <option>Mr</option>
                            <option>Dr</option>
                            <option>Professor</option>
                            <option>Dame</option>
                            <option>Sir</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="col-sm-6 mt-2">
                        <label for="firstname" class="h6"><span class="required_txt">*</span> First Name</label>
                        <input type="text" required="" id="firstname" class="form-control form-white"
                            name="firstname[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="lastname" class="h6"><span class="required_txt">*</span> Last Name</label>
                        <input type="text" required="" id="lastname" class="form-control form-white"
                            name="lastname[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="email" class="h6"><span class="required_txt">*</span> E-mail</label>
                        <input type="text" required="" id="email" class="form-control form-white" name="email[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="website" class="h6"><span class="required_txt">*</span> Job Title</label>
                        <input type="text" required="" id="position" class="form-control form-white"
                            name="position[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="website" class="h6"><span class="required_txt">*</span> Contact Number</label>
                        <input type="text" required="" id="contact" class="phoneCount form-control form-white"
                            name="contactnumber[]">
                    </div>
                    
                    <div class="col-sm-6 mt-2">
                        <label for="website" class="h6">Twitter handle</label>
                        <input class="form-control form-white" name="twitter[]" type="text">
                    </div>
                    
                    <div class="col-sm-6 mt-2">
                        <label for="website" class="h6">LinkedIn handle</label>
                        <input class="form-control form-white" name="linkedin[]" type="text">
                    </div>
                    
                    <div class="col-sm-6 mt-2">
                        <label for="website" class="h6">Facebook handle</label>
                        <input class=" form-control form-white" name="facebook[]" type="text">
                    </div>
                </div>
            `;
            i++;
        }
        $('#newinputcontainer').html(newInput);
    });
    
    
    // Get the modal for Privacy Policy
    var modal = document.getElementById("myModal");
    
    // Get the button that opens the Privacy Policy modal
    var btn = document.getElementById("myBtn");
    
    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];
    
    // When the user clicks the button, open the modal 
    btn.onclick = function() {
      modal.style.display = "block";
    }
    
    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal.style.display = "none";
    }
    
    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
      if (event.target == modal) {
        modal.style.display = "none";
      }
    }
    
    
    // Cancellation Policy
    // Get the modal for Privacy Policy
    var modal2 = document.getElementById("myModal2");
    
    // Get the button that opens the Privacy Policy modal
    var btn2 = document.getElementById("myBtn2");
    
    // // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close2")[0];
    
    // When the user clicks the button, open the modal 
    btn2.onclick = function() {
      modal2.style.display = "block";
    }
    
    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
      modal2.style.display = "none";
    }
    
    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
      if (event.target == modal2) {
        modal2.style.display = "none";
      }
    }
</script>
@endsection