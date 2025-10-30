<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$db = new Database();
$pageTitle = "Startup Showcase";
include 'includes/header.php';

// Get search and filter parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$stage_filter = isset($_GET['stage']) ? sanitizeInput($_GET['stage']) : '';
$industry_filter = isset($_GET['industry']) ? sanitizeInput($_GET['industry']) : '';

// Build query
$where_conditions = ["1=1"];
$params = [];

if (!empty($search)) {
    $where_conditions[] = "(sp.company_name LIKE ? OR sp.tagline LIKE ? OR sp.description LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param, $search_param]);
}

if (!empty($stage_filter)) {
    $where_conditions[] = "sp.stage = ?";
    $params[] = $stage_filter;
}

if (!empty($industry_filter)) {
    $where_conditions[] = "sp.industry LIKE ?";
    $params[] = "%$industry_filter%";
}

$where_clause = implode(' AND ', $where_conditions);

// Get startups
$startups = $db->fetchAll(
    "SELECT sp.*, u.first_name, u.last_name, u.username, u.location 
     FROM startup_profiles sp 
     JOIN users u ON sp.user_id = u.id 
     WHERE $where_clause 
     ORDER BY sp.is_featured DESC, sp.created_at DESC",
    $params
);

// Get unique industries for filter
$industries = $db->fetchAll(
    "SELECT DISTINCT industry FROM startup_profiles WHERE industry IS NOT NULL ORDER BY industry"
);

// Get stages for filter
$stages = ['idea', 'mvp', 'early_traction', 'growth', 'scaling'];
?>

<div class="container my-4">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Startup Showcase</h1>
            <p class="text-muted">Discover innovative startups and connect with entrepreneurs.</p>
        </div>
    </div>
    
    <!-- Search and Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="search" class="form-label">Search Startups</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Search by company name, tagline, or description">
                </div>
                <div class="col-md-3">
                    <label for="stage" class="form-label">Stage</label>
                    <select class="form-select" id="stage" name="stage">
                        <option value="">All Stages</option>
                        <?php foreach ($stages as $stage): ?>
                            <option value="<?php echo $stage; ?>" 
                                    <?php echo $stage_filter == $stage ? 'selected' : ''; ?>>
                                <?php echo getStartupStage($stage); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="industry" class="form-label">Industry</label>
                    <select class="form-select" id="industry" name="industry">
                        <option value="">All Industries</option>
                        <?php foreach ($industries as $industry): ?>
                            <option value="<?php echo htmlspecialchars($industry['industry']); ?>" 
                                    <?php echo $industry_filter == $industry['industry'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($industry['industry']); ?>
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
    
    <!-- Featured Startups -->
    <?php 
    $featuredStartups = array_filter($startups, function($startup) {
        return $startup['is_featured'];
    });
    ?>
    <?php if (!empty($featuredStartups)): ?>
    <div class="row mb-5">
        <div class="col-12">
            <h3 class="mb-4">Featured Startups</h3>
        </div>
    </div>
    
    <div class="row g-4 mb-5">
        <?php foreach ($featuredStartups as $startup): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-warning">Featured</span>
                        <span class="badge bg-primary"><?php echo getStartupStage($startup['stage']); ?></span>
                    </div>
                    
                    <h5 class="card-title"><?php echo htmlspecialchars($startup['company_name']); ?></h5>
                    <p class="text-muted"><?php echo htmlspecialchars($startup['tagline']); ?></p>
                    <p class="card-text"><?php echo htmlspecialchars(substr($startup['description'], 0, 150)) . '...'; ?></p>
                    
                    <div class="mb-3">
                        <small class="text-muted">
                            <i class="fas fa-user me-1"></i>
                            by <?php echo htmlspecialchars($startup['first_name'] . ' ' . $startup['last_name']); ?>
                        </small>
                    </div>
                    
                    <?php if ($startup['industry']): ?>
                    <div class="mb-3">
                        <small class="text-muted">
                            <i class="fas fa-industry me-1"></i>
                            <?php echo htmlspecialchars($startup['industry']); ?>
                        </small>
                    </div>
                    <?php endif; ?>
                    
                    <div class="d-flex gap-2">
                        <a href="startup-detail.php?id=<?php echo $startup['id']; ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye me-1"></i>View Details
                        </a>
                        <?php if ($startup['website']): ?>
                            <a href="<?php echo htmlspecialchars($startup['website']); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-external-link-alt"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
    <!-- All Startups -->
    <div class="row">
        <div class="col-12">
            <h3 class="mb-4">All Startups</h3>
        </div>
    </div>
    
    <div class="row">
        <?php if (!empty($startups)): ?>
            <?php foreach ($startups as $startup): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-<?php echo $startup['stage'] == 'idea' ? 'secondary' : ($startup['stage'] == 'mvp' ? 'info' : ($startup['stage'] == 'early_traction' ? 'warning' : ($startup['stage'] == 'growth' ? 'success' : 'primary'))); ?>">
                                <?php echo getStartupStage($startup['stage']); ?>
                            </span>
                            <?php if ($startup['is_featured']): ?>
                                <span class="badge bg-warning">Featured</span>
                            <?php endif; ?>
                        </div>
                        
                        <h5 class="card-title"><?php echo htmlspecialchars($startup['company_name']); ?></h5>
                        <p class="text-muted"><?php echo htmlspecialchars($startup['tagline']); ?></p>
                        <p class="card-text"><?php echo htmlspecialchars(substr($startup['description'], 0, 100)) . '...'; ?></p>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>
                                by <?php echo htmlspecialchars($startup['first_name'] . ' ' . $startup['last_name']); ?>
                            </small>
                        </div>
                        
                        <?php if ($startup['industry']): ?>
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-industry me-1"></i>
                                <?php echo htmlspecialchars($startup['industry']); ?>
                            </small>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($startup['funding_raised'] > 0): ?>
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-dollar-sign me-1"></i>
                                $<?php echo number_format($startup['funding_raised']); ?> raised
                            </small>
                        </div>
                        <?php endif; ?>
                        
                        <div class="d-flex gap-2">
                            <a href="startup-detail.php?id=<?php echo $startup['id']; ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>View Details
                            </a>
                            <?php if ($startup['website']): ?>
                                <a href="<?php echo htmlspecialchars($startup['website']); ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-rocket fa-3x text-muted mb-3"></i>
                    <h4>No startups found</h4>
                    <p class="text-muted">Try adjusting your search criteria.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

