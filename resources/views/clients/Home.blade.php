@include('clients.blocks.headerhome')
        <!--Form Back Drop-->
 <style>
    .destination-item .content span {
    display: -webkit-box;         /* hiển thị dạng box */
    -webkit-line-clamp: 2;        /* giới hạn 2 dòng */
    -webkit-box-orient: vertical; /* hướng box theo chiều dọc */
    overflow: hidden;              /* ẩn phần thừa */
    text-overflow: ellipsis;       /* hiển thị dấu ... */
    line-height: 1.4em;            /* khoảng cách dòng */
    max-height: 2.8em;             /* 2 dòng x 1.4em */
 

}


.price::before {
    content: "💰 ";          /* icon tiền tệ phía trước (tùy chọn) */
    font-size: 25px;
}
.blog-item .image {
    display: flex;
    justify-content: center; /* căn ngang */
    align-items: center;     /* căn dọc */
    overflow: hidden;        /* tránh ảnh tràn ra ngoài */
}

.blog-item .image img {
    max-width: 100%;
    height: auto;
    border-radius: 12px;   /* bo góc */
    object-fit: cover;     /* ảnh cắt gọn trong khung */
}



.destination-item .image .badge {
  position: absolute;
  top: 10px;
  left: 10px;
  z-index: 2;            /* cao hơn ảnh */
  padding: 5px 10px;
  background: #ff5722;   /* hoặc màu bạn muốn */
  color: #fff;
  border-radius: 4px;
  font-size: 14px;
}
.destination-item .image img {
  display: block;
  width: 100%;
  height: auto;
  position: relative;
  z-index: 1; /* thấp hơn badge */

}
.buff{
    text-align: center;
    font-family: 'Courier New', Courier, monospace;
    font-weight: bold;
}
.destination-footer {
    display: flex;
    align-items: center;          /* căn giữa theo chiều dọc */
    justify-content: space-between; /* giãn cách 2 bên */
    margin-top: 15px;
    gap: 10px; /* khoảng cách giữa giá và nút */
}

.destination-footer .price {
    color: #e63946; /* đỏ nổi bật */
    font-weight: bold;
    font-size: 18px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.destination-footer .btn-register {
    background: #f4a261;  /* màu cam */
    color: #fff;
    padding: 10px 20px;
    border-radius: 30px;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.3s ease;
}

.destination-footer .btn-register:hover {
    background: #e76f51;  /* hover đỏ cam */
    transform: translateY(-3px); /* nổi lên */
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.25);
}

.destination-footer .btn-register i {
    transition: transform 0.3s ease;
}

.destination-footer .btn-register:hover i {
    transform: translateX(4px); /* mũi tên chạy sang phải */
}




 </style>
        <!-- Destinations Area start -->
       <section class="destinations-area bgc-black pt-100 pb-70 rel z-1">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="section-title text-white text-center counter-text-wrap mb-70" 
                     data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                    <h3 class="cs2">Khóa Học Nổi Bật</h3>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            @foreach ($product as $key => $pro)
                <div class="col-xxl-3 col-xl-4 col-md-6">
                    <div class="destination-item" 
                         data-aos="fade-up" data-aos-delay="300" data-aos-duration="1500" 
                         data-aos-offset="50" data-product-id="{{ $pro->product_id }}">
                         
                        <div class="image">
                            <span class="badge bgc-primary">{{ $pro->brand_name }}</span>
                            <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                            <img src="{{ asset('uploads/product/' . $pro->product_image) }}" 
                                 alt="{{ $pro->product_name }}">
                        </div>
                        
                        <div class="content">
                            <h5>
                                <a href="{{ URL::to('/courses/'.$pro->slug) }}">
                                    {{ $pro->product_name }}
                                </a>
                            </h5>
                            <span>{{ $pro->product_desc }}</span>
                        </div>
                        
                        <!-- Footer: giá + nút đăng ký -->
                        <div class="destination-footer">
                            <span class="price">
                                <i class="far fa-money-bill"></i>
                                {{ number_format($pro->product_price, 0, ',', '.') }} VNĐ
                            </span>
                            <a href="{{ URL::to('/lienhedevpro/#dangkykhoahoc') }}" class="btn-register">
                                Đăng Kí Ngay <i class="fal fa-angle-right"></i>
                            </a>
                        </div>
                        
                    </div>
                </div> 
            @endforeach
        </div>
    </div>
</section>

        <!-- Destinations Area end -->
         
         
        <!-- About Us Area start -->
        <section class="about-us-area py-100 rpb-90 rel z-1">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-5 col-lg-6">
                        <div class="about-us-content rmb-55" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">
                            <div class="section-title mb-25">
                               @if($about1 && $about1->title)
    <h3 class="buff">{{ $about1->title }}</h3>
