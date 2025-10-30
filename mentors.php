<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$db = new Database();
$pageTitle = "Find Mentors";
include 'includes/header.php';

// Handle mentor registration
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'register_mentor') {
    requireLogin();
    
    $expertise = sanitizeInput($_POST['expertise']);
    $experience_years = (int)$_POST['experience_years'];
    $hourly_rate = (float)$_POST['hourly_rate'];
    $availability = sanitizeInput($_POST['availability']);
    $bio = sanitizeInput($_POST['bio']);
    $linkedin_url = sanitizeInput($_POST['linkedin_url']);
    
    // Check if user is already a mentor
    $existingMentor = $db->fetchOne(
        "SELECT id FROM mentors WHERE user_id = ?",
        [$_SESSION['user_id']]
    );
    
    if (!$existingMentor) {
        $result = $db->query(
            "INSERT INTO mentors (user_id, expertise, experience_years, hourly_rate, availability, bio, linkedin_url) VALUES (?, ?, ?, ?, ?, ?, ?)",
            [$currentUser['id'], $expertise, $experience_years, $hourly_rate, $availability, $bio, $linkedin_url]
        );
        
        if ($result) {
            $success = 'Mentor profile created successfully!';
        } else {
            $error = 'Failed to create mentor profile. Please try again.';
        }
    } else {
        $error = 'You are already registered as a mentor.';
    }
}

// Get search parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$expertise_filter = isset($_GET['expertise']) ? sanitizeInput($_GET['expertise']) : '';

// Build query
$where_conditions = ["m.id IS NOT NULL"];
$params = [];

if (!empty($search)) {
    $where_conditions[] = "(u.first_name LIKE ? OR u.last_name LIKE ? OR m.expertise LIKE ? OR m.bio LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param, $search_param, $search_param]);
}

if (!empty($expertise_filter)) {
    $where_conditions[] = "m.expertise LIKE ?";
    $params[] = "%$expertise_filter%";
}

$where_clause = implode(' AND ', $where_conditions);

// Get mentors
$mentors = $db->fetchAll(
    "SELECT m.*, u.first_name, u.last_name, u.username, u.location, u.profile_image 
     FROM mentors m 
     JOIN users u ON m.user_id = u.id 
     WHERE $where_clause 
     ORDER BY m.rating DESC, m.total_sessions DESC",
    $params
);

// Get unique expertise areas for filter
$expertise_areas = $db->fetchAll(
    "SELECT DISTINCT expertise FROM mentors WHERE expertise IS NOT NULL ORDER BY expertise"
);
?>

