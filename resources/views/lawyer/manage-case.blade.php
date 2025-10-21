<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Cases</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    background-color: #f8fafc;
    font-family: 'Poppins', sans-serif;
}
.header {
    background-color: #0f172a;
    color: white;
    padding: 15px 30px;
}
.header h4 {
    margin: 0;
}
.table thead {
    background-color: #e2e8f0;
}
.btn-back {
    background-color: #0f172a;
    color: white;
    border-radius: 6px;
    padding: 8px 16px;
    text-decoration: none;
}
.btn-back:hover {
    background-color: #1e293b;
    color: white;
}
.btn-action {
    border: none;
    border-radius: 6px;
    padding: 6px 14px;
    color: white;
}
.btn-edit { background-color: #2563eb; }
.btn-delete { background-color: #dc2626; }
.btn-edit:hover { background-color: #1d4ed8; }
.btn-delete:hover { background-color: #b91c1c; }
</style>
</head>

<body>
    <div class="header d-flex justify-content-between align-items-center">
        <h4>Manage Cases</h4>
        <a href="{{ url('/lawyer/dashboard') }}" class="btn-back"><i class="bi bi-arrow-left"></i> Back</a>
    </div>

    <div class="container mt-4">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Case Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>People vs. Santos</td>
                    <td>Criminal case regarding fraud investigation</td>
                    <td><span class="badge bg-success">Open</span></td>
                    <td>
                        <button class="btn-action btn-edit">Edit</button>
                        <button class="btn-action btn-delete">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Lopez vs. De Vera</td>
                    <td>Civil case over property dispute</td>
                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                    <td>
                        <button class="btn-action btn-edit">Edit</button>
                        <button class="btn-action btn-delete">Delete</button>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>City of Manila vs. Reyes</td>
                    <td>Administrative complaint for negligence</td>
                    <td><span class="badge bg-danger">Closed</span></td>
                    <td>
                        <button class="btn-action btn-edit">Edit</button>
                        <button class="btn-action btn-delete">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
