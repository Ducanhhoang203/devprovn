@include('clients.blocks.header')

<style>
   
.product_content {
    display: -webkit-box;
    -webkit-line-clamp: 3;         /* Giới hạn 3 dòng */
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.4em;            /* Chiều cao dòng */
    max-height: 4.2em;             /* 3 dòng x 1.4em */
    margin-bottom: 10px;
}
</style>

<!-- Blog List Area start -->
<section class="blog-list-page py-100 rel z-1">
    <div class="container">
        <div class="row">
            <!-- Danh sách sản phẩm -->
            <div class="col-lg-8">
                @foreach ($products as $pro)
                    <div class="blog-item style-three" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                        <div class="image">
                            <img src="{{ asset('uploads/product/' . $pro->product_image) }}" alt="{{ $pro->product_name }}">
                        </div>
                        <div class="content">
                            <a href="{{ url('/courses/' . $pro->slug) }}" class="category">{{ $pro->product_name }}</a>
                            <h5 class="product_content">{{ $pro->product_desc }}</h5>
                            <ul class="blog-meta">
                                <li>
                                    <i class="fas fa-money-bill"></i>
                                    {{ number_format($pro->product_price, 0, ',', '.') }} <span>VNĐ</span>
                                </li>
                            </ul>

                            <a href="{{ url('/lienhedevpro/#dangkykhoahoc') }}" class="btn readon2 orange-transparent">
                                <span>Đăng Ký</span>
                                <i class="fal fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach

                <!-- Pagination -->
                <div class="pagination-wrapper">
                    {{ $products->links('pagination::bootstrap-4') }}
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 col-md-8 col-sm-10 rmt-75">
                <div class="blog-sidebar">

                    <!-- Search -->
                    <div class="widget widget-search" data-aos="fade-up" data-aos-duration="2000" data-aos-offset="50">
                        <form id="search-form" action="{{ route('blogs.search') }}" method="GET" class="default-search-form">
                            <div style="position: relative;">
                                <input type="text" id="search-box" name="keyword" placeholder="Tìm kiếm..." value="{{ request('keyword') }}">
                                <div id="suggestions-box" style="position: absolute; background: white; z-index: 999; width: 100%; display: none;"></div>
                            </div>
                            <button type="submit"></button>
                        </form>
                    </div>

                    <!-- Danh mục -->
                    <div class="widget widget-category" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                        <h5 class="widget-title">Danh Mục</h5>
                        <ul class="list-style-three">
                            @foreach ($category as $dm)
                                <li>
                                    <a href="{{ url('/lop-hoc-tai-devproedu/' . $dm->catgory_id) }}">{{ $dm->catgory_name }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Sản phẩm mới nhất -->
                    <div class="widget widget-news" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                        <h5 class="widget-title">Các khóa học mới nhất</h5>
                        <ul>
                            @foreach ($products as $pro)
                                <li>
                                    <div class="image">
                                        <img src="{{ asset('uploads/product/' . $pro->product_image) }}" alt="{{ $pro->product_name }}">
                                    </div>
                                    <div class="content">
                                        <h6>
                                            <a href="{{ url('/courses/' . $pro->slug) }}">{{ $pro->product_name }}</a>
                                        </h6>
                                        <span class="date">
                                            <i class="fas fa-money-bill"></i>
                                            {{ number_format($pro->product_price, 0, ',', '.') }} VNĐ
                                        </span>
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
<!-- Blog List Area end -->

<!-- jQuery search suggest -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#search-box').keyup(function() {
        let query = $(this).val();
        if (query.length > 1) {
            $.ajax({
                url: "/search-suggest",
                method: "GET",
                data: { query: query },
                success: function(data) {
                    let suggestions = '';
                    data.forEach(function(item) {
                        suggestions += `<div class="suggest-item" data-id="${item.id}">${item.name}</div>`;
                    });
                    $('#suggestions-box').html(suggestions).show();
                }
            });
        } else {
            $('#suggestions-box').hide();
        }
    });

    $(document).on('click', '.suggest-item', function() {
        $('#search-box').val($(this).text());
        $('#suggestions-box').hide();
        $('#search-form').submit();
    });
});
</script>

@include('clients.blocks.footer')
