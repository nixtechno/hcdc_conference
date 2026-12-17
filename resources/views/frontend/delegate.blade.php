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
            <h4 class="form_title">Delegate Registration Form</h4>
            <div class="card-parent">
                <div class="mode-card">
                <div class="d-flex justify-content-center">
                <form class="form-horizontal" role="form"  action="{{route('profile_front')}}" method="POST">
                    {{ csrf_field() }}
                    <div class="col-sm-9 offset-lg-2"><br>
    
                        <div class="row">
                            <div class="col-sm-6 mt-3">
                                <label for="email" class="h6"><span class="required_txt">*</span> Number of forms</label>
                                <input type="hidden" value="DELEGATE" name="type">
                                <select class="form-control" name="experienceNo" id="experienceNo" required>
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
                                    <option value="">Select title</option>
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
                                <label for="website" class="h6"><span class="required_txt">*</span> Job Title</label>
                                <input type="text" required="" id="position" class="form-control form-white"
                                    name="position[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="email" class="h6"><span class="required_txt">*</span> E-mail</label>
                                <input type="email" required id="email" class="form-control form-white emailVerify" name="email[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6"><span class="required_txt">*</span> Contact Number</label>
                                <input class="phoneCount form-control form-white" name="contactnumber[]" required="" type="tel">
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
                                <input type="hidden" name="bio[]" value="NULL">
                                <input type="hidden" name="abstractq[]" value="NULL">
                            </div>
                            
                            
                            <div class="col-sm-6 mt-3">
                                
                            </div>
                            
                        </div>
                        
                        <!--<div class="col-sm-12 mt-5" style="background: #fff; border: solid #ccc 0.3px;padding: 10px">-->
                        <!--    <h5 class="text-success">Optional extras</h5>-->
                        <!--    <div class="tacbox d-flex" style="margin-top: 13px;margin-left: 15px">-->
                        <!--        <br><br>-->
                        <!--        <input id="ncdmb" class="checkbox1" type="checkbox" data-cost="450" name="ncdmb[]" value="ncdmb" onchange="doalert(this,450)" onload="doalert(this,450)">-->
                        <!--        <label for="ncdmb" style="margin-top: 13px;margin-left: 15px;font-size: 15px">Drinks Reception in Honour of NUPRC CEO State House, Monday 26th February 2024. 5:30pm ($450 + VAT)</label>-->
                        <!--    </div>-->
                        <!--    <div class="tacbox d-flex" style="margin-top: 13px;margin-left: 15px"><br>-->
                        <!--        <br>-->
                        <!--        <input id="nnpc" class="checkbox2" type="checkbox" data-cost="500" name="nnpc[]" value="nnpc" onchange="doalert(this,500)" onload="doalert(this,500)">-->
                        <!--        <label for="nnpc" style="margin-top: 13px;margin-left: 15px;font-size: 15px">-->
                        <!--            NNPC Board Chairman’s Dinner for CEOs and Directors Transcorp Hilton Hotel, Tuesday 27th February 2024. 6:30pm ($500 +VAT)-->
                        <!--        </label>-->
                        <!--    </div> -->
                           
                            <!--<div class="tacbox d-flex" style="margin-top: 13px;margin-left: 15px"><br>-->
                            <!--    <br>-->
                            <!--    <input id="dpr" class="checkbox3" type="checkbox" data-cost="0" name="dpr[]" value="dpr" onchange="doalert(this,0)" onload="doalert(this,0)">-->
                            <!--    <label for="dpr" style="margin-top:13px;margin-left: 15px;font-size: 15px" >NGA Gala Dinner & Awards Abuja Continental Hotel, Wednesday 19th April 2023. 6:30pm Invite Only – NGA Members ($0)</label>-->
                            <!--</div>-->
                            
                            <!--<div class="tacbox d-flex" style="margin-top: 13px;margin-left: 15px">-->
                            <!--    <br><br>-->
                            <!--    <input id="fpbm" class="checkbox3" type="checkbox" data-cost="{{ $fpbm }}" name="fpbm[]" value="fpbm" onchange="doalert(this,{{ $fpbm }})" onload="doalert(this,{{ $fpbm }})">-->
                            <!--    <label for="fpbm" style="margin-top:13px;margin-left: 15px;font-size: 15px" >Female-Powered Breakfast Meeting Niger Hall, ICC, Abuja, Tuesday 18th April 2023. 8:30am Exclusively for Female Delegates/VIPs ({{ $fpbm }})</label>-->
                            <!--</div>-->
                           
                        <!--</div>-->
                        <div class="col-sm-12 mt-5" style="background: #fff; border: solid #ccc 0.3px;padding: 10px">
                            <h5 class="text-success">Optional extras</h5>
                            <!--<div class="tacbox d-flex" style="margin-top: 13px;margin-left: 15px">-->
                            <!--    <br><br>-->
                            <!--    <input id="minister" class="checkbox1" type="checkbox" data-cost="500" name="minister[]" value="minister" onchange="doalert(this,500)" onload="doalert(this,500)">-->
                            <!--    <label for="minister" style="margin-top: 13px;margin-left: 15px;font-size: 15px">Exclusive Dinner with the Hon. Minster of State Petroleum Resources (Oil)-->
                            <!--    and Hon. Minster of State Petroleum Resources (Gas),Transcorp Hilton Hotel. Monday 26th February 2024. 6:30PM ($500 +VAT)</label>-->
                            <!--</div>-->
                            <div class="tacbox d-flex" style="margin-top: 13px;margin-left: 15px"><br>
                                <br>
                                <input id="nnpc" class="checkbox2" type="checkbox" data-cost="500" name="nnpc[]" value="nnpc" onchange="doalert(this,500)" onload="doalert(this,500)">
                                <label for="nnpc" style="margin-top: 13px;margin-left: 15px;font-size: 15px">
                                     Exclusive Dinner with the GCEO and Board Chairman, Transcorp Hilton Hotel. Wednesday 28th February 2024. 6:30PM ($500 +VAT)
                                </label>
                            </div> 
                           
                            <div class="tacbox d-flex" style="margin-top: 13px;margin-left: 15px"><br>
                                <br>
                                <input id="nuprc" class="checkbox3" type="checkbox" data-cost="500" name="nuprc[]" value="nuprc" onchange="doalert(this,500)" onload="doalert(this,500)">
                                <label for="nuprc" style="margin-top:13px;margin-left: 15px;font-size: 15px" >
                                    Exclusive NUPRC CEO Dinner with the CCE and Executive Commissioners For CEOs and Directors, Transcorp Hilton Hotel. Thursday 29th February 2024. 6:30PM ($500 +VAT)
                                </label>
                            </div>
                           
                        </div>
                        
                        <div id="newinputcontainer"></div>
                        
                        <div class="row">
                            <div class="col-sm-12 mt-5" style="z-index: 999">
                                <label for="website" class="h6">Country</label>
                                <select name="location" required class="form-control selectCountri">
                                    <option value="">Select Country</option>
                                </select>
                            </div>
                            <div class="col-sm-6 mt-5">
                                <label for="website" class="h6">Cart Total ($)</label>
                                <input class="form-control" readonly name="cart_cost" id="totalledCart" value="{{$delegate}}"  />
                            </div>
                            
                            <div class="col-sm-6 mt-5">
                                <label for="website" class="h6">Payment Options</label>
                                <select id="" name="bankk" required="" class="form-control">
                                    <option value="">--Select--</option>
                                    <option value="bank">Bank Transfer</option>
                                    <option value="card">Card Payment</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- new section -->
                        <div class="tacbox">
                            <input id="checkbox" type="checkbox" required>
                            <label for="checkbox"> I agree to the <a href="#" id="myBtn">Privacy Policy</a> and <a href="#" id="myBtn2">Cancellation Policy</a>.</label>
                        </div>
                        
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
                        
                        <!-- Cancellation Policy Modal -->
                            <div id="myModal2" class="modal">
                                  <!-- Modal content -->
                                  <div class="modal-content">
                                    <div class="modal-head">
                                      <span class="close2">&times;</span>
                                      <h2>CANCELLATION POLICY</h2>
                                    </div>
                                    <div class="modal-body">
                                      <p>
                                          <b>NIGERIA INTERNATIONAL ENERGY SUMMIT FULL BOOKING TERMS AND CONDITIONS</b><br>
                                            1. <b>DEFINITIONS</b><br>
                                            1.1	The Event: this means the Nigeria International Energy Summit;<br>
                                            1.2	Ownership: The event is the property of the Federal Government of Nigeria.<br>
                                            1.3	Organizer: The event is being organized on behalf of the Federal Government of Nigeria, by Brevity Anderson Consortium with Brevity Anderson Trade Advisory Limited as Lead Partners. When used the term will also include assigns and successors.<br>
                                            1.4	Exhibitors: Any person, company or Organization, and the staff or Agent of that company taking up the display space at the event.<br>
                                            1.5	Venue; This means the location of the event.<br>
                                            1.6	Sponsor: Refers to any company booking for a branding opportunity at the event.<br>
                                            1.7	Participant: Means and attendee at the event; where the expressions so allows, shall be used to include speakers, delegates, exhibitors and sponsors.<br>
                                            1.8	Contract: Means the present contract, also preferred to as a booking form by which any attendee must submit to confirm their participation at the event.<br>
                                            <br>
                                            2.	<b>CONTRACT</b><br>
                                            2.1	In order to confirm participation at the event in whatever capacity, a contract must be submitted to the organizers. A contract submitted either electronically, via the online booking platform, fax, or hard copy delivery to the organizers is binding confirmation of the participant undertaking to pay in full, the amount prescribed being payment for the level of participation selected. It is also confirmation of acceptance of this booking terms and conditions in its entirety including regulations in the participants’ manual and any reasonable instructions subsequently issued by the organizers, including regulations by the local authority applicable to the event and regulations set out by the event including but not limited to security, health and safety, fire and traffic. The participants by returning the booking form or contract hereby acknowledges that they have understood and accepted this booking terms. Booking forms submitted do not require a signature.<br>
                                            2.2	Where a potential participant provisionally reserves a particular participation option or exhibition space, the organizers reserve the right to offer that space or option to another participant should the first enquirer not make a confirm booking and/or fail to pay the prescribed fee on demand.<br><br>
                                            
                                            3.	<b>Payment terms</b><br>
                                            3.1	Full payment of due on submission of the booking form to the organizers. The Organizers reserves the right to deny access to any registrant who at the time of the event has not paid in full the prescribed fees. The participant however, acknowledges that sending the booking form or contract is a demonstration of ability and intent to make full payment. The organizer further reserves the right to demand full payment should the registrant not attend the event for any reason whatsoever, if they have not taken the appropriate steps to cancel their registration in accordance to these terms and conditions.<br>
                                            3.2	The Organizers reserves the right to charge a monthly interest of 0.5% on all outstanding payment after 60 days of invoice issuance. VAT is chargeable on the total sum agreed and will be reflected on all invoices.<br>
                                            <br>
                                            4.	<b>Health & Safety</b> <br>
                                            4.1	It is the responsibility of the Exhibitor to ensure that her staff and any supplier/contractor working on his/her behalf are familiar with and abide by any health and safety regulation in force at the venue of the Exhibition. The Exhibitor is responsible for the health and safety of their stand during installation, use and dismantling.<br>
                                            4.2	In order to create and maintain a safe environment at all times, all Exhibitors and contractors must abide by reasonable instructions from the organizers and/or the venue.<br>
                                            <br>
                                            5.	<b>Participant Identification</b> <br>
                                            5.1	All participants must wear the identification badges issued by the organizers at all times. This is both for security reasons and for ease of identification. <br>
                                            <br>
                                            6.	<b>Security/Insurance</b><br>
                                            6.1	The Organizers will take reasonable steps to secure the venue. However, each Exhibitor is responsible for the security and insurance of their own display and its contents.<br>
                                            <br>
                                            7.	<b>Exhibition Floor Plan</b> <br>
                                            7.1	The Participant and organizers will pre-agree on an allocated exhibition spaces. The Participant however acknowledges that the organizers still reserves the right to amend the layout of the exhibition at any time and in any respect where the organizers considers it expedient to do so.<br>
                                            7.2	A Participant may request a particular exhibition space. Requests for location will be taken into account where possible but cannot always be guaranteed.<br>
                                            7.3	Exhibition displays must remain within the allocation floor.<br>
                                            <br>
                                            8.	<b>Breakdown</b> <br>
                                            8.1	No items may be removed or display breakdown commerce before the official closing time of the exhibition, except where this has been pre-agreed and must be carried out in such a manner that is not disruptive to other attendees.<br>
                                            8.2	Any exhibitor failing to vacant the venue of his/her stand and all other items by the prescribed times will be held liable to pay any penalties that may be imposed by the venue.<br>
                                            <br>
                                            9.	<b>Cancellation</b> <br>
                                            9.1	All cancellations must be submitted in writing to the organizers.<br>
                                            9.2	Cancellations done at anytime up to two Calendar months (and four Calendar months for Sponsors) before the event start date will qualify for a 50% refund excluding any bank charges. Any cancellations after the cutoff date will not attract any refunds. Participants may however accept credit notes for subsequent editions of the event or name a substitute.<br>
                                            <br>
                                            10.	<b>Stand Fittings</b> <br>
                                            10.1 All materials and stand fittings must be non-flammable or impregnated with fire-proofing solution in a way as to comply with all relevant safety requirements. <br>
                                            <br>
                                            11.	Damage <br>
                                            11.1 Exhibitors shall not cause any damage to the venue and shall make good any such damage at their own expense.<br>
                                            <br>
                                            12.	<b>Bankruptcy or Liquidation</b><br>
                                            12.1 In the event of participant becoming bankrupt or insolvent or entering into liquidation or having a receiver, administrator, or trustee appointed over any of its assets, the organizers shat be at liberty to terminate forthwith the contract with the participant and the terms and conditions relating to cancellation of space set out in clause 9.2 shall apply<br>
                                            <br>
                                            13.	Force Majeure <br>
                                            13.1 The organizers will not be responsible or liable for loss, damage or delay resulting from acts of war, civil commotion, strikes or lockouts, default or failure of suppliers, government action, invention, military activity, Act of God, fire, flood or any other circumstances beyond the organizers’ control which make it impossible or inadvisable for the event to be held at the time or place earlier advertised. If this occurs, the organizers have the right to reschedule the event at an alternate date and site. The participant acknowledges that the organizers have suffered loss as a result of this and hereby waives all claims for damages or compensation. The monies paid to the organizers in connection with the event will remain the property of the organizers<br>
                                            13.2 It is recommended that exhibitors take out appropriate insurance against cancellation.<br>
                                            <br>
                                            14.	<b>General</b> <br>
                                            14.1 Each participant shall be deemed to have full knowledge of the Terms and Conditions and is bound by them in all respects.<br>
                                            14.2 Passport and visa: the organizers will assist participants with their visa invitation process to attend the event. The organizers are not liable for any damages which are resultant from participants not obtaining their entry clearance due to: decisions made by the Nigerian authorities, delay in receiving applications and feedback from these authorities or inaccurate information that is supplied by participants. Should a participant fail to obtain their visa there are still liable for any money owed as part of the event contract.<br>
                                            14.3 The participant acknowledges and agrees that the organizers will not be held liable for any loss or damage incurred by the participant as a result of fault or negligence of the organizers with regards to: the actions or omissions of freight shipment contractors, the theft or loss of equipment or personal effects and any other activities that have been sub-contracted by the organizers.<br>
                                            14.4 Rights of an exhibitor shall not be assignable to any other firm or person and no exhibitor may assign his space, or sublet the whole or any part of the space contracted for.<br>
                                            14.5 Exhibitors shall not obstruct the view of adjoining exhibit nor be exhibition operated in any manner objectionable to other exhibitors. All lighting within the exhibit must be arrange and operated so as not to be distracting to adjacent exhibits. Photographs, radios or other sound devices operated in a manner objectionable to the Exhibit committee shall be prohibited, furthermore, any unusual marketing or promotional activities, for example, awards, raffles or any such activities that require other participants to assembled by the exhibitor’s stand at a particular pre-determined time or other activities which run concurrently with the main activities of the organizers have to be pre-approved by the organizers.<br>
                                            14.6 In publishing the event catalogue, the organizers or its agents or employees will not be held responsible any errors or omissions on copy prepared and submitted by the advertiser or participant.<br>
                                            14.7 In the event that a stand share has been pre-approved by the organizers, the participant shall notify the organizers of the name of each stand sharer. The participant shall thereafter be deemed to act as agents in respect of each stand sharer whom shall be bound by the same Rules and Regulations accordingly. In the event that any stand sharer fails and or neglects to comply with these Rules and Regulations or otherwise defaults in its obligations, the participant, as principal shall be liable for all losses, liabilities and costs incurred by the organizers arising from such non-compliance or default.<br>
                                            14.8 Where applicable, participants agree to submit their logos, descriptions and other such marketing materials in such a format and timely manner that has been prescribed by the organizers and will not hold the organizers accountable should there be a default.<br>
                                            <br>
                                           </p>
                                      
                                    </div>
                                    <div class="modal-foot">
                                      <!--<h3>Modal Footer</h3>-->
                                    </div>
                                  </div>
                                
                            </div>
                        <!-- @ End Cancellation Policy Modal-->
                        
                    </div>
                    <div class="d-flex justify-content-center">
                        <a href="#" class="backBtn mt-5">Back</a>
                        <button type="submit" name="front" class="btn button1 button3 btn-success btn-lg mt-5 col-lg-3 " id="registerForm">Next</button>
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
                        <label for="title" class="h6"><span class="required_txt">*</span>Title</label>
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
                        <input type="text" required="" class="form-control form-white"
                            name="lastname[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="website" class="h6"><span class="required_txt">*</span> Job title</label>
                        <input type="text" required="" id="position" class="form-control form-white"
                            name="position[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="email" class="h6"><span class="required_txt">*</span> E-mail</label>
                        <input type="email" required="" class="form-control form-white emailVerify" name="email[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="website" class="h6"><span class="required_txt">*</span> Contact Number</label>
                        <input type="text" required="" class="phoneCount form-control form-white"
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
                    
                    <div class="col-sm-12 mt-5" style="background: #fff; border: solid #ccc 0.3px;padding: 10px">
                        <div class="tacbox d-flex" style="margin-top: 13px;margin-left: 15px"><br>
                                <br>
                                <input id="nnpc" class="checkbox2" type="checkbox" data-cost="500" name="nnpc[]" value="nnpc" onchange="doalert(this,500)" onload="doalert(this,500)">
                                <label for="nnpc" style="margin-top: 13px;margin-left: 15px;font-size: 15px">
                                     Exclusive Dinner with the GCEO and Board Chairman, Transcorp Hilton Hotel. Wednesday 28th February 2024. 6:30PM ($500 +VAT)
                                </label>
                        </div> 
                       
                        <div class="tacbox d-flex" style="margin-top: 13px;margin-left: 15px"><br>
                            <br>
                            <input id="nuprc" class="checkbox3" type="checkbox" data-cost="500" name="nuprc[]" value="nuprc" onchange="doalert(this,500)" onload="doalert(this,500)">
                            <label for="nuprc" style="margin-top:13px;margin-left: 15px;font-size: 15px" >
                                Exclusive NUPRC CEO Dinner with the CCE and Executive Commissioners For CEOs and Directors, Transcorp Hilton Hotel. Thursday 29th February 2024. 6:30PM ($500 +VAT)
                            </label>
                        </div>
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

