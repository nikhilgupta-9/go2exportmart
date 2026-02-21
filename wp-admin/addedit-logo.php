<?php
require_once("header.php");
// require_once("left-nav.php");

// Define db_escape function if it doesn't exist
if (!function_exists('db_escape')) {
   function db_escape($string)
   {
      global $conn; // Assuming $conn is your database connection
      if (isset($conn) && is_object($conn)) {
         return mysqli_real_escape_string($conn, $string);
      }
      // Fallback if $conn is not available
      return addslashes($string);
   }
}

// Initialize variables
$headerID = $_REQUEST['edit_header_id'] ?? '';
$logo_title = $_REQUEST['logo_title'] ?? '';
$logo_status = $_REQUEST['logo_status'] ?? 'Active';
$header_id = '';

// Extract existing data if editing
$header_logo = '';
$header_status = 'Active';

// For security, always escape user inputs
$escaped_header_id = db_escape($header_id);
$escaped_headerID = db_escape($headerID);
$escaped_logo_status = db_escape($logo_status);

if (isset($_REQUEST['delImage']) && $_REQUEST['delImage'] != "") {
   $header_id = $_REQUEST['header_id'] ?? $headerID;
   $escaped_header_id = db_escape($header_id);
   $isDel = db_query("UPDATE tbl_header SET header_logo='' WHERE header_id = '$escaped_header_id'");
   if (file_exists("../header_files/" . $_REQUEST['delImage'])) {
      unlink("../header_files/" . $_REQUEST['delImage']);
   }
   header("location:addedit-logo.php?edit_header_id=" . urlencode($header_id));
   exit;
}

if (is_post_back()) {
   $headerID = $_POST['edit_header_id'] ?? $headerID;
   $logo_status = $_POST['logo_status'] ?? 'Active';

   // Escape inputs
   $escaped_headerID = db_escape($headerID);
   $escaped_logo_status = db_escape($logo_status);

   if (!empty($headerID)) {
      // Update existing logo
      if (isset($_FILES['header_logo']) && $_FILES['header_logo']['name'] != "") {
         // Delete old image
         $DelImg = db_scalar("SELECT header_logo FROM tbl_header WHERE header_id='$escaped_headerID'");
         if ($DelImg && file_exists("../header_files/" . $DelImg)) {
            unlink("../header_files/" . $DelImg);
         }

         // Upload new image
         $rand = rand(100, 10000);
         $original_name = $_FILES['header_logo']['name'];
         $sanitized_name = preg_replace('/[^a-zA-Z0-9._-]/', '', $original_name); // Sanitize filename
         $file_name = $rand . '_' . $sanitized_name;
         $target_path = "../header_files/" . $file_name;

         // Validate file type
         $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
         $file_type = $_FILES['header_logo']['type'];

         if (!in_array($file_type, $allowed_types)) {
            $_SESSION["msg"] = "Error: Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.";
            header("Location: addedit-logo.php?edit_header_id=" . urlencode($headerID));
            exit;
         }

         // Validate file size (max 2MB)
         $max_size = 2 * 1024 * 1024; // 2MB
         if ($_FILES['header_logo']['size'] > $max_size) {
            $_SESSION["msg"] = "Error: File size exceeds 2MB limit.";
            header("Location: addedit-logo.php?edit_header_id=" . urlencode($headerID));
            exit;
         }

         if (move_uploaded_file($_FILES['header_logo']['tmp_name'], $target_path)) {
            $escaped_file_name = db_escape($file_name);
            $sql = "UPDATE tbl_header SET 
                        header_logo = '$escaped_file_name',
                        header_status = '$escaped_logo_status',
                        header_add_date = NOW()
                        WHERE header_id = '$escaped_headerID'";
            $_SESSION["msg"] = "Selected logo is updated successfully.";
         } else {
            $_SESSION["msg"] = "Error uploading file.";
         }
      } else {
         // Update without changing image
         $sql = "UPDATE tbl_header SET 
                    header_status = '$escaped_logo_status',
                    header_add_date = NOW()
                    WHERE header_id = '$escaped_headerID'";
         $_SESSION["msg"] = "Selected logo is updated successfully.";
      }
   } else {
      // Insert new logo
      if (isset($_FILES['header_logo']) && $_FILES['header_logo']['name'] != "") {
         $rand = rand(100, 10000);
         $original_name = $_FILES['header_logo']['name'];
         $sanitized_name = preg_replace('/[^a-zA-Z0-9._-]/', '', $original_name);
         $file_name = $rand . '_' . $sanitized_name;
         $target_path = "../header_files/" . $file_name;

         // Validate file type
         $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
         $file_type = $_FILES['header_logo']['type'];

         if (!in_array($file_type, $allowed_types)) {
            $_SESSION["msg"] = "Error: Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.";
            header("Location: addedit-logo.php");
            exit;
         }

         // Validate file size
         $max_size = 2 * 1024 * 1024;
         if ($_FILES['header_logo']['size'] > $max_size) {
            $_SESSION["msg"] = "Error: File size exceeds 2MB limit.";
            header("Location: addedit-logo.php");
            exit;
         }

         if (move_uploaded_file($_FILES['header_logo']['tmp_name'], $target_path)) {
            $escaped_file_name = db_escape($file_name);
            $sql = "INSERT INTO tbl_header SET 
                        header_logo = '$escaped_file_name',
                        header_status = '$escaped_logo_status',
                        header_add_date = NOW()";
            $_SESSION["msg"] = "Logo added successfully.";
         } else {
            $_SESSION["msg"] = "Error uploading file.";
         }
      } else {
         $_SESSION["msg"] = "Please select a logo image.";
         $sql = "";
      }
   }

   if (!empty($sql)) {
      db_query($sql);
   }

   header("Location: manage-logo.php");
   exit;
}

