@php
    $heroSliders = \App\Models\HeroSlider::active()->ordered()->get();
@endphp

<!--start carousel-->
<section class="slider-section" style="display: block !important; visibility: visible !important;">
  <style>
    /* Remove circular backgrounds from hero carousel arrows */
    #heroCarousel .carousel-control-prev,
    #heroCarousel .carousel-control-next {
      background: transparent !important;
      border: none !important;
      border-radius: 0 !important;
      box-shadow: none !important;
      width: auto;
      opacity: 1;
    }
    #heroCarousel .carousel-control-prev-icon,
    #heroCarousel .carousel-control-next-icon {
      filter: none; /* keep default SVG color */
      width: 2rem;
      height: 2rem;
      background-size: 100% 100%;
      background-color: transparent !important;
      border-radius: 0 !important;
    }
    #heroCarousel .carousel-control-prev:hover .carousel-control-prev-icon,
    #heroCarousel .carousel-control-next:hover .carousel-control-next-icon {
      transform: scale(1.1);
    }
    /* Increase clickable area without showing a circle */
    #heroCarousel .carousel-control-prev,
    #heroCarousel .carousel-control-next { padding: 0 0.75rem; }

    /* Kill any theme circles on pseudo-elements */
    #heroCarousel .carousel-control-prev::before,
    #heroCarousel .carousel-control-next::before,
    #heroCarousel .carousel-control-prev::after,
    #heroCarousel .carousel-control-next::after { content: none !important; }

    /* Force arrow SVGs without circular backgrounds */
    #heroCarousel .carousel-control-prev-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23fff'%3e%3cpath d='M11.354 1.646a.5.5 0 010 .708L6.707 7l4.647 4.646a.5.5 0 01-.708.708l-5-5a.5.5 0 010-.708l5-5a.5.5 0 01.708 0z'/%3e%3c/svg%3e") !important;
    }
    #heroCarousel .carousel-control-next-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23fff'%3e%3cpath d='M4.646 1.646a.5.5 0 000 .708L9.293 7l-4.647 4.646a.5.5 0 10.708.708l5-5a.5.5 0 000-.708l-5-5a.5.5 0 00-.708 0z'/%3e%3c/svg%3e") !important;
    }

    /* Curved hero CTA buttons and spacing */
    .hero-buttons { display: inline-flex; align-items: center; gap: .75rem; }
    .hero-buttons .btn { border-radius: 9999px; }
    @media (max-width: 576px) {
      .hero-buttons { 
        width: 100%; 
        display: flex; 
        flex-direction: column !important; 
        align-items: center !important; 
        gap: .8rem; 
      }
      .hero-buttons .btn { 
        width: 200px !important; 
        max-width: 200px !important; 
        padding: .45rem 1rem !important; 
        border-radius: 9999px !important; 
        font-size: 0.9rem !important;
        margin: 0 auto !important;
      }
      .hero-buttons .btn i { margin-right: .4rem !important; }
    }
  </style>
  <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000" style="display: block !important;">
    @if($heroSliders->count() > 1)
    <div class="carousel-indicators">
      @foreach($heroSliders as $index => $slider)
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $index }}" 
                class="{{ $index === 0 ? 'active' : '' }}" {{ $index === 0 ? 'aria-current="true"' : '' }}></button>
      @endforeach
    </div>
    @endif
    <div class="carousel-inner">
      @forelse($heroSliders as $index => $slider)
      <div class="carousel-item {{ $index === 0 ? 'active' : '' }}" style="display: block !important; min-height: 400px; background-color: {{ $slider->background_color }} !important;">
        <div class="container" style="display: block !important;">
          <div class="row d-flex align-items-center" style="min-height: 400px; display: flex !important;">
            <div class="col-12 col-lg-6 d-flex justify-content-center" style="display: block !important; padding: 20px;">
              <div class="hero-content text-center text-lg-start" style="display: block !important; width: 100%;">
                @if($slider->subtitle)
                  <h3 class="h3 fw-light {{ $slider->text_color }} fw-bold mb-2">{{ $slider->subtitle }}</h3>
                @endif
                <h1 class="h1 {{ $slider->text_color }} fw-bold mb-3">{{ $slider->title }}</h1>
                @if($slider->description)
                  <p class="{{ $slider->text_color }} fw-bold mb-4"><i>{{ $slider->description }}</i></p>
                @endif
                @php
                    // Ensure features is an array
                    $features = is_array($slider->features) ? $slider->features : (is_string($slider->features) ? json_decode($slider->features, true) : []);
                @endphp
                @if(!empty($features) && is_array($features) && count($features) > 0)
                  <div class="hero-features mb-4">
                    @foreach($features as $feature)
                      @if(!empty($feature))
                        <div class="d-flex align-items-center {{ $slider->text_color }} mb-2">
                          <i class="bi bi-check-circle-fill me-2 text-success"></i>
                          <span>{{ $feature }}</span>
                        </div>
                      @endif
                    @endforeach
                  </div>
                @endif
                @if($slider->price)
                  <div class="hero-pricing mb-4">
                    <span class="h3 {{ $slider->text_color }} fw-bold">{{ $slider->price }}</span>
                    @if($slider->price_description)
                      <span class="{{ $slider->text_color === 'text-white' ? 'text-white-50' : 'text-muted' }} ms-2">{{ $slider->price_description }}</span>
                    @endif
                  </div>
                @endif
                <div class="hero-buttons">
                  <a class="btn btn-dark btn-ecomm me-3 px-4 py-2" href="{{ $slider->button_link }}">
                    <i class="bi bi-eye me-2"></i>{{ $slider->button_text }}
                  </a>
                  <a class="btn {{ $slider->text_color === 'text-white' ? 'btn-outline-light' : 'btn-outline-dark' }} btn-ecomm px-4 py-2" href="{{ route('contact') }}">
                    <i class="bi bi-telephone me-2"></i>Contact
                  </a>
                </div>
              </div>
            </div>
            <div class="col-12 col-lg-6 text-center" style="display: block !important; padding: 20px;">
              <img src="{{ $slider->image_url }}" class="img-fluid hero-image" alt="{{ $slider->title }}" style="max-height: 300px; width: auto; display: block; margin: 0 auto;">
            </div>
          </div>
        </div>
      </div>
      @empty
      <!-- Default slide if no sliders exist -->
      <div class="carousel-item active bg-primary" style="display: block !important; min-height: 400px;">
        <div class="container" style="display: block !important;">
          <div class="row d-flex align-items-center" style="min-height: 400px; display: flex !important;">
            <div class="col-12 col-lg-6 d-flex justify-content-center" style="display: block !important; padding: 20px;">
              <div class="hero-content text-center text-lg-start" style="display: block !important; width: 100%;">
                <h3 class="h3 fw-light text-white fw-bold mb-2">Welcome to</h3>
                <h1 class="h1 text-white fw-bold mb-3">EMINENT AUTO</h1>
                <p class="text-white fw-bold mb-4"><i>Your Trusted Car Dealership</i></p>
                <div class="hero-buttons">
                  <a class="btn btn-dark btn-ecomm me-3 px-4 py-2" href="{{ route('vehicles.index') }}">
                    <i class="bi bi-eye me-2"></i>View Cars
                  </a>
                  <a class="btn btn-outline-light btn-ecomm px-4 py-2" href="{{ route('contact') }}">
                    <i class="bi bi-telephone me-2"></i>Contact
                  </a>
                </div>
              </div>
            </div>
            <div class="col-12 col-lg-6 text-center" style="display: block !important; padding: 20px;">
              <img src="{{ asset('assets/images/sliders/01.png') }}" class="img-fluid hero-image" alt="Eminent Auto" style="max-height: 300px; width: auto; display: block; margin: 0 auto;">
            </div>
          </div>
        </div>
      </div>
      @endforelse

    </div>

    <!-- Carousel Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</section>
<!--end carousel-->