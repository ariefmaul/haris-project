<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - POS Koperasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #F4F7F5;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .login-container {
            width: 420px;
        }

        .login-card {
            background: white;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .brand-title {
            color: #1F3D2B;
            font-weight: 700;
        }

        .form-control {
            border-radius: 8px;
            padding: 10px;
        }

        .form-control:focus {
            border-color: #1F3D2B;
            box-shadow: 0 0 0 0.15rem rgba(31,61,43,0.25);
        }

        .btn-login {
            background: #1F3D2B;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px;
        }

        .btn-login:hover {
            background: #355E3B;
            color: white;
        }

        .login-footer {
            font-size: 13px;
            color: #888;
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="login-card">

        <div class="text-center mb-4">
            <h3 class="brand-title">POS Koperasi</h3>
            <p class="text-muted mb-0">Sistem Transaksi Koperasi Sekolah</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-login w-100">
                Login
            </button>

        </form>

        <div class="text-center mt-4 login-footer">
            © {{ date('Y') }} POS Koperasi
        </div>

    </div>

</div>

</body>
</html>