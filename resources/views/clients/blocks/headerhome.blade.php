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
        /* Custom styles for the hero section */
       body{
             --primary-color: #d00000; 
    --secondary-color: #d00000;
    }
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
  .main-menu .navigation > li {
    border-bottom: none !important; /* bỏ gạch ngang */
    margin: 6px 0; /* tạo khoảng cách đều */
  }

  .main-menu .navigation > li > a {
    background: #fff;
    border: 1px solid #eee;       /* bo viền nhẹ thay cho gạch */
    border-radius: 8px;
    padding: 12px 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.3s ease;
  }

  .main-menu .navigation > li > a:hover {
    background: #f5f5f5;
    border-color: #ddd;
    color: #d00000;
  }

  /* Submenu đẹp */
  .main-menu .navigation li ul {
    border: 1px solid #eee;
    border-radius: 8px;
    margin: 8px 0 0 0;
    padding: 6px 0;
    background: #fafafa;
  }

  .main-menu .navigation li ul li a {
    padding: 10px 15px;
    font-size: 14px;
    color: #555;
  }

  .main-menu .navigation li ul li a:hover {
    background: #e9ecef;
    color: #d00000;
  }
}
.fixcolor .theme-btn {
    background-color: #d80000 !important;  /* đỏ */
    border-color: #d80000 !important;
    color: #fff !important;
}

.fixcolor .theme-btn:hover {
    background-color: #d80000 !important;  /* đỏ đậm hơn khi hover */
    border-color: #d80000 !important;
}
.fixcolor .theme-btn:focus {
    box-shadow: 0 0 0 0.2rem rgba(216,  0, 0, 0.5) !important; /* bóng đỏ khi focus */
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

                        <div class="menu-btns py-10 fixcolor">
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
