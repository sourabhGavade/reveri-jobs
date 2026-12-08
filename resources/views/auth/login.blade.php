@extends('layouts.app')
@section('content')
<!-- Header start -->
@include('includes.header')
<!-- Header end --> 
<!-- Inner Page Title start -->
@include('includes.inner_page_title', ['page_title'=>__('Login')])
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
                            <div class="socialLogin">
                                <h5>{{__('Login with Social')}}</h5>
                                <a href="{{ url('login/jobseeker/facebook')}}" class="fb"><i class="fa fa-facebook" aria-hidden="true"></i></a><a href="{{ url('login/jobseeker/twitter')}}" class="tw"><i class="fa fa-twitter" aria-hidden="true"></i></a> 
                            </div>
                            <form class="form-horizontal" method="POST" action="{{ route('login') }}">
                                {{ csrf_field() }}
                                <input type="hidden" name="candidate_or_employer" value="candidate" />
                                <div class="formpanel">
                                    <div class="formrow{{ $errors->has('email') ? ' has-error' : '' }}">
                                        <input type="email" class="form-control" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="{{__('Email Address')}}">
                                        @if ($errors->has('email'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="formrow{{ $errors->has('password') ? ' has-error' : '' }} input-group mb-3">
                                      <input type="password" class="form-control" id="candidatepassword" name="password" value="" required placeholder="{{__('Password')}}" aria-describedby="basic-addon1">
                                      <div class="input-group-append">
                                        <span class="input-group-text" id="basic-addon1" onclick="showPassword('candidate')" style="cursor:pointer;"><i class="fa fa-eye-slash"></i></span>
                                      </div>
                                      @if ($errors->has('password'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </span>
                                    @endif
                                    </div>            
                                    <input type="submit" class="btn" value="{{__('Login')}}">
                                </div>
                                <!-- login form  end--> 
                            </form>
                            <!-- sign up form -->
                            <div class="newuser"><i class="fa fa-user" aria-hidden="true"></i> {{__('Forgot Your Password')}}? <a href="{{ route('password.request') }}">{{__('Click here')}}</a></div>
                            <!-- sign up form end-->
                        </div>
                        <div id="employer" role="tabpanel" aria-labelledby="employer_btn" class="formpanel{{ $userType == 'employer' ? '' : ' d-none' }}">
                            <div class="socialLogin">
                                        <h5>{{__('Login with Social')}}</h5>
                                        <a href="{{ url('login/employer/facebook')}}" class="fb"><i class="fa fa-facebook" aria-hidden="true"></i></a> <a href="{{ url('login/employer/twitter')}}" class="tw"><i class="fa fa-twitter" aria-hidden="true"></i></a> </div>
                            <form class="form-horizontal" method="POST" action="{{ route('company.login') }}">
                                {{ csrf_field() }}
                                <input type="hidden" name="candidate_or_employer" value="employer" />
                                <div class="formpanel">
                                    <div class="formrow{{ $errors->has('email') ? ' has-error' : '' }}">
                                        <input type="email" class="form-control" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="{{__('Email Address')}}">
                                        @if ($errors->has('email'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('email') }}</strong>
                                        </span>
                                        @endif
                                    </div>
                                    <div class="formrow{{ $errors->has('password') ? ' has-error' : '' }} input-group mb-3">
                                      <input type="password" class="form-control" id="employerpassword" name="password" value="" required placeholder="{{__('Password')}}" aria-describedby="basic-addon2">
                                      <div class="input-group-append">
                                        <span class="input-group-text" id="basic-addon2" onclick="showPassword('employer')" style="cursor:pointer;"><i class="fa fa-eye-slash"></i></span>
                                      </div>
                                      @if ($errors->has('password'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('password') }}</strong>
                                        </span>
                                    @endif
                                    </div>
                                    <input type="submit" class="btn" value="{{__('Login')}}">
                                </div>
                                <!-- login form  end--> 
                            </form>
                            <!-- sign up form -->
                            <div class="newuser"><i class="fa fa-user" aria-hidden="true"></i> {{__('Forgot Your Password')}}? <a href="{{ route('company.password.request') }}">{{__('Click here')}}</a></div>
                            <!-- sign up form end-->
                        </div>                            
                        <div class="newuser"><i class="fa fa-user" aria-hidden="true"></i> {{__('New User')}}? <a href="{{route('register', ['usertype' => $userType])}}" data-usertype-link>{{__('Register Here')}}</a></div>

                    </div>
                    <!-- login form -->

                     

                </div>
            </div>
        
    </div>
</div>
@push('scripts')
    <script>
        function showPassword(type)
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
        }
        
    </script>
@endpush
@include('includes.footer')
@endsection
