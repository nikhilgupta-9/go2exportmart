<?php
require_once("header.php");
require_once('../includes/photoshop.php');
?>
<?php
// Initialize variables
$test_id = isset($_REQUEST['id']) ? trim($_REQUEST['id']) : '0';
$categoryID = isset($_GET['test_id']) ? trim($_GET['test_id']) : '0';

// Function moved to top for PHP 8.2 compatibility
function getExtension($str)
{
   if (empty($str)) {
      return "";
   }
   $i = strrpos($str, ".");
   if ($i === false) {
      return "";
   }
   $l = strlen($str) - $i;
   $ext = substr($str, $i + 1, $l);
   return strtolower($ext);
}

// Check for image deletion
if (isset($_REQUEST['delImage']) && $_REQUEST['delImage'] != "") {
   $delImage = $_REQUEST['delImage'];

   if (file_exists("../test_images/$delImage")) {
      @unlink("../test_images/$delImage");
   }
   if (file_exists("../test_images/thumb/$delImage")) {
      @unlink("../test_images/thumb/$delImage");
   }

   $isDel = db_query("UPDATE tbl_testimonial SET test_image_name='' WHERE test_id = '$categoryID'");
   header("location:add-edit-testimonial.php?id=$categoryID");
   exit;
}

// Initialize form variables
$test_given_by = $test_comp_name = $test_image_name = $test_description = '';
$test_status = 'Active';
$curr_date = date("Y-m-d H:i:s");

// Load existing data
if ($test_id != '' && $test_id != '0') {
   $result = db_query("SELECT * FROM tbl_testimonial WHERE test_id = '$test_id'");
   if ($result && $line_raw = mysqli_fetch_array($result)) {
      $test_given_by = $line_raw['test_given_by'] ?? '';
      $test_comp_name = $line_raw['test_comp_name'] ?? '';
      $test_image_name = $line_raw['test_image_name'] ?? '';
      $test_description = $line_raw['test_description'] ?? '';
      $test_status = $line_raw['test_status'] ?? 'Active';
   }
}

