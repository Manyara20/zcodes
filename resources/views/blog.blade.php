@extends('layouts.app')
@section('content')
<link href="{{ secure_asset('contact/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ secure_asset('contact/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
<link href="{{ secure_asset('contact/lib/animate/animate.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{ secure_asset('contact/css/contact.css') }}" />

<body data-w-id="600b1c5163150e16cddc928d" class="body">

    <div class="div-block-18"></div>
    <div id="hero" data-w-id="9930ba72-4518-62a3-5423-fefa2bdf0e21" class="section hero wf-section">
        <div class="container centered blog">
            <h1 class="h1 no-space">
                Our <span class="text-span-14">Blog</span><br />
            </h1>
        </div>
    </div>

    <!-- Blog Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s" style="background:#210317; margin-top:-8rem">
        <div class="container py-5">
            <div class="row g-5">
                <!-- Blog list Start -->
                <div class="col-lg-8">
                    <div class="row g-5">
                        @foreach( $posts as $post )
                        <div class="col-md-6 wow slideInUp" data-wow-delay="0.1s">
                            <div class="blog-item bg-light rounded overflow-hidden">
                                <div class="blog-img position-relative overflow-hidden">

                                    <img class="blog-image-full" src="{{ secure_asset('uploads/' . $post->blog_image) }}" alt="Blog Image" />

                                    <a class="position-absolute top-0 start-0 bg-primary text-white rounded-end mt-5 py-2 px-4" href="">Web Design</a>
                                </div>
                                <div class="p-4" style="background:#210317; border:1px solid gray">
                                    <div class=" d-flex mb-3">
                                        <small class="me-3"><i class="far fa-user text-primary me-2"></i>{{ $post->user->name }}</small>
                                        <small><i class="far fa-calendar-alt text-primary me-2"></i>{{ $post->created_at }}</small>
                                    </div>
                                    <h4 class="h3">{{ $post->title }}</h4>

                                    <p class="body-text centered-text">
                                        {{ $post->short_description }}
                                    </p>
                                    <a class="text-uppercase" href="/blog-detail/{{ $post->id }}">Read More <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                            {!! $posts->links() !!}
                        <!-- <div class="col-12 wow slideInUp" data-wow-delay="0.1s">
                            <nav aria-label="Page navigation">
                                <ul class="pagination pagination-lg m-0">
                                    <li class="page-item disabled">
                                        <a class="page-link rounded-0" href="#" aria-label="Previous">
                                            <span aria-hidden="true"><i class="bi bi-arrow-left"></i></span>
                                        </a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link rounded-0" href="#" aria-label="Next">
                                            <span aria-hidden="true"><i class="bi bi-arrow-right"></i></span>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div> -->


                    </div>
                </div>
                <!-- Blog list End -->

                <!-- Sidebar Start -->
                <div class="col-lg-4">
                    <!-- Search Form Start -->
                    <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <div class="input-group">

                            <form action="/search-blog" method="GET">
                                <div class="input-group">
                                    <input type="text" @if (isset($key)) value="{{ $key }}" @endif name="title" placeholder="Search..." class="form-control p-3">
                                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- Search Form End -->

                    <!-- Category Start -->
                    <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="h3">Categories</h3>
                        </div>
                        <div class="link-animated d-flex flex-column justify-content-start">
                            <a class="h5 fw-semi-bold bg-light rounded py-2 px-3 mb-2" href="#"><i class="bi bi-arrow-right me-2">
                                </i>DeFi Tokens</a>
                            <a class="h5 fw-semi-bold bg-light rounded py-2 px-3 mb-2" href="#"><i class="bi bi-arrow-right me-2"></i>Blockchain Development</a>
                            <a class="h5 fw-semi-bold bg-light rounded py-2 px-3 mb-2" href="#"><i class="bi bi-arrow-right me-2"></i>Custom Development</a>
                            <a class="h5 fw-semi-bold bg-light rounded py-2 px-3 mb-2" href="#"><i class="bi bi-arrow-right me-2"></i>Mobile Development</a>
                            <a class="h5 fw-semi-bold bg-light rounded py-2 px-3 mb-2" href="#"><i class="bi bi-arrow-right me-2"></i>NFT Token Development</a>
                        </div>
                    </div>
                    <!-- Category End -->

                    <!-- Recent Post Start -->
                    <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="h3">Recent Post</h3>
                        </div>
                        @foreach($posts as $post)
                        <div class="d-flex rounded overflow-hidden mb-3">

                            <img src="{{ secure_asset('uploads/' . $post->blog_image) }}" class="img-fluid" style="width:90px" alt="Blog Image">

                            <a href="/blog-detail/{{ $post->id }}" class="h5 fw-semi-bold d-flex align-items-center bg-light px-3 mb-0">{{ $post->title }}
                            </a>
                        </div>
                        @endforeach


                    </div>
                    <!-- Recent Post End -->

                    <!-- Image Start -->
                    <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <img src="{{ secure_asset('img/abt-3.jpg') }}" alt="" class="img-fluid rounded">
                    </div>
                    <!-- Image End -->

                    <!-- Tags Start -->
                    <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="h3">Tag Cloud</h3>
                        </div>
                        <div class="d-flex flex-wrap m-n1">
                            <a href="" class="btn btn-light m-1">Custom</a>
                            <a href="" class="btn btn-light m-1">Cryptocurrency</a>
                            <a href="" class="btn btn-light m-1">Marketing</a>
                            <a href="" class="btn btn-light m-1">SEO</a>
                            <a href="" class="btn btn-light m-1">Writing</a>
                            <a href="" class="btn btn-light m-1">Blockchain</a>
                            <a href="" class="btn btn-light m-1">Design</a>
                            <a href="" class="btn btn-light m-1">NFT</a>
                            <a href="" class="btn btn-light m-1">Marketing</a>
                            <a href="" class="btn btn-light m-1">DeFi</a>
                            <a href="" class="btn btn-light m-1">Writing</a>
                            <a href="" class="btn btn-light m-1">Consulting</a>
                        </div>
                    </div>
                    <!-- Tags End -->

                    <!-- Plain Text Start -->
                    <div class="wow slideInUp" data-wow-delay="0.1s">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="h3">Hire Us</h3>
                        </div>
                        <div class="bg-light text-center" style="padding: 30px;">
                            <p>If you are interested in any of the services we offer, give us a call today and we will get back to you as soon as possible</p>
                            <a href="/contacts" class="btn btn-primary py-2 px-4">Reach Us</a>
                        </div>
                    </div>
                    <!-- Plain Text End -->
                </div>
                <!-- Sidebar End -->
            </div>
        </div>
    </div>
    <!-- Blog End -->

    <script src="{{ secure_asset('contact/js/jquery.min.js') }}"></script>
    <script src="{{ secure_asset('contact/js/bootstrap.js') }}"></script>
    <script src="{{ secure_asset('contact/js/bootstrap.min.js') }}"></script>
    <script src="{{ secure_asset('contact/lib/wow/wow.min.js') }}"></script>
    <script src="{{ secure_asset('contact/lib/easing/easing.min.js') }}"></script>
    <script src="{{ secure_asset('contact/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ secure_asset('contact/lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ secure_asset('contact/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ secure_asset('contact/js/main.js') }}"></script>
    @endsection