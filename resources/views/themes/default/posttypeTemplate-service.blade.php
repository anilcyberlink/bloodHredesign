@extends('themes.default.common.master')
@section('post_title', $data->post_title)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('content')

<section class="page-title page-title-layout5 bg-primary">

    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1 class="pagetitle__heading text-white">Services</h1>

            </div>
        </div>
    </div>
</section>
<section class="pt-80 pb-80 services-layout2 ">
    <div class="container">

        <div class="row">
            <!-- service item #1 -->
            @foreach($posts as $row)
                <div class="col-lg-4 col-md-3 col-sm-2">
                    <div class="service-item">
                        <div class="service__img">
                            <a href="{{route('page.pagedetail',$row->uri)}}">
                                <img src="{{$row->page_thumbnail ? asset('uploads/medium/' . $row->page_thumbnail) : asset('themes-assets/images/services/1.jpg')}}" alt="img" loading="lazy">
                            </a>
                        </div>
                        <div class="service__content">
                            <h4 class="service__title"><a href="{{route('page.pagedetail',$row->uri)}}">{{$row->post_title}} </a></h4>
                            <p class="service__desc">
                                {!! $row->post_excerpt !!}
                            </p>
                            <a href="{{route('page.pagedetail',$row->uri)}}" class="btn btn__secondary btn__outlined btn__rounded">
                                <span>Read More</span>
                                <i class="icon-arrow-right"></i>
                            </a>
                        </div><!-- /.service__content -->
                    </div>
                </div>
            @endforeach
            <!-- /.service-item -->
        </div>

    </div>
</section>

@stop
