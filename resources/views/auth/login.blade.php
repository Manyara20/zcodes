<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <title>Zcodes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets1/img/favicon.png') }}">

    <link rel="stylesheet" href="{{ secure_asset('assets/css/bootstrap.min.css') }}">

    <link rel="stylesheet" href="{{ secure_asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ secure_asset('assets/plugins/fontawesome/css/all.min.css') }}">

    <link rel="stylesheet" href="{{ secure_asset('assets/css/style.css') }}">
</head>

<body class="account-page">

    <div class="main-wrapper">

        <div class="bg-pattern-style">
            <div class="content">

                <div class="account-content">
                    <div class="account-box">
                        <div class="login-right">
                            <div class="login-header">
                                <h3>Login <span style="color:#210317">Zcodes</span></h3>
                                <p class="text-muted">Access to our dashboard</p>
                            </div>
                            <form action="/login" method="POST">
                                @csrf

                                <div class="form-group{{ $errors->has('email') ? ' has-danger' : '' }}">
                                    <label for="email" class="form-control-label">Email Address</label>
                                    <input class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" placeholder="{{ __('Email') }}" type="email" name="email" value="{{ old('email') }}" value="" required autofocus>
                                    @if ($errors->has('email'))
                                    <span class="invalid-feedback" style="display: block;" role="alert">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label class="form-control-label">Password</label>
                                    <div class="pass-group">
                                        <input type="password" name="password" class="form-control pass-input">
                                        <span class="fas fa-eye toggle-password"></span>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <a class="forgot-link" href="#">Forgot Password ?</a>
                                </div>
                                <button class="btn btn-primary login-btn" type="submit" style="background:#210317">Login</button>
                                <div class="text-center dont-have">Don’t have an account? <a href="/register">Register</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>


    <script src="{{ secure_asset('assets/js/jquery-3.6.0.min.js') }}"></script>

    <script src="{{ secure_asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ secure_asset('assets/js/script.js') }}"></script>
</body>


</html>