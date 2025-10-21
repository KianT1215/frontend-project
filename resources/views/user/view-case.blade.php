<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Case - LCDMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background-color: #f9fafb;
    font-family: 'Poppins', sans-serif;
}
.sidebar {
    width: 230px;
    height: 100vh;
    position: fixed;
    background-color: #0f172a;
    color: #fff;
    padding-top: 20px;
}
.sidebar .logo {
    text-align: center;
    margin-bottom: 30px;
}
.sidebar .logo i {
    font-size: 40px;
    color: #facc15;
}
.sidebar .logo h5 {
    margin-top: 5px;
    font-weight: 700;
}
.sidebar a {
    color: #d1d5db;
    text-decoration: none;
    padding: 12px 25px;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: .3s;
}
.sidebar a:hover, .sidebar a.active {
    background-color: #1e293b;
    color: #fff;
}
.main {
    margin-left: 230px;
    padding: 20px;
}
.header {
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
}
.card {
    border-radius: 10px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
}
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo">
        <i class="bi bi-scale"></i>
        <h5>LCDMS</h5>
    </div>
    <a href="{{ url('/user/dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="#"><i class="bi bi-people"></i> Lawyers</a>
    <a href="{{ url('/user/cases') }}" class="active"><i class="bi bi-folder"></i> Cases</a>
    <a href="#"><i class="bi bi-file-earmark-text"></i> Documents</a>
    <a href="#"><i class="bi bi-gear"></i> Settings</a>
    <a href="#"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<div class="main">
    <div class="header d-flex justify-content-between align-items-center">
        <h4 class="fw-bold mb-0">Case Details</h4>
        <div class="text-muted"><i class="bi bi-house-door"></i> / Dashboard / Cases / View</div>
    </div>

    <div class="card p-4 bg-white">
        <h5 class="fw-bold mb-3">{{ $case->title }}</h5>
        <p><strong>Case ID:</strong> {{ $case->id }}</p>
        <p><strong>Assigned Lawyer:</strong> {{ $case->lawyer_name }}</p>
        <p><strong>Status:</strong> {{ $case->status }}</p>
        <p><strong>Description:</strong> {{ $case->description }}</p>
        <a href="{{ url('/user/cases') }}" class="btn btn-secondary mt-3"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
</div>

</body>
</html>
