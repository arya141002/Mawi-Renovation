<?php
session_start();
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: login.php');
    exit;
}

// Get database connection
$conn = getDBConnection();

// Get statistics
$stats = [
    'services' => $conn->query("SELECT COUNT(*) as count FROM services")->fetch_assoc()['count'],
    'projects' => $conn->query("SELECT COUNT(*) as count FROM projects")->fetch_assoc()['count'],
    'testimonials' => $conn->query("SELECT COUNT(*) as count FROM testimonials")->fetch_assoc()['count'],
    'active_services' => $conn->query("SELECT COUNT(*) as count FROM services WHERE is_active = 1")->fetch_assoc()['count']
];

// Close connection
closeDBConnection($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MawiRenovation</title>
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
                    <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="services.php"><i class="fas fa-hammer"></i> Services</a></li>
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
                <h1>Dashboard</h1>
                <div class="user-info">
                    <span>Welcome, Admin</span>
                    <a href="../index.php" target="_blank" class="btn btn-outline">
                        <i class="fas fa-external-link-alt"></i> View Website
                    </a>
                </div>
            </header>

            <div class="dashboard-content">
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon bg-primary">
                            <i class="fas fa-hammer"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $stats['services']; ?></h3>
                            <p>Total Services</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon bg-success">
                            <i class="fas fa-project-diagram"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $stats['projects']; ?></h3>
                            <p>Projects</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon bg-warning">
                            <i class="fas fa-comments"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $stats['testimonials']; ?></h3>
                            <p>Testimonials</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon bg-info">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $stats['active_services']; ?></h3>
                            <p>Active Services</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="recent-activity">
                    <h2><i class="fas fa-clock"></i> Recent Activity</h2>
                    <div class="activity-list">
                        <div class="activity-item">
                            <i class="fas fa-plus-circle text-success"></i>
                            <div class="activity-content">
                                <p>New service added: Office Renovation</p>
                                <span class="activity-time">2 hours ago</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <i class="fas fa-edit text-warning"></i>
                            <div class="activity-content">
                                <p>Project updated: Modern Kitchen Renovation</p>
                                <span class="activity-time">1 day ago</span>
                            </div>
                        </div>
                        <div class="activity-item">
                            <i class="fas fa-star text-info"></i>
                            <div class="activity-content">
                                <p>New testimonial received</p>
                                <span class="activity-time">2 days ago</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="quick-actions">
                    <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
                    <div class="actions-grid">
                        <a href="services.php" class="action-card">
                            <i class="fas fa-plus"></i>
                            <span>Add New Service</span>
                        </a>
                        <a href="projects.php" class="action-card">
                            <i class="fas fa-plus"></i>
                            <span>Add New Project</span>
                        </a>
                        <a href="testimonials.php" class="action-card">
                            <i class="fas fa-plus"></i>
                            <span>Add Testimonial</span>
                        </a>
                        <a href="settings.php" class="action-card">
                            <i class="fas fa-cog"></i>
                            <span>Update Settings</span>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/admin.js"></script>
</body>
</html>