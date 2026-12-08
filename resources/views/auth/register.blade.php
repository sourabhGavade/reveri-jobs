@extends('layouts.app')

@section('content') 

<!-- Header start --> 

@include('includes.header') 

<!-- Header end --> 

<!-- Inner Page Title start --> 

@include('includes.inner_page_title', ['page_title'=>__('Register')]) 

<!-- Inner Page Title end -->

<div class="listpgWraper">

    <div class="container">

        @include('flash::message')

        

           @php($userType = old('candidate_or_employer', request('usertype')) === 'employer' ? 'employer' : 'candidate')

           <div class="useraccountwrap">

                <div class="userccount auth">
                    @include('auth.partials.usertype_tabs')

                    <div class="tab-content">

                        <div id="candidate" role="tabpanel" aria-labelledby="candidate_btn" class="formpanel{{ $userType == 'candidate' ? '' : ' d-none' }}">

                            <form class="form-horizontal candidate_form" method="POST" action="{{ route('register') }}">

                                {{ csrf_field() }}

                                <input type="hidden" name="candidate_or_employer" value="candidate" />

                                <div class="formrow{{ $errors->has('name') ? ' has-error' : '' }}">
                                    <label for="candidate_name">{{__('Name')}} <b class="text-danger">*</b></label>
                                    <input type="text" id="candidate_name" name="name" class="form-control" required maxlength="150" autocomplete="name" placeholder="{{__('Full Name')}}" value="{{old('name')}}">
                                </div>
                                @if ($errors->has('name'))
                                    <div class="help-block mb-3">
                                        <strong style="color:red;font-weight:600;">{{ $errors->first('name') }}</strong>
                                    </div>
                                @endif

                                <div class="formrow{{ $errors->has('email') ? ' has-error' : '' }}">
                                    <label for="">{{__('Email')}} <b class="text-danger">*</b></label>
                                    <input type="email" name="email" class="form-control" required="required" placeholder="{{__('Email')}}" value="{{old('email')}}">
                                </div>
                                
                                @if ($errors->has('email'))
                                    <div class="help-block mb-3">
                                        <strong style="color:red;font-weight:600;">{{ $errors->first('email') }}</strong>
                                    </div>
                                @endif
                                
                                <div class="formrow{{ $errors->has('mobile_num') ? ' has-error' : '' }}">
                                    <label for="candidate_mobile">{{__('Mobile')}} <b class="text-danger">*</b></label>
                                    <input type="tel" id="candidate_mobile" name="mobile_num" class="form-control" required inputmode="numeric" pattern="[6-9][0-9]{9}" maxlength="10" autocomplete="tel-national" placeholder="{{__('10-digit mobile number')}}" value="{{old('mobile_num')}}">
                                </div>
                                @if ($errors->has('mobile_num'))
                                    <div class="help-block mb-3">
                                        <strong style="color:red;font-weight:600;">{{ $errors->first('mobile_num') }}</strong>
                                    </div>
                                @endif

                                <div class="formrow{{ $errors->has('password') ? ' has-error' : '' }} input-group mb-3">
                                    <label for="" class="w-100">{{__('Password')}} <b class="text-danger">*</b></label>
                                    <input type="password" class="form-control d-block" id="candidatepassword" name="password" value="" required placeholder="{{__('Password')}}" aria-describedby="basic-addon1">
                                    <div class="input-group-append">
                                        <button type="button" class="input-group-text" id="basic-addon1" onclick="showPassword('candidate','normal')" aria-label="{{__('Show password')}}"><i class="fa fa-eye-slash"></i></button>
                                    </div>
                                </div>
                                @if ($errors->has('password'))
                                    <div class="help-block mb-3">
                                        <strong style="color:red;font-weight:600;">{{ $errors->first('password') }}</strong>
                                    </div>
                                @endif

                                <div class="formrow{{ $errors->has('password_confirmation') ? ' has-error' : '' }} input-group mb-3">
                                    <label for="" class="w-100">{{__('Password Confirmation')}} <b class="text-danger">*</b></label>
                                      <input type="password" class="form-control" id="candidatepassword_confirmation" name="password_confirmation" required placeholder="{{__('Password Confirmation')}}" aria-describedby="basic-addon4">
                                      <div class="input-group-append">
                                        <button type="button" class="input-group-text" id="basic-addon4" onclick="showPassword('candidate','confirm')" aria-label="{{__('Show password')}}"><i class="fa fa-eye-slash"></i></button>
                                      </div>
                                </div>
                                @if ($errors->has('password_confirmation'))
                                    <div class="help-block mb-3">
                                        <strong style="color:red;font-weight:600;">{{ $errors->first('password_confirmation') }}</strong>
                                    </div>
                                @endif
                                    

                                    <div class="formrow{{ $errors->has('is_subscribed') ? ' has-error' : '' }}">

                                        <?php

                                        $is_checked = '';

                                        if (old('is_subscribed', 1)) {

                                            $is_checked = 'checked="checked"';

                                        }

                                        ?>

                                    

                                    <label class="checkrow"><input type="checkbox" value="1" name="is_subscribed" {{$is_checked}} /> {{__('Subscribe to news letter')}}</label>
                                    
                                    @if ($errors->has('is_subscribed')) <span class="help-block"> <strong>{{ $errors->first('is_subscribed') }}</strong> </span> @endif </div>

                                <div class="formrow{{ $errors->has('terms_of_use') ? ' has-error' : '' }}">
                                    <label class="checkrow"><input type="checkbox" required value="1" name="terms_of_use" /> <a href="{{route('terms_conditions')}}" target="_blank" rel="noopener">{{__('I accept Terms of Use')}}</a></label>
                                </div>
                                @if ($errors->has('terms_of_use'))
                                    <div class="help-block mb-3">
                                        <strong style="color:red;font-weight:600;">{{ $errors->first('terms_of_use') }}</strong>
                                    </div>
                                @endif
                                <div class="row justify-content-center">
                                    <div class="my-3">{!! NoCaptcha::display() !!}</div>
                                @if ($errors->has('g-recaptcha-response'))
                                    <div class="help-block mb-3">
                                        <strong style="color:red;font-weight:600;">{{ $errors->first('g-recaptcha-response') }}</strong>
                                    </div>
                                @endif
                                </div>
                             

                                <input type="submit" class="btn" id="candidate_form" value="{{__('Register')}}">

                            </form>

                        </div>

                        <div id="employer" role="tabpanel" aria-labelledby="employer_btn" class="formpanel{{ $userType == 'employer' ? '' : ' d-none' }}">

                            <form class="form-horizontal employer_form" method="POST" action="{{ route('company.register') }}">

                                {{ csrf_field() }}

                                <input type="hidden" name="candidate_or_employer" value="employer" />

                                <div class="formrow{{ $errors->has('name') ? ' has-error' : '' }}">
                                    <label for="">{{__('Name')}} <b class="text-danger">*</b></label>
                                    <input type="text" name="name" class="form-control" required="required" placeholder="{{__('Name')}}" value="{{old('name')}}">

                                </div>
                                    
                                @if ($errors->has('name'))
                                    <div class="help-block mb-3">
                                        <strong style="color:red;font-weight:600;">{{ $errors->first('name') }}</strong>
                                    </div>
                                @endif

                                <div class="formrow{{ $errors->has('email') ? ' has-error' : '' }}">
                                    <label for="">{{__('Email')}} <b class="text-danger">*</b></label>
                                    <input type="email" name="email" class="form-control" required="required" placeholder="{{__('Email')}}" value="{{old('email')}}">
                                </div>
                                
                                @if ($errors->has('email'))
                                    <div class="help-block mb-3">
                                        <strong style="color:red;font-weight:600;">{{ $errors->first('email') }}</strong>
                                    </div>
                                @endif

                                <div class="formrow{{ $errors->has('password') ? ' has-error' : '' }} input-group mb-3">
                                    <label for="" class="w-100">{{__('Password')}} <b class="text-danger">*</b></label>
                                      <input type="password" class="form-control" id="employerpassword" name="password" value="" required placeholder="{{__('Password')}}" aria-describedby="basic-addon2">
                                      <div class="input-group-append">
                                        <button type="button" class="input-group-text" id="basic-addon2" onclick="showPassword('employer','normal')" aria-label="{{__('Show password')}}"><i class="fa fa-eye-slash"></i></button>
                                      </div>
                                </div>
                                
                                @if ($errors->has('password'))
                                    <div class="help-block mb-3">
                                        <strong style="color:red;font-weight:600;">{{ $errors->first('password') }}</strong>
                                    </div>
                                @endif
                                
                                <div class="formrow{{ $errors->has('password_confirmation') ? ' has-error' : '' }} input-group mb-3">
                                    <label for="" class="w-100">{{__('Password Confirmation')}} <b class="text-danger">*</b></label>
                                      <input type="password" class="form-control" id="employerpassword_confirmation" name="password_confirmation" value="" required placeholder="{{__('Password Confirmation')}}" aria-describedby="basic-addon3">
                                      <div class="input-group-append">
                                        <button type="button" class="input-group-text" id="basic-addon3" onclick="showPassword('employer','confirm')" aria-label="{{__('Show password')}}"><i class="fa fa-eye-slash"></i></button>
                                      </div>
                                </div>
                                
                                @if ($errors->has('password_confirmation'))
                                    <div class="help-block mb-3">
                                        <strong style="color:red;font-weight:600;">{{ $errors->first('password_confirmation') }}</strong>
                                    </div>
                                @endif

                                    <div class="formrow{{ $errors->has('is_subscribed') ? ' has-error' : '' }}">

                                        <?php

                                        $is_checked = '';

                                        if (old('is_subscribed', 1)) {

                                            $is_checked = 'checked="checked"';

                                        }

                                        ?>

                                    

                                    <label class="checkrow"><input type="checkbox" value="1" name="is_subscribed" {{$is_checked}} /> {{__('Subscribe to news letter')}}</label>

                                    @if ($errors->has('is_subscribed')) <span class="help-block"> <strong>{{ $errors->first('is_subscribed') }}</strong> </span> @endif </div>

                                <div class="formrow{{ $errors->has('terms_of_use') ? ' has-error' : '' }}">
                                    <label class="checkrow"><input type="checkbox" required value="1" name="terms_of_use" /> <a href="{{route('recruiter-terms')}}" target="_blank" rel="noopener">{{__('I accept Terms of Use')}}</a></label>
                                </div>
                                
                                @if ($errors->has('terms_of_use'))
                                    <div class="help-block mb-3">
                                        <strong style="color:red;font-weight:600;">{{ $errors->first('terms_of_use') }}</strong>
                                    </div>
                                @endif
                                
                                <div class="row justify-content-center">
                                    <div id="recaptcha-container1" class="my-3"></div>
                                </div>
                            

                                <input type="submit" id="employer_form" class="btn" value="{{__('Register')}}">

                            </form>

                        </div>

                    </div>

                    <!-- sign up form -->

                    <div class="newuser"><i class="fa fa-user" aria-hidden="true"></i> {{__('Have Account')}}? <a href="{{route('login', ['usertype' => $userType])}}" data-usertype-link>{{__('Sign in')}}</a></div>

                    <!-- sign up form end--> 



                </div>

            </div>

        

    </div>

