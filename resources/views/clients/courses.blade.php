@include('clients.blocks.header')
       
<style>
    .row {
    display: flex;
    flex-wrap: wrap;
    align-items: stretch; /* ép các col cao bằng nhau */
}
    .destination-item {
    display: flex;
    flex-direction: column;
    height: 100%; /* luôn cao bằng col */
}

.destination-item .content {
    flex: 1; /* đẩy phần nội dung giãn đầy khung */
    display: flex;
    flex-direction: column;
}
.destination-item .destination-footer {
    margin-top: auto; /* footer luôn dính đáy card */
}
.destination-item {
    min-height: 320px;
    max-height: 400px;
    overflow: hidden;
}


 .product-desc {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
}
.product-desc {
    display: -webkit-box;
    -webkit-line-clamp: 2;       /* Giới hạn 2 dòng */
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.5em;          /* Chiều cao 1 dòng */
    max-height: 3em;             /* 2 dòng = 3em */
    min-height: 3em;             /* Giữ cố định chiều cao */
}


.cs1{
    text-align: center;
    font-family: 'Courier New', Courier, monospace;
    font-weight: bold;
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
