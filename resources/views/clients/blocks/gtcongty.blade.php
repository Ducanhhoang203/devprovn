@include('clients.blocks.header')
<style>
	/* Reset cơ bản */


/* ======= Reset cơ bản cho nội dung ======= */
/* ======= Reset chung ======= */
/* ================== RESET & BASE ================== */
#rs-about, 
#rs-about-video, 
#rs-team, 
.rs-testimonial, 
#rs-blog, 
.rs-newsletter {
    font-family: 'Segoe UI', Arial, sans-serif;
    color: #444;
    background-color: #fff;
}

/* ================== SECTION TITLE ================== */
.sec-title .sub-title {
    font-size: 15px;
    font-weight: 600;
    color: #ff6600;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin-bottom: 10px;
}
.sec-title .title {
    font-size: 32px;
    font-weight: 700;
    color: #222;
    margin-bottom: 18px;
    position: relative;
}
.sec-title .title:after {
    content: "";
    display: block;
    width: 70px;
    height: 3px;
    background: #ff6600;
    margin: 14px auto 0;
    border-radius: 2px;
}

/* ================== ABOUT ================== */
#rs-about .desc.big {
    font-size: 16px;
    line-height: 1.8;
    color: #555;
}

/* ================== COUNTER ================== */
.rs-counter .counter-item {
    background: #fff;
    padding: 30px 20px;
    border-radius: 14px;
    text-align: center;
    transition: all 0.35s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}
.rs-counter .counter-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}
.rs-counter .number {
    font-size: 36px;
    font-weight: 700;
    color: #ff6600;
}
.rs-counter .title {
    font-size: 15px;
    margin-top: 8px;
    color: #333;
}

/* ================== VIDEO ================== */
.video-img-part {
    position: relative;
    display: inline-block;
}
.video-img-part img {
    border-radius: 14px;
    max-width: 100%;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}
.play-btn {
    position: absolute;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    width: 70px; height: 70px;
    background: rgba(255, 102, 0, 0.9);
    border-radius: 50%;
    display: flex; 
    align-items: center; 
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}
.play-btn i {
    font-size: 28px;
    color: #fff;
    margin-left: 4px;
}
.play-btn:hover {
    background: #ff6600;
    transform: translate(-50%, -50%) scale(1.1);
}

/* ================== TEAM ================== */
.team-item {
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 5px 18px rgba(0,0,0,0.06);
    transition: 0.35s ease;
}
.team-item:hover {
    transform: translateY(-7px);
    box-shadow: 0 10px 24px rgba(0,0,0,0.12);
}
.team-item img {
    width: 100%;
    display: block;
}
.team-item .content-part, 
.team-item .content {
    padding: 18px;
    text-align: center;
}
.team-item h6 {
    font-size: 18px;
    font-weight: 600;
    color: #222;
    margin-bottom: 6px;
    transition: 0.3s ease;
}
.team-item h6:hover {
    color: #ff6600;
}
.team-item span {
    font-size: 14px;
    color: #777;
    display: block;
    margin-bottom: 10px;
}
.team-item .social-style-one a {
    display: inline-block;
    margin: 0 5px;
    font-size: 15px;
    color: #ff6600;
    transition: 0.3s ease;
}
.team-item .social-style-one a:hover {
    color: #222;
    transform: scale(1.15);
}

/* ================== TESTIMONIAL ================== */
.rs-testimonial .testi-item {
    background: #fff;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 5px 18px rgba(0,0,0,0.06);
}
.rs-testimonial .user-info img {
    border-radius: 50%;
    margin-bottom: 12px;
}
.rs-testimonial .ratings li {
    display: inline-block;
    color: #ffcc00;
}

/* ================== BLOG ================== */
#rs-blog .blog-item {
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
    transition: 0.35s ease;
    box-shadow: 0 5px 15px rgba(0,0,0,0.06);
}
#rs-blog .blog-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 24px rgba(0,0,0,0.12);
}
#rs-blog .blog-meta {
    font-size: 13px;
    margin-bottom: 10px;
    color: #888;
}
#rs-blog .title a {
    font-size: 18px;
    color: #222;
    font-weight: 600;
    transition: 0.3s ease;
}
#rs-blog .title a:hover {
    color: #ff6600;
}
#rs-blog .btn-part a {
    color: #ff6600;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s ease;
}
#rs-blog .btn-part a:hover {
    color: #e05500;
}

