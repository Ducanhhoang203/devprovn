@include('clients.blocks.header')

<style>
    .margin-top {
        margin-top: 20px;
    }
    .course-overview .inner-box p {
    word-wrap: break-word;       /* xuống dòng khi từ dài */
    overflow-wrap: break-word;   /* tương tự */
    white-space: normal;         /* cho phép xuống dòng bình thường */
    max-width: 100%;             /* không vượt quá container */
}
.course-overview .inner-box {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
    font-size: 16px;
    line-height: 1.7;
    word-wrap: break-word;
    overflow-wrap: break-word;
    margin: 0;
    padding: 0;
}

/* Heading Markdown */
.course-overview .inner-box h1,
.course-overview .inner-box h2,
.course-overview .inner-box h3,
.course-overview .inner-box h4,
.course-overview .inner-box h5,
.course-overview .inner-box h6 {
    margin: 1.5em 0 0.8em 0;
    font-weight: 600;
    line-height: 1.3;
    color: #222;
}

/* Heading Markdown - cỡ nhỏ hơn */
.course-overview .inner-box h1 { font-size: 20px; }
.course-overview .inner-box h2 { font-size: 18px; }
.course-overview .inner-box h3 { font-size: 16px; }
.course-overview .inner-box h4 { font-size: 14px; }
.course-overview .inner-box h5 { font-size: 13px; }
.course-overview .inner-box h6 { font-size: 12px; }


/* Paragraphs */
.course-overview .inner-box p {
    margin: 0 0 1em 0;
}

/* Lists */
.course-overview .inner-box ul,
.course-overview .inner-box ol {
    margin: 0 0 1em 1.5em;
    padding: 0;
}

.course-overview .inner-box ul li,
.course-overview .inner-box ol li {
    margin-bottom: 0.5em;
}

/* Blockquote */
.course-overview .inner-box blockquote {
    border-left: 4px solid #d1d5db;
    background-color: #f9f9f9;
    padding: 0.8em 1em;
    margin: 1em 0;
    color: #555;
    font-style: italic;
    border-radius: 4px;
}

/* Links */
.course-overview .inner-box a {
    color: #1a73e8;
    text-decoration: underline;
}

.course-overview .inner-box a:hover {
    color: #0c47b7;
}

/* Images */
.course-overview .inner-box img {
    max-width: 100%;
    height: auto;
    display: block;
    margin: 1em 0;
    border-radius: 6px;
}

/* Code inline */
.course-overview .inner-box code {
    background-color: #f5f5f5;
    padding: 0.2em 0.4em;
    border-radius: 4px;
    font-family: 'Courier New', Courier, monospace;
    font-size: 0.95em;
}

/* Code block */
.course-overview .inner-box pre {
    background-color: #f5f5f5;
    padding: 1em;
    overflow-x: auto;
    border-radius: 6px;
    margin: 1em 0;
    font-family: 'Courier New', Courier, monospace;
    font-size: 0.95em;
}

/* Tables */
.course-overview .inner-box table {
    border-collapse: collapse;
    width: 100%;
    margin-bottom: 1em;
}

.course-overview .inner-box th,
.course-overview .inner-box td {
    border: 1px solid #ddd;
    padding: 0.5em 1em;
    text-align: left;
}

.course-overview .inner-box th {
    background-color: #f0f0f0;
    font-weight: 600;
}

