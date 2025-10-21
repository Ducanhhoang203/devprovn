<!-- ================= Footer Area Start ================= -->
<style>
    /* Footer Logo */

.zalo-btn {
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
  width: 55px;
  height: 55px;
  background: #fff;
  border-radius: 50%;
  box-shadow: 0 4px 8px rgba(0,0,0,0.15);
  transition: all 0.3s ease;
}

.zalo-btn img {
  width: 32px;
  height: 32px;
  object-fit: cover;
  border-radius: 50%;
}

.zalo-btn:hover {
  transform: scale(1.1);
  box-shadow: 0 6px 12px rgba(0,0,0,0.25);
}
.footer-logo img:hover {
    transform: scale(1.05); /* zoom nhẹ khi hover */
}
.social-style-one {
    display: flex;
    justify-content: center; /* căn giữa ngang */
    gap: 15px; /* khoảng cách giữa các icon */
}
.social-style-one a {
    margin: 0 8px; /* khoảng cách giữa các icon */
    font-size: 20px; /* chỉnh kích thước icon nếu muốn */
}
/* Section title chung */
.section-title.counter-text-wrap {
    font-size: 28px;       /* kích thước chữ desktop */
     /* in đậm */
    line-height: 1.3;      /* khoảng cách dòng */
    color: #030303;           /* màu chữ */
    margin-bottom: 20px;   /* khoảng cách dưới */
    text-align: left;      /* căn trái */
}

/* Hiệu ứng nổi bật */
.section-title.counter-text-wrap {
    text-shadow: 2px 2px 6px rgba(0,0,0,0.5); /* bóng chữ */
}

/* Responsive cho tablet */
@media (max-width: 768px) {
    .section-title.counter-text-wrap {
        font-size: 22px;
        text-align: center; /* căn giữa trên tablet */
    }
}

/* Responsive cho điện thoại */
@media (max-width: 480px) {
    .section-title.counter-text-wrap {
        font-size: 18px;
        text-align: center;
    }
}
#newsletter-form .theme-btn {
    background-color: #f30101 !important;   /* đỏ */
    border-color: #f30101 !important;
    color: #000000 !important;
}

#newsletter-form .theme-btn:hover {
    background-color: #f30101 !important;   /* đỏ đậm hơn khi hover */
    border-color: #f30101 !important;
}
.list-style-one {
    color: #000; /* Màu đen */
}



</style>

<footer class="main-footer bgs-cover overlay rel z-1 pb-25">
    <div class="container">
        <!-- Footer Top -->
        <div class="footer-top pt-100 pb-30">
            <div class="row justify-content-between">
                <!-- Logo + Slogan + Social -->
                <div class="col-xl-5 col-lg-6" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                    <div class="footer-widget footer-text">
                  <div class="footer-logo mb-25 text-center">
    <a href="{{ url('/') }}">
        @if(!empty($footer_info2) && $footer_info2->logo_path)
            <img src="{{ asset($footer_info2->logo_path) }}" alt="Logo" style="display:inline-block;">
        @else
            <img src="{{ asset('uploads/default-logo.png') }}" alt="Logo" style="display:inline-block;">
        @endif
    </a>
