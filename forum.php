<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$db = new Database();
$pageTitle = "Community Forum";
include 'includes/header.php';

// Get categories with topic counts
$categories = $db->fetchAll(
    "SELECT fc.*, COUNT(ft.id) as topic_count 
     FROM forum_categories fc 
     LEFT JOIN forum_topics ft ON fc.id = ft.category_id 
     GROUP BY fc.id 
     ORDER BY fc.name"
);

// Get recent topics
$recentTopics = $db->fetchAll(
    "SELECT ft.*, u.username, u.first_name, u.last_name, fc.name as category_name,
            COUNT(fr.id) as reply_count
     FROM forum_topics ft 
     JOIN users u ON ft.user_id = u.id 
     JOIN forum_categories fc ON ft.category_id = fc.id 
     LEFT JOIN forum_replies fr ON ft.id = fr.topic_id 
     GROUP BY ft.id 
     ORDER BY ft.updated_at DESC 
     LIMIT 10"
);
?>

<div class="container my-4">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Community Forum</h1>
            <p class="text-muted">Connect with fellow entrepreneurs, ask questions, and share your experiences.</p>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <?php if (isLoggedIn()): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Start a Discussion</h5>
                            <p class="text-muted mb-0">Share your thoughts or ask questions to the community.</p>
                        </div>
                        <a href="forum/create-topic.php" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>New Topic
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Forum Categories -->
    <div class="row mb-5">
        <div class="col-12">
            <h3 class="mb-4">Forum Categories</h3>
        </div>
    </div>
    
    <div class="row">
        <?php foreach ($categories as $category): ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-folder me-2 text-primary"></i>
                        <?php echo htmlspecialchars($category['name']); ?>
                    </h5>
                    <p class="card-text"><?php echo htmlspecialchars($category['description']); ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-comments me-1"></i>
                            <?php echo $category['topic_count']; ?> topics
                        </small>
                        <a href="forum/category.php?id=<?php echo $category['id']; ?>" class="btn btn-outline-primary btn-sm">
                            Browse
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Recent Topics -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Recent Discussions</h3>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <?php if (!empty($recentTopics)): ?>
                        <?php foreach ($recentTopics as $topic): ?>
                        <div class="border-bottom py-3">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6 class="mb-1">
                                        <a href="forum/topic.php?id=<?php echo $topic['id']; ?>" class="text-decoration-none">
                                            <?php echo htmlspecialchars($topic['title']); ?>
                                        </a>
                                        <?php if ($topic['is_pinned']): ?>
                                            <span class="badge bg-warning">Pinned</span>
                                        <?php endif; ?>
                                        <?php if ($topic['is_locked']): ?>
                                            <span class="badge bg-secondary">Locked</span>
                                        <?php endif; ?>
                                    </h6>
                                    <p class="text-muted mb-2"><?php echo htmlspecialchars(substr($topic['content'], 0, 150)) . '...'; ?></p>
                                    <small class="text-muted">
                                        by <strong><?php echo htmlspecialchars($topic['first_name'] . ' ' . $topic['last_name']); ?></strong> 
                                        in <strong><?php echo htmlspecialchars($topic['category_name']); ?></strong> • 
                                        <?php echo formatDateTime($topic['updated_at']); ?>
                                    </small>
                                </div>
                                <div class="col-md-2 text-center">
                                    <div class="mb-1">
                                        <i class="fas fa-eye text-muted"></i>
                                        <small class="text-muted"><?php echo $topic['views']; ?></small>
                                    </div>
                                    <div>
                                        <i class="fas fa-comments text-muted"></i>
                                        <small class="text-muted"><?php echo $topic['reply_count']; ?></small>
                                    </div>
                                </div>
                                <div class="col-md-2 text-end">
                                    <small class="text-muted">
                                        <?php echo formatDate($topic['updated_at']); ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <div class="text-center mt-4">
                            <a href="forum/recent.php" class="btn btn-outline-primary">View All Recent Topics</a>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                            <h4>No discussions yet</h4>
                            <p class="text-muted">Be the first to start a conversation!</p>
                            <?php if (isLoggedIn()): ?>
                                <a href="forum/create-topic.php" class="btn btn-primary">Start Discussion</a>
                            <?php else: ?>
                                <a href="auth/login.php" class="btn btn-primary">Login to Participate</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

