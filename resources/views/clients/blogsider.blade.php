@include('clients.blocks.header')
<style>
    /* Container Markdown */
/* Container Markdown */
.markdown-content {
    font-family: 'Helvetica Neue', Arial, sans-serif;
    line-height: 1.7;
    color: #333;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

/* Heading */
.markdown-content h1 { font-size: 2em; margin-bottom: 0.5em; color: #1a73e8; }
.markdown-content h2 { font-size: 1.6em; margin-top: 1.5em; margin-bottom: 0.5em; color: #1a73e8; }
.markdown-content h3 { font-size: 1.4em; margin-top: 1.2em; margin-bottom: 0.5em; color: #1a73e8; }
.markdown-content h4 { font-size: 1.2em; margin-top: 1em; margin-bottom: 0.5em; color: #1a73e8; }
.markdown-content h5 { font-size: 1em; margin-top: 0.8em; margin-bottom: 0.5em; color: #1a73e8; }
.markdown-content h6 { font-size: 0.9em; margin-top: 0.5em; margin-bottom: 0.5em; color: #1a73e8; }

/* Paragraph */
.markdown-content p { margin-bottom: 1em; font-size: 1em; }

/* Lists */
.markdown-content ul,
.markdown-content ol {
    margin: 0.5em 0 1em 1.5em;
}
.markdown-content li { margin-bottom: 0.5em; }

/* Blockquote */
.markdown-content blockquote {
    border-left: 4px solid #1a73e8;
    padding-left: 15px;
    margin: 1em 0;
    color: #555;
    font-style: italic;
    background-color: #f5f8ff;
    border-radius: 5px;
}

/* Links */
.markdown-content a { color: #1a73e8; text-decoration: none; }
.markdown-content a:hover { text-decoration: underline; }

/* Images */
.markdown-content img {
    max-width: 100%;
    height: auto;
    display: block;
    margin: 15px auto;
    border-radius: 10px;
}

/* Sidebar */
.blog-sidebar .widget { margin-bottom: 30px; }
.blog-sidebar .widget h5 { font-size: 1.1em; margin-bottom: 10px; color: #1a73e8; }
.blog-sidebar .widget ul { list-style: none; padding-left: 0; }
.blog-sidebar .widget ul li { margin-bottom: 10px; display: flex; align-items: center; }
.blog-sidebar .widget ul li .image img { width: 60px; height: 60px; object-fit: cover; margin-right: 10px; border-radius: 5px; }
.blog-sidebar .widget ul li .content a { font-size: 0.95em; color: #333; }

/* Responsive */
@media screen and (max-width: 992px) {
    .markdown-content { padding: 15px; }
}
@media screen and (max-width: 768px) {
    .markdown-content { padding: 10px; }
    .markdown-content h1 { font-size: 0.6em; }
    .markdown-content h2 { font-size: 0.4em; }
    .markdown-content h3 { font-size: 0.2em; }
    .markdown-content h4 { font-size: 0.1em; }
    .markdown-content h5 { font-size: 0.05em; }
    .markdown-content h6 { font-size: 0.09em; }
}


</style>
<!-- Blog Details Area start -->
<section class="blog-detaisl-page py-100 rel z-1">
    <div class="container">
        <div class="row">
            <!-- Nội dung bài viết chính -->
            <div class="col-lg-8">
                <div class="blog-details-content" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                 <div class="markdown-content">
    <a href="{{ URL::to('/') }}" class="category">{{ $baiviet->Baiviet_title }}</a>

    <p>{{ $baiviet->Baiviet_slug }}</p>

    <div class="image mt-40 mb-30">
        <img src="{{ asset('/uploads/posts/' . $baiviet->Baiviet_image_main) }}" alt="Blog Details">
    </div>

    <h5>{{ $baiviet->Baiviet_author }}</h5>

    {!! $baiviet->excerpt_html !!}

    <div class="row mb-10">
        <div class="col-sm-6">
            <div class="image mb-30">
                <img src="{{ asset('/uploads/posts/' . $baiviet->Baiviet_image_extra1) }}" alt="Blog">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="image mb-30">
                <img src="{{ asset('/uploads/posts/' . $baiviet->Baiviet_image_extra2) }}" alt="Blog">
            </div>
        </div>
    </div>

    {!! $baiviet->content_html !!}
</div>
                </div>

                <hr class="mb-45">

            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 col-md-8 col-sm-10 rmt-75">
                <div class="blog-sidebar">

                 

                    <div class="widget widget-category" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                        <h5 class="widget-title">Thuộc danh mục</h5>
                        <ul>
                            <li>{{ $baiviet->catgory_name }}</li>
                        </ul>
                    </div>

                    <div class="widget widget-news" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                        <h5 class="widget-title">Các lớp học mới</h5>
                        <ul>
                            @foreach ($product as $sanpham)
                                <li>
                                    <div class="image">
                                        <img src="{{ asset('uploads/product/' . $sanpham->product_image) }}" alt="News">
                                    </div>
                                    <div class="content">
                                        <h6>
                                            <a href="{{ URL::to('/chitietkhoahoc/' . $sanpham->product_id) }}">{{ $sanpham->product_name }}</a>
                                        </h6>
                                       
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- Blog Details Area end -->

@include('clients.blocks.footer')
