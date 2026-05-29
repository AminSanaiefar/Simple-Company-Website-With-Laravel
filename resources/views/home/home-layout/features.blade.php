<div class="lonyo-section-padding2 position-relative">
    <div class="container">
        <div class="lonyo-section-title center">
            <h2 data-field="features"
                contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                data-url="{{ route('title.js.edit', $title->id) }}"
                class="editable-field"
            >
                {{ $title->features }}
            </h2>
        </div>
        <div class="row">
            @php
                $features = App\Models\Features::latest()->limit(6)->get();
            @endphp
            @foreach($features as $feature)
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="lonyo-service-wrap light-bg" data-aos="fade-up" data-aos-duration="500">
                        <div class="lonyo-service-title">
                            <h4>{{ $feature->title }}</h4>
                            <img src="{{ asset('frontend/assets/images/v1/' . $feature->icon) }}" alt="">
                        </div>
                        <div class="lonyo-service-data">
                            <p>{{ $feature->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="lonyo-feature-shape"></div>
</div>
