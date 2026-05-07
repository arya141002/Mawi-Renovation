<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}

$conn = getDBConnection();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $stmt = $conn->prepare("INSERT INTO services (title, description, icon, sort_order) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("sssi", 
                    $_POST['title'], 
                    $_POST['description'], 
                    $_POST['icon'], 
                    $_POST['sort_order']
                );
                $stmt->execute();
                $message = "Service added successfully!";
                break;
                
            case 'update':
                $stmt = $conn->prepare("UPDATE services SET title=?, description=?, icon=?, sort_order=?, is_active=? WHERE id=?");
                $stmt->bind_param("sssiii", 
                    $_POST['title'], 
                    $_POST['description'], 
                    $_POST['icon'], 
                    $_POST['sort_order'],
                    $_POST['is_active'],
                    $_POST['id']
                );
                $stmt->execute();
                $message = "Service updated successfully!";
                break;
                
            case 'delete':
                $stmt = $conn->prepare("DELETE FROM services WHERE id=?");
                $stmt->bind_param("i", $_POST['id']);
                $stmt->execute();
                $message = "Service deleted successfully!";
                break;
        }
    }
}

// Fetch all services
$services_result = $conn->query("SELECT * FROM services ORDER BY sort_order ASC");
$services = [];
while($row = $services_result->fetch_assoc()) {
    $services[] = $row;
}

closeDBConnection($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services Management - MawiRenovation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-tools"></i> MawiRenovation</h2>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="services.php" class="active"><i class="fas fa-hammer"></i> Services</a></li>
                    <li><a href="projects.php"><i class="fas fa-project-diagram"></i> Projects</a></li>
                    <li><a href="testimonials.php"><i class="fas fa-comments"></i> Testimonials</a></li>
                    <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="admin-header">
                <h1>Services Management</h1>
                <button class="btn btn-primary" onclick="openModal('addServiceModal')">
                    <i class="fas fa-plus"></i> Add New Service
                </button>
            </header>

            <?php if (isset($message)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            </div>
            <?php endif; ?>

            <div class="content-card">
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Icon</th>
                                <th>Sort Order</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($services as $service): ?>
                            <tr>
                                <td><?php echo $service['id']; ?></td>
                                <td><?php echo htmlspecialchars($service['title']); ?></td>
                                <td><?php echo htmlspecialchars(substr($service['description'], 0, 50)) . '...'; ?></td>
                                <td><i class="fas <?php echo $service['icon']; ?>"></i></td>
                                <td><?php echo $service['sort_order']; ?></td>
                                <td>
                                    <span class="status-badge <?php echo $service['is_active'] ? 'active' : 'inactive'; ?>">
                                        <?php echo $service['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-outline" onclick="editService(<?php echo $service['id']; ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $service['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Add Service Modal -->
    <div id="addServiceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add New Service</h3>
                <span class="close" onclick="closeModal('addServiceModal')">&times;</span>
            </div>
            <form method="POST" class="modal-form">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label>Icon Class (Font Awesome)</label>
                    <input type="text" name="icon" value="fa-hammer" required>
                    <small>Example: fa-home, fa-building, fa-paint-roller</small>
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" value="0" required>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addServiceModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Service</button>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/admin.js"></script>
    <script>
        function editService(id) {
            // This would open an edit modal with pre-filled data
            alert('Edit functionality would be implemented here');
        }
    </script>
</body>
</html>