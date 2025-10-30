<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();
$db = new Database();
$pageTitle = "Create Topic";
include '../includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitizeInput($_POST['title']);
    $content = sanitizeInput($_POST['content']);
    $category_id = (int)$_POST['category_id'];
    
    if (empty($title) || empty($content) || empty($category_id)) {
        $error = 'Please fill in all fields';
    } else {
        $result = $db->query(
            "INSERT INTO forum_topics (category_id, user_id, title, content) VALUES (?, ?, ?, ?)",
            [$category_id, $_SESSION['user_id'], $title, $content]
        );
        
        if ($result) {
            $topic_id = $db->lastInsertId();
            header('Location: topic.php?id=' . $topic_id);
            exit();
        } else {
            $error = 'Failed to create topic. Please try again.';
        }
    }
}

// Get categories
$categories = $db->fetchAll("SELECT * FROM forum_categories ORDER BY name");
?>

<div class="container my-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h4>Create New Topic</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label for="title" class="form-label">Topic Title *</label>
                            <input type="text" class="form-control" id="title" name="title" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category *</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Select a category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>">
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="content" class="form-label">Content *</label>
                            <textarea class="form-control" id="content" name="content" rows="10" required></textarea>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Create Topic</button>
                            <a href="../forum.php" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

