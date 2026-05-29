@extends('home.master_home')
@section('title', 'Our Team')

@section('content')
    <!-- Breadcrumb -->
    <div class="breadcrumb-wrapper light-bg">
        <div class="container">

            <div class="breadcrumb-content">
                <h1 class="breadcrumb-title pb-0">Our Team</h1>
                <div class="breadcrumb-menu-wrapper">
                    <div class="breadcrumb-menu-wrap">
                        <div class="breadcrumb-menu">
                            <ul>
                                <li><a href="index.html">Home</a></li>
                                <li><img src="{{asset('frontend/assets/images/blog/right-arrow.svg')}}" alt="right-arrow"></li>
                                <li aria-current="page">Our Team</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Team -->
    <section class="lonyo-section-padding9">
            <div class="container">
                <div class="lonyo-section-title max-w616">
                    <h2>Meet our brilliant team members</h2>
                </div>
                <div class="row">
                    @include('home.team.team_members')
                </div>
                <div class="mt-50 team-btn" data-aos="fade-up" data-aos-duration="700">
                    <a href="contact-us.html" class="lonyo-default-btn team-btn2">Would you joint of our group?</a>
                </div>
            </div>
    </section>
    <!-- End Team -->

    <!-- App -->
    @include('home.home-layout.apps')
    <!-- End App -->
@endsection
