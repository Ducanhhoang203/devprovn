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
  width: 85%;
  border-radius: 10px;
}

/* Tabs list */
.about-tabs {
  display: flex;
  flex-direction: column;
  width: 250px; /* khung menu */
  padding: 0;
  margin: 0;
  margin-top: 15%;
  list-style: none;
}

.about-tabs .nav-item {
    margin-top: 13%;
  width: 100%;
}

.about-tabs .nav-link {
  width: 100%;
  height: 60px; /* cùng chiều cao */
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 12px;
  padding: 0 20px;
  font-size: 16px;
  font-weight: 600;
  border-radius: 10px;
  background: #0b1a2c;
  color: #fff;
  margin-bottom: 15px;
  transition: all 0.3s ease;
  box-sizing: border-box;
}

.about-tabs .nav-link i {
  font-size: 20px;
}

.about-tabs .nav-link.active {
  background: #ff6600;
  color: #fff;
}

.about-tabs .nav-link:hover {
  background: #ff8533;
  transform: translateX(8px);
  box-shadow: 0 6px 18px rgba(0,0,0,0.2);
  text-decoration: none;
}



/* Căn dọc giữa cột trái */
.col-lg-3.d-flex {
  flex-direction: column;
  justify-content: center; /* căn giữa dọc */
  height: 100%;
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
    max-width: 100%;             /* Ảnh chiếm 50% */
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
/* ================== TESTIMONIAL & DONATION ================== */
.rs-testimonial {
    background: #f9f9f9;
    padding-top: 100px;
    padding-bottom: 100px;
}

.donation-part {
    text-align: center;
    padding: 30px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.donation-part:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
}

.donation-part img {
    width: 100%;
    max-width: 300px;  /* ảnh lớn hơn */
    border-radius: 15px;
    margin-bottom: 20px;
}

.donation-part .title {
    font-size: 24px;
    font-weight: 700;
    color: #ff6600;
    margin-bottom: 15px;
}

.donation-part .desc {
    font-size: 15px;
    color: #555;
    margin-bottom: 20px;
}

.donation-part .btn-part .readon2 {
    display: inline-block;
    padding: 12px 28px;
    border-radius: 30px;
    background: #ff6600;
    color: #fff;
    font-weight: 600;
    transition: all 0.3s ease;
}

.donation-part .btn-part .readon2:hover {
    background: #222;
    color: #fff;
}
/* Testimonial single item */
/* Container testimonial */
.testi-wrap {
    display: flex;
    align-items: center;
    gap: 30px; /* tăng khoảng cách giữa ảnh và nội dung */
    padding: 25px 20px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.testi-wrap:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.12);
}

/* Ảnh */
.testi-wrap .img-part {
    flex-shrink: 0;
    width: 180px;  /* tăng kích thước ảnh */
    height: 240px; /* giữ chiều cao tự nhiên */
}

.testi-wrap .img-part img {
    width: 100%;
    height: 100%;
     /* giữ tỉ lệ ảnh */
 /* bo góc nhẹ */
    border: 3px solid #ff6600; /* viền cam nổi bật */
  
}



/* Nội dung bên phải */
.testi-wrap .content-part {
    flex: 1;
}

.testi-wrap .content-part .desc {
    font-size: 16px;
    color: #555;
    font-style: italic;
    margin-bottom: 12px;
}

.testi-wrap .content-part .info .name {
    font-size: 18px;
    font-weight: 700;
    color: #222;
}

.testi-wrap .content-part .info .designation {
    font-size: 14px;
    color: #ff6600;
}

/* Responsive */
@media (max-width: 991px) {
    .testi-wrap {
        
        text-align: center;
    }
    .testi-wrap .img-part {
        width: 220px;
        height: 300px;
        margin-bottom: 15px;
    }
}
.image-container {
  position: relative;
  display: inline-block;
  width: 100%;
}

.image-container img {
  width: 100%;
  height: auto;
  display: block;
}

/* Menu Tabs */
.about-tabs {
  position: absolute;
  top: 50%;             /* căn giữa dọc theo ảnh */
  left: 86%;           /* khoảng cách từ mép trái */
  transform: translateY(-50%);
  display: flex;
  flex-direction: column;
  gap: 20px;
  list-style: none;
  padding: 0;
  margin: 0;
}

.about-tabs .nav-link {
  width: 220px;
  height: 90px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  gap: 8px;
  border-radius: 10px;
  background: #0b1a2c;
  color: #fff;
  font-weight: 600;
  font-size: 16px;
  transition: 0.3s;
  text-align: center;
}

.about-tabs .nav-link i {
  font-size: 26px;
}

.about-tabs .nav-link.active {
  background: #ff5722;
}

