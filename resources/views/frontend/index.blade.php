 
@extends('layouts.sam')
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat">
<style>
    body{
        font-family: 'Montserrat' !important;
    }
    .select-pack{
        position: absolute;
        top:15px;
        left: 40px;
        box-shadow: inset 0px 1px 9px 4px rgb(0, 0, 0, 0.37) !important;
        width: 50px !important;
        height: 50px !important;
        -webkit-appearance: none;
	    display: inline-block;
    }
    .select-pack:checked:after{
    	content: '\2714';
    	font-size: 30px;
    	position: absolute;
    	top: 0px;
    	left: 10px;
    	color: #fff !important;
    }
    .select-pack:active, .regular-checkbox:checked:active {
    	box-shadow: 0 1px 2px rgba(0,0,0,0.05), inset 0px 1px 3px rgba(0,0,0,0.1);
    }
    
    .select-pack:checked {
    	background-color: green;
    	border: 1px solid #adb8c0;
    	box-shadow: 0 1px 2px rgba(0,0,0,0.05), inset 0px -15px 10px -12px rgba(0,0,0,0.05), inset 15px 10px -12px rgba(255,255,255,0.1);
    	color: #99a1a7;
    	text-align: center;
    	display: flex;
    	justify-content: center;
    }
    .pos-rl{
        position: relative !important;
    }
    .price .header{
        padding-top: 80px !important;
    }
    .button3{
        text-transform: uppercase;
    }
    .inner .form-heading h3{
        font-size: 20px !important
    }
    .vsit{
        font-weight: bold;
        font-size: 18px;
        text-align: left;
        margin-top: -10px;
    }
    .jcenter{
        display: flex;
        justify-content: center;
        margin-top: 23px;
    }
    
    /*restyle delegate*/
    /*.header{*/
    /*    font-size: 14.5px !important;*/
    /*    font-family: 'Montserrat' !important;*/
    /*    font-weight: lighter;*/
    /*    padding-top: 5px !important;*/
    /*}*/
    /*.sub-header{*/
    /*    font-size: 13px !important;*/
    /*}*/
    /*.price .header {*/
    /*    padding-top: 40px !important;*/
    /*}*/
    /*.columns{*/
    /*    padding: 10px*/
    /*}*/
    /*.price .grey {*/
    /*    background-color: white;*/
    /*    font-size: 15px !important;*/
    /*    padding-bottom: 0px;*/
    /*    font-family: 'Montserrat' !important;*/
    /*}*/
    /*.columns {*/
    /*    float: left;*/
    /*    width: 80%;*/
    /*    padding: 0px !important;*/
    /*    margin-bottom: 30px;*/
    /*}*/
    * {
    box-sizing: border-box;
  }

  .row {
    width: 100%;
  }

  .column1 {
    float: left;
    width: 15%;
    padding: 1px;
    background-color:#75cd38;
    border-right: 1px solid #fff;
    text-transform: uppercase;
    color: #000;
    font-size: 15px;
  }
  .column1 p{
      text-align: left;
      padding-left: 15px;
  }

  .column2 {
    float: left;
    width: 50%;
    padding: 1px;
    background-color:#057b6d;
    border-right: 1px solid #fff;
    text-transform: uppercase;
    color: #fff;
    font-size: 15px;
  }
  .column2 p{
      text-align: left;
      padding-left: 15px;
  }

  .column3 {
    float: left;
    width: 20%;
    padding: 1px;
    background-color:#057b6d;
    border-right: 1px solid #fff;
    text-transform: uppercase;
    color: #fff;
    font-size: 15px;
  }
  .column3 p{
      text-align: left;
      padding-left: 15px;
  }

  .column4 {
    float: left;
    width: 15%;
    padding: 1px;
    background-color:#057b6d;
    border-right: 1px solid #fff;
    text-transform: uppercase;
    color: #fff;
    font-size: 15px;
  }
  .column4 p{
      text-align: left;
      padding-left: 15px;
  }
