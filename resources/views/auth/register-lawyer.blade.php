<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lawyer Registration - LCDMS</title>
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
            max-width: 600px;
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
            margin-bottom: 15px;
            color: #000;
        }

        .message {
            color: #333;
            font-size: 0.95rem;
            margin-bottom: 10px;
        }

        a.phone {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 500;
        }

        a.phone:hover {
            text-decoration: underline;
        }

        .btn-back {
            background-color: #6c757d;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            font-size: 0.9rem;
            margin-top: 15px;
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
        <div class="title">Legal Case & Document Management System</div>
        <div class="message">
            To log in as a lawyer, you will need to contact an administrator to give you an account.
        </div>
        <a href="tel:09294662190" class="phone">09294662190</a>
        <br>
        <a href="{{ url('/login/lawyer') }}" class="btn btn-back">Back</a>
    </div>
</body>
</html>