</div>

@push('scripts')
    <script src="https://www.gstatic.com/firebasejs/6.0.2/firebase.js"></script>
    <script>
        function recaptchaCallback(type) {
            if(type == 'emp')
            {
                $('#employer_form').removeAttr('disabled');
            }else{
                $('#candidate_form').removeAttr('disabled');
            }
        };
        
        function resetRecaptcha(type)
        {
            recaptchaVerifier.reset();
            if(type == 'emp')
            {
                $('#employer_form').attr('disabled',true);
            }else{
                $('#candidate_form').attr('disabled',true);
            }
        }
        
        function render(type) {
            if(type == 'emp')
            {
                window.recaptchaVerifier = new firebase.auth.RecaptchaVerifier('recaptcha-container1', {
                  'size': 'normal',
                  'callback': function(response) {
                    recaptchaCallback(type);
                  },
                  'expired-callback': function() {
                    resetRecaptcha(type);
                  }
                });
            }else{
                window.recaptchaVerifier = new firebase.auth.RecaptchaVerifier('recaptcha-container', {
                  'size': 'normal',
                  'callback': function(response) {
                    recaptchaCallback(type);
                  },
                  'expired-callback': function() {
                    resetRecaptcha(type);
                  }
                });
            }
            recaptchaVerifier.render();
        }
        const firebaseConfig = {
            apiKey: "AIzaSyDxAkrf3so0wyN4M-aQKNR7b_UdVu7fxEk",
            authDomain: "reveri-jobs.firebaseapp.com",
            projectId: "reveri-jobs",
            storageBucket: "reveri-jobs.appspot.com",
            messagingSenderId: "662173118444",
            appId: "1:662173118444:web:ea6e9f97374e673c7c9ac9",
            measurementId: "G-6T98T17FVJ"
        };
        firebase.initializeApp(firebaseConfig);
        function showPassword(type,confirm)
        {
            if(confirm == 'normal')
            {
                var x = document.getElementById(type + 'password');
                if (x.type === "password") {
                   x.type = "text";
                   if(type == 'candidate')
                   {
                       $('#basic-addon1').html('<i class="fa fa-eye"></i>');
                   }else{
                       $('#basic-addon2').html('<i class="fa fa-eye"></i>');
                   }
                } else {
                   x.type = "password";
                   if(type == 'candidate')
                   {
                       $('#basic-addon1').html('<i class="fa fa-eye-slash"></i>');
                   }else{
                       $('#basic-addon2').html('<i class="fa fa-eye-slash"></i>');
                   }
                }   
            }else{
                var x = document.getElementById(type + 'password_confirmation');
                if (x.type === "password") {
                   x.type = "text";
                   if(type == 'candidate')
                   {
                       $('#basic-addon4').html('<i class="fa fa-eye"></i>');
                   }else{
                       $('#basic-addon3').html('<i class="fa fa-eye"></i>');
                   }
                } else {
                   x.type = "password";
                   if(type == 'candidate')
                   {
                       $('#basic-addon4').html('<i class="fa fa-eye-slash"></i>');
                   }else{
                       $('#basic-addon3').html('<i class="fa fa-eye-slash"></i>');
                   }
                }
            }
        }
        
        // Bound before DOM ready so the initial tab (fired by the partial) is caught too.
        var employerCaptchaRendered = false;
        $(document).on('usertype:change', function (e, type) {
            if (type === 'candidate') {
                window.gtag && gtag('event', 'view_candidate_signup');
            } else if (!employerCaptchaRendered) {
                employerCaptchaRendered = true;
                render('emp');
            }
        });
    </script>
@endpush
@include('includes.footer')

@endsection 