</style>
@section('header')
    <div class="wizard-heading">Welcome to the registration for the<br/>
		<span class="wizard-sub">NIGERIA INTERNATIONAL ENERGY SUMMIT<br/></span>
		<span class="wizard-text">We have various pass categories on offer. Please, follow the instructions below for each pass category</span>
	</div>
@endsection

@section('content')
<form class="form-register">
	<div id="form-total">
		<!-- SECTION 1 -->
        <h2>
        	<p class="step-icon"><span>1</span></p>
        	<span class="step-text">VIP PASS</span>
        </h2>
        <section>
            <div class="inner">
				<div class="form-heading">
            		<h3>PURCHASE VIP CODE</h3>
            	</div>
				<p>This pass accords you special privileges and unlimited access during the event</p>

				<p class="tab-sub">
					<strong>OPENING CEREMONY || PLENARY SESSIONS || VIP LOUNGE || VIP NETWORKING EVENTS || EXCLUSIVE MEETINGS
						<br> || GALA & AWARD NIGHT || VIP LAPEL || VIP SOUVENIRS || RESERVED PARKING AREA || VIP REFRESHMENT
						<br> || VIP NETWORKING LUNCHEONS || AIRPORT TRANSFERS || EVENT SHUTTLE || PREFERRED SEATING || CLOSING CEREMONY & MORE
					</strong>
				</p>
		

			</div>	

			
			<div class="button-holder">
				<div class="home">
					<a href="{{url('/register_event')}}" class="button1 button3">Purchase a vip code</a>
					<a href="{{url('/codeCheck')}}" class="button1 button3">i have a code</a>
					
				</div>
			</div>
		</section>
		
		
		<!-- SECTION 2 -->
   <!--     <h2>-->
   <!--     	<p class="step-icon"><span>2</span></p>-->
   <!--     	<span class="step-text">DELEGATE PASS</span>-->
   <!--     </h2>-->
   <!--     <section class=" pos-rl">-->
   <!--         <div class="inner">-->
   <!--         	<div class="form-heading">-->
   <!--         		<h3>PURCHASE DELEGATE CODE</h3>-->
   <!--         	</div>-->
   <!--     		<p>This pass accords you access during the event</p>-->

			<!--	<p>-->
			<!--		<strong class="tab-sub">OPENING CEREMONY || PLENARY SESSIONS || DELEGATE LUNCH || COFFEE BREAKS || GALA DINNER || -->
			<!--		EXHIBITIONS || COMPLIMENTARY EVENT SHUTTLES || CLOSING CEREMONY </strong>-->
			<!--	</p>-->
				

			<!--	<p class="tab-sub">FEE: $1,500+VAT</p>-->

			<!--	<div class="form-row">-->
			<!--		<div class="form-holder pos-rl">-->
                     <!--<input type="checkbox" class="select-pack form-control" id="checkIfChecked" />-->
			<!--			<div class="columns">-->
			<!--				<ul class="price">-->
			<!--					<li class="header">NIGERIA CONTENT NETWORKING DRINKS</br>-->
			<!--						<span class="sub-header">-->
			<!--							WITH EXE. SECRETARY OF NCDMB-->
			<!--						</span>-->
			<!--					    <p style="margin-top: 10px">Monday, 28th February</p>-->
			<!--				        <p><b>50 Tickets only</b></p>-->
			<!--					</li>-->
			<!--				</ul>-->
			<!--			 </div>-->
			<!--		</div>-->

			<!--		<div class="form-holder">-->
                     <!--<input type="checkbox" class="select-pack form-control" id="checkIfChecked2"/>-->
			<!--			<div class="columns">-->
			<!--				<ul class="price">-->
   <!--     						<li class="header">CEO & DIRECTOR LEVEL DINNER</br>-->
   <!--     							<span class="sub-header">-->
   <!--     								A NIGHT WITH GMD OF NNPC-->
   <!--     							</span>-->
			<!--					    <p style="margin-top: 8px">Tueday, 1st March</p>-->
			<!--				        <p><b>50 Tickets only</b></p>-->
   <!--     						</li>-->
			<!--				</ul>-->
			<!--			</div>-->
			<!--		</div>-->

			<!--		<div class="form-holder">-->
                        <!--<input type="checkbox" class="select-pack form-control" id="checkIfChecked3"/>-->
			<!--			<div class="columns">-->
			<!--				<ul class="price">-->
   <!--     						<li class="header">CEO & DIRECTOR LEVEL DINNER</br>-->
   <!--     							<span class="sub-header">-->
   <!--     								A NIGHT WITH CHIEF EXE. OF DPR-->
   <!--     							</span>-->
			<!--					    <p style="margin-top: 8px">Wednesday, 2nd March</p>-->
			<!--				        <p><b>50 Tickets only</b></p>-->
   <!--     						</li>-->
   <!--     					</ul>-->
			<!--		    </div>-->
			<!--	    </div>-->
			<!--</div>-->

			<!--<div class="button-holder">-->
			<!--	<div class="home">-->
			<!--		<a href="{{url('/delegate_register')}}" id="reg-controller" class="button1 button3">-->
			<!--		    Purchase a delegate code-->
			<!--		</a>-->
			<!--		<a href="{{url('/codeCheck')}}" id="reg-controller"  class="button1 button3">-->
			<!--		    i have a code-->
			<!--		</a>-->
			<!--	</div>-->
			<!--</div>-->
   <!--     </section>-->
   <h2>
  <p class="step-icon"><span>2</span></p>
  <span class="step-text">DELEGATE PASS</span>
