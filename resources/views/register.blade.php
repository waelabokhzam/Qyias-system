<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qyias Register</title>
    <link rel="stylesheet" href="/dist/css/styles.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo-placeholder">
                <img src="/storage/images/qiyas.png" alt="Qiyas Logo">
            </div>
            <h2>Creat New Account</h2>
            
            <form id="loginForm" action="{{url('register')}}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="username">Name</label>
                    <input type="text" id="username" name="name" placeholder="Enter your name" value="{{old('name')}}" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" placeholder="Enter your email" value="{{old('email')}}" required>
                    @error('email') <small style="color:orangered">{{ $message }}</small> @enderror

                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" value="{{old('email')}}" name="password" placeholder="Enter your password" required>
                    @error('password') <small style="color:orangered">{{ $message }}</small> @enderror
                </div>
                <div class="form-group">
                    <label for="c_password">Confirmation Password</label>
                    <input type="password" id="c_password" name="password_confirmation" placeholder="Enter your password" value="{{old('password')}}" required>
                    @error('password') <small style="color:orangered">{{ $message }}</small> @enderror
                </div>
                <div class="form-group">
                    <label for="role">Role managment</label>
                    <select name="role" id="role">
                        <option value="" selected disabled>Select Your Role</option>
                        <option value="owner">Owner</option>
                        <option value="reviewer">Reviewer</option>
                    </select>
                </div>
                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" id="rememberMe" name="rememberMe">
                        Remember Me
                    </label>
                    <a href="{{ url('/') }}" class="forgot-password">I have an Account</a>
                </div>
                <button type="submit" class="login-btn">Register</button>
            </form>
        </div>
    </div>
    <script src="/dist/js/script.js"></script>
</body>
</html>

