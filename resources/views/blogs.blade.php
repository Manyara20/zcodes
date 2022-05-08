@extends('layouts.mentor-app')
@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar">
                @include('partials.mentor-sidebar')
            </div>
            <div class="col-md-7 col-lg-8 col-xl-9">
                <!-- <div class="row">
                    <div class="col-md-12 col-lg-4 dash-board-list blue">
                        <div class="dash-widget">
                            <div class="circle-bar">
                                <div class="icon-col">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="dash-widget-info">
                                <h3>23</h3>
                                <h6>Blog Posts</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-4 dash-board-list yellow">
                        <div class="dash-widget">
                            <div class="circle-bar">
                                <div class="icon-col">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                            </div>
                            <div class="dash-widget-info">
                                <h3>4</h3>
                                <h6>Services</h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-lg-4 dash-board-list pink">
                        <div class="dash-widget">
                            <div class="circle-bar">
                                <div class="icon-col">
                                    <i class="fas fa-wallet"></i>
                                </div>
                            </div>
                            <div class="dash-widget-info">
                                <h3>14</h3>
                                <h6>Works</h6>
                            </div>
                        </div>
                    </div>
                </div> -->

                <div class="row">
                    <div class="col-md-12">
                        <a href="add-blog">
                            <h3 class="mb-4">Add Blog Post</h4>
                        </a>
                        <div class="card card-table">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-center mb-0">
                                        <thead>
                                            <tr>
                                                <th>TITLE</th>
                                                <th>DESCRIPTION</th>
                                                <th>CREATED BY</th>
                                                <th>CREATED DATE</th>
                                                <th class="text-center">TAGS</th>
                                                <th class="text-center">ACTION</th>
                                            </tr>
                                        </thead>
                                        @foreach($posts as $post)
                                        <tbody>

                                            <tr>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a href="profile.html" class="avatar avatar-sm me-2">
                                                            <img class="avatar-img rounded-circle" src="{{ secure_asset('uploads/' .$post->blog_image) }}" alt="User Image">
                                                        </a>
                                                        <a href="/blog-detail/{{ $post->id }}">{{$post->title}}</a>
                                                    </h2>
                                                </td>
                                                <td>{{$post->short_description}}</td>
                                                <td>{{$post->user->name}}</td>

                                                <td>{{$post->created_at}}</td>
                                                <td class="text-center"><span class="pending">{{ $post->status }}</span></td>
                                                <td class="text-center"><a href="/blog-detail/{{ $post->id }}" class="btn btn-sm bg-info-light"><i class="far fa-eye"></i> View</a></td>
                                            </tr>
                                        </tbody>
                                        @endforeach
                                    </table>
                                </div>
                            </div>
                        </div>

                        {!! $posts->links() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="{{ secure_asset('contact/js/jquery.min.js') }}"></script>
<script src="{{ secure_asset('contact/js/bootstrap.js') }}"></script>
<script src="{{ secure_asset('contact/js/bootstrap.min.js') }}"></script>
<script src="{{ secure_asset('contact/lib/wow/wow.min.js') }}"></script>
<script src="{{ secure_asset('contact/lib/easing/easing.min.js') }}"></script>
<script src="{{ secure_asset('contact/lib/waypoints/waypoints.min.js') }}"></script>
<script src="{{ secure_asset('contact/lib/counterup/counterup.min.js') }}"></script>
<script src="{{ secure_asset('contact/lib/owlcarousel/owl.carousel.min.js') }}"></script>

<!-- Template Javascript -->
<script src="{{ asset('contact/js/main.js') }}"></script>
@endsection