.about-tabs .nav-link:hover {
  background: #ff784e;
  transform: scale(1.05);
  box-shadow: 0 6px 18px rgba(0,0,0,0.25);
  text-decoration: none;
}

/* Responsive: trên mobile menu không đè lên ảnh nữa */
@media (max-width: 768px) {
  .about-tabs {
    position: static;
    transform: none;
    flex-direction: row;
    justify-content: center;
    margin-top: 20px;
  }

  .about-tabs .nav-link {
    width: auto;
    flex: 1;
    height: auto;
    padding: 15px;
    flex-direction: row;
    gap: 10px;
    font-size: 14px;
  }

  .about-tabs .nav-link i {
    font-size: 18px;
  }
}
.cs2{
    margin-left: 34%;
}
.rs-carousel.owl-carousel {
  display: flex;
  justify-content: center; /* căn giữa */
  align-items: center;
}

.rs-carousel .owl-stage-outer {
  overflow: hidden;
}

.rs-carousel .owl-stage {
  display: flex;
  justify-content: center; /* các item căn giữa */
  transition: transform 0.5s ease-in-out;
}

.rs-carousel .partner-item {
  flex: 0 0 auto;
  padding: 20px; /* tạo khoảng cách */
  text-align: center;
}

.rs-carousel .partner-item img {
  max-width: 160px;  /* logo to hơn */
  height: auto;
  transition: transform 0.3s ease;
}

.rs-carousel .partner-item img:hover {
  transform: scale(1.2); /* phóng to khi hover */
}


/* ================== TESTIMONIAL ================== */
/* Popup nền mờ */
.video-popup {
  display: none;
  position: fixed;
  z-index: 1000;
  inset: 0;
  background: rgba(0,0,0,0.85);
  justify-content: center;
  align-items: center;
  animation: fadeIn 0.3s ease forwards;
}

/* Hiệu ứng container video */
.video-popup-content {
  position: relative;
  width: 80%;
  max-width: 850px;
  background: #000;
  border-radius: 12px;
  overflow: hidden;
  transform: scale(0.8);
  opacity: 0;
  animation: zoomIn 0.3s ease forwards;
  box-shadow: 0 10px 40px rgba(0,0,0,0.5);
}

/* Khung video */
.video-popup iframe {
  width: 100%;
  height: 480px;
  display: block;
  border: none;
  border-radius: 12px;
}

