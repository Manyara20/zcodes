@extends('layouts.app')

<style>
    .display-comment .display-comment {
        margin-left: 40px;
    }
</style>
@section('content')
<link href="{{ secure_asset('contact/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ secure_asset('contact/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
<link href="{{ secure_asset('contact/lib/animate/animate.min.css') }}" rel="stylesheet">
<link rel="stylesheet" href="{{ secure_asset('contact/css/contact.css') }}" />

<body data-w-id="600b1c5163150e16cddc928d" class="body">

    <div class="div-block-18"></div>

    <body>
        <!-- Blog Start -->
        <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="container centered blog">
                        <h1 class="h1 centered">
                            {{ $post->title }}
                        </h1>
                    </div>
                    <div class="col-lg-8">
                        <!-- Blog Detail Start -->
                        <div class="mb-5">
                            <img src="{{ secure_asset('uploads/' . $post->blog_image) }}" class="img-fluid" style="width: 100%; height: 20%; object-fit: cover;" alt="Blog Image">
                            <h5 class="me-3" style="COLOR:#eee; margin-left:-30rem; margin-top:1rem"><i class="far fa-user me-2"></i>{{ $post->user->name }}</h5>
                            <h5 class="me-3" style="COLOR:#eee; margin-top:-1.7rem"><i class="far fa-calendar-alt me-2"></i>{{ $post->created_at }}</h5>

                        </div>
                        <p class="body-text space">
                            {{ $post->full_description }}
                        </p>

                        <!-- Blog Detail End -->

                        <!-- Comment List Start -->
                        <div class=" mb-5">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="h3">{{ count($post->comments)}} comments</h3>
                        </div>

                        @include('partials._comment_replies',['comments' => $post->comments, 'post_id' => $post->id])

                    </div>
                    <!-- Comment List End -->

                    <!-- Comment Form Start -->
                    <div class="bg-light rounded p-5">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="mb-0">Leave A Comment</h3>
                        </div>
                        <form method="post" action="{{ route('comment.add')}}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12 col-sm-12">
                                    <input type="text" class="form-control bg-white border-0" placeholder="Your Name" name="username" style="height: 55px;">
                                </div>
                                <input type="hidden" name="post_id" value="{{ $post->id }}" />

                                <div class="col-12">
                                    <textarea class="form-control bg-white border-0" rows="5" name="comment_body" placeholder="Comment"></textarea>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3" type="submit">Leave Your Comment</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- Comment Form End -->
                </div>

                <!-- Sidebar Start -->
                <div class="col-lg-4">
                    <!-- Search Form Start -->
                    <!-- <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                            <div class="input-group">
                                <input type="text" class="form-control p-3" placeholder="Keyword">
                                <button class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
                            </div>
                        </div> -->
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
                            <img class="img-fluid" src="{{ secure_asset('uploads/'. $post->blog_image) }}" style="width: 100px; height: 100px; object-fit: cover;" alt="">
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

        <!-- Back to Top -->
        <!-- <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded back-to-top"><i class="bi bi-arrow-up" style="float:right"></i></a> -->

        <!-- JavaScript Libraries -->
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
    </body>
    @endsection