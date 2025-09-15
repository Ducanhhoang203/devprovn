@include('clients.blocks.header')
<style>
	/* ================== RESET ================== */
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    color: #333;
    background: #fff;
    line-height: 1.6;
}
/* Tabs About Section */
.about-left {
  display: flex;
  align-items: flex-start;
  gap: 20px;
}

.about-left img {
  width: 50%;
  border-radius: 10px;
}

/* Tabs list */
.about-tabs {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.about-tabs .nav-link {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 18px;
  border-radius: 10px;
  background: #0b1a2c;
  color: #fff;
  font-weight: 600;
  transition: 0.3s;
}

.about-tabs .nav-link.active {
  background: #ff6600;
}

.about-tabs .nav-link:hover {
  background: #ff8533;
  transform: translateX(5px);
}


/* ================== SECTION TITLE ================== */
.sec-title .sub-title {
    font-size: 15px;
    font-weight: 600;
    color: #ff6600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 10px;
}
.sec-title .title {
    font-size: 32px;
    font-weight: 700;
    color: #222;
    margin-bottom: 20px;
    position: relative;
}
.sec-title .title::after {
    content: '';
    display: block;
    width: 60px;
    height: 3px;
    background: #ff6600;
    margin-top: 8px;
    border-radius: 2px;
    transition: width 0.4s ease-in-out;
}
.sec-title:hover .title::after {
    width: 100px;
}

/* ================== ABOUT ================== */
#rs-about {
    background: #fff;
}
#rs-about .img-part img {
    width: 100%;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    transition: transform 0.5s ease;
}
#rs-about .img-part img:hover {
    transform: scale(1.05);
}
#rs-about .bold-text {
    font-size: 16px;
    font-weight: 600;
    color: #555;
}
#rs-about .desc {
    color: #666;
    font-size: 15px;
}

