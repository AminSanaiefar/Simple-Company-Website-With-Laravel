@extends('home.master_home')
@section('title', 'home')

@section('content')
    @php
        $title = App\Models\Title::find(1);
    @endphp

    <!-- Slider -->
    @include('home.home-layout.slider')
    <!-- End Slider -->

    <!-- Features -->
    @include('home.home-layout.features')
    <!-- End Features -->

    <!-- Clarifies -->
    @include('home.home-layout.clarifies')
    <!-- End Clarifies -->

    <!-- Get All -->
    @include('home.home-layout.get_all')
    <!-- End Get All -->

    <!-- Get Usability -->
    @include('home.home-layout.usability')
    <!-- End Usability -->

    <!-- Get Reviews -->
    @include('home.home-layout.reviews')
    <!-- End Reviews -->

    <!-- Get Q&A -->
    @include('home.home-layout.qa')
    <!-- End Q&A -->

    <!-- Get Apps -->
    @include('home.home-layout.apps')
    <!-- End Apps -->
@endsection
