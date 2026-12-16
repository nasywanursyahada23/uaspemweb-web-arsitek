@extends('layouts.app')

@section('title', 'ATELIER LUMIÈRE Galery')

@section('content')
<section class="max-w-6xl mx-auto px-6 pt-6 pb-14 space-y-8 scroll-pt-24">
    @include('partials.Galery.header')
    @include('partials.Galery.filter')
    @include('partials.Galery.grid')

    @includeIf('partials.cta')
</section>

@include('partials.Galery.detail-modal')
@endsection