<?php
require_once("header.php");
require_once('../includes/photoshop.php');

// Initialize variables with null coalescing operator
$subCatID = trim($_REQUEST['subCatID'] ?? '');
$category_id = trim($_REQUEST['id'] ?? '');
$categoryID = trim($_GET['category_id'] ?? '');

// Initialize variables from database
$category_name = $category_description = $category_meta_title = $category_meta_description = $category_meta_keywords = $category_status = '';
$category_image_name = $category_inner_banner = $category_video_name = '';

// Handle image deletion
if (!empty($_REQUEST['delImage'] ?? '')) {
   $delImage = mysqli_real_escape_string($GLOBALS['dbcon'], $_REQUEST['delImage']);
   $categoryID_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $categoryID);
   $isDel = db_query("UPDATE tbl_category SET category_image_name = '' WHERE category_id = '$categoryID_safe'");
   if (file_exists("../uploaded_files/$delImage")) {
      unlink("../uploaded_files/$delImage");
   }
   header("Location: addedit-subcategory.php?id=$categoryID&subCatID=$subCatID");
   exit;
}

// Handle banner deletion
if (!empty($_REQUEST['delImage_banner'] ?? '')) {
   $delImageBanner = mysqli_real_escape_string($GLOBALS['dbcon'], $_REQUEST['delImage_banner']);
   $categoryID_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $categoryID);
   $isDel_banner = db_query("UPDATE tbl_category SET category_inner_banner = '' WHERE category_id = '$categoryID_safe'");
   if (file_exists("../uploaded_files/$delImageBanner")) {
      unlink("../uploaded_files/$delImageBanner");
   }
   header("Location: addedit-subcategory.php?id=$categoryID&subCatID=$subCatID");
   exit;
}

