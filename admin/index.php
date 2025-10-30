<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

requireAdmin();
$db = new Database();
$pageTitle = "Admin Dashboard";
include '../includes/header.php';

// Get statistics
$totalUsers = $db->fetchOne("SELECT COUNT(*) as count FROM users")['count'];
$totalMentors = $db->fetchOne("SELECT COUNT(*) as count FROM mentors")['count'];
$totalStartups = $db->fetchOne("SELECT COUNT(*) as count FROM startup_profiles")['count'];
$totalResources = $db->fetchOne("SELECT COUNT(*) as count FROM resources")['count'];
$totalTopics = $db->fetchOne("SELECT COUNT(*) as count FROM forum_topics")['count'];
$totalBookings = $db->fetchOne("SELECT COUNT(*) as count FROM service_bookings")['count'];

// Get recent activity
$recentUsers = $db->fetchAll(
    "SELECT * FROM users ORDER BY created_at DESC LIMIT 5"
);

$recentStartups = $db->fetchAll(
    "SELECT sp.*, u.first_name, u.last_name 
     FROM startup_profiles sp 
     JOIN users u ON sp.user_id = u.id 
     ORDER BY sp.created_at DESC LIMIT 5"
);

$recentTopics = $db->fetchAll(
    "SELECT ft.*, u.username, fc.name as category_name 
     FROM forum_topics ft 
     JOIN users u ON ft.user_id = u.id 
     JOIN forum_categories fc ON ft.category_id = fc.id 
     ORDER BY ft.created_at DESC LIMIT 5"
);
?>

<div class="container my-4">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Admin Dashboard</h1>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-users fa-2x mb-2"></i>
                    <h4><?php echo $totalUsers; ?></h4>
                    <p class="mb-0">Total Users</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-user-tie fa-2x mb-2"></i>
                    <h4><?php echo $totalMentors; ?></h4>
                    <p class="mb-0">Mentors</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <i class="fas fa-rocket fa-2x mb-2"></i>
                    <h4><?php echo $totalStartups; ?></h4>
                    <p class="mb-0">Startups</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <i class="fas fa-book fa-2x mb-2"></i>
                    <h4><?php echo $totalResources; ?></h4>
                    <p class="mb-0">Resources</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-secondary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-comments fa-2x mb-2"></i>
                    <h4><?php echo $totalTopics; ?></h4>
                    <p class="mb-0">Topics</p>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-dark text-white">
                <div class="card-body text-center">
                    <i class="fas fa-calendar fa-2x mb-2"></i>
                    <h4><?php echo $totalBookings; ?></h4>
                    <p class="mb-0">Bookings</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="users.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-users me-2"></i>Manage Users
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="startups.php" class="btn btn-outline-success w-100">
                                <i class="fas fa-rocket me-2"></i>Manage Startups
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="resources.php" class="btn btn-outline-info w-100">
                                <i class="fas fa-book me-2"></i>Manage Resources
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="forum.php" class="btn btn-outline-warning w-100">
                                <i class="fas fa-comments me-2"></i>Manage Forum
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Users</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($recentUsers as $user): ?>
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <h6 class="mb-1"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h6>
                            <small class="text-muted">@<?php echo htmlspecialchars($user['username']); ?></small>
                        </div>
                        <small class="text-muted"><?php echo formatDate($user['created_at']); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Startups</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($recentStartups as $startup): ?>
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <h6 class="mb-1"><?php echo htmlspecialchars($startup['company_name']); ?></h6>
                            <small class="text-muted">by <?php echo htmlspecialchars($startup['first_name'] . ' ' . $startup['last_name']); ?></small>
                        </div>
                        <small class="text-muted"><?php echo formatDate($startup['created_at']); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Forum Topics</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($recentTopics as $topic): ?>
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <h6 class="mb-1"><?php echo htmlspecialchars($topic['title']); ?></h6>
                            <small class="text-muted">by <?php echo htmlspecialchars($topic['username']); ?></small>
                        </div>
                        <small class="text-muted"><?php echo formatDate($topic['created_at']); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

