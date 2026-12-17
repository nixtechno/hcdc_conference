<!DOCTYPE html>

<html>

    <head>

        <meta charset="utf-8">

        <title>Brevity Anderson</title>

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta content="" name="description" />

        <meta content="themes-lab" name="author" />

        <link rel="shortcut icon" href="assets/img/favicon.png">

        <link href="{{ asset('assets/css/style.css')}}" rel="stylesheet">

        <link href="{{ asset('assets/css/ui.css')}}" rel="stylesheet">

        <link href="{{ asset('assets/plugins/bootstrap-loading/lada.min.css')}}" rel="stylesheet">
	 {!! NoCaptcha::renderJs() !!}
    </head>

    <body class="account separate-inputs no-social" data-page="login">

        <!-- BEGIN LOGIN BOX -->

        <div class="container" id="login-block">

            <div class="row">

                <div class="col-sm-6 col-md-4 col-md-offset-4">

                    <div class="account-wall">

                        <i class="user-img icons-faces-users-03"></i>

                        <form class="form-signin" role="form" method="POST" action="{{ route('login') }}" style="display:block !important">

                            @csrf

                            <div class="append-icon">

                                <input type="text" name="email" id="email" class="form-control form-white email @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email') }}" required autocomplete="email" autofocus>



                                @error('email')

                                    <span class="invalid-feedback" role="alert">

                                        <strong>{{ $message }}</strong>

                                    </span>

                                @enderror

                                <i class="icon-user"></i>

                            </div>

                            <div class="append-icon m-b-20">

                                

                                <input  type="password" class="form-control  form-white password @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Password">



                                @error('password')

                                    <span class="invalid-feedback" role="alert">

                                        <strong>{{ $message }}</strong>

                                    </span>

                                @enderror

                                <i class="icon-lock"></i>

                            </div>

                            <div class="terms option-group">

                                <label  for="terms" class="m-b-20">

                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} data-checkbox="icheckbox_square-blue">

                                {{ __('Remember Me') }}

                                </label>  

                            </div>
                            <div class="form-group{{ $errors->has('g-recaptcha-response') ? ' has-error' : '' }}">
                            <div class="col-md-12">
                                <label style="color:#ffff;" class="control-label">Captcha</label>
                            </div>
                            
                            <div class="col-md-12" style="margin-bottom:5px;">
                                {!! app('captcha')->display() !!}
                                @if ($errors->has('g-recaptcha-response'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                            <button type="submit" class="btn btn-lg btn-danger btn-block ladda-button" data-style="expand-left">

                                    {{ __('Sign In') }}

                                </button>                           

                            <div class="clearfix">

                                <p class="pull-left m-t-20">

                                    @if (Route::has('password.request'))

                                    <a class="btn btn-link" href="{{ route('password.request') }}">

                                        {{ __('Forgot password?') }}

                                    </a>

                                @endif

                                </p>

                                {{-- <p class="pull-right m-t-20"><a href="{{url('/register')}}">New here? Sign up</a></p> --}}

                            </div>

                        </form>
                    </div>

                </div>

            </div>

            <p class="account-copyright">

                <span>Copyright © 2021 </span><span>Brevity Anderson</span>.<span>All rights reserved.</span>

            </p>

        </div>

        <script src="{{ asset('assets/plugins/jquery/jquery-1.11.1.min.js')}}"></script>

        <script src="{{ asset('assets/plugins/jquery/jquery-migrate-1.2.1.min.js')}}"></script>

        <script src="{{ asset('assets/plugins/gsap/main-gsap.min.js')}}"></script>

        <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.min.js')}}"></script>

        <script src="{{ asset('assets/plugins/backstretch/backstretch.min.js')}}"></script>

        <script src="{{ asset('plugins/bootstrap-loading/lada.min.js')}}"></script>

        <script src="{{ asset('assets/js/pages/login-v1.js')}}"></script>

    </body>

</html>