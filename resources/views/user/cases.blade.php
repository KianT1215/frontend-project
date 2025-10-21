<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Client Cases - LCDMS</title>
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
.table-container {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    padding: 20px;
}
.table th {
    background-color: #e2e8f0;
}
.table-striped tbody tr:nth-of-type(odd) {
    background-color: #f8fafc;
}
.table-striped tbody tr:nth-of-type(even) {
    background-color: #f1f5f9;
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
        <h4 class="fw-bold mb-0">Client Cases</h4>
        <div class="text-muted"><i class="bi bi-house-door"></i> / Dashboard / Cases</div>
    </div>

    <div class="table-container">
        <h5 class="mb-3">Case List</h5>
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Assigned Lawyer</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cases as $case)
                <tr>
                    <td>{{ $case->id }}</td>
                    <td>{{ $case->title }}</td>
                    <td>{{ $case->lawyer_name }}</td>
                    <td>
                        @if($case->status === 'Pending')
                            <span class="badge bg-warning text-dark">{{ $case->status }}</span>
                        @elseif($case->status === 'Closed')
                            <span class="badge bg-secondary">{{ $case->status }}</span>
                        @else
                            <span class="badge bg-success">{{ $case->status }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('user.case.view', $case->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
