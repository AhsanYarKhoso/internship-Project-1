<?php
session_start();
require_once '../includes/auth.php';
require_once '../includes/functions.php';
require_once '../config/database.php';

requireAdminAuth();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_team_member'])) {
        $name = sanitizeInput($_POST['name']);
        $role = sanitizeInput($_POST['role']);
        $bio = sanitizeInput($_POST['bio']);
        
        // Handle image upload
        $imageName = 'default.png';
        if (!empty($_FILES['image']['name'])) {
            $uploadResult = uploadFile($_FILES['image'], '../assets/uploads/team/');
            if ($uploadResult['success']) {
                $imageName = $uploadResult['file_name'];
            } else {
                $_SESSION['error'] = $uploadResult['message'];
                header('Location: manage_team.php');
                exit;
            }
        }
        
        $stmt = $pdo->prepare("INSERT INTO team (name, role, bio, image) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $role, $bio, $imageName])) {
            $_SESSION['success'] = 'Team member added successfully!';
        } else {
            $_SESSION['error'] = 'Failed to add team member. Please try again.';
        }
    } elseif (isset($_POST['edit_team_member'])) {
        $id = $_POST['id'];
        $name = sanitizeInput($_POST['name']);
        $role = sanitizeInput($_POST['role']);
        $bio = sanitizeInput($_POST['bio']);
        
        // Handle image upload if a new image is provided
        $imageName = $_POST['current_image'];
        if (!empty($_FILES['image']['name'])) {
            $uploadResult = uploadFile($_FILES['image'], '../assets/uploads/team/');
            if ($uploadResult['success']) {
                // Delete old image if it's not the default
                if ($imageName !== 'default.png') {
                    deleteFile('../assets/uploads/team/' . $imageName);
                }
                $imageName = $uploadResult['file_name'];
            } else {
                $_SESSION['error'] = $uploadResult['message'];
                header('Location: manage_team.php');
                exit;
            }
        }
        
        $stmt = $pdo->prepare("UPDATE team SET name = ?, role = ?, bio = ?, image = ? WHERE id = ?");
        if ($stmt->execute([$name, $role, $bio, $imageName, $id])) {
            $_SESSION['success'] = 'Team member updated successfully!';
        } else {
            $_SESSION['error'] = 'Failed to update team member. Please try again.';
        }
    } elseif (isset($_GET['delete'])) {
        $id = $_GET['delete'];
        
        // Get team member data to delete image
        $stmt = $pdo->prepare("SELECT image FROM team WHERE id = ?");
        $stmt->execute([$id]);
        $teamMember = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($teamMember && $teamMember['image'] !== 'default.png') {
            deleteFile('../assets/uploads/team/' . $teamMember['image']);
        }
        
        $deleteStmt = $pdo->prepare("DELETE FROM team WHERE id = ?");
        if ($deleteStmt->execute([$id])) {
            $_SESSION['success'] = 'Team member deleted successfully!';
        } else {
            $_SESSION['error'] = 'Failed to delete team member. Please try again.';
        }
        
        header('Location: manage_team.php');
        exit;
    }
}

// Fetch all team members
$teamMembers = $pdo->query("SELECT * FROM team ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Team - CoreTech Innovations</title>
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
                    <h1 class="h2">Manage Team</h1>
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
                                <h5 class="card-title">Add New Team Member</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="role" class="form-label">Role</label>
                                        <input type="text" class="form-control" id="role" name="role" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="bio" class="form-label">Bio</label>
                                        <textarea class="form-control" id="bio" name="bio" rows="4" required></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label for="image" class="form-label">Profile Image</label>
                                        <input type="file" class="form-control" id="image" name="image" accept="image/*" data-preview="imagePreview">
                                        <small class="text-muted">Recommended size: 200x200 pixels</small>
                                        <img id="imagePreview" class="image-preview mt-2" src="" style="display: none;">
                                    </div>
                                    <button type="submit" name="add_team_member" class="btn btn-primary">Add Team Member</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-7">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">Existing Team Members</h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($teamMembers)): ?>
                                <p class="text-muted">No team members found.</p>
                                <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Image</th>
                                                <th>Name</th>
                                                <th>Role</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($teamMembers as $member): ?>
                                            <tr>
                                                <td>
                                                    <img src="../assets/uploads/team/<?php echo $member['image']; ?>" alt="<?php echo $member['name']; ?>" width="50" height="50" style="object-fit: cover;">
                                                </td>
                                                <td><?php echo $member['name']; ?></td>
                                                <td><?php echo $member['role']; ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editTeamModal<?php echo $member['id']; ?>">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <a href="manage_team.php?delete=<?php echo $member['id']; ?>" class="btn btn-sm btn-outline-danger delete-btn">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                            
                                            <!-- Edit Team Modal -->
                                            <div class="modal fade" id="editTeamModal<?php echo $member['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Team Member</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form method="POST" enctype="multipart/form-data">
                                                            <div class="modal-body">
                                                                <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                                                                <input type="hidden" name="current_image" value="<?php echo $member['image']; ?>">
                                                                <div class="mb-3">
                                                                    <label for="editName<?php echo $member['id']; ?>" class="form-label">Name</label>
                                                                    <input type="text" class="form-control" id="editName<?php echo $member['id']; ?>" name="name" value="<?php echo $member['name']; ?>" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="editRole<?php echo $member['id']; ?>" class="form-label">Role</label>
                                                                    <input type="text" class="form-control" id="editRole<?php echo $member['id']; ?>" name="role" value="<?php echo $member['role']; ?>" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="editBio<?php echo $member['id']; ?>" class="form-label">Bio</label>
                                                                    <textarea class="form-control" id="editBio<?php echo $member['id']; ?>" name="bio" rows="4" required><?php echo $member['bio']; ?></textarea>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="editImage<?php echo $member['id']; ?>" class="form-label">Profile Image</label>
                                                                    <input type="file" class="form-control" id="editImage<?php echo $member['id']; ?>" name="image" accept="image/*" data-preview="editImagePreview<?php echo $member['id']; ?>">
                                                                    <small class="text-muted">Leave empty to keep current image</small>
                                                                    <img id="editImagePreview<?php echo $member['id']; ?>" class="image-preview mt-2" src="../assets/uploads/team/<?php echo $member['image']; ?>" style="max-height: 100px;">
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" name="edit_team_member" class="btn btn-primary">Save Changes</button>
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