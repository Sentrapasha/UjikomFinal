<!DOCTYPE html>
<html dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - LapLoop</title>
    <link href="{{ asset('assets/dist/css/style.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<body>
<div class="main-wrapper">
    <div class="auth-wrapper d-flex no-block justify-content-center align-items-center" style="background:url({{ asset('assets/images/big/auth-bg.jpg') }}) no-repeat center center;">
        <div class="auth-box">
            <div id="registerform">
                <div class="logo">
                    <span class="db"><img src="{{ asset('assets/images/logo-icon.png') }}" alt="logo" /></span>
                    <h5 class="font-medium m-b-20">Create Account LapLoop</h5>
                </div>

                <form class="form-horizontal m-t-20" action="{{ route('actionRegister') }}" method="POST">
                    @csrf

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="ti-user"></i></span>
                        </div>
                        <input type="text" name="username" value="{{ old('username') }}" class="form-control form-control-lg" placeholder="Username" required>
                    </div>
                    @error('username') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="ti-email"></i></span>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg" placeholder="Email" required>
                    </div>
                    @error('email') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="ti-lock"></i></span>
                        </div>
                        <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
                    </div>
                    @error('password') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="ti-lock"></i></span>
                        </div>
                        <input type="password" name="password_confirmation" class="form-control form-control-lg" placeholder="Confirm Password" required>
                    </div>

                    <div class="form-group text-center">
                        <div class="col-xs-12 p-b-20">
                            <button class="btn btn-block btn-lg btn-info" type="submit">Sign Up</button>
                        </div>
                    </div>

                    <div class="form-group m-b-0 m-t-10">
                        <div class="col-sm-12 text-center">
                            Already have an account? <a href="{{ route('login') }}" class="text-info m-l-5"><b>Login</b></a>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('success'))
<script>
Swal.fire({
    title: "Selamat!",
    text: "{{ session('success') }}",
    icon: "success",
    confirmButtonText: "OK"
});
</script>
@endif

@if ($errors->any())
<script>
Swal.fire({
    title: "Periksa kembali!",
    html: `{!! implode('<br>', $errors->all()) !!}`,
    icon: "error"
});
</script>
@endif

</body>
</html>
