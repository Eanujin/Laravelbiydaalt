<!DOCTYPE html>
<html lang="mn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Divas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background: #f5f7fb;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            background: mediumaquamarine;
            padding: 18px 0;
        }
        .login-page {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }
        .login-container {
            width: 380px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .login-header {
            background: #1abc9c;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }
        .login-body {
            padding: 30px;
        }
        .input-group-text {
            background-color: #1abc9c;
            color: white;
            border: none;
        }
        .form-control {
            border: 1px solid #ddd;
        }
        .btn-login {
            background-color: #1abc9c;
            color: white;
            width: 100%;
            font-weight: bold;
            padding: 10px;
        }
        .btn-login:hover {
            background-color: #16a085;
            color: white;
        }
        .forgot-pass {
            text-decoration: none;
            color: #1abc9c;
            font-size: 14px;
        }
        .signup-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }
        .signup-link a {
            color: #1abc9c;
            text-decoration: none;
            font-weight: bold;
        }
        footer {
            margin-top: auto;
            background: #fff;
        }
    </style>
</head>
<body>

<nav class="navbar shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold">Digital Divas</a>
    </div>
</nav>

<main class="login-page">
    <div class="login-container">
        <div class="login-header">
            Login Form
        </div>
        <div class="login-body">
            <form>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" placeholder="Email or Phone">
                </div>

                <div class="input-group mb-2">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" placeholder="Password">
                </div>

                <div class="mb-3">
                    <a href="#" class="forgot-pass">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-login mb-3">Login</button>

                <div class="signup-link">
                    Not a member? <a href="#">Signup now</a>
                </div>
            </form>
        </div>
    </div>
</main>

<footer class="text-center p-3 bg-white text-black">
    &copy; Made by Digital Divas - 2026
</footer>

</body>
</html>