/* ================== NEWSLETTER ================== */
.rs-newsletter {
    background: linear-gradient(135deg, #ff6600, #ff8533);
    padding: 55px 30px;
    border-radius: 16px;
    color: #fff;
    text-align: center;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
}
.rs-newsletter h2 {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 15px;
}
.rs-newsletter .newsletter-form {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
}
.rs-newsletter input[type="email"] {
    padding: 12px 15px;
    border: none;
    border-radius: 6px;
    flex: 1;
    max-width: 350px;
    outline: none;
    box-shadow: inset 0 2px 6px rgba(0,0,0,0.08);
}
.rs-newsletter button {
    background: #fff;
    color: #ff6600;
    border: none;
    padding: 12px 26px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
}
.rs-newsletter button:hover {
    background: #222;
    color: #fff;
}

/* ================== EVENTS SHORT ================== */
.events-short {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}
.events-short .date-part {
    min-width: 80px;
    padding: 10px 15px;
    text-align: center;
    border-radius: 8px;
    color: #333;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
.events-short .date-part .month {
    font-size: 14px;
    color: #555;
    display: block;
    margin-bottom: 2px;
}
.events-short .date-part .date {
    font-size: 28px;
    font-weight: 700;
    color: #0099cc; /* màu số */
}
.events-short .content-part {
    flex: 1;
}
.events-short .content-part .categorie {
    font-size: 14px;
    color: #666;
    margin-bottom: 5px;
}
.events-short .content-part .categorie a {
    color: #333;
    text-decoration: none;
    font-weight: 500;
}
.events-short .content-part .title a {
    font-size: 17px;
    font-weight: 600;
    color: #111;
    text-decoration: none;
    transition: 0.3s ease;
}
.events-short .content-part .title a:hover {
    color: #ff6600;
}

/* ================== BG COLORS ================== */
.bgc1 { background: #d6f0fa; }  /* xanh nhạt */
.bgc2 { background: #e8daf5; }  /* tím nhạt */
.bgc3 { background: #f7f5d9; }  /* vàng nhạt */
.bgc4 { background: #f5dddd; }  /* hồng nhạt */

</style>


            <!-- Counter Section Start -->
            <div id="rs-about" class="rs-about style3 pt-100 md-pt-70">
                <div class="container">
                    <div class="row y-middle">
                        <div class="col-lg-4 lg-pr-0 md-mb-30">
                            <div class="about-intro">
                                <div class="sec-title">
                                    <div class="sub-title orange">About Us</div>
                                    <h2 class="title mb-21">The End Result of All True Learning</h2>
                                    <div class="desc big">The key to success is to appreciate how people learn, understand the thought process that goes into instructional design, what works well, and a range of differen</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8 pl-83 md-pl-15">
                            <div class="row rs-counter couter-area">
                                <div class="col-md-4 sm-mb-30">
                                    <div class="counter-item one">
                                        <img class="count-img" src="assets/images/icon/1.png" alt="">
                                        <h2 class="number rs-count kplus">2</h2>
                                        <h4 class="title mb-0">Students</h4>
                                    </div>
                                </div>
                                <div class="col-md-4 sm-mb-30">
                                    <div class="counter-item two">
                                        <img class="count-img" src="assets/images/icon/2.png" alt="">
                                        <h2 class="number rs-count">3.50</h2>
                                        <h4 class="title mb-0">Average CGPA</h4>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="counter-item three">
                                        <img class="count-img" src="assets/images/icon/3.png" alt="">
                                        <h2 class="number rs-count percent">95</h2>
                                        <h4 class="title mb-0">Graduates</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Counter Section End -->

            <!-- About Section Start -->
          <div id="rs-about-video" class="rs-about-video pt-100 pb-100 md-pt-70 md-pb-70">
  <div class="container">
    <div class="video-img-part media-icon orange-color2">
      <!-- Thumbnail -->
      <img src="assets/images/video/video-bg.jpg" alt="Video Bg Image">

      <!-- Nút Play ở giữa -->
      <a class="play-btn" onclick="openVideo()">
        <i class="fa fa-play"></i>
      </a>
    </div>
  </div>
</div>

<!-- Popup Video -->
<div class="video-popup" id="videoPopup">
  <span class="close-btn" onclick="closeVideo()">&times;</span>
  <iframe id="videoFrame" src="" allow="autoplay; encrypted-media" allowfullscreen></iframe>
</div>

            <!-- About Section End -->

            <!-- Team Section Start -->
            <div id="rs-team" class="rs-team style1 inner-style orange-color pt-94 pb-100 md-pt-64 md-pb-70 gray-bg">
                <div class="container">
                    <div class="sec-title mb-50 md-mb-30 text-center">
                        <div class="sub-title orange">Instructor</div>
                        <h2 class="title mb-0">Expert Teachers</h2>
                    </div>
                    <div class="row">
                       <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                    <div class="team-item hover-content" 
                         data-aos="fade-up" 
                         data-aos-delay="50" 
                         data-aos-duration="1500" 
                         data-aos-offset="50">
                        <img src="assets/images/team/guide1.jpg" 
                             alt="" class="img-fluid">
                        <div class="content">
                            <h6>sadas</h6>
                            <span>ád</span>
                            <div class="social-style-one inner-content">
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                       <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                    <div class="team-item hover-content" 
                         data-aos="fade-up" 
                         data-aos-delay="50" 
                         data-aos-duration="1500" 
                         data-aos-offset="50">
                        <img src="assets/images/team/guide1.jpg" 
                             alt="" class="img-fluid">
                        <div class="content">
                            <h6></h6>
                            <span></span>
                            <div class="social-style-one inner-content">
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                       <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                    <div class="team-item hover-content" 
                         data-aos="fade-up" 
                         data-aos-delay="50" 
                         data-aos-duration="1500" 
                         data-aos-offset="50">
                        <img src="assets/images/team/guide1.jpg" 
                             alt="" class="img-fluid">
                        <div class="content">
                            <h6></h6>
                            <span></span>
                            <div class="social-style-one inner-content">
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                    <div class="team-item hover-content" 
                         data-aos="fade-up" 
                         data-aos-delay="50" 
                         data-aos-duration="1500" 
                         data-aos-offset="50">
                        <img src="assets/images/team/guide1.jpg" 
                             alt="" class="img-fluid">
                        <div class="content">
                            <h6></h6>
                            <span></span>
                            <div class="social-style-one inner-content">
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                        <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                    <div class="team-item hover-content" 
                         data-aos="fade-up" 
                         data-aos-delay="50" 
                         data-aos-duration="1500" 
                         data-aos-offset="50">
                        <img src="assets/images/team/guide1.jpg" 
                             alt="">
                        <div class="content">
                            <h6></h6>
                            <span></span>
                            <div class="social-style-one inner-content">
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                       <div class="col-xl-3 col-lg-4 col-sm-6 mb-4">
                    <div class="team-item hover-content" 
                         data-aos="fade-up" 
                         data-aos-delay="50" 
                         data-aos-duration="1500" 
                         data-aos-offset="50">
                        <img src="assets/images/team/guide1.jpg" 
                             alt="" class="img-fluid">
                        <div class="content">
                            <h6>sdfsd</h6>
                            <span>dsfds</span>
                            <div class="social-style-one inner-content">
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                    </div>
                </div>
            </div>
            <!-- Team Section End -->            

            <!-- Testimonial Section Start -->
            <div class="rs-testimonial style3 orange-color pt-90 md-pt-70">
                <div class="container">
                    <div class="sec-title mb-60 md-mb-30 text-center">
                        <div class="sub-title orange">Student Reviews</div>
                        <h2 class="title mb-0">What Our Students Says</h2>
                    </div>
                    <div class="rs-carousel owl-carousel" data-loop="true" data-items="2" data-margin="30" data-autoplay="true" data-hoverpause="true" data-autoplay-timeout="5000" data-smart-speed="800" data-dots="true" data-nav="false" data-nav-speed="false" data-center-mode="false" data-mobile-device="1" data-mobile-device-nav="false" data-mobile-device-dots="false" data-ipad-device="2" data-ipad-device-nav="false" data-ipad-device-dots="false" data-ipad-device2="2" data-ipad-device-nav2="false" data-ipad-device-dots2="false" data-md-device="2" data-md-device-nav="false" data-md-device-dots="true">
                        <div class="testi-item">
                            <div class="row y-middle no-gutter">
                                <div class="col-md-4">
                                    <div class="user-info">
                                        <img src="assets/images/icon/1-1.png" alt="">
                                        <h4 class="name">Saiko Najran</h4>
                                        <span class="designation">Student</span>
                                        <ul class="ratings">
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="desc">The charms of pleasure of the moment so blinded by desire that they cannot foresee the pain and trouble that are bound ensue and equal blame belongs to those who fail in their duty.</div>
                                </div>
                            </div>
                        </div>
                        <div class="testi-item">
                            <div class="row y-middle no-gutter">
                                <div class="col-md-4">
                                    <div class="user-info">
                                        <img src="assets/images/icon/1-1.png" alt="">
                                        <h4 class="name">Saiko Najran</h4>
                                        <span class="designation">Student</span>
                                        <ul class="ratings">
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="desc">The charms of pleasure of the moment so blinded by desire that they cannot foresee the pain and trouble that are bound ensue and equal blame belongs to those who fail in their duty.</div>
                                </div>
                            </div>
                        </div>
                        <div class="testi-item">
                            <div class="row y-middle no-gutter">
                                <div class="col-md-4">
                                    <div class="user-info">
                                        <img src="assets/images/icon/1-1.png" alt="">
                                        <h4 class="name">Saiko Najran</h4>
                                        <span class="designation">Student</span>
                                        <ul class="ratings">
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="desc">The charms of pleasure of the moment so blinded by desire that they cannot foresee the pain and trouble that are bound ensue and equal blame belongs to those who fail in their duty.</div>
                                </div>
                            </div>
                        </div>
                        <div class="testi-item">
                            <div class="row y-middle no-gutter">
                                <div class="col-md-4">
                                    <div class="user-info">
                                        <img src="assets/images/icon/1-1.png" alt="">
                                        <h4 class="name">Saiko Najran</h4>
                                        <span class="designation">Student</span>
                                        <ul class="ratings">
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="desc">The charms of pleasure of the moment so blinded by desire that they cannot foresee the pain and trouble that are bound ensue and equal blame belongs to those who fail in their duty.</div>
                                </div>
                            </div>
                        </div>
                        <div class="testi-item">
                            <div class="row y-middle no-gutter">
                                <div class="col-md-4">
                                    <div class="user-info">
                                        <img src="assets/images/icon/1-1.png" alt="">
                                        <h4 class="name">Saiko Najran</h4>
                                        <span class="designation">Student</span>
                                        <ul class="ratings">
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="desc">The charms of pleasure of the moment so blinded by desire that they cannot foresee the pain and trouble that are bound ensue and equal blame belongs to those who fail in their duty.</div>
                                </div>
                            </div>
                        </div>
                        <div class="testi-item">
                            <div class="row y-middle no-gutter">
                                <div class="col-md-4">
                                    <div class="user-info">
                                        <img src="assets/images/icon/1-1.png" alt="">
                                        <h4 class="name">Saiko Najran</h4>
                                        <span class="designation">Student</span>
                                        <ul class="ratings">
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="desc">The charms of pleasure of the moment so blinded by desire that they cannot foresee the pain and trouble that are bound ensue and equal blame belongs to those who fail in their duty.</div>
                                </div>
                            </div>
                        </div>
                        <div class="testi-item">
                            <div class="row y-middle no-gutter">
                                <div class="col-md-4">
                                    <div class="user-info">
                                        <img src="assets/images/icon/1-1.png" alt="">
                                        <h4 class="name">Saiko Najran</h4>
                                        <span class="designation">Student</span>
                                        <ul class="ratings">
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="desc">The charms of pleasure of the moment so blinded by desire that they cannot foresee the pain and trouble that are bound ensue and equal blame belongs to those who fail in their duty.</div>
                                </div>
                            </div>
                        </div>
                        <div class="testi-item">
                            <div class="row y-middle no-gutter">
                                <div class="col-md-4">
                                    <div class="user-info">
                                        <img src="assets/images/icon/1-1.png" alt="">
                                        <h4 class="name">Saiko Najran</h4>
                                        <span class="designation">Student</span>
                                        <ul class="ratings">
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="desc">The charms of pleasure of the moment so blinded by desire that they cannot foresee the pain and trouble that are bound ensue and equal blame belongs to those who fail in their duty.</div>
                                </div>
                            </div>
                        </div>
                        <div class="testi-item">
                            <div class="row y-middle no-gutter">
                                <div class="col-md-4">
                                    <div class="user-info">
                                        <img src="assets/images/icon/1-1.png" alt="">
                                        <h4 class="name">Saiko Najran</h4>
                                        <span class="designation">Student</span>
                                        <ul class="ratings">
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="desc">The charms of pleasure of the moment so blinded by desire that they cannot foresee the pain and trouble that are bound ensue and equal blame belongs to those who fail in their duty.</div>
                                </div>
                            </div>
                        </div>
                        <div class="testi-item">
                            <div class="row y-middle no-gutter">
                                <div class="col-md-4">
                                    <div class="user-info">
                                        <img src="assets/images/icon/1-1.png" alt="">
                                        <h4 class="name">Saiko Najran</h4>
                                        <span class="designation">Student</span>
                                        <ul class="ratings">
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                            <li><i class="fa fa-star"></i></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="desc">The charms of pleasure of the moment so blinded by desire that they cannot foresee the pain and trouble that are bound ensue and equal blame belongs to those who fail in their duty.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Testimonial Section End -->

            <!-- Blog Section Start -->
            <div id="rs-blog" class="rs-blog orange-color style1 modify1 pt-85 pb-100 md-pt-70 md-pb-70">
                <div class="container">
                    <div class="sec-title mb-60 md-mb-30 text-center">
                        <div class="sub-title orange">News Update </div>
                        <h2 class="title mb-0">Latest News & Events</h2>
                    </div>
                    <div class="row">
                        <div class="col-lg-7 pr-60 md-pr-15 md-mb-30">
                            <div class="row no-gutter white-bg blog-item mb-35">
                                <div class="col-md-6">
                                    <div class="image-part">
                                        <a href="#"><img src="assets/images/icon/1.jpg" alt=""></a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="blog-content">
                                        <ul class="blog-meta">
                                            <li><i class="fa fa-user-o"></i> Admin</li>
                                            <li><i class="fa fa-calendar"></i>June 15, 2019</li>
                                        </ul>
                                        <h3 class="title"><a href="blog-single.html">Modern School The Lovely Valley Team Work</a></h3>
                                        <div class="btn-part">
                                            <a class="readon-arrow" href="#">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row no-gutter white-bg blog-item">
                                <div class="col-md-6 order-last">
                                    <div class="image-part">
                                        <a href="#"><img src="assets/images/icon/1.jpg" alt=""></a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="blog-content">
                                        <ul class="blog-meta">
                                            <li><i class="fa fa-user-o"></i> Admin</li>
                                            <li><i class="fa fa-calendar"></i>June 15, 2019</li>
                                        </ul>
                                        <h3 class="title"><a href="blog-single.html">High School Program Starting Soon 2021</a></h3>
                                        <div class="btn-part">
                                            <a class="readon-arrow" href="#">Read More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 lg-pl-0">
                            <div class="events-short mb-28">
                                <div class="date-part bgc1">
                                    <span class="month">June</span>
                                    <div class="date">20</div>
                                </div>
                                <div class="content-part">
                                    <div class="categorie">
                                        <a href="#">Math</a> & <a href="#">English</a>
                                    </div>
                                    <h4 class="title mb-0"><a href="blog-single.html">Educational Technology and Mobile Accessories Learning</a></h4>
                                </div>
                            </div>
                            <div class="events-short mb-28">
                                <div class="date-part bgc2">
                                    <span class="month">June</span>
                                    <div class="date">21</div>
                                </div>
                                <div class="content-part">
                                    <div class="categorie">
                                        <a href="#">Math</a> & <a href="#">English</a>
                                    </div>
                                    <h4 class="title mb-0"><a href="blog-single.html">Educational Technology and Mobile Accessories Learning</a></h4>
                                </div>
                            </div>
                            <div class="events-short mb-28">
                                <div class="date-part bgc3">
                                    <span class="month">June</span>
                                    <div class="date">22</div>
                                </div>
                                <div class="content-part">
                                    <div class="categorie">
                                        <a href="#">Math</a> & <a href="#">English</a>
                                    </div>
                                    <h4 class="title mb-0"><a href="blog-single.html">Educational Technology and Mobile Accessories Learning</a></h4>
                                </div>
                            </div>
                            <div class="events-short">
                                <div class="date-part bgc4">
                                    <span class="month">June</span>
                                    <div class="date">23</div>
                                </div>
                                <div class="content-part">
                                    <div class="categorie">
                                        <a href="#">Math</a> & <a href="#">English</a>
                                    </div>
                                    <h4 class="title mb-0"><a href="blog-single.html">Educational Technology and Mobile Accessories Learning</a></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Blog Section End -->

            <!-- Newsletter section start -->
          
            <!-- Newsletter section end -->
        </div> 
        <!-- Main content End --> 

      <script>
function openVideo() {
  document.getElementById("videoPopup").classList.add("active");
  document.getElementById("videoFrame").src = "https://www.youtube.com/embed/atMUy_bPoQI?autoplay=1";
}

function closeVideo() {
  document.getElementById("videoPopup").classList.remove("active");
  document.getElementById("videoFrame").src = "";
}
</script>
      
		@include('clients.blocks.footer')