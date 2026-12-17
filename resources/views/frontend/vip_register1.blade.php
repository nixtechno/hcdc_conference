@extends('layouts.frontend2023') 

@section('header')
<div class="wizard-heading">
	<span class="wizard-sub">Registration form<br/></span>
</div>
@endsection

@section('content')
<div class="d-flex justify-content-center">
    <form class="form-horizontal" role="form"  action="{{route('profile_front')}}" method="POST">
        {{ csrf_field() }}
        <div class="col-sm-9 offset-lg-2"><br>
            <div class="row">
                <div class="col-sm-6 mt-3">
                    <label for="email" class="h6 required_txt">* Number of Passes</label>
                    <input type="hidden" value="VIP" name="type">
                    <select class="form-control" name="experienceNo" id="experienceNo" required>
                        <option value="1">1</option>
                    </select>
                </div>
                <div class="col-sm-6 mt-3">
                    <label for="email" class="h6 required_txt">* Organisation</label>
                    <input type="text" required id="organisation" class="form-control form-white"
                        name="organisation">
                </div>
            </div>
            <div class="row" style="margin-top: 40px">
                
                <div class="col-sm-12"><b>Qty 1</b></div>
                <div class="col-sm-6 mt-2">
                    <label for="website" class="h6 required_txt">* Position</label>
                    <input type="text" required="" id="position" class="form-control form-white"
                        name="position[]">
                </div>
                <div class="col-sm-6 mt-2">
                    <label for="firstname" class="h6 required_txt">* Title</label>
                    <select class="form-control" required="" name="title[]">
                        <option selected></option>
                        <option>He.</option>
                        <option>Hon</option>
                        <option>Eng.</option>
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
                    <label for="firstname" class="h6 required_txt">First Name</label>
                    <input type="text" required="" id="firstname" class="form-control form-white"
                        name="firstname[]">
                </div>
                <div class="col-sm-6 mt-2">
                    <label for="lastname" class="h6 required_txt">Last Name</label>
                    <input type="text" required="" id="lastname" class="form-control form-white"
                        name="lastname[]">
                        <input type="hidden" name="bio[]" value="NULL"><input type="hidden" name="abstractq[]" value="NULL">
                </div>
                <div class="col-sm-6 mt-2">
                    <label for="email" class="h6 required_txt">E-mail</label>
                    <input type="text" required="" id="email" class="form-control form-white" name="email[]">
                </div>
                <div class="col-sm-6 mt-2">
                    <label for="website" class="h6 required_txt">Contact Number</label>
                    <input type="text" required="" id="contact" class="form-control form-white"
                        name="contactnumber[]">
                </div>

            </div>
            
            <div id="newinputcontainer">
                
            </div>
            <div class="row">
                <div class="col-sm-6 mt-5">
                    <label for="website" class="h6 required_txt">Country</label>
                    <select id="country" name="location" required="" class="form-control selectCountry">
                        <option>select country</option>
                    </select>
                </div>
                <div class="col-sm-6 mt-5">
                    <label for="website" class="h6">Payment Plan</label>
                    <select id="" name="bankk" required="" class="form-control">
                        <option>--Select--</option>
                        <option value="bank">Bank Transfer</option>
                        <option value="card">Card Payment</option>
                    </select>
                </div>
            </div>
            <!-- new section  -->
            <div class="tacbox" style="margin-top: -30px"><br>
                <br>
                <input id="checkbox" type="checkbox" required="">
                <label for="checkbox"> I agree to the <a href="#">Privacy Policy</a>.</label>
            </div>
            <!-- new section -->
        </div>
    </form>
</div>
<div class="d-flex justify-content-center">
    <button type="submit" name="front" class="btn btn-success btn-lg mt-5 col-lg-3">Next</button>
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
        alert(noOfInp);
        var i = 0;
        var y = 2;
        var newInput= '';
        while (i < noOfInp) {
            newInput += `
                <div class="row" style="margin-top: 40px">
                    <div class="mt-2 col-sm-12"><b>Qty ${y++}</b></div>
                    <br/><br/>
                    <div class="col-sm-6 mt-2">
                        <label for="website" class="h6">Position</label>
                        <input type="text" required="" id="position" class="form-control form-white"
                            name="position[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="firstname" class="h6">Title</label>
                        <select class="form-control" required="" name="title[]">
                            <option selected=""></option>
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
                        <input type="text" required="" id="firstname" class="form-control form-white"
                            name="firstname[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="lastname" class="h6">Last Name</label>
                        <input type="text" required="" id="lastname" class="form-control form-white"
                            name="lastname[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="email" class="h6">E-mail</label>
                        <input type="text" required="" id="email" class="form-control form-white" name="email[]">
                    </div>
                    <div class="col-sm-6 mt-2">
                        <label for="website" class="h6">Contact Number</label>
                        <input type="text" required="" id="contact" class="form-control form-white"
                            name="contactnumber[]">
                    </div>
                </div>
            `;
            i++;
        }
        $('#newinputcontainer').html(newInput);
    });
</script>
@endsection