<?php
require_once("header.php");

// Define db_escape function if it doesn't exist
if (!function_exists('db_escape')) {
    function db_escape($string)
    {
        global $conn;
        if (isset($conn) && is_object($conn)) {
            return mysqli_real_escape_string($conn, $string);
        }
        return addslashes($string);
    }
}

// Get admin data
$admin_id = $_SESSION['sess_admin_login_id'] ?? 0;
$admin_data = array();

if ($admin_id > 0) {
    $result = db_query("SELECT * FROM tbl_admin WHERE admin_id = '$admin_id'");
    if ($result && mysqli_num_rows($result) > 0) {
        $admin_data = mysqli_fetch_array($result);
    }
}

// Handle form submission
if (is_post_back()) {
    $admin_company_name = $_POST['admin_company_name'] ?? '';
    $admin_name = $_POST['admin_name'] ?? '';
    $admin_email = $_POST['admin_email'] ?? '';
    $admin_alt_email = $_POST['admin_alt_email'] ?? '';
    $admin_mobile = $_POST['admin_mobile'] ?? '';
    $admin_phone = $_POST['admin_phone'] ?? '';
    $admin_fax = $_POST['admin_fax'] ?? '';
    $admin_address = $_POST['admin_address'] ?? '';
    $admin_showroom_address = $_POST['admin_showroom_address'] ?? '';
    $admin_city = $_POST['admin_city'] ?? '';
    $admin_state = $_POST['admin_state'] ?? '';
    $admin_country = $_POST['admin_country'] ?? '';
    $admin_zip_code = $_POST['admin_zip_code'] ?? '';
    $admin_website_url = $_POST['admin_website_url'] ?? '';
    $admin_whatsapp_number = $_POST['admin_whatsapp_number'] ?? '';
    $admin_call_now_number = $_POST['admin_call_now_number'] ?? '';

    // Social Media Links
    $admin_facebook_link = $_POST['admin_facebook_link'] ?? '';
    $admin_twitter_link = $_POST['admin_twitter_link'] ?? '';
    $admin_linkedin_link = $_POST['admin_linkedin_link'] ?? '';
    $admin_instagram_link = $_POST['admin_instagram_link'] ?? '';
    $admin_youtube_link = $_POST['admin_youtube_link'] ?? '';
    $admin_pinterest_link = $_POST['admin_pinterest_link'] ?? '';
    $admin_skype_link = $_POST['admin_skype_link'] ?? '';

    // Display options
    $social_media_header = $_POST['social_media_header'] ?? 'No';
    $social_media_footer = $_POST['social_media_footer'] ?? 'No';

    // Handle password change
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Handle favicon upload
    $admin_favicon = $admin_data['admin_favicon'] ?? '';
    if (isset($_FILES['admin_favicon']) && $_FILES['admin_favicon']['error'] == 0) {
        $favicon_ext = pathinfo($_FILES['admin_favicon']['name'], PATHINFO_EXTENSION);
        $admin_favicon = 'favicon_' . time() . '.' . $favicon_ext;
        move_uploaded_file($_FILES['admin_favicon']['tmp_name'], "../uploaded_files/" . $admin_favicon);

        // Delete old favicon if exists
        if (!empty($admin_data['admin_favicon']) && $admin_data['admin_favicon'] != $admin_favicon && file_exists("../uploaded_files/" . $admin_data['admin_favicon'])) {
            @unlink("../uploaded_files/" . $admin_data['admin_favicon']);
        }
    }

    // Validate and update
    $errors = array();

    // Check if email is already taken by other admins
    if (!empty($admin_email)) {
        $email_check = db_query("SELECT admin_id FROM tbl_admin WHERE admin_email = '" . db_escape($admin_email) . "' AND admin_id != '$admin_id'");
        if (mysqli_num_rows($email_check) > 0) {
            $errors[] = "Email address is already registered by another admin.";
        }
    }

    // Password change validation
    if (!empty($current_password) || !empty($new_password) || !empty($confirm_password)) {
        if (empty($current_password)) {
            $errors[] = "Current password is required to change password.";
        } elseif (md5($current_password) != $admin_data['admin_password']) {
            $errors[] = "Current password is incorrect.";
        } elseif (empty($new_password)) {
            $errors[] = "New password is required.";
        } elseif (strlen($new_password) < 6) {
            $errors[] = "New password must be at least 6 characters long.";
        } elseif ($new_password != $confirm_password) {
            $errors[] = "New password and confirm password do not match.";
        }
    }

    if (empty($errors)) {
        // Build SQL query
        $sql = "UPDATE tbl_admin SET 
               admin_company_name = '" . db_escape($admin_company_name) . "',
               admin_name = '" . db_escape($admin_name) . "',
               admin_email = '" . db_escape($admin_email) . "',
               admin_alt_email = '" . db_escape($admin_alt_email) . "',
               admin_mobile = '" . db_escape($admin_mobile) . "',
               admin_phone = '" . db_escape($admin_phone) . "',
               admin_fax = '" . db_escape($admin_fax) . "',
               admin_address = '" . db_escape($admin_address) . "',
               admin_showroom_address = '" . db_escape($admin_showroom_address) . "',
               admin_city = '" . db_escape($admin_city) . "',
               admin_state = '" . db_escape($admin_state) . "',
               admin_country = '" . db_escape($admin_country) . "',
               admin_zip_code = '" . db_escape($admin_zip_code) . "',
               admin_website_url = '" . db_escape($admin_website_url) . "',
               admin_whatsapp_number = '" . db_escape($admin_whatsapp_number) . "',
               admin_call_now_number = '" . db_escape($admin_call_now_number) . "',
               admin_facebook_link = '" . db_escape($admin_facebook_link) . "',
               admin_twitter_link = '" . db_escape($admin_twitter_link) . "',
               admin_linkedin_link = '" . db_escape($admin_linkedin_link) . "',
               admin_instagram_link = '" . db_escape($admin_instagram_link) . "',
               admin_youtube_link = '" . db_escape($admin_youtube_link) . "',
               admin_pinterest_link = '" . db_escape($admin_pinterest_link) . "',
               admin_skype_link = '" . db_escape($admin_skype_link) . "',
               social_media_header = '" . db_escape($social_media_header) . "',
               social_media_footer = '" . db_escape($social_media_footer) . "',
               admin_favicon = '" . db_escape($admin_favicon) . "'";

        // Update password if changed
        if (!empty($new_password)) {
            $hashed_password = md5($new_password);
            $sql .= ", admin_password = '" . db_escape($hashed_password) . "'";
        }

        $sql .= " WHERE admin_id = '$admin_id'";

        $result = db_query($sql);

        if ($result) {
            $_SESSION["msg_success"] = "Profile updated successfully!";
            // Update session name if changed
            if ($admin_name != $_SESSION['sess_admin_name']) {
                $_SESSION['sess_admin_name'] = $admin_name;
            }

            // Refresh admin data
            $result = db_query("SELECT * FROM tbl_admin WHERE admin_id = '$admin_id'");
            if ($result && mysqli_num_rows($result) > 0) {
                $admin_data = mysqli_fetch_array($result);
            }
        } else {
            $_SESSION["msg_error"] = "Error updating profile. Please try again.";
        }
    } else {
        $_SESSION["msg_error"] = implode("<br>", $errors);
    }

    // Redirect to clear POST data
    header("Location: profile.php");
    exit();
}
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="fas fa-user-circle me-2"></i>My Profile
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profile Settings</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Messages -->
    <?php if (isset($_SESSION["msg_success"]) && $_SESSION["msg_success"] != ""): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo htmlspecialchars($_SESSION["msg_success"]); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION["msg_success"]); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION["msg_error"]) && $_SESSION["msg_error"] != ""): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?php echo htmlspecialchars($_SESSION["msg_error"]); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION["msg_error"]); ?>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i>Profile Information</h5>
                </div>
                <div class="card-body">
                    <form method="post" action="" enctype="multipart/form-data">
                        <div class="row">
                            <!-- Left Column - Company Info -->
                            <div class="col-lg-6">
                                <!-- Company Information -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-building me-2"></i>Company Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Company Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="admin_company_name" class="form-control"
                                                value="<?php echo htmlspecialchars($admin_data['admin_company_name'] ?? ''); ?>"
                                                required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Website URL</label>
                                            <input type="url" name="admin_website_url" class="form-control"
                                                value="<?php echo htmlspecialchars($admin_data['admin_website_url'] ?? ''); ?>"
                                                placeholder="https://example.com">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Primary Address</label>
                                            <textarea name="admin_address" class="form-control"
                                                rows="3"><?php echo htmlspecialchars($admin_data['admin_address'] ?? ''); ?></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Showroom Address</label>
                                            <textarea name="admin_showroom_address" class="form-control"
                                                rows="3"><?php echo htmlspecialchars($admin_data['admin_showroom_address'] ?? ''); ?></textarea>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">City</label>
                                                <input type="text" name="admin_city" class="form-control"
                                                    value="<?php echo htmlspecialchars($admin_data['admin_city'] ?? ''); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">State</label>
                                                <input type="text" name="admin_state" class="form-control"
                                                    value="<?php echo htmlspecialchars($admin_data['admin_state'] ?? ''); ?>">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Country</label>
                                                <input type="text" name="admin_country" class="form-control"
                                                    value="<?php echo htmlspecialchars($admin_data['admin_country'] ?? ''); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">ZIP Code</label>
                                                <input type="text" name="admin_zip_code" class="form-control"
                                                    value="<?php echo htmlspecialchars($admin_data['admin_zip_code'] ?? ''); ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Contact Information -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-phone-alt me-2"></i>Contact Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Mobile <span
                                                        class="text-danger">*</span></label>
                                                <input type="tel" name="admin_mobile" class="form-control"
                                                    value="<?php echo htmlspecialchars($admin_data['admin_mobile'] ?? ''); ?>"
                                                    required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Phone</label>
                                                <input type="tel" name="admin_phone" class="form-control"
                                                    value="<?php echo htmlspecialchars($admin_data['admin_phone'] ?? ''); ?>">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Fax</label>
                                                <input type="text" name="admin_fax" class="form-control"
                                                    value="<?php echo htmlspecialchars($admin_data['admin_fax'] ?? ''); ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">WhatsApp Number</label>
                                                <input type="tel" name="admin_whatsapp_number" class="form-control"
                                                    value="<?php echo htmlspecialchars($admin_data['admin_whatsapp_number'] ?? ''); ?>">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Call Now Number</label>
                                            <input type="tel" name="admin_call_now_number" class="form-control"
                                                value="<?php echo htmlspecialchars($admin_data['admin_call_now_number'] ?? ''); ?>">
                                            <div class="form-text">This number will be displayed for quick calls</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column - Admin Info & Social -->
                            <div class="col-lg-6">
                                <!-- Admin Personal Information -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-user me-2"></i>Personal Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Full Name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" name="admin_name" class="form-control"
                                                    value="<?php echo htmlspecialchars($admin_data['admin_name'] ?? ''); ?>"
                                                    required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Username</label>
                                                <input type="text" class="form-control"
                                                    value="<?php echo htmlspecialchars($admin_data['admin_userid'] ?? ''); ?>"
                                                    readonly disabled>
                                                <div class="form-text">Username cannot be changed</div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Primary Email <span
                                                    class="text-danger">*</span></label>
                                            <input type="email" name="admin_email" class="form-control"
                                                value="<?php echo htmlspecialchars($admin_data['admin_email'] ?? ''); ?>"
                                                required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Alternate Email</label>
                                            <input type="email" name="admin_alt_email" class="form-control"
                                                value="<?php echo htmlspecialchars($admin_data['admin_alt_email'] ?? ''); ?>">
                                        </div>
                                    </div>
                                </div>

                                <!-- Favicon Upload -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-image me-2"></i>Website Favicon</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-4 text-center mb-3 mb-md-0">
                                                <?php if (!empty($admin_data['admin_favicon'])): ?>
                                                    <img src="../uploaded_files/<?php echo htmlspecialchars($admin_data['admin_favicon']); ?>"
                                                        class="img-fluid rounded border" style="max-height: 80px;"
                                                        alt="Favicon">
                                                    <div class="small text-muted mt-1">Current Favicon</div>
                                                <?php else: ?>
                                                    <div class="border rounded p-3 text-muted">
                                                        <i class="fas fa-image fa-2x mb-2"></i>
                                                        <div>No favicon</div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-8">
                                                <label class="form-label fw-bold">Upload New Favicon</label>
                                                <input type="file" name="admin_favicon" class="form-control"
                                                    accept=".ico,.png,.jpg,.jpeg">
                                                <div class="form-text">Recommended: 16x16 or 32x32 pixels, .ico format
                                                    preferred</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Social Media Links -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-share-alt me-2"></i>Social Media Links</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Show in Header</label>
                                                <select name="social_media_header" class="form-select">
                                                    <option value="Yes" <?php echo ($admin_data['social_media_header'] ?? '') == 'Yes' ? 'selected' : ''; ?>>Yes</option>
                                                    <option value="No" <?php echo ($admin_data['social_media_header'] ?? '') == 'No' ? 'selected' : ''; ?>>No</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">Show in Footer</label>
                                                <select name="social_media_footer" class="form-select">
                                                    <option value="Yes" <?php echo ($admin_data['social_media_footer'] ?? '') == 'Yes' ? 'selected' : ''; ?>>Yes</option>
                                                    <option value="No" <?php echo ($admin_data['social_media_footer'] ?? '') == 'No' ? 'selected' : ''; ?>>No</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i
                                                    class="fab fa-facebook text-primary me-2"></i>Facebook URL</label>
                                            <input type="url" name="admin_facebook_link" class="form-control"
                                                value="<?php echo htmlspecialchars($admin_data['admin_facebook_link'] ?? ''); ?>"
                                                placeholder="https://facebook.com/yourpage">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i
                                                    class="fab fa-twitter text-info me-2"></i>Twitter URL</label>
                                            <input type="url" name="admin_twitter_link" class="form-control"
                                                value="<?php echo htmlspecialchars($admin_data['admin_twitter_link'] ?? ''); ?>"
                                                placeholder="https://twitter.com/yourprofile">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i
                                                    class="fab fa-linkedin text-primary me-2"></i>LinkedIn URL</label>
                                            <input type="url" name="admin_linkedin_link" class="form-control"
                                                value="<?php echo htmlspecialchars($admin_data['admin_linkedin_link'] ?? ''); ?>"
                                                placeholder="https://linkedin.com/company/yourcompany">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i
                                                    class="fab fa-instagram text-danger me-2"></i>Instagram URL</label>
                                            <input type="url" name="admin_instagram_link" class="form-control"
                                                value="<?php echo htmlspecialchars($admin_data['admin_instagram_link'] ?? ''); ?>"
                                                placeholder="https://instagram.com/yourprofile">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i
                                                    class="fab fa-youtube text-danger me-2"></i>YouTube URL</label>
                                            <input type="url" name="admin_youtube_link" class="form-control"
                                                value="<?php echo htmlspecialchars($admin_data['admin_youtube_link'] ?? ''); ?>"
                                                placeholder="https://youtube.com/yourchannel">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><i
                                                    class="fab fa-pinterest text-danger me-2"></i>Pinterest URL</label>
                                            <input type="url" name="admin_pinterest_link" class="form-control"
                                                value="<?php echo htmlspecialchars($admin_data['admin_pinterest_link'] ?? ''); ?>"
                                                placeholder="https://pinterest.com/yourprofile">
                                        </div>

                                        <div class="mb-0">
                                            <label class="form-label"><i class="fab fa-skype text-info me-2"></i>Skype
                                                ID</label>
                                            <input type="text" name="admin_skype_link" class="form-control"
                                                value="<?php echo htmlspecialchars($admin_data['admin_skype_link'] ?? ''); ?>"
                                                placeholder="your_skype_id">
                                        </div>
                                    </div>
                                </div>

                                <!-- Change Password -->
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-key me-2"></i>Change Password</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Current Password</label>
                                            <input type="password" name="current_password" class="form-control">
                                            <div class="form-text">Leave blank if you don't want to change password
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">New Password</label>
                                            <input type="password" name="new_password" class="form-control">
                                            <div class="form-text">Minimum 6 characters</div>
                                        </div>

                                        <div class="mb-0">
                                            <label class="form-label fw-bold">Confirm New Password</label>
                                            <input type="password" name="confirm_password" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Add form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function (e) {
            const email = document.querySelector('input[name="admin_email"]').value.trim();
            const companyName = document.querySelector('input[name="admin_company_name"]').value.trim();
            const adminName = document.querySelector('input[name="admin_name"]').value.trim();
            const mobile = document.querySelector('input[name="admin_mobile"]').value.trim();

            let errors = [];

            if (!companyName) {
                errors.push('Company name is required');
                document.querySelector('input[name="admin_company_name"]').focus();
            }

            if (!adminName) {
                errors.push('Admin name is required');
            }

            if (!email) {
                errors.push('Email is required');
            } else if (!isValidEmail(email)) {
                errors.push('Please enter a valid email address');
            }

            if (!mobile) {
                errors.push('Mobile number is required');
            }

            // Password validation if any password field is filled
            const currentPass = document.querySelector('input[name="current_password"]').value;
            const newPass = document.querySelector('input[name="new_password"]').value;
            const confirmPass = document.querySelector('input[name="confirm_password"]').value;

            if (currentPass || newPass || confirmPass) {
                if (!currentPass) {
                    errors.push('Current password is required to change password');
                }
                if (newPass && newPass.length < 6) {
                    errors.push('New password must be at least 6 characters long');
                }
                if (newPass !== confirmPass) {
                    errors.push('New password and confirm password do not match');
                }
            }

            if (errors.length > 0) {
                e.preventDefault();
                alert('Please fix the following errors:\n\n' + errors.join('\n'));
            }
        });

        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        // Preview favicon before upload
        const faviconInput = document.querySelector('input[name="admin_favicon"]');
        if (faviconInput) {
            faviconInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    if (!file.type.match('image.*')) {
                        alert('Please select an image file');
                        e.target.value = '';
                        return;
                    }

                    if (file.size > 102400) { // 100KB limit
                        alert('File size should be less than 100KB for favicon');
                        e.target.value = '';
                        return;
                    }

                    // Preview image
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        const previewContainer = document.querySelector('.favicon-preview');
                        if (!previewContainer) {
                            const container = document.createElement('div');
                            container.className = 'favicon-preview mt-2';
                            container.innerHTML = `<img src="${e.target.result}" class="img-thumbnail" style="max-height: 50px;" alt="Preview">`;
                            faviconInput.parentNode.appendChild(container);
                        } else {
                            previewContainer.innerHTML = `<img src="${e.target.result}" class="img-thumbnail" style="max-height: 50px;" alt="Preview">`;
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>

<?php require_once("footer.php"); ?>