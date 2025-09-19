<!DOCTYPE html>
<html lang="zxx">
<head>
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Trang chủ",
      "item": "https://www.devpro.edu.vn"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Khóa học",
      "item": "http://uat.devpro.edu.vn/courses"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "Lập trình PHP",
      "item": "https://www.devpro.edu.vn/"
    }
  ]
}

</script>

    <!-- Required meta tags -->
    <meta charset="utf-8">
<meta name="description" content="{{ $description ?? Str::limit(strip_tags($title), 160) }}">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description ?? $title }}">
<meta property="og:image" content="{{ $banner ? URL::to($banner->image) : asset('assets/images/default-banner.jpg') }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:type" content="website">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description ?? $title }}">
<meta name="twitter:image" content="{{ $banner ? URL::to($banner->image) : asset('assets/images/default-banner.jpg') }}">

    <!-- Title -->
    @include('layouts.seo', [
    'title' => $title ?? 'Trang chủ DevproVN',
    'description' => $description ?? 'DevproVN',
    'keywords' => $keywords ?? null,
    'image' => $banner ? URL::to($banner->image) : asset('assets/images/default-banner.jpg')
])
    <!-- Favicon Icon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/logos/favicon1.png') }}" type="image/x-icon">
    <!-- Google Fonts -->
   
<link rel="canonical" href="{{ url()->current() }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">


<style>
    .page-banner-area{
         min-height: 450px;
    }
</style>
    <!-- Flaticon -->
    <link rel="stylesheet" href="{{ asset('assets/css/flaticon.min.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome-5.14.0.min.css') }}">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.min.css') }}">
    <!-- Nice Select -->
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select.min.css') }}">
    <!-- Animate -->
    <link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}">
    <!-- Slick -->
    <link rel="stylesheet" href="{{ asset('assets/css/slick.min.css') }}">
    <!-- Main Style -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    
</head>
<!-- Meta Pixel Code -->
<style>
 

</style>
<!-- End Meta Pixel Code -->
<body>
    <div class="page-wrapper">

        <!-- Preloader -->
        <div class="preloader"><div class="custom-loader"></div></div>

        <!-- main header -->
        <header class="main-header header-one">
            <!--Header-Upper-->
            <div class="header-upper bg-white py-30 rpy-0">
                <div class="container-fluid clearfix">

                    <div class="header-inner rel d-flex align-items-center">
                          <div class="logo-outer">
                            <a href="{{ URL::to('/') }}">
        @if($footer_info2 && $footer_info2->logo_path)
              <div class="logo"><img src="{{ asset('assets/images/logos/edu5.png') }}" alt="Logo" title="Logo" ></div>
        @else
            <img src="{{ URL::to('uploads/footer/default-logo.png') }}" alt="Logo" title="Logo">
        @endif
    </a>
                        </div>

                        <div class="nav-outer mx-lg-auto ps-xxl-5 clearfix">
                            <!-- Main Menu -->
                         <nav class="main-menu navbar-expand-lg">
    <div class="navbar-header">
        <div class="mobile-logo">
            <a href="{{ URL::to('/') }}">
                @if($footer_info2 && $footer_info2->logo_path)
                    <img src="{{ URL::to($footer_info2->logo_path) }}" alt="Logo" title="Logo">
                @else
                    <img src="{{ URL::to('uploads/footer/default-logo.png') }}" alt="Logo" title="Logo">
                @endif
            </a>
        </div>

        <!-- Toggle Button -->
        <button type="button" class="navbar-toggle" data-bs-toggle="collapse" data-bs-target=".navbar-collapse">
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
    </div>

    <div class="navbar-collapse collapse clearfix">
        <ul class="navigation clearfix">
            @foreach($menus as $menu)
                @php
                    $submenus = $children->where('parent_id', $menu->id);
                @endphp

                <li class="{{ $submenus->count() ? 'dropdown' : '' }}">
                    <a href="{{ $menu->url ?? '#' }}">{{ $menu->title }}</a>

                    @if($submenus->count())
                        <ul>
                            @foreach($submenus as $submenu)
                                <li><a href="{{ $submenu->url ?? '#' }}">{{ $submenu->title }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</nav>

                            <!-- Main Menu End-->
                        </div>
                        
                        <!-- Menu Button -->
                        <div class="menu-btns py-10">
                            <a href="{{URL::to('/lienhedevpro/#dangkykhoahoc') }}" class="theme-btn style-two bgc-secondary">
                                <span data-hover="Đăng ký">Đăng ký </span>
                                <i class="fal fa-arrow-right"></i>
                            </a>
                            <!-- menu sidbar -->
                           
                        </div>
                    </div>
                </div>
            </div>
            <!--End Header Upper-->
        </header>
       

        <!--Form Back Drop-->
        <div class="form-back-drop"></div>
        
        <!-- Hidden Sidebar -->
        <section class="hidden-bar">
            <div class="inner-box text-center">
                <div class="cross-icon"><span class="fa fa-times"></span></div>
                <div class="title">
                    <h4>Get Appointment</h4>
                </div>

                

                <!--Social Icons-->
                <div class="social-style-one">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                </div>
            </div>
        </section>
        <!--End Hidden Sidebar -->
       
        
        <!-- Page Banner Start -->
        <section class="page-banner-area pt-50 pb-35 rel z-1 bgs-cover" style="background-image: url({{ $banner ? URL::to($banner->image) : asset('assets/images/default-banner.jpg') }});">
            <div class="container">
                <div class="banner-inner text-white">
                    <h2 class="page-title mb-10" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">{{ $title }}</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                            <li class="breadcrumb-item"><a href="{{ URL::to('/') }}">Home</a></li>
                            <li class="breadcrumb-item active">{{ $title }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </section>
        <!-- Page Banner End -->
        