/* Nút đóng tròn */
.video-popup .close {
  position: absolute;
  top: 12px;
  right: 12px;
  width: 38px;
  height: 38px;
  background: rgba(255,255,255,0.2);
  border-radius: 50%;
  font-size: 22px;
  font-weight: bold;
  color: #fff;
  text-align: center;
  line-height: 38px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.video-popup .close:hover {
  background: rgba(255,255,255,0.5);
  transform: rotate(90deg);
}

/* Hiệu ứng mở popup */
@keyframes fadeIn {
  from { background: rgba(0,0,0,0); }
  to   { background: rgba(0,0,0,0.85); }
}

@keyframes zoomIn {
  from { transform: scale(0.8); opacity: 0; }
  to   { transform: scale(1); opacity: 1; }
}
.video-img-part {
  position: relative;
  display: inline-block;
  overflow: hidden;
}

.video-img-part img {
  width: 100%;
  border-radius: 12px;
  transition: transform 0.4s ease;
}

.video-img-part:hover img {
  transform: scale(1.05);
}

/* Nút play overlay */
.video-img-part a {
  position: absolute;
  bottom: 20px;
  left: 20px;
  display: flex;
  align-items: center;
  padding: 10px 16px;
  background: rgba(0,0,0,0.6);
  border-radius: 50px;
  color: #fff;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.3s ease;
}

.video-img-part a i {
  font-size: 24px;
  margin-right: 8px;
  color: #ff5722;
}

.video-img-part a:hover {
  background: rgba(0,0,0,0.8);
  transform: translateY(-3px);
}
.readon2.orange {
  display: inline-block;
  background: linear-gradient(135deg, #ff5722, #ff784e);
  color: #fff;
  padding: 14px 32px;
  border-radius: 50px;
  font-weight: 600;
  font-size: 16px;
  letter-spacing: 0.5px;
  text-decoration: none;
  transition: all 0.3s ease;
  box-shadow: 0 6px 15px rgba(255, 87, 34, 0.3);
}

.readon2.orange:hover {
  background: linear-gradient(135deg, #ff784e, #ff5722);
  transform: translateY(-3px) scale(1.05);
  box-shadow: 0 8px 20px rgba(255, 87, 34, 0.5);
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
    <div class="row align-items-center">
      
      <!-- Cột trái: Video -->
      <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
        <div class="video-img-part">
          <img src="assets/images/icon/about-video-bg-orange.png" alt="Video Bg Image" class="img-fluid">
          <a class="popup-videos" href="#" data-video="https://www.youtube.com/embed/atMUy_bPoQI">
            <i class="fa fa-play"></i>
            <span>Take a Video Tour at Educavo</span>
          </a>
        </div>
      </div>
      
      <!-- Cột phải: Nội dung -->
      <div class="col-lg-6 col-md-12">
        <div class="sec-title mb-40 md-mb-20">
          <h2 class="title mb-16">Admission Open for 2020</h2>
          <div class="desc">
            Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed eius to mod tempor incididunt ut labore et dolore magna aliqua. 
            Ut enims ad minim veniam. Aenean massa. Cum sociis natoque penatibus et magnis.
          </div>
        </div>
        <div class="btn-part">
          <a class="readon2 orange" href="#">Apply Now</a>
        </div>
      </div>
      
    </div>
  </div>
</div>

<!-- Popup Video -->
<div id="video-popup" class="video-popup">
  <div class="video-popup-content">
    <span class="close">&times;</span>
    <iframe id="video-frame" src="" frameborder="0" allowfullscreen></iframe>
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

          <!-- Bọc ảnh trong container -->
          <div class="image-container">
            <!-- Ảnh nền -->
            <img src="assets/images/icon/history.png" alt="About Image" class="img-fluid">

            <!-- Tabs (menu đè lên ảnh) -->
            <ul class="nav nav-tabs about-tabs" id="aboutTab" role="tablist">
              <li class="nav-item">
                <a class="nav-link active" id="history-tab" data-toggle="tab" href="#history" role="tab"> 
                  <i class="fas fa-money-bill"></i>
                  <span>History</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="mission-tab" data-toggle="tab" href="#mission" role="tab"> 
                  <i class="fas fa-tree"></i>
                  <span>Mission & Vision</span>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="admin-tab" data-toggle="tab" href="#admin" role="tab"> 
                  <i class="fas fa-chart-pie"></i>
                  <span>Administration</span>
                </a>
              </li>
            </ul>
          </div>
          
        </div>
      </div>

      <!-- Cột phải: Nội dung Tab -->
      <div class="col-lg-6">
        <div class="tab-content cs2" id="aboutTabContent">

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
            <div class="rs-partner pb-100 md-pb-70">
				<div class="container">
					<div class="rs-carousel owl-carousel" data-loop="true" data-items="5" data-margin="30" data-autoplay="true" data-hoverpause="true" data-autoplay-timeout="5000" data-smart-speed="800" data-dots="false" data-nav="true" data-nav-speed="false" data-center-mode="false" data-mobile-device="1" data-mobile-device-nav="false" data-mobile-device-dots="false" data-ipad-device="2" data-ipad-device-nav="false" data-ipad-device-dots="false" data-ipad-device2="2" data-ipad-device-nav2="false" data-ipad-device-dots2="false" data-md-device="5" data-md-device-nav="true" data-md-device-dots="false">
    						<div class="partner-item">
    							<a href="#"><img src="assets/images/icon/dt1.png" alt=""></a>
    						</div>
    						<div class="partner-item">
    							<a href="#"><img src="assets/images/icon/dt2.png" alt=""></a>
    						</div>
    						<div class="partner-item">
    							<a href="#"><img src="assets/images/icon/dt3.png" alt=""></a>
    						</div>
    						<div class="partner-item">
    							<a href="#"><img src="assets/images/icon/dt4.png" alt=""></a>
    						</div>
					</div>
				</div> 
			</div>
			<!-- Testimonial Section End -->
<script>document.addEventListener("DOMContentLoaded", function() {
  const popupLinks = document.querySelectorAll(".popup-videos");
  const popup = document.getElementById("video-popup");
  const iframe = document.getElementById("video-frame");
  const closeBtn = document.querySelector(".video-popup .close");

  popupLinks.forEach(link => {
    link.addEventListener("click", function(e) {
      e.preventDefault();
      const videoUrl = this.getAttribute("data-video");
      iframe.src = videoUrl + "?autoplay=1"; // tự động chạy video
      popup.style.display = "flex";
    });
  });

  closeBtn.addEventListener("click", function() {
    popup.style.display = "none";
    iframe.src = ""; // dừng video khi đóng
  });

  // đóng popup khi click ra ngoài
  popup.addEventListener("click", function(e) {
    if (e.target === popup) {
      popup.style.display = "none";
      iframe.src = "";
    }
  });
});
</script>
		@include('clients.blocks.footer')
	<!-- jQuery (chỉ dùng 1 bản, không lặp lại) -->


<!-- Magnific Popup -->




