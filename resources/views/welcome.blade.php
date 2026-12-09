@extends('layouts.app')

@section('title', 'Home')

@section('content')
    @include('partials.hero')
    @include('partials.mobile-preview')
    @if($showSchedule ?? true)
        @include('partials.schedule')
    @endif
    @include('partials.how-it-works')
    @include('partials.features')
    @include('partials.about')
    @include('partials.cta')
@endsection
