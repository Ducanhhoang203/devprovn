<!-- ================= Footer Area Start ================= -->
<style>
/* Footer chung */
.main-footer {
    background: #0d0d0d;
    color: #fff;
    position: relative;
    z-index: 1;
    padding-bottom: 25px;
}
.main-footer a { color: #fff; text-decoration: none; }
.main-footer a:hover { color: #ffd700; }

/* Footer Logo */
.footer-logo img {
    max-width: 180px;
    height: auto;
    transition: transform 0.3s ease;
}
.footer-logo img:hover { transform: scale(1.05); }

/* Section title */
.section-title {
    font-size: 26px;
    font-weight: bold;
    line-height: 1.3;
    margin-bottom: 20px;
}

/* Responsive */
@media (max-width: 768px) {
    .footer-logo img { max-width: 140px; }
    .section-title { font-size: 18px; text-align: center; }
}
@media (max-width: 480px) {
    .footer-logo img { max-width: 120px; }
}
.footer-widget { margin-bottom: 35px; }
.footer-widget ul { list-style: none; padding: 0; margin: 0; }
.footer-widget ul li { margin-bottom: 8px; }
.footer-widget ul li a { color: #fff; }
.footer-widget ul li a:hover { color: #ffd700; }
.footer-bottom { padding: 15px 0; text-align: center; font-size: 14px; }
</style>

<footer class="main-footer bgs-cover overlay rel z-1">
    <div class="container">
        <!-- Footer Top -->
        <div class="footer-top pt-80 pb-30">
            <div class="row justify-content-between">
                <!-- Logo + Slogan + Social -->
                <div class="col-xl-5 col-lg-6" data-aos="fade-up" data-aos-duration="1500">
                    <div class="footer-widget footer-text">
                        <div class="footer-logo mb-25">
                            <a href="{{ url('/') }}">
                                @if(!empty($footer_info2) && $footer_info2->logo_path)
                                    <img src="{{ asset($footer_info2->logo_path) }}" alt="Logo">
                                @else
                                    <img src="{{ asset('uploads/default-logo.png') }}" alt="Logo">
                                @endif
                            </a>
                        </div>
                        <p>{{ optional($footer_info2)->slogan_text ?? 'Slogan mặc định' }}</p>
                        <div class="social-style-one mt-15">
                            <a href="https://www.facebook.com/devpro.edu.vn?locale=vi_VN"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.youtube.com/@devprovn"><i class="fab fa-youtube"></i></a>
                            <a href="https://www.tiktok.com/@devpro.edu.vn"><i class="fab fa-tiktok"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Newsletter -->
                <div class="col-xl-5 col-lg-6" data-aos="fade-up" data-aos-delay="50" data-aos-duration="1500">
                    <div class="section-title counter-text-wrap">
                       Nhập SĐT để nhận hỗ trợ nhanh nhất
                    </div>
                    <form id="newsletter-form" class="newsletter-form mb-30">
                        @csrf
                        <input id="news-phone" name="phone" type="text" placeholder="Nhập SĐT" required>
                        <button type="submit" class="theme-btn bgc-secondary style-two">
                            <span data-hover="Gửi">Gửi</span>
                            <i class="fal fa-arrow-right"></i>
                        </button>
                    </form>
                    <div id="newsletter-message"></div>
                </div>
            </div>
        </div>

        <!-- Footer Widgets -->
        <div class="widget-area pt-50 pb-45">
            <div class="row row-cols-xl-5 row-cols-lg-4 row-cols-md-3 row-cols-2">
                <!-- Khóa học mới -->
                <div class="col col-small" data-aos="fade-up" data-aos-duration="1500">
                    <div class="footer-widget footer-links">
                        <h5>Khóa Học mới</h5>
                        <ul>
                            @foreach ($product_ft as $pro)
                                <li><a href="{{ url('/courses/'.$pro->slug) }}">{{ $pro->product_name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Bài viết -->
                <div class="col col-small" data-aos="fade-up" data-aos-delay="50" data-aos-duration="1500">
                    <div class="footer-widget footer-links">
                        <h5>Bài Viết</h5>
                        <ul>
                            @foreach ($posts_ft as $pt)
                                <li><a href="{{ url('/baiviet/'.$pt->Baiviet_slug) }}">{{ $pt->Baiviet_title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <!-- Event & FAQ -->
                <div class="col col-small" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1500">
                    <div class="footer-widget footer-links">
                        <h5>Event & FAQ</h5>
                        <ul>
                            <li><a href="{{ url('/event') }}">Tất cả Event</a></li>
                            <li><a href="{{ url('/faq') }}">Tất cả FAQ</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Hỗ trợ & Giới thiệu -->
                <div class="col col-small" data-aos="fade-up" data-aos-delay="150" data-aos-duration="1500">
                    <div class="footer-widget footer-links">
                        <h5>Hỗ trợ & Giới thiệu</h5>
                        <ul>
                            <li><a href="{{ url('/lienhedevpro') }}">Liên hệ</a></li>
                            <li><a href="{{ url('/') }}">Về chúng tôi</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Địa chỉ -->
                <div class="col col-md-6 col-10 col-small" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1500">
                    <div class="footer-widget footer-contact">
                        <h5>Địa chỉ công ty</h5>
                        <ul>
                            <li><i class="fal fa-map-marked-alt"></i> Tầng 3, Số 147, Phố Mai Dịch, Cầu Giấy, Hà Nội</li>
                            <li><i class="fal fa-envelope"></i> hangmnm@gmail.com</li>
                            <li><i class="fal fa-phone-volume"></i> 0985.95.08.95</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom pt-20 pb-5 text-center">
            <p>© {{ date('Y') }} DevPro. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Newsletter Ajax Script (như đã fix trước đó) -->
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

        // Hiển thị "Đang gửi..." với 3 chấm động
        let dotCount = 0;
        submitBtn.innerHTML = '<span data-hover="Đang gửi">Đang gửi</span>';
        const interval = setInterval(() => {
            dotCount = (dotCount + 1) % 4; // 0,1,2,3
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
            clearInterval(interval); // dừng animation
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtn; // phục hồi nút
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
