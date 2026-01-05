<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_announcement'])) {
        // Add new announcement
        $title = $_POST['title'];
        $content = $_POST['content'];
        $important = isset($_POST['important']) ? 1 : 0;
        $important_note = $_POST['important_note'] ?? '';
        
        $stmt = $pdo->prepare("INSERT INTO announcements (title, content, important, important_note, date) VALUES (?, ?, ?, ?, CURDATE())");
        if ($stmt->execute([$title, $content, $important, $important_note])) {
            $success_message = "Announcement added successfully!";
            
            // Log activity
            $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, 'add_announcement', ?)");
            $stmt->execute([$_SESSION['user_id'], "Added announcement: $title"]);
        } else {
            $error_message = "Failed to add announcement.";
        }
    } elseif (isset($_POST['edit_announcement'])) {
        // Edit existing announcement
        $id = $_POST['id'];
        $title = $_POST['title'];
        $content = $_POST['content'];
        $important = isset($_POST['important']) ? 1 : 0;
        $important_note = $_POST['important_note'] ?? '';
        $active = isset($_POST['active']) ? 1 : 0;
        
        $stmt = $pdo->prepare("UPDATE announcements SET title = ?, content = ?, important = ?, important_note = ?, active = ? WHERE id = ?");
        if ($stmt->execute([$title, $content, $important, $important_note, $active, $id])) {
            $success_message = "Announcement updated successfully!";
            
            // Log activity
            $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, 'edit_announcement', ?)");
            $stmt->execute([$_SESSION['user_id'], "Updated announcement: $title"]);
        } else {
            $error_message = "Failed to update announcement.";
        }
    } elseif (isset($_POST['delete_announcement'])) {
        // Delete announcement
        $id = $_POST['id'];
        
        $stmt = $pdo->prepare("SELECT title FROM announcements WHERE id = ?");
        $stmt->execute([$id]);
        $announcement = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $stmt = $pdo->prepare("DELETE FROM announcements WHERE id = ?");
        if ($stmt->execute([$id])) {
            $success_message = "Announcement deleted successfully!";
            
            // Log activity
            $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, 'delete_announcement', ?)");
            $stmt->execute([$_SESSION['user_id'], "Deleted announcement: " . $announcement['title']]);
        } else {
            $error_message = "Failed to delete announcement.";
        }
    }
}

// Get all announcements
$stmt = $pdo->prepare("SELECT * FROM announcements ORDER BY date DESC, important DESC");
$stmt->execute();
$announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get announcement stats
$stmt = $pdo->query("SELECT COUNT(*) as total_announcements FROM announcements");
$total_announcements = $stmt->fetch(PDO::FETCH_ASSOC)['total_announcements'];

$stmt = $pdo->query("SELECT COUNT(*) as active_announcements FROM announcements WHERE active = 1");
$active_announcements = $stmt->fetch(PDO::FETCH_ASSOC)['active_announcements'];

$stmt = $pdo->query("SELECT COUNT(*) as important_announcements FROM announcements WHERE important = 1");
$important_announcements = $stmt->fetch(PDO::FETCH_ASSOC)['important_announcements'];

