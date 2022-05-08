@extends('layouts.mentor-app')
@section('content')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar">

                @include('partials.mentor-sidebar')

            </div>
            <div class="col-md-7 col-lg-8 col-xl-9">
                <!-- <a href="#" class="btn-blue">
                    <i class="fas fa-envelope"></i>
                </a><br/>
                <a href="javascript:void(0)" class="btn-blue" data-bs-toggle="modal" data-bs-target="#voice_call">
                    <i class="fas fa-phone-alt"></i>
                </a> -->
                <div class="row">
                    <div class="col-md-12 col-lg-4 dash-board-list blue">
                        <div class="dash-widget">
                            <div class="circle-bar">
                                <div class="icon-col">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="dash-widget-info">
                                <h3>{{ count($posts) }}</h3>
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
                </div>

                <div class="row">
                    <div class="col-md-12 col-lg-4 dash-board-list yellow">
                        <div class="dash-widget">
                            <div class="circle-bar">
                                <div class="icon-col">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                            </div>
                            <div class="dash-widget-info">
                                <h3>{{ count($users) }}</h3>
                                <h6>Users</h6>
                            </div>
                        </div>
                    </div>

                    <!-- <div class="col-md-12 col-lg-4 dash-board-list pink">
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
                    </div> -->
                </div>

                <!-- <div class="row">
                    <div class="col-md-12">
                        <h4 class="mb-4">Blog Posts</h4>
                        <div class="card card-table">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-center mb-0">
                                        <thead>
                                            <tr>
                                                <th>TITLE</th>
                                                <th>DESCRIPTION</th>
                                                <th>CREATED DATE</th>
                                                <th class="text-center">TAGS</th>
                                                <th class="text-center">ACTION</th>
                                            </tr>
                                        </thead>
                                        @foreach ( $posts as $post )
                                        <tbody>

                                            <tr>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a href="profile.html" class="avatar avatar-sm me-2">
                                                            <img class="avatar-img rounded-circle" src="assets/img/user/user2.jpg" alt="User Image"></a>
                                                        <a href="/blog">{{ $post->title }}</a>
                                                    </h2>
                                                </td>
                                                <td >{{ $post->short_description }}</td>
                                                <td>{{ $post->created_at }}</td>
                                                <td class="text-center"><span class="pending">{{ $post->status}}</span></td>
                                                <td class="text-center"><a href="/blog" class="btn btn-sm bg-info-light"><i class="far fa-eye"></i> View</a></td>
                                            </tr>
                                        </tbody>
                                        @endforeach

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
</div>
@endsection

<div class="modal fade call-modal" id="voice_call">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body">

                <div class="call-box incoming-box">
                    <div class="call-wrapper">
                        <div class="call-inner">
                            <div class="call-user">
                                <img alt="User Image" src="{{ secure_asset('/img/user/user.jpg') }}" class="call-avatar">
                                <h4>Jonathan Doe</h4>
                                <span>Connecting...</span>
                            </div>
                            <div class="call-items">
                                <a href="javascript:void(0);" class="btn call-item call-end" data-bs-dismiss="modal" aria-label="Close"><i class="material-icons">call_end</i></a>
                                <a href="voice-call.html" class="btn call-item call-start"><i class="material-icons">call</i></a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>