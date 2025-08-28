<?php
session_start();
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';

requireAdminAuth();

// Fetch current home content
$homeQuery = $pdo->query("SELECT * FROM home_content ORDER BY id DESC LIMIT 1");
$homeContent = $homeQuery->fetch(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tagline = sanitizeInput($_POST['tagline']);
    
    if ($homeContent) {
        // Update existing home content
        $stmt = $pdo->prepare("UPDATE home_content SET tagline = ? WHERE id = ?");
        if ($stmt->execute([$tagline, $homeContent['id']])) {
            $_SESSION['success'] = 'Home content updated successfully!';
        } else {
            $_SESSION['error'] = 'Failed to update home content. Please try again.';
        }
    } else {
        // Insert new home content
        $stmt = $pdo->prepare("INSERT INTO home_content (tagline) VALUES (?)");
        if ($stmt->execute([$tagline])) {
            $_SESSION['success'] = 'Home content added successfully!';
        } else {
            $_SESSION['error'] = 'Failed to add home content. Please try again.';
        }
    }
    
    // Refresh the home content
    $homeQuery = $pdo->query("SELECT * FROM home_content ORDER BY id DESC LIMIT 1");
    $homeContent = $homeQuery->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Home Content - CoreTech Innovations</title>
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
                    <h1 class="h2">Manage Home Content</h1>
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
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Edit Home Page Content</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <div class="mb-3">
                                        <label for="tagline" class="form-label">Hero Tagline</label>
                                        <input type="text" class="form-control" id="tagline" name="tagline" value="<?php echo $homeContent ? $homeContent['tagline'] : 'Transforming Vision into Reality'; ?>" required>
                                        <small class="text-muted">This appears below the main heading on the home page</small>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Preview</h5>
                            </div>
                            <div class="card-body">
                                <div class="bg-light p-3 rounded">
                                    <h2>Transforming Vision into Reality</h2>
                                    <p class="lead"><?php echo $homeContent ? $homeContent['tagline'] : 'Innovative solutions for your business challenges'; ?></p>
                                </div>
                                <p class="mt-3 text-muted">This is how your tagline will appear on the home page.</p>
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