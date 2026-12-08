{{-- reCAPTCHA v3. Include once per page. Every form with data-recaptcha-action and a hidden g-recaptcha-response
     input gets a token for that action on submit, then submits natively (server: App\Rules\RecaptchaV3). --}}
@push('scripts')
    <script src="https://www.google.com/recaptcha/api.js?render={{ urlencode(config('captcha.sitekey')) }}"></script>
    <script>
        $(document).on('submit', 'form[data-recaptcha-action]', function (e) {
            e.preventDefault();
            var form = this, $btn = $(form).find('[type=submit]');
            if (!form.reportValidity()) return;
            $btn.prop('disabled', true);
            if (typeof grecaptcha === 'undefined') {
                $btn.prop('disabled', false);
                $(form).find('.recaptcha-error').remove();
                $btn.before('<div class="help-block mb-3 recaptcha-error"><strong style="color:red;font-weight:600;">{{ __('Security check failed. Please refresh the page and try again.') }}</strong></div>');
                return;
            }
            grecaptcha.ready(function () {
                grecaptcha.execute(@json(config('captcha.sitekey')), {action: form.getAttribute('data-recaptcha-action')}).then(function (token) {
                    form.elements['g-recaptcha-response'].value = token;
                    form.submit();
                });
            });
        });
    </script>
@endpush
