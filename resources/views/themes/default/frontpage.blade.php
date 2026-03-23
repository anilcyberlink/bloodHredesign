@extends('themes.default.common.master')
@section('content')

<section class="slider">
    <div class="slick-carousel m-slides-0 "
        data-slick='{"slidesToShow": 1, "infinite": true, "autoplay": true, "arrows": true, "dots": false, "speed": 700,"fade": true,"cssEase": "linear"}'>
        @foreach($banner as $row)
            <div class="slide-item align-v-h  bg-overlay">
                <div class="bg-img">
                    <img src="{{asset('uploads/banners/'.$row->picture)}}" alt="slide img">
                </div>
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-sm-12 col-md-12 col-lg-12 col-xl-7">
                            <div class="slide__content">
                                <span class="slide__subtitle text-white">{{$row->title}}</span>
                                <h2 class="slide__title text-white">{{$row->caption}}</h2>
                                <p class="slide__desc text-white">
                                    {!!$row->banner_content!!}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
<!-- /.slider -->
<!-- ========================
      CTA
    =========================== -->
<section class=" pt-60 pb-60 bg-primary-light">
    <div class="container">
        <div class="fancybox-layout1  ">
            <div class="row">
                <div class="col-md-4">
                    <a href="{{ url('page/' . posttype_url($team->uri)) }}" class="fancybox-item d-flex align-items-center bg-white hover">
                        <div class="fancybox__icon">
                            <i class="icon-doctor"></i>
                        </div>
                        <div class="fancybox__content">
                            <h4 class="fancybox__title">Find a doctor</h4>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ url('page/' . posttype_url($contact_us->uri)) }}" class="fancybox-item d-flex align-items-center bg-white hover">
                        <div class="fancybox__icon">
                            <i class="icon-call"></i>
                        </div>
                        <div class="fancybox__content">
                            <h4 class="fancybox__title"> Send inquiry</h4>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('appointment') }}" class="fancybox-item d-flex align-items-center bg-white hover">
                        <div class="fancybox__icon">
                            <i class="icon-call3"></i>
                        </div>
                        <div class="fancybox__content">
                            <h4 class="fancybox__title">Online Appointment </h4>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /.CTA -->
<!-- ========================
        Services Layout 2
    =========================== -->
<section class="services-layout2 services-carousel  pt-0 pb-60 bg-primary-light">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-6">
                <div class="heading-layout1  mb-60">
                    <h3 class="heading__title">Services</h3>
                    <p class="heading__desc">{{$service->caption}}</p>
                </div>
                <!-- /.heading -->
            </div>
            <!-- /.col-lg-6 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-12">
                <div class="carousel-container ">
                    <div class="slick-carousel" data-slick='{"slidesToShow":4,"slidesToScroll":1,"infinite":true,"pauseOnHover":true,"autoplay":true,"arrows":true,"dots":true,"responsive":[{"breakpoint":992,"settings":{"slidesToShow":2}},{"breakpoint":767,"settings":{"slidesToShow":2}},{"breakpoint":480,"settings":{"slidesToShow":1}}]}'>
                        @foreach($services as $value)
                            <div class="service-item">
                                <div class="service__img">
                                    <a href="{{geturl($value['uri'], $value['page_key'])}}">
                                        <img src="{{ $value->page_thumbnail ? asset('uploads/medium/' . $value->page_thumbnail) : asset('themes-assets/images/services/1.jpg')}}" alt="img" loading="lazy">
                                    </a>
                                </div>
                                <div class="service__content">
                                    <h4 class="service__title">
                                        <a href="{{geturl($value['uri'], $value['page_key'])}}">{{$value->post_title}}</a>
                                    </h4>
                                    <p class="service__desc line-clamp-3">{!! $value->post_excerpt !!}</p>
                                    <a href="{{geturl($value['uri'], $value['page_key'])}}" class="btn btn__secondary btn__outlined btn__rounded">
                                        <span>Read More</span>
                                        <i class="icon-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-12 d-flex justify-content-end mt--20">
                <a href="{{ url('page/' . posttype_url($service->uri)) }}" class="btn btn__primary btn__link">
                    <span>All Services</span>
                    <i class="icon-arrow-right"></i>
                </a>
            </div>
            <!-- /.col-12 -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container -->
</section>
<!-- /.Services Layout 1 -->
<!-- ======================
      Team
    ========================= -->