if (is_post_back()) {
   // Sanitize inputs
   $test_given_by = isset($_REQUEST['test_given_by']) ? sanitize_input($_REQUEST['test_given_by']) : '';
   $test_comp_name = isset($_REQUEST['test_comp_name']) ? sanitize_input($_REQUEST['test_comp_name']) : '';
   $test_description = isset($_REQUEST['test_description']) ? sanitize_input($_REQUEST['test_description']) : '';
   $test_status = isset($_REQUEST['test_status']) ? sanitize_input($_REQUEST['test_status']) : 'Active';

   $imgNAME = '';

   if ($test_id != '0') {
      // UPDATE EXISTING TESTIMONIAL
      $category_url = ami_crete_url($test_given_by);

      // Get existing image
      $imgToDel = db_scalar("SELECT test_image_name FROM tbl_testimonial WHERE test_id='$test_id'");
      $imgNAME = $imgToDel;

      // Handle image upload
      if (isset($_FILES["file"]["name"]) && !empty($_FILES["file"]["name"])) {
         $image = $_FILES["file"]["name"];
         $uploadedfile = $_FILES['file']['tmp_name'];

         if ($image && !empty($uploadedfile)) {
            // Delete old images
            if (!empty($imgToDel)) {
               if (file_exists("../test_images/$imgToDel")) {
                  @unlink("../test_images/$imgToDel");
               }
               if (file_exists("../test_images/thumb/$imgToDel")) {
                  @unlink("../test_images/thumb/$imgToDel");
               }
            }

            $filename = stripslashes($_FILES['file']['name']);
            $extension = getExtension($filename);

            if (!empty($extension)) {
               $imgNAME = substr(md5($category_url . time() . rand(1, 10)), 0, 14) . "." . $extension;

               // Move uploaded file
               if (move_uploaded_file($_FILES['file']['tmp_name'], "../test_images/$imgNAME")) {
                  // Create thumbnail using Zebra_Image if class exists
                  if (class_exists('Zebra_Image')) {
                     $image_thumb = new Zebra_Image();
                     $image_thumb->source_path = '../test_images/' . $imgNAME;
                     $image_thumb->target_path = '../test_images/thumb/' . $imgNAME;
                     $image_thumb->resize(75, 75, ZEBRA_IMAGE_BOXED, -1);
                  }
               }
            }
         }
      }

      $sql = "UPDATE tbl_testimonial SET        
                test_given_by = '" . mysqli_real_escape_string($GLOBALS['conn'], $test_given_by) . "',
                test_comp_name = '" . mysqli_real_escape_string($GLOBALS['conn'], $test_comp_name) . "',
                test_image_name = '" . mysqli_real_escape_string($GLOBALS['conn'], $imgNAME) . "',
                test_description = '" . mysqli_real_escape_string($GLOBALS['conn'], $test_description) . "',     
                test_add_date = '$curr_date',
                test_status = '" . mysqli_real_escape_string($GLOBALS['conn'], $test_status) . "'
                WHERE test_id = '$test_id'";

      db_query($sql);
      $_SESSION["msg"] = "Testimonial updated successfully!";
      header("Location:add-edit-testimonial.php?id=$test_id");
      exit;
   } else {
      // INSERT NEW TESTIMONIAL
      $category_url = ami_crete_url($test_given_by);

      // Handle image upload for new testimonial
      if (isset($_FILES["file"]["name"]) && !empty($_FILES["file"]["name"])) {
         $image = $_FILES["file"]["name"];
         $uploadedfile = $_FILES['file']['tmp_name'];

         if ($image && !empty($uploadedfile)) {
            $filename = stripslashes($_FILES['file']['name']);
            $extension = getExtension($filename);

            if (!empty($extension)) {
               $imgNAME = substr(md5($category_url . time() . rand(1, 10)), 0, 14) . "." . $extension;

               // Move uploaded file
               if (move_uploaded_file($_FILES['file']['tmp_name'], "../test_images/$imgNAME")) {
                  // Create thumbnail using Zebra_Image if class exists
                  if (class_exists('Zebra_Image')) {
                     $image_thumb = new Zebra_Image();
                     $image_thumb->source_path = '../test_images/' . $imgNAME;
                     $image_thumb->target_path = '../test_images/thumb/' . $imgNAME;
                     $image_thumb->resize(75, 75, ZEBRA_IMAGE_BOXED, -1);
                  }
               }
            }
         }
      }

      $sql = "INSERT INTO tbl_testimonial SET 
                test_given_by = '" . mysqli_real_escape_string($GLOBALS['conn'], $test_given_by) . "',
                test_comp_name = '" . mysqli_real_escape_string($GLOBALS['conn'], $test_comp_name) . "',
                test_image_name = '" . mysqli_real_escape_string($GLOBALS['conn'], $imgNAME) . "',
                test_description = '" . mysqli_real_escape_string($GLOBALS['conn'], $test_description) . "',     
                test_add_date = '$curr_date',
                test_status = '" . mysqli_real_escape_string($GLOBALS['conn'], $test_status) . "'";

      db_query($sql);
      $new_id = mysqli_insert_id($GLOBALS['conn']);
      $_SESSION["msg"] = "Testimonial added successfully!";
      header("Location:add-edit-testimonial.php?id=$new_id");
      exit;
   }
}
?>

<style>
:root {
    --primary: #2151A0;
    --secondary: #CA8409;
}

/* Image preview styling */
.image-preview-container {
    position: relative;
    display: inline-block;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 3px solid white;
    transition: all 0.3s ease;
}

.image-preview-container:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(33,81,160,0.2);
}

.image-preview {
    width: 180px;
    height: 180px;
    object-fit: cover;
    border-radius: 15px;
}

.image-preview-thumb {
    width: 75px;
    height: 75px;
    object-fit: cover;
    border-radius: 10px;
}

.remove-image-btn {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(220,53,69,0.9);
    color: white;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.3s ease;
    border: 2px solid white;
}

.remove-image-btn:hover {
    background: #dc3545;
    transform: scale(1.1);
    color: white;
}

/* Upload area styling */
.upload-area {
    border: 2px dashed #e9ecef;
    border-radius: 20px;
    padding: 40px 20px;
    text-align: center;
    background: #f8f9fc;
    cursor: pointer;
    transition: all 0.3s ease;
}

.upload-area:hover {
    border-color: var(--primary);
    background: rgba(33,81,160,0.02);
}

.upload-area i {
    font-size: 48px;
    color: var(--secondary);
    margin-bottom: 15px;
}

.upload-area p {
    margin: 0;
    color: #6c757d;
}

.upload-area .browse-text {
    color: var(--primary);
    font-weight: 600;
    text-decoration: underline;
    cursor: pointer;
}