// Get today's additions
$stmt = $pdo->prepare("
    SELECT COUNT(*) as additions_today 
    FROM announcements 
    WHERE DATE(created_at) = CURDATE()
");
$stmt->execute();
$additions_today = $stmt->fetch(PDO::FETCH_ASSOC)['additions_today'];

// Get announcement for editing if ID is provided
$edit_announcement = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM announcements WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_announcement = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2"><i class="fas fa-bullhorn me-2 text-purple"></i>Announcement Management</h1>
                <a href="dashboard.php" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
    
    <!-- Display success/error messages -->
    <?php if (isset($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?php echo $success_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <div class="row mt-4">
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-bullhorn text-purple"></i>
                    </div>
                    <h5 class="card-title">Total Announcements</h5>
                    <p class="display-4"><?php echo $total_announcements; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-eye text-purple"></i>
                    </div>
                    <h5 class="card-title">Active Announcements</h5>
                    <p class="display-4"><?php echo $active_announcements; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-exclamation-circle text-purple"></i>
                    </div>
                    <h5 class="card-title">Important Announcements</h5>
                    <p class="display-4"><?php echo $important_announcements; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3 mb-4">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="card-icon">
                        <i class="fas fa-plus-circle text-purple"></i>
                    </div>
                    <h5 class="card-title">Added Today</h5>
                    <p class="display-4"><?php echo $additions_today; ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-lg-5 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-plus-circle me-2 text-purple"></i>
                        <?php echo $edit_announcement ? 'Edit Announcement' : 'Add New Announcement'; ?>
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <?php if ($edit_announcement): ?>
                            <input type="hidden" name="id" value="<?php echo $edit_announcement['id']; ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?php echo $edit_announcement ? htmlspecialchars($edit_announcement['title']) : ''; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="content" class="form-label">Content</label>
                            <textarea class="form-control" id="content" name="content" rows="5" required><?php 
                                echo $edit_announcement ? htmlspecialchars($edit_announcement['content']) : ''; 
                            ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="important" name="important" 
                                    <?php echo ($edit_announcement && $edit_announcement['important']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="important">Mark as Important</label>
                            </div>
                        </div>
                        
                        <div class="mb-3" id="importantNoteContainer" 
                            style="<?php echo ($edit_announcement && $edit_announcement['important']) ? '' : 'display: none;'; ?>">
                            <label for="important_note" class="form-label">Important Note (optional)</label>
                            <input type="text" class="form-control" id="important_note" name="important_note" 
                                   value="<?php echo $edit_announcement ? htmlspecialchars($edit_announcement['important_note'] ?? '') : ''; ?>">
                            <div class="form-text">This will be displayed in a highlighted box below the announcement.</div>
                        </div>
                        
                        <?php if ($edit_announcement): ?>
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="active" name="active" 
                                        <?php echo $edit_announcement['active'] ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="active">Active (visible to users)</label>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2">
                                <button type="submit" name="edit_announcement" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i> Update Announcement
                                </button>
                                <a href="admin_announcements.php" class="btn btn-outline-secondary">Cancel</a>
                            </div>
                        <?php else: ?>
                            <button type="submit" name="add_announcement" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Add Announcement
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0"><i class="fas fa-list me-2 text-purple"></i>All Announcements</h5>
                    <div class="d-flex">
                        <input type="text" id="announcementSearch" class="form-control form-control-sm me-2" placeholder="Search announcements...">
                        <select id="statusFilter" class="form-select form-select-sm">
                            <option value="">All Status</option>
                            <option value="active">Active Only</option>
                            <option value="inactive">Inactive Only</option>
                            <option value="important">Important Only</option>
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover" id="announcementTable">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Priority</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($announcements as $announcement): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php if ($announcement['important']): ?>
                                                <i class="fas fa-exclamation-circle text-warning me-2" title="Important"></i>
                                            <?php endif; ?>
                                            <?php echo htmlspecialchars($announcement['title']); ?>
                                        </div>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($announcement['date'])); ?></td>
                                    <td>
                                        <span class="badge <?php echo $announcement['active'] ? 'bg-success' : 'bg-secondary'; ?>">
                                            <?php echo $announcement['active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $announcement['important'] ? 'bg-warning' : 'bg-info'; ?>">
                                            <?php echo $announcement['important'] ? 'Important' : 'Normal'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="?edit=<?php echo $announcement['id']; ?>" class="btn btn-outline-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form method="POST" action="" class="d-inline">
                                                <input type="hidden" name="id" value="<?php echo $announcement['id']; ?>">
                                                <button type="submit" name="delete_announcement" class="btn btn-outline-danger" 
                                                        onclick="return confirm('Are you sure you want to delete this announcement?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>Showing <?php echo count($announcements); ?> of <?php echo $total_announcements; ?> records</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle important note field based on important checkbox
document.addEventListener('DOMContentLoaded', function() {
    const importantCheckbox = document.getElementById('important');
    const importantNoteContainer = document.getElementById('importantNoteContainer');
    
    if (importantCheckbox && importantNoteContainer) {
        importantCheckbox.addEventListener('change', function() {
            importantNoteContainer.style.display = this.checked ? 'block' : 'none';
        });
    }
    
    // Search and filter functionality
    const searchInput = document.getElementById('announcementSearch');
    const filterSelect = document.getElementById('statusFilter');
    const table = document.getElementById('announcementTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    
    function filterAnnouncements() {
        const searchText = searchInput.value.toLowerCase();
        const filterValue = filterSelect.value.toLowerCase();
        
        for (let i = 0; i < rows.length; i++) {
            const cells = rows[i].getElementsByTagName('td');
            const titleCell = cells[0].textContent.toLowerCase();
            const statusCell = cells[2].textContent.toLowerCase();
            const priorityCell = cells[3].textContent.toLowerCase();
            
            const matchesSearch = titleCell.includes(searchText);
            
            let matchesFilter = true;
            if (filterValue === 'active') {
                matchesFilter = statusCell.includes('active');
            } else if (filterValue === 'inactive') {
                matchesFilter = statusCell.includes('inactive');
            } else if (filterValue === 'important') {
                matchesFilter = priorityCell.includes('important');
            }
            
            if (matchesSearch && matchesFilter) {
                rows[i].style.display = '';
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
    
    if (searchInput) searchInput.addEventListener('keyup', filterAnnouncements);
    if (filterSelect) filterSelect.addEventListener('change', filterAnnouncements);
});
</script>

<?php include 'includes/footer.php'; ?>