</h2>
<section>
  <div class="inner">
      <div class="form-heading">
          <h3>DELEGATE PASS</h3>
      </div>
      <p>This pass accords you access during the event</p>

      <p>
          <strong class="tab-sub">OPENING CEREMONY || PLENARY SESSIONS || DELEGATE  LUNCHEONS || COFFEE BREAKS || GALA DINNER || EXHIBITION || DELEGATE SHUTTLE || CLOSING CEREMONY</strong>
      </p>
      

      <p>THIS TICKET INCLUDES COMPLIMENTARY EVENT SHUTTLE</p>

      <p class="tab-sub">FEE: $1,500+VAT</p>
  <p>In addition to your delegate pass, attend any or all three of our networking dinners by purchasing additional passes on the next page</p>

  <div class="row" style="background-color:#057b6d; margin-bottom: 5px;">
    <div class="column1">
        <p>NCBMD</p>
    </div>
    <div class="column2">
        <p>NETWORKING DRINKS WITH EXECUTIVE. SECRETARY OF NCDMB</p>
    </div>
    <div class="column3">
        
        <p>Monday, 28th February</p>
    </div>
    <div class="column4">
    
        <p>50 Tickets only</p>
    </div>
  </div>


        <div class="row" style="background-color:#057b6d; margin-bottom: 5px;">
          <div class="column1">
              <p>NNPC</p>
          </div>
          <div class="column2">
              
              <p>EXCLUSIVE DINNER WITH GMD, NNPC</p>
          </div>
          <div class="column3">
              
              <p>Tuesday, 1st March</p>
          </div>
          <div class="column4">
          
              <p>50 Tickets only</p>
          </div>
        </div>

        <div class="row" style="background-color:#057b6d;">
            <div class="column1">
              <p>NUPRC</p>
            </div>
            <div class="column2">
              <p>EXCLUSIVE DINNER WITH CHIEF EXECUTIVE OFFICER, NUPRC</p>
            </div>
            <div class="column3">
              
              <p>Wednesday, 2nd March</p>
            </div>
            <div class="column4">
              <p>50 Tickets only</p>
            </div>
        </div>
  
        </div><!-- inner class div ends -->

  

  <div class="button-holder">
      <div class="home">
          <a href="{{url('/delegate_register')}}" class="button1 button3">Purchase a Code</a>
          <a href="{{url('/codeCheck')}}" class="button1 button3">I Have a Code</a>
          
      </div>
  </div>
