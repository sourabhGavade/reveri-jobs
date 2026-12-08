<?php

namespace App\Http\Requests\Front;

use Auth;
use App\Http\Requests\Request;
use App\Rules\CheckDisposableEmail;

class UserFrontRegisterFormRequest extends Request
{

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {

        return [
            'name' => 'required|string|max:150',
            'email' => ['required', 'email', 'max:100', 'unique:users,email', new CheckDisposableEmail()],
            'mobile_num' => ['required', 'regex:/^[6-9]\d{9}$/', 'unique:users,mobile_num'],
            'password' => 'required|confirmed|min:8|max:50',
            'terms_of_use' => 'required',
            'g-recaptcha-response' => 'required|captcha',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => __('Name is required'),
            'email.required' => __('Email is required'),
            'email.email' => __('The email must be a valid email address'),
            'email.unique' => __('This Email has already been taken'),
            'mobile_num.required' => __('Mobile number is required'),
            'mobile_num.regex' => __('Enter a valid 10-digit mobile number'),
            'mobile_num.unique' => __('This mobile number is already registered'),
            'password.required' => __('Password is required'),
            'password.min' => __('The password must be at least 8 characters long'),
            'terms_of_use.required' => __('Please accept terms of use'),
            'g-recaptcha-response.required' => __('Please verify that you are not a robot'),
            'g-recaptcha-response.captcha' => __('Captcha error! try again later or contact site admin'),
        ];
    }

}