/* Form styling */
.form-control-modern {
    border: 2px solid #e9ecef;
    border-radius: 15px;
    padding: 12px 20px;
    transition: all 0.3s ease;
    background: white;
}

.form-control-modern:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(33,81,160,0.1);
    outline: none;
}

.form-label {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 8px;
    font-size: 14px;
    letter-spacing: 0.3px;
}

.form-label i {
    color: var(--secondary);
    margin-right: 8px;
    font-size: 16px;
}

/* Status toggle */
.status-toggle {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 10px 0;
}

.status-option {
    display: flex;
    align-items: center;
    gap: 8px;
}

.status-option input[type="radio"] {
    width: 18px;
    height: 18px;
    accent-color: var(--primary);
}

/* CKEditor styling */
.ck-editor-container {
    border: 2px solid #e9ecef;
    border-radius: 15px;
    overflow: hidden;
}

.ck.ck-editor__main {
    border: none !important;
}

.ck.ck-editor {
    border: none !important;
}
</style>

<!-- Content Wrapper -->
<div class="content-wrapper bg-light">
    
    <!-- Page Header -->
    <div class="content-header">
        <div class="container-fluid px-4 py-3">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold" style="color: #2151A0;">
                        <i class="fas fa-star mr-2" style="color: #CA8409;"></i>
                        <?php echo ($test_id != '0') ? 'Edit Testimonial' : 'Add New Testimonial'; ?>
                    </h1>
                    <small class="text-muted">
                        <?php echo ($test_id != '0') ? 'Update testimonial information' : 'Create a new client testimonial'; ?>
                    </small>
                </div>
                <div class="col-sm-6">
                    <a href="testimonial-list.php" class="btn float-right" 
                       style="background: white; color: #2151A0; border: 2px solid #2151A0; border-radius: 50px; padding: 8px 25px; font-weight: 600; transition: all 0.3s ease;"
                       onmouseover="this.style.background='#2151A0'; this.style.color='white';"
                       onmouseout="this.style.background='white'; this.style.color='#2151A0';">
                        <i class="fas fa-arrow-left mr-2"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid px-4 pb-4">
            
            <!-- Success Message -->
            <?php if (isset($_SESSION["msg"]) && $_SESSION["msg"] != "") { ?>
                   <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" 
                        style="border-radius: 15px; background: white; border-left: 5px solid #28a745 !important; margin-bottom: 25px;">
                       <button type="button" class="close" data-dismiss="alert">&times;</button>
                       <div class="d-flex align-items-center">
                           <div class="mr-3 bg-success rounded-circle p-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                               <i class="fas fa-check-circle text-white"></i>
                           </div>
                           <div>
                               <strong class="text-success">Success!</strong>
                               <span class="text-dark"><?php echo htmlspecialchars($_SESSION["msg"]); ?></span>
                           </div>
                       </div>
                   </div>
                   <?php unset($_SESSION["msg"]);
            } ?>

            <!-- Main Form Card -->
            <div class="card shadow-sm border-0 rounded-lg">
                <div class="card-body p-5">
                    
                    <form name="form1" method="post" onsubmit="return formValidation()" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($test_id); ?>">
                        
                        <!-- Image Upload Section -->
                        <div class="row mb-5">
                            <div class="col-12">
                                <div class="d-flex align-items-center mb-4">
                                    <div style="background: rgba(202,132,9,0.1); padding: 12px; border-radius: 12px; margin-right: 15px;">
                                        <i class="fas fa-image" style="color: #CA8409; font-size: 24px;"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-1" style="color: #2151A0; font-weight: 700;">Testimonial Image</h4>
                                        <p class="text-muted mb-0">Upload a photo of the client (recommended size: 200x200px)</p>
                                    </div>
                                </div>
                                
                                <div class="row align-items-center">
                                    <div class="col-lg-3 col-md-4 text-center mb-4 mb-md-0">
                                        <?php if (!empty($test_image_name)) { ?>
                                               <div class="image-preview-container">
                                                   <img src="../test_images/<?php echo htmlspecialchars($test_image_name); ?>" 
                                                        class="image-preview" 
                                                        alt="Testimonial Image" />
                                                   <a href="add-edit-testimonial.php?delImage=<?php echo urlencode($test_image_name); ?>&test_id=<?php echo htmlspecialchars($test_id); ?>"
                                                      class="remove-image-btn"
                                                      onclick="return confirm('Are you sure you want to remove this image?')"
                                                      title="Remove Image">
                                                       <i class="fas fa-times"></i>
                                                   </a>
                                               </div>
                                               <?php if (file_exists("../test_images/thumb/" . $test_image_name)) { ?>
                                                      <div class="mt-3">
                                                          <small class="text-muted">Thumbnail:</small>
                                                          <img src="../test_images/thumb/<?php echo htmlspecialchars($test_image_name); ?>" 
                                                               class="image-preview-thumb d-block mx-auto mt-2" 
                                                               alt="Thumbnail" />
                                                      </div>
                                               <?php } ?>
                                        <?php } else { ?>
                                               <div class="image-preview-container">
                                                   <img src="assets/dist/img/no-image.jpg" 
                                                        class="image-preview" 
                                                        alt="No Image" />
                                               </div>
                                        <?php } ?>
                                    </div>
                                    
                                    <div class="col-lg-9 col-md-8">
                                        <div class="upload-area" onclick="document.getElementById('file').click()">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <p class="mb-2">Drag and drop or <span class="browse-text">browse</span> to upload</p>
                                            <p class="text-muted small mb-0">Supported formats: JPG, PNG, GIF (Max 2MB)</p>
                                            <input type="file" name="file" id="file" accept="image/*" style="display: none;" onchange="updateFileName(this)" />
                                            <div id="file-name" class="mt-3 text-primary font-weight-bold"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr style="border-top: 2px dashed #e9ecef; margin: 30px 0;">

                        <!-- Testimonial Details Section -->
                        <div class="row">
                            <div class="col-12 mb-4">
                                <div class="d-flex align-items-center">
                                    <div style="background: rgba(202,132,9,0.1); padding: 12px; border-radius: 12px; margin-right: 15px;">
                                        <i class="fas fa-info-circle" style="color: #CA8409; font-size: 24px;"></i>
                                    </div>
                                    <div>
                                        <h4 class="mb-1" style="color: #2151A0; font-weight: 700;">Testimonial Information</h4>
                                        <p class="text-muted mb-0">Details about the client and their feedback</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-6">
                                <div class="form-group mb-4">
                                    <label class="form-label">
                                        <i class="fas fa-user"></i>
                                        Client Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control form-control-modern" 
                                           placeholder="Enter client name" 
                                           name="test_given_by" id="test_given_by" 
                                           value="<?php echo htmlspecialchars($test_given_by); ?>" 
                                           required>
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group mb-4">
                                    <label class="form-label">
                                        <i class="fas fa-building"></i>
                                        Company Name
                                    </label>
                                    <input type="text" class="form-control form-control-modern" 
                                           placeholder="Enter company name" 
                                           name="test_comp_name" id="test_comp_name" 
                                           value="<?php echo htmlspecialchars($test_comp_name); ?>">
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group mb-4">
                                    <label class="form-label">
                                        <i class="fas fa-quote-right"></i>
                                        Testimonial Description <span class="text-danger">*</span>
                                    </label>
                                    <div class="ck-editor-container">
                                        <textarea class="form-control-modern" name="test_description" 
                                                  id="editor1" rows="5"
                                                  placeholder="Enter testimonial description"><?php echo htmlspecialchars($test_description); ?></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="form-group mb-4">
                                    <label class="form-label">
                                        <i class="fas fa-toggle-on"></i>
                                        Status
                                    </label>
                                    <div class="status-toggle">
                                        <label class="status-option">
                                            <input type="radio" name="test_status" value="Active" 
                                                   <?php echo ($test_status == 'Active') ? 'checked' : ''; ?>>
                                            <span class="badge badge-pill px-3 py-2" 
                                                  style="background: rgba(40,167,69,0.1); color: #28a745; border: 1px solid #28a745;">
                                                <i class="fas fa-circle mr-1" style="font-size: 8px;"></i>
                                                Active
                                            </span>
                                        </label>
                                        <label class="status-option">
                                            <input type="radio" name="test_status" value="Inactive" 
                                                   <?php echo ($test_status == 'Inactive') ? 'checked' : ''; ?>>
                                            <span class="badge badge-pill px-3 py-2" 
                                                  style="background: rgba(220,53,69,0.1); color: #dc3545; border: 1px solid #dc3545;">
                                                <i class="fas fa-circle mr-1" style="font-size: 8px;"></i>
                                                Inactive
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="row mt-5">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn px-5 py-3" 
                                        style="background: linear-gradient(45deg, #2151A0, #1a3e7c); color: white; border-radius: 50px; font-weight: 600; font-size: 16px; border: none; box-shadow: 0 8px 20px rgba(33,81,160,0.2); transition: all 0.3s ease;">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <?php echo ($test_id != '0') ? 'Update Testimonial' : 'Save Testimonial'; ?>
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </button>
                                
                                <?php if ($test_id != '0') { ?>
                                       <a href="testimonial-list.php?action=delete&id=<?php echo $test_id; ?>" 
                                          class="btn px-5 py-3 ml-3"
                                          style="background: white; color: #dc3545; border: 2px solid #dc3545; border-radius: 50px; font-weight: 600; font-size: 16px; transition: all 0.3s ease;"
                                          onclick="return confirm('Are you sure you want to delete this testimonial? This action cannot be undone.')"
                                          onmouseover="this.style.background='#dc3545'; this.style.color='white';"
                                          onmouseout="this.style.background='white'; this.style.color='#dc3545';">
                                           <i class="fas fa-trash mr-2"></i> Delete
                                       </a>
                                <?php } ?>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
