<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background-color: #f4f4f4;
        }

        .login-card {
            background-color: #9FC2CF;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .login-btn {
            background-color: #2D39C4;
            color: white;
        }

        .login-btn:hover {
            background-color: #1f28a8;
            color: white;
        }

        .siswa-link {
            font-weight: bold;
            color: black;
            text-decoration: none;
        }

        .siswa-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="col-12 col-md-6 col-lg-5">
            
            {{-- Form Login Masuk ke Sini --}}
            <div class="login-card w-100">
                <h5 class="text-center mb-4">Login Sebagai Admin</h5>

                <form method="POST" action="{{ route('login.post') }}" autocomplete="off">
                    @csrf

                    <div class="mb-3 position-relative">
                        <i class="fa fa-user position-absolute mt-2 ms-2 text-muted"></i>
                        <input type="text" 
                            name="username"
                            class="form-control ps-5"
                            placeholder="Username"
                            autocomplete="off"
                            required>
                    </div>

                    <div class="mb-3 position-relative">
                        <i class="fa fa-lock position-absolute mt-2 ms-2 text-muted"></i>
                        <input type="password" 
                            name="password"
                            class="form-control ps-5"
                            placeholder="Password"
                            autocomplete="new-password"
                            required>
                    </div>

                    <button type="submit" class="btn login-btn w-100">
                        Login
                    </button>

                    <div class="text-center mt-3">
                        <small>
                            <a href="#" class="text-decoration-none">Lupa Password?</a>
                        </small>
                    </div>
                </form>

                @if(session('error'))
                    <div class="text-danger mt-2 text-center">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="text-center mt-3">
                    <a href="{{ route('login.siswa') }}" class="siswa-link">
                        Login Sebagai Siswa
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>