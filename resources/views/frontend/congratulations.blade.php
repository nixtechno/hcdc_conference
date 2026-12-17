@extends('layouts.frontend2023')

@section('header')
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto">
<style>
    .social-btn-sp #social-links {
        margin: 0 auto;
        max-width: 500px;
    }
    .social-btn-sp #social-links ul li {
        display: inline-block;
    }          
    .social-btn-sp #social-links ul li a {
        padding: 15px 17px;
        border: 1px solid #ccc;
        margin: 1px;
        font-size: 20px;
        color: #2b835a;
        border-radius: 40px;
        margin-right: 10px;
        transition: all .3s ease;
    }
    
    .social-btn-sp #social-links ul li a:hover {
        color: #fff;
        background: #2b835a;
        border: 1px solid transparent;
    }
    table #social-links{
        display: inline-table;
    }
    table #social-links ul li{
        display: inline;
    }
</style>

<section>
    <div class="rt-container">
          <div class="col-rt-12">
              <div class="Scriptcontent">
                <!-- partial:index.partial.html -->
                <div id='card' class="animated fadeIn">
                  <div id='upper-side'>
                   <?php echo '<?xml version="1.0" encoding="utf-8"?>'; ?>
                      <!-- Generator: Adobe Illustrator 17.1.0, SVG Export Plug-In . SVG Version: 6.00 Build 0)  -->
                      <!DOCTYPE svg PUBLIC "-//W3C//DTD SVG 1.1//EN" "http://www.w3.org/Graphics/SVG/1.1/DTD/svg11.dtd">
                      <svg version="1.1" id="checkmark" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" xml:space="preserve">
                        <path d="M131.583,92.152l-0.026-0.041c-0.713-1.118-2.197-1.447-3.316-0.734l-31.782,20.257l-4.74-12.65
                	c-0.483-1.29-1.882-1.958-3.124-1.493l-0.045,0.017c-1.242,0.465-1.857,1.888-1.374,3.178l5.763,15.382
                	c0.131,0.351,0.334,0.65,0.579,0.898c0.028,0.029,0.06,0.052,0.089,0.08c0.08,0.073,0.159,0.147,0.246,0.209
                	c0.071,0.051,0.147,0.091,0.222,0.133c0.058,0.033,0.115,0.069,0.175,0.097c0.081,0.037,0.165,0.063,0.249,0.091
                	c0.065,0.022,0.128,0.047,0.195,0.063c0.079,0.019,0.159,0.026,0.239,0.037c0.074,0.01,0.147,0.024,0.221,0.027
                	c0.097,0.004,0.194-0.006,0.292-0.014c0.055-0.005,0.109-0.003,0.163-0.012c0.323-0.048,0.641-0.16,0.933-0.346l34.305-21.865
                	C131.967,94.755,132.296,93.271,131.583,92.152z" />
                        <circle fill="none" stroke="#ffffff" stroke-width="5" stroke-miterlimit="10" cx="109.486" cy="104.353" r="32.53" />
                      </svg>
                      <h3 id='status'>
                      Successful
                    </h3>
                  </div>
                  <div id='lower-side'>
                    <p id='message'>
                        <h2>Congratulations!</h2>
                    <h4>
                    You have successfully registered for NIES <?php echo date("Y"); ?> 
                    A confirmation email will be sent to you within 72 hours. 
                    Please share this image with your audience that you will be attending the N.I.E.S <?php echo date("Y"); ?> conference by clicking your preferred social media icon below
                    </h4>
                    <img src="{{ asset('2023/img/reps.jpg') }}" style="height: 250px" /><br>
                          <span style="color:red; font-size:12px;font-weight: bold"> Otherwise Contact Us @ accounts@brevityanderson.com </span>
                        <div class="contBtn social-btn-sp mt-3">
                            {!! $shareButtons !!}
                        </div>
                    </p>
                    <a href="https://nigeriaenergysummit.com/" id="contBtn">Finish</a>
                  </div>
                </div>
                <!-- partial -->
    		</div>
		</div>
    </div>
</section>

@endsection