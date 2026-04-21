<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Admin Register - Vegbowl</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-7">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header">
                                    <h3 class="text-center font-weight-light my-4">
                                        @if(!session('admin_otp_sent'))
                                            Create Admin Account
                                        @else
                                            Verify OTP
                                        @endif
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <!-- SIGNUP FORM -->
                                    @if(!session('admin_otp_sent'))
                                        <form method="POST" action="{{ route('admin.sendOtp') }}">
                                            @csrf

                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputName" type="text" name="name" placeholder="Enter your name" value="{{ old('name') }}" required />
                                                <label for="inputName">Full Name</label>
                                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>

                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputContact" type="text" name="contact" placeholder="admin@example.com or 9876543210" value="{{ old('contact') }}" required />
                                                <label for="inputContact">Email or Phone</label>
                                                @error('contact') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>

                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0 position-relative">
                                                        <input class="form-control" id="inputPassword" type="password" name="password" placeholder="Create a password" required />
                                                        <label for="inputPassword">Password</label>
                                                       
                                                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0 position-relative">
                                                        <input class="form-control" id="inputPasswordConfirm" type="password" name="password_confirmation" placeholder="Confirm password" required />
                                                        <label for="inputPasswordConfirm">Confirm Password</label>
                                                       
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-4 mb-0">
                                                <div class="d-grid">
                                                    <button class="btn btn-primary btn-block" type="submit">Send OTP</button>
                                                </div>
                                            </div>
                                        </form>
                                    @endif

                                    <!-- OTP FORM -->
                                    @if(session('admin_otp_sent'))
                                        <form method="POST" action="{{ route('admin.verifyOtp') }}">
                                            @csrf

                                            <div class="mb-3">
                                                <label class="mb-2">Enter 6-Digit OTP</label>
                                                <div class="d-flex justify-content-center gap-2">
                                                    @for ($i = 1; $i <= 6; $i++)
                                                        <input type="text" maxlength="1" class="form-control text-center" style="width: 50px; font-size: 20px; font-weight: bold;" name="otp[]" required />
                                                    @endfor
                                                </div>
                                                @error('otp') <small class="text-danger d-block mt-2">{{ $message }}</small> @enderror
                                            </div>

                                            <div class="mt-4 mb-0">
                                                <div class="d-grid">
                                                    <button class="btn btn-primary btn-block" type="submit">Verify & Register</button>
                                                </div>
                                            </div>

                                            <div class="text-center mt-3">
                                                <a href="{{ route('admin-register') }}" class="small">Back to Register</a>
                                            </div>
                                        </form>
                                    @endif
                                </div>
                                <div class="card-footer text-center py-3">
                                    <div class="small"><a href="{{ route('login') }}">Already have an account? Go to login</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
        <div id="layoutAuthentication_footer">
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Vegbowl 2024</div>
                        <div>
                            <a href="#">Privacy Policy</a>
                            &middot;
                            <a href="#">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
</body>
</html>