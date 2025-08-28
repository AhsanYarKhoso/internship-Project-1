<?php
// Get counts for sidebar
$servicesCount = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$teamCount = $pdo->query("SELECT COUNT(*) FROM team")->fetchColumn();
$portfolioCount = $pdo->query("SELECT COUNT(*) FROM portfolio")->fetchColumn();
$messagesCount = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
$unreadCount = $pdo->query("SELECT COUNT(*) FROM messages WHERE is_read = 0")->fetchColumn();
?>
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 bg-dark text-white sidebar">
                <div class="sidebar-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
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
                            <a class="nav-link active" href="messages.php">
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