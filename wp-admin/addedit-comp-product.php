<?php
require_once("header.php");
require_once('../includes/photoshop.php');

// Initialize variables
$id = isset($_REQUEST['id']) ? trim($_REQUEST['id']) : '0';
$categoryID = isset($_GET['id']) ? trim($_GET['id']) : '0';
$comp_id = isset($_REQUEST['comp_id']) ? $_REQUEST['comp_id'] : '';

// Function for getting file extension
function getExtension($str)
{
  if (empty($str))
    return "";
  $i = strrpos($str, ".");
  if ($i === false)
    return "";
  $l = strlen($str) - $i;
  $ext = substr($str, $i + 1, $l);
  return strtolower($ext);
}

// Check for image deletion
if (isset($_REQUEST['delImage']) && $_REQUEST['delImage'] != "") {
  $delImage = $_REQUEST['delImage'];
  if (file_exists("../uploaded_files/$delImage")) {
    @unlink("../uploaded_files/$delImage");
  }
  $isDel = db_query("UPDATE tbl_products SET image_name='' WHERE id = '$categoryID'");
  header("location:addedit-comp-product.php?id=$categoryID&comp_id=$comp_id");
  exit;
}

// Initialize form variables
$cat_id = $subcat_id = $finalcat_id = $name = $price = $status = 'Active';
$t1 = $t2 = $b1 = $b2 = $description = $meta_title = $meta_description = $meta_keywords = '';
$image_name = '';

// Load existing data
if ($id != '' && $id != '0') {
  $result = db_query("SELECT * FROM tbl_products WHERE id = '$id'");
  if ($result && $line_raw = mysqli_fetch_array($result)) {
    $cat_id = $line_raw['cat_id'] ?? '';
    $subcat_id = $line_raw['subcat_id'] ?? '';
    $finalcat_id = $line_raw['finalcat_id'] ?? '';
    $name = $line_raw['name'] ?? '';
    $price = $line_raw['price'] ?? '';
    $status = $line_raw['status'] ?? 'Active';
    $t1 = $line_raw['t1'] ?? '';
    $t2 = $line_raw['t2'] ?? '';
    $b1 = $line_raw['b1'] ?? '';
    $b2 = $line_raw['b2'] ?? '';
    $description = $line_raw['description'] ?? '';
    $meta_title = $line_raw['meta_title'] ?? '';
    $meta_description = $line_raw['meta_description'] ?? '';
    $meta_keywords = $line_raw['meta_keywords'] ?? '';
    $image_name = $line_raw['image_name'] ?? '';
  }
}

