@include('clients.blocks.header');
  <style>
    .gallery-two-item .image {
    width: 100%;
    height: 250px;          /* chiều cao cố định */
    overflow: hidden;
    border-radius: 10px;    /* bo góc nếu muốn */
}

.gallery-two-item .image img {
    width: 100%;
    height: 100%;
    object-fit: cover;      /* cắt ảnh vừa khung, không méo */
    display: block;
}
.title-2line {
  display: -webkit-box;
  -webkit-line-clamp: 2;        /* Giới hạn 2 dòng */
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;      /* Hiện dấu 3 chấm */
  line-height: 1.5em;
  max-height: 3em;              /* = line-height x số dòng */
}
  .gallery-two-item .content h5 {
      font-size: 18px; } 




    </style>  
        
        <!-- Gallery Area start -->
        <section class="gallery-two-area py-100 rel z-1">
            <div class="container">
               
                <div class="row">
                   
               
                   @foreach ($all_baiviet as $key =>$baiviet)
                        <div class="col-lg-4 col-sm-6">
                        <div class="gallery-two-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50" data-aos-delay="100">
                            <div class="image">
                              <img src="{{ asset('uploads/posts/' . $baiviet->Baiviet_image_main) }}" alt="bài viết devpro">
                                <a href="{{ URL::to('/baiviet/'.$baiviet->Baiviet_slug ) }}" class="link"><i class="fal fa-arrow-right"></i></a>
                            </div>
                            <div class="content">
    <h5 class="title-2line">
        <a href="{{ URL::to('/baiviet/'.$baiviet->Baiviet_slug ) }}">
            {{ $baiviet->Baiviet_title }}
        </a>
    </h5>
</div>

                        </div>
                    </div>
                   @endforeach
                    <div class="col-lg-12 text-center">
                  {{ $all_baiviet->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </section>
       
           
        @include('clients.blocks.footer');