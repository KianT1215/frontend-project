<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - LCDMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 240px;
            background-color: #0f172a;
            color: #fff;
            padding: 20px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .sidebar .logo {
            font-size: 36px;
            color: #ffc107;
            margin-bottom: 10px;
        }

        .sidebar h4 {
            color: white;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: 10px 20px;
            width: 100%;
            text-align: left;
            transition: background 0.3s, color 0.3s;
        }

        .sidebar a:hover {
            background-color: #1e293b;
            color: white;
        }

        /* Main Content */
        .main-content {
            margin-left: 240px;
            padding: 20px;
        }

        .topbar {
            background-color: white;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h2 {
            font-weight: 600;
            color: #0f172a;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card-box {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            transition: all 0.3s;
        }

        .card-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .card-box i {
            font-size: 40px;
            color: #0d6efd;
            margin-bottom: 10px;
        }

        .card-box h5 {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .card-box p {
            font-size: 22px;
            font-weight: 700;
            margin: 0;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">⚖️</div>
        <h4>LCDMS</h4>
        <a href="#"><i class="bi bi-house-door me-2"></i> Dashboard</a>
        <a href="#"><i class="bi bi-person-lines-fill me-2"></i> Lawyers</a>
        <a href="#"><i class="bi bi-folder2-open me-2"></i> Cases</a>
        <a href="#"><i class="bi bi-file-earmark-text me-2"></i> Documents</a>
        <a href="#"><i class="bi bi-gear me-2"></i> Settings</a>
        <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="topbar">
            <h2>Client Dashboard</h2>
            <div>
                <i class="bi bi-person-circle fs-4 text-primary"></i>
            </div>
        </div>

        <div class="cards">
            <div class="card-box">
                <i class="bi bi-people-fill"></i>
                <h5>Total Lawyers</h5>
                <p>{{ $totalLawyers ?? 2 }}</p>
            </div>
            <div class="card-box">
                <i class="bi bi-folder2-open"></i>
                <h5>Total Cases</h5>
                <p>{{ $totalCases ?? 0 }}</p>
            </div>
            <div class="card-box">
                <i class="bi bi-file-earmark-text"></i>
                <h5>Total Documents</h5>
                <p>{{ $totalDocuments ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Logout Confirmation Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Are you sure you want to log out?</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