</div>


                        <p style="text-align: center;" >{{ optional($footer_info2)->slogan_text ?? 'Slogan mặc định' }}</p>
                        <div class="social-style-one mt-15">
                            <a href="https://www.facebook.com/devpro.edu.vn?locale=vi_VN"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.youtube.com/@devprovn"><i class="fab fa-youtube"></i></a>
                            <a href="https://www.tiktok.com/@devpro.edu.vn"><i class="fab fa-tiktok"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Newsletter -->
              <div class="col-xl-5 col-lg-6" data-aos="fade-up" data-aos-delay="50" data-aos-duration="1500">
                    <div class="section-title counter-text-wrap text-center">
                       Nhận Tư Vấn !
                    </div>
                    <form id="newsletter-form" class="newsletter-form mb-30">
                        @csrf
                        <input id="news-phone" name="phone" type="text" placeholder="Nhập SĐT" required>
                        <button type="submit" class="theme-btn bgc-secondary style-two" style="margin-left: 4px">
                            <span data-hover="Gửi">Gửi</span>
                            <i class="fal fa-arrow-right"></i>
                        </button>
                    </form>
                    <div id="newsletter-message"></div>
                </div>
            </div>
        </div>
    </div>

        <!-- Footer Widgets -->
    <div class="widget-area pt-95 pb-45">
      <div class="container">
        <div class="row row-cols-xl-5 row-cols-lg-4 row-cols-md-3 row-cols-2">
          <!-- Khóa học mới -->
          <div class="col col-small" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
            <div class="footer-widget footer-links">
              <div class="footer-title">
                <h5>Khóa Học mới</h5>
              </div>
              <ul class="list-style-three">
                @foreach ($product_ft as $pro)
                  <li><a href="{{ url('/khoahoc/'.$pro->slug) }}">{{ $pro->product_name }}</a></li>
                @endforeach
              </ul>
            </div>
          </div>

          <!-- Bài viết -->
          <div class="col col-small" data-aos="fade-up" data-aos-delay="50" data-aos-duration="1500" data-aos-offset="50">
            <div class="footer-widget footer-links">
              <div class="footer-title"><h5>Bài Viết</h5></div>
              <ul class="list-style-three">
                @foreach ($posts_ft as $pt)
                  <li><a href="{{ url('/baiviet/'.$pt->Baiviet_slug) }}">{{ $pt->Baiviet_title }}</a></li>
                @endforeach
              </ul>
            </div>
          </div>

          <!-- Event & FAQ -->
          <div class="col col-small" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1500" data-aos-offset="50">
            <div class="footer-widget footer-links">
              <div class="footer-title"><h5>Event & FAQ</h5></div>
              <ul class="list-style-three">
                <li><a href="{{ url('/event') }}">Tất cả Event</a></li>
                <li><a href="{{ url('/hoidap') }}">Tất cả FAQ</a></li>
              </ul>
            </div>
          </div>

          <!-- Hỗ trợ & Giới thiệu -->
          <div class="col col-small" data-aos="fade-up" data-aos-delay="150" data-aos-duration="1500" data-aos-offset="50">
            <div class="footer-widget footer-links">
              <div class="footer-title"><h5>Hỗ trợ & Giới thiệu</h5></div>
              <ul class="list-style-three">
                <li><a href="{{ url('/lienhedevpro') }}">Liên hệ</a></li>
                <li><a href="{{ url('/') }}">Về chúng tôi</a></li>
              </ul>
            </div>
          </div>

          <!-- Địa chỉ -->
          <div class="col col-md-6 col-10 col-small" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1500" data-aos-offset="50">
            <div class="footer-widget footer-contact">
              <div class="footer-title"><h5>Địa chỉ công ty</h5></div>
              <ul class="list-style-one">
                <li><i class="fal fa-map-marked-alt"></i> Tầng 3, Số 147, Phố Mai Dịch, Cầu Giấy, Hà Nội</li>
                <li><i class="fal fa-envelope"></i> hangmnm@gmail.com</li>
                <li><i class="fal fa-phone-volume"></i> 0985.95.08.95</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom -->
    <div class="footer-bottom pt-20 pb-5 text-center">
      <p>© {{ date('Y') }} DevPro. All rights reserved.</p>
    </div>
  </footer>
  <!-- ================= Footer Area End ================= -->

  <!-- Newsletter Ajax -->
       <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.heart').click(function(e) {
        e.preventDefault();
        $(this).toggleClass('liked');
        let productId = $(this).closest('.destination-item').data('product-id');
        console.log('Liked product id:', productId);
        // TODO: Gửi ajax lưu trạng thái nếu muốn
    });
});
</script>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const form = document.getElementById('newsletter-form');
      const phoneInput = document.getElementById('news-phone');
      const messageBox = document.getElementById('newsletter-message');
      const submitBtn = form.querySelector('button[type="submit"]');
      const token = form.querySelector('input[name="_token"]').value;

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        messageBox.innerHTML = '';
        const phone = phoneInput.value.trim();
        if (!/^[0-9]{9,15}$/.test(phone)) {
          messageBox.innerHTML = '<p style="color:red">Vui lòng nhập SĐT hợp lệ (9–15 số)</p>';
          return;
        }

        submitBtn.disabled = true;
        const originalBtn = submitBtn.innerHTML;

        let dotCount = 0;
        submitBtn.innerHTML = '<span data-hover="Đang gửi">Đang gửi</span>';
        const interval = setInterval(() => {
          dotCount = (dotCount + 1) % 4;
          submitBtn.querySelector('span').textContent = 'Đang gửi' + '.'.repeat(dotCount);
        }, 500);

        fetch("{{ route('newsletter.send') }}", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": token
          },
          body: JSON.stringify({ phone })
        })
        .then(async res => {
          const data = await res.json().catch(()=>({}));
          if (res.ok) {
            messageBox.innerHTML = `<p style="color:green">${data.message || 'Gửi thành công'}</p>`;
            form.reset();
          } else {
            messageBox.innerHTML = `<p style="color:red">${data.message || 'Có lỗi xảy ra'}</p>`;
          }
        })
        .catch(()=>messageBox.innerHTML='<p style="color:red">Không thể kết nối server</p>')
        .finally(()=>{
          clearInterval(interval);
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalBtn;
        });
      });
    });
  </script>
 <script>
  document.addEventListener("DOMContentLoaded", function() {
  document.querySelectorAll(".main-menu .navigation > li.dropdown > a").forEach(item => {
    item.addEventListener("click", function(e) {
      if (window.innerWidth <= 991) {
        e.preventDefault(); // chặn nhảy link
        let submenu = this.nextElementSibling;
        if (submenu && submenu.tagName === "UL") {
          submenu.style.display = submenu.style.display === "block" ? "none" : "block";
        }
      }
    });
  });
});

 </script>


  <!-- JS Files -->
  <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/appear.min.js') }}"></script>
  <script src="{{ asset('assets/js/slick.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
  <script src="{{ asset('assets/js/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/js/skill.bars.jquery.min.js') }}"></script>
  <script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/js/aos.js') }}"></script>
  <script src="{{ asset('assets/js/script.js') }}"></script>
  <script src="https://sp.zalo.me/plugins/sdk.js"></script>

  <!-- Zalo & Facebook Chat -->
  <div class="zalo-chat-widget" 
       data-oaid="1906943302261076404" 
       data-welcome-message="Xin chào! DevproVN có thể giúp gì cho bạn?"
       data-autopopup="0"
       data-width="350"
       data-height="420">
  </div>

  <a href="https://www.facebook.com/messages/t/1024334354261395" target="_blank">
    <img src="https://cdn-icons-png.flaticon.com/512/733/733547.png" 
         alt="Facebook devpro" 
         style="width:50px;height:50px;position:fixed;bottom:120px;right:60px;z-index:1000;">
  </a>

</body></html>
