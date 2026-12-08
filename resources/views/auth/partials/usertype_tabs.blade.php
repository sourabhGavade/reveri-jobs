{{-- Candidate/Employer switch shared by login and register. Needs $userType ('candidate'|'employer') and panels #candidate / #employer. --}}
<div class="usertype-tabs" role="tablist" aria-label="{{__('Account type')}}">
    @foreach(['candidate' => __('Candidate'), 'employer' => __('Employer')] as $type => $label)
        <a href="?usertype={{$type}}" id="{{$type}}_btn" role="tab" data-usertype="{{$type}}" aria-controls="{{$type}}"
           class="usertype-tab{{ $userType == $type ? ' active' : '' }}" aria-selected="{{ $userType == $type ? 'true' : 'false' }}">{{$label}}</a>
    @endforeach
</div>

@push('scripts')
<script>
    $(function () {
        // Pages hook into the switch with $(document).on('usertype:change', fn(e, type)); bind it before DOM ready.
        function showUserType(type) {
            $('.usertype-tab').each(function () {
                var on = $(this).data('usertype') === type;
                $(this).toggleClass('active', on).attr('aria-selected', on);
            });
            $('#candidate, #employer').addClass('d-none').filter('#' + type).removeClass('d-none');
            $('[data-usertype-link]').attr('href', function () { return this.href.split('?')[0] + '?usertype=' + type; });
            $(document).trigger('usertype:change', type);
        }
        $('.usertype-tab').on('click', function (e) {
            e.preventDefault();
            var type = $(this).data('usertype');
            history.replaceState(null, '', '?usertype=' + type);
            showUserType(type);
        });
        showUserType(@json($userType));
    });
</script>
@endpush
