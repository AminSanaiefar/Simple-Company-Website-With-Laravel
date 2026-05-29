@foreach($teamMembers as $teamMember)
    <div class="col-lg-3 col-md-6">
        <div class="lonyo-team-wrap" data-aos="fade-up" data-aos-duration="500">
            <div class="lonyo-team-thumb">
                <a href="single-team.html"><img src="{{ $teamMember->image }}" alt=""></a>
            </div>
            <div class="lonyo-team-content2">
                <a href="single-team.html">
                    <h6>{{ $teamMember->name }}</h6>
                </a>
                <p>{{ $teamMember->position }}</p>
            </div>
        </div>
    </div>
@endforeach
