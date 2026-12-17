@php
    $template = ($page->temp && $page->temp !== 'about' && view()->exists('layouts.frontend.' . $page->temp))
        ? $page->temp
        : 'default';
@endphp
@extends('layouts.frontend.' . $template)
@section('page-content')
    @if ($template === 'default')
        <div class="ab"@if (empty($page->f_image)) style="grid-template-columns: 1fr;"@endif>
            <div>
                @if (!empty($page->short_des) && !str_contains($page->page_description ?? '', '<h2') && !str_contains($page->page_description ?? '', '<h1'))
                    <h2>{{ $page->short_des }}</h2>
                @endif
                @if ($page->page_description)
                    <div class="page-description js-read-more" data-limit="332">
                        {!! $page->page_description !!}
                    </div>
                @endif
                <a class="btn primary" href="{{ url('/products') }}">Shop our products</a>
            </div>
            @if (!empty($page->f_image))
                <div class="box2" style="text-align:center;background:var(--mint);padding:50px;height:384px;">
                    <img src="{{ getImageUrl($page->f_image, null, null, ['raw' => true]) }}" alt="{{ $page->page_title }}" style="width:100%;height:100%;object-fit:cover;border-radius:14px;display:block">
                </div>
            @endif
        </div>
        <div class="stats">
            <div><b>50+</b>Partner farmers</div>
            <div><b>100%</b>Natural products</div>
            <div><b>10k+</b>Happy customers</div>
            <div><b>64</b>Districts delivered</div>
        </div>
        <div class="c3">
            <div class="ic">
                <h3>Honest sourcing</h3>
                <p>We buy directly from farms and know where every product comes from.</p>
            </div>
            <div class="ic">
                <h3>Nothing added</h3>
                <p>No additives, no preservatives, no shortcuts.</p>
            </div>
            <div class="ic">
                <h3>Fair for farmers</h3>
                <p>Fair prices for growers, so good farming keeps going.</p>
            </div>
        </div>
    @else
        <!-- About section start  -->
        <section class="container py-100 @if ($template != 'history') pb-0 @endif">
            <h2 class="title-two pb-3 border-bottom border-black">{{ $page->page_title }}</h2>
            @if ($page->f_image)
                <div class="pt-3">
                    <img class="img-fluid" src="{{ getImageCacheUrl($page->f_image, 1140, 375) }}" alt="">
                </div>
            @endif
            @if ($page->page_description)
                <div class="text-dark-emphasis pt-3 page-description">
                    {!! $page->page_description !!}
                </div>
            @endif
        </section>
        <!-- About section End  -->
    @endif
    @push('styles')
        <style>
            .page-description img {
                max-width: 100% !important;
                height: auto !important;
            }
        </style>
    @endpush
@push('scripts')
    @if ($template === 'default')
        @include('themes.default.partials.read_more')
    @endif
@endpush
@endsection
