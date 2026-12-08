@extends('layouts.app')
@push('metadetails')
    <meta name="robots" content="noindex, nofollow">
@endpush
@section('content')
@include('includes.header')
@include('includes.inner_page_title', ['page_title' => __('Registration received')])
<div class="listpgWraper">
    <div class="container">
        <div class="useraccountwrap">
            <div class="userccount text-center">
                <h2 class="h4">{{ __('Thank you, :name. Your registration is complete.', ['name' => auth()->user()->first_name]) }}</h2>
                <p>{{ __('Our team reviews every new candidate. We will email you at :email once your account is approved, and then you can apply for jobs.', ['email' => auth()->user()->email]) }}</p>
                <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="btn">{{ __('Logout') }}</button></form>
            </div>
        </div>
    </div>
</div>
@include('includes.footer')
@endsection
