{{-- Page title band. Optional $breadcrumbs: [label => url] between Home and the current page. --}}
@isset($page_title)
@php($crumbs = array_merge([__('Home') => route('index')], $breadcrumbs ?? [], [$page_title => url()->current()]))
<div class="pageTitle">
    <div class="container">
        <h1 class="page-heading">{{$page_title}}</h1>
        <nav class="breadCrumb" aria-label="{{__('Breadcrumb')}}">
            <ol>
                @foreach($crumbs as $label => $url)
                    <li>@if($loop->last)<span aria-current="page">{{$label}}</span>@else<a href="{{$url}}">{{$label}}</a>@endif</li>
                @endforeach
            </ol>
        </nav>
    </div>
</div>
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => collect($crumbs)->keys()->map(fn ($label, $i) => [
        '@type' => 'ListItem', 'position' => $i + 1, 'name' => $label, 'item' => array_values($crumbs)[$i],
    ])->all(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endisset
