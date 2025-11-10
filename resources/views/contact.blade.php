<!DOCTYPE html>
<html lang="en" class="light-theme">

<head>
    @include('components.shared.head')
</head>

<body>
    @include('components.shared.page-loader')
    @include('components.shared.header')
    @include('components.shared.mobile-logo')
    
    <!--start page content-->
    <div class="page-content">
        @include('components.shared.breadcrumb')
        
        <!--start contact details-->
        <section class="section-padding">
            <div class="container">
                <div class="row justify-content-center g-4">
                    <div class="col-12 col-xl-6">
                        @include('components.contact.contact-form')
                    </div>
                </div><!--end row-->
            </div>
        </section>
        <!--end contact details-->
    </div>
    <!--end page content-->

    @include('components.shared.footer')
    @include('components.shared.cart-sidebar')
    @include('components.shared.back-to-top')
    @include('components.shared.scripts')
</body>

</html>
