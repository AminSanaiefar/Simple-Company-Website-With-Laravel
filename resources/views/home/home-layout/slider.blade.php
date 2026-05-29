@php
    $slider = \App\Models\Slider::find(1);
@endphp

<div class="lonyo-hero-section light-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 d-flex align-items-center">
                <div class="lonyo-hero-content" data-aos="fade-up" data-aos-duration="700">
                    <h1 data-field="title"
                        contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                        data-url="{{ route('slider.js.edit', $slider->id) }}"
                        class="editable-field hero-title"
                    >
                        {{ $slider->title }}
                    </h1>
                    <p data-field="text"
                       contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                       data-url="{{ route('slider.js.edit', $slider->id) }}"
                       class="editable-field text"
                    >
                        {{ $slider->text }}
                    </p>
                    <div class="mt-50" data-aos="fade-up" data-aos-duration="900">
                        <a href="{{ route($slider->link) }}" class="lonyo-default-btn hero-btn">{{ $slider->link_text }}</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="lonyo-hero-thumb" data-aos="fade-left" data-aos-duration="700">
                    <img src="{{ asset($slider->image) }}" alt="" style="height: 618px; width: 306px">
                    <div class="lonyo-hero-shape">
                        <img src="{{ asset('frontend/assets/images/shape/hero-shape1.svg') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="lonyo-content-shape1">
    <img src="{{ asset('frontend/assets/images/shape/shape1.svg') }}" alt="">
</div>
