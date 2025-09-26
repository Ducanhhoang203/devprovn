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
          "name": "Lập trình PHP",
          "item": "https://www.devpro.edu.vn/khoa-hoc/lap-trinh-php"
        }
      ]
    }
    </script>

    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- SEO Meta (from layouts.seo) -->
    @include('layouts.seo', [
        'title' => $title ?? 'DevproVN - Học lập trình chuyên nghiệp',
        'description' => $description ?? 'Khóa học lập trình PHP, Laravel, Java thực chiến. Giúp bạn đi làm chỉ sau 3-6 tháng.',
        'keywords' => $keywords ?? 'học lập trình, devpro, học php, học laravel, khóa học devpro',
        'image' => $banner ? URL::to($banner->image) : asset('assets/images/default-banner.jpg')
    ])

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/logos/favicon1.png') }}" type="image/x-icon">

    <!-- Google Fonts (preload để tăng tốc) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap&subset=vietnamese" rel="stylesheet">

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
        .hero-area {
            height: 650px;
            position: relative;
        }
        .main-hero-image {
            position: relative;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding-bottom: 200px;
            overflow: hidden;
        }
       
        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        .hero-title {
            font-size: 40px;
            font-weight: bold;
            color: #fff;
        }
        @media (max-width: 768px) {
            .hero-title {
                font-size: 28px;
                line-height: 1.2;
            }
        }
        .main-hero-image {
  border-radius: 0 !important;
}

.main-hero-image img {
  border-radius: 0 !important;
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
    color: #3ce672;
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
    color: #43db67;
  }
}

/* Hiệu ứng trượt */
@keyframes slideDown {
  from {opacity: 0; transform: translateY(-10px);}
  to {opacity: 1; transform: translateY(0);}
}

    </style>
</head>
<body>
    <div class="page-wrapper">

        <!-- Preloader -->
        <div class="preloader"><div class="custom-loader"></div></div>

        <!-- main header -->
        <header class="main-header header-one white-menu menu-absolute">
            <div class="header-upper py-30 rpy-0">
                <div class="container-fluid clearfix">
                    <div class="header-inner rel d-flex align-items-center">
                        <div class="logo-outer">
                            <a href="{{ URL::to('/') }}">
                                @if($footer_info2 && $footer_info2->logo_path)
                                    <div class="logo"><img src="{{ asset($footer_info2->logo_path) }}" alt="Logo DevproVN"></div>
                                @else
                                    <img src="{{ URL::to('uploads/footer/default-logo.png') }}" alt="Logo DevproVN">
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
                                                <img src="{{ asset($footer_info2->logo_path) }}" alt="Logo DevproVN">
                                            @else
                                                <img src="{{ URL::to('uploads/footer/default-logo.png') }}" alt="Logo DevproVN">
                                            @endif
                                        </a>
                                    </div>
                                    <button type="button" class="navbar-toggle" data-bs-toggle="collapse" data-bs-target=".navbar-collapse">
                                        <span class="icon-bar"></span>
                                        <span class="icon-bar"></span>
                                        <span class="icon-bar"></span>
                                    </button>
                                </div>

                                <div class="navbar-collapse collapse clearfix">
                                    <ul class="navigation clearfix">
                                        @foreach($menus as $menu)
                                            @php $submenus = $children->where('parent_id', $menu->id); @endphp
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
                        </div>

                        <div class="menu-btns py-10">
                            <a href="{{ URL::to('/lienhedevpro/#dangkykhoahoc') }}" class="theme-btn style-two bgc-secondary">
                                <span data-hover="Đăng ký ngay">Đăng ký ngay</span>
                                <i class="fal fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Hero Area -->
        <section class="hero-area rel z-2">
            <div class="main-hero-image" 
                 style="background-image: url({{ $banner ? URL::to($banner->image) : asset('assets/images/default-banner.jpg') }});">
                <div class="hero-overlay"></div>
                <div class="hero-content">
                    <p class="hero-title cs" data-aos="flip-up" data-aos-delay="50" data-aos-duration="1500" data-aos-offset="50">
                        {{ $banner->tile_baner ?? 'DevproVN - Học lập trình chuyên nghiệp' }}
                    </p>
                </div>
            </div>
        </section>