/* Horizontal rules */
.course-overview .inner-box hr {
    border: none;
    border-top: 2px solid #eee;
    margin: 2em 0;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .course-overview .inner-box {
        font-size: 15px;
    }
    .course-overview .inner-box h1 { font-size: 22px; }
    .course-overview .inner-box h2 { font-size: 20px; }
    .course-overview .inner-box h3 { font-size: 18px; }
}
/* Nút accordion cơ bản */
.accordion-button.sua {
    background: linear-gradient(135deg, #1e90ff, #007bff); /* gradient xanh */
    color: #fff;
    border-radius: 10px; /* bo góc mềm */
    margin-bottom: 8px; /* tách các item */
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}

/* Hover */
.accordion-button.sua:hover {
    background: linear-gradient(135deg, #3399ff, #0069d9); 
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

/* Khi mở */
.accordion-button.sua:not(.collapsed) {
    background: linear-gradient(135deg, #0056b3, #004494);
    color: #fff;
}

/* Hover khi mở */
.accordion-button.sua:not(.collapsed):hover {
    background: linear-gradient(135deg, #004494, #003366);
}

/* Icon thư mục */
.accordion-button.sua i {
    color: #fff;
    transition: color 0.3s ease;
}

/* Icon đổi màu vàng khi hover hoặc mở */
.accordion-button.sua:hover i,
.accordion-button.sua:not(.collapsed) i {
    color: #ffcc00; /* vàng */
}
/* Nút cộng/trừ (caret) khi đóng */
.accordion-button.sua::after {
    filter: none;            /* bỏ filter mặc định */
    background-image: var(--bs-accordion-btn-icon); /* icon gốc bootstrap */
    color: #000;             /* ép màu đen */
}

/* Khi mở */
.accordion-button.sua:not(.collapsed)::after {
    background-image: var(--bs-accordion-btn-active-icon);
    color: #000;  /* vẫn giữ màu đen */
}



</style>

<section class="intro-section gray-bg pt-94 pb-100 md-pt-64 md-pb-70 margin-top">
    <div class="container">
        <div class="row clearfix">

            <!-- Content Column -->
            <div class="col-lg-8 md-mb-50">
                <div class="intro-info-tabs">
                    <ul class="nav nav-tabs intro-tabs tabs-box" id="myTab" role="tablist">
                        <li class="nav-item tab-btns">
                            <a class="nav-link tab-btn active" id="prod-overview-tab" data-toggle="tab" href="#prod-overview" role="tab" aria-controls="prod-overview" aria-selected="true">Tổng Quan</a>
                        </li>
                        <li class="nav-item tab-btns">
                            <a class="nav-link tab-btn" id="prod-curriculum-tab" data-toggle="tab" href="#prod-curriculum" role="tab" aria-controls="prod-curriculum" aria-selected="false">Chương trình giảng dạy</a>
                        </li>
                        <li class="nav-item tab-btns">
                            <a class="nav-link tab-btn" id="prod-instructor-tab" data-toggle="tab" href="#prod-instructor" role="tab" aria-controls="prod-instructor" aria-selected="false">Giáo Viên</a>
                        </li>
                        <li class="nav-item tab-btns">
                            <a class="nav-link tab-btn" id="prod-faq-tab" data-toggle="tab" href="#prod-faq" role="tab" aria-controls="prod-faq" aria-selected="false">Câu hỏi</a>
                        </li>
                        <li class="nav-item tab-btns">
                            <a class="nav-link tab-btn" id="prod-reviews-tab" data-toggle="tab" href="#prod-reviews" role="tab" aria-controls="prod-reviews" aria-selected="false">Đánh giá</a>
                        </li>
                    </ul>

                    <div class="tab-content tabs-content" id="myTabContent">

                        <!-- Tổng Quan -->
                        <div class="tab-pane fade show active" id="prod-overview" role="tabpanel" aria-labelledby="prod-overview-tab">
                            <div class="content white-bg pt-30">
                                <div class="course-overview">
                                    <div class="inner-box">
                                       
                                            <h1>{{ $product->product_name }}</h1>
                                 
                                            <p>{!! $product->product_content_html !!}</p>
                                 
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Curriculum -->
                      <!-- Curriculum -->
                    <div class="tab-pane fade" id="prod-curriculum" role="tabpanel" aria-labelledby="prod-curriculum-tab">
                        <div class="accordion" id="curriculumAccordion">
                            @foreach ($curriculums as $key => $curri)
                            <div class="accordion-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                                <h2 class="accordion-header" id="heading{{ $key }}">
                                    <button class="accordion-button collapsed sua" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $key }}" aria-expanded="false" aria-controls="collapse{{ $key }}">
                                        <i class="fa fa-folder-open me-2"></i> {{ $curri->curriculums_title }}
                                    </button>
                                </h2>
                                <div id="collapse{{ $key }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $key }}" data-bs-parent="#curriculumAccordion">
                                    <div class="accordion-body">
                                        {!! $curri->content_html !!}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>


                        <!-- Instructor -->
                        <div class="tab-pane fade" id="prod-instructor" role="tabpanel" aria-labelledby="prod-instructor-tab">
                            <div class="content pt-30 pb-30 pl-30 pr-30 white-bg">
                                <h3 class="instructor-title">Giảng Viên</h3>
                                <div class="row rs-team style1 orange-color transparent-bg clearfix">
                                    @foreach ($instructors as $key =>$struct)
                                    <div class="col-lg-6 col-md-6 col-sm-12 sm-mb-30">
                                        <div class="team-item hover-content" data-aos="fade-up" data-aos-delay="50" data-aos-duration="1500" data-aos-offset="50">
                                            <img src="{{ asset('uploads/instructors/' . ($struct->instructors_image ?? 'default.png')) }}" alt="{{ $struct->instructors_name }}">
                                            <div class="content">
                                                <h6>{{ $struct->instructors_name }}</h6>
                                                <span class="designation">{{ $struct->instructors_bio }}</span>
                                                <div class="social-style-one inner-content">
                                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- FAQ -->
                      <div class="tab-pane fade" id="prod-faq" role="tabpanel" aria-labelledby="prod-faq-tab">
    <div id="accordionFaq" class="accordion-box">
        @foreach ($faqs as $key =>$fa)
        <div class="card accordion block mb-3 shadow-sm rounded-lg">
            <div class="card-header" id="faqHeading{{ $key }}">
                <h5 class="mb-0">
                    <button 
                        class="btn btn-link acc-btn collapsed text-start w-100 d-flex flex-column align-items-start" 
                        data-toggle="collapse" 
                        data-target="#faqCollapse{{ $key }}" 
                        aria-expanded="false" 
                        aria-controls="faqCollapse{{ $key }}"
                    >
                      
                        <span class="h6 fw-bold text-dark">
                            {{ $fa->faqs_chitiet_title }}
                        </span>
                        <!-- Câu hỏi nhỏ bên dưới -->
                        <small class="text-muted ms-2">
                            {{ $fa->faqs_chitiet_cauhoi }}
                        </small>
                    </button>
                </h5>
            </div>

            <div id="faqCollapse{{ $key }}" 
                 class="collapse" 
                 aria-labelledby="faqHeading{{ $key }}" 
                 data-parent="#accordionFaq">
                <div class="card-body">
                    <p class="mb-0"><strong>Trả lời:</strong> {{ $fa->faqs_chitiet_cautraloi }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>


                        <!-- Reviews -->
                        <div class="tab-pane fade" id="prod-reviews" role="tabpanel" aria-labelledby="prod-reviews-tab">
                            @foreach ($reviews as $key =>$re)
                            <div class="content pt-30 pb-30 white-bg">
                                <div class="cource-review-box mb-30">
                                    <h4>{{ $re->review_name }}</h4>
                                    <div class="rating">
                                        <span class="total-rating">{{ $re->review_star }}</span> 
                                        <span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span><span class="fa fa-star"></span> &ensp; Reviews
                                    </div>
                                    <div class="text">{{ $re->reviews_content }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                    </div>
                </div>
            </div>

            <!-- Video Column -->
         <div class="video-column col-lg-4">
    <div class="inner-column">
        <div class="intro-video media-icon orange-color2">
            <img src="{{ asset('uploads/instructors/' . ($instructors3->instructors_image ?? 'default.png')) }}" alt="Video Giới thiệu">
            
            <a href="https://www.youtube.com/watch?v=n-etlfVH8NE" 
               class="mfp-iframe video-play video-center" 
               tabindex="-1">
                <i class="fas fa-play"></i>
            </a>

            <h4>Video Giới thiệu</h4>
        </div>

        <div class="btn-part">
            <a href="{{ URL::to('/lienhedevpro/#dangkykhoahoc') }}" class="btn readon2 orange-transparent">Đăng Ký</a>
        </div>
    </div>
</div>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

@include('clients.blocks.footer')