// Handle video deletion
if (!empty($_REQUEST['delVideo'] ?? '')) {
   $delVideo = mysqli_real_escape_string($GLOBALS['dbcon'], $_REQUEST['delVideo']);
   $categoryID_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $categoryID);
   $isDel = db_query("UPDATE tbl_category SET category_video_name = '' WHERE category_id = '$categoryID_safe'");
   $videoPath = "../uploaded_files/video/$delVideo";
   if (file_exists($videoPath)) {
      unlink($videoPath);
   }
   header("Location: addedit-subcategory.php?id=$categoryID&subCatID=$subCatID");
   exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   // Sanitize inputs
   $category_name = sanitize_input($_POST['category_name'] ?? '');
   $category_description = sanitize_input($_POST['category_description'] ?? '');
   $category_meta_title = sanitize_input($_POST['category_meta_title'] ?? '');
   $category_meta_description = sanitize_input($_POST['category_meta_description'] ?? '');
   $category_meta_keywords = sanitize_input($_POST['category_meta_keywords'] ?? '');
   $category_status = sanitize_input($_POST['category_status'] ?? 'Active');

   // Escape inputs for SQL
   $category_name_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_name);
   $category_description_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_description);
   $category_meta_title_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_meta_title);
   $category_meta_description_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_meta_description);
   $category_meta_keywords_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_meta_keywords);
   $category_status_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_status);

   // Function to get image extension
   function getExtension(string $str): string
   {
      $i = strrpos($str, ".");
      if ($i === false) {
         return "";
      }
      return strtolower(substr($str, $i + 1));
   }

   // Determine if we're updating or inserting
   $isUpdate = (!empty($category_id) && $category_id !== '0');

   // Get current timestamp
   $currentDate = date('Y-m-d H:i:s');
   $category_url = ami_crete_url($category_name);
   $category_url_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_url);

   // Initialize file variables
   $imgNAME = '';
   $imgNAME_banner = '';
   $video = '';

   // Handle image upload
   if (isset($_FILES['file']['error']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
      $filename = $_FILES['file']['name'];
      $extension = getExtension($filename);
      $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

      if (in_array($extension, $allowedTypes, true)) {
         // Delete old image if updating
         if ($isUpdate) {
            $category_id_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_id);
            $result = db_query("SELECT category_image_name FROM tbl_category WHERE category_id = '$category_id_safe'");
            if ($row = mysqli_fetch_assoc($result)) {
               $oldImage = $row['category_image_name'] ?? '';
               if (!empty($oldImage) && file_exists("../uploaded_files/$oldImage")) {
                  unlink("../uploaded_files/$oldImage");
               }
            }
         }

         // Generate new image name
         $imgNAME = substr(md5($category_url . time() . random_int(1, 10)), 0, 14) . "." . $extension;
         $uploadPath = "../uploaded_files/$imgNAME";

         // Move uploaded file
         if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadPath)) {
            // Resize image using Zebra_Image
            try {
               $image = new Zebra_Image();
               $image->source_path = $uploadPath;
               $image->resize(255, 170, ZEBRA_IMAGE_BOXED, -1);
            } catch (Exception $e) {
               error_log("Image resize error: " . $e->getMessage());
            }
         }
      } else {
         $_SESSION["msg"] = "Invalid image format. Allowed: JPG, PNG, GIF, WebP";
         $_SESSION["type"] = "error";
      }
   } elseif ($isUpdate) {
      // Keep existing image if not uploading new one
      $category_id_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_id);
      $result = db_query("SELECT category_image_name FROM tbl_category WHERE category_id = '$category_id_safe'");
      if ($row = mysqli_fetch_assoc($result)) {
         $imgNAME = $row['category_image_name'] ?? '';
      }
   }

   $imgNAME_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $imgNAME);

   // Handle banner image
   if (isset($_FILES['category_inner_banner']['error']) && $_FILES['category_inner_banner']['error'] === UPLOAD_ERR_OK) {
      $bannerName = $_FILES['category_inner_banner']['name'];
      $bannerExtension = getExtension($bannerName);
      $allowedBannerTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

      if (in_array($bannerExtension, $allowedBannerTypes, true)) {
         // Delete old banner if updating
         if ($isUpdate) {
            $category_id_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_id);
            $result = db_query("SELECT category_inner_banner FROM tbl_category WHERE category_id = '$category_id_safe'");
            if ($row = mysqli_fetch_assoc($result)) {
               $oldBanner = $row['category_inner_banner'] ?? '';
               if (!empty($oldBanner) && file_exists("../uploaded_files/$oldBanner")) {
                  unlink("../uploaded_files/$oldBanner");
               }
            }
         }

         // Generate new banner name
         $imgNAME_banner = random_int(1000, 5000) . "." . $bannerExtension;
         move_uploaded_file($_FILES['category_inner_banner']['tmp_name'], "../uploaded_files/$imgNAME_banner");
      }
   } elseif ($isUpdate) {
      // Keep existing banner if not uploading new one
      $category_id_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_id);
      $result = db_query("SELECT category_inner_banner FROM tbl_category WHERE category_id = '$category_id_safe'");
      if ($row = mysqli_fetch_assoc($result)) {
         $imgNAME_banner = $row['category_inner_banner'] ?? '';
      }
   }

   $imgNAME_banner_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $imgNAME_banner);

   // Handle video upload
   if (isset($_FILES['category_video_name']['error']) && $_FILES['category_video_name']['error'] === UPLOAD_ERR_OK) {
      $videoFile = $_FILES['category_video_name'];
      $videoTmpPath = $videoFile['tmp_name'];

      // Check MIME type
      $finfo = finfo_open(FILEINFO_MIME_TYPE);
      $videoType = finfo_file($finfo, $videoTmpPath);
      finfo_close($finfo);

      $allowedVideoTypes = ['video/mp4', 'video/webm', 'video/ogg'];

      if (in_array($videoType, $allowedVideoTypes, true)) {
         // Delete old video if updating
         if ($isUpdate) {
            $category_id_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_id);
            $result = db_query("SELECT category_video_name FROM tbl_category WHERE category_id = '$category_id_safe'");
            if ($row = mysqli_fetch_assoc($result)) {
               $oldVideo = $row['category_video_name'] ?? '';
               if (!empty($oldVideo) && file_exists("../uploaded_files/video/$oldVideo")) {
                  unlink("../uploaded_files/video/$oldVideo");
               }
            }
         }

         // Generate new video name
         $videoExtension = explode('/', $videoType)[1];
         $video = random_int(1000, 5000) . '.' . $videoExtension;
         move_uploaded_file($videoTmpPath, "../uploaded_files/video/$video");
      }
   } elseif ($isUpdate) {
      // Keep existing video if not uploading new one
      $category_id_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_id);
      $result = db_query("SELECT category_video_name FROM tbl_category WHERE category_id = '$category_id_safe'");
      if ($row = mysqli_fetch_assoc($result)) {
         $video = $row['category_video_name'] ?? '';
      }
   }

   $video_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $video);

   // Check for duplicate category name
   if ($isUpdate) {
      $category_id_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_id);
      $dupliDataCount = db_scalar(
         "SELECT COUNT(*) FROM tbl_category WHERE category_name = '$category_name_safe' AND category_id != '$category_id_safe'"
      );
   } else {
      $dupliDataCount = db_scalar(
         "SELECT COUNT(*) FROM tbl_category WHERE category_name = '$category_name_safe'"
      );
   }

   if ($dupliDataCount == 0) {
      if ($isUpdate) {
         // Update existing category
         $category_id_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_id);
         $sql = "UPDATE tbl_category SET 
                    category_name = '$category_name_safe',
                    category_image_name = '$imgNAME_safe',
                    category_inner_banner = '$imgNAME_banner_safe',
                    category_video_name = '$video_safe',
                    cat_type = 'subcat',
                    category_description = '$category_description_safe',
                    category_meta_title = '$category_meta_title_safe',
                    category_meta_description = '$category_meta_description_safe',
                    category_meta_keywords = '$category_meta_keywords_safe',
                    category_is_product = 'No',
                    category_url = '$category_url_safe',
                    category_add_date = '$currentDate',
                    category_status = '$category_status_safe'
                    WHERE category_id = '$category_id_safe'";

         db_query($sql);
         $_SESSION["msg"] = "Category Updated Successfully!";
      } else {
         // Insert new category
         $subCatID_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $subCatID);
         $sql = "INSERT INTO tbl_category SET 
                    category_name = '$category_name_safe',
                    category_parent_id = '$subCatID_safe',
                    category_image_name = '$imgNAME_safe',
                    category_inner_banner = '$imgNAME_banner_safe',
                    category_video_name = '$video_safe',
                    cat_type = 'subcat',
                    category_description = '$category_description_safe',
                    category_meta_title = '$category_meta_title_safe',
                    category_meta_description = '$category_meta_description_safe',
                    category_meta_keywords = '$category_meta_keywords_safe',
                    category_is_product = 'No',
                    category_order_by = 0,
                    category_url = '$category_url_safe',
                    category_add_date = '$currentDate',
                    category_status = '$category_status_safe'";

         db_query($sql);
         $_SESSION["msg"] = "Category added successfully!";
      }
   } else {
      $_SESSION["msg"] = "Sorry! Category name already exists";
      $_SESSION["type"] = "error";
   }

   header("Location: addedit-subcategory.php?id=$category_id&subCatID=$subCatID");
   exit;
}

