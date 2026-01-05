<?php
require_once 'config/database.php';
require_once 'includes/auth-check.php';

// Only allow admins
if ($user['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

// Handle senior citizen registration
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register_senior'])) {
        $firstName = trim($_POST['first_name']);
        $lastName = trim($_POST['last_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $birthdate = $_POST['birthdate'];
        $address = trim($_POST['address']);
        $emergencyContact = trim($_POST['emergency_contact']);
        $emergencyPhone = trim($_POST['emergency_phone']);
        $medicalInfo = trim($_POST['medical_info']);
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];
        
        // Get client IP address
        $ipAddress = $_POST['ip_add'];
        
        // Validate age (must be 60 or older)
        $today = new DateTime();
        $birthDate = new DateTime($birthdate);
        $age = $today->diff($birthDate)->y;
        
        // Validate passwords match
        if ($password !== $confirmPassword) {
            $error = "Passwords do not match";
        } else {
            try {
                // Hash the password
                $hashedPassword = $password;
                
                // Insert into database
                $stmt = $pdo->prepare("INSERT INTO senior_citizens 
                    (first_name, last_name, email, phone, birthdate, address, 
                     emergency_contact, emergency_phone, medical_info, ip_address, 
                     registered_by, username, password) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                $stmt->execute([
                    $firstName, $lastName, $email, $phone, $birthdate, $address,
                    $emergencyContact, $emergencyPhone, $medicalInfo, $ipAddress, 
                    $user['id'], $username, $hashedPassword
                ]);
                
                // Log activity
                $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
                $stmt->execute([$user['id'], 'register_senior', "Registered senior: " . $firstName . " " . $lastName]);
                
                $_SESSION['message'] = "Senior citizen registered successfully";
                
                // Redirect to prevent form resubmission
                header("Location: seniors.php");
                exit();
                
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    if (strpos($e->getMessage(), 'username') !== false) {
                        $error = "Username already exists in our system";
                    } else {
                        $error = "Email already exists in our system";
                    }
                } else {
                    $error = "Error registering senior citizen: " . $e->getMessage();
                }
            }
        }
    }
    
    // Handle update senior citizen
    if (isset($_POST['update_senior'])) {
        $id = $_POST['senior_id'];
        $firstName = trim($_POST['first_name']);
        $lastName = trim($_POST['last_name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $birthdate = $_POST['birthdate'];
        $address = trim($_POST['address']);
        $emergencyContact = trim($_POST['emergency_contact']);
        $emergencyPhone = trim($_POST['emergency_phone']);
        $medicalInfo = trim($_POST['medical_info']);
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        
        // Validate age (must be 60 or older)
        $today = new DateTime();
        $birthDate = new DateTime($birthdate);
        $age = $today->diff($birthDate)->y;
        
        if ($age < 60) {
            $error = "Senior citizen must be 60 years or older";
        } else {
            try {
                // Prepare the base query
                $query = "UPDATE senior_citizens 
                    SET first_name = ?, last_name = ?, email = ?, phone = ?, birthdate = ?, 
                    address = ?, emergency_contact = ?, emergency_phone = ?, medical_info = ?, username = ?";
                
                $params = [
                    $firstName, $lastName, $email, $phone, $birthdate, $address,
                    $emergencyContact, $emergencyPhone, $medicalInfo, $username, $id
                ];
                
                // Add password to query if provided
                if (!empty($password)) {
                    $hashedPassword = $password;
                    $query .= ", password = ?";
                    $params[] = $hashedPassword;
                }
                
                // Complete the query
                $query .= " WHERE id = ?";
                
                // Update database
                $stmt = $pdo->prepare($query);
                $stmt->execute($params);
                
                // Log activity
                $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
                $stmt->execute([$user['id'], 'update_senior', "Updated senior: " . $firstName . " " . $lastName]);
                
                $_SESSION['message'] = "Senior citizen updated successfully";
                
                // Redirect to prevent form resubmission
                header("Location: seniors.php");
                exit();
                
            } catch (PDOException $e) {
                if ($e->getCode() == 23000) {
                    if (strpos($e->getMessage(), 'username') !== false) {
                        $error = "Username already exists in our system";
                    } else {
                        $error = "Email already exists in our system";
                    }
                } else {
                    $error = "Error updating senior citizen: " . $e->getMessage();
                }
            }
        }
    }
    
    // Handle delete senior citizen
    if (isset($_POST['delete_senior'])) {
        $id = $_POST['senior_id'];
        
        try {
            // Get senior info for logging
            $stmt = $pdo->prepare("SELECT first_name, last_name FROM senior_citizens WHERE id = ?");
            $stmt->execute([$id]);
            $senior = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Delete from database
            $stmt = $pdo->prepare("DELETE FROM senior_citizens WHERE id = ?");
            $stmt->execute([$id]);
            
            // Log activity
            $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)");
            $stmt->execute([$user['id'], 'delete_senior', "Deleted senior: " . $senior['first_name'] . " " . $senior['last_name']]);
            
            $_SESSION['message'] = "Senior citizen deleted successfully";
            
            // Redirect to prevent form resubmission
            header("Location: seniors.php");
            exit();
            
        } catch (PDOException $e) {
            $error = "Error deleting senior citizen: " . $e->getMessage();
        }
    }
}

// Get all senior citizens
$stmt = $pdo->query("SELECT sc.*, u.username as registered_by_name 
                     FROM senior_citizens sc 
                     LEFT JOIN users u ON sc.registered_by = u.id 
                     ORDER BY sc.registered_at DESC");
$seniors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <h1 class="h2">Senior Citizen Registration</h1>
            
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-success mt-3"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger mt-3"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Register New Senior Citizen</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" id="registerForm">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="first_name" class="form-label">First Name *</label>
                                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="last_name" class="form-label">Last Name *</label>
                                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div style="display: none">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="email" name="email" >
                                </div>
                                
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" >
                                </div>
                                
                                <div class="mb-3">
                                    <label for="birthdate" class="form-label">Date of Birth *</label>
                                    <input type="date" class="form-control" id="birthdate" name="birthdate"  
                                           max="<?php echo date('Y-m-d', strtotime('-60 years')); ?>">
                                    <div class="form-text">Must be 60 years or older</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="address" class="form-label">Address *</label>
                                    <textarea class="form-control" id="address" name="address" rows="2" ></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="emergency_contact" class="form-label">Emergency Contact Name *</label>
                                            <input type="text" class="form-control" id="emergency_contact" name="emergency_contact" >
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="emergency_phone" class="form-label">Emergency Contact Phone *</label>
                                            <input type="tel" class="form-control" id="emergency_phone" name="emergency_phone">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="medical_info" class="form-label">Medical Information</label>
                                    <textarea class="form-control" id="medical_info" name="medical_info" rows="3"></textarea>
                                    <div class="form-text">Any important medical conditions, allergies, or medications</div>
                                </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="username" class="form-label">Username *</label>
                                            <input type="text" class="form-control" id="username" name="username" required>
                                            <div class="form-text">For system login</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password *</label>
                                            <input type="password" class="form-control" id="password" name="password" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Confirm Password *</label>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                    <div class="invalid-feedback" id="password-feedback">Passwords do not match</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">IP Address</label>
                                    <input name="ip_add" type="text" class="form-control" value="">
                                </div>
                                
                                <button type="submit" name="register_senior" class="btn btn-primary">Register Senior Citizen</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Registered Senior Citizens</h5>
                            <span class="badge bg-primary"><?php echo count($seniors); ?> records</span>
                        </div>
                        <div class="card-body">
                            <?php if (count($seniors) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Username</th>
                                            <!-- <th>Email & Contact</th>
                                            <th>Age</th> -->
                                            <th>IP Address</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($seniors as $senior): 
                                            $birthDate = new DateTime($senior['birthdate']);
                                            $today = new DateTime();
                                            $age = $today->diff($birthDate)->y;
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold"><?php echo htmlspecialchars($senior['first_name'] . ' ' . $senior['last_name']); ?></div>
                                                <small class="text-muted">ID: <?php echo $senior['id']; ?></small>
                                            </td>
                                            <td><?php echo htmlspecialchars($senior['username']); ?></td>
                                            <!-- <td>
                                                <div><?php echo htmlspecialchars($senior['email']); ?></div>
                                                <small><?php echo htmlspecialchars($senior['phone']); ?></small>
                                            </td>
                                            <td><?php echo $age; ?></td> -->
                                            <td><?php echo htmlspecialchars($senior['ip_address']); ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <!-- <button type="button" class="btn btn-outline-primary edit-senior" 
                                                            data-bs-toggle="modal" data-bs-target="#editSeniorModal"
                                                            data-id="<?php echo $senior['id']; ?>"
                                                            data-firstname="<?php echo htmlspecialchars($senior['first_name']); ?>"
                                                            data-lastname="<?php echo htmlspecialchars($senior['last_name']); ?>"
                                                            data-email="<?php echo htmlspecialchars($senior['email']); ?>"
                                                            data-phone="<?php echo htmlspecialchars($senior['phone']); ?>"
                                                            data-birthdate="<?php echo $senior['birthdate']; ?>"
                                                            data-address="<?php echo htmlspecialchars($senior['address']); ?>"
                                                            data-emergencycontact="<?php echo htmlspecialchars($senior['emergency_contact']); ?>"
                                                            data-emergencyphone="<?php echo htmlspecialchars($senior['emergency_phone']); ?>"
                                                            data-medicalinfo="<?php echo htmlspecialchars($senior['medical_info']); ?>"
                                                            data-username="<?php echo htmlspecialchars($senior['username']); ?>">
                                                        Edit
                                                    </button> -->
                                                    <button type="button" class="btn btn-outline-danger delete-senior" 
                                                            data-bs-toggle="modal" data-bs-target="#deleteSeniorModal"
                                                            data-id="<?php echo $senior['id']; ?>"
                                                            data-name="<?php echo htmlspecialchars($senior['first_name'] . ' ' . $senior['last_name']); ?>">
                                                        Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                                <p class="text-muted text-center py-4">No senior citizens registered yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Senior Modal -->
<div class="modal fade" id="editSeniorModal" tabindex="-1" aria-labelledby="editSeniorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSeniorModalLabel">Edit Senior Citizen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="editSeniorForm">
                <div class="modal-body">
                    <input type="hidden" name="senior_id" id="edit_senior_id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_first_name" class="form-label">First Name *</label>
                                <input type="text" class="form-control" id="edit_first_name" name="first_name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_last_name" class="form-label">Last Name *</label>
                                <input type="text" class="form-control" id="edit_last_name" name="last_name" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_email" class="form-label">Email Address *</label>
                        <input type="email" class="form-control" id="edit_email" name="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_phone" class="form-label">Phone Number *</label>
                        <input type="tel" class="form-control" id="edit_phone" name="phone" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_birthdate" class="form-label">Date of Birth *</label>
                        <input type="date" class="form-control" id="edit_birthdate" name="birthdate" required 
                               max="<?php echo date('Y-m-d', strtotime('-60 years')); ?>">
                        <div class="form-text">Must be 60 years or older</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_address" class="form-label">Address *</label>
                        <textarea class="form-control" id="edit_address" name="address" rows="2" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_emergency_contact" class="form-label">Emergency Contact Name *</label>
                                <input type="text" class="form-control" id="edit_emergency_contact" name="emergency_contact" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_emergency_phone" class="form-label">Emergency Contact Phone *</label>
                                <input type="tel" class="form-control" id="edit_emergency_phone" name="emergency_phone" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_medical_info" class="form-label">Medical Information</label>
                        <textarea class="form-control" id="edit_medical_info" name="medical_info" rows="3"></textarea>
                        <div class="form-text">Any important medical conditions, allergies, or medications</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_username" class="form-label">Username *</label>
                                <input type="text" class="form-control" id="edit_username" name="username" required>
                                <div class="form-text">For system login</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="edit_password" name="password">
                                <div class="form-text">Leave blank to keep current password</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_senior" class="btn btn-primary">Update Senior</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteSeniorModal" tabindex="-1" aria-labelledby="deleteSeniorModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteSeniorModalLabel">Confirm Deletion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="deleteSeniorForm">
                <input type="hidden" name="senior_id" id="delete_senior_id">
                <div class="modal-body">
                    <p>Are you sure you want to delete the following senior citizen?</p>
                    <div class="alert alert-danger">
                        <strong id="delete_senior_name"></strong>
                    </div>
                    <p class="text-danger">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="delete_senior" class="btn btn-danger">Delete Senior</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// JavaScript to handle modal data population and password validation
document.addEventListener('DOMContentLoaded', function() {
    // Edit modal handling
    var editSeniorModal = document.getElementById('editSeniorModal');
    editSeniorModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        
        document.getElementById('edit_senior_id').value = button.getAttribute('data-id');
        document.getElementById('edit_first_name').value = button.getAttribute('data-firstname');
        document.getElementById('edit_last_name').value = button.getAttribute('data-lastname');
        document.getElementById('edit_email').value = button.getAttribute('data-email');
        document.getElementById('edit_phone').value = button.getAttribute('data-phone');
        document.getElementById('edit_birthdate').value = button.getAttribute('data-birthdate');
        document.getElementById('edit_address').value = button.getAttribute('data-address');
        document.getElementById('edit_emergency_contact').value = button.getAttribute('data-emergencycontact');
        document.getElementById('edit_emergency_phone').value = button.getAttribute('data-emergencyphone');
        document.getElementById('edit_medical_info').value = button.getAttribute('data-medicalinfo');
        document.getElementById('edit_username').value = button.getAttribute('data-username');
    });
    
    // Delete modal handling
    var deleteSeniorModal = document.getElementById('deleteSeniorModal');
    deleteSeniorModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        
        document.getElementById('delete_senior_id').value = button.getAttribute('data-id');
        document.getElementById('delete_senior_name').textContent = button.getAttribute('data-name');
    });
    
    // Password confirmation validation
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const passwordFeedback = document.getElementById('password-feedback');
    const registerForm = document.getElementById('registerForm');
    
    function validatePassword() {
        if (password.value !== confirmPassword.value) {
            confirmPassword.setCustomValidity("Passwords do not match");
            confirmPassword.classList.add('is-invalid');
            return false;
        } else {
            confirmPassword.setCustomValidity("");
            confirmPassword.classList.remove('is-invalid');
            return true;
        }
    }
    
    password.addEventListener('input', validatePassword);
    confirmPassword.addEventListener('input', validatePassword);
    
    registerForm.addEventListener('submit', function(event) {
        if (!validatePassword()) {
            event.preventDefault();
            event.stopPropagation();
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>