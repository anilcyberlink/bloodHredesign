@extends('themes.default.common.master')
@section('post_title', $data->post_title)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('content')
    @if(session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif
    <section class="google-map py-0">
        {!! $setting->google_map2!!}
    </section><!-- /.GoogleMap -->

    <!-- ==========================
            contact layout 1
        =========================== -->
    <section class="contact-layout1 pt-0 mt--100">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="contact-panel ">
                        <div class=" ">
                            <div>
                                <h6><i class="icon-phone"></i><a href="tel:{{$setting->phone}}"> {{$setting->phone}},
                                        {{$setting->phone2}}</a></h6>
                            </div>
                            <div>
                                <h6><i class="icon-location"></i><a href="#"> {{$setting->location1}}</a></h6>
                            </div>
                            <div>
                                <h6><i class="icon-email"></i><a href=""> {{$setting->email_primary}},
                                        {{$setting->email_secondary}}</a></h6>
                            </div>
                            <div>
                                <h6><i class="icon-clock"></i><a href=""> {{$setting->welcome_title}}</a></h6>
                            </div>
                        </div>
                        <ul class="social-icons list-unstyled mb-0 mr-30">
                            <li><a href="{{$setting->facebook_link}}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            </li>
                            <li><a href="{{$setting->instagram_link}}" target="_blank"><i class="fab fa-instagram"></i></a>
                            </li>
                            <li><a href="{{$setting->twitter_link}}" target="_blank"><i class="fab fa-twitter"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-12">
                    <div class="contact-panel p-4 bg-white rounded">

                        <h4 class="mb-3">Send Inquiry</h4>

                        <form action="{{ route('send-inquiry') }}" method="POST">
                            @csrf

                            <div class="row">
                                <!-- Full Name -->
                                <div class="col-md-6 mb-3">
                                    <input type="text" name="full_name" class="form-control" placeholder="Full Name"
                                        required>
                                </div>

                                <!-- Contact Number -->
                                <div class="col-md-6 mb-3">
                                    <input type="text" name="phone" class="form-control" placeholder="Contact Number"
                                        required>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6 mb-3">
                                    <input type="email" name="email" class="form-control" placeholder="Email Address"
                                        required>
                                </div>

                                <!-- Address -->
                                <div class="col-md-6 mb-3">
                                    <input type="text" name="address" class="form-control" placeholder="Address">
                                </div>

                                <!-- Inquiry Reason -->
                                <div class="col-12 mb-3">
                                    <input type="text" name="subject" class="form-control" placeholder="Inquiry Reason"
                                        required>
                                </div>

                                <!-- Message -->
                                <div class="col-12 mb-3">
                                    <textarea name="message" class="form-control" rows="5" placeholder="Your Message"
                                        required></textarea>
                                </div>

                                <!-- Submit -->
                                <div class="col-12">
                                    <button type="submit" class="btn btn__primary">
                                        Send Message
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
