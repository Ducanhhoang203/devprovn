@include('clients.blocks.header')
       
<style>
   .row {
    display: flex;
    flex-wrap: wrap;
    align-items: stretch; /* Các col cao bằng nhau */
}
.destination-item {
    display: flex;
    flex-direction: column;
    height: 100%;
}

/* Phần content giãn full */
.destination-item .content {
    flex: 1; 
    display: flex;
    flex-direction: column;
    justify-content: space-between; /* đẩy footer xuống đáy */
}

/* Footer luôn sát đáy */
.destination-item .destination-footer {
    margin-top: auto;
}

/* Nếu muốn card không quá cao thì chỉ set max-height, bỏ min-height */
.destination-item {
    max-height: 500px;
    overflow: hidden;
}

/* Giữ chiều cao đồng đều cho mô tả */
.product-desc {
    display: -webkit-box;
    -webkit-line-clamp: 2;       /* Tối đa 2 dòng */
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.5em;          /* Chiều cao 1 dòng */
    max-height: 3em;             /* Tối đa 2 dòng */
    /* bỏ min-height để không ép cao */
}
.product-desc {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.5em;
    max-height: 3em;   /* 2 dòng */
    min-height: 1.5em; /* chỉ giữ 1 dòng */
}


</style>
        <!--Form Back Drop-->
        <div class="form-back-drop"></div>
        
        


        <section class="tour-grid-page py-100 rel z-2">
            <div class="container">
              <h3 class="cs1">Các Khóa Học Tại DevPro</h3>
                <hr class="mb-50">
                <div class="row">
                @foreach ($all_product as $key =>$pro)
                   <div class="col-xl-3 col-md-4 col-sm-6">
                        <div class="destination-item tour-grid style-three bgc-lighter" data-aos="fade-up" data-aos-duration="1500" data-aos-delay="100" data-aos-offset="50">
                            <div class="image">
                                <span class="badge bgc-primary">{{ $pro->brand_name }}</span>
                               
                            <a href="{{ url('/courses/'.$pro->slug) }}">    <img src="{{ asset('uploads/product/' . $pro->product_image)}}" alt="courese list"></a>
                            </div>
                            <div class="content">
                                <div class="destination-header">
                                    <span class="location"><i class="fal fa-map-marker-alt"></i> <a href="https://www.google.com/maps?ll=21.040344,105.774558&z=16&t=m&hl=vi&gl=US&mapclient=embed&q=147+P.+Mai+D%E1%BB%8Bch+Mai+D%E1%BB%8Bch+C%E1%BA%A7u+Gi%E1%BA%A5y+H%C3%A0+N%E1%BB%99i">Địa chỉ</a></span>
                                    <div class="ratting">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <h5><a href="{{ url('/courses/'.$pro->slug) }}"> {{ $pro->product_name }}</a></h5>
                                <p class="product-desc">{{$pro->product_desc }}</p>
                              
                                <div class="destination-footer">
                                   <span class="price">
    <span>{{ number_format($pro->product_price, 0, ',', '.') }}</span><span class="currency">/VNĐ</span>
</span>

                                    <a href="{{ URl::to('/lienhedevpro/#dangkykhoahoc') }}" class="theme-btn style-two style-three">
                                        <span data-hover="đăng ký ngay ">đăng ký ngay </span>
                                        <i class="fal fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
        @endforeach
                    <div class="col-lg-12">
                        {{ $all_product->links('pagination::bootstrap-4') }}
                       
                    </div>
                </div>
            </div>
        </section>
       
            
     @include('clients.blocks.footer')
