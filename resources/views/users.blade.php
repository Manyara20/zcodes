@extends('layouts.mentor-app')
@section('content')

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-5 col-lg-4 col-xl-3 theiaStickySidebar">

                @include('partials.mentor-sidebar')

            </div>
            <div class="col-md-7 col-lg-8 col-xl-9">

                <div class="row">
                    <div class="col-md-12">
                        <h4 class="mb-4">Users</h4>
                        <div class="card card-table">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-center mb-0">
                                        <thead>
                                            <tr>
                                                <th>NAME</th>
                                                <th>EMAIL</th>
                                                <th>CREATED DATE</th>
                                                <th class="text-center">ROLE</th>
                                                <th class="text-center">ACTION</th>
                                            </tr>
                                        </thead>
                                        @foreach ( $users as $user )
                                        <tbody>

                                            <tr>
                                                <td>
                                                    <h2 class="table-avatar">
                                                        <a href="profile.html" class="avatar avatar-sm me-2">
                                                            <img class="avatar-img rounded-circle" src="{{ secure_asset('assets/img/user/user2.jpg') }}" alt="User Image"></a>
                                                        <a href="/blog">{{ $user->name }}</a>
                                                    </h2>
                                                </td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $user->created_at }}</td>
                                                <td class=" text-center"><span class="pending">Admin</span>
                                                </td>
                                                <td class="text-center"><a href="/profile/{{ Auth::user()->id}}" class="btn btn-sm bg-info-light"><i class="far fa-eye"></i> View</a></td>
                                            </tr>
                                        </tbody>
                                        @endforeach

                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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