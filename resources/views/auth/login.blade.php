<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Dahlia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .login-title {
            color: #174a85;
            font-weight: bold;
        }

        .btn-login {
            background: #174a85;
            color: white;
            width: 100%;
        }

        .btn-login:hover {
            background: #10365f;
            color: white;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h3 class="text-center login-title">DAHLIA</h3>
        <p class="text-center text-muted mb-4">
            Login Administrator
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                    class="form-control"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                    class="form-control"
                    placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-login">
                Login
            </button>
        </form>
    </div>

</body>
</html>