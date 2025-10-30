<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$db = new Database();
$pageTitle = "Consulting Services";
include 'includes/header.php';

// Handle service booking
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'book_service') {
    requireLogin();
    
    $service_id = (int)$_POST['service_id'];
    $booking_date = sanitizeInput($_POST['booking_date']);
    $notes = sanitizeInput($_POST['notes']);
    
    if (empty($service_id) || empty($booking_date)) {
        $error = 'Please fill in all required fields';
    } else {
        $result = $db->query(
            "INSERT INTO service_bookings (service_id, client_id, booking_date, notes) VALUES (?, ?, ?, ?)",
            [$service_id, $_SESSION['user_id'], $booking_date, $notes]
        );
        
        if ($result) {
            $success = 'Service booking request submitted successfully!';
        } else {
            $error = 'Failed to book service. Please try again.';
        }
    }
}

// Get search and filter parameters
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? sanitizeInput($_GET['category']) : '';

// Build query
$where_conditions = ["cs.is_available = 1"];
$params = [];

if (!empty($search)) {
    $where_conditions[] = "(cs.service_name LIKE ? OR cs.description LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param]);
}

if (!empty($category_filter)) {
    $where_conditions[] = "cs.category = ?";
    $params[] = $category_filter;
}

$where_clause = implode(' AND ', $where_conditions);

// Get services
$services = $db->fetchAll(
    "SELECT cs.*, u.first_name, u.last_name, u.username 
     FROM consulting_services cs 
     JOIN users u ON cs.provider_id = u.id 
     WHERE $where_clause 
     ORDER BY cs.created_at DESC",
    $params
);

// Get categories for filter
$categories = ['legal', 'technical', 'business', 'financial', 'marketing'];
?>

<div class="container my-4">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Consulting Services</h1>
            <p class="text-muted">Get professional help for your startup from experienced consultants.</p>
        </div>
    </div>
    
    <!-- Search and Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-6">
                    <label for="search" class="form-label">Search Services</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="<?php echo htmlspecialchars($search); ?>" 
                           placeholder="Search by service name or description">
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
    
    <!-- Services Grid -->
    <div class="row">
        <?php if (!empty($services)): ?>
            <?php foreach ($services as $service): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-<?php echo $service['category'] == 'legal' ? 'danger' : ($service['category'] == 'technical' ? 'info' : ($service['category'] == 'business' ? 'success' : ($service['category'] == 'financial' ? 'warning' : 'primary'))); ?>">
                                <?php echo ucfirst($service['category']); ?>
                            </span>
                            <?php if ($service['price']): ?>
                                <span class="badge bg-success">$<?php echo number_format($service['price'], 2); ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <h5 class="card-title"><?php echo htmlspecialchars($service['service_name']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars(substr($service['description'], 0, 100)) . '...'; ?></p>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>
                                by <?php echo htmlspecialchars($service['first_name'] . ' ' . $service['last_name']); ?>
                            </small>
                        </div>
                        
                        <?php if ($service['duration_hours']): ?>
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                <?php echo $service['duration_hours']; ?> hour(s)
                            </small>
                        </div>
                        <?php endif; ?>
                        
                        <div class="d-flex gap-2">
                            <?php if (isLoggedIn()): ?>
                                <button class="btn btn-primary btn-sm" onclick="bookService(<?php echo $service['id']; ?>, '<?php echo htmlspecialchars($service['service_name']); ?>')">
                                    <i class="fas fa-calendar me-1"></i>Book Now
                                </button>
                            <?php else: ?>
                                <a href="auth/login.php" class="btn btn-primary btn-sm">
                                    <i class="fas fa-sign-in-alt me-1"></i>Login to Book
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
                    <i class="fas fa-cogs fa-3x text-muted mb-3"></i>
                    <h4>No services found</h4>
                    <p class="text-muted">Try adjusting your search criteria.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Booking Modal -->
<?php if (isLoggedIn()): ?>
<div class="modal fade" id="bookingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Book Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="book_service">
                    <input type="hidden" name="service_id" id="service_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Service</label>
                        <input type="text" class="form-control" id="service_name" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="booking_date" class="form-label">Preferred Date & Time *</label>
                        <input type="datetime-local" class="form-control" id="booking_date" name="booking_date" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Additional Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" 
                                  placeholder="Any specific requirements or questions..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Booking Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function bookService(serviceId, serviceName) {
    document.getElementById('service_id').value = serviceId;
    document.getElementById('service_name').value = serviceName;
    
    // Set minimum date to today
    const today = new Date().toISOString().slice(0, 16);
    document.getElementById('booking_date').min = today;
    
    const modal = new bootstrap.Modal(document.getElementById('bookingModal'));
    modal.show();
}
</script>

<?php include 'includes/footer.php'; ?>

