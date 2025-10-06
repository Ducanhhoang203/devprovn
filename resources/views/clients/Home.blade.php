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
.price {
    font-size: 22px;         /* chữ to hơn */
    font-weight: bold;       /* in đậm */
    color: #f30101;          /* màu đỏ nổi bật */
    display: inline-block;
    margin-top: 8px;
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
  background: #f30101;   /* hoặc màu bạn muốn */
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
/* fix chiều cao ảnh */
.fixed-img {
    width: 100%;
    height: 250px;       /* cố định chiều cao ảnh */
    overflow: hidden;
    border-radius: 10px;
    position: relative;
}

.fixed-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;   /* giữ tỷ lệ, cắt cho vừa khung */
    display: block;
}

/* fix tiêu đề 2 dòng */
.title-limit {
    display: -webkit-box;
    -webkit-line-clamp: 2;      /* tối đa 2 dòng */
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.4em;
    max-height: 2.8em;          /* 2 dòng * line-height */
}

/* fix chiều cao tổng item để đều nhau */
.destination-item.style-two {
    height: 400px;              /* bạn chỉnh cho hợp */
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.title-limit {
    display: -webkit-box;
    -webkit-line-clamp: 2;     /* giới hạn 2 dòng */
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.4em;        /* chiều cao mỗi dòng */
    max-height: 2.8em;         /* = 2 dòng * line-height */
}


/* Đảm bảo phần chứa ảnh có khung cố định */
.fixed-img {
 
     /* căn dọc */
    width: 96%;
    height: 250px;          /* hoặc auto nếu responsive */
    overflow: hidden;       /* ẩn phần ảnh tràn */
    border-radius: 20px;    /* bo góc */
    position: relative;
}

.fixed-img img {
    width: 90%;
    height: 90%;
    object-fit: cover;      /* ảnh vừa khung, không méo */
    display: block;
    border-radius: inherit; /* ăn theo border-radius của khung cha */

}
.blog-item .btn-dangky {
    display: block;
    margin: 15px auto 0; /* auto sẽ tự căn giữa trong thẻ cha */
    width: fit-content;  /* để nút ôm gọn chữ, không full width */
    text-align: center;
}


 </style>
        <!-- Destinations Area start -->
        <section class="destinations-area bgc-black pt-100 pb-70 rel z-1">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="section-title text-white text-center counter-text-wrap mb-70" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                           <h3 class="cs2">Khóa Học Nổi Bật</h3>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    @foreach ($product as $key =>$pro)
                       <div class="col-xxl-3 col-xl-4 col-md-6">
                        <div class="destination-item" data-aos="fade-up" data-aos-delay="300" data-aos-duration="1500" data-aos-offset="50" data-product-id="{{ $pro->product_id }}">
                            <div class="image">
                                  <span class="badge bgc-primary" >{{ $pro->brand_name }}</span>
                                <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                                <img src="{{ asset('uploads/product/' . $pro->product_image)}}" alt="bai viet tai Devpro">
                            </div>
                             <div class="content">

                                <h5><a href="{{ URL::to('/courses/'.$pro->slug) }}">{{$pro->product_name }}</a></h5>
                                <span>{{ $pro->product_desc }}</span>
                            </div>
                            <div class="destination-footer">
                 <span class="price">
    {{ number_format($pro->product_price, 0, ',', '.') }} VNĐ
</span>
                                <a href="{{ URL::to('/lienhedevpro/#dangkykhoahoc') }}" class="read-more" style="margin-top: 9px">Đăng Kí Ngay</a>
                            </div>
                        </div>
                    </div> 
                    @endforeach
                    
                </div>
            </div>
        </section>
        <!-- Destinations Area end -->
         
         
        <!-- About Us Area start -->
        <section class="about-us-area d-flex align-items-center justify-content-center min-vh-100">
    <div class="container">
        <div class="row align-items-center justify-content-center text-center">
                    <div class="col-xl-5 col-lg-6">
                        <div class="about-us-content rmb-55" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="50">
                            <div class="section-title mb-25" style="margin-top: 5%;">
                               @if($about1 && $about1->title)
                                                    <h2>{{ $about1->title }}</h2>
                                                @else
                                                    <h2>Chưa có tiêu đề</h2>
                                                @endif

                            </div>
                           <p>{{ $about1?->description ?? 'Chưa có nội dung' }}</p>

                            <div class="divider counter-text-wrap mt-45 mb-55"><span>Chúng tôi có <span><span class="count-text plus" data-speed="3000" data-stop="{{ $about1->experience_years ??'chưa có năm nào '}}">0</span> năm</span> kinh nghiệm đào tạo</span></div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="counter-item counter-text-wrap">
                                        <span class="count-text K-plus" data-speed="3000" data-stop="{{ $about1->popular_destinations ??'chưa có mô tả'}}">0</span>
                                        <span class="counter-title">Tham gia học</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="counter-item counter-text-wrap">
                                        <span class="count-text M-plus" data-speed="3000" data-stop="{{ $about1->satisfied_clients??'' }}">0</span>
                                        <span class="counter-title">Số người quan tâm</span>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ URL::to('/lienhedevpro/#dangkykhoahoc') }}" class="theme-btn mt-10 style-two red-btn">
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
                                <h2 class="cs1">Những Bài Viết Mới Nhất</h2>
                              
                            </div>
                        </div>
                    </div>
                    <div class="container">
                        <div class="row justify-content-center">
                          @foreach ($all_baiviet as $key =>$bv)
                                <div class="col-xl-4 col-md-6">
                                <div class="destination-item style-two" data-aos="flip-up" data-aos-duration="1500" data-aos-offset="50">
                                    <div class="image fixed-img">
                                        <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                                        <img src="{{ asset('uploads/posts/' . $bv->Baiviet_image_main) }}" alt="Destination">
                                    </div>
                                    <div class="content">
                                    <h6 class="title-limit"><a href="{{ URL::to('/baiviet/'.$bv->Baiviet_slug ) }}">{{ $bv->Baiviet_title }}</a></h6>
                                   
                                    <a href="{{ URL::to('/baiviet/'.$bv->Baiviet_slug ) }}" class="more"><i class="fas fa-chevron-right"></i></a>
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
                        <div class="section-title text-center counter-text-wrap mb-70" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                            <h2 class="cs1">Khóa Học Mới Nhất</h2>
                            
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                 @foreach ($new as $key =>$new_pro)
                      <div class="col-xl-4 col-md-6">
                        <div class="blog-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                            <div class="content">
                                <a href="{{ URL::to('/courses/'.$new_pro->slug) }}" class="category">{{ $new_pro->product_name }}</a>
                                <ul class="blog-meta">
                                   
                                    <li>
                                <i class="far fa-money-bill"></i>
                                {{ number_format($new_pro->product_price, 0, ',', '.') }} VNĐ
                            </li>
                                </ul>
                            </div>
                            <div class="image">
                                <img src="{{URL::to('uploads/product/'.$new_pro->product_image)}}" alt="course">
                            </div>
                            <a href="{{ URL::to('/lienhedevpro/#dangkykhoahoc') }}" class="theme-btn red-btn btn-dangky">
                                <span data-hover="Đăng ký ngay">Đăng ký ngay </span>
                                <i class="fal fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>  
                 @endforeach
                
                  
                </div>
            </div>
        </section>
        <!-- Blog Area end -->
  
<script>
document.addEventListener("DOMContentLoaded", function() {
    const counters = document.querySelectorAll(".count-text");

    counters.forEach(counter => {
        let value = counter.getAttribute("data-stop");
        // Kiểm tra nếu là số
        if (!isNaN(value)) {
            // Chuyển thành dạng có dấu phẩy ngăn cách hàng nghìn
            let formatted = Number(value).toLocaleString('vi-VN');
            counter.textContent = formatted;
        } else {
            counter.textContent = value; // nếu không phải số, hiển thị nguyên văn
        }
    });
});
</script>
        @include('clients.blocks.footerhome')
