@extends("layouts.frontend2023")
@section('content')
<div class="page-content" style="max-width: 100%;">
		<br><br>
		<div class="wizard-v6-content">
			<div class="wizard-form">
			    
                <div class="d-flex justify-content-center">
					<div class="form-group col-lg-8 mt-4">
					    @if(!isset($datts))
                        <form method="POST" action="{{route('codeAuth')}}">
                            {{ csrf_field() }} 
    						<div class="d-flex">
    						    <input autocomplete="off" required placeholder="Enter Generated Code ..." style="border-radius: 0px;padding: 25px;" name="genCode" class="form-control" id="" />
    						</div>
    						
    						<!--Validation-->
        					<div class="mt-4">
        					    @if (session('success'))
                                <div style="background-color:red; color:white" class="alert alert-success alert-dismissable">
                                    <button type="button" class="close" data-dismiss="alert"><span style="color:white">&times;</span></button>
                                    {{session('success')}}
                                </div>
                                 @endif
        					</div>
        					
                            <div class="mt-4">
                                <div class="form-group{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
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
  
                                <div class="d-flex justify-content-center">
                                    <button type="submit" class="btn btn-success ml-2" style="border: 0px;padding: 10px 35px;border-radius: 0px">Search</button>
                                </div>
                            </div>
                        </form>
                        @endif
                        @if (@isset($datts))
                            <form method="POST" action="{{route('ihaveacode')}}">{{ csrf_field() }} 
                                
                                <div class="col-sm-12 mt-2">
                                    <label for="website" class="h6">Country</label>
                                    <select name="location" class="form-control selectCountry"></select>
                                </div>
                                <?php foreach ($datts as $item) { ?>
                                    <div class="card-form">
                                        <h5 class="mt-5" style="font-size: 25px;font-weight: bold">{{  strtoupper($item->type) }}</h5>
                                        <div class="row" style="margin-top: 20px">
                                        <div class="col-sm-6 mt-2">
                                            <label for="firstname" class="h6"><span class="required_txt">*</span>Title</label>
                                            <select class="form-control" name="title[]">
                                                <option selected>{{ $item->title }}</option>
                                                <option>He</option>
                                                <option>Hon</option>
                                                <option>Engr</option>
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
                                            <label for="firstname" class="h6"><span class="required_txt">*</span>First Name</label>
                                            <input type="text" class="form-control form-white" required value="{{ $item->firstname }}" name="firstname[]">
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label for="lastname" class="h6"><span class="required_txt">*</span>Last Name</label>
                                            <input type="text" class="form-control form-white" required value="{{ $item->lastname }}"  name="lastname[]">
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label for="lastname" class="h6"><span class="required_txt">*</span>Organisation</label>
                                            <input type="text" class="form-control form-white" required value="{{ $item->organisation }}"  name="organisation[]">
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label for="website" class="h6"><span class="required_txt">*</span>Job Title</label>
                                            <input type="text"  id="position" class="form-control form-white" required value="{{ $item->position }}" name="position[]">
                                            <input type="hidden" name="type[]" value="{{ $item->type }}" >
                                            <input type="hidden"  name="user_id[]" value="{{  $item->id }}" >
                                            <input type="hidden"  name="codegen" value="{{  $item->tracking_code }}" >
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label for="email" class="h6"><span class="required_txt">*</span>E-mail</label>
                                            <input type="email" class="form-control form-white" required value="{{ $item->email }}"  name="email[]">
                                        </div>
                                        <div class="col-sm-6 mt-2">
                                            <label for="website" class="h6"><span class="required_txt">*</span>Contact Number</label>
                                            <br/>
                                            <input class="phoneCount form-control form-white" required value="{{ $item->contactnumber }}"  name="contactnumber[]" type="tel">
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
                                            <input name="bio[]" type="hidden">
                                            <input name="abstractq[]" type="hidden">
                                            <!--<input name="[]" type="hidden">-->
                                        </div>
                                    </div>
                                 </div>
                                 
                                <?php } ?>
                    
                                <center>
                                    <button type="submit" class="btn btn-success mt-5 mb-5" style="padding: 10px 35px">Next</button>
                                </center>    
                            </form>
                            @endif
					</div>
				</div>
			</div>
		</div>
    </div>
@endsection