@php
    $app = App\Models\App::find(1);
@endphp

<div class="lonyo-content-shape3">
    <img src="{{ asset('frontend/assets/images/shape/shape2.svg') }}" alt="">
</div>
<section class="lonyo-cta-section bg-heading">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="lonyo-cta-thumb" data-aos="fade-up" data-aos-duration="500">
                    <img class="editable-image"
                         id="appImage"
                         data-url="{{ route('app.js.edit', $app->id) }}"
                         data-field="image"
                         src="{{ asset($app->image) }}"
                         alt=""
                         style="width: 100%; max-width: 300px; cursor: pointer"
                    >
                    @if(auth()->check())
                        <input type="file" style="display: none" accept="image/*">
                    @endif
                </div>
            </div>
            <div class="col-lg-6">
                <div class="lonyo-default-content lonyo-cta-wrap" data-aos="fade-up" data-aos-duration="700">
                    <h2 data-field="title"
                        class="editable-field"
                        contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                        data-url="{{ route('app.js.edit', $app->id) }}"
                    >
                        {{ $app->title }}
                    </h2>
                    <p data-field="description"
                       class="editable-field"
                       contenteditable="{{ auth()->check() ? 'true' : 'false' }}"
                       data-url="{{ route('app.js.edit', $app->id) }}"
                    >
                        {{ $app->description }}
                    </p>
                    <div class="lonyo-cta-info mt-50" data-aos="fade-up" data-aos-duration="900">
                        <ul>
                            <li>
                                <a href="https://www.apple.com/app-store/">
                                    <img src="{{ asset('frontend/assets/images/v1/app-store.svg') }}" alt="">
                                </a>
                            </li>
                            <li>
                                <a href="https://playstore.com/">
                                    <img src="{{ asset('frontend/assets/images/v1/play-store.svg') }}" alt="">
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
