@include('clients.blocks.header')
<style>
   
    /* Container Markdown */
/* Container Markdown */
/* Markdown Container */
/* Markdown Container */
.markdown-content {
    font-family: 'Inter', 'Helvetica Neue', Arial, sans-serif;
    line-height: 1.8;
    color: #2c2c2c;
    max-width: 760px;
    margin: 0 auto;
    padding: 20px;
    font-size: 0.95rem; /* chữ body nhỏ hơn một chút */
}

/* Headings cực nhỏ gọn */
.markdown-content h1,
.markdown-content h2,
.markdown-content h3,
.markdown-content h4,
.markdown-content h5,
.markdown-content h6 {
    font-weight: 600;
    line-height: 1.4;
    margin: 0.8em 0 0.4em;
    color: #222;
    letter-spacing: -0.01em;
    scroll-margin-top: 70px;
}

/* Size hierarchy mini */
.markdown-content h1 { font-size: clamp(1.05rem, 2.8vw, 1.25rem); }
.markdown-content h2 { font-size: clamp(1rem, 2.6vw, 1.15rem); }
.markdown-content h3 { font-size: clamp(0.95rem, 2.4vw, 1.05rem); }
.markdown-content h4 { font-size: clamp(0.9rem, 2.2vw, 1rem); }
.markdown-content h5 { font-size: clamp(0.85rem, 2vw, 0.95rem); }
.markdown-content h6 { font-size: clamp(0.8rem, 1.8vw, 0.9rem); }

/* Paragraph */
.markdown-content p {
    margin: 0 0 1em;
    font-size: 0.95rem;
    color: #444;
}

/* Strong + Emphasis */
.markdown-content strong {
    color: #111;
    font-weight: 600;
}
.markdown-content em {
    font-style: italic;
    color: #555;
}

/* Lists */
.markdown-content ul,
.markdown-content ol {
    margin: 0.6em 0 1em 1.2em;
    padding-left: 0.6em;
}
.markdown-content li {
    margin-bottom: 0.3em;
    font-size: 0.95rem;
}

/* Blockquote */
.markdown-content blockquote {
    border-left: 3px solid #ddd;
    padding: 0.6em 1em;
    margin: 1em 0;
    color: #555;
    font-style: italic;
    background: #fafafa;
    border-radius: 6px;
    font-size: 0.9rem;
}

/* Inline code */
.markdown-content code {
    background: #f4f4f4;
    padding: 2px 5px;
    border-radius: 4px;
    font-size: 0.85em;
    font-family: 'Fira Code', monospace;
    color: #f30101;
}

/* Code block */
.markdown-content pre {
    background: #1e1e1e;
    color: #f8f8f2;
    padding: 12px 14px;
    border-radius: 8px;
    overflow-x: auto;
    margin: 1em 0;
    font-size: 0.85rem;
    font-family: 'Fira Code', monospace;
}

/* Links */
.markdown-content a {
    color: #f30101;
    text-decoration: none;
    border-bottom: 1px dashed #f30101;
    transition: 0.2s ease;
}
.markdown-content a:hover {
    color: #f30101;
    border-bottom-color: #f30101;
}

/* Images */
.markdown-content img {
    max-width: 100%;
    height: auto;
    display: block;
    margin: 16px auto;
    border-radius: 8px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.05);
}

/* Tables */
.markdown-content table {
    width: 100%;
    border-collapse: collapse;
    margin: 1em 0;
    font-size: 0.9rem;
}
.markdown-content th,
.markdown-content td {
    border: 1px solid #e0e0e0;
    padding: 6px 8px;
    text-align: left;
}
.markdown-content th {
    background: #f9f9f9;
    color: #222;
    font-weight: 600;
}

/* HR */
.markdown-content hr {
    border: none;
    border-top: 1px solid #eee;
    margin: 1.5em 0;
}

/* Responsive */
@media screen and (max-width: 768px) {
    .markdown-content { padding: 15px; font-size: 0.9rem; }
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

   

    <div class="image mt-40 mb-30">
        <img src="{{ asset('/uploads/posts/' . $baiviet->Baiviet_image_main) }}" alt="Blog Devpro">
    </div>

    <h5>{{ $baiviet->Baiviet_author }}</h5>

    {!! $baiviet->excerpt_html !!}

    <div class="row mb-10">
        <div class="col-sm-6">
            <div class="image mb-30">
                <img src="{{ asset('/uploads/posts/' . $baiviet->Baiviet_image_extra1) }}" alt="Blog Devpro">
            </div>
        </div>
        <div class="col-sm-6">
            <div class="image mb-30">
                <img src="{{ asset('/uploads/posts/' . $baiviet->Baiviet_image_extra2) }}" alt="Blog Devpro">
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
                                        <img src="{{ asset('uploads/product/' . $sanpham->product_image) }}" alt="News Devpro">
                                    </div>
                                    <div class="content">
                                        <h6>
                                            <a href="{{ url('/khoahoc/'.$sanpham->slug) }}">{{ $sanpham->product_name }}</a>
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