// Handle form submission
if (is_post_back()) {
  // Sanitize inputs
  $cat_id = isset($_REQUEST['cat_id']) ? sanitize_input($_REQUEST['cat_id']) : '';
  $subcat_id = isset($_REQUEST['subcat_id']) ? sanitize_input($_REQUEST['subcat_id']) : '';
  $finalcat_id = isset($_REQUEST['finalcat_id']) ? sanitize_input($_REQUEST['finalcat_id']) : '';
  $name = isset($_REQUEST['name']) ? sanitize_input($_REQUEST['name']) : '';
  $price = isset($_REQUEST['price']) ? sanitize_input($_REQUEST['price']) : '';
  $status = isset($_REQUEST['status']) ? sanitize_input($_REQUEST['status']) : 'Active';
  $t1 = isset($_REQUEST['t1']) ? sanitize_input($_REQUEST['t1']) : '';
  $t2 = isset($_REQUEST['t2']) ? sanitize_input($_REQUEST['t2']) : '';
  $b1 = isset($_REQUEST['b1']) ? sanitize_input($_REQUEST['b1']) : '';
  $b2 = isset($_REQUEST['b2']) ? sanitize_input($_REQUEST['b2']) : '';
  $description = isset($_REQUEST['description']) ? sanitize_input($_REQUEST['description']) : '';
  $meta_title = isset($_REQUEST['meta_title']) ? $_REQUEST['meta_title'] : '';
  $meta_description = isset($_REQUEST['meta_description']) ? $_REQUEST['meta_description'] : '';
  $meta_keywords = isset($_REQUEST['meta_keywords']) ? sanitize_input($_REQUEST['meta_keywords']) : '';

  $curr_date_time = date("Y-m-d H:i:s");
  $imgNAME = "";

  if ($id != '0') {
    // UPDATE EXISTING PRODUCT
    $url = ami_crete_url($name);
    $imgToDel = db_scalar("SELECT image_name FROM tbl_products WHERE id='$id'");
    $imgNAME = $imgToDel;

    // Handle image upload
    if (isset($_FILES["file"]["name"]) && !empty($_FILES["file"]["name"])) {
      $image = $_FILES["file"]["name"];
      if ($image) {
        if (!empty($imgToDel) && file_exists("../uploaded_files/$imgToDel")) {
          @unlink("../uploaded_files/$imgToDel");
        }
        $uploadedfile = $_FILES['file']['tmp_name'];
        $filename = stripslashes($_FILES['file']['name']);
        $extension = getExtension($filename);
        if (!empty($extension) && !empty($uploadedfile)) {
          $imgNAME = substr(md5($url . time() . rand(1, 10)), 0, 14) . "." . $extension;
          move_uploaded_file($_FILES['file']['tmp_name'], "../uploaded_files/$imgNAME");
        }
      }
    }

    $sql = "UPDATE tbl_products SET  
                cat_id = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $cat_id) . "',
                subcat_id = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $subcat_id) . "',
                finalcat_id = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $finalcat_id) . "',      
                name = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $name) . "',
                price = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $price) . "',
                status = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $status) . "',
                t1 = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $t1) . "',
                t2 = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $t2) . "',
                b1 = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $b1) . "',
                b2 = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $b2) . "',
                description = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $description) . "',
                meta_title = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $meta_title) . "',
                meta_description = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $meta_description) . "',
                meta_keywords = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $meta_keywords) . "',
                url = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $url) . "',
                image_name = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $imgNAME) . "',
                created_at = '$curr_date_time'
                WHERE id = '$id'";

    db_query($sql);
    $_SESSION["msg"] = "Product updated successfully!";
    header("Location:addedit-comp-product.php?id=$id&comp_id=$comp_id");
    exit;
  } else {
    // INSERT NEW PRODUCT
    $url = ami_crete_url($name);
    $imgNAME = "";

    // Handle image upload for new product
    if (isset($_FILES["file"]["name"]) && !empty($_FILES["file"]["name"])) {
      $image = $_FILES["file"]["name"];
      if ($image) {
        $uploadedfile = $_FILES['file']['tmp_name'];
        $filename = stripslashes($_FILES['file']['name']);
        $extension = getExtension($filename);
        if (!empty($extension) && !empty($uploadedfile)) {
          $imgNAME = substr(md5($url . time() . rand(1, 10)), 0, 14) . "." . $extension;
          move_uploaded_file($_FILES['file']['tmp_name'], "../uploaded_files/$imgNAME");
        }
      }
    }

    $sql = "INSERT INTO tbl_products SET 
                comp_id = '$comp_id',
                cat_id = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $cat_id) . "',
                subcat_id = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $subcat_id) . "',
                finalcat_id = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $finalcat_id) . "',      
                name = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $name) . "',
                price = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $price) . "',
                status = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $status) . "',
                t1 = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $t1) . "',
                t2 = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $t2) . "',
                b1 = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $b1) . "',
                b2 = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $b2) . "',
                description = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $description) . "',
                meta_title = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $meta_title) . "',
                meta_description = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $meta_description) . "',
                meta_keywords = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $meta_keywords) . "',
                url = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $url) . "',
                product_order_by = '0',
                image_name = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $imgNAME) . "',
                created_at = '$curr_date_time'";

    db_query($sql);
    $new_id = mysqli_insert_id($GLOBALS['dbcon']);
    $_SESSION["msg"] = "Product added successfully!";
    header("Location:addedit-comp-product.php?id=$new_id&comp_id=$comp_id");
    exit;
  }
}
?>

