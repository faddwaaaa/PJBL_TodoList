<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f5f5;
        }
        .login-box {
            width: 380px;
            margin: 0 auto;
            margin-top: 120px;
            padding: 30px;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }
        .login-title {
            font-weight: 700;
        }
    </style>
</head>
<body>
<div class="login-box">
    <h3 class="text-center login-title mb-4">Login</h3>
    <form action="proses_login.php" method="post">
        <label class="fw-semibold">Username</label>
        <input type="text" name="username" class="form-control mb-3" required>

        <label class="fw-semibold">Password</label>
        <input type="password" name="password" class="form-control mb-4" required>

        <button type="submit" class="btn btn-primary w-100 mb-3">Login</button>

        <p class="text-center mb-0">
            Belum punya akun?
            <a href="register.php" class="text-decoration-none">Register Disini</a>
        </p>

    </form>
</div>

</body>
</html>