/* ================== CTA ================== */
.rs-cta {
    background: linear-gradient(135deg, #ff6600, #ff944d);
    color: #fff;
    border-radius: 15px;
    overflow: hidden;
}
.rs-cta .video-wrap a {
    display: flex;
    align-items: center;
    gap: 12px;
    color: #fff;
    font-size: 20px;
    text-decoration: none;
    font-weight: 600;
    transition: transform 0.3s ease;
}
.rs-cta .video-wrap a:hover {
    transform: translateX(10px);
}
.rs-cta .video-wrap i {
    font-size: 28px;
    border: 2px solid #fff;
   
    padding: 10px;
    transition: all 0.4s ease;
}
.rs-cta .video-wrap a:hover i {
    background: #fff;
    color: #ff6600;
}
.rs-cta .btn-part .readon2 {
    display: inline-block;
    padding: 12px 28px;
    border-radius: 30px;
    background: #fff;
    color: #ff6600;
    font-weight: 600;
    transition: all 0.4s ease;
}
.rs-cta .btn-part .readon2:hover {
    background: #222;
    color: #fff;
}

/* ================== COUNTER ================== */
/* Container chung */
.rs-counter .counter-item {
    position: relative; /* tạo context cho số */
    text-align: center;
}

/* Background image */
.rs-counter .counter-bg img {
    width: 100%;
    display: block;
}

/* Text (số + tiêu đề) căn giữa ảnh */
.rs-counter .counter-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

/* Số (counter) */
.rs-counter .counter-text .rs-count {
    font-size: 28px; /* nhỏ hơn mặc định */
    font-weight: 700;
    color: #ff6600; /* màu nổi bật */
    margin: 0;
}

/* Nếu muốn thêm K+ hay % */
.rs-counter .counter-text .rs-count.kplus::after {
    content: '+';
    font-size: 28px;
    margin-left: 2px;
}

.rs-counter .counter-text .rs-count.percent::after {
    content: '%';
    font-size: 28px;
    margin-left: 2px;
}

/* Tiêu đề nhỏ gọn */
.rs-counter .counter-text .title {
    font-size: 16px;
    font-weight: 500;
    margin-top: 5px;
    color: #333;
}


/* ================== TABS (About History) ================== */
/* ========== ABOUT TABS (History, Mission, Admin) ========== */
/* Container cho ảnh và tabs */
.img-part {
    position: relative;
}

/* Bọc cả ảnh và tabs */
.img-part {
   display: flex;              /* Đặt ảnh và menu cạnh nhau */
    align-items: flex-start;    /* Căn đỉnh */
    gap: 20px;     
}

.img-part img {
    max-width: 50%;             /* Ảnh chiếm 50% */
    height: auto;
    border-radius: 8px;
}

/* Ảnh chiếm bên trái */


/* Tabs nằm bên phải ảnh */
.histort-part {
    list-style: none;
    padding: 0;
    margin: 0;
   
}

/* Style cho từng tab */
.histort-part .nav-link {
     display: block;
    margin-bottom: 15px;
    padding: 15px 20px;
    border-radius: 10px;
    background: #0b1a2c;
    color: #fff;
    font-weight: 600;
    transition: 0.3s;
}

/* Icon trong tab */
.histort-part .nav-link .icon-part {
    font-size: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Tab active */
.histort-part .nav-link.active {
    background: #ff6600;
    color: #fff;
}

/* Hover */
.histort-part .nav-link:hover {
    background: #ff8533;
    transform: translateX(5px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}



/* ================== TEAM ================== */
#rs-team {
    background: #fff7f2;
}
.team-item {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    transition: transform 0.4s ease;
}
.team-item:hover {
    transform: translateY(-10px);
}
.team-item img {
    width: 100%;
    transition: transform 0.5s ease;
}
.team-item:hover img {
    transform: scale(1.05);
}
.team-item .content-part {
    padding: 20px;
    text-align: center;
    background: #fff;
}
.team-item .name {
    font-size: 18px;
    font-weight: 700;
    color: #222;
}
.team-item .designation {
    font-size: 14px;
    color: #ff6600;
    margin-bottom: 10px;
}
.team-item .social-links {
    display: flex;
    justify-content: center;
    gap: 12px;
}
.team-item .social-links a {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #ff6600;
    color: #fff;
    width: 32px;
    height: 32px;

    transition: all 0.4s ease;
}
.team-item .social-links a:hover {
    background: #222;
}

/* ================== TESTIMONIAL ================== */
.rs-testimonial {
    background: #f9f9f9;
}
.testi-wrap {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
    border-radius: 12px;
    padding: 20px;
    background: #fff;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}
.testi-wrap:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
.testi-wrap .img-part img {
    width: 200px;
    height: 150px;
    border: 2px solid #ff6600;
}

.testi-wrap .desc {
    font-size: 15px;
    color: #555;
    font-style: italic;
    margin-bottom: 8px;
}
.testi-wrap .name {
    font-size: 16px;
    font-weight: 700;
    color: #222;
}
.testi-wrap .designation {
    font-size: 14px;
    color: #ff6600;
}
.rs-about-video .video-img-part {
    position: relative; /* tạo context cho nút play */
    text-align: center;
}

.rs-about-video .video-img-part img {
    width: 100%;
    display: block;
}

.rs-about-video .video-img-part .popup-videos {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 60px; /* kích thước icon */
    color: #ff6600; /* màu cam nổi bật */
    background: rgba(255,255,255,0.2); /* nền mờ cho nút */
    width: 120px;
    height: 120px;
    line-height: 80px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    transition: all 0.3s ease;
}

.rs-about-video .video-img-part .popup-videos:hover {
    background: rgba(255,102,0,0.8);
    color: #fff;
    transform: translate(-50%, -50%) scale(1.1);
}

</style>

   <!-- Canvas Menu start -->
         

			<!-- About Section Start -->
			<div id="rs-about" class="rs-about style1 pt-100 pb-100 md-pt-70 md-pb-70">
				<div class="container">
					<div class="row align-items-center">
						<div class="col-lg-6 order-last padding-0 md-pl-15 md-pr-15 md-mb-30">
							<div class="img-part">
								<img class="" src="assets/images/icon/about2.png" alt="About Image">
							</div>
						</div>
						<div class="col-lg-6 pr-70 md-pr-15">
							<div class="sec-title">
								<div class="sub-title orange">About Educavo</div>
								<h2 class="title mb-17">Welcome to The Educavo Online Learning</h2>
								<div class="bold-text mb-22">Recogizing the need is the primary than we expected Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sint ipsa voluptatibus,</div>
								<div class="desc">Lorem ipsum dolor sit amet, consectetur adipisic ing elit, sed eius to mod tempors incididunt ut labore et dolore magna this aliqua  enims ad minim. Lorem ipsum dolor sit amet, consectetur adipisic ing elit, sed eius to mod tempor. Lorem ipsum dolor sit amet</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- About Section End -->

			<!-- CTA Section Start -->
			   <div id="rs-about-video" class="rs-about-video pt-100 pb-100 md-pt-70 md-pb-70">
                <div class="container">
                    <div class="video-img-part media-icon orange-color2">
                        <img src="assets/images/icon/about-video-bg-orange.png" alt="Video Bg Image">
                        <a class="popup-videos" href="https://www.youtube.com/watch?v=atMUy_bPoQI">
                            <i class="fa fa-play"> Video giới thiệu</i>
                        </a>
                    </div>
                </div>
            </div>
			<!-- CTA Section End -->

			<!-- Counter Section Start -->
			<div id="rs-counter" class="rs-counter style2-about pt-100 md-pt-70">
				<div class="container">
					<div class="row couter-area">
						<div class="col-md-4 sm-mb-30">
							<div class="counter-item text-center">
								<div class="counter-bg">
									<img src="assets/images/icon/bg.png" alt="Counter Image">
								</div>
								<div class="counter-text">
									<h2 class="rs-count kplus">2</h2>
									<h4 class="title mb-0">Students</h4>
								</div>
							</div>
						</div>
						<div class="col-md-4 sm-mb-30">
							<div class="counter-item text-center">
								<div class="counter-bg">
									<img src="assets/images/icon/bg2.png" alt="Counter Image">
								</div>
								<div class="counter-text">
									<h2 class="rs-count">3.50</h2>
									<h4 class="title mb-0">Average CGPA</h4>
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<div class="counter-item text-center">
								<div class="counter-bg">
									<img src="assets/images/icon/bg3.png" alt="Counter Image">
								</div>
								<div class="counter-text">
									<h2 class="rs-count percent">95</h2>
									<h4 class="title mb-0">Graduates</h4>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- Counter Section End -->

		<!-- About Section Start -->
<div class="rs-about style1 pt-100 pb-100 md-pt-70 md-pb-70">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Cột trái: Ảnh + Tabs -->
      <div class="col-lg-6 md-mb-30">
        <div class="about-left">
          <!-- Ảnh -->
          <img src="assets/images/icon/history.png" alt="About Image">

          <!-- Tabs -->
          <ul class="nav nav-tabs about-tabs" id="aboutTab" role="tablist">
            <li class="nav-item">
              <a class="nav-link active" id="history-tab" data-toggle="tab" href="#history" role="tab"> 
                <i class="flaticon-banknote"></i> History
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="mission-tab" data-toggle="tab" href="#mission" role="tab"> 
                <i class="flaticon-flower"></i> Mission & Vision
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="admin-tab" data-toggle="tab" href="#admin" role="tab"> 
                <i class="flaticon-analysis"></i> Administration
              </a>
            </li>
          </ul>
        </div>
      </div>

      <!-- Cột phải: Nội dung Tab -->
      <div class="col-lg-6">
        <div class="tab-content" id="aboutTabContent">

          <!-- History -->
          <div class="tab-pane fade show active" id="history" role="tabpanel" aria-labelledby="history-tab">
            <h2 class="title">Educavo History</h2>
            <p>At vero eos et accusamus et iusto odio dignissimos...</p>
            <img src="assets/images/icon/tab1.jpg" alt="Tab Image" class="img-fluid">
          </div>

          <!-- Mission -->
          <div class="tab-pane fade" id="mission" role="tabpanel" aria-labelledby="mission-tab">
            <h2 class="title">Educavo Mission</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit...</p>
            <img src="assets/images/about/tab2.jpg" alt="Tab Image" class="img-fluid">
          </div>

          <!-- Administration -->
          <div class="tab-pane fade" id="admin" role="tabpanel" aria-labelledby="admin-tab">
            <h2 class="title">Educavo Administration</h2>
            <p>Sed ut perspiciatis unde omnis iste natus error sit...</p>
            <img src="assets/images/about/tab3.jpg" alt="Tab Image" class="img-fluid">
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- About Section End -->


			<!-- Team Section Start -->
			<div id="rs-team" class="rs-team style1 orange-color pt-94 pb-100 md-pt-64 md-pb-70 gray-bg">
				<div class="container">
					<div class="sec-title mb-50 md-mb-30">
							<div class="sub-title orange">Instructor</div>
							<h2 class="title mb-0">Expert Teachers</h2>
					</div>
					<div class="rs-carousel owl-carousel nav-style2 orange-color" data-loop="true" data-items="3" data-margin="30" data-autoplay="true" data-hoverpause="true" data-autoplay-timeout="5000" data-smart-speed="800" data-dots="false" data-nav="true" data-nav-speed="false" data-center-mode="false" data-mobile-device="1" data-mobile-device-nav="false" data-mobile-device-dots="false" data-ipad-device="2" data-ipad-device-nav="false" data-ipad-device-dots="false" data-ipad-device2="2" data-ipad-device-nav2="false" data-ipad-device-dots2="false" data-md-device="3" data-md-device-nav="true" data-md-device-dots="false">
						
					<div class="row justify-content-center">
      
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
     
        </div>
                	
                			
					</div>
				</div>
			</div>
			<!-- Team Section End -->           

			<!-- Testimonial Section Start -->
			<div class="rs-testimonial style2 pt-100 pb-100 md-pt-70 md-pb-70">
				<div class="container">
					<div class="row">
						<div class="col-lg-5 pr-90 md-pr-15 md-mb-30">
							<div class="donation-part">
								<img src="assets/images/icon/1-c.jpg" alt="">
								<h3 class="title mb-10">Donation helps us</h3>
								<div class="desc mb-38">Lorem ipsum dolor sit amet, consectetur adipisic ing elit, sed eius to mod tempors incididunt ut labore et dolore magna this aliqua  enims ad minim.</div>
								<div class="btn-part">
										<a class="readon2 orange" href="#">Become a donor</a>
								</div>
							</div>
						</div>
						<div class="col-lg-7 lg-pl-0 ml--15 md-ml-0">
							<div class="testi-wrap mb-50">
								<div class="img-part">
									<img src="assets/images/icon/1-c1.jpg" alt="">
								</div>
								<div class="content-part new-content pt-12">
									<div class="desc">Education is the passport to the future for tomorrow belongs to those who prepare for it today</div>
									<div class="info">
										<h5 class="name">Mahadi mansura</h5>
										<div class="designation">Head Teacher</div>
									</div>
								</div>
							</div>
							<div class="testi-wrap">
								<div class="img-part">
									<img src="assets/images/icon/1-c2.jpg" alt="">
								</div>
								<div class="content-part new-content pt-12">
									<div class="desc">Education is the passport to the future for tomorrow belongs to those who prepare for it today</div>
									<div class="info">
										<h5 class="name">Jonathon Lary</h5>
										<div class="designation">Math Teacher</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- Testimonial Section End -->

			<!-- Partner Start -->
			<div class="rs-partner pb-100 md-pb-70">
				<div class="container">
					<div class="rs-carousel owl-carousel" data-loop="true" data-items="5" data-margin="30" data-autoplay="true" data-hoverpause="true" data-autoplay-timeout="5000" data-smart-speed="800" data-dots="false" data-nav="true" data-nav-speed="false" data-center-mode="false" data-mobile-device="1" data-mobile-device-nav="false" data-mobile-device-dots="false" data-ipad-device="2" data-ipad-device-nav="false" data-ipad-device-dots="false" data-ipad-device2="2" data-ipad-device-nav2="false" data-ipad-device-dots2="false" data-md-device="5" data-md-device-nav="true" data-md-device-dots="false">
    						<div class="partner-item">
    							<a href="#"><img src="assets/images/partner/1.png" alt=""></a>
    						</div>
    						<div class="partner-item">
    							<a href="#"><img src="assets/images/partner/2.png" alt=""></a>
    						</div>
    						<div class="partner-item">
    							<a href="#"><img src="assets/images/partner/3.png" alt=""></a>
    						</div>
    						<div class="partner-item">
    							<a href="#"><img src="assets/images/partner/4.png" alt=""></a>
    						</div>
					</div>
				</div> 
			</div>
			<!-- Testimonial Section End -->

		@include('clients.blocks.footer')
	<!-- jQuery (chỉ dùng 1 bản, không lặp lại) -->


<!-- Magnific Popup -->




