@extends('layouts.app')

@push('metadetails')
<title>Reveri Jobs - Food Industry Job!!</title>
<meta name="title" content="Reveri Jobs - Food Industry Job!!">
<meta name="description" content="Explore leading jobs in the food sector at Reveri Jobs. Ideal for professionals seeking flexibility.">
@endpush

@section('content')
<!-- Header start -->
@include('includes.header')
<!-- Header end --> 
<main class="home">
<!-- Search start -->
@include('includes.search')
<!-- Search End --> 
<!-- Top Employers start -->
@include('includes.top_employers')
<!-- Top Employers ends --> 
<!-- Popular Searches start -->
@if(count($topFunctionalAreaIds ?? []))
@include('includes.popular_searches')
@endif
<!-- Popular Searches ends --> 
<!-- Featured Jobs start -->
@if(count($featuredJobs))
@include('includes.featured_jobs')
@endif
<!-- Featured Jobs ends -->
<!-- Login box start -->
@include('includes.login_text')
<!-- Login box ends --> 
<!-- How it Works start -->
@include('includes.how_it_works')
<!-- How it Works Ends -->
<!-- Latest Jobs start -->
@if(count($latestJobs))
@include('includes.latest_jobs')
@endif
<!-- Latest Jobs ends --> 
<!-- Testimonials start -->
@if(count($testimonials))
@include('includes.testimonials')
@endif
<!-- Testimonials End -->
<!-- Video start -->
<!-- @include('includes.video') -->
<!-- Video end --> 
<!-- Login box start -->
@include('includes.employer_login_text')
<!-- Login box ends --> 
<!-- Testimonials start -->
{{--@include('includes.home_blogs')--}}
<!-- Testimonials End -->
<!-- Subscribe start -->
@include('includes.subscribe')
<!-- Subscribe End -->
</main>
@include('includes.footer')
@endsection
@push('scripts') 

<script>
    $(document).ready(function ($) {
        $("form").submit(function () {
            $(this).find(":input").filter(function () {
                return !this.value;
            }).attr("disabled", "disabled");
            return true;
        });
        $("form").find(":input").prop("disabled", false);
    });

    // Section entrance: titles, then cards staggered. Skipped without IntersectionObserver or with reduced motion.
    (function () {
        var home = document.querySelector('.home');
        if (!home || !('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var items = home.querySelectorAll('.titleTop, .jobslist > li, .howlist > li, .viewallbtn');
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
        }, { rootMargin: '0px 0px -10% 0px' });
        items.forEach(function (el) {
            var i = Array.prototype.indexOf.call(el.parentNode.children, el);
            el.style.setProperty('--d', (i % 6) * 60 + 'ms');
            el.classList.add('reveal');
            io.observe(el);
        });
        home.classList.add('reveal-ready');
    })();
</script>
@include('includes.country_state_city_js')
@endpush
