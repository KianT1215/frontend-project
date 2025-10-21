<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f5f6fa; }
        .sidebar {
            position: fixed; top: 0; left: 0; height: 100%; width: 220px;
            background-color: #1f2a40; color: #fff; display: flex; flex-direction: column;
        }
        .sidebar .title {
            font-weight: 700; text-align: center; padding: 20px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar a {
            color: #d0d6de; text-decoration: none; padding: 12px 20px;
            display: flex; align-items: center; gap: 10px; transition: .3s;
        }
        .sidebar a:hover, .sidebar a.active { background-color: #273550; color: #fff; }
        .content { margin-left: 220px; min-height: 100vh; background-color: #f9f9f9; }
        .header {
            background-color: #d6d6d6; padding: 15px 25px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .header h4 { margin: 0; font-weight: 600; display: flex; align-items: center; gap: 10px; }
        .card { border: none; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
        .card-header { font-weight: 500; color: #fff; }
        .btn-manage { border: none; color: #fff; padding: 8px 15px; border-radius: 5px; font-weight: 500; }
        .btn-blue { background-color: #007bff; }
        .btn-green { background-color: #28a745; }
        .btn-orange { background-color: #f39c12; }
    </style>
</head>
<body>

    {{-- Sidebar --}}
    <div class="sidebar">
        <div class="title">Admin Panel</div>
        <a href="#"><i class="bi bi-person-circle"></i>Profile</a>
        <a href="#" class="active"><i class="bi bi-speedometer2"></i>Dashboard</a>
        <a href="#"><i class="bi bi-people"></i>Manage Lawyers</a>
        <a href="#"><i class="bi bi-person-plus"></i>Add Lawyer</a>
        <a href="#"><i class="bi bi-folder2"></i>Manage Case</a>
        <a href="#"><i class="bi bi-plus-square"></i>Add Case</a>
        <a href="#"><i class="bi bi-file-earmark-text"></i>Manage Documents</a>
        <a href="#"><i class="bi bi-file-earmark-plus"></i>Add Documents</a>

        {{-- Logout Button triggers modal --}}
        <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">
            <i class="bi bi-box-arrow-right"></i>Logout
        </a>
    </div>

    {{-- Main Content --}}
    <div class="content">
        <div class="header">
            <h4><i class="bi bi-bar-chart"></i> Dashboard</h4>
            <span class="text-muted">Admin Dashboard</span>
        </div>

        <div class="container mt-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-header bg-primary">Total Lawyers</div>
                        <div class="card-body">
                            <h4>{{ $totalLawyers ?? 2 }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-header bg-success">Total Cases</div>
                        <div class="card-body">
                            <h4>{{ $totalCases ?? 0 }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center">
                        <div class="card-header bg-warning">Total Documents</div>
                        <div class="card-body">
                            <h4>{{ $totalDocuments ?? 0 }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-3">
                <button class="btn-manage btn-blue">Manage Lawyers</button>
                <button class="btn-manage btn-green">Manage Cases</button>
                <button class="btn-manage btn-orange">Manage Documents</button>
            </div>
        </div>
    </div>

    {{-- Logout Confirmation Modal --}}
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <p class="fw-semibold mb-3" style="font-size: 15px; color: #111827;">
                        You are about to log out. Do you wish to continue?
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-danger px-3 py-1">Logout</button>
                        </form>
                        <button type="button" class="btn btn-secondary px-3 py-1" data-bs-dismiss="modal">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
