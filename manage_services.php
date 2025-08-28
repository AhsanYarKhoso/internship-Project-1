<?php
session_start();
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';

requireAdminAuth();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_service'])) {
        $title = sanitizeInput($_POST['title']);
        $description = sanitizeInput($_POST['description']);
        
        $stmt = $pdo->prepare("INSERT INTO services (title, description) VALUES (?, ?)");
        if ($stmt->execute([$title, $description])) {
            $_SESSION['success'] = 'Service added successfully!';
        } else {
            $_SESSION['error'] = 'Failed to add service. Please try again.';
        }
    } elseif (isset($_POST['edit_service'])) {
        $id = $_POST['id'];
        $title = sanitizeInput($_POST['title']);
        $description = sanitizeInput($_POST['description']);
        
        $stmt = $pdo->prepare("UPDATE services SET title = ?, description = ? WHERE id = ?");
        if ($stmt->execute([$title, $description, $id])) {
            $_SESSION['success'] = 'Service updated successfully!';
        } else {
            $_SESSION['error'] = 'Failed to update service. Please try again.';
        }
    } elseif (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        
        $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
        if ($stmt->execute([$id])) {
            $_SESSION['success'] = 'Service deleted successfully!';
        } else {
            $_SESSION['error'] = 'Failed to delete service. Please try again.';
        }
        
        header('Location: manage_services.php');
        exit;
    }
}

// Fetch all services
$services = $pdo->query("SELECT * FROM services ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services - CoreTech Innovations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <?php include 'includes/admin-header.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include 'includes/admin-sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Manage Services</h1>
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
                
                <div class="row">
                    <div class="col-md-5">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-title">Add New Service</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Service Title</label>
                                        <input type="text" class="form-control" id="title" name="title" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                                    </div>
                                    <button type="submit" name="add_service" class="btn btn-primary">Add Service</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-7">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Existing Services</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($services)): ?>
                                <p class="text-muted">No services found.</p>
                                <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Title</th>
                                                <th>Description</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($services as $service): ?>
                                            <tr>
                                                <td><?php echo $service['id']; ?></td>
                                                <td><?php echo $service['title']; ?></td>
                                                <td><?php echo substr($service['description'], 0, 50) . '...'; ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editServiceModal<?php echo $service['id']; ?>">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <a href="manage_services.php?delete=<?php echo $service['id']; ?>" class="btn btn-sm btn-outline-danger delete-btn">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                            
                                            <!-- Edit Service Modal -->
                                            <div class="modal fade" id="editServiceModal<?php echo $service['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Service</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form method="POST">
                                                            <div class="modal-body">
                                                                <input type="hidden" name="id" value="<?php echo $service['id']; ?>">
                                                                <div class="mb-3">
                                                                    <label for="editTitle<?php echo $service['id']; ?>" class="form-label">Service Title</label>
                                                                    <input type="text" class="form-control" id="editTitle<?php echo $service['id']; ?>" name="title" value="<?php echo $service['title']; ?>" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="editDescription<?php echo $service['id']; ?>" class="form-label">Description</label>
                                                                    <textarea class="form-control" id="editDescription<?php echo $service['id']; ?>" name="description" rows="4" required><?php echo $service['description']; ?></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" name="edit_service" class="btn btn-primary">Save Changes</button>
                                                            </div>
                                                        </form>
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
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin.js"></script>
</body>
</html>