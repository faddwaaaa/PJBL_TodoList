<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f5f5;
        }
        .register-box {
            width: 400px;
            background: #fff;
            border-radius: 12px;
            padding: 30px;
        }
    </style>
</head>
<body>

<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="register-box shadow">

        <h3 class="fw-bold text-center mb-4">Register</h3>

        <form action="proses_register.php" method="post">

            <label class="fw-semibold">Nama</label>
            <input type="text" name="name" class="form-control mb-3" required>

            <label class="fw-semibold">Tanggal Lahir</label>
            <input type="date" name="birth_date" class="form-control mb-3" required>

            <label class="fw-semibold">Email</label>
            <input type="email" name="email" class="form-control mb-3" required>

            <label class="fw-semibold">Username</label>
            <input type="text" name="username" class="form-control mb-3" required>

            <label class="fw-semibold">Password</label>
            <input type="password" name="password" class="form-control mb-4" required>

            <button type="submit" class="btn btn-primary w-100 mb-3">Register</button>

            <p class="text-center mb-0">
                Sudah punya akun?
                <a href="login.php" class="text-decoration-none">Login Disini</a>
            </p>
        </form>
    </div>
</div>
</body>
</html>
