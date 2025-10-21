
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Registration - LCDMS</title>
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

        body {
            background: url("{{ asset('images/lighthouse.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(6px);
            background: rgba(0, 0, 0, 0.3);
        }

        .content-box {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .logo {
            font-size: 48px;
            color: #ffc107;
            margin-bottom: 10px;
        }

        .title {
            font-weight: 600;
            font-size: 1.25rem;
            margin-bottom: 25px;
            color: #000;
        }

        .form-control {
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .btn-submit {
            background-color: #ffc107;
            border: none;
            border-radius: 8px;
            color: #000;
            font-weight: 600;
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: #e0a800;
        }

        .btn-back {
            background-color: #6c757d;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            font-size: 0.9rem;
            margin-top: 10px;
        }

        .btn-back:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <div class="overlay"></div>

    <div class="content-box">
        <div class="logo">⚖️</div>
        <div class="title">Client Registration</div>

        <form method="POST" action="{{ url('/register/client') }}">
            @csrf

            <div class="mb-3 text-start">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
            </div>

            <div class="mb-3 text-start">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="example@gmail.com" required>
            </div>

            <div class="mb-3 text-start">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" placeholder="09XXXXXXXXX" required>
            </div>

            <div class="mb-3 text-start">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <div class="mb-3 text-start">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm password" required>
            </div>

            <button type="submit" class="btn btn-submit">Register</button>
            <a href="{{ url('/login/client') }}" class="btn btn-back d-block mt-2">Back</a>
        </form>
    </div>
</body>
</html>
