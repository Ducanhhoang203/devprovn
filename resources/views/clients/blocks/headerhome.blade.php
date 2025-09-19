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
    <link rel="shortcut icon" href="assets/images/logos/favicon1.png" type="image/x-icon">
    <!-- Google Fonts -->
   <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap&subset=vietnamese" rel="stylesheet">
    <!-- Flaticon -->
    <link rel="stylesheet" href="assets/css/flaticon.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="assets/css/fontawesome-5.14.0.min.css">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="assets/css/magnific-popup.min.css">
    <!-- Nice Select -->
    <link rel="stylesheet" href="assets/css/nice-select.min.css">
    <!-- Animate -->
    <link rel="stylesheet" href="assets/css/aos.css">
    <!-- Slick -->
    <link rel="stylesheet" href="assets/css/slick.min.css">
    <!-- Main Style -->
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero-area {
    height: 650px; /* tăng chiều cao */
    position: relative;
}

.main-hero-image {
    position: relative;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: flex-end; /* đẩy xuống dưới */
    justify-content: center;
    padding-bottom: 200px; /* tạo khoảng cách chữ so với đáy */
    overflow: hidden;
}

.hero-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.5); /* overlay tối để chữ nổi bật */
    z-index: 1;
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

/* Responsive */
@media (max-width: 768px) {
    .hero-title {
        font-size: 28px;
        line-height: 1.2;
    }
}


    </style>
</head>
<body>
    <div class="page-wrapper">

        <!-- Preloader -->
        <div class="preloader"><div class="custom-loader"></div></div>

        <!-- main header -->
        <header class="main-header header-one white-menu menu-absolute">
            <!--Header-Upper-->
            <div class="header-upper py-30 rpy-0">
                <div class="container-fluid clearfix">

                    <div class="header-inner rel d-flex align-items-center">
                        <div class="logo-outer">
                            <a href="{{ URL::to('/') }}">
        @if($footer_info2 && $footer_info2->logo_path)
              <div class="logo"><img src="{{ asset($footer_info2->logo_path) }}" alt="Logo" title="Logo" ></div>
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
                        <div class="menu-btns py-10">
                            <a href="{{ URL::to('/lienhedevpro/#dangkykhoahoc') }}" class="theme-btn style-two bgc-secondary">
                                <span data-hover="Đăng ký ngay ">đăng ký ngay </span>
                                <i class="fal fa-arrow-right"></i>
                            </a>
                            <!-- menu sidbar -->
                          
                        </div>
                    </div>
                </div>
            </div>
            <!--End Header Upper-->
        </header>
           <!-- Hero Area Start -->
        <section class="hero-area rel z-2">
    <div class="main-hero-image" 
         style="background-image: url({{ $banner ? URL::to($banner->image) : asset('assets/images/default-banner.jpg') }});">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <p class="hero-title cs" data-aos="flip-up" data-aos-delay="50" data-aos-duration="1500" data-aos-offset="50">
                {{ $banner->tile_baner ?? 'Devpro' }}
            </p>
        </div>
    </div>
</section>

        <!-- Hero Area End -->
