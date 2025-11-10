<!--start mobile logo section-->
<div class="mobile-logo-section d-block d-lg-none">
  <div class="container-fluid" style="background: #ffffff;">
    <div class="mobile-logo-wrapper" style="background: #ffffff; padding: 20px 0;">
      <div class="text-center">
        <div class="mobile-logo-container" style="background: #ffffff;">
          <a href="/" class="mobile-logo-link" style="display: block; background: #ffffff;">
            <img src="{{ asset('assets/images/Eminent-LOGO-No-BG.png') }}" 
                 class="mobile-logo-img" 
                 alt="Eminent Car Dealership"
                 style="max-height: 100px; width: 100%; max-width: 400px; display: block; margin: 0 auto; background: #ffffff;">
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
<!--end mobile logo section-->

<style>
.mobile-logo-section {
  background: #ffffff;
  position: relative;
  z-index: 10;
}

.mobile-logo-wrapper {
  background: #ffffff;
  position: relative;
}

.mobile-logo-container {
  width: 100%;
  max-width: 100%;
  margin: 0 auto;
  padding: 0 5px;
  overflow: visible;
}

.mobile-logo-img {
  max-height: 120px;
  height: auto;
  width: 100%;
  max-width: none;
  object-fit: contain;
  transition: all 0.3s ease;
  filter: drop-shadow(0 2px 8px rgba(0,0,0,0.1));
  display: block;
}

.mobile-logo-link:hover .mobile-logo-img {
  transform: scale(1.08);
  filter: drop-shadow(0 4px 12px rgba(0,123,255,0.3));
}

.mobile-logo-link {
  text-decoration: none;
  display: block;
  width: 100%;
  padding: 20px 10px;
  border-radius: 0;
  background: #ffffff;
  border: none;
  transition: all 0.3s ease;
}

.mobile-logo-link:hover {
  background: #ffffff;
  transform: none;
  box-shadow: none;
}

/* Enhanced mobile visibility */
@media (max-width: 768px) {
  .mobile-logo-section {
    padding: 20px 0;
    background: #ffffff;
  }
  
  .mobile-logo-container {
    max-width: 100%;
    padding: 0 10px;
  }
  
  .mobile-logo-img {
    max-height: 120px;
  }
  
  .mobile-logo-link {
    padding: 20px 5px;
    background: #ffffff;
  }
}

@media (max-width: 480px) {
  .mobile-logo-section {
    padding: 15px 0;
    background: #ffffff;
  }
  
  .mobile-logo-container {
    max-width: 100%;
    padding: 0 5px;
  }
  
  .mobile-logo-img {
    max-height: 110px;
  }
  
  .mobile-logo-link {
    padding: 15px 3px;
    background: #ffffff;
  }
}

@media (min-width: 992px) {
  .mobile-logo-section {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
    height: 0 !important;
    overflow: hidden !important;
    position: absolute !important;
    left: -9999px !important;
  }
}

/* Force visibility on mobile and tablet */
@media (max-width: 991px) {
  .mobile-logo-section {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    height: auto !important;
    overflow: visible !important;
  }
}
</style>
