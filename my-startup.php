<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

requireLogin();
$db = new Database();
$currentUser = getCurrentUser();
$pageTitle = "My Startup";
include 'includes/header.php';

$error = '';
$success = '';

// Get existing startup profile
$startupProfile = $db->fetchOne(
    "SELECT * FROM startup_profiles WHERE user_id = ?",
    [$currentUser['id']]
);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $company_name = sanitizeInput($_POST['company_name']);
    $tagline = sanitizeInput($_POST['tagline']);
    $description = sanitizeInput($_POST['description']);
    $industry = sanitizeInput($_POST['industry']);
    $stage = sanitizeInput($_POST['stage']);
    $funding_raised = (float)$_POST['funding_raised'];
    $team_size = (int)$_POST['team_size'];
    $website = sanitizeInput($_POST['website']);
    $business_plan = sanitizeInput($_POST['business_plan']);
    
    if (empty($company_name) || empty($description)) {
        $error = 'Please fill in all required fields';
    } else {
        if ($startupProfile) {
            // Update existing profile
            $result = $db->query(
                "UPDATE startup_profiles SET company_name = ?, tagline = ?, description = ?, industry = ?, stage = ?, funding_raised = ?, team_size = ?, website = ?, business_plan = ?, updated_at = NOW() WHERE user_id = ?",
                [$company_name, $tagline, $description, $industry, $stage, $funding_raised, $team_size, $website, $business_plan, $currentUser['id']]
            );
        } else {
            // Create new profile
            $result = $db->query(
                "INSERT INTO startup_profiles (user_id, company_name, tagline, description, industry, stage, funding_raised, team_size, website, business_plan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [$currentUser['id'], $company_name, $tagline, $description, $industry, $stage, $funding_raised, $team_size, $website, $business_plan]
            );
        }
        
        if ($result) {
            $success = 'Startup profile updated successfully!';
            // Refresh the profile data
            $startupProfile = $db->fetchOne(
                "SELECT * FROM startup_profiles WHERE user_id = ?",
                [$currentUser['id']]
            );
        } else {
            $error = 'Failed to update startup profile. Please try again.';
        }
    }
}

$stages = ['idea', 'mvp', 'early_traction', 'growth', 'scaling'];
?>

<div class="container my-4">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">My Startup Profile</h1>
            <p class="text-muted">Create and manage your startup profile to showcase your company.</p>
        </div>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5><?php echo $startupProfile ? 'Update' : 'Create'; ?> Startup Profile</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="company_name" class="form-label">Company Name *</label>
                            <input type="text" class="form-control" id="company_name" name="company_name" 
                                   value="<?php echo htmlspecialchars($startupProfile['company_name'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tagline" class="form-label">Tagline</label>
                            <input type="text" class="form-control" id="tagline" name="tagline" 
                                   value="<?php echo htmlspecialchars($startupProfile['tagline'] ?? ''); ?>" 
                                   placeholder="A short, catchy description of your startup">
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required 
                                      placeholder="Describe your startup, what problem it solves, and your solution"><?php echo htmlspecialchars($startupProfile['description'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="industry" class="form-label">Industry</label>
                                    <input type="text" class="form-control" id="industry" name="industry" 
                                           value="<?php echo htmlspecialchars($startupProfile['industry'] ?? ''); ?>" 
                                           placeholder="e.g., Technology, Healthcare, Finance">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="stage" class="form-label">Current Stage</label>
                                    <select class="form-select" id="stage" name="stage">
                                        <?php foreach ($stages as $stage): ?>
                                            <option value="<?php echo $stage; ?>" 
                                                    <?php echo ($startupProfile['stage'] ?? '') == $stage ? 'selected' : ''; ?>>
                                                <?php echo getStartupStage($stage); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="funding_raised" class="form-label">Funding Raised ($)</label>
                                    <input type="number" class="form-control" id="funding_raised" name="funding_raised" 
                                           value="<?php echo $startupProfile['funding_raised'] ?? 0; ?>" min="0" step="0.01">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="team_size" class="form-label">Team Size</label>
                                    <input type="number" class="form-control" id="team_size" name="team_size" 
                                           value="<?php echo $startupProfile['team_size'] ?? 1; ?>" min="1">
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="website" class="form-label">Website</label>
                            <input type="url" class="form-control" id="website" name="website" 
                                   value="<?php echo htmlspecialchars($startupProfile['website'] ?? ''); ?>" 
                                   placeholder="https://yourstartup.com">
                        </div>
                        
                        <div class="mb-3">
                            <label for="business_plan" class="form-label">Business Plan</label>
                            <textarea class="form-control" id="business_plan" name="business_plan" rows="6" 
                                      placeholder="Describe your business model, target market, revenue streams, and growth strategy"><?php echo htmlspecialchars($startupProfile['business_plan'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <?php echo $startupProfile ? 'Update' : 'Create'; ?> Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Profile Status</h5>
                </div>
                <div class="card-body">
                    <?php if ($startupProfile): ?>
                        <div class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <span>Profile Created</span>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted">
                                Last updated: <?php echo formatDate($startupProfile['updated_at']); ?>
                            </small>
                        </div>
                        <div class="mb-3">
                            <a href="startup-detail.php?id=<?php echo $startupProfile['id']; ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>View Public Profile
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="mb-3">
                            <i class="fas fa-exclamation-circle text-warning me-2"></i>
                            <span>No Profile Created</span>
                        </div>
                        <p class="text-muted">Create your startup profile to showcase your company to the community.</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card mt-3">
                <div class="card-header">
                    <h5>Tips for Your Profile</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-lightbulb text-warning me-2"></i>
                            Be clear and concise in your description
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-lightbulb text-warning me-2"></i>
                            Highlight the problem you're solving
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-lightbulb text-warning me-2"></i>
                            Include your unique value proposition
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-lightbulb text-warning me-2"></i>
                            Keep your business plan focused
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

