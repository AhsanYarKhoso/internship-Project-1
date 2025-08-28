<?php
session_start();
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';

requireAdminAuth();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_portfolio'])) {
        $projectName = sanitizeInput($_POST['project_name']);
        $description = sanitizeInput($_POST['description']);
        $category = sanitizeInput($_POST['category']);
        
        // Handle image upload
        $imageName = 'default.jpg';
        if (!empty($_FILES['image']['name'])) {
            $uploadResult = uploadFile($_FILES['image'], '../assets/uploads/portfolio/');
            if ($uploadResult['success']) {
                $imageName = $uploadResult['file_name'];
            } else {
                $_SESSION['error'] = $uploadResult['message'];
                header('Location: manage_portfolio.php');
                exit;
            }
        }
        
        $stmt = $pdo->prepare("INSERT INTO portfolio (project_name, description, image, category) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$projectName, $description, $imageName, $category])) {
            $_SESSION['success'] = 'Portfolio item added successfully!';
        } else {
            $_SESSION['error'] = 'Failed to add portfolio item. Please try again.';
        }
    } elseif (isset($_POST['edit_portfolio'])) {
        $id = $_POST['id'];
        $projectName = sanitizeInput($_POST['project_name']);
        $description = sanitizeInput($_POST['description']);
        $category = sanitizeInput($_POST['category']);
        
        // Handle image upload if a new image is provided
        $imageName = $_POST['current_image'];
        if (!empty($_FILES['image']['name'])) {
            $uploadResult = uploadFile($_FILES['image'], '../assets/uploads/portfolio/');
            if ($uploadResult['success']) {
                // Delete old image if it's not the default
                if ($imageName !== 'default.jpg') {
                    deleteFile('../assets/uploads/portfolio/' . $imageName);
                }
                $imageName = $uploadResult['file_name'];
            } else {
                $_SESSION['error'] = $uploadResult['message'];
                header('Location: manage_portfolio.php');
                exit;
            }
        }
        
        $stmt = $pdo->prepare("UPDATE portfolio SET project_name = ?, description = ?, image = ?, category = ? WHERE id = ?");
        if ($stmt->execute([$projectName, $description, $imageName, $category, $id])) {
            $_SESSION['success'] = 'Portfolio item updated successfully!';
        } else {
            $_SESSION['error'] = 'Failed to update portfolio item. Please try again.';
        }
    } elseif (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        
        // Get portfolio item data to delete image
        $stmt = $pdo->prepare("SELECT image FROM portfolio WHERE id = ?");
        $stmt->execute([$id]);
        $portfolioItem = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($portfolioItem && $portfolioItem['image'] !== 'default.jpg') {
            deleteFile('../assets/uploads/portfolio/' . $portfolioItem['image']);
        }
        
        $deleteStmt = $pdo->prepare("DELETE FROM portfolio WHERE id = ?");
        if ($deleteStmt->execute([$id])) {
            $_SESSION['success'] = 'Portfolio item deleted successfully!';
        } else {
            $_SESSION['error'] = 'Failed to delete portfolio item. Please try again.';
        }
        
        header('Location: manage_portfolio.php');
        exit;
    }
}

// Fetch all portfolio items
$portfolioItems = $pdo->query("SELECT * FROM portfolio ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Portfolio - CoreTech Innovations</title>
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
                    <h1 class="h2">Manage Portfolio</h1>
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
                                <h5 class="card-title">Add New Portfolio Item</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label for="project_name" class="form-label">Project Name</label>
                                        <input type="text" class="form-control" id="project_name" name="project_name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="category" class="form-label">Category</label>
                                        <input type="text" class="form-control" id="category" name="category" required>
                                        <small class="text-muted">e.g., Web Design, Development, Marketing</small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="image" class="form-label">Project Image</label>
                                        <input type="file" class="form-control" id="image" name="image" accept="image/*" data-preview="imagePreview">
                                        <small class="text-muted">Recommended size: 800x600 pixels</small>
                                        <img id="imagePreview" class="image-preview mt-2" src="" style="display: none;">
                                    </div>
                                    <button type="submit" name="add_portfolio" class="btn btn-primary">Add Portfolio Item</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-7">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Existing Portfolio Items</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($portfolioItems)): ?>
                                <p class="text-muted">No portfolio items found.</p>
                                <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Image</th>
                                                <th>Project Name</th>
                                                <th>Category</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($portfolioItems as $item): ?>
                                            <tr>
                                                <td>
                                                    <img src="../assets/uploads/portfolio/<?php echo $item['image']; ?>" alt="<?php echo $item['project_name']; ?>" width="80" height="60" style="object-fit: cover;">
                                                </td>
                                                <td><?php echo $item['project_name']; ?></td>
                                                <td><?php echo $item['category']; ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editPortfolioModal<?php echo $item['id']; ?>">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <a href="manage_portfolio.php?delete=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger delete-btn">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                            
                                            <!-- Edit Portfolio Modal -->
                                            <div class="modal fade" id="editPortfolioModal<?php echo $item['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Portfolio Item</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form method="POST" enctype="multipart/form-data">
                                                            <div class="modal-body">
                                                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                                                <input type="hidden" name="current_image" value="<?php echo $item['image']; ?>">
                                                                <div class="mb-3">
                                                                    <label for="editProjectName<?php echo $item['id']; ?>" class="form-label">Project Name</label>
                                                                    <input type="text" class="form-control" id="editProjectName<?php echo $item['id']; ?>" name="project_name" value="<?php echo $item['project_name']; ?>" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="editDescription<?php echo $item['id']; ?>" class="form-label">Description</label>
                                                                    <textarea class="form-control" id="editDescription<?php echo $item['id']; ?>" name="description" rows="4" required><?php echo $item['description']; ?></textarea>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="editCategory<?php echo $item['id']; ?>" class="form-label">Category</label>
                                                                    <input type="text" class="form-control" id="editCategory<?php echo $item['id']; ?>" name="category" value="<?php echo $item['category']; ?>" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="editImage<?php echo $item['id']; ?>" class="form-label">Project Image</label>
                                                                    <input type="file" class="form-control" id="editImage<?php echo $item['id']; ?>" name="image" accept="image/*" data-preview="editImagePreview<?php echo $item['id']; ?>">
                                                                    <small class="text-muted">Leave empty to keep current image</small>
                                                                    <img id="editImagePreview<?php echo $item['id']; ?>" class="image-preview mt-2" src="../assets/uploads/portfolio/<?php echo $item['image']; ?>" style="max-height: 150px;">
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" name="edit_portfolio" class="btn btn-primary">Save Changes</button>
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