// Fetch existing data for editing
if ($headerID != '') {
   $escaped_headerID = db_escape($headerID);
   $result = db_query("SELECT * FROM tbl_header WHERE header_id = '$escaped_headerID'");
   if ($line_raw = mysqli_fetch_array($result)) {
      $header_logo = $line_raw['header_logo'] ?? '';
      $header_status = $line_raw['header_status'] ?? 'Active';
      $header_id = $line_raw['header_id'] ?? '';
   }
}
?>

<style>
   /* Custom Styles for Logo Management */
   .admin-card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      background: #fff;
   }

   .admin-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.12);
   }

   .card-header-custom {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-radius: 12px 12px 0 0 !important;
      padding: 1.5rem 1.5rem;
      border-bottom: none;
   }

   .card-header-custom h4 {
      margin: 0;
      font-weight: 600;
      font-size: 1.25rem;
   }

   .btn-back {
      background: #f8f9fa;
      border: 2px solid #e9ecef;
      color: #495057;
      font-weight: 500;
      padding: 0.5rem 1.5rem;
      border-radius: 8px;
      transition: all 0.3s ease;
   }

   .btn-back:hover {
      background: #e9ecef;
      border-color: #dee2e6;
      color: #212529;
      transform: translateX(-2px);
   }

   .btn-back i {
      margin-right: 8px;
   }

   .btn-update {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      color: white;
      font-weight: 500;
      padding: 0.75rem 2rem;
      border-radius: 8px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
   }

   .btn-update:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
      color: white;
   }

   .form-label-custom {
      font-weight: 600;
      color: #495057;
      margin-bottom: 0.5rem;
      font-size: 0.95rem;
   }

   .form-control-custom {
      border: 2px solid #e9ecef;
      border-radius: 8px;
      padding: 0.75rem 1rem;
      transition: all 0.3s ease;
   }

   .form-control-custom:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
   }

   .image-preview-container {
      border: 2px dashed #dee2e6;
      border-radius: 12px;
      padding: 1.5rem;
      background: #f8f9fa;
      transition: all 0.3s ease;
   }

   .image-preview-container:hover {
      border-color: #667eea;
      background: #f0f2ff;
   }

   .image-preview {
      max-width: 100%;
      height: auto;
      border-radius: 8px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
   }

   .no-image-placeholder {
      color: #6c757d;
      font-style: italic;
      text-align: center;
      padding: 2rem;
      background: #f8f9fa;
      border-radius: 8px;
   }

   .file-input-wrapper {
      position: relative;
      overflow: hidden;
      display: inline-block;
   }

   .file-input-wrapper input[type=file] {
      position: absolute;
      left: 0;
      top: 0;
      opacity: 0;
      width: 100%;
      height: 100%;
      cursor: pointer;
   }

   .file-input-label {
      display: inline-block;
      padding: 0.75rem 1.5rem;
      background: #f8f9fa;
      border: 2px dashed #dee2e6;
      border-radius: 8px;
      color: #495057;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s ease;
      width: 100%;
      text-align: center;
   }

   .file-input-label:hover {
      background: #e9ecef;
      border-color: #667eea;
      color: #667eea;
   }

   .file-input-label i {
      margin-right: 8px;
   }

   .status-badge {
      display: inline-block;
      padding: 0.35rem 0.75rem;
      border-radius: 20px;
      font-size: 0.875rem;
      font-weight: 500;
   }

   .status-active {
      background: #d4edda;
      color: #155724;
   }

   .status-inactive {
      background: #f8d7da;
      color: #721c24;
   }

   .alert-container {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 1050;
      min-width: 300px;
   }

   .page-title {
      color: #2d3748;
      font-weight: 700;
      margin-bottom: 0.5rem;
   }

   .page-subtitle {
      color: #718096;
      font-size: 0.95rem;
   }

   .action-buttons {
      display: flex;
      gap: 10px;
      align-items: center;
   }

   .upload-hint {
      font-size: 0.85rem;
      color: #6c757d;
      margin-top: 0.25rem;
   }
