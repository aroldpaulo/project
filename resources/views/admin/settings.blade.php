<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings | CHIBUGAN Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="admin.css">

</head>
<body class="min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-lg sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-danger fs-4 fw-bold" href="dashboard.html">
                <i class="bi bi-gear-fill me-2"></i>CHIBUGAN Admin Panel
            </a>
            <div class="d-flex align-items-center">
                <span class="text-secondary fw-semibold me-4 d-none d-md-inline">
                    <i class="bi bi-person-circle me-1"></i> Admin: Josh
                </span>
                <a class="logout-warning text-sm fw-semibold text-decoration-none" href="../index.html">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="bg-dark shadow-sm sticky-top" style="top: 56px;">
        <div class="container-fluid px-4 d-flex overflow-x-auto">
            
            <a href="{{route('cashier.dashboard')}}" class="btn btn-success py-3 px-4 rounded-0 fw-bolder border-0 text-white" style="background-color: #198754;">
                <i class="bi bi-cash-coin me-1"></i> Cashier Panel
            </a>
            
            <a href="{{route('admin.dashboard')}}" class="btn btn-danger py-3 px-4 rounded-0 fw-bold border-0">
                <i class="bi bi-bar-chart-fill me-1"></i> Dashboard
            </a>
            <a href="{{ route('admin.manage.users') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-people-fill me-1"></i> Manage Users
            </a>

            <a href="{{ route('admin.menu') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-list-nested me-1"></i> Menu Management
            </a>
            <a href="{{ route('admin.order') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-bell-fill me-1"></i> Order Monitoring
            </a>
            <a href="settings.html" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75 d-none d-lg-flex">
                <i class="bi bi-gear-wide-connected me-1"></i> Settings
            </a>
        </div>
    </div>

    <div class="container-fluid px-4 mt-4 pb-5">

        <h1 class="fs-2 fw-bold text-danger mb-4 border-bottom pb-3"><i class="bi bi-gear-wide-connected me-2"></i> System Settings & Configuration</h1>

        <div class="row g-4">
            <div class="col-lg-3">
                <div class="card card-admin bg-white p-3">
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <button class="nav-link text-start active" id="v-pills-general-tab" data-bs-toggle="pill" data-bs-target="#v-pills-general" type="button" role="tab" aria-controls="v-pills-general" aria-selected="true"><i class="bi bi-toggles2 me-2"></i> General Configuration</button>
                        <button class="nav-link text-start" id="v-pills-security-tab" data-bs-toggle="pill" data-bs-target="#v-pills-security" type="button" role="tab" aria-controls="v-pills-security" aria-selected="false"><i class="bi bi-shield-lock me-2"></i> Security</button>
                        <button class="nav-link text-start" id="v-pills-logs-tab" data-bs-toggle="pill" data-bs-target="#v-pills-logs" type="button" role="tab" aria-controls="v-pills-logs" aria-selected="false"><i class="bi bi-journals me-2"></i> Audit Logs</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <div class="tab-content" id="v-pills-tabContent">
                    
                    <div class="tab-pane fade show active" id="v-pills-general" role="tabpanel" aria-labelledby="v-pills-general-tab">
                        <div class="card card-admin bg-white p-4">
                            <h4 class="fw-bold text-danger mb-3">General Configuration</h4>
                            <form>
                                <div class="mb-3">
                                    <label for="storeName" class="form-label fw-semibold">Store Name</label>
                                    <input type="text" class="form-control" id="storeName" value="CHIBUGAN Filipino Cuisine" required>
                                </div>
                                <div class="mb-3">
                                    <label for="currency" class="form-label fw-semibold">Default Currency</label>
                                    <select id="currency" class="form-select">
                                        <option value="PHP" selected>Philippine Peso (PHP)</option>
                                        <option value="USD">US Dollar (USD)</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="timezone" class="form-label fw-semibold">Timezone</label>
                                    <select id="timezone" class="form-select">
                                        <option value="Asia/Manila" selected>Asia/Manila (PST)</option>
                                        <option value="GMT">Greenwich Mean Time (GMT)</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary fw-bold"><i class="bi bi-save me-2"></i> Save General Settings</button>
                            </form>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="v-pills-security" role="tabpanel" aria-labelledby="v-pills-security-tab">
                        <div class="card card-admin bg-white p-4">
                            <h4 class="fw-bold text-danger mb-3">Security Settings</h4>
                            <form>
                                <div class="mb-3">
                                    <label for="passwordPolicy" class="form-label fw-semibold">Password Requirements</label>
                                    <select id="passwordPolicy" class="form-select">
                                        <option selected>Minimum 8 Characters, Mixed Case</option>
                                        <option>Minimum 10 Characters, Mixed Case, 1 Number, 1 Symbol</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label for="sessionTimeout" class="form-label fw-semibold">Inactivity Session Timeout (minutes)</label>
                                    <input type="number" class="form-control" id="sessionTimeout" value="30" min="5" required>
                                </div>
                                <button type="submit" class="btn btn-primary fw-bold"><i class="bi bi-save me-2"></i> Save Security Settings</button>
                            </form>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="v-pills-logs" role="tabpanel" aria-labelledby="v-pills-logs-tab">
                        <div class="card card-admin bg-white p-4">
                            <h4 class="fw-bold text-danger mb-3">System Audit Logs</h4>
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle-fill me-2"></i> This section shows detailed, time-stamped records of major system actions (user edits, credit changes, menu updates).
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>Timestamp</th>
                                            <th>User</th>
                                            <th>Action</th>
                                            <th>Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>10/13/2025 8:35 PM</td>
                                            <td>ADM001 (Jane Doe)</td>
                                            <td>CREDIT UPDATE</td>
                                            <td>Added ₱ 500.00 to CUST305.</td>
                                        </tr>
                                        <tr>
                                            <td>10/13/2025 8:10 PM</td>
                                            <td>ADM001 (Jane Doe)</td>
                                            <td>MENU EDIT</td>
                                            <td>Updated price of MD004 (Kare-Kare) to ₱ 220.00.</td>
                                        </tr>
                                        <tr>
                                            <td>10/13/2025 7:55 PM</td>
                                            <td>ADM001 (Jane Doe)</td>
                                            <td>USER ACTION</td>
                                            <td>Suspended CASH102 (Maria Santos).</td>
                                        </tr>
                                        <tr>
                                            <td>10/13/2025 7:00 PM</td>
                                            <td>SYSTEM</td>
                                            <td>BACKUP</td>
                                            <td>Daily database backup completed successfully.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <button class="btn btn-outline-secondary mt-3"><i class="bi bi-cloud-arrow-down me-2"></i> Export Logs (CSV)</button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white py-3 mt-5">
        <div class="container-fluid px-4 text-center">
            <small>&copy; 2025 CHIBUGAN Admin System. Static Mockup.</small>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>