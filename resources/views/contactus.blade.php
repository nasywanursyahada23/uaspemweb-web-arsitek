@extends('layouts.app')

@section('title', 'ATELIER LUMIÈRE Contact Us')

@section('content')
<section class="max-w-6xl mx-auto px-6 pt-6 pb-14 space-y-10 scroll-pt-24">
    @include('partials.Contact.header')

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-5">
            @include('partials.Contact.info')
        </div>

        <div class="lg:col-span-7">
            @include('partials.Contact.form')
        </div>
    </div>

    @includeIf('partials.cta')
</section>
@endsection