// Fetch category data if editing
if (!empty($category_id) && $category_id !== '0') {
   $category_id_safe = mysqli_real_escape_string($GLOBALS['dbcon'], $category_id);
   $result = db_query("SELECT * FROM tbl_category WHERE category_id = '$category_id_safe'");
   if ($line_raw = mysqli_fetch_assoc($result)) {
      // Extract variables from result
      $category_name = $line_raw['category_name'] ?? '';
      $category_description = $line_raw['category_description'] ?? '';
      $category_meta_title = $line_raw['category_meta_title'] ?? '';
      $category_meta_description = $line_raw['category_meta_description'] ?? '';
      $category_meta_keywords = $line_raw['category_meta_keywords'] ?? '';
      $category_status = $line_raw['category_status'] ?? 'Active';
      $category_image_name = $line_raw['category_image_name'] ?? '';
      $category_inner_banner = $line_raw['category_inner_banner'] ?? '';
      $category_video_name = $line_raw['category_video_name'] ?? '';
   }
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
   <!-- Content Header (Page header) -->
   <section class="content-header">
      <div class="header-icon"></div>
      <div class="header-title">
         <h1><br></h1>
         <small><br></small>

         <a href="subcat_list.php?catID=<?= htmlspecialchars($subCatID) ?>">
            <button id="btn-go-back" type="button" class="btn btn-labeled btn-inverse m-b-5 pull-right">
               <span class="btn-label"><i class="fa fa-chevron-circle-left"></i></span>Go Back
            </button>
         </a>
      </div>
   </section>

   <!-- Main content -->
   <script src="ckeditor/ckeditor.js"></script>
   <section class="content">
      <?php if (!empty($_SESSION["msg"]) && empty($_SESSION["type"])): ?>
         <div class="alert alert-success alert-dismissable fade in text-center"
            style="background-color:#dff0d8;border:none; color:#000;margin:10px 0 10px 0">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            <strong>Success!&nbsp;&nbsp;&nbsp;</strong> <?= htmlspecialchars($_SESSION["msg"]) ?>
         </div>
         <?php unset($_SESSION["msg"]); ?>
      <?php elseif (!empty($_SESSION["msg"]) && ($_SESSION["type"] ?? '') === "error"): ?>
         <div class="alert alert-danger alert-dismissable fade in text-center"
            style="background-color:#F32013;border:none; color:white;margin:10px 0 10px 0">
            <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
            <strong>Error!&nbsp;&nbsp;&nbsp;</strong> <?= htmlspecialchars($_SESSION["msg"]) ?>
         </div>
         <?php
         unset($_SESSION["msg"]);
         unset($_SESSION["type"]);
         ?>
      <?php endif; ?>

      <div class="row">
         <!-- Form controls -->
         <div class="col-sm-12">
            <div class="panel panel-bd lobidrag" data-edit-title='false' data-close='false' data-reload='false'>
               <div class="panel-body">
                  <form name="form1" method="post" onsubmit="return formValidation()" enctype="multipart/form-data"
                     class="col-sm-12">
                     <div class="row">
                        <!-- Category Image -->
                        <div class="form-group col-lg-2">
                           <label>Category Image</label>
                           <?php if (!empty($category_image_name)): ?>
                              <img
                                 src="http://go2exportmart.com/uploaded_files/<?= htmlspecialchars($category_image_name) ?>"
                                 class="form-control" style="width:150px;height:150px" />
                           <?php else: ?>
                              <img src="assets/dist/img/no-image.jpg" class="form-control"
                                 style="width:100%;height:auto" />
                           <?php endif; ?>

                           <?php if (!empty($category_image_name)): ?>
                              <div class="col-lg-12">
                                 <a href="addedit-subcategory.php?delImage=<?= htmlspecialchars($category_image_name) ?>&category_id=<?= htmlspecialchars($category_id) ?>&subCatID=<?= htmlspecialchars($subCatID) ?>"
                                    style="font-weight:600;margin-left:15px;text-decoration:underline">Remove Image</a>
                              </div>
                           <?php endif; ?>
                        </div>

                        <div class="form-group col-lg-3" style="padding-top:100px">
                           <input type="file" name="file" id="file"
                              accept="image/jpeg,image/png,image/gif,image/webp" />
                        </div>

                        <!-- Category Inner Banner -->
                        <div class="form-group col-lg-5">
                           <label>Category Inner Banner</label>
                           <?php if (!empty($category_inner_banner)): ?>
                              <img
                                 src="<?= SITE_MAIN_PATH ?>uploaded_files/<?= htmlspecialchars($category_inner_banner) ?>"
                                 class="form-control" style="width:100%;height:auto" />
                           <?php else: ?>
                              <img src="assets/dist/img/no-banner.png" class="form-control" style="width:100%" />
                           <?php endif; ?>

                           <?php if (!empty($category_inner_banner)): ?>
                              <div class="col-lg-12">
                                 <a href="addedit-subcategory.php?delImage_banner=<?= htmlspecialchars($category_inner_banner) ?>&category_id=<?= htmlspecialchars($category_id) ?>&subCatID=<?= htmlspecialchars($subCatID) ?>"
                                    style="font-weight:600;margin-left:15px;text-decoration:underline">Remove Banner</a>
                              </div>
                           <?php endif; ?>
                        </div>

                        <div class="form-group col-lg-2" style="padding-top:100px">
                           <span style="color: red;font-weight: bold;">Size must be: 498 x 328</span><br>
                           <input type="file" name="category_inner_banner" id="category_inner_banner"
                              accept="image/jpeg,image/png,image/gif,image/webp" />
                        </div>

                        <!-- Category Name -->
                        <div class="form-group col-lg-10">
                           <label>Category Name</label>
                           <input type="text" class="form-control" placeholder="Enter Name" name="category_name"
                              id="category_name" value="<?= htmlspecialchars($category_name) ?>" required>
                        </div>

                        <!-- Status -->
                        <div class="form-group col-lg-2">
                           <label>Status</label>
                           <select name="category_status" class="form-control">
                              <option value="Active" <?= $category_status === 'Active' ? 'selected="selected"' : '' ?>>
                                 Active</option>
                              <option value="Inactive" <?= $category_status === 'Inactive' ? 'selected="selected"' : '' ?>>
                                 Inactive</option>
                           </select>
                        </div>

                        <!-- Category Description -->
                        <div class="form-group col-lg-12 mt-2">
                           <label>Category Description</label>
                           <textarea class="form-control" name="category_description" rows="3"
                              id="editor1"><?= htmlspecialchars($category_description) ?></textarea>
                        </div>

                        <script>
                           CKEDITOR.replace('editor1');
                        </script>

                        <!-- SEO Section -->
                        <div class="col-lg-12" style="padding:0;background-color:#e8f1f3;margin:20px 0 50px 0">
                           <div class="btn-group" id="buttonexport">
                              <a href="#">
                                 <h4 style="color:#000;font-weight:600;padding:5px">SEO Related Information</h4>
                              </a>
                           </div>
                        </div>

                        <!-- Meta Title -->
                        <div class="form-group col-lg-12 mt-2">
                           <label>Category Meta Title</label>
                           <textarea class="form-control" rows="3" name="category_meta_title" id="category_meta_title"
                              placeholder="Enter category meta title here"><?= htmlspecialchars($category_meta_title) ?></textarea>
                        </div>

                        <!-- Meta Description -->
                        <div class="form-group col-lg-12 mt-2">
                           <label>Category Meta Description</label>
                           <textarea class="form-control" rows="3" placeholder="Enter category meta description here"
                              name="category_meta_description"
                              id="category_meta_description"><?= htmlspecialchars($category_meta_description) ?></textarea>
                        </div>

                        <!-- Meta Keywords -->
                        <div class="form-group col-lg-12 mt-2">
                           <label>Category Meta Keyword</label>
                           <textarea class="form-control" rows="3" name="category_meta_keywords"
                              placeholder="Enter category meta keywords here"
                              id="category_meta_keywords"><?= htmlspecialchars($category_meta_keywords) ?></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="col-lg-12 reset-button mt-3">
                           <button type="submit" class="btn btn-add btn-outline-primary">Submit</button>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- /.content -->
</div>
<?php require_once("footer.php"); ?>