<section class="team-layout2 pt-60 pb-60">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-6 offset-lg-3">
                <div class="heading text-center mb-40">
                    <h3 class="heading__title">Meet Our Specialists</h3>
                    <p class="heading__desc"> {!! $team->content !!} </p>
                </div>
                <!-- /.heading -->
            </div>
            <!-- /.col-lg-6 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-12">
                <div class="slick-carousel " data-slick='{
                    "slidesToShow": 4,
                    "slidesToScroll": 3,
                    "infinite": true,
                    "pauseOnHover": true,
                    "autoplay": true,
                    "arrows": false,
                    "dots": true,
                    "responsive": [
                        {
                        "breakpoint": 992,
                        "settings": {
                            "slidesToShow": 2,
                            "slidesToScroll": 2
                        }
                        },
                        {
                        "breakpoint": 767,
                        "settings": {
                            "slidesToShow": 2,
                            "slidesToScroll": 2
                        }
                        },
                        {
                        "breakpoint": 480,
                        "settings": {
                            "slidesToShow": 1,
                            "slidesToScroll": 1
                        }
                        }
                    ]
                    }'>
                    <!-- Member #1 -->
                    @foreach($teams as $value)
                        <div class="member">
                            <div class="member__img">
                                <img src="{{$value->page_thumbnail ? asset('uploads/original/' . $value->page_thumbnail) : asset('images/default.png') }}" alt="member img">
                            </div>
                            <!-- /.member-img -->
                            <div class="member__info">
                                <h5 class="member__name">
                                    <a href="">{{ $value->post_title }}</a>
                                </h5>
                                <p class="member__job">{{ $value->sub_title }}</p>
                                <div class="mt-20 d-flex flex-wrap justify-content-between align-items-center">
                                    <a href="{{ route('appointment') }}" class="btn btn__secondary btn__link btn__rounded">
                                        <span>Make Appointment</span>
                                        <i class="icon-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                            <!-- /.member-info -->
                        </div>
                    @endforeach
                    <!-- /.member -->
                </div>
                <!-- /.carousel -->
            </div>
            <!-- /.col-12 -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container -->
</section>
<!-- /.Team -->
<!-- ========================
     gallery
    =========================== -->
<section class="gallery  pt-60 pb-60 bg-primary-light">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-6 offset-lg-3">
                <div class="heading text-center mb-60">
                    <h3 class="heading__title">{{$mul_images->post_title}}</h3>
                    <p class="heading__desc">
                        {!! $mul_images->post_excerpt !!}
                    </p>
                </div>
                <!-- /.heading -->
            </div>
            <div class="col-12">
                <div class="slick-carousel " data-slick='{
                    "slidesToShow": 4,
                    "slidesToScroll": 2,
                    "infinite": true,
                    "pauseOnHover": true,
                    "autoplay": true,
                    "arrows": false,
                    "dots": true,
                    "responsive": [
                        {
                        "breakpoint": 992,
                        "settings": {
                            "slidesToShow": 2
                        }
                        },
                        {
                        "breakpoint": 767,
                        "settings": {
                            "slidesToShow": 2
                        }
                        },
                        {
                        "breakpoint": 480,
                        "settings": {
                            "slidesToShow": 1
                        }
                        }
                    ]
                    }'>
                    @foreach($mul_images->images as $img)
                        <a class="m-2 room-card" href="{{ $img->file_name ? asset('uploads/medium/'.$img->file_name) : asset('themes-assets/images/gallery/1.jpg') }}" data-fancybox="gallery-image"
                            data-caption="{{ $img->title }}">
                            <img src="{{$img->file_name ? asset('uploads/medium/'.$img->file_name) : asset('themes-assets/images/gallery/1.jpg') }}" alt="{{ $img->title }}">
                            <div class="room-caption text-uppercase">{{ $img->title }}​</div>
                        </a>
                    @endforeach
                </div>
                <!-- /.gallery-images-wrapper -->
            </div>
            <!-- /.col-xl-5 -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container -->
</section>
<!-- /.gallery 2 -->
<!-- ======================
    How to Reach Us
    ========================= -->