</style>

<!-- Content Wrapper -->
<div class="content-wrapper">
   <!-- Content Header -->
   <section class="content-header">
      <div class="container-fluid">
         <div class="row align-items-center mb-4">
            <div class="col-md-8">
               <div class="d-flex align-items-center">
                  <div class="header-icon me-3">
                     <i class="fas fa-image text-primary" style="font-size: 1.5rem;"></i>
                  </div>
                  <div>
                     <h1 class="page-title mb-1"><?php echo empty($headerID) ? 'Add New Logo' : 'Edit Logo'; ?></h1>
                     <p class="page-subtitle mb-0">Manage your website logo and branding</p>
                  </div>
               </div>
            </div>
            <div class="col-md-4">
               <div class="action-buttons justify-content-end">
                  <a href="manage-logo.php" class="btn btn-back">
                     <i class="fas fa-arrow-left me-2"></i>Back to List
                  </a>
               </div>
            </div>
         </div>
      </div>
   </section>

   <!-- Main content -->
   <section class="content">
      <div class="container-fluid">
         <?php if (isset($_SESSION['msg'])): ?>
               <div class="alert-container">
                  <div class="alert alert-success alert-dismissible fade show shadow" role="alert">
                     <?php echo htmlspecialchars($_SESSION['msg']);
                     unset($_SESSION['msg']); ?>
                     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
               </div>
         <?php endif; ?>

         <div class="row justify-content-center">
            <div class="col-lg-10">
               <div class="admin-card">
                  <div class="card-header card-header-custom">
                     <h4><i class="fas fa-image me-2"></i>Logo Details</h4>
                  </div>
                  <div class="card-body p-4">
                     <form name="form1" method="post" onsubmit="return formValidation()" enctype="multipart/form-data">
                        <input type="hidden" name="edit_header_id" value="<?php echo htmlspecialchars($headerID); ?>">

                        <div class="row">
                           <!-- Image Preview -->
                           <div class="col-lg-5 mb-4">
                              <div class="image-preview-container h-100 d-flex flex-column">
                                 <label class="form-label-custom mb-3">Current Logo</label>
                                 <?php if (!empty($header_logo) && file_exists("../header_files/" . $header_logo)): ?>
                                       <div class="flex-grow-1 d-flex align-items-center justify-content-center">
                                          <img src="../header_files/<?php echo htmlspecialchars($header_logo); ?>"
                                             alt="Current Logo" class="img-fluid image-preview">
                                       </div>
                                       <div class="mt-3 text-center">
                                          <span class="status-badge status-<?php echo strtolower($header_status); ?>">
                                             <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i>
                                             <?php echo htmlspecialchars($header_status); ?>
                                          </span>
                                       </div>
                                 <?php else: ?>
                                       <div class="flex-grow-1 d-flex flex-column align-items-center justify-content-center">
                                          <i class="fas fa-image fa-4x text-muted mb-3"></i>
                                          <p class="no-image-placeholder">No logo uploaded yet</p>
                                       </div>
                                 <?php endif; ?>
                              </div>
                           </div>

                           <!-- Form Controls -->
                           <div class="col-lg-7">
                              <!-- File Upload -->
                              <div class="mb-4">
                                 <label class="form-label-custom">Upload New Logo</label>
                                 <div class="file-input-wrapper">
                                    <input class="form-control-custom d-none" type="file" name="header_logo"
                                       id="header_logo" accept="image/*" />
                                    <label for="header_logo" class="file-input-label">
                                       <i class="fas fa-cloud-upload-alt me-2"></i>
                                       <span id="file-name">Choose Logo File</span>
                                    </label>
                                 </div>
                                 <div class="upload-hint">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Recommended: PNG with transparent background, Max size: 2MB
                                 </div>
                              </div>

                              <!-- Status -->
                              <div class="mb-4">
                                 <label class="form-label-custom">Status</label>
                                 <select name="logo_status" class="form-select form-control-custom">
                                    <option value="Active" <?php echo ($header_status == 'Active') ? 'selected' : ''; ?>>
                                       Active</option>
                                    <option value="Inactive" <?php echo ($header_status == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                                 </select>
                                 <small class="text-muted">Set to "Inactive" to temporarily hide this logo</small>
                              </div>

                              <!-- Action Buttons -->
                              <div class="mt-5 pt-3 border-top">
                                 <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                       <?php if (!empty($header_logo)): ?>
                                             <a href="?delImage=<?php echo urlencode($header_logo); ?>&edit_header_id=<?php echo urlencode($headerID); ?>&header_id=<?php echo urlencode($header_id); ?>"
                                                class="btn btn-outline-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this logo?');">
                                                <i class="fas fa-trash-alt me-1"></i>Delete Logo
                                             </a>
                                       <?php endif; ?>
                                    </div>
                                    <div>
                                       <button type="submit" class="btn btn-update">
                                          <i class="fas fa-save me-2"></i>
                                          <?php echo empty($headerID) ? 'Add Logo' : 'Update Logo'; ?>
                                       </button>
                                    </div>
                                 </div>
                              </div>

                              <!-- Additional Information -->
                              <div class="mt-4 p-3 bg-light rounded">
                                 <h6 class="mb-2"><i class="fas fa-lightbulb me-2 text-warning"></i>Best Practices</h6>
                                 <ul class="mb-0" style="font-size: 0.875rem;">
                                    <li>Use high-quality logo with transparent background (PNG format)</li>
                                    <li>Optimal dimensions: 200px × 80px</li>
                                    <li>Keep file size under 100KB for faster loading</li>
                                    <li>Maintain brand colors and consistency</li>
                                 </ul>
                              </div>
                           </div>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>

<?php require_once("footer.php"); ?>

<script>
   function formValidation() {
      var fileInput = document.getElementById('header_logo');
      var maxSize = 2 * 1024 * 1024; // 2MB in bytes

      if (fileInput.files.length > 0) {
         var file = fileInput.files[0];

         // Check file size
         if (file.size > maxSize) {
            Swal.fire({
               icon: 'error',
               title: 'File Too Large',
               text: 'File size exceeds 2MB limit. Please choose a smaller file.',
               confirmButtonColor: '#667eea'
            });
            return false;
         }

         // Check file type
         var validExtensions = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
         if (!validExtensions.includes(file.type)) {
            Swal.fire({
               icon: 'error',
               title: 'Invalid File Type',
               text: 'Please upload only JPG, PNG, GIF, or WebP images.',
               confirmButtonColor: '#667eea'
            });
            return false;
         }
      }

      return true;
   }

   // File name display
   document.getElementById('header_logo').addEventListener('change', function (e) {
      var fileName = e.target.files[0] ? e.target.files[0].name : 'Choose Logo File';
      document.getElementById('file-name').textContent = fileName;
   });

   // Auto-hide alerts
   setTimeout(function () {
      var alerts = document.querySelectorAll('.alert');
      alerts.forEach(function (alert) {
         var bsAlert = new bootstrap.Alert(alert);
         bsAlert.close();
      });
   }, 5000);
</script>

<?php if (isset($_SESSION['msg'])): ?>
      <script>
         // Show success message with SweetAlert if available
         if (typeof Swal !== 'undefined') {
            Swal.fire({
               icon: 'success',
               title: 'Success',
               text: '<?php echo addslashes($_SESSION["msg"]); ?>',
               timer: 3000,
               showConfirmButton: false
            });
         }
      </script>
      <?php
      unset($_SESSION['msg']);
endif;
?>