<script>
	var countriesi = new Array('Nigeria',"Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria", "Burkina Faso", "Burma", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Central African Republic", "Chad", "Chile", "China", "Colombia", "Comoros", "Congo, Democratic Republic", "Congo, Republic of the", "Costa Rica", "Cote d'Ivoire", "Croatia", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Fiji", "Finland", "France", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Greece", "Greenland", "Grenada", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, North", "Korea, South", "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania", "Luxembourg", "Macedonia", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Mauritania", "Mauritius", "Mexico", "Micronesia", "Moldova", "Mongolia", "Morocco", "Monaco", "Mozambique", "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Norway", "Oman", "Pakistan", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Poland", "Portugal", "Qatar", "Romania", "Russia", "Rwanda", "Samoa", "San Marino", " Sao Tome", "Saudi Arabia", "Senegal", "Serbia and Montenegro", "Seychelles", "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "Spain", "Sri Lanka", "Sudan", "Suriname", "Swaziland", "Sweden", "Switzerland", "Syria", "Taiwan", "Tajikistan", "Tanzania", "Thailand", "Togo", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe");
	var selectore = document.getElementsByClassName("selectCountri");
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
</script>

<script>

    function doalert(checkboxElem,vAl) {
      if (checkboxElem.checked) {
          
        var ff = document.getElementById('totalledCart').value;
        var qq = parseInt(ff)+ parseInt(vAl);
        document.getElementById('totalledCart').value = qq;
      } else {
        var ff = document.getElementById('totalledCart').value;
        var qq = parseInt(ff-vAl);
        document.getElementById('totalledCart').value = qq;
      }
    }
</script>
@endsection