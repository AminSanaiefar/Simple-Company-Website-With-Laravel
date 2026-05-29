<div class="lonyo-section-padding position-relative overflow-hidden">
    <div class="container">
        <div class="lonyo-section-title">
            <div class="row">
                <div class="col-xl-8 col-lg-8">
                    <h2 data-field="reviews"
                        contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                        data-url="{{ route('title.js.edit', $title->id) }}"
                        class="editable-field"
                    >
                        {{ $title->reviews }}
                    </h2>
                </div>
                <div class="col-xl-4 col-lg-4 d-flex align-items-center justify-content-end">
                    <div class="lonyo-title-btn">
                        <a class="lonyo-default-btn t-btn" href="contact-us.html">Read Customer Stories</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @php
        $reviews = App\Models\Review::latest()->get();;
    @endphp
    <div class="lonyo-testimonial-slider-init">
        @foreach($reviews as $review)
            <div class="lonyo-t-wrap wrap2 light-bg">
                <div class="lonyo-t-ratting">
                    <img src="{{ asset('frontend/assets/images/shape/star.svg') }}" alt="">
                </div>
                <div class="lonyo-t-text">
                    <p>{{ $review->message }}</p>
                </div>
                <div class="lonyo-t-author">
                    <div class="lonyo-t-author-thumb">
                        <img src="{{ asset($review->image) }}" alt="alter text" style="width: 60px; height: 60px">
                    </div>
                    <div class="lonyo-t-author-data">
                        <p>{{ $review->name }}</p>
                        <span>{{ $review->position }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
