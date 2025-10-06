<!DOCTYPE html>
<html lang="vi">
<head>
    <!-- Structured Data: Breadcrumb -->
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
          "item": "https://www.devpro.edu.vn/courses"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "Lập trình ReactJS Fullstack",
          "item": "https://www.devpro.edu.vn/khoa-hoc/lap-trinh-php"
        }
        {
          "@type": "ListItem",
          "position": 4,
          "name": "Lập trình reactjs-full",
          "item": "http://uat.devpro.edu.vn/courses/reactjs-full"
        }
        {
          "@type": "ListItem",
          "position": 5,
          "name": "manual-test-kiem-thu",
          "item": "http://uat.devpro.edu.vn/courses/manual-test-kiem-thu"
        }
        {
          "@type": "ListItem",
          "position": 6,
          "name": "Lập trình mobile-kotlin-full",
          "item": "http://uat.devpro.edu.vn/courses/mobile-kotlin-full"
        }
        {
          "@type": "ListItem",
          "position": 3,
          "name": "Lập trình khoa-auto-test",
          "item": "http://uat.devpro.edu.vn/courses/khoa-auto-test"
        }

      ]
    }
    </script>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- SEO Meta (import từ layouts.seo) -->
    @include('layouts.seo', [
        'title' => $title ?? 'DevproVN - Học lập trình chuyên nghiệp',
        'description' => $description ?? 'Học lập trình PHP, Laravel, Java chuyên sâu cùng DevproVN. Khóa học thực chiến giúp bạn đi làm chỉ sau 3-6 tháng.',
        'keywords' => $keywords ?? 'học lập trình, devpro, học php, học laravel, khóa học devpro',
        'image' => $banner ? URL::to($banner->image) : asset('assets/images/default-banner.jpg')
    ])

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/logos/favicon1.png') }}" type="image/x-icon">

    <!-- Google Fonts (preload để tăng tốc) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('assets/css/flaticon.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome-5.14.0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/nice-select.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/slick.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

    <style>
         body{
             --primary-color: #f30101; 
    --secondary-color: #f30101;
    }
        .page-banner-area {
            min-height: 450px;
        }
        @media (max-width: 991px) {
  .main-menu .navbar-collapse {
    background: #fff;
    border-radius: 12px;
    padding: 15px;
    margin: 10px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    animation: slideDown 0.4s ease forwards;
  }

  .main-menu .navigation > li {
    border-bottom: 1px solid #eee;
  }


  .main-menu .navigation > li:last-child {
    border-bottom: none;
  }

  .main-menu .navigation > li > a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px;
    color: #333;
    font-weight: 500;
    border-radius: 8px;
    transition: all 0.3s ease;
  }

  .main-menu .navigation > li > a:hover {
    background: #f5f5f5;
    color: #d00000;
  }

  /* Submenu */
  .main-menu .navigation li ul {
    display: none;
    background: #fafafa;
    border-radius: 8px;
    margin: 8px 0 12px;
    padding: 8px 0;
    box-shadow: inset 0 0 6px rgba(0,0,0,0.05);
  }

  .main-menu .navigation li ul li a {
    padding: 10px 15px;
    font-size: 14px;
    color: #555;
    display: block;
    transition: all 0.3s ease;
  }

  .main-menu .navigation li ul li a:hover {
    background: #e9ecef;
    color: #d00000;
  }
}

/* Hiệu ứng trượt */
@keyframes slideDown {
  from {opacity: 0; transform: translateY(-10px);}
  to {opacity: 1; transform: translateY(0);}
}
h2{
    color: aliceblue
}



        
    </style>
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
              <div class="logo"><img src="{{ asset('assets/images/logos/edu5.png') }}" alt="Logo devpro" title="Logo" ></div>
        @else
            <img src="{{ URL::to('uploads/footer/default-logo.png') }}" alt="Logo" title="Logo devpro">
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
                    <img src="{{ asset('assets/images/logos/edu5.png') }}" alt="Logo devpro" title="Logo">
                @else
                    <img src="{{ URL::to('uploads/footer/default-logo.png') }}" alt="Logo devpro" title="Logo">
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
                
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-20" data-aos="fade-right" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
                            <li class="breadcrumb-item"><a style="color: aliceblue" href="{{ URL::to('/') }}">Home</a></li>
                            <li class="breadcrumb-item active" style="color: aliceblue"> {{ $title }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </section>
        <!-- Page Banner End -->
        