<div class="container-fluid mt-4">
  <!-- Page Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h1 class="h3 mb-0">
        <?php echo $id != '0' ? 'Edit Product' : 'Add New Product'; ?>
      </h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
          <li class="breadcrumb-item"><a
              href="comp_products.php?comp_id=<?php echo htmlspecialchars($comp_id); ?>">Company Products</a></li>
          <li class="breadcrumb-item active" aria-current="page">
            <?php echo $id != '0' ? 'Edit' : 'Add'; ?>
          </li>
        </ol>
      </nav>
    </div>
    <div>
      <a href="comp_products.php?comp_id=<?php echo htmlspecialchars($comp_id); ?>" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Back to Products
      </a>
    </div>
  </div>

  <!-- Success Message -->
  <?php if (isset($_SESSION["msg"]) && $_SESSION["msg"] != "") { ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="fas fa-check-circle me-2"></i>
      <?php echo htmlspecialchars($_SESSION["msg"]); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php
    unset($_SESSION["msg"]);
  } ?>

  <div class="row">
    <div class="col-lg-12">
      <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom">
          <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Product Information</h5>
        </div>
        <div class="card-body">
          <form name="form1" method="post" onsubmit="return formValidation()" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
            <input type="hidden" name="comp_id" value="<?php echo htmlspecialchars($comp_id); ?>">

            <!-- Image Upload Section -->
            <div class="row mb-4">
              <div class="col-lg-3">
                <div class="card">
                  <div class="card-body text-center">
                    <?php if (!empty($image_name)) { ?>
                      <img src="../uploaded_files/<?php echo htmlspecialchars($image_name); ?>"
                        class="img-fluid rounded mb-3" style="max-height: 200px; object-fit: contain;"
                        alt="Product Image">
                      <div class="mt-2">
                        <a href="addedit-comp-product.php?delImage=<?php echo urlencode($image_name); ?>&id=<?php echo htmlspecialchars($id); ?>&comp_id=<?php echo htmlspecialchars($comp_id); ?>"
                          class="btn btn-sm btn-outline-danger"
                          onclick="return confirm('Are you sure you want to remove this image?')">
                          <i class="fas fa-trash-alt me-1"></i>Remove Image
                        </a>
                      </div>
                    <?php } else { ?>
                      <img src="assets/dist/img/no-image.jpg" class="img-fluid rounded mb-3"
                        style="max-height: 200px; object-fit: contain;" alt="No Image">
                    <?php } ?>
                  </div>
                </div>
              </div>
              <div class="col-lg-9">
                <div class="mb-3">
                  <label class="form-label fw-bold">Upload Product Image</label>
                  <input type="file" name="file" id="file" class="form-control" accept="image/*">
                  <div class="form-text">Supported formats: JPG, PNG, GIF. Max size: 2MB</div>
                </div>

                <!-- Basic Information -->
                <div class="row">
                  <div class="col-md-8 mb-3">
                    <label class="form-label fw-bold">Product Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" placeholder="Enter Product Name" name="name" id="name"
                      value="<?php echo htmlspecialchars($name); ?>" required>
                  </div>
                  <div class="col-md-2 mb-3">
                    <label class="form-label fw-bold">Price</label>
                    <input type="text" class="form-control" placeholder="0.00" name="price" id="price"
                      value="<?php echo htmlspecialchars($price); ?>">
                  </div>
                  <div class="col-md-2 mb-3">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select">
                      <option value="Active" <?php if ($status == 'Active')
                        echo 'selected'; ?>>Active</option>
                      <option value="Inactive" <?php if ($status == 'Inactive')
                        echo 'selected'; ?>>Inactive</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <!-- Category Selection -->
            <div class="row mb-4">
              <div class="col-md-4">
                <label class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                <select name="cat_id" id="cat_id" class="form-select" onChange="getSubcat(this.value)" required>
                  <option value="">-- Select Category --</option>
                  <?php
                  $cats = db_query("SELECT * FROM tbl_category WHERE category_status='Active' AND category_parent_id=0");
                  if ($cats) {
                    while ($row = mysqli_fetch_array($cats)) {
                      $selected = ($row['category_id'] == $cat_id) ? 'selected' : '';
                      ?>
                      <option value="<?php echo $row['category_id']; ?>" <?php echo $selected; ?>>
                        <?php echo htmlspecialchars($row['category_name']); ?>
                      </option>
                      <?php
                    }
                  }
                  ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">Sub Category <span class="text-danger">*</span></label>
                <select name="subcat_id" id="subcat_id" class="form-select" onChange="getFinalcat(this.value)" required>
                  <option value="">-- Select Sub Category --</option>
                  <?php
                  if (!empty($cat_id)) {
                    $subcats = db_query("SELECT * FROM tbl_category WHERE category_parent_id='$cat_id'");
                    if ($subcats) {
                      while ($row = mysqli_fetch_array($subcats)) {
                        $selected = ($row['category_id'] == $subcat_id) ? 'selected' : '';
                        ?>
                        <option value="<?php echo $row['category_id']; ?>" <?php echo $selected; ?>>
                          <?php echo htmlspecialchars($row['category_name']); ?>
                        </option>
                        <?php
                      }
                    }
                  }
                  ?>
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">Final Category <span class="text-danger">*</span></label>
                <select name="finalcat_id" id="finalcat_id" class="form-select" required>
                  <option value="">-- Select Final Category --</option>
                  <?php
                  if (!empty($subcat_id)) {
                    $finalcats = db_query("SELECT * FROM tbl_category WHERE category_parent_id='$subcat_id'");
                    if ($finalcats) {
                      while ($row = mysqli_fetch_array($finalcats)) {
                        $selected = ($row['category_id'] == $finalcat_id) ? 'selected' : '';
                        ?>
                        <option value="<?php echo $row['category_id']; ?>" <?php echo $selected; ?>>
                          <?php echo htmlspecialchars($row['category_name']); ?>
                        </option>
                        <?php
                      }
                    }
                  }
                  ?>
                </select>
              </div>
            </div>

            <!-- Additional Fields -->
            <div class="row mb-4">
              <div class="col-md-3">
                <label class="form-label">T1</label>
                <input type="text" class="form-control" placeholder="Enter T1 value" name="t1" id="t1"
                  value="<?php echo htmlspecialchars($t1); ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label">T2</label>
                <input type="text" class="form-control" placeholder="Enter T2 value" name="t2" id="t2"
                  value="<?php echo htmlspecialchars($t2); ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label">B1</label>
                <input type="text" class="form-control" placeholder="Enter B1 value" name="b1" id="b1"
                  value="<?php echo htmlspecialchars($b1); ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label">B2</label>
                <input type="text" class="form-control" placeholder="Enter B2 value" name="b2" id="b2"
                  value="<?php echo htmlspecialchars($b2); ?>">
              </div>
            </div>

            <!-- Description -->
            <div class="mb-4">
              <label class="form-label fw-bold">Product Description</label>
              <textarea class="form-control" rows="6" name="description"
                id="editor1"><?php echo htmlspecialchars($description); ?></textarea>
              <script src="ckeditor/ckeditor.js"></script>
              <script>
                CKEDITOR.replace('editor1', {
                  height: 300
                });
              </script>
            </div>

            <!-- SEO Section -->
            <div class="card border-primary mb-4">
              <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-search me-2"></i>SEO Information</h5>
              </div>
              <div class="card-body">
                <div class="mb-3">
                  <label class="form-label fw-bold">Meta Title</label>
                  <textarea class="form-control" rows="2" name="meta_title" id="meta_title"
                    placeholder="Enter meta title (50-60 characters recommended)"><?php echo htmlspecialchars($meta_title); ?></textarea>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-bold">Meta Description</label>
                  <textarea class="form-control" rows="3" name="meta_description" id="meta_description"
                    placeholder="Enter meta description (150-160 characters recommended)"><?php echo htmlspecialchars($meta_description); ?></textarea>
                </div>
                <div class="mb-0">
                  <label class="form-label fw-bold">Meta Keywords</label>
                  <textarea class="form-control" rows="2" name="meta_keywords" id="meta_keywords"
                    placeholder="Enter comma-separated keywords"><?php echo htmlspecialchars($meta_keywords); ?></textarea>
                </div>
              </div>
            </div>

            <!-- Submit Button -->
            <div class="d-flex justify-content-end gap-2">
              <a href="comp_products.php?comp_id=<?php echo htmlspecialchars($comp_id); ?>"
                class="btn btn-outline-secondary">
                <i class="fas fa-times me-2"></i>Cancel
              </a>
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>
                <?php echo $id != '0' ? 'Update Product' : 'Save Product'; ?>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function getSubcat(catId) {
    if (catId == "") {
      document.getElementById('subcat_id').innerHTML = '<option value="">-- Select Sub Category --</option>';
      document.getElementById('finalcat_id').innerHTML = '<option value="">-- Select Final Category --</option>';
      return;
    }

    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_subcategories.php?cat_id=' + catId, true);
    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
        document.getElementById('subcat_id').innerHTML = xhr.responseText;
        document.getElementById('finalcat_id').innerHTML = '<option value="">-- Select Final Category --</option>';
      }
    };
    xhr.send();
  }

  function getFinalcat(subcatId) {
    if (subcatId == "") {
      document.getElementById('finalcat_id').innerHTML = '<option value="">-- Select Final Category --</option>';
      return;
    }

    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_finalcategories.php?subcat_id=' + subcatId, true);
    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
        document.getElementById('finalcat_id').innerHTML = xhr.responseText;
      }
    };
    xhr.send();
  }

  function formValidation() {
    var cat_id = document.getElementById('cat_id').value;
    var subcat_id = document.getElementById('subcat_id').value;
    var finalcat_id = document.getElementById('finalcat_id').value;
    var name = document.getElementById('name').value.trim();

    if (cat_id == '') {
      alert('Please select a category');
      document.getElementById('cat_id').focus();
      return false;
    }
    if (subcat_id == '') {
      alert('Please select a sub category');
      document.getElementById('subcat_id').focus();
      return false;
    }
    if (finalcat_id == '') {
      alert('Please select a final category');
      document.getElementById('finalcat_id').focus();
      return false;
    }
    if (name == '') {
      alert('Product name is required');
      document.getElementById('name').focus();
      return false;
    }

    return true;
  }

  // Initialize categories on page load
  document.addEventListener('DOMContentLoaded', function () {
    <?php if (!empty($cat_id)): ?>
      getSubcat('<?php echo $cat_id; ?>');
    <?php endif; ?>
    <?php if (!empty($subcat_id)): ?>
      setTimeout(function () {
        getFinalcat('<?php echo $subcat_id; ?>');
      }, 500);
    <?php endif; ?>
  });
</script>

<?php require_once("footer.php"); ?>