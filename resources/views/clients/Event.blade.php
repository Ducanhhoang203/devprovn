@include('clients.blocks.header');
<style>
   
    /* Gallery item */
.gallery-two-item {
    background-color: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.gallery-two-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

/* Image */
.gallery-two-item .image img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    display: block;
}

/* Content */
.gallery-two-item .content {
    padding: 15px 20px;
    text-align: left;
}

/* Category */
.gallery-two-item .category {
    display: inline-block;
    font-size: 0.8em;
    font-weight: 600;
    color: #f30101;
    margin-bottom: 8px;
    text-transform: uppercase;
}

/* Title */
.gallery-two-item h5 {
    font-size: 1.1em;
    margin: 0;
    color: #333;
    line-height: 1.4;
    transition: color 0.3s ease;
}

.gallery-two-item h5 a {
    color: inherit;
    text-decoration: none;
}

.gallery-two-item h5 a:hover {
    color: #f30101;
}

/* Responsive */
@media screen and (max-width: 992px) {
    .gallery-two-item .image img {
        height: 200px;
    }
    .gallery-two-item h5 {
        font-size: 1em;
    }
}

@media screen and (max-width: 576px) {
    .gallery-two-item .image img {
        height: 180px;
    }
    .gallery-two-item h5 {
        font-size: 0.95em;
    }
}

</style>
        <section class="gallery-two-area py-100 rel z-1">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        
                    </div>
                </div>
                    <div class="row">
                        @foreach ($event as $key => $eva)
                    <div class="col-lg-4 col-sm-6">
                        <div class="gallery-two-item" data-aos="fade-up" data-aos-duration="1500" data-aos-offset="50">
                            <div class="image">
                                <img src="{{ $eva->image }}" alt="Event Devpro">
                             
                            </div>
                            <div class="content">
                                <span class="category">{{ $eva->category }}</span>
                                <h5><a href="#"> {{ $eva->title }}</a></h5>
                            </div>
                        </div>
                    </div>    
                       @endforeach  
                    </div>
           
     </div>
            </div>
        </section>   
        @include('clients.blocks.footer');