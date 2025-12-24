<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Login - {{ config('app.name') }}</title>

    {{-- SB Admin CSS --}}
    <link href="{{ asset('assets/sbadmin/css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <style>
        body {
            background-color: #a60031; /* BG diganti */
        }

        .login-card {
            border-radius: 1rem;
        }

        .login-icon {
            font-size: 3rem;
            color: #a60031;
        }

        .btn-primary {
            background-color: #a60031;
            border-color: #a60031;
        }

        .btn-primary:hover {
            background-color: #8c0029;
            border-color: #8c0029;
        }
    </style>
</head>

<body>
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="col-lg-4 col-md-6">

            <div class="card shadow-lg border-0 login-card">

                {{-- Body --}}
                <div class="card-body p-5">

                    <div class="text-center mb-4">
                        <img src="{{ asset('img/lg.png') }}" 
                             alt="Logo {{ config('app.name') }}" 
                             class="mb-2"
                             style="max-width: 100px; height: auto;">

                        <p class="text-muted mb-0">
                            Silakan login untuk melanjutkan
                        </p>
                    </div>

                    {{-- Session Error --}}
                    @if (session('error'))
                        <div class="alert alert-danger text-center">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.process') }}">
                        @csrf

                        {{-- Email --}}
                        <div class="form-floating mb-3">
                            <input
                                class="form-control @error('email') is-invalid @enderror"
                                id="inputEmail"
                                type="email"
                                name="email"
                                placeholder="name@example.com"
                                value="{{ old('email') }}"
                                required
                                autofocus>
                            <label for="inputEmail">Email</label>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="form-floating mb-3">
                            <input
                                class="form-control @error('password') is-invalid @enderror"
                                id="inputPassword"
                                type="password"
                                name="password"
                                placeholder="Password"
                                required>
                            <label for="inputPassword">Password</label>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Remember Me --}}
                        <div class="form-check mb-4">
                            <input class="form-check-input" id="remember" type="checkbox" name="remember">
                            <label class="form-check-label" for="remember">
                                Remember Me
                            </label>
                        </div>

                        {{-- Button --}}
                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </button>

                    </form>
                </div>

                {{-- Footer --}}
                <div class="card-footer text-center bg-light py-3">
                    <small class="text-muted">
                        &copy; {{ date('Y') }} {{ config('app.name') }}
                    </small>
                </div>

            </div>

        </div>
    </div>

    {{-- JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
    <script src="{{ asset('assets/sbadmin/js/scripts.js') }}"></script>
</body>

</html>
