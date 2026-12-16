@extends('layouts.app')

@section('title', 'ATELIER LUMIÈRE Home')

@section('content')
    @include('partials.home.hero')
    @include('partials.home.selected-work')
    @include('partials.cta')
@endsection