<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nigeria International Energy Summit</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
	<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
	<link rel="stylesheet" href="{{ asset('brev/build_no/css/intlTelInput.css')}}">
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
            justify-content: space-around;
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
            overflow-y: auto;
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
            margin-left: -100px;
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
        .btn-logout{
            border-radius: 0px;
            color: #fff !important;
            padding: 6px 17px;
            margin-top: -10px;
        }
        .make-bold{
            font-size: 23px;
            font-weight: bold;
            text-transform: uppercase;
            /*margin-top: 10px;*/
        }
        /* responsive controls */
        @media only screen and (min-width: 320px) and (max-width: 479px){
            .nav-links{
                display: none;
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

        @media only screen and (min-width: 479px) and (max-width: 768px){
            .nav-links{
                display: none;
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
    </style>
</head>

<body>
    <form action="{{route('custom_update')}}" method="POST" enctype="multipart/form-data">{{csrf_field()}}
    <div class="nav-menu">
        <div class="nav-header">
            <img src="https://reg.nigeriaenergysummit.com/uploads/nies2022.png" class="logo" alt="">
            <h5 class="nav-title">Nigeria International Energy Summit</h5>
        </div>


        <div class="nav-links">
            <h1 class="center-txt"><b></b>{{$isthere->company_name}}</b></h1>
        </div>
        
        
        <div class="nav-links">
            <h1 class="center-txt"><a href="https://reg.nigeriaenergysummit.com/codeCheck2" class="btn btn-danger btn-logout">Logout</a></h1>
        </div>

        <div class="nav-btn">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    <div class="col-lg-12" style="padding: 20px">
        <div class="row">
            <?php
            function convToMB($string_number){
                $number = str_replace( [',','.'], ['.'], $string_number )*1.0;
                return $number;
            }
            ?>
            <input name="sponsor_id" value="{{$isthere->sponsor_id}}" hidden />
            <div class="col-lg-3">
                <div class="sponsor-box">
                    <div class="d-flex justify-content-center">
                        <img src="https://reg.nigeriaenergysummit.com/uploads/nies2022.png" class="profile-logo" alt="">
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        <h6>{{$isthere->company_name}}</h6>
                    </div>
                    <div class="d-flex justify-content-center mt-4 p-2">
                        <h5 style="color: green;font-size: 15px">Uploaded Files</h5>
                    </div>
                    <div class="d-block">
                        @if(!empty($images))
                        @foreach($images as $image)
                        <div class="d-flex mt-2 justify-content-center"><h6>{{str_limit($image->title, 7)}}</h6><h6 class="ml-3" style="color:green">{{number_format(round(convToMB($image->size)/1024),1)}}kb</h6> <i class="fa fa-check-circle ml-2 mt-1" style="color:green !important;font-size: 12px"></i></div>
                        @endforeach
                        @endif
                    </div>
                    <div class="d-flex justify-content-center mt-4 mb-4">
                        <div class="d-block">
                            <button class="btn btn-success" id="verifyFile" style="padding: 15px 25px" name="save" type="submit">Next</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
                <ul class="nav nav-tabs custom-tabs" id="myTab" role="tablist">
                    <li class="nav-item ">
                        <a class="nav-link tab-click active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">UPLOAD {{$isthere->company_name}} DETAILS</a>
                    </li>
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                        <div class="card-form">
                            <div class="row" style="margin-top: 20px">
                                
                                @if($isthere->agreement === "on")
                                 <div class="col-sm-6 mt-2">
                                 <label for="website" class="h6">your Agreement</label>
                                    <input type="file" id="upload" class="form-control form-white" name="agreement">
                                </div>
                               
                                  @endif
                               
                                
                               
                                @if($isthere->advert_design === "on")
                                 <div class="col-sm-6 mt-2">
                                      <label for="website" class="h6">Upload You Company Advert</label>
                                    <input type="file" id="upload2" class="form-control form-white" name="advert_design">
                                </div>
                                @endif
                            
                                @if($isthere->video_update === "on")
                                 <div class="col-sm-6 mt-2">
                                <label for="website" class="h6"> Upload Company Video</label>
                                    <input type="file" id="upload3" class="form-control form-white" name="video_update">
                                </div>
                                @endif
                                @if($isthere->company_profile === "on")
                                 <div class="col-sm-6 mt-2">
                               <label for="website" class="h6">Upload Company Profile</label>
                                <input type="file" id="upload4" class="form-control form-white" name="company_profile">
                                </div>
                                @endif
                                @if($isthere->company_logo === "on")
                                <div class="col-sm-6 mt-2">
                                    <label for="website" class="h6">Upload your Company Logo</label>
                                    <input type="file" id="upload5"  class="form-control form-white" name="company_logo">
                                </div>
                                @endif
                                @if($isthere->evidence_payment === "on")
                                <div class="col-sm-6 mt-2"> 
                                    <label for="website" class="h6">Upload your Proof of Payment</label>
                                    <input type="file" id="upload6"  class="form-control form-white" name="evidence_payment">
                                </div>
                                @endif
                            
                                 @if($isthere->ceo_bio === "on")
                                <div class="col-sm-6 mt-2"> 
                                    <label for="website" class="h6"> Upload your CEO Bio/Profile</label>
                                    <input type="file" id="upload7"  class="form-control form-white" name="ceo_bio">
                                </div>
                                 @endif
                               
                                  
                                <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">Country</label>
                                
                                <select name="location" class="form-control selectCountry" required>
                                    <option value="">Select Country</option>
                                </select>
                            </div>
                                
                            </div>
                        </div>
                    </div>
                 <input value="{{$codes}}" type="hidden" name="generated_code">
                    <?php foreach ($datts as $item) { ?>
                    @if($item->type == 'vip')
                        <div class="card-form">
                            <h4 class="make-bold">{{  $item->type }} </h4>
                            <div class="row" style="margin-top: 40px">
                            <div class="col-sm-6 mt-2">
                                <label for="firstname" class="h6">Title</label>
                                <select class="form-control" name="title[]">
                                    <option>{{ $item->title }}</option>
                                    <option>He</option>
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
                                <label for="website" class="h6">Job Title</label>
                                <input type="text"  id="position" class="form-control form-white" value="{{ $item->position }}" name="position[]">
                                <input type="hidden" name="type[]" value="{{ $item->type }}" >
                                <input type="hidden"  name="user_id[]" value="{{  $item->id }}" >
                                <input value="{{$isthere->company_name}}" type="hidden" name="organisation">
                                <input value="{{ $codes }}" type="hidden" name="generated_code">
                            </div>
        
                            <div class="col-sm-6 mt-2">
                                <label for="firstname" class="h6">First Name</label>
                                <input type="text" class="form-control form-white" value="{{ $item->firstname }}" name="firstname[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="lastname" class="h6">Last Name</label>
                                <input type="text" class="form-control form-white" value="{{ $item->lastname }}"  name="lastname[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="email" class="h6">E-mail</label>
                                <input type="text" class="form-control form-white" value="{{ $item->email }}"  name="email[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">Contact Number</label>
                                <br/>
                                <input class="phoneCount form-control form-white" value="{{ $item->contactnumber }}"  name="contactnumber[]" type="tel">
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
                     </div>
                    
                     @endif
                     <?php } ?>

                         <?php foreach ($datts as $item) { ?>
                          @if($item->type == 'speaker')
                        <div class="card-form">
                            <h4 class="make-bold">{{  $item->type }} </h4>
                            <div class="row" style="margin-top: 40px">
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">Job title</label>
                                <input type="text"  id="position" class="form-control form-white" value="{{ $item->position }}" name="position[]">
                                <input type="hidden" name="type[]" value="{{ $item->type }}" >
                                <input type="hidden"  name="user_id[]" value="{{  $item->id }}" >
                                <input value="{{$isthere->company_name}}" type="hidden" name="organisation">
                                <input value="{{ $codes }}" type="hidden" name="generated_code">

                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="firstname" class="h6">Title</label>
                                <select class="form-control" name="title[]">
                                    <option>{{ $item->title }}</option>
                                    <option>He</option>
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
                                <label for="firstname" class="h6">First Name</label>
                                <input type="text" class="form-control form-white" value="{{ $item->firstname }}" name="firstname[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="lastname" class="h6">Last Name</label>
                                <input type="text" class="form-control form-white" value="{{ $item->lastname }}"  name="lastname[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="email" class="h6">E-mail</label>
                                <input type="text" class="form-control form-white" value="{{ $item->email }}"  name="email[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">Contact Number</label>
                                <br/>
                                <input class="phoneCount form-control form-white" value="{{ $item->contactnumber }}"  name="contactnumber[]" type="tel">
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
                     </div>
                    @endif
                    <?php } ?>
                                         
                    <?php foreach ($datts as $item) { ?>
                    
                      @if($item->type == 'delegate')
                        <div class="card-form">
                            <h4 class="make-bold">{{  $item->type }} </h4>
                            <div class="row" style="margin-top: 40px">
                            <div class="col-sm-6 mt-2">
                                <label for="firstname" class="h6">Title</label>
                                <select class="form-control" name="title[]">
                                    <option>{{ $item->title }}</option>
                                    <option>He</option>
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
                                <label for="firstname" class="h6">First Name</label>
                                <input type="text" class="form-control form-white" value="{{ $item->firstname }}" name="firstname[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="lastname" class="h6">Last Name</label>
                                <input type="text" class="form-control form-white" value="{{ $item->lastname }}"  name="lastname[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">Job Title</label>
                                <input type="text"  id="position" class="form-control form-white" value="{{ $item->position }}" name="position[]">
                                <input type="hidden" name="type[]" value="{{ $item->type }}" >
                                <input type="hidden"  name="user_id[]" value="{{  $item->id }}" >
                                <input value="{{$isthere->company_name}}" type="hidden" name="organisation">
                                <input value="{{ $codes }}" type="hidden" name="generated_code">

                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="email" class="h6">E-mail</label>
                                <input type="text" class="form-control form-white" value="{{ $item->email }}"  name="email[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">Contact Number</label>
                                <br/>
                                <input class="phoneCount form-control form-white" value="{{ $item->contactnumber }}"  name="contactnumber[]" type="tel">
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
                     </div>
@endif
<?php } ?>

<?php foreach ($datts as $item) { ?>
  @if($item->type == 'exhibitor')
                        <div class="card-form">
                            <h4 class="make-bold">{{  $item->type }} </h4>
                            <div class="row" style="margin-top: 40px">
                            <div class="col-sm-6 mt-2">
                                <label for="firstname" class="h6">Title</label>
                                <select class="form-control" name="title[]">
                                    <option>{{ $item->title }}</option>
                                    <option>He</option>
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
                                <label for="firstname" class="h6">First Name</label>
                                <input type="text" class="form-control form-white" value="{{ $item->firstname }}" name="firstname[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="lastname" class="h6">Last Name</label>
                                <input type="text" class="form-control form-white" value="{{ $item->lastname }}"  name="lastname[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">Job Title</label>
                                <input type="text"  id="position" class="form-control form-white" value="{{ $item->position }}" name="position[]">
                                <input type="hidden" name="type[]" value="{{ $item->type }}" >
                                <input type="hidden"  name="user_id[]" value="{{  $item->id }}" >
                                <input value="{{$isthere->company_name}}" type="hidden" name="organisation">
                                <input value="{{ $codes }}" type="hidden" name="generated_code">

                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="email" class="h6">E-mail</label>
                                <input type="text" class="form-control form-white" value="{{ $item->email }}"  name="email[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">Contact Number</label>
                                <br/>
                                <input class="phoneCount form-control form-white" value="{{ $item->contactnumber }}"  name="contactnumber[]" type="tel">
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
                     </div>
    @endif
<?php } ?>

<?php foreach ($datts as $item) { ?>
  @if($item->type == 'media')
                        <div class="card-form">
                            <h4 class="make-bold">{{  $item->type }} </h4>
                            <div class="row" style="margin-top: 40px">
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">Job Title</label>
                                <input type="text"  id="position" class="form-control form-white" value="{{ $item->position }}" name="position[]">
                                <input type="hidden" name="type[]" value="{{ $item->type }}" >
                                <input type="hidden"  name="user_id[]" value="{{  $item->id }}" >
                                <input value="{{$isthere->company_name}}" type="hidden" name="organisation">
                                <input value="{{ $codes }}" type="hidden" name="generated_code">

                            </div>
        
                            <div class="col-sm-6 mt-2">
                                <label for="firstname" class="h6">First Name</label>
                                <input type="text" class="form-control form-white" value="{{ $item->firstname }}" name="firstname[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="lastname" class="h6">Last Name</label>
                                <input type="text" class="form-control form-white" value="{{ $item->lastname }}"  name="lastname[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="firstname" class="h6">Title</label>
                                <select class="form-control" name="title[]">
                                    <option>{{ $item->title }}</option>
                                    <option>He</option>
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
                                <label for="email" class="h6">E-mail</label>
                                <input type="text" class="form-control form-white" value="{{ $item->email }}"  name="email[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">Contact Number</label>
                                <br/>
                                <input class="phoneCount form-control form-white" value="{{ $item->contactnumber }}"  name="contactnumber[]" type="tel">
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
                     </div>
@endif
 <?php } ?>
 
 <?php foreach ($datts as $item) { ?>
  @if($item->type == 'visitor')
                        <div class="card-form">
                            <h4 class="make-bold">{{  $item->type }} </h4>
                            <div class="row" style="margin-top: 40px">
                            <div class="col-sm-6 mt-2">
                                <label for="firstname" class="h6">Title</label>
                                <select class="form-control" name="title[]">
                                    <option>{{ $item->title }}</option>
                                    <option>He</option>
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
                                <label for="firstname" class="h6">First Name</label>
                                <input type="text" class="form-control form-white" value="{{ $item->firstname }}" name="firstname[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="lastname" class="h6">Last Name</label>
                                <input type="text" class="form-control form-white" value="{{ $item->lastname }}"  name="lastname[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">Job Title</label>
                                <input type="text"  id="position" class="form-control form-white" value="{{ $item->position }}" name="position[]">
                                <input type="hidden" name="type[]" value="{{ $item->type }}" >
                                <input type="hidden"  name="user_id[]" value="{{  $item->id }}" >
                                <input value="{{$isthere->company_name}}" type="hidden" name="organisation">
                                <input value="{{ $codes }}" type="hidden" name="generated_code">

                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="email" class="h6">E-mail</label>
                                <input type="text" class="form-control form-white" value="{{ $item->email }}"  name="email[]">
                            </div>
                            <div class="col-sm-6 mt-2">
                                <label for="website" class="h6">Contact Number</label>
                                <br/>
                                <input class="phoneCount form-control form-white" value="{{ $item->contactnumber }}"  name="contactnumber[]" type="tel">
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
                     </div>

 
@endif
<?php } ?>
                </div>
            </div>
        </div>
    </div>
    </form>
</body>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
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
        
        $('#upload').on('change',function(){
            var file = this.files[0];
            validateUpload(file,2024, '#verifyFile',['jpg','jpeg','png','pdf']);
        });
        $('#upload2').on('change',function(){
            var file = this.files[0];
            validateUpload(file,2024, '#verifyFile',['jpg','jpeg','png','pdf']);
        });
        $('#upload3').on('change',function(){
            var file = this.files[0];
            validateUpload(file,30024, '#verifyFile',['mp4']);
        });
        $('#upload4').on('change',function(){
            var file = this.files[0];
            validateUpload(file,2024, '#verifyFile',['jpg','jpeg','png','pdf']);
        });
        $('#upload5').on('change',function(){
            var file = this.files[0];
            validateUpload(file,2024, '#verifyFile',['jpg','jpeg','png','pdf']);
        });
        $('#upload6').on('change',function(){
            var file = this.files[0];
            validateUpload(file,2024, '#verifyFile',['jpg','jpeg','png','pdf']);
        });
        $('#upload7').on('change',function(){
            var file = this.files[0];
            validateUpload(file,2024, '#verifyFile',['jpg','jpeg','png','pdf']);
        });
    
</script>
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
<script src="{{ asset('brev/build_no/js/intlTelInput.js')}}"></script>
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
    var inputv = document.getElementsByClassName("phoneCount");
    for (let u = 0; u < inputv.length; u++) {
	    const cont_drop = inputv[u];
		window.intlTelInput(cont_drop, {
          utilsScript: "{{ asset('brev/build_no/js/utils.js')}}",
        });
	}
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
</script>
</html>