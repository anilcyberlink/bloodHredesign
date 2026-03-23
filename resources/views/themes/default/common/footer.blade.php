<footer class="footer">
    <div class="footer-primary">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-3">
                    <div class="footer-widget-about">
                        <h6 class="footer-widget__title">About Us</h6>
                        <p class="color-gray">{{ $about->caption }}
                        </p>
                        <a href="{{ route('appointment') }}" class="btn btn__secondary btn__secondary-style2 btn_custom_secondary-style2">
                            <span>Make Appointment</span> <i class="icon-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-2 offset-lg-1">
                    <div class="footer-widget-nav">
                        <h6 class="footer-widget__title">Services</h6>
                        <nav>
                            <ul class="list-unstyled">
                                @foreach ($service->take(6) as $value)
                                    <li><a
                                            href="{{ url(geturl($value['uri'], $value['page_key'])) }}">{{ $value->post_title }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="col-sm-6 col-md-6 col-lg-2">
                    <div class="footer-widget-nav">
                        <h6 class="footer-widget__title">Links</h6>
                        <nav>
                            <ul class="list-unstyled">
                                @foreach ($navigations as $row)
                                    <li><a href="{{ url('page/' . posttype_url($row->uri)) }}">{{ $row->post_type }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="col-sm-12 col-md-6 col-lg-4">
                    <div class="footer-widget-contact">
                        <h6 class="footer-widget__title color-heading">Contacts Us</h6>
                        <ul class="contact-list list-unstyled">
                            <li>If you have any questions or need help, feel free to contact with our team.</li>
                            <li>
                                <a href="tel:{{ $setting->phone }}" class="phone__number">
                                    <i class="icon-phone"></i> <span>{{ $setting->phone }}</span>
                                </a>
                            </li>
                            <li class="color-body">Location: {{ $setting->location1 }}</li>
                        </ul>
                        <div class="d-flex align-items-center">
                            <a href="{{ route('page.posttype', 'contact-us') }}" class="btn btn__primary btn__link mr-30">
                                <i class="icon-arrow-right"></i> <span>Get Directions</span>
                            </a>
                            <ul class="social-icons list-unstyled mb-0">
                                <li><a href="{{ $setting->facebook_link }}"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a href="{{ $setting->instagram_link }}"><i class="fab fa-instagram"></i></a></li>
                                <li><a href="{{ $setting->twitter_link }}"><i class="fab fa-twitter"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-secondary">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-sm-12  text-center">
                    <span class="fz-14"> {{ $setting->copyright_text }}</span>
                    <a class="fz-14 color-primary" href="http://cyberlink.com.np" target="_blank">Cyberlink Pvt. Ltd.</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<button id="scrollTopBtn"><i class="fas fa-long-arrow-alt-up"></i></button>
</div>

<script src="{{ asset('themes-assets/js/jquery-3.5.1.min.js')}}"></script>
<script src="{{ asset('themes-assets/js/plugins.js')}}"></script>
<script src="{{ asset('themes-assets/js/main.js')}}"></script>
@yield('scripts')
<script>
    Fancybox.bind("[data-fancybox='gallery-image']", {
        Toolbar: {
            display: [
                "close" // only show close button
            ]
        },
        Thumbs: false,
        Carousel: {
            infinite: false
        }
    });
</script>
</body>

</html>
