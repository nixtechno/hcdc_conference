@extends('layouts.frontend2023') 

@section('content')
	<div class="page-content" style="max-width: 100%;">
		<br><br>
		<div class="wizard-v6-content">
			<div class="wizard-form">
                <div class="d-flex justify-content-center">
					<div class="form-group col-lg-8 mt-4">
                        <form method="POST" action="{{route('codeAuth2')}}">{{ csrf_field() }} 
						    <div class="d-flex">
						        <input autocomplete="off" placeholder="Enter Generated Code ..." required style="border-radius: 0px;padding: 25px;" name="genCode" class="form-control" />
						    </div>
						    
						    <!--Validation-->
					
					<div class="mt-4">
					    @if (session('success'))
                        <div class="alert alert-success alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            {{session('success')}}
                        </div>
                         @endif
					</div>
						    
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
					            <button class="btn-success btn" style="border: 0px;color: #fff;padding: 10px 25px" type="submit">Search</button>
					        </div>
                        </form>
					</div>
					
					
					
				</div>
			</div>
		</div>
	</div>
@endsection