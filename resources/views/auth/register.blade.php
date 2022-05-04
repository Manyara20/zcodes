<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Zcodes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">

    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">


    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="account-page">

    <div class="main-wrapper">

        <div class="bg-pattern-style bg-pattern-style-register">
            <div class="content">

                <div class="account-content">
                    <div class="account-box">
                        <div class="login-right">
                            <div class="login-header">
                                <h3><span style="color:#210317">ZCodes</span> Register</h3>
                                <p class="text-muted">Access to our dashboard</p>
                            </div>

                            <form action="/register" method="POST">
                                @csrf
                                <div class="row">
                                    <!-- <div class="col-lg-6">
                                        <div class="form-group">
                                            <label class="form-control-label">Register as</label>
                                            <select id="last-name" type="text" class="form-control" name="account_type">
                                                <option value="">Select account</option>
                                                <option value="mentee">Mentee</option>
                                                <option value="mentor">Mentor</option>
                                            </select>
                                        </div>
                                    </div> -->
                                    <div class="col-lg-12">
                                        <div class="form-group{{ $errors->has('username') ? ' has-danger' : '' }}">
                                            <label for="username" class="form-control-label">Username</label>
                                            <input class="form-control{{ $errors->has('username') ? ' is-invalid' : '' }}" placeholder="{{ __('Username') }}" type="text" name="username" value="{{ old('username') }}" value="" required autofocus>
                                            @if ($errors->has('username'))
                                            <span class="invalid-feedback" style="display: block;" role="alert">
                                                <strong>{{ $errors->first('username') }}</strong>
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group{{ $errors->has('email') ? ' has-danger' : '' }}">
                                    <label for="email" class="form-control-label">Email Address</label>
                                    <input class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" placeholder="{{ __('Email') }}" type="email" name="email" value="{{ old('email') }}" value="" required autofocus>
                                    @if ($errors->has('email'))
                                    <span class="invalid-feedback" style="display: block;" role="alert">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                    @endif
                                </div>
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <div class="form-group{{ $errors->has('password') ? ' has-danger' : '' }}">
                                                <label for="password" class="form-control-label">Password</label>
                                                <input class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" placeholder="{{ __('Password') }}" type="password" name="password" value="{{ old('password') }}" value="" required autofocus>
                                                @if ($errors->has('password'))
                                                <span class="invalid-feedback" style="display: block;" role="alert">
                                                    <strong>{{ $errors->first('password') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <div class="form-group{{ $errors->has('password_confirmation') ? ' has-danger' : '' }}">
                                                <label for="password_confirmation" class="form-control-label">Confirm
                                                    Password</label>
                                                <input class="form-control{{ $errors->has('password_confirmation') ? ' is-invalid' : '' }}" placeholder="{{ __('Confirm Password') }}" type="password" name="password_confirmation" value="{{ old('password_confirmation') }}" value="" required autofocus>
                                                @if ($errors->has('password_confirmation'))
                                                <span class="invalid-feedback" style="display: block;" role="alert">
                                                    <strong>{{ $errors->first('password_confirmation') }}</strong>
                                                </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button class="btn btn-primary login-btn" type="submit" style="background:#210317">Create Account</button>
                                <div class="account-footer text-center mt-3">
                                    Already have an account? <a class="forgot-link mb-0" href="/login">Login</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>


    <script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>

<!-- Mirrored from TOPSKILLS-html.dreamguystech.com/template/register.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 19 Feb 2022 06:03:22 GMT -->

</html>