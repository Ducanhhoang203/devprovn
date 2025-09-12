@include('clients.blocks.header')
<style>
     .product_desc {
    display: -webkit-box;          /* Tạo box flex theo chiều dọc */
    -webkit-line-clamp: 2;         /* Giới hạn 2 dòng */
    -webkit-box-orient: vertical;  /* Chiều dọc */
    overflow: hidden;              /* Ẩn phần tràn */
    text-overflow: ellipsis;       /* Hiển thị dấu ba chấm */
    line-height: 1.5em;            /* Chiều cao dòng (có thể chỉnh) */
    max-height: 3em;               /* 2 dòng x line-height */
}
</style>
<section class="tour-list-page py-100 rel z-1">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 col-md-6 col-sm-10 rmb-75">
                <div class="shop-sidebar mb-30">
                    <!-- Khóa Học -->
                 

                    <!-- Reviews -->
                    <div class="widget widget-reviews" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                        <h6 class="widget-title">By Reviews</h6>
                        <ul class="radio-filter">
                            @for ($i=1; $i<=5; $i++)
                            <li>
                                <input class="form-check-input" type="radio" name="ByReviews" id="review{{ $i }}" @if($i==1) checked @endif>
                                <label for="review{{ $i }}">
                                    <span class="ratting">
                                        @for($j=1; $j<=5; $j++)
                                            <i class="fas fa-star{{ $j <= 5-$i ? '' : ' white'}}"></i>
                                        @endfor
                                    </span>
                                </label>
                            </li>
                            @endfor
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="col-lg-9">
                <div class="shop-shorter rel z-3 mb-20">
                    <ul class="grid-list mb-15 me-2">
                        <li><a href="#"><i class="fal fa-border-all"></i></a></li>
                        <li><a href="#"><i class="far fa-list"></i></a></li>
                    </ul>
                    <div class="sort-text mb-15 me-4 me-xl-auto">
                        Số lớp học: {{ $brand_by_id->count() }}
                    </div>
                    <div class="sort-text mb-15 me-4">
                        Khóa Học mới
                    </div>
                </div>

                @foreach ($brand_by_id as $pro)
                <div class="destination-item style-three bgc-lighter" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                    <div class="image">
                        <span class="badge bgc-pink">Featured</span>
                        <a href="#" class="heart"><i class="fas fa-heart"></i></a>
                        <img src="{{ asset('uploads/product/' . $pro->product_image) }}" alt="{{ $pro->product_name }}">
                    </div>
                    <div class="content">
                        <div class="destination-header">
                            <span class="location"><i class="fal fa-map-marker-alt"></i> <a href="https://www.google.com/maps/place/147+P.+Mai+D%E1%BB%8Bch,+Mai+D%E1%BB%8Bch,+C%E1%BA%A7u+Gi%E1%BA%A5y,+H%C3%A0+N%E1%BB%99i,+Vi%E1%BB%87t+Nam/@21.040344,105.774558,16z/data=!4m6!3m5!1s0x313454c90a66a4fd:0x1c9a2fe43fae27dd!8m2!3d21.0403436!4d105.7745576!16s%2Fg%2F11kzj5q8rc?hl=vi&entry=ttu&g_ep=EgoyMDI1MDkwOS4wIKXMDSoASAFQAw%3D%3D">Địa Chỉ</a></span>
                            <div class="ratting">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <h5>
                            <a href="{{ url('/courses/'.$pro->slug) }}">
                                {{ $pro->product_name }}
                            </a>
                        </h5>
                        <p class="product_desc">{{ $pro->product_desc }}</p>
                        <div class="destination-footer">
                            <span class="price">{{ number_format($pro->product_price) }} VNĐ</span>
                            <a href="{{ URL::to('/lienhedevpro/#dangkykhoahoc' . $pro->product_id) }}" class="theme-btn style-two style-three">
                                <span data-hover="Đăng ký">Đăng Ký</span>
                                <i class="fal fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@include('clients.blocks.footer')
