<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();
$db = new Database();
$currentUser = getCurrentUser();
$pageTitle = "Dashboard";

include 'includes/header.php';

// Get user's startup profile
$startupProfile = $db->fetchOne(
    "SELECT * FROM startup_profiles WHERE user_id = ?",
    [$currentUser['id']]
);

// Get upcoming mentorship sessions
$upcomingSessions = $db->fetchAll(
    "SELECT ms.*, m.expertise, u.first_name, u.last_name 
     FROM mentorship_sessions ms 
     JOIN mentors m ON ms.mentor_id = m.id 
     JOIN users u ON m.user_id = u.id 
     WHERE ms.mentee_id = ? AND ms.status = 'scheduled' 
     ORDER BY ms.session_date ASC 
     LIMIT 5",
    [$currentUser['id']]
);

// Get recent forum activity
$recentActivity = $db->fetchAll(
    "SELECT ft.*, fc.name as category_name 
     FROM forum_topics ft 
     JOIN forum_categories fc ON ft.category_id = fc.id 
     WHERE ft.user_id = ? 
     ORDER BY ft.created_at DESC 
     LIMIT 5",
    [$currentUser['id']]
);

// Get user's service bookings
$serviceBookings = $db->fetchAll(
    "SELECT sb.*, cs.service_name, cs.category 
     FROM service_bookings sb 
     JOIN consulting_services cs ON sb.service_id = cs.id 
     WHERE sb.client_id = ? 
     ORDER BY sb.booking_date DESC 
     LIMIT 5",
    [$currentUser['id']]
);
?>

<div class="container my-4">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Welcome back, <?php echo htmlspecialchars($currentUser['first_name']); ?>!</h1>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <i class="fas fa-calendar fa-2x mb-2"></i>
                    <h4><?php echo count($upcomingSessions); ?></h4>
                    <p class="mb-0">Upcoming Sessions</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <i class="fas fa-comments fa-2x mb-2"></i>
                    <h4><?php echo count($recentActivity); ?></h4>
                    <p class="mb-0">Forum Posts</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <i class="fas fa-briefcase fa-2x mb-2"></i>
                    <h4><?php echo count($serviceBookings); ?></h4>
                    <p class="mb-0">Service Bookings</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <i class="fas fa-building fa-2x mb-2"></i>
                    <h4><?php echo $startupProfile ? '1' : '0'; ?></h4>
                    <p class="mb-0">Startup Profile</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Quick Actions -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?php if (!$startupProfile): ?>
                            <a href="my-startup.php?action=create" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Create Startup Profile
                            </a>
                        <?php else: ?>
                            <a href="my-startup.php" class="btn btn-outline-primary">
                                <i class="fas fa-edit me-2"></i>Update Startup Profile
                            </a>
                        <?php endif; ?>
                        
                        <a href="mentors.php" class="btn btn-outline-success">
                            <i class="fas fa-user-tie me-2"></i>Find Mentors
                        </a>
                        
                        <a href="resources.php" class="btn btn-outline-info">
                            <i class="fas fa-book me-2"></i>Browse Resources
                        </a>
                        
                        <a href="forum.php" class="btn btn-outline-warning">
                            <i class="fas fa-comments me-2"></i>Join Discussion
                        </a>
                        
                        <a href="services.php" class="btn btn-outline-secondary">
                            <i class="fas fa-cogs me-2"></i>Book Services
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Upcoming Sessions -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Upcoming Mentorship Sessions</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($upcomingSessions)): ?>
                        <?php foreach ($upcomingSessions as $session): ?>
                        <div class="border-bottom py-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1"><?php echo htmlspecialchars($session['expertise']); ?> Session</h6>
                                    <p class="mb-1">with <?php echo htmlspecialchars($session['first_name'] . ' ' . $session['last_name']); ?></p>
                                    <small class="text-muted">
                                        <?php echo formatDateTime($session['session_date']); ?> 
                                        (<?php echo $session['duration_minutes']; ?> minutes)
                                    </small>
                                </div>
                                <span class="badge bg-success">Scheduled</span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No upcoming sessions. <a href="mentors.php">Find a mentor</a> to get started!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Your Recent Forum Posts</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($recentActivity)): ?>
                        <?php foreach ($recentActivity as $topic): ?>
                        <div class="border-bottom py-2">
                            <h6 class="mb-1">
                                <a href="forum/topic.php?id=<?php echo $topic['id']; ?>" class="text-decoration-none">
                                    <?php echo htmlspecialchars($topic['title']); ?>
                                </a>
                            </h6>
                            <small class="text-muted">
                                in <?php echo htmlspecialchars($topic['category_name']); ?> • 
                                <?php echo formatDate($topic['created_at']); ?>
                            </small>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No recent forum activity. <a href="forum.php">Start a discussion</a>!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Recent Service Bookings</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($serviceBookings)): ?>
                        <?php foreach ($serviceBookings as $booking): ?>
                        <div class="border-bottom py-2">
                            <h6 class="mb-1"><?php echo htmlspecialchars($booking['service_name']); ?></h6>
                            <small class="text-muted">
                                <?php echo ucfirst($booking['category']); ?> • 
                                <?php echo formatDateTime($booking['booking_date']); ?>
                            </small>
                            <div class="mt-1">
                                <span class="badge bg-<?php echo $booking['status'] == 'confirmed' ? 'success' : ($booking['status'] == 'pending' ? 'warning' : 'secondary'); ?>">
                                    <?php echo ucfirst($booking['status']); ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No service bookings yet. <a href="services.php">Explore services</a>!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

