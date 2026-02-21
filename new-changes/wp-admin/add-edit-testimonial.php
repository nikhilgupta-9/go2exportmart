<?php
require_once("header.php");
require_once('../includes/photoshop.php');
?>
<style>
   .v-middle {
      vertical-align: middle !important;
   }
</style>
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

                     // Resize to thumbnail
                     if (!$image_thumb->resize(75, 75, ZEBRA_IMAGE_BOXED, -1)) {
                        // Handle error if needed
                        error_log("Thumbnail creation failed: " . $image_thumb->error);
                     }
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
      $imgNAME = '';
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

                     // Resize to thumbnail
                     if (!$image_thumb->resize(75, 75, ZEBRA_IMAGE_BOXED, -1)) {
                        // Handle error if needed
                        error_log("Thumbnail creation failed: " . $image_thumb->error);
                     }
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

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
   <!-- Content Header (Page header) -->
   <section class="content-header">
      <div class="header-icon">
      </div>
      <div class="header-title">
         <h1><br></h1>
         <small><br></small>

         <a href="testimonial-list.php">
            <button id="btn-go-back" type="button" class="btn btn-labeled btn-inverse m-b-5 pull-right">
               <span class="btn-label"><i class="fa fa-chevron-circle-left"></i></span>Go Back
            </button>
         </a>
      </div>
   </section>

   <!-- Main content -->
   <script src="../ckeditor/ckeditor.js"></script>
   <section class="content">
      <?php if (isset($_SESSION["msg"]) && $_SESSION["msg"] != "") { ?>
         <div class="alert alert-success alert-dismissable fade in text-center"
            style="background-color:#dff0d8;border:none; color:#000;margin:10px 0 10px 0">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            <strong>Success!&nbsp;&nbsp;&nbsp;</strong> <?php echo htmlspecialchars($_SESSION["msg"]); ?>
         </div>
         <?php
         unset($_SESSION["msg"]);
      } ?>

      <div class="row">
         <!-- Form controls -->
         <div class="col-sm-12">
            <div class="panel panel-bd lobidrag" data-edit-title='false' data-close='false' data-reload='false'>
               <div class="panel-heading">
                  <div class="btn-group" id="buttonexport">
                     <a href="#">
                        <h4>General Information</h4>
                     </a>
                  </div>
               </div>
               <div class="panel-body">
                  <form name="form1" method="post" onsubmit="return formValidation()" enctype="multipart/form-data"
                     class="col-sm-12">
                     <input type="hidden" name="id" value="<?php echo htmlspecialchars($test_id); ?>">

                     <div class="form-group col-lg-3">
                        <label>Testimonial Image</label>
                        <?php if (!empty($test_image_name)) { ?>
                           <img src="../test_images/<?php echo htmlspecialchars($test_image_name); ?>" class="form-control"
                              style="width:150px;height:150px" alt="Testimonial Image" />
                        <?php } else { ?>
                           <img src="assets/dist/img/no-image.jpg" class="form-control" style="width:120px;height:150px"
                              alt="No Image" />
                        <?php } ?>

                        <?php if (!empty($test_image_name)) { ?>
                           <div class="col-lg-12">
                              <a href="add-edit-testimonial.php?delImage=<?php echo urlencode($test_image_name); ?>&test_id=<?php echo htmlspecialchars($test_id); ?>"
                                 style="font-weight:600;margin-left:15px;text-decoration:underline"
                                 onclick="return confirm('Are you sure you want to remove this image?')">
                                 Remove Image
                              </a>
                           </div>
                        <?php } ?>
                     </div>

                     <div class="form-group col-lg-9" style="padding-top:100px">
                        <input type="file" name="file" id="file" accept="image/*" />
                     </div>

                     <div class="clearfix"></div>

                     <div class="form-group col-lg-6">
                        <label>Given By</label>
                        <input type="text" class="form-control" placeholder="Enter Name" name="test_given_by"
                           id="test_given_by" value="<?php echo htmlspecialchars($test_given_by); ?>" required>
                     </div>

                     <div class="form-group col-lg-6">
                        <label>Company Name</label>
                        <input type="text" class="form-control" placeholder="Enter company name" name="test_comp_name"
                           id="test_comp_name" value="<?php echo htmlspecialchars($test_comp_name); ?>">
                     </div>

                     <div class="form-group col-lg-12">
                        <label>Testimonial Description</label>
                        <textarea class="form-control" name="test_description" rows="3"
                           placeholder="Enter testimonial description" id="test_description"
                           style="width:98%"><?php echo htmlspecialchars($test_description); ?></textarea>
                     </div>

                     <div class="form-group col-lg-3">
                        <label>Status</label>
                        <select name="test_status" class="form-control">
                           <option value="Active" <?php if ($test_status == 'Active')
                              echo 'selected'; ?>>Active</option>
                           <option value="Inactive" <?php if ($test_status == 'Inactive')
                              echo 'selected'; ?>>Inactive
                           </option>
                        </select>
                     </div>

                     <div class="col-lg-12 reset-button">
                        <button type="submit" class="btn btn-add">
                           <?php echo ($test_id != '0') ? 'Update' : 'Submit'; ?>
                        </button>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>

<script>
   function formValidation() {
      var test_given_by = document.getElementById('test_given_by').value;
      var file = document.getElementById('file').value;

      if (test_given_by.trim() == '') {
         alert('Name is required');
         return false;
      }

      // For new records, check if file is uploaded
      <?php if ($test_id == '0') { ?>
         if (file.trim() == '') {
            alert('Please upload an image for the testimonial');
            return false;
         }
      <?php } ?>

      return true;
   }
</script>

<?php require_once("footer.php"); ?>