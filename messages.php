<?php
session_start();
require_once '../config/database.php';

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

// Handle message deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['success'] = 'Message deleted successfully!';
    } else {
        $_SESSION['error'] = 'Failed to delete message. Please try again.';
    }
    
    header('Location: messages.php');
    exit;
}

// Handle marking message as read
if (isset($_GET['mark_read'])) {
    $id = $_GET['mark_read'];
    
    $stmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ?");
    $stmt->execute([$id]);
    
    header('Location: messages.php');
    exit;
}

// Fetch all messages
$messages = $pdo->query("SELECT * FROM messages ORDER BY date DESC")->fetchAll(PDO::FETCH_ASSOC);

// Include the header
include 'includes/admin-header.php';
?>

            <!-- Include the sidebar -->
            <?php include 'includes/admin-sidebar.php'; ?>

            <!-- Main content -->
            <div class="col-md-9 col-lg-10 main-content" style="margin-top: 30px;">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Messages</h1>
                </div>
                
                <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-body">
                        <?php if (empty($messages)): ?>
                        <p class="text-muted">No messages found.</p>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Message</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($messages as $message): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($message['name']); ?></td>
                                        <td><a href="mailto:<?php echo htmlspecialchars($message['email']); ?>"><?php echo htmlspecialchars($message['email']); ?></a></td>
                                        <td><?php echo substr(htmlspecialchars($message['message']), 0, 50) . '...'; ?></td>
                                        <td><?php echo $message['date']; ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewMessageModal<?php echo $message['id']; ?>">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <a href="messages.php?delete=<?php echo $message['id']; ?>" class="btn btn-sm btn-outline-danger delete-btn">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                    
                                    <!-- View Message Modal -->
                                    <div class="modal fade" id="viewMessageModal<?php echo $message['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Message from <?php echo htmlspecialchars($message['name']); ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <strong>Name:</strong> <?php echo htmlspecialchars($message['name']); ?>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>"><?php echo htmlspecialchars($message['email']); ?></a>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong>Date:</strong> <?php echo $message['date']; ?>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong>Message:</strong>
                                                        <p class="mt-2"><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <a href="mailto:<?php echo htmlspecialchars($message['email']); ?>" class="btn btn-primary">
                                                        <i class="fas fa-reply"></i> Reply
                                                    </a>
                                                    <?php if (!$message['is_read']): ?>
                                                    <a href="messages.php?mark_read=<?php echo $message['id']; ?>" class="btn btn-success">
                                                        <i class="fas fa-check"></i> Mark as Read
                                                    </a>
                                                    <?php endif; ?>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Confirm delete actions
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-btn');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to delete this message? This action cannot be undone.')) {
                        e.preventDefault();
                    }
                });
            });
            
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