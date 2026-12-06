<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f2f4f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-box {
            background: white;
            padding: 35px;
            border-radius: 12px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }

        .login-box h3 {
            color: #15594e;
            font-weight: bold;
            text-align: center;
            margin-bottom: 25px;
        }

        .btn-login {
            background: #15594e;
            color: white;
            width: 100%;
        }

        .btn-login:hover {
            background: #10463d;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h3>Admin Login</h3>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Please enter valid login details.
        </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Email Address</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   placeholder="Enter Email"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Enter Password"
                   required>
        </div>

        <button type="submit" class="btn btn-login py-2">
            Login
        </button>

    </form>

</div>

</body>
</html>