// CKEditor initialization
CKEDITOR.replace('editor1', {
    height: 200,
    toolbar: [
        { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
        { name: 'paragraph', items: ['NumberedList', 'BulletedList', 'Blockquote'] },
        { name: 'styles', items: ['Format', 'FontSize'] },
        { name: 'colors', items: ['TextColor', 'BGColor'] },
        { name: 'insert', items: ['Image', 'Table', 'HorizontalRule'] },
        { name: 'tools', items: ['Maximize'] }
    ],
    removeButtons: 'Source,Save,NewPage,Preview,Print,Templates',
    removePlugins: 'elementspath',
    resize_enabled: true,
    resize_dir: 'vertical',
    enterMode: CKEDITOR.ENTER_BR,
    shiftEnterMode: CKEDITOR.ENTER_P,
    autoParagraph: false
});

// Form validation
function formValidation() {
    var test_given_by = document.getElementById('test_given_by').value;
    var editorContent = CKEDITOR.instances.editor1.getData();
    var file = document.getElementById('file').value;
    
    if (test_given_by.trim() == '') {
        showNotification('Please enter client name', 'warning');
        document.getElementById('test_given_by').focus();
        return false;
    }
    
    if (editorContent.trim() == '') {
        showNotification('Please enter testimonial description', 'warning');
        CKEDITOR.instances.editor1.focus();
        return false;
    }
    
    // For new records, check if file is uploaded
    <?php if ($test_id == '0') { ?>
           if (file.trim() == '') {
               showNotification('Please upload an image for the testimonial', 'warning');
               return false;
           }
        
           // Check file extension
           var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
           if (!allowedExtensions.exec(file)) {
               showNotification('Please upload valid image file (JPG, PNG, GIF)', 'error');
               return false;
           }
    <?php } ?>
    
    return true;
}

// Show filename when selected
function updateFileName(input) {
    var fileName = input.files[0] ? input.files[0].name : '';
    var fileNameDisplay = document.getElementById('file-name');
    
    if (fileName) {
        fileNameDisplay.innerHTML = '<i class="fas fa-check-circle mr-2" style="color: #28a745;"></i>Selected: ' + fileName;
        fileNameDisplay.style.color = '#28a745';
    } else {
        fileNameDisplay.innerHTML = '';
    }
}

// Notification function
function showNotification(message, type) {
    // You can implement a toast notification here
    alert(message);
}

// Image preview before upload
document.getElementById('file').addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (file) {
        var reader = new FileReader();
        reader.onload = function(e) {
            // Optional: Show preview in a modal or temporary preview
            console.log('Image loaded');
        }
        reader.readAsDataURL(file);
    }
});

// Input focus effects
document.querySelectorAll('.form-control-modern').forEach(input => {
    input.addEventListener('focus', function() {
        this.style.borderColor = '#2151A0';
        this.style.boxShadow = '0 0 0 4px rgba(33,81,160,0.1)';
    });
    
    input.addEventListener('blur', function() {
        this.style.borderColor = '#e9ecef';
        this.style.boxShadow = 'none';
    });
});
</script>

<?php require_once("footer.php"); ?>