 
@extends('layouts.frontend2023')



@section('header')
    
	<center>
		<br><br><h1><strong>PLEASE INPUT YOUR ID TO TRACK YOUR REGISTRATION</strong></h1>
	</center>

@endsection
<!--{{route('codeAuth2')}}-->
@section('content') 


			<div class="wizard-form">
                <div class="d-flex ">
                    <div class="col-lg-2 mt-4"></div>
					<div class="form-group col-lg-8 mt-4">
					 
					   
                     <form class="form-horizontal" role="form"  action="{{route('followup.post')}}" method="POST">{{ csrf_field() }} 
						<center>
						    <div class="d-flex">
						        <input autocomplete="off" placeholder="Enter Tracking ID ..." required style="border-radius: 0px;padding: 25px;" name="genCode" 										class="form-control" />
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
        					
						    <div class="mt-4" style="text-align: left; margin-left: 0; float: left; display: inline-block;">
                                <div class="form-group{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
                                    <label class="control-label">Captcha</label><br>
                                    <div class="col-md-12">
                                        {!! app('captcha')->display() !!}
                                        @if ($errors->has('g-recaptcha-response'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
  
                            </div>
                            
                            
                            <div class="d-flex justify-content-center w-100">
                                <button type="submit" class="btn btn-success ml-5 mr-5" value ="tracking" name="trackreg" style="border: 0px;padding: 10px 35px;border-										radius: 0px">Track your Registration status</button>
                            
                                <button type="submit" name="uploadpayment" value="uploadpay" class="btn btn-success ml-4" style="border: 0px;padding: 10px 35px;border-										radius: 0px">Upload Proof of payment</button>
                                 <button type="submit" name="uploadprofile" value="uploadcompany" class="btn btn-success ml-4" style="border: 0px;padding: 10px 										35px;border-radius: 0px">Upload Company Profile</button>

                            </div>
							</center>					
                        </form>
                      
					</div>
					
					
					 <!--@if (session('success'))-->
      <!--      <div class="alert alert-success alert-dismissable">-->
      <!--          <button type="button" class="close" data-dismiss="alert">&times;</button>-->
      <!--          {{session('success')}}-->
      <!--      </div>-->
      <!--  @endif-->
				</div>
			</div>
			

@endsection
<script class="jsbin" src="https://ajax.googleapis.com/ajax/libs/jquery/1/jquery.min.js"></script>
<script>
    function readURL(input) {
  if (input.files && input.files[0]) {

    var reader = new FileReader();

    reader.onload = function(e) {
      $('.image-upload-wrap').hide();

      $('.file-upload-image').attr('src', e.target.result);
      $('.file-upload-content').show();

      $('.image-title').html(input.files[0].name);
    };

    reader.readAsDataURL(input.files[0]);

  } else {
    removeUpload();
  }
}

function removeUpload() {
  $('.file-upload-input').replaceWith($('.file-upload-input').clone());
  $('.file-upload-content').hide();
  $('.image-upload-wrap').show();
}
$('.image-upload-wrap').bind('dragover', function () {
    $('.image-upload-wrap').addClass('image-dropping');
  });
  $('.image-upload-wrap').bind('dragleave', function () {
    $('.image-upload-wrap').removeClass('image-dropping');
});

</script>