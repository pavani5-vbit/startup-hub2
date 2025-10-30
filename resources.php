<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$db = new Database();
$pageTitle = "Resources";
include 'includes/header.php';

// Handle resource upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'upload_resource') {
    requireLogin();
    
    $title = sanitizeInput($_POST['title']);
    $description = sanitizeInput($_POST['description']);
    $category = sanitizeInput($_POST['category']);
    $is_premium = isset($_POST['is_premium']) ? 1 : 0;
    
    if (!empty($_FILES['resource_file']['name'])) {
        $uploadResult = uploadFile($_FILES['resource_file'], 'uploads/resources/');
        
        if ($uploadResult['success']) {
            $result = $db->query(
                "INSERT INTO resources (title, description, category, file_path, file_type, file_size, is_premium, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $title, 
                    $description, 
                    $category, 
                    $uploadResult['file_path'],
                    pathinfo($_FILES['resource_file']['name'], PATHINFO_EXTENSION),
                    $_FILES['resource_file']['size'],
                    $is_premium,
                    $_SESSION['user_id']
                ]
            );
            
            if ($result) {
                $success = 'Resource uploaded successfully!';
            } else {
                $error = 'Failed to upload resource. Please try again.';
            }
        } else {
            $error = $uploadResult['message'];
        }
    } else {
        $error = 'Please select a file to upload.';
    }
}

// Get search and filter parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';

// Build query
$where_conditions = ["1=1"];
$params = [];

if (!empty($search)) {
    $where_conditions[] = "(r.title LIKE ? OR r.description LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param]);
}

if (!empty($category_filter)) {
    $where_conditions[] = "r.category = ?";
    $params[] = $category_filter;
}

$where_clause = implode(' AND ', $where_conditions);

// Get resources
$resources = $db->fetchAll(
    "SELECT r.*, u.username, u.first_name, u.last_name 
     FROM resources r 
     LEFT JOIN users u ON r.created_by = u.id 
     WHERE $where_clause 
     ORDER BY r.created_at DESC",
    $params
);

// Get categories for filter
$categories = ['legal', 'technical', 'business', 'financial', 'marketing'];
?>

<div class="container my-4">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Resource Library</h1>
            <p class="text-muted">Access templates, guides, and tools to help you build your startup.</p>
        </div>
    </div>
    
    <!-- Upload Resource -->
    <?php if (isLoggedIn()): ?>
    <div class="card mb-4">
        <div class="card-body">
            <h5>Share a Resource</h5>
            <p>Help the community by sharing useful templates, guides, or tools.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="fas fa-upload me-2"></i>Upload Resource
            </button>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Search and Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <label for="search" class="form-label">Search Resources</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Search by title or description">
                </div>
                <div class="col-md-4">
                    <label for="category" class="form-label">Category</label>
                    <select class="form-select" id="category" name="category">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat; ?>" 
                                    <?php echo $category_filter == $cat ? 'selected' : ''; ?>>
                                <?php echo ucfirst($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Resources Grid -->
    <div class="row">
        <?php if (!empty($resources)): ?>
            <?php foreach ($resources as $resource): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-<?php echo $resource['category'] == 'legal' ? 'danger' : ($resource['category'] == 'technical' ? 'info' : ($resource['category'] == 'business' ? 'success' : ($resource['category'] == 'financial' ? 'warning' : 'primary'))); ?>">
                                <?php echo ucfirst($resource['category']); ?>
                            </span>
                            <?php if ($resource['is_premium']): ?>
                                <span class="badge bg-warning">Premium</span>
                            <?php endif; ?>
                        </div>
                        
                        <h5 class="card-title"><?php echo htmlspecialchars($resource['title']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars(substr($resource['description'], 0, 100)) . '...'; ?></p>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-download me-1"></i>
                                <?php echo $resource['download_count']; ?> downloads
                            </small>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>
                                by <?php echo htmlspecialchars($resource['first_name'] . ' ' . $resource['last_name']); ?>
                            </small>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                <?php echo formatDate($resource['created_at']); ?>
                            </small>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <a href="download.php?id=<?php echo $resource['id']; ?>" 
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-download me-1"></i>Download
                            </a>
                            
                            <?php if ($resource['file_type']): ?>
                                <span class="badge bg-secondary">
                                    <?php echo strtoupper($resource['file_type']); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-book fa-3x text-muted mb-3"></i>
                    <h4>No resources found</h4>
                    <p class="text-muted">Try adjusting your search criteria or upload a resource.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Upload Modal -->
<?php if (isLoggedIn()): ?>
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Resource</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" value="upload_resource">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Resource Title *</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label">Category *</label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo $cat; ?>"><?php echo ucfirst($cat); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="resource_file" class="form-label">File *</label>
                                <input type="file" class="form-control" id="resource_file" name="resource_file" required>
                                <div class="form-text">Supported formats: PDF, DOC, DOCX, TXT, JPG, PNG</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_premium" name="is_premium">
                            <label class="form-check-label" for="is_premium">
                                Premium Resource (requires special access)
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload Resource</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

