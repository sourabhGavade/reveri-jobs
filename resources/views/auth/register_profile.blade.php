@extends('layouts.app')
@push('metadetails')
    <meta name="robots" content="noindex, nofollow">
@endpush
@section('content')
@include('includes.header')
@include('includes.inner_page_title', ['page_title' => __('Please fill form')])
<div class="listpgWraper">
    <div class="container">
        @include('flash::message')
        <div class="useraccountwrap">
            <div class="userccount">
                <p class="mb-4">{{ __('Tell us about your career. An admin reviews every new candidate before the account goes live.') }}</p>
                {!! Form::open(['route' => 'register.profile', 'files' => true]) !!}
                @php
                    // Same order as the client's sketch. Multi-selects post arrays ([]); the rest a single id.
                    $fields = [
                        'degree_level_id' => [__('Qualification'), $degreeLevels, false],
                        'industry' => [__('Industry type'), $industries, true],
                        'functional_area' => [__('Functional areas'), $functionalAreas, true],
                        'job_experience_id' => [__('Years of experience'), $jobExperiences, false],
                        'skills' => [__('Skills'), $jobSkills, true],
                    ];
                @endphp
                @foreach ($fields as $field => [$label, $options, $multiple])
                    <div class="formrow{{ $errors->has($field) || $errors->has($field . '.*') ? ' has-error' : '' }}">
                        <label for="{{ $field }}">{{ $label }} <b class="text-danger">*</b></label>
                        @if ($multiple)
                            {!! Form::select($field . '[]', $options, null, ['class' => 'form-control js-multi', 'id' => $field, 'multiple', 'required']) !!}
                        @else
                            {!! Form::select($field, ['' => __('Select')] + $options, null, ['class' => 'form-control', 'id' => $field, 'required']) !!}
                        @endif
                        @error($field)<span class="help-block"><strong>{{ $message }}</strong></span>@enderror
                    </div>
                @endforeach

                <div class="formrow{{ $errors->has('expected_salary') ? ' has-error' : '' }}">
                    <label for="expected_salary">{{ __('Expected salary (INR per year)') }} <b class="text-danger">*</b></label>
                    {!! Form::number('expected_salary', null, ['class' => 'form-control', 'id' => 'expected_salary', 'min' => 0, 'step' => 1000, 'required']) !!}
                    @error('expected_salary')<span class="help-block"><strong>{{ $message }}</strong></span>@enderror
                </div>

                <div class="formrow{{ $errors->has('cv_file') ? ' has-error' : '' }}">
                    <label for="cv_file">{{ __('Upload CV') }} <b class="text-danger">*</b></label>
                    <input type="file" name="cv_file" id="cv_file" class="form-control" accept=".pdf,.doc,.docx" required>
                    <small class="text-muted">{{ __('PDF, DOC or DOCX, up to 5 MB') }}</small>
                    @error('cv_file')<span class="help-block"><strong>{{ $message }}</strong></span>@enderror
                </div>

                <input type="submit" class="btn" value="{{ __('Confirm registration') }}">
                {!! Form::close() !!}
            </div>
        </div>
    </div>
</div>
@include('includes.footer')
@endsection
@push('scripts')
<script>$('.js-multi').select2({placeholder: '{{ __('Select one or more') }}', width: '100%'});</script>
@endpush
