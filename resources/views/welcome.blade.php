    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Legal Case & Document Management System</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            body {
                background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1500&q=80')
                            no-repeat center center fixed;
                background-size: cover;
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                font-family: 'Poppins', sans-serif;
            }

            .overlay {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0.4);
                backdrop-filter: blur(5px);
                z-index: 1;
            }

            .card {
                background: rgba(255, 255, 255, 0.95);
                border-radius: 15px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
                text-align: center;
                padding: 40px;
                z-index: 2;
                position: relative;
                width: 90%;
                max-width: 600px;
            }

            .logo {
                font-size: 45px;
                color: #d4af37;
                margin-right: 10px;
            }

            .title {
                font-weight: 600;
                color: #222;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 5px;
            }

            p {
                color: #777;
                font-size: 13px;
                margin-top: 5px;
                margin-bottom: 30px;
            }

            .btn {
                border-radius: 20px;
                width: 100px;
                margin: 5px;
                font-weight: 500;
                border: none;
                transition: all 0.2s ease-in-out;
            }

            .btn-login {
                background-color: #007bff;
                color: white;
            }

            .btn-register {
                background-color: #28a745;
                color: white;
            }

            .btn:hover {
                transform: scale(1.05);
                opacity: 0.9;
            }
        </style>
    </head>
    <body>
        <div class="overlay"></div>

        <div class="card">
            <div class="title">
                <div class="logo">⚖️</div>
                <span>Legal Case & Document Management System</span>
            </div>
            <p>Manage lawyers, cases, and legal documents in one place.</p>
            <div>
                <a href="{{ url('/login-options') }}" class="btn btn-login">Login</a>
                <a href="{{ url('/register') }}" class="btn btn-register">Register</a>
            </div>
        </div>
    </body>
    </html>
