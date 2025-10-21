<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lawyer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }
        .sidebar {
            width: 220px;
            height: 100vh;
            background-color: #0f172a;
            color: #fff;
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 20px;
        }
        .sidebar h4 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
        }
        .sidebar a {
            color: #fff;
            display: block;
            padding: 10px 20px;
            margin: 5px 0;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #1e293b;
        }
        .sidebar i {
            margin-right: 8px;
        }
        .topbar {
            margin-left: 220px;
            background-color: #d1d5db;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .content {
            margin-left: 220px;
            padding: 30px;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        .card h5 {
            font-weight: 600;
            color: white;
            padding: 10px;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        .card-body {
            background: white;
            border-bottom-left-radius: 10px;
            border-bottom-right-radius: 10px;
        }
        .btn-manage {
            margin: 10px 5px;
            padding: 8px 18px;
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 500;
        }
        .btn-green {
            background-color: #22c55e;
        }
        .btn-yellow {
            background-color: #f59e0b;
        }
        .btn-green:hover {
            background-color: #16a34a;
        }
        .btn-yellow:hover {
            background-color: #d97706;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4>Lawyer Panel</h4>
        <a href="#"><i class="bi bi-person-circle"></i> Profile</a>
        <a href="#" class="active"><i class="bi bi-bar-chart"></i> Dashboard</a>
        <a href="#"><i class="bi bi-folder"></i> Manage Case</a>
        <a href="#"><i class="bi bi-plus-square"></i> Add Case</a>
        <a href="#"><i class="bi bi-folder2-open"></i> Manage Documents</a>
        <a href="#"><i class="bi bi-plus-circle"></i> Add Documents</a>
        <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>

    <div class="topbar">
        <h4><i class="bi bi-scale"></i> Dashboard</h4>
        <span class="text-muted">Dashboard</span>
    </div>

    <div class="content">
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="card">
                    <h5 style="background-color:#3b82f6;">Total Lawyers</h5>
                    <div class="card-body"><h4>{{ $totalLawyers ?? 2 }}</h4></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <h5 style="background-color:#10b981;">Total Cases</h5>
                    <div class="card-body"><h4>{{ $totalCases ?? 0 }}</h4></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <h5 style="background-color:#f59e0b;">Total Documents</h5>
                    <div class="card-body"><h4>{{ $totalDocuments ?? 0 }}</h4></div>
                </div>
            </div>
        </div>

        <div>
            <button class="btn-manage btn-green">Manage Case</button>
            <button class="btn-manage btn-yellow">Manage Documents</button>
        </div>
    </div>

    <!-- Logout Confirmation Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border: none; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                <div class="modal-body text-center p-4">
                    <p class="fw-semibold mb-2" style="font-size: 15px; color: #111827;">
                        You are about to log out. Do you wish to continue?
                    </p>
                    <div class="d-flex justify-content-center gap-2 mt-3">
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm px-3 py-1" style="border-radius: 5px;">Logout</button>
                        </form>
                        <button type="button" class="btn btn-secondary btn-sm px-3 py-1" style="border-radius: 5px;" data-bs-dismiss="modal">
                            Continue
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