@else
    <h3>Chưa có tiêu đề</h3>
@endif

                            </div>
                           <p>{{ $about1?->description ?? 'Chưa có nội dung' }}</p>

                            <div class="divider counter-text-wrap mt-45 mb-55"><span>Chúng tôi có <span><span class="count-text plus" data-speed="3000" data-stop="{{ $about1->experience_years ??'chưa có năm nào '}}">0</span> năm</span> kinh nghiệm đào tạo</span></div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="counter-item counter-text-wrap">
                                        <span class="count-text k-plus" data-speed="3000" data-stop="{{ $about1->popular_destinations ??'chưa có mô tả'}}">0</span>
                                        <span class="counter-title">Tham gia học</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="counter-item counter-text-wrap">
                                        <span class="count-text m-plus" data-speed="3000" data-stop="{{ $about1->satisfied_clients??'' }}">0</span>
                                        <span class="counter-title">Số người quan tâm</span>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ URL::to('/lienhedevpro/#dangkykhoahoc') }}" class="theme-btn mt-10 style-two">
                                <span data-hover="Đăng Ký Ngay">Đăng ký khóa học </span>
                                <i class="fal fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-7 col-lg-6" data-aos="fade-right" data-aos-duration="1500" data-aos-offset="50">
                        <div class="about-us-image">
                            @foreach ($about as $abouts)
                        @php
                            $shapes = json_decode($abouts->shapes, true);
                        @endphp

                        @if(is_array($shapes))
                            @foreach($shapes as $shape)
                                <div class="shape">
                                    <img src="{{ asset(  $shape) }}" alt="Shape">
                                </div>
                            @endforeach
                        @endif
                    @endforeach
                                                     
                           <img src="{{ URL::to('uploads/about/'.$about1?->image_main ?? '') }}" alt="About">

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- About Us Area end -->
         
         
        <!-- Popular Destinations Area start -->
        <section class="popular-destinations-area rel z-1">
            <div class="container-fluid">
                <div class="popular-destinations-wrap br-20 bgc-lighter pt-100 pb-70">
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="section-title text-center counter-text-wrap mb-70" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h2 class="cs1">Những Sự Kiện</h2>
                              
                            </div>
                        </div>
                    </div>
                    <div class="container">
                        <div class="row justify-content-center">
                          @foreach ($event as $key =>$eva)
                                <div class="col-xl-3 col-md-6">
                                <div class="destination-item style-two" data-aos="flip-up" data-aos-duration="1500" data-aos-offset="50">
                                    <div class="image">
                                        <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                                        <img src="{{$eva->image }}" alt="Destination">
                                    </div>
                                    <div class="content">
                                    <h6><a href="{{ URL::to('/event') }}">{{ $eva->title }}</a></h6>
                                   
                                    <a href="{{ URL::to('/event') }}" class="more"><i class="fas fa-chevron-right"></i></a>
                                </div>
                                </div>
                            </div> 
                          @endforeach                      
                        </div>
                    </div>
                </div>
            </div>
        </section>
     
     
        <!-- Blog Area start -->
       <section class="blog-area py-70 rel z-1">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="section-title text-center counter-text-wrap mb-70" 
                     data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                    <h2 class="cs1">Khóa Học Mới Nhất</h2>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            @foreach ($new as $key => $new_pro)
                <div class="col-xl-4 col-md-6">
                    <div class="blog-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                        <div class="content">
                            <a href="{{ URL::to('/courses/'.$new_pro->slug) }}" class="category">
                                {{ $new_pro->product_name }}
                            </a>

                            <!-- Giá + Nút đăng ký trên cùng một hàng -->
                            <div class="price-register">
                                <span class="price">
                                    <i class="far fa-money-bill"></i>
                                    {{ number_format($new_pro->product_price, 0, ',', '.') }} VNĐ
                                </span>
                                 <div class="image">
                            <img src="{{ URL::to('uploads/product/'.$new_pro->product_image) }}" 
                                 alt="{{ $new_pro->product_name }}">
                        </div>
                                <a href="{{ URL::to('/lienhedevpro/#dangkykhoahoc') }}" class="theme-btn">
                                    <span data-hover="Đăng ký ngay">Đăng ký ngay</span>
                                    <i class="fal fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>

                       
                    </div>
                </div>  
            @endforeach
        </div>
    </div>
</section>

        <!-- Blog Area end -->
  

        @include('clients.blocks.footerhome')
