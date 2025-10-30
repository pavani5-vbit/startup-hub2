<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$db = new Database();
$pageTitle = "Home";
include 'includes/header.php';

// Get featured startups
$featuredStartups = $db->fetchAll(
    "SELECT sp.*, u.first_name, u.last_name, u.username 
     FROM startup_profiles sp 
     JOIN users u ON sp.user_id = u.id 
     WHERE sp.is_featured = 1 
     ORDER BY sp.created_at DESC 
     LIMIT 3"
);

// Get recent forum topics
$recentTopics = $db->fetchAll(
    "SELECT ft.*, u.username, fc.name as category_name 
     FROM forum_topics ft 
     JOIN users u ON ft.user_id = u.id 
     JOIN forum_categories fc ON ft.category_id = fc.id 
     ORDER BY ft.created_at DESC 
     LIMIT 5"
);

// Get upcoming events
$upcomingEvents = $db->fetchAll(
    "SELECT * FROM events 
     WHERE event_date > NOW() 
     ORDER BY event_date ASC 
     LIMIT 3"
);
?>

<div class="hero-section bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold">Launch Your Startup Journey</h1>
                <p class="lead">Connect with mentors, access resources, and build your startup with our comprehensive platform designed for entrepreneurs.</p>
                <div class="d-flex gap-3">
                    <?php if (!isLoggedIn()): ?>
                        <a href="auth/register.php" class="btn btn-light btn-lg">Get Started</a>
                        <a href="auth/login.php" class="btn btn-outline-light btn-lg">Login</a>
                    <?php else: ?>
                        <a href="dashboard.php" class="btn btn-light btn-lg">Go to Dashboard</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <i class="fas fa-rocket fa-10x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <!-- Features Section -->
    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2>Why Choose Startup Hub?</h2>
            <p class="text-muted">Everything you need to build and grow your startup</p>
        </div>
    </div>
    
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Expert Mentorship</h5>
                    <p class="card-text">Connect with experienced mentors who can guide you through your startup journey.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-book fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Rich Resources</h5>
                    <p class="card-text">Access templates, guides, and tools to help you build your startup faster.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-comments fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Community Support</h5>
                    <p class="card-text">Join a vibrant community of entrepreneurs sharing knowledge and experiences.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Featured Startups -->
    <?php if (!empty($featuredStartups)): ?>
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Featured Startups</h3>
        </div>
    </div>
    
    <div class="row g-4">
        <?php foreach ($featuredStartups as $startup): ?>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($startup['company_name']); ?></h5>
                    <p class="card-text"><?php echo htmlspecialchars($startup['tagline']); ?></p>
                    <p class="text-muted small">by <?php echo htmlspecialchars($startup['first_name'] . ' ' . $startup['last_name']); ?></p>
                    <span class="badge bg-primary"><?php echo getStartupStage($startup['stage']); ?></span>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <!-- Recent Community Activity -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Recent Community Activity</h3>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Latest Forum Discussions</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($recentTopics)): ?>
                        <?php foreach ($recentTopics as $topic): ?>
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <h6 class="mb-1">
                                    <a href="forum/topic.php?id=<?php echo $topic['id']; ?>" class="text-decoration-none">
                                        <?php echo htmlspecialchars($topic['title']); ?>
                                    </a>
                                </h6>
                                <small class="text-muted">
                                    by <?php echo htmlspecialchars($topic['username']); ?> in <?php echo htmlspecialchars($topic['category_name']); ?>
                                </small>
                            </div>
                            <small class="text-muted"><?php echo formatDate($topic['created_at']); ?></small>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No recent discussions yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Upcoming Events</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($upcomingEvents)): ?>
                        <?php foreach ($upcomingEvents as $event): ?>
                        <div class="border-bottom py-2">
                            <h6 class="mb-1"><?php echo htmlspecialchars($event['title']); ?></h6>
                            <small class="text-muted">
                                <?php echo formatDateTime($event['event_date']); ?><br>
                                <?php echo htmlspecialchars($event['location']); ?>
                            </small>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No upcoming events.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

