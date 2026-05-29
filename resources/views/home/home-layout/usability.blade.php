@php
$usability = App\Models\Usability::find(1);
$usabilityItems = App\Models\UsabilityItem::orderBy('created_at', 'desc')->take(3)->get()->reverse();
@endphp
<div class="lonyo-content-shape3">
    <img src="{{ asset('frontend/assets/images/shape/shape2.svg') }}" alt="">
</div>
<div class="lonyo-section-padding bg-heading position-relative sectionn">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="lonyo-video-thumb">
                    <img src="{{ asset($usability->image) }}" alt="">
                    <a class="play-btn video-init" href="{{ $usability->video_link }}">
                        <img src="{{ asset('frontend/assets/images/v1/play-icon.svg') }}" alt="">
                        <div class="waves wave-1"></div>
                        <div class="waves wave-2"></div>
                        <div class="waves wave-3"></div>
                    </a>
                </div>
            </div>
            <div class="col-lg-7 d-flex align-items-center">
                <div class="lonyo-default-content lonyo-video-section pl-50" data-aos="fade-up"
                     data-aos-duration="500">
                    <h2 class="editable-field" data-field="title" contenteditable="{{ auth()->check() ? 'true' : 'false' }}" data-url="{{ route('usability.js.edit', $usability->id) }}">{{ $usability->title }}</h2>
                    <p class="editable-field" data-field="description" contenteditable="{{ auth()->check() ? 'true' : 'false' }}" data-url="{{ route('usability.js.edit', $usability->id) }}">{{ $usability->description }}</p>
                    <div class="mt-50" data-aos="fade-up" data-aos-duration="700">
                        <a class="lonyo-default-btn video-btn" href="{{ route($usability->link) }}">{{ $usability->link_text }}</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach($usabilityItems as $usabilityItem)
                <div class="col-xl-4 col-md-6">
                    <div class="lonyo-process-wrap" data-aos="fade-up" data-aos-duration="500">
                        <div class="lonyo-process-number">
                            <img src="{{ asset('frontend/assets/images/v1/'.$usabilityItem->icon) }}" alt="">
                        </div>
                        <div class="lonyo-process-title">
                            <h4 class="editable-field" data-field="title" contenteditable="{{ auth()->check() ? 'true' : 'false' }}" data-url="{{ route('usability.items.js.edit', $usabilityItem->id) }}">{{ $usabilityItem->title }}</h4>
                        </div>
                        <div class="lonyo-process-data">
                            <p class="editable-field" data-field="description" contenteditable="{{ auth()->check() ? 'true' : 'false' }}" data-url="{{ route('usability.items.js.edit', $usabilityItem->id) }}">{{ $usabilityItem->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="border-bottom" data-aos="fade-up" data-aos-duration="500"></div>
        </div>
    </div>
</div>
<div class="lonyo-content-shape1">
    <img src="{{ asset('frontend/assets/images/shape/shape3.svg') }}" alt="">
</div>
