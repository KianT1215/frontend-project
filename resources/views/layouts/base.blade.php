<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'User Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8fafc;
        }
        .sidebar {
            width: 230px;
            background-color: #1e293b;
            color: white;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
        }
        .sidebar h5 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .sidebar a {
            display: block;
            color: #cbd5e1;
            padding: 10px 20px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #334155;
            color: white;
        }
        .content {
            margin-left: 230px;
            padding: 20px;
        }
        .topbar {
            background-color: #e2e8f0;
            padding: 15px 25px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .topbar h4 {
            margin: 0;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h5>User Panel</h5>
        <a href="{{ url('/user/profile') }}"><i class="bi bi-person-circle me-2"></i> Profile</a>
        <a href="{{ url('/user/dashboard') }}" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="{{ url('/user/view-cases') }}"><i class="bi bi-balance-scale me-2"></i> View Case</a>
        <a href="{{ url('/user/view-documents') }}"><i class="bi bi-file-earmark-text me-2"></i> View Documents</a>
        <a href="{{ url('/logout') }}"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
    </div>

    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