<section class="work-process work-process-carousel nav-out  pt-60 pb-60">
    <div class="container">
        <div class="row ">
            <div class="col-sm-12 col-md-12 col-lg-6 offset-lg-3">
                <div class="heading text-center mb-60">
                    <h2 class="heading__subtitle">How to Reach Us</h2>
                    <h3 class="heading__title">Find the Fastest Route to Our Hospital from Key Locations</h3>
                </div>
                <!-- /.heading -->
            </div>
            <!-- /.col-lg-6 -->
            <div class="col-12">
                <div class="slick-carousel  " data-slick='{
                    "slidesToShow": 4,
                    "slidesToScroll": 1,
                    "infinite": true,
                    "pauseOnHover": true,
                    "autoplay": true,
                    "arrows": false,
                    "dots": true,
                    "responsive": [
                        {
                        "breakpoint": 992,
                        "settings": {
                            "slidesToShow": 2
                        }
                        },
                        {
                        "breakpoint": 767,
                        "settings": {
                            "slidesToShow": 2
                        }
                        },
                        {
                        "breakpoint": 480,
                        "settings": {
                            "slidesToShow": 1
                        }
                        }
                    ]
                    }'>
                    <!-- How to Reach Us Section -->
                    <!-- From Airport -->
                    <div class="process-item m-2">
                        <div class="process__icon text-secondary">
                            <i class="icon-location"></i>
                        </div>
                        <h4 class="process__title">From Tribhuvan International Airport</h4>
                        <p class="process__desc"> Direct driving route from the airport to our hospital. </p>
                        <a href="https://www.google.com/maps/dir/?api=1&origin=Tribhuvan+International+Airport&destination=27.6754543,85.3102373&travelmode=driving"
                            target="_blank" class="btn btn__secondary btn__link">
                            <span>Get Directions</span>
                            <i class="icon-arrow-right"></i>
                        </a>
                    </div>
                    <!-- From Patan Durbar Square -->
                    <div class="process-item m-2">
                        <div class="process__icon text-secondary">
                            <i class="icon-location"></i>
                        </div>
                        <h4 class="process__title">From Patan Durbar Square</h4>
                        <p class="process__desc"> Quick and easy route from Patan Durbar Square. </p>
                        <a href="https://www.google.com/maps/dir/?api=1&origin=Patan+Durbar+Square&destination=27.6754543,85.3102373&travelmode=driving"
                            target="_blank" class="btn btn__secondary btn__link">
                            <span>Get Directions</span>
                            <i class="icon-arrow-right"></i>
                        </a>
                    </div>
                    <!-- From Ring Road -->
                    <div class="process-item m-2">
                        <div class="process__icon text-secondary">
                            <i class="icon-location"></i>
                        </div>
                        <h4 class="process__title">From Ring Road (Gwarko Area)</h4>
                        <p class="process__desc"> Fastest access route from the Gwarko Ring Road area. </p>
                        <a href="https://www.google.com/maps/dir/?api=1&origin=Gwarko+Ring+Road&destination=27.6754543,85.3102373&travelmode=driving"
                            target="_blank" class="btn btn__secondary btn__link">
                            <span>Get Directions</span>
                            <i class="icon-arrow-right"></i>
                        </a>
                    </div>
                    <!-- From Jawalakhel -->
                    <div class="process-item m-2">
                        <div class="process__icon text-secondary">
                            <i class="icon-location"></i>
                        </div>
                        <h4 class="process__title">From Jawalakhel</h4>
                        <p class="process__desc"> Short and convenient drive from Jawalakhel. </p>
                        <a href="https://www.google.com/maps/dir/?api=1&origin=Jawalakhel+Lalitpur&destination=27.6754543,85.3102373&travelmode=driving"
                            target="_blank" class="btn btn__secondary btn__link">
                            <span>Get Directions</span>
                            <i class="icon-arrow-right"></i>
                        </a>
                    </div>
                    <!-- Open in Google Maps -->
                    <div class="process-item m-2">
                        <div class="process__icon text-secondary">
                            <i class="icon-location"></i>
                        </div>
                        <h4 class="process__title">Open in Google Maps</h4>
                        <p class="process__desc"> View our exact hospital location on Google Maps. </p>
                        <a href="https://www.google.com/maps/place/Blood+and+Multispeciality+Hospital+Private+Hospital/@27.6754543,85.3076624,17z"
                            target="_blank" class="btn btn__secondary btn__link">
                            <span>View Location</span>
                            <i class="icon-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <!-- /.carousel -->
            </div>
        </div>
        <!-- /.col-12 -->
    </div>
    <!-- /.row -->
    </div>
    <!-- /.container -->
</section>

@stop
