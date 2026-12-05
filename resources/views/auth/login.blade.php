
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background:
                linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)),
                url('/images/images.jpg') center/cover no-repeat;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0,0,0,0.3);
        }

        .login-header {
            background: #ffc107;
            padding: 15px;
            text-align: center;
            font-size: 22px;
            font-weight: 600;
        }

        .login-body {
            padding: 25px 22px;
        }

        .btn-login {
            background: #ffc107;
            border: none;
            color: #111;
            font-weight: bold;
            padding: 10px;
        }

        .btn-login:hover {
            background: #e0a800;
        }

        .demo-login {
            border-top: 1px solid #eee;
            margin-top: 20px;
            padding-top: 15px;
            text-align: center;
            color: #777;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="login-header">
            Admin Login
        </div>

        <div class="login-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email address</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-login w-100">
                    Login
                </button>
            </form>

            <div class="demo-login">
                Demo Login: <strong>admin@example.com</strong> / password
            </div>

        </div>
    </div>

</body>
</html>
