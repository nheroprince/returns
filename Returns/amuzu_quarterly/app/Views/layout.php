<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Dashboard') ?> - Amuzu Quarterly Returns</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 250px;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: #2c3e50;
            color: white;
            overflow-y: auto;
            z-index: 1000;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            border-left: 3px solid transparent;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #34495e;
            border-left-color: #3498db;
            color: white;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
        }
        .navbar {
            margin-left: var(--sidebar-width);
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content,
            .navbar {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="p-3">
            <h4 class="text-white mb-0">Amuzu Returns</h4>
        </div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('dashboard.php') ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('quarters.php') ?>">
                    <i class="bi bi-calendar3"></i> Quarters
                </a>
            </li>
            <li class="nav-item">
                <hr class="text-white-50">
                <small class="px-3 text-white-50">SCHEDULES</small>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('schedules/capital_investment.php') ?>">
                    <i class="bi bi-bank"></i> Capital Investment
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('schedules/import.php') ?>">
                    <i class="bi bi-download"></i> Import Schedule
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('schedules/export.php') ?>">
                    <i class="bi bi-upload"></i> Export Schedule
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('schedules/local_sales.php') ?>">
                    <i class="bi bi-shop"></i> Local Sales
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('schedules/employment.php') ?>">
                    <i class="bi bi-people"></i> Employment
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('schedules/salary_wage.php') ?>">
                    <i class="bi bi-cash-coin"></i> Salary/Wage
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('schedules/income_tax.php') ?>">
                    <i class="bi bi-receipt"></i> Income Tax
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('schedules/social_security.php') ?>">
                    <i class="bi bi-shield-check"></i> Social Security
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('schedules/environmental.php') ?>">
                    <i class="bi bi-tree"></i> Environmental Report
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('schedules/factories_inspectorate.php') ?>">
                    <i class="bi bi-building"></i> Factories Inspectorate
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('schedules/training.php') ?>">
                    <i class="bi bi-mortarboard"></i> Employees Training
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('schedules/withholding_tax.php') ?>">
                    <i class="bi bi-percent"></i> Withholding Tax
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('schedules/vehicle_exemptions.php') ?>">
                    <i class="bi bi-car-front"></i> Vehicle Exemptions
                </a>
            </li>
            <?php if (Auth::isAdmin()): ?>
            <li class="nav-item">
                <hr class="text-white-50">
                <small class="px-3 text-white-50">ADMIN</small>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('admin/users.php') ?>">
                    <i class="bi bi-person-gear"></i> Manage Users
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('admin/reports.php') ?>">
                    <i class="bi bi-graph-up"></i> Reports
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('admin/audit_log.php') ?>">
                    <i class="bi bi-journal-text"></i> Audit Log
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= baseUrl('admin/backup.php') ?>">
                    <i class="bi bi-database"></i> Backup
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <button class="btn btn-link d-md-none" type="button" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <div class="ms-auto">
                <span class="me-3"><?= e(Auth::user()['full_name']) ?></span>
                <a href="<?= baseUrl('logout.php') ?>" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="main-content">
        <?php if (isset($successMessage) && $successMessage): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= e($successMessage) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($errorMessage) && $errorMessage): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= e($errorMessage) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?= $content ?? '' ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('show');
        }
    </script>
    <?= $scripts ?? '' ?>
</body>
</html>

