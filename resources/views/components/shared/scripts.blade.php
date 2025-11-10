<!-- Enhanced Hero CSS -->
<link href="{{ asset('assets/css/hero-enhancements.css') }}" rel="stylesheet">

<!-- JavaScript files -->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/pace.min.js"></script>
<script src="assets/js/loader.js"></script>
<script src="assets/js/main.js"></script>
<script src="assets/js/shop-grid.js"></script>
<script src="assets/js/index.js"></script>
<script src="assets/js/quick-view.js"></script>
<!-- Plugins -->
<script src="assets/plugins/slick/slick.min.js"></script>
<script src="assets/plugins/perfect-scrollbar/perfect-scrollbar.js"></script>

<!-- Enhanced Hero Carousel Initialization -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap carousel with enhanced features
    const carousel = document.getElementById('carouselExampleCaptions');
    if (carousel) {
        // Initialize carousel with smooth transitions
        new bootstrap.Carousel(carousel, {
            interval: 5000,
            pause: 'hover',
            touch: true,
            wrap: true
        });

        // Add smooth transitions between slides
        carousel.addEventListener('slide.bs.carousel', function (e) {
            const activeItem = e.target.querySelector('.carousel-item.active');
            const nextItem = e.relatedTarget;
            
            // Add fade effect
            activeItem.style.opacity = '0.8';
            setTimeout(() => {
                activeItem.style.opacity = '1';
            }, 300);
        });

        // Add hover effects to carousel items
        const carouselItems = carousel.querySelectorAll('.carousel-item');
        carouselItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.02)';
                this.style.transition = 'transform 0.3s ease';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });
    }
});
</script>

<!-- Smooth Loading Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mark page content as loaded
    const pageContent = document.querySelector('.page-content');
    if (pageContent) {
        pageContent.classList.add('loaded');
    }
    // Do not auto-scroll anywhere
    // Immediately initialize hot deals slider to prevent layout shift
    const hotDealsContent = document.getElementById('hotDealsContent');
    if (hotDealsContent) {
        // Initialize Slick slider immediately
        $(hotDealsContent).slick({
            slidesToShow: 4,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000,
            dots: true,
            arrows: true,
            prevArrow: '<button type="button" class="slick-prev" aria-label="Previous"><i class="bi bi-chevron-left"></i></button>',
            nextArrow: '<button type="button" class="slick-next" aria-label="Next"><i class="bi bi-chevron-right"></i></button>',
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 3
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1
                    }
                }
            ]
        });
        
        // Show content immediately after slider is initialized
        setTimeout(function() {
            hotDealsContent.style.opacity = '1';
            hotDealsContent.style.visibility = 'visible';
        }, 50);
    }
    
    // Smooth loading for all sections
    const sections = document.querySelectorAll('section');
    sections.forEach(function(section, index) {
        setTimeout(function() {
            section.classList.add('loaded');
        }, index * 100);
    });
});

// Prevent layout shift during image loading
window.addEventListener('load', function() {
    const images = document.querySelectorAll('img');
    images.forEach(function(img) {
        if (img.complete) {
            img.classList.add('loaded');
        } else {
            img.addEventListener('load', function() {
                this.classList.add('loaded');
            });
        }
    });
});
</script>

<!-- Category Slider Arrows (if slider initialized via JS elsewhere, override defaults) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const categorySlider = document.querySelector('.cartegory-box');
    if (categorySlider && typeof $ !== 'undefined' && typeof $(categorySlider).slick === 'function') {
        try {
            // If already initialized, set arrows via slickSetOption; else initialize with arrows
            if ($(categorySlider).hasClass('slick-initialized')) {
                $(categorySlider).slick('slickSetOption', {
                    arrows: true,
                    prevArrow: '<button type="button" class="slick-prev" aria-label="Previous"><i class="bi bi-chevron-left"></i></button>',
                    nextArrow: '<button type="button" class="slick-next" aria-label="Next"><i class="bi bi-chevron-right"></i></button>'
                }, true);
            } else {
                $(categorySlider).slick({
                    slidesToShow: 5,
                    slidesToScroll: 1,
                    autoplay: false,
                    dots: false,
                    arrows: true,
                    prevArrow: '<button type="button" class="slick-prev" aria-label="Previous"><i class="bi bi-chevron-left"></i></button>',
                    nextArrow: '<button type="button" class="slick-next" aria-label="Next"><i class="bi bi-chevron-right"></i></button>',
                    responsive: [
                        { breakpoint: 1200, settings: { slidesToShow: 4 } },
                        { breakpoint: 992, settings: { slidesToShow: 3 } },
                        { breakpoint: 768, settings: { slidesToShow: 2 } },
                        { breakpoint: 576, settings: { slidesToShow: 1 } }
                    ]
                });
            }
        } catch (e) {
            console.warn('Category slider slick not available:', e);
        }
    }
});
</script>
