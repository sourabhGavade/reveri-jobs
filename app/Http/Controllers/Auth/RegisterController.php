<?php

namespace App\Http\Controllers\Auth;

use App\User;
use App\Http\Requests;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Jrean\UserVerification\Traits\VerifiesUsers;
use App\Http\Requests\Front\UserFrontRegisterFormRequest;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    /*
      |--------------------------------------------------------------------------
      | Register Controller
      |--------------------------------------------------------------------------
      |
      | This controller handles the registration of new users as well as their
      | validation and creation. By default this controller uses a trait to
      | provide this functionality without requiring any additional code.
      |
     */

use RegistersUsers;
    use VerifiesUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest', ['except' => ['getVerification', 'getVerificationError']]);
    }

    public function register(UserFrontRegisterFormRequest $request)
    {
        $name = trim(preg_replace('/\s+/', ' ', $request->input('name')));
        [$firstName, $lastName] = array_pad(explode(' ', $name, 2), 2, null);

        $user = new User();
        $user->first_name = $firstName;
        $user->last_name = $lastName;
        $user->name = $name;
        $user->email = $request->input('email');
        $user->mobile_num = $request->input('mobile_num');
        $user->password = bcrypt($request->input('password'));
        $user->is_active = 0; // stays inactive until an admin approves the candidate
        $user->verified = 1;
        $user->save();
        event(new Registered($user));
        $this->guard()->login($user);
        return redirect()->route('register.profile')->with('ga_events', [['sign_up', ['method' => 'email']]]);
    }

}
