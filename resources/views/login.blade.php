<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QIYAS Login</title>
    <link rel="stylesheet" href="/dist/css/styles.css">
</head>

<body>
    <div class="login-container">

        <div class="login-card">
            <div class="logo-placeholder">
                <!-- Placeholder for school logo -->
                <img src="/storage/images/qiyas.png" alt="Qiyas Logo">
            </div>
            <h2>Login to Your Account</h2>
            @if (session('login_error'))
                <div style="color:red;">
                    {{ session('login_error') }}
                </div>
            @endif
            <form id="loginForm" action="{{ url('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email"
                        value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" value="{{ old('email') }}" name="password"
                        placeholder="Enter your password" required>
                </div>
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" id="rememberMe" name="rememberMe">
                        Remember Me
                    </label>
                    <a href="{{ url('register') }}" style="text-decoration: none;color: #764ba2">Create Account</a>
                </div>
                <button type="submit" class="login-btn">Login</button>
            </form>
        </div>
    </div>
    <script src="/dist/js/script.js"></script>
</body>

</html>
