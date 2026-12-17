@extends("layouts.frontend2023")
@section("local_css")
<style>
    .main-image-txt::before{
        height: 30px;
        width: 30px;
        top: -30px;
    }
    .main-image-txt{
        font-size: 45px;
    }
    .packages-box{
        padding: 50px 100px;
    }
</style>
@endsection

@section("content")
<section class="img-display-holder" style="background-image: url({{ asset('2023/img/about-top-banner.png')}});height:200px">
    <div class="overlay-img-display">
        <h1 class="main-image-txt unselectable-txt">Register</h1>
    </div>
</section>
<section class="packages-box">
    <h2 class="first-main-txt">WELCOME TO THE REGISTRATION FOR THE</h2>
    <h4 class="second-main-txt">NIGERIA INTERNATIONAL ENERGY SUMMIT</h4>
    <h4 class="third-main-txt">We have various pass categories on offer. Please, follow the instructions below for each pass category</h4>
    
    <div class="row mt-5">
        <div class="col-lg-3 col-sm-12 pass-box">
            <div class="nav flex-column pass-parent-tab nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                @if(session()->has('nga'))
                <a class="nav-link" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="true">vip pass</a>
                @else
                <a class="nav-link active" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="true">vip pass</a>
                @endif
                <a class="nav-link" id="v-pills-profile-tab" data-toggle="pill" href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" aria-selected="false">delegate pass</a>
                <a class="nav-link" id="v-pills-messages-tab" data-toggle="pill" href="#v-pills-messages" role="tab" aria-controls="v-pills-messages" aria-selected="false">speaker pass</a>
                <!--<a class="nav-link" id="v-pills-settings-tab" data-toggle="pill" href="#v-pills-settings" role="tab" aria-controls="v-pills-settings" aria-selected="false">media pass</a>-->
                <a class="nav-link" id="v-pills-visitor-tab" data-toggle="pill" href="#v-pills-visitor" role="tab" aria-controls="v-pills-visitor" aria-selected="false">visitor pass</a>
                
                <a class="nav-link" href="https://nigeriaenergysummit.com/reg/codeCheck" ><i class="fa fa-qrcode mt-1 mr-2"></i> i have a code</a>
                @if(session()->has('nga'))
                {{-- <a class="nav-link active" id="v-pills-nga-tab" data-toggle="pill" href="#v-pills-nga" role="tab" aria-controls="v-pills-nga" aria-selected="false">Nigerian Gas Association</a> --}}
                @else
                {{-- <a class="nav-link" id="v-pills-nga-tab" data-toggle="pill" href="#v-pills-nga" role="tab" aria-controls="v-pills-nga" aria-selected="false">Nigerian Gas Association</a> --}}
                @endif
                
            </div>
        </div>
        <div class="col-lg-9 col-sm-12 purchase-box">
            <div class="tab-content" id="v-pills-tabContent">
                @if(session()->has('nga'))
                <div class="tab-pane fade" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                @else
                <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab">
                @endif
                    <h3 class="purchase-title mt-4">PURCHASE A VIP PASS</h3>
                    <h3 class="purchase-title-one text-success">This pass accords you special privileges during the event</h3>
                    <div class="row mt-4">
                        <div class="col-lg-6">
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">OPENING CEREMONY</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">PLENARY SESSIONS</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">VIP LOUNGE</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">VIP NETWORKING EVENTS</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">EXCLUSIVE MEETINGS</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">GALA & AWARD NIGHT</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">VIP LAPEL</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">VIP SOUVENIRS</h6>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">RESERVED PARKING AREA</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">VIP REFRESHMENT</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">VIP NETWORKING LUNCHEONS</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">AIRPORT TRANSFERS</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">EVENT SHUTTLE</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">PREFERRED SEATING</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">CLOSING CEREMONY & MORE</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">unlimited access</h6>
                            </div>
                            
                        </div>
                    </div>
                    

                    <div class="col-lg-12 mt-4">
                        <h3 class="purchase-title mt-4">Optional extras</h3>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="ticket-box">
                                    <h4 class="ticket-main-txt">Ministerial Dinner</h4>
                                    <h4 class="ticket-sub-txt">Exclusive Dinner with the Hon. Minster of State Petroleum Resources (Oil) and Hon. Minster of State Petroleum Resources (Gas)</h4>
                                    <h4 class="ticket-date-txt text-success mt-2">For CEOs and Directors.</h4>
                                    <h4 class="ticket-date-txt text-success mt-4">Bola Ahmed Tinubu International Conference Centre. Monday 2nd February 2026.<br>6:30pm.</h4>
                                    <h4 class="ticket-amount-txt text-center">50 TICKETS ONLY</h4>
                                </div>
                            </div>
                            <!--<div class="col-lg-4">-->
                            <!--    <div class="ticket-box">-->
                            <!--        <h4 class="ticket-main-txt">Dinner with NNPC GCEO</h4>-->
                            <!--        <h4 class="ticket-sub-txt">Exclusive Dinner with the GCEO and Board Chairman</h4>-->
                            <!--        <h4 class="ticket-date-txt text-success mt-2">For CEOs and Directors.</h4>-->
                            <!--        <h4 class="ticket-date-txt text-success mt-4">Transcorp Hilton Hotel. Wednesday 26th February 2025.<br>6:30pm.</h4>-->
                            <!--        <h4 class="ticket-amount-txt text-center">50 TICKETS ONLY</h4>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <div class="col-lg-6">
                                <div class="ticket-box">
                                    <h4 class="ticket-main-txt">Dinner with NUPRC CEO</h4>
                                    <h4 class="ticket-sub-txt">Exclusive Dinner with the CCE and Executive Commissioners</h4>
                                    <h4 class="ticket-date-txt text-success mt-2">For CEOs and Directors.</h4>
                                    <h4 class="ticket-date-txt text-success mt-4">Bola Ahmed Tinubu International Conference Centre. Wednesday 4th February 2026.<br>6:30pm.</h4>
                                    <h4 class="ticket-amount-txt text-center">50 TICKETS ONLY</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="purchase-button-box float-right mt-5 mb-4">
                        <a href="{{url('register_event')}}" class="purchase-action">Purchase a VIP Pass</a>
                    </div>
                </div>
                <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                    <h3 class="purchase-title mt-4">PURCHASE A delegate Pass</h3>
                    <h3 class="purchase-title-one text-success">This pass accords you access during the event</h3>
                    <div class="row mt-4">
                        <div class="col-lg-6">
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">OPENING CEREMONY</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">PLENARY SESSIONS</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">DELEGATE LUNCHEONS</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">COFFEE BREAKS</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">GALA DINNER</h6>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">EXHIBITION</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">DELEGATE SHUTTLE</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">CLOSING CEREMONY</h6>
                            </div>
                        </div>
                    </div>
                    <h5 class="addition-txt mt-3 cl-neutral">
                        <b>In addition to your delegate pass, attend any or all three of our networking dinners by purchasing additional passes on the next page</b>
                    </h5>
                    <h5 class="text-uppercase text-center mt-5">
                        <b>FEE: ${{number_format($delegate->amount)}}+VAT</b>
                    </h5>

                    
                    <div class="col-lg-12 mt-4">
                        <h3 class="purchase-title mt-4">Optional extras</h3>
                        <div class="row">
                            <!--<div class="col-lg-4">-->
                            <!--    <div class="ticket-box">-->
                            <!--        <h4 class="ticket-main-txt">Ministerial Dinner</h4>-->
                            <!--        <h4 class="ticket-sub-txt">Exclusive Dinner with the Hon. Minster of State Petroleum Resources (Oil) and Hon. Minster of State Petroleum Resources (Gas)</h4>-->
                            <!--        <h4 class="ticket-date-txt text-success mt-2">For CEOs and Directors.</h4>-->
                            <!--        <h4 class="ticket-date-txt text-success mt-4">Transcorp Hilton Hotel. Monday 26th February 2024.<br>6:30pm.</h4>-->
                            <!--        <h4 class="ticket-amount-txt text-center">50 TICKETS ONLY</h4>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <!--<div class="col-lg-6">-->
                            <!--    <div class="ticket-box">-->
                            <!--        <h4 class="ticket-main-txt">Dinner with NNPC GCEO</h4>-->
                            <!--        <h4 class="ticket-sub-txt">Exclusive Dinner with the GCEO and Board Chairman</h4>-->
                            <!--        <h4 class="ticket-date-txt text-success mt-2">For CEOs and Directors.</h4>-->
                            <!--        <h4 class="ticket-date-txt text-success mt-4">Transcorp Hilton Hotel. Wednesday 26th February 2025.<br>6:30pm.</h4>-->
                            <!--        <h4 class="ticket-amount-txt text-center">50 TICKETS ONLY</h4>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <div class="col-lg-6">
                                <div class="ticket-box">
                                    <h4 class="ticket-main-txt">Dinner with NUPRC CEO</h4>
                                    <h4 class="ticket-sub-txt">Exclusive Dinner with the CCE and Executive Commissioners</h4>
                                    <h4 class="ticket-date-txt text-success mt-2">For CEOs and Directors.</h4>
                                    <h4 class="ticket-date-txt text-success mt-4">Bola Ahmed Tinubu International Conference Centre. Monday 2nd February 2026.<br>6:30pm.</h4>
                                    <h4 class="ticket-amount-txt text-center">50 TICKETS ONLY</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="purchase-button-box float-right mt-5">
                        <a href="{{url('delegate_register')}}" class="purchase-action">Purchase a Pass</a>
                        <h5 class="text-uppercase text-center mt-3">
                            <b>FEE: ${{number_format($delegate->amount)}}+VAT</b>
                        </h5>
                    </div>
                </div>
                <div class="tab-pane fade" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab">
                    <h3 class="purchase-title mt-4">REQUEST A SPEAKER PASS</h3>
                    <h3 class="purchase-title-one text-success">This pass accords you special privileges during the event</h3>
                    <div class="row mt-4">
                        <div class="col-lg-6">
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">OPENING CEREMONY</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">PLENARY SESSIONS</h6>
                            </div>
                            <!--<div class="about-package">-->
                            <!--    <i class="fa fa-check-circle-o"></i>-->
                            <!--    <h6 class="package-txt">VIP LOUNGE</h6>-->
                            <!--</div>-->
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">SPEAKER LOUNGE</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">SPEAKER NETWORKING</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">GALA DINNER</h6>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">CLOSING DRINKS</h6>
                            </div>
                            <!--<div class="about-package">-->
                            <!--    <i class="fa fa-check-circle-o"></i>-->
                            <!--    <h6 class="package-txt">GALA DINNER</h6>-->
                            <!--</div>-->
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">CLOSING CEREMONY</h6>
                            </div>
                            <!--<div class="about-package">-->
                            <!--    <i class="fa fa-check-circle-o"></i>-->
                            <!--    <h6 class="package-txt">AIRPORT TRANSFERS</h6>-->
                            <!--</div>-->
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt">EVENT SHUTTLE</h6>
                            </div>
                        </div>
                    </div>
                    <div class="purchase-button-box float-right mt-5 mb-5">
                        <a href="speaker_register" class="purchase-action">Request a Speaker Pass</a>
                    </div>
                </div>
                <!--<div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab">-->
                <!--    <h3 class="purchase-title mt-4">REQUEST A MEDIA Pass</h3>-->
                <!--    <h3 class="purchase-title-one text-success">This pass accords you access during the event</h3>-->
                <!--    <div class="row mt-4">-->
                <!--        <div class="col-lg-6">-->
                <!--            <div class="about-package">-->
                <!--                <i class="fa fa-check-circle-o"></i>-->
                <!--                <h6 class="package-txt">PLENARY SESSIONS</h6>-->
                <!--            </div>-->
                <!--            <div class="about-package">-->
                <!--                <i class="fa fa-check-circle-o"></i>-->
                <!--                <h6 class="package-txt">EXHIBITION ARENA</h6>-->
                <!--            </div>-->
                <!--            <div class="about-package">-->
                <!--                <i class="fa fa-check-circle-o"></i>-->
                <!--                <h6 class="package-txt">GALA DINNER</h6>-->
                <!--            </div>-->
                <!--            <div class="about-package">-->
                <!--                <i class="fa fa-check-circle-o"></i>-->
                <!--                <h6 class="package-txt">CLOSING CEREMONY</h6>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--        <div class="col-lg-6">-->
                <!--            <div class="about-package">-->
                <!--                <i class="fa fa-check-circle-o"></i>-->
                <!--                <h6 class="package-txt">COFFEE BREAKS</h6>-->
                <!--            </div>-->
                <!--            <div class="about-package">-->
                <!--                <i class="fa fa-check-circle-o"></i>-->
                <!--                <h6 class="package-txt">LUNCH</h6>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--    <div class="purchase-button-box float-right mt-5 mb-5">-->
                <!--        <a href="https://reg.nigeriaenergysummit.com/media_register" class="purchase-action">Request a Media Pass</a>-->
                <!--    </div>-->
                <!--</div>-->
                <div class="tab-pane fade show" id="v-pills-visitor" role="tabpanel" aria-labelledby="v-pills-visitor-tab">
                    
                    <h3 class="purchase-title mt-4">PURCHASE A VISITOR Pass</h3>
                    <h3 class="purchase-title-one text-success">This pass accords you limited access during the event</h3>
                    <h5 class="text-uppercase text-center mt-5">
                        <b>FEE: &#8358;{{number_format($visitor->amount)}}+VAT</b>
                    </h5>
                    <div class="row mt-4">
                        <div class="col-lg-6">
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt2">Tuesday 3rd February, 2026: <br> Time: 9:30 - 16:30</h6>
                            </div>
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt2">Wednesday 4th February, 2026: <br> Time: 13:00 - 16:30</h6>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="about-package">
                                <i class="fa fa-check-circle-o"></i>
                                <h6 class="package-txt2">Thursday 5th February, 2026: <br> Time: 9:30 - 16:30</h6>
                            </div>
                         
                        </div>
                    </div>
                    <div class="purchase-button-box float-right mt-5 mb-5">
                        <a href="{{url('visitors')}}" class="purchase-action">Purchase a Visitor pass</a>
                        <h5 class="text-uppercase text-center mt-3">
                            <b>FEE: &#8358;{{number_format($visitor->amount)}}+VAT</b>
                        </h5>
                    </div>
                </div>
                @if(session()->has('nga'))
                {{--<div class="tab-pane fade show active" id="v-pills-nga" role="tabpanel" aria-labelledby="v-pills-nga-tab">--}}
                @else
                {{--<div class="tab-pane fade" id="v-pills-nga" role="tabpanel" aria-labelledby="v-pills-nga-tab">--}}
                @endif
                    <!--<h3 class="purchase-title mt-4">NIGERIAN GAS ASSOCIATION (NGA) Members Registration Page</h3>-->
                    <!--<h3 class="purchase-title-one text-success">Please enter your code to continue registration</h3>-->
                    <!--<h5 class="text-uppercase text-center mt-5">-->
                    <!--    <b>FEE: $500</b>-->
                    <!--</h5>
                    <form method="POST" action="{{route('ngaCodeAuth')}}">
                        @csrf
                        <div class="row mt-4">
                            <div class="form-group col-lg-12">
                                <input class="form-control" type="text" name="code" required placeholder="Enter NGA code" />
                            </div>
                        </div>
                        <div class="purchase-button-box float-right mt-2 mb-5">
                            <button class="purchase-action btn">Submit</button>
                            <h5 class="text-uppercase text-center mt-3">
                            <b>FEE: &#8358;{{number_format($visitor->amount)}}+VAT</b>
                        </div>
                    </form> -->
                </div>
            </div>
        </div>
    </div>
</section>
@endsection