</section>
        <!-- SECTION 3 -->
        <h2>
        	<p class="step-icon"><span>3</span></p>
        	<span class="step-text">SPEAKER PASS</span>
        </h2>
        <section>
            <div class="inner">
				<div class="form-heading">
            		<h3>REQUEST SPEAKER CODE</h3>
            	</div>
			<p>This pass accords you special privileges during the event</p>
				<p>
					<strong class="tab-sub">OPENING CEREMONY || PLENARY SESSIONS || VIP LOUNGE || SPEAKER LOUNGE || SPEAKER  NETWORKING || GALA DINNER || CLOSING CEREMONY
					|| AIRPORT TRANSFERS || EVENT SHUTTLE
					</strong>
				</p>

			</div>	

			
			<div class="button-holder">
				<div class="home">
					<a href="{{url('/speaker_register')}}" class="button1 button3">Request a speaker code</a>
					<a href="{{url('/codeCheck')}}" class="button1 button3">I Have a Code</a>
					
				</div>
			</div>
		</section>
		
		<!-- SECTION 4 -->
        <h2>
        	<p class="step-icon"><span>4</span></p>
        	<span class="step-text">MEDIA PASS</span>
        </h2>
        <section>
            <div class="inner">
				<div class="form-heading">
            		<h3>REQUEST MEDIA CODE</h3>
            	</div>
				<p>This pass accords you access during the event</p>

				<p>
					<strong class="tab-sub"> PLENARY SESSIONS || EXHIBITION ARENA || COFFEE BREAKS || LUNCH || GALA DINNER || CLOSING CEREMONY</strong>
				</p>
				


			</div>	

			
			<div class="button-holder">
				<div class="home">
					<a href="{{url('/media_register')}}" class="button1 button3">Request a media code</a>
					<a href="{{url('/codeCheck')}}" class="button1 button3">i have a code</a>
					
				</div>
			</div>
		</section>
		
		<!-- SECTION 5 -->
        <h2>
        	<p class="step-icon"><span>5</span></p>
        	<span class="step-text">VISITOR PASS</span>
        </h2>
        <section>
            <div class="inner">
				<div class="form-heading">
            		<h3>PURCHASE VISITOR'S CODE</h3>
            	</div>
				<p>This pass accords you limited access during the event</p>

				<p>
					<strong class="tab-sub">EXHIBITION AREA || WORKSHOP</strong>
				</p>
			
				<p class="tab-sub">FEE: <span>&#8358</span>1,499.00</p>

				<div class="jcenter">
				    <div>
				        <h5 class="vsit">Monday 28th Feb, 2022: 9:30 - 16:30</h5><br/>
						<h5 class="vsit">Tuesday 1st March, 2022: 13:00 - 16:30</h5><br/>
						<h5 class="vsit">Wednesday 2nd March, 2022: 9:30 - 16:30</h5><br/>
						<h5 class="vsit">Thursday 3rd March, 2022: 9:30 - 16:30</h5>
				    </div>
				</div>
				
			</div>
			
			<div class="button-holder">
				<div class="home">
					<a href="{{url('/visitors')}}" class="button1 button3">Purchase visitor's code</a>
					<a href="{{url('/codeCheck')}}" class="button1 button3">i have a code</a>
				</div>
			</div>

        </section>
	</div>
</form>
<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
<script>
    // function checkCheckbox(){
    //     var checkBox = document.getElementById("checkIfChecked");
    //     var checkBox2 = document.getElementById("checkIfChecked2");
    //     var checkBox3 = document.getElementById("checkIfChecked3");
    //     var regBtn = document.getElementById('reg-controller');
        
    //     // If the checkbox is checked, display the output text
    //     if (checkBox.checked == true || checkBox2.checked == true || checkBox3.checked == true){
    //         //regBtn.href('#');
    //         regBtn.innerHTML = 'Purchase A Pass';
    //     } else if(checkBox.checked == false && checkBox2.checked == false && checkBox3.checked == false){
    //         event.preventDefault();
    //         var conf = confirm('Please kindly select One of the packages, or proceed without any package');
    //         if(conf == true){
    //             regBtn.innerHTML = 'Proceed';
    //         }
    //     }
    // }
    
</script>
@endsection
