{{-- Adds the GA4 property from GA_MEASUREMENT_ID to the existing gtag.js tag in layouts/app (loaded once). --}}
<script>
    @if ($gaId = config('services.google_analytics.id'))
    gtag('config', @json($gaId));
    @endif
    @foreach ((array) session('ga_events') as [$event, $params])
    gtag('event', @json($event), @json((object) $params));
    @endforeach
</script>
