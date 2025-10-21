    <!-- resources/views/register.blade.php -->
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register - LCDMS</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            * {
                box-sizing: border-box;
                font-family: 'Poppins', sans-serif;
            }

            body, html {
                margin: 0;
                padding: 0;
                height: 100%;
            }

            .container-fluid {
                height: 100vh;
            }

            .left-side {
                background: url("{{ asset('images/lighthouse.jpg') }}") no-repeat center center;
                background-size: cover;
            }

            .right-side {
                background-color: #0f172a;
                color: white;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .form-box {
                width: 100%;
                max-width: 400px;
            }

            .form-box h2 {
                font-weight: 700;
                margin-bottom: 10px;
            }

            .form-box .form-control {
                margin-bottom: 15px;
                border-radius: 10px;
                padding: 10px;
            }

            .btn-register {
                background-color: #007bff;
                color: white;
                border-radius: 10px;
                width: 100%;
                padding: 10px;
                font-weight: 500;
            }

            .btn-register:hover {
                background-color: #0056b3;
            }

            .logo {
                font-size: 36px;
                color: #ffc107;
            }

            a {
                color: #0d6efd;
                text-decoration: none;
            }

            a:hover {
                text-decoration: underline;
            }

            .small-text {
                font-size: 0.875rem;
            }
        </style>
    </head>
    <body>
        <div class="container-fluid">
            <div class="row g-0 h-100">
                <div class="col-md-6 left-side d-none d-md-block"></div>
                <div class="col-md-6 right-side">
                    <div class="form-box">
                        <div class="text-center mb-4">
                            <div class="logo">⚖️</div>
                            <h2>LCDMS</h2>
                            <h4 class="fw-light">Register</h4>
                        </div>

                        <form action="{{ url('/register') }}" method="POST">
                            @csrf
                            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>

                            <button type="submit" class="btn btn-register mt-2">Sign up</button>
                        </form>

                        <p class="text-center mt-3 small-text">
                            Already have an account?
                            <a href="{{ url('/login-options') }}">Log in now</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>
