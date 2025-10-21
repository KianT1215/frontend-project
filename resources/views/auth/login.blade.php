<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LCDMS</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <div class="container">
        <div class="left">
            <img src="{{ asset('images/lighthouse.jpg') }}" alt="Lighthouse">
        </div>

        <div class="right">
            <div class="form-container">
                <div class="logo">⚖️</div>
                <h2>LCDMS</h2>
                <h3>Login</h3>

                <form action="{{ url('/login') }}" method="POST">
                    @csrf
                    <input type="text" name="email" placeholder="Email or phone number" required>
                    <input type="password" name="password" placeholder="Enter password" required>

                    <button type="submit" class="btn">Sign in</button>
                </form>

                <p class="small">Don’t have an account? 
                    <a href="{{ url('/register') }}">Sign up now</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
