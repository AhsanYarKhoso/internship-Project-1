<?php
session_start();
require_once '../config/database.php';

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

// Get counts for dashboard
$servicesCount = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$teamCount = $pdo->query("SELECT COUNT(*) FROM team")->fetchColumn();
$portfolioCount = $pdo->query("SELECT COUNT(*) FROM portfolio")->fetchColumn();
$messagesCount = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
$unreadCount = $pdo->query("SELECT COUNT(*) FROM messages WHERE is_read = 0")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CoreTech Innovations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <style>
        /* Additional styles to ensure proper layout */
        body {
            padding-top: 56px;
        }
        .sidebar {
            position: fixed;
            top: 56px;
            left: 0;
            bottom: 0;
            z-index: 100;
            width: 250px;
            padding-top: 1rem;
            overflow-y: auto;
        }
        .main-content {
            margin-left: 250px;
            padding: 20px;
            width: calc(100% - 250px);
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
                top: 0;
            }
            .main-content {
                margin-left: 0;
                width: 100%;
            }
        }
        .stats-card {
            transition: transform 0.3s;
            border-left: 4px solid;
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .bg-primary { border-left-color: #0d6efd !important; }
        .bg-success { border-left-color: #198754 !important; }
        .bg-info { border-left-color: #0dcaf0 !important; }
        .bg-warning { border-left-color: #ffc107 !important; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">
                <img src="../assets/images/logo.png" alt="CoreTech Innovations" height="30">
                CoreTech Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php" target="_blank">
                            <i class="fas fa-external-link-alt me-1"></i> View Site
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i> <?php echo $_SESSION['admin_username']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 bg-dark text-white sidebar">
                <div class="sidebar-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>
                                Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_home.php">
                                <i class="fas fa-home me-2"></i>
                                Home Content
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_services.php">
                                <i class="fas fa-laptop-code me-2"></i>
                                Services
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_team.php">
                                <i class="fas fa-users me-2"></i>
                                Team
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_portfolio.php">
                                <i class="fas fa-briefcase me-2"></i>
                                Portfolio
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="messages.php">
                                <i class="fas fa-envelope me-2"></i>
                                Messages
                                <?php if ($unreadCount > 0): ?>
                                <span class="badge bg-primary rounded-pill ms-2"><?php echo $unreadCount; ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Dashboard</h1>
                </div>
                
                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <div class="card bg-primary text-white stats-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h5 class="card-title">Services</h5>
                                        <h2 class="card-text"><?php echo $servicesCount; ?></h2>
                                    </div>
                                    <div>
                                        <i class="fas fa-laptop-code fa-3x opacity-50"></i>
                                    </div>
                                </div>
                                <a href="manage_services.php" class="text-white stretched-link">Manage Services</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-success text-white stats-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h5 class="card-title">Team Members</h5>
                                        <h2 class="card-text"><?php echo $teamCount; ?></h2>
                                    </div>
                                    <div>
                                        <i class="fas fa-users fa-3x opacity-50"></i>
                                    </div>
                                </div>
                                <a href="manage_team.php" class="text-white stretched-link">Manage Team</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-info text-white stats-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h5 class="card-title">Portfolio Items</h5>
                                        <h2 class="card-text"><?php echo $portfolioCount; ?></h2>
                                    </div>
                                    <div>
                                        <i class="fas fa-briefcase fa-3x opacity-50"></i>
                                    </div>
                                </div>
                                <a href="manage_portfolio.php" class="text-white stretched-link">Manage Portfolio</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-warning text-dark stats-card">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <h5 class="card-title">Messages</h5>
                                        <h2 class="card-text"><?php echo $messagesCount; ?></h2>
                                    </div>
                                    <div>
                                        <i class="fas fa-envelope fa-3x opacity-50"></i>
                                    </div>
                                </div>
                                <a href="messages.php" class="text-dark stretched-link">View Messages</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Messages -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Recent Messages</h5>
                            </div>
                            <div class="card-body">
                                <?php
                                $recentMessages = $pdo->query("SELECT * FROM messages ORDER BY date DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
                                
                                if (empty($recentMessages)) {
                                    echo '<p>No messages yet.</p>';
                                } else {
                                    foreach ($recentMessages as $message) {
                                        echo '<div class="border-bottom pb-3 mb-3">';
                                        echo '<h6>' . htmlspecialchars($message['name']) . ' <small class="text-muted">(' . htmlspecialchars($message['email']) . ')</small></h6>';
                                        echo '<p>' . substr(htmlspecialchars($message['message']), 0, 100) . '...</p>';
                                        echo '<small class="text-muted">' . $message['date'] . '</small>';
                                        echo '</div>';
                                    }
                                }
                                ?>
                                <a href="messages.php" class="btn btn-primary">View All Messages</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple JavaScript to handle responsive behavior
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle sidebar on small screens
            const navbarToggler = document.querySelector('.navbar-toggler');
            const sidebar = document.querySelector('.sidebar');
            
            if (navbarToggler && sidebar) {
                navbarToggler.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
            }
            
            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
    </script>
</body>
</html>