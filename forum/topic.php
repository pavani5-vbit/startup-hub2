<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

$db = new Database();
$pageTitle = "Topic";
include '../includes/header.php';

if (!isset($_GET['id'])) {
    header('Location: ../forum.php');
    exit();
}

$topic_id = (int)$_GET['id'];

// Get topic details
$topic = $db->fetchOne(
    "SELECT ft.*, u.username, u.first_name, u.last_name, fc.name as category_name 
     FROM forum_topics ft 
     JOIN users u ON ft.user_id = u.id 
     JOIN forum_categories fc ON ft.category_id = fc.id 
     WHERE ft.id = ?",
    [$topic_id]
);

if (!$topic) {
    header('Location: ../forum.php');
    exit();
}

// Update view count
$db->query(
    "UPDATE forum_topics SET views = views + 1 WHERE id = ?",
    [$topic_id]
);

// Handle reply submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'reply') {
    requireLogin();
    
    $content = sanitizeInput($_POST['content']);
    $is_solution = isset($_POST['is_solution']) ? 1 : 0;
    
    if (!empty($content)) {
        $result = $db->query(
            "INSERT INTO forum_replies (topic_id, user_id, content, is_solution) VALUES (?, ?, ?, ?)",
            [$topic_id, $_SESSION['user_id'], $content, $is_solution]
        );
        
        if ($result) {
            // Update topic's updated_at timestamp
            $db->query(
                "UPDATE forum_topics SET updated_at = NOW() WHERE id = ?",
                [$topic_id]
            );
            header('Location: topic.php?id=' . $topic_id);
            exit();
        }
    }
}

// Get replies
$replies = $db->fetchAll(
    "SELECT fr.*, u.username, u.first_name, u.last_name 
     FROM forum_replies fr 
     JOIN users u ON fr.user_id = u.id 
     WHERE fr.topic_id = ? 
     ORDER BY fr.created_at ASC",
    [$topic_id]
);
?>

<div class="container my-4">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../forum.php">Forum</a></li>
                    <li class="breadcrumb-item"><a href="category.php?id=<?php echo $topic['category_id']; ?>"><?php echo htmlspecialchars($topic['category_name']); ?></a></li>
                    <li class="breadcrumb-item active"><?php echo htmlspecialchars($topic['title']); ?></li>
                </ol>
            </nav>
        </div>
    </div>
    
    <!-- Topic -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h4 class="mb-1"><?php echo htmlspecialchars($topic['title']); ?></h4>
                            <small class="text-muted">
                                by <strong><?php echo htmlspecialchars($topic['first_name'] . ' ' . $topic['last_name']); ?></strong> • 
                                <?php echo formatDateTime($topic['created_at']); ?>
                            </small>
                        </div>
                        <div>
                            <?php if ($topic['is_pinned']): ?>
                                <span class="badge bg-warning">Pinned</span>
                            <?php endif; ?>
                            <?php if ($topic['is_locked']): ?>
                                <span class="badge bg-secondary">Locked</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2 text-center">
                            <div class="mb-3">
                                <i class="fas fa-user fa-2x text-primary"></i>
                                <div class="mt-2">
                                    <strong><?php echo htmlspecialchars($topic['first_name'] . ' ' . $topic['last_name']); ?></strong>
                                </div>
                                <small class="text-muted">@<?php echo htmlspecialchars($topic['username']); ?></small>
                            </div>
                        </div>
                        <div class="col-md-10">
                            <div class="topic-content">
                                <?php echo nl2br(htmlspecialchars($topic['content'])); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-eye me-1"></i>
                            <small class="text-muted"><?php echo $topic['views']; ?> views</small>
                        </div>
                        <div>
                            <i class="fas fa-comments me-1"></i>
                            <small class="text-muted"><?php echo count($replies); ?> replies</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Replies -->
    <div class="row">
        <div class="col-12">
            <h5>Replies (<?php echo count($replies); ?>)</h5>
        </div>
    </div>
    
    <?php if (!empty($replies)): ?>
        <?php foreach ($replies as $reply): ?>
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2 text-center">
                                <div class="mb-3">
                                    <i class="fas fa-user fa-2x text-primary"></i>
                                    <div class="mt-2">
                                        <strong><?php echo htmlspecialchars($reply['first_name'] . ' ' . $reply['last_name']); ?></strong>
                                    </div>
                                    <small class="text-muted">@<?php echo htmlspecialchars($reply['username']); ?></small>
                                </div>
                            </div>
                            <div class="col-md-10">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <small class="text-muted">
                                        <?php echo formatDateTime($reply['created_at']); ?>
                                    </small>
                                    <?php if ($reply['is_solution']): ?>
                                        <span class="badge bg-success">Solution</span>
                                    <?php endif; ?>
                                </div>
                                <div class="reply-content">
                                    <?php echo nl2br(htmlspecialchars($reply['content'])); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="row">
            <div class="col-12">
                <div class="text-center py-4">
                    <i class="fas fa-comments fa-2x text-muted mb-3"></i>
                    <h5>No replies yet</h5>
                    <p class="text-muted">Be the first to reply to this topic!</p>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Reply Form -->
    <?php if (isLoggedIn() && !$topic['is_locked']): ?>
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Post a Reply</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="reply">
                        
                        <div class="mb-3">
                            <label for="content" class="form-label">Your Reply</label>
                            <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_solution" name="is_solution">
                                <label class="form-check-label" for="is_solution">
                                    Mark as solution
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Post Reply</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php elseif (!$topic['is_locked']): ?>
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <h5>Want to reply?</h5>
                    <p class="text-muted">You need to be logged in to post a reply.</p>
                    <a href="../auth/login.php" class="btn btn-primary">Login</a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