<div class="container my-4">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Find Mentors</h1>
        </div>
    </div>
    
    <!-- Search and Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <label for="search" class="form-label">Search Mentors</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Search by name, expertise, or bio">
                </div>
                <div class="col-md-4">
                    <label for="expertise" class="form-label">Expertise Area</label>
                    <select class="form-select" id="expertise" name="expertise">
                        <option value="">All Expertise Areas</option>
                        <?php foreach ($expertise_areas as $area): ?>
                            <option value="<?php echo htmlspecialchars($area['expertise']); ?>" 
                                    <?php echo $expertise_filter == $area['expertise'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($area['expertise']); ?>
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
    
    <!-- Become a Mentor -->
    <?php if (isLoggedIn()): ?>
    <div class="card mb-4">
        <div class="card-body">
            <h5>Become a Mentor</h5>
            <p>Share your expertise and help other entrepreneurs succeed.</p>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#mentorModal">
                <i class="fas fa-user-tie me-2"></i>Register as Mentor
            </button>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Mentors List -->
    <div class="row">
        <?php if (!empty($mentors)): ?>
            <?php foreach ($mentors as $mentor): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <?php if ($mentor['profile_image']): ?>
                                <img src="<?php echo htmlspecialchars($mentor['profile_image']); ?>" 
                                     class="rounded-circle me-3" width="50" height="50" alt="Profile">
                            <?php else: ?>
                                <div class="bg-primary rounded-circle me-3 d-flex align-items-center justify-content-center" 
                                     style="width: 50px; height: 50px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                            <?php endif; ?>
                            <div>
                                <h6 class="mb-0"><?php echo htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name']); ?></h6>
                                <small class="text-muted">@<?php echo htmlspecialchars($mentor['username']); ?></small>
                            </div>
                        </div>
                        
                        <h6 class="text-primary"><?php echo htmlspecialchars($mentor['expertise']); ?></h6>
                        <p class="card-text"><?php echo htmlspecialchars(substr($mentor['bio'], 0, 100)) . '...'; ?></p>
                        
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-star text-warning"></i>
                                <?php echo number_format($mentor['rating'], 1); ?> 
                                (<?php echo $mentor['total_sessions']; ?> sessions)
                            </small>
                        </div>
                        
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-briefcase me-1"></i>
                                <?php echo $mentor['experience_years']; ?> years experience
                            </small>
                        </div>
                        
                        <?php if ($mentor['hourly_rate']): ?>
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-dollar-sign me-1"></i>
                                $<?php echo number_format($mentor['hourly_rate'], 2); ?>/hour
                            </small>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($mentor['location']): ?>
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                <?php echo htmlspecialchars($mentor['location']); ?>
                            </small>
                        </div>
                        <?php endif; ?>
                        
                        <div class="d-flex gap-2">
                            <?php if (isLoggedIn()): ?>
                                <button class="btn btn-primary btn-sm" onclick="requestMentorship(<?php echo $mentor['id']; ?>)">
                                    <i class="fas fa-handshake me-1"></i>Request Session
                                </button>
                            <?php else: ?>
                                <a href="auth/login.php" class="btn btn-primary btn-sm">
                                    <i class="fas fa-sign-in-alt me-1"></i>Login to Connect
                                </a>
                            <?php endif; ?>
                            
                            <?php if ($mentor['linkedin_url']): ?>
                                <a href="<?php echo htmlspecialchars($mentor['linkedin_url']); ?>" 
                                   target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fab fa-linkedin"></i>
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
                    <i class="fas fa-user-tie fa-3x text-muted mb-3"></i>
                    <h4>No mentors found</h4>
                    <p class="text-muted">Try adjusting your search criteria.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Mentor Registration Modal -->
<?php if (isLoggedIn()): ?>
<div class="modal fade" id="mentorModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Register as Mentor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="register_mentor">
                    
                    <div class="mb-3">
                        <label for="expertise" class="form-label">Expertise Area *</label>
                        <input type="text" class="form-control" id="expertise" name="expertise" required>
                        <div class="form-text">e.g., Business Strategy, Technology, Marketing, Finance</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="experience_years" class="form-label">Years of Experience *</label>
                                <input type="number" class="form-control" id="experience_years" name="experience_years" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="hourly_rate" class="form-label">Hourly Rate (Optional)</label>
                                <input type="number" class="form-control" id="hourly_rate" name="hourly_rate" min="0" step="0.01">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="availability" class="form-label">Availability</label>
                        <textarea class="form-control" id="availability" name="availability" rows="2" 
                                  placeholder="e.g., Weekdays 9-5 PM, Weekends flexible"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="bio" class="form-label">Bio *</label>
                        <textarea class="form-control" id="bio" name="bio" rows="4" required 
                                  placeholder="Tell us about your background and how you can help entrepreneurs"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="linkedin_url" class="form-label">LinkedIn Profile (Optional)</label>
                        <input type="url" class="form-control" id="linkedin_url" name="linkedin_url" 
                               placeholder="https://linkedin.com/in/yourprofile">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Register as Mentor</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function requestMentorship(mentorId) {
    if (confirm('Send mentorship request to this mentor?')) {
        // Here you would typically send an AJAX request or redirect to a request page
        alert('Mentorship request sent! The mentor will be notified.');
    }
}
</script>

<?php include 'includes/footer.php'; ?>

