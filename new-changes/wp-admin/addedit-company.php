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
// Initialize variables to avoid undefined warnings
$id = isset($_REQUEST['id']) ? trim($_REQUEST['id']) : '0';
$categoryID = isset($_GET['id']) ? trim($_GET['id']) : '0';

// Function declarations moved to top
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

// Check for image deletion requests
if (isset($_REQUEST['delImage']) && $_REQUEST['delImage'] != "") {
  $delImage = $_REQUEST['delImage'];
  if (file_exists("../company_logo/$delImage")) {
    @unlink("../company_logo/$delImage");
  }
  $isDel = db_query("UPDATE tbl_companies SET comp_logo='' WHERE id = '$categoryID'");
  header("location:addedit-company.php?id=$categoryID");
  exit;
}

if (isset($_REQUEST['delImage_banner']) && $_REQUEST['delImage_banner'] != "") {
  $delImage = $_REQUEST['delImage_banner'];
  if (file_exists("../company_logo/$delImage")) {
    @unlink("../company_logo/$delImage");
  }
  $isDel_banner = db_query("UPDATE tbl_companies SET banner='' WHERE id = '$categoryID'");
  header("location:addedit-company.php?id=$categoryID");
  exit;
}

if (isset($_REQUEST['delImage_banner_sec']) && $_REQUEST['delImage_banner_sec'] != "") {
  $delImage = $_REQUEST['delImage_banner_sec'];
  if (file_exists("../company_logo/$delImage")) {
    @unlink("../company_logo/$delImage");
  }
  $isDel_banner = db_query("UPDATE tbl_companies SET banner_sec='' WHERE id = '$categoryID'");
  header("location:addedit-company.php?id=$categoryID");
  exit;
}

if (isset($_REQUEST['delImage_banner_third']) && $_REQUEST['delImage_banner_third'] != "") {
  $delImage = $_REQUEST['delImage_banner_third'];
  if (file_exists("../company_logo/$delImage")) {
    @unlink("../company_logo/$delImage");
  }
  $isDel_banner = db_query("UPDATE tbl_companies SET banner_third='' WHERE id = '$categoryID'");
  header("location:addedit-company.php?id=$categoryID");
  exit;
}

// Initialize form variables
$comp_name = $name = $comp_gst = $year_of_establish = $no_of_employee = $turnover = $dealing = $membership = '';
$company_color = $comp_profile = $comp_mobile = $comp_email = $comp_city = $comp_zipcode = $comp_address = '';
$slider_caption = $slider_sec_caption = $slider_third_caption = $slider_desc = $comp_map = $comp_status = 'Active';
$comp_country_id = $comp_state_id = '';
$business_type = [];
$comp_logo = $banner = $banner_sec = $banner_third = '';

if (is_post_back()) {
  // Sanitize inputs
  $name = isset($_REQUEST['name']) ? sanitize_input($_REQUEST['name']) : '';
  $comp_name = isset($_REQUEST['comp_name']) ? sanitize_input($_REQUEST['comp_name']) : '';
  $comp_gst = isset($_REQUEST['comp_gst']) ? sanitize_input($_REQUEST['comp_gst']) : '';
  $business_type = isset($_REQUEST['business_type']) && is_array($_REQUEST['business_type']) ? $_REQUEST['business_type'] : [];
  $business_type_str = !empty($business_type) ? implode(',', $business_type) : '';
  $year_of_establish = isset($_REQUEST['year_of_establish']) ? sanitize_input($_REQUEST['year_of_establish']) : '';
  $no_of_employee = isset($_REQUEST['no_of_employee']) ? sanitize_input($_REQUEST['no_of_employee']) : '';
  $turnover = isset($_REQUEST['turnover']) ? sanitize_input($_REQUEST['turnover']) : '';
  $dealing = isset($_REQUEST['dealing']) ? sanitize_input($_REQUEST['dealing']) : '';
  $membership = isset($_REQUEST['membership']) ? sanitize_input($_REQUEST['membership']) : '';
  $company_color = isset($_REQUEST['company_color']) ? sanitize_input($_REQUEST['company_color']) : '';
  $comp_profile = isset($_REQUEST['comp_profile']) ? sanitize_input($_REQUEST['comp_profile']) : '';
  $comp_mobile = isset($_REQUEST['comp_mobile']) ? sanitize_input($_REQUEST['comp_mobile']) : '';
  $comp_email = isset($_REQUEST['comp_email']) ? sanitize_input($_REQUEST['comp_email']) : '';
  $comp_country_id = isset($_REQUEST['comp_country_id']) ? intval($_REQUEST['comp_country_id']) : 0;
  $comp_state_id = isset($_REQUEST['comp_state_id']) ? intval($_REQUEST['comp_state_id']) : 0;
  $comp_city = isset($_REQUEST['comp_city']) ? sanitize_input($_REQUEST['comp_city']) : '';
  $comp_zipcode = isset($_REQUEST['comp_zipcode']) ? sanitize_input($_REQUEST['comp_zipcode']) : '';
  $comp_address = isset($_REQUEST['comp_address']) ? sanitize_input($_REQUEST['comp_address']) : '';
  $slider_caption = isset($_REQUEST['slider_caption']) ? sanitize_input($_REQUEST['slider_caption']) : '';
  $slider_sec_caption = isset($_REQUEST['slider_sec_caption']) ? sanitize_input($_REQUEST['slider_sec_caption']) : '';
  $slider_third_caption = isset($_REQUEST['slider_third_caption']) ? sanitize_input($_REQUEST['slider_third_caption']) : '';
  $slider_desc = isset($_REQUEST['slider_desc']) ? sanitize_input($_REQUEST['slider_desc']) : '';
  $comp_map = isset($_REQUEST['comp_map']) ? sanitize_input($_REQUEST['comp_map']) : '';
  $comp_status = isset($_REQUEST['comp_status']) ? sanitize_input($_REQUEST['comp_status']) : 'Active';

  // Get country and state names
  $country_name = '';
  $state_name = '';
  if ($comp_country_id > 0) {
    $country_result = db_query("SELECT name FROM countries WHERE id='$comp_country_id'");
    if ($country_row = mysqli_fetch_assoc($country_result)) {
      $country_name = $country_row['name'];
    }
  }
  if ($comp_state_id > 0) {
    $state_result = db_query("SELECT name FROM states WHERE id='$comp_state_id'");
    if ($state_row = mysqli_fetch_assoc($state_result)) {
      $state_name = $state_row['name'];
    }
  }

  $curr_date_time = date("Y-m-d H:i:s");

  // Handle image uploads
  $imgNAME = '';
  $imgNAME_banner = '';
  $imgNAME_banner_sec = '';
  $imgNAME_banner_third = '';

  if ($id != '0') {
    // UPDATE EXISTING COMPANY
    // Get existing images
    $existing_result = db_query("SELECT comp_logo, banner, banner_sec, banner_third FROM tbl_companies WHERE id='$id'");
    if ($existing_row = mysqli_fetch_assoc($existing_result)) {
      $imgNAME = $existing_row['comp_logo'];
      $imgNAME_banner = $existing_row['banner'];
      $imgNAME_banner_sec = $existing_row['banner_sec'];
      $imgNAME_banner_third = $existing_row['banner_third'];
    }

    // Handle logo upload
    if (isset($_FILES["file"]["name"]) && !empty($_FILES["file"]["name"])) {
      $image = $_FILES["file"]["name"];
      $uploadedfile = $_FILES['file']['tmp_name'];
      $extension = getExtension($image);

      if (!empty($extension) && !empty($uploadedfile)) {
        // Delete old logo
        if (!empty($imgNAME) && file_exists("../company_logo/$imgNAME")) {
          @unlink("../company_logo/$imgNAME");
        }

        $comp_url_temp = ami_crete_url($comp_name);
        $imgNAME = substr(md5($comp_url_temp . time() . rand(1, 10)), 0, 14) . "." . $extension;

        if (move_uploaded_file($uploadedfile, "../company_logo/$imgNAME")) {
          // File uploaded successfully
        }
      }
    }

    // Handle banner 1 upload
    if (isset($_FILES["banner"]["name"]) && !empty($_FILES["banner"]["name"])) {
      $banner_image = $_FILES["banner"]["name"];
      $uploadedfile_banner = $_FILES['banner']['tmp_name'];
      $extension_banner = getExtension($banner_image);

      if (!empty($extension_banner) && !empty($uploadedfile_banner)) {
        // Delete old banner
        if (!empty($imgNAME_banner) && file_exists("../company_logo/$imgNAME_banner")) {
          @unlink("../company_logo/$imgNAME_banner");
        }

        $imgNAME_banner = rand(1000, 5000) . "." . $extension_banner;

        if (move_uploaded_file($uploadedfile_banner, "../company_logo/$imgNAME_banner")) {
          // File uploaded successfully
        }
      }
    }

    // Handle banner 2 upload
    if (isset($_FILES["banner_sec"]["name"]) && !empty($_FILES["banner_sec"]["name"])) {
      $banner_sec_image = $_FILES["banner_sec"]["name"];
      $uploadedfile_banner_sec = $_FILES['banner_sec']['tmp_name'];
      $extension_banner_sec = getExtension($banner_sec_image);

      if (!empty($extension_banner_sec) && !empty($uploadedfile_banner_sec)) {
        // Delete old banner
        if (!empty($imgNAME_banner_sec) && file_exists("../company_logo/$imgNAME_banner_sec")) {
          @unlink("../company_logo/$imgNAME_banner_sec");
        }

        $imgNAME_banner_sec = rand(1000, 5000) . "." . $extension_banner_sec;

        if (move_uploaded_file($uploadedfile_banner_sec, "../company_logo/$imgNAME_banner_sec")) {
          // File uploaded successfully
        }
      }
    }

    // Handle banner 3 upload
    if (isset($_FILES["banner_third"]["name"]) && !empty($_FILES["banner_third"]["name"])) {
      $banner_third_image = $_FILES["banner_third"]["name"];
      $uploadedfile_banner_third = $_FILES['banner_third']['tmp_name'];
      $extension_banner_third = getExtension($banner_third_image);

      if (!empty($extension_banner_third) && !empty($uploadedfile_banner_third)) {
        // Delete old banner
        if (!empty($imgNAME_banner_third) && file_exists("../company_logo/$imgNAME_banner_third")) {
          @unlink("../company_logo/$imgNAME_banner_third");
        }

        $imgNAME_banner_third = rand(1000, 5000) . "." . $extension_banner_third;

        if (move_uploaded_file($uploadedfile_banner_third, "../company_logo/$imgNAME_banner_third")) {
          // File uploaded successfully
        }
      }
    }

    $comp_url = ami_crete_url($comp_name);

    $sql = "UPDATE tbl_companies SET 
                comp_name = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_name) . "',
                comp_gst = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_gst) . "',
                name = '" . mysqli_real_escape_string($GLOBALS['conn'], $name) . "',
                banner = '" . mysqli_real_escape_string($GLOBALS['conn'], $imgNAME_banner) . "',
                banner_sec = '" . mysqli_real_escape_string($GLOBALS['conn'], $imgNAME_banner_sec) . "',
                banner_third = '" . mysqli_real_escape_string($GLOBALS['conn'], $imgNAME_banner_third) . "',
                business_type = '" . mysqli_real_escape_string($GLOBALS['conn'], $business_type_str) . "',
                year_of_establish = '" . mysqli_real_escape_string($GLOBALS['conn'], $year_of_establish) . "',
                no_of_employee = '" . mysqli_real_escape_string($GLOBALS['conn'], $no_of_employee) . "',
                turnover = '" . mysqli_real_escape_string($GLOBALS['conn'], $turnover) . "',
                dealing = '" . mysqli_real_escape_string($GLOBALS['conn'], $dealing) . "',
                membership = '" . mysqli_real_escape_string($GLOBALS['conn'], $membership) . "',
                company_color = '" . mysqli_real_escape_string($GLOBALS['conn'], $company_color) . "',
                comp_mobile = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_mobile) . "',
                comp_email = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_email) . "',
                comp_country_id = '$comp_country_id',
                comp_country_name = '" . mysqli_real_escape_string($GLOBALS['conn'], $country_name) . "',
                comp_state_id = '$comp_state_id',
                comp_state_name = '" . mysqli_real_escape_string($GLOBALS['conn'], $state_name) . "',
                comp_city = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_city) . "',
                comp_zipcode = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_zipcode) . "',
                comp_address = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_address) . "',
                comp_profile = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_profile) . "',
                slider_caption = '" . mysqli_real_escape_string($GLOBALS['conn'], $slider_caption) . "',
                slider_sec_caption = '" . mysqli_real_escape_string($GLOBALS['conn'], $slider_sec_caption) . "',
                slider_third_caption = '" . mysqli_real_escape_string($GLOBALS['conn'], $slider_third_caption) . "',
                slider_desc = '" . mysqli_real_escape_string($GLOBALS['conn'], $slider_desc) . "',
                comp_url = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_url) . "',
                comp_logo = '" . mysqli_real_escape_string($GLOBALS['conn'], $imgNAME) . "',
                comp_map = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_map) . "',
                created_at = '$curr_date_time',
                comp_status = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_status) . "'
                WHERE id = '$id'";

    db_query($sql);
    $_SESSION["msg"] = "Company updated successfully!";

  } else {
    // INSERT NEW COMPANY
    $comp_url = ami_crete_url($comp_name);

    // Handle logo upload for new company
    if (isset($_FILES["file"]["name"]) && !empty($_FILES["file"]["name"])) {
      $image = $_FILES["file"]["name"];
      $uploadedfile = $_FILES['file']['tmp_name'];
      $extension = getExtension($image);

      if (!empty($extension) && !empty($uploadedfile)) {
        $imgNAME = substr(md5($comp_url . time() . rand(1, 10)), 0, 14) . "." . $extension;
        move_uploaded_file($uploadedfile, "../company_logo/$imgNAME");
      }
    }

    // Handle banner uploads for new company
    if (isset($_FILES["banner"]["name"]) && !empty($_FILES["banner"]["name"])) {
      $banner_image = $_FILES["banner"]["name"];
      $uploadedfile_banner = $_FILES['banner']['tmp_name'];
      $extension_banner = getExtension($banner_image);

      if (!empty($extension_banner) && !empty($uploadedfile_banner)) {
        $imgNAME_banner = rand(1000, 5000) . "." . $extension_banner;
        move_uploaded_file($uploadedfile_banner, "../company_logo/$imgNAME_banner");
      }
    }

    if (isset($_FILES["banner_sec"]["name"]) && !empty($_FILES["banner_sec"]["name"])) {
      $banner_sec_image = $_FILES["banner_sec"]["name"];
      $uploadedfile_banner_sec = $_FILES['banner_sec']['tmp_name'];
      $extension_banner_sec = getExtension($banner_sec_image);

      if (!empty($extension_banner_sec) && !empty($uploadedfile_banner_sec)) {
        $imgNAME_banner_sec = rand(1000, 5000) . "." . $extension_banner_sec;
        move_uploaded_file($uploadedfile_banner_sec, "../company_logo/$imgNAME_banner_sec");
      }
    }

    if (isset($_FILES["banner_third"]["name"]) && !empty($_FILES["banner_third"]["name"])) {
      $banner_third_image = $_FILES["banner_third"]["name"];
      $uploadedfile_banner_third = $_FILES['banner_third']['tmp_name'];
      $extension_banner_third = getExtension($banner_third_image);

      if (!empty($extension_banner_third) && !empty($uploadedfile_banner_third)) {
        $imgNAME_banner_third = rand(1000, 5000) . "." . $extension_banner_third;
        move_uploaded_file($uploadedfile_banner_third, "../company_logo/$imgNAME_banner_third");
      }
    }

    $sql = "INSERT INTO tbl_companies SET 
                comp_name = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_name) . "',
                name = '" . mysqli_real_escape_string($GLOBALS['conn'], $name) . "',
                comp_gst = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_gst) . "',
                business_type = '" . mysqli_real_escape_string($GLOBALS['conn'], $business_type_str) . "',
                year_of_establish = '" . mysqli_real_escape_string($GLOBALS['conn'], $year_of_establish) . "',
                no_of_employee = '" . mysqli_real_escape_string($GLOBALS['conn'], $no_of_employee) . "',
                turnover = '" . mysqli_real_escape_string($GLOBALS['conn'], $turnover) . "',
                dealing = '" . mysqli_real_escape_string($GLOBALS['conn'], $dealing) . "',
                membership = '" . mysqli_real_escape_string($GLOBALS['conn'], $membership) . "',
                company_color = '" . mysqli_real_escape_string($GLOBALS['conn'], $company_color) . "',
                comp_mobile = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_mobile) . "',
                comp_email = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_email) . "',
                comp_country_id = '$comp_country_id',
                comp_country_name = '" . mysqli_real_escape_string($GLOBALS['conn'], $country_name) . "',
                comp_state_id = '$comp_state_id',
                comp_state_name = '" . mysqli_real_escape_string($GLOBALS['conn'], $state_name) . "',
                comp_city = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_city) . "',
                comp_zipcode = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_zipcode) . "',
                comp_address = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_address) . "',
                comp_profile = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_profile) . "',
                comp_url = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_url) . "',
                comp_logo = '" . mysqli_real_escape_string($GLOBALS['conn'], $imgNAME) . "',
                banner = '" . mysqli_real_escape_string($GLOBALS['conn'], $imgNAME_banner) . "',
                banner_sec = '" . mysqli_real_escape_string($GLOBALS['conn'], $imgNAME_banner_sec) . "',
                banner_third = '" . mysqli_real_escape_string($GLOBALS['conn'], $imgNAME_banner_third) . "',
                slider_caption = '" . mysqli_real_escape_string($GLOBALS['conn'], $slider_caption) . "',
                slider_sec_caption = '" . mysqli_real_escape_string($GLOBALS['conn'], $slider_sec_caption) . "',
                slider_third_caption = '" . mysqli_real_escape_string($GLOBALS['conn'], $slider_third_caption) . "',
                slider_desc = '" . mysqli_real_escape_string($GLOBALS['conn'], $slider_desc) . "',
                comp_map = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_map) . "',
                created_at = '$curr_date_time',
                comp_status = '" . mysqli_real_escape_string($GLOBALS['conn'], $comp_status) . "'";

    db_query($sql);
    $new_id = mysqli_insert_id($GLOBALS['conn']);
    $_SESSION["msg"] = "Company added successfully!";
    header("Location:addedit-company.php?id=$new_id");
    exit;
  }

  header("Location:addedit-company.php?id=$id");
  exit;
}

// Load existing data for editing
if ($id != '' && $id != '0') {
  $result = db_query("SELECT * FROM tbl_companies WHERE id = '$id'");
  if ($line_raw = mysqli_fetch_array($result)) {
    $comp_name = $line_raw['comp_name'] ?? '';
    $name = $line_raw['name'] ?? '';
    $comp_gst = $line_raw['comp_gst'] ?? '';
    $business_type_str = $line_raw['business_type'] ?? '';
    $business_types = !empty($business_type_str) ? explode(',', $business_type_str) : [];
    $year_of_establish = $line_raw['year_of_establish'] ?? '';
    $no_of_employee = $line_raw['no_of_employee'] ?? '';
    $turnover = $line_raw['turnover'] ?? '';
    $dealing = $line_raw['dealing'] ?? '';
    $membership = $line_raw['membership'] ?? '';
    $company_color = $line_raw['company_color'] ?? '#000000';
    $comp_profile = $line_raw['comp_profile'] ?? '';
    $comp_mobile = $line_raw['comp_mobile'] ?? '';
    $comp_email = $line_raw['comp_email'] ?? '';
    $comp_country_id = $line_raw['comp_country_id'] ?? '';
    $comp_state_id = $line_raw['comp_state_id'] ?? '';
    $comp_city = $line_raw['comp_city'] ?? '';
    $comp_zipcode = $line_raw['comp_zipcode'] ?? '';
    $comp_address = $line_raw['comp_address'] ?? '';
    $slider_caption = $line_raw['slider_caption'] ?? '';
    $slider_sec_caption = $line_raw['slider_sec_caption'] ?? '';
    $slider_third_caption = $line_raw['slider_third_caption'] ?? '';
    $slider_desc = $line_raw['slider_desc'] ?? '';
    $comp_map = $line_raw['comp_map'] ?? '';
    $comp_status = $line_raw['comp_status'] ?? 'Active';
    $comp_logo = $line_raw['comp_logo'] ?? '';
    $banner = $line_raw['banner'] ?? '';
    $banner_sec = $line_raw['banner_sec'] ?? '';
    $banner_third = $line_raw['banner_third'] ?? '';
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
      <a href="companies_list.php">
        <button id="btn-go-back" type="button" class="btn btn-labeled btn-inverse m-b-5 pull-right">
          <span class="btn-label"><i class="fa fa-chevron-circle-left"></i></span>Go Back
        </button>
      </a>
    </div>
  </section>

  <!-- Main content -->
  <script src="ckeditor/ckeditor.js"></script>
  <section class="content">
    <?php if (isset($_SESSION["msg"]) && $_SESSION["msg"] != "") { ?>
      <div class="alert alert-success alert-dismissable fade in text-center"
        style="background-color:#dff0d8;border:none; color:#000;margin:10px 0 10px 0">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
        <strong>Success!&nbsp;&nbsp;&nbsp;</strong>
        <?php echo htmlspecialchars($_SESSION["msg"]); ?>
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
              <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

              <div class="form-group col-lg-2">
                <label>Company Logo</label>
                <?php if (!empty($comp_logo) && file_exists("../company_logo/$comp_logo")) { ?>
                  <div style="width:100%;height:110px">
                    <img src="../company_logo/<?php echo htmlspecialchars($comp_logo); ?>"
                      style="max-width: 100%;max-height: 100%; height: auto; width: auto;">
                  </div>
                  <a href="addedit-company.php?delImage=<?php echo urlencode($comp_logo); ?>&id=<?php echo htmlspecialchars($id); ?>"
                    style="font-weight: 600;text-decoration: none;display: block;color: red; margin-bottom: 10px;"
                    onclick="return confirm('Are you sure you want to remove this logo?')">
                    Remove Image
                  </a>
                <?php } else { ?>
                  <img src="assets/dist/img/no-image.jpg" class="form-control" style="width:100%;height:100px" />
                <?php } ?>
                <input type="file" name="file" id="file" accept="image/*" />
              </div>

              <div class="form-group col-lg-1"></div>

              <div class="form-group col-lg-3">
                <label>Slider 01</label>
                <?php if (!empty($banner) && file_exists("../company_logo/$banner")) { ?>
                  <div style="width:100%;height:100px">
                    <img src="../company_logo/<?php echo htmlspecialchars($banner); ?>" class="form-control"
                      style="max-width: 100%;max-height: 100%; height: auto; width: auto;" />
                  </div>
                  <a href="addedit-company.php?delImage_banner=<?php echo urlencode($banner); ?>&id=<?php echo htmlspecialchars($id); ?>"
                    style="font-weight: 600;text-decoration: none;display: block;color: red; margin-bottom: 20px;"
                    onclick="return confirm('Are you sure you want to remove this banner?')">
                    Remove Banner
                  </a>
                <?php } else { ?>
                  <div style="width:100%;height:100px">
                    <img src="assets/dist/img/no-banner.png" class="form-control"
                      style="max-width: 100%;max-height: 100%; height: auto; width: auto;" />
                  </div>
                <?php } ?>
                <input type="file" name="banner" id="banner" accept="image/*">
              </div>

              <div class="form-group col-lg-3">
                <label>Slider 02</label>
                <?php if (!empty($banner_sec) && file_exists("../company_logo/$banner_sec")) { ?>
                  <div style="width:100%;height:100px">
                    <img src="../company_logo/<?php echo htmlspecialchars($banner_sec); ?>" class="form-control"
                      style="max-width: 100%;max-height: 100%; height: auto; width: auto;" />
                  </div>
                  <a href="addedit-company.php?delImage_banner_sec=<?php echo urlencode($banner_sec); ?>&id=<?php echo htmlspecialchars($id); ?>"
                    style="font-weight: 600;text-decoration: none;color: red; margin-bottom: 20px;display: block;"
                    onclick="return confirm('Are you sure you want to remove this banner?')">
                    Remove Banner
                  </a>
                <?php } else { ?>
                  <div style="width:100%;height:100px">
                    <img src="assets/dist/img/no-banner.png" class="form-control"
                      style="max-width: 100%;max-height: 100%; height: auto; width: auto;" />
                  </div>
                <?php } ?>
                <input type="file" name="banner_sec" id="banner_sec" accept="image/*">
              </div>

              <div class="form-group col-lg-3">
                <label>Slider 03</label>
                <?php if (!empty($banner_third) && file_exists("../company_logo/$banner_third")) { ?>
                  <div style="width:100%;height:100px">
                    <img src="../company_logo/<?php echo htmlspecialchars($banner_third); ?>" class="form-control"
                      style="max-width: 100%;max-height: 100%; height: auto; width: auto;" />
                  </div>
                  <a href="addedit-company.php?delImage_banner_third=<?php echo urlencode($banner_third); ?>&id=<?php echo htmlspecialchars($id); ?>"
                    style="font-weight: 600;text-decoration: none;color: red; margin-bottom: 20px;display: block;"
                    onclick="return confirm('Are you sure you want to remove this banner?')">
                    Remove Banner
                  </a>
                <?php } else { ?>
                  <div style="width:100%;height:100px">
                    <img src="assets/dist/img/no-banner.png" class="form-control"
                      style="max-width: 100%;max-height: 100%; height: auto; width: auto;" />
                  </div>
                <?php } ?>
                <input type="file" name="banner_third" id="banner_third" accept="image/*">
              </div>

              <div class="form-group col-lg-4">
                <label>Slider 01 Caption (45 words)</label>
                <input type="text" class="form-control" placeholder="caption 45 words" name="slider_caption"
                  id="slider_caption" value="<?php echo htmlspecialchars($slider_caption); ?>">
              </div>

              <div class="form-group col-lg-4">
                <label>Slider 02 Caption (45 words)</label>
                <input type="text" class="form-control" placeholder="caption 45 words" name="slider_sec_caption"
                  id="slider_sec_caption" value="<?php echo htmlspecialchars($slider_sec_caption); ?>">
              </div>

              <div class="form-group col-lg-4">
                <label>Slider 03 Caption (45 words)</label>
                <input type="text" class="form-control" placeholder="caption 45 words" name="slider_third_caption"
                  id="slider_third_caption" value="<?php echo htmlspecialchars($slider_third_caption); ?>">
              </div>

              <div class="form-group col-lg-8">
                <label>Slider Description (140 Words)</label>
                <input type="text" class="form-control" placeholder="Slider Description" name="slider_desc"
                  id="slider_desc" value="<?php echo htmlspecialchars($slider_desc); ?>">
              </div>

              <div class="form-group col-lg-4">
                <label>Catalog Color</label>
                <input type="color" class="form-control" name="company_color" id="company_color"
                  value="<?php echo htmlspecialchars($company_color); ?>">
              </div>

              <div class="form-group col-lg-6">
                <label>Company Name</label>
                <input type="text" class="form-control" placeholder="Enter Company Name" name="comp_name" id="comp_name"
                  value="<?php echo htmlspecialchars($comp_name); ?>" required>
              </div>

              <div class="form-group col-lg-2">
                <label>Company GST</label>
                <input type="text" class="form-control" placeholder="Enter Company GST" name="comp_gst" id="comp_gst"
                  value="<?php echo htmlspecialchars($comp_gst); ?>">
              </div>

              <div class="form-group col-lg-2">
                <label>Year of establishment</label>
                <input type="text" class="form-control" placeholder="Enter Year of establish" name="year_of_establish"
                  id="year_of_establish" value="<?php echo htmlspecialchars($year_of_establish); ?>">
              </div>

              <div class="form-group col-lg-2">
                <label>No of employees</label>
                <input type="text" class="form-control" placeholder="Enter No of employee" name="no_of_employee"
                  id="no_of_employee" value="<?php echo htmlspecialchars($no_of_employee); ?>">
              </div>

              <div class="form-group col-lg-10">
                <label for="b_type">Business Type</label> <br>
                <input type="checkbox" name="business_type[]" value="Manufacturer" <?php if (isset($business_types) && is_array($business_types) && in_array("Manufacturer", $business_types))
                  echo 'checked'; ?>>
                Manufacturer &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="checkbox" name="business_type[]" value="Exporter" <?php if (isset($business_types) && is_array($business_types) && in_array("Exporter", $business_types))
                  echo 'checked'; ?>>
                Exporter &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="checkbox" name="business_type[]" value="Supplier" <?php if (isset($business_types) && is_array($business_types) && in_array("Supplier", $business_types))
                  echo 'checked'; ?>>
                Supplier &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="checkbox" name="business_type[]" value="Whole Saler" <?php if (isset($business_types) && is_array($business_types) && in_array("Whole Saler", $business_types))
                  echo 'checked'; ?>>
                Whole Saler &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="checkbox" name="business_type[]" value="Retailer" <?php if (isset($business_types) && is_array($business_types) && in_array("Retailer", $business_types))
                  echo 'checked'; ?>>
                Retailer &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="checkbox" name="business_type[]" value="Distributer" <?php if (isset($business_types) && is_array($business_types) && in_array("Distributer", $business_types))
                  echo 'checked'; ?>>
                Distributer &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <input type="checkbox" name="business_type[]" value="Service Provider" <?php if (isset($business_types) && is_array($business_types) && in_array("Service Provider", $business_types))
                  echo 'checked'; ?>>
                Service Provider
              </div>

              <div class="form-group col-lg-2">
                <label>Turnover</label>
                <input type="text" class="form-control" placeholder="Enter turnover" name="turnover" id="turnover"
                  value="<?php echo htmlspecialchars($turnover); ?>">
              </div>

              <div class="form-group col-lg-2">
                <label>Dealing</label>
                <select name="dealing" class="form-control">
                  <option value="Domestic" <?php if ($dealing == 'Domestic')
                    echo 'selected'; ?>>Domestic</option>
                  <option value="International" <?php if ($dealing == 'International')
                    echo 'selected'; ?>>International
                  </option>
                </select>
              </div>

              <div class="form-group col-lg-3">
                <label>Membership</label>
                <input type="text" class="form-control" placeholder="Enter membership" name="membership" id="membership"
                  value="<?php echo htmlspecialchars($membership); ?>">
              </div>

              <div class="form-group col-lg-2">
                <label>Status</label>
                <select name="comp_status" class="form-control">
                  <option value="Active" <?php if ($comp_status == 'Active')
                    echo 'selected'; ?>>Active</option>
                  <option value="Inactive" <?php if ($comp_status == 'Inactive')
                    echo 'selected'; ?>>Inactive</option>
                </select>
              </div>

              <div class="form-group col-lg-12">
                <label>Company Profile</label>
                <textarea class="form-control" rows="4" name="comp_profile" id="editor1"
                  placeholder="Enter Company Profile"><?php echo htmlspecialchars($comp_profile); ?></textarea>
              </div>

              <script>
                CKEDITOR.replace('editor1');
              </script>

              <div class="form-group col-lg-12">
                <label>Google Iframe Map</label>
                <textarea class="form-control" rows="4" name="comp_map" id="comp_map"
                  placeholder="Enter Iframe code here"><?php echo htmlspecialchars($comp_map); ?></textarea>
              </div>

              <div class="col-lg-12" style="padding:0;background-color:#e8f1f3;margin:20px 0 20px 0">
                <div class="btn-group" id="buttonexport">
                  <a href="#">
                    <h4 style="color:#000;font-weight:600;padding:5px">Contact Information</h4>
                  </a>
                </div>
              </div>

              <div class="form-group col-lg-3">
                <label>Name</label>
                <input type="text" class="form-control" placeholder="Enter name" name="name" id="name"
                  value="<?php echo htmlspecialchars($name); ?>" required>
              </div>

              <div class="form-group col-lg-2">
                <label>Mobile No</label>
                <input type="text" class="form-control" placeholder="Enter mobile no" name="comp_mobile"
                  id="comp_mobile" value="<?php echo htmlspecialchars($comp_mobile); ?>" required>
              </div>

              <div class="form-group col-lg-3">
                <label>Email</label>
                <input type="email" class="form-control" placeholder="Enter email" name="comp_email" id="comp_email"
                  value="<?php echo htmlspecialchars($comp_email); ?>" required>
              </div>

              <div class="form-group col-lg-2">
                <label>Country</label>
                <select name="comp_country_id" class="form-control" onChange="getStates(this.value);" required>
                  <option value="">-- select any --</option>
                  <?php
                  $countries = db_query("SELECT * FROM countries ORDER BY name");
                  if ($countries) {
                    while ($row = mysqli_fetch_array($countries)) {
                      $selected = ($comp_country_id == $row['id']) ? 'selected="selected"' : '';
                      ?>
                      <option value="<?php echo $row['id']; ?>" <?php echo $selected; ?>>
                        <?php echo htmlspecialchars($row['name']); ?>
                      </option>
                      <?php
                    }
                  }
                  ?>
                </select>
              </div>

              <div class="form-group col-lg-2">
                <label>State</label>
                <select name="comp_state_id" id="comp_state_id" class="form-control" required>
                  <option value="">-- select any --</option>
                  <?php
                  if ($comp_country_id > 0) {
                    $states = db_query("SELECT * FROM states WHERE country_id='$comp_country_id' ORDER BY name");
                    if ($states) {
                      while ($row = mysqli_fetch_array($states)) {
                        $selected = ($row['id'] == $comp_state_id) ? 'selected' : '';
                        ?>
                        <option value="<?php echo $row['id']; ?>" <?php echo $selected; ?>>
                          <?php echo htmlspecialchars($row['name']); ?>
                        </option>
                        <?php
                      }
                    }
                  }
                  ?>
                </select>
              </div>

              <div class="form-group col-lg-3">
                <label>City</label>
                <input type="text" class="form-control" placeholder="Enter city" name="comp_city" id="comp_city"
                  value="<?php echo htmlspecialchars($comp_city); ?>" required>
              </div>

              <div class="form-group col-lg-2">
                <label>Zipcode</label>
                <input type="text" class="form-control" placeholder="Enter zipcode" name="comp_zipcode"
                  id="comp_zipcode" value="<?php echo htmlspecialchars($comp_zipcode); ?>" required>
              </div>

              <div class="form-group col-lg-7">
                <label>Address</label>
                <input type="text" class="form-control" placeholder="Enter address" name="comp_address"
                  id="comp_address" value="<?php echo htmlspecialchars($comp_address); ?>" required>
              </div>

              <div class="col-lg-12 reset-button">
                <button type="submit" class="btn btn-add">Submit</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- /.content -->
</div>

<script>
  function getStates(countryId) {
    if (countryId == "") {
      document.getElementById('comp_state_id').innerHTML = '<option value="">-- select any --</option>';
      return;
    }

    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_states.php?country_id=' + countryId, true);
    xhr.onreadystatechange = function () {
      if (xhr.readyState == 4 && xhr.status == 200) {
        document.getElementById('comp_state_id').innerHTML = xhr.responseText;
      }
    };
    xhr.send();
  }

  function formValidation() {
    var comp_name = document.getElementById('comp_name').value;
    var name = document.getElementById('name').value;
    var comp_mobile = document.getElementById('comp_mobile').value;
    var comp_email = document.getElementById('comp_email').value;
    var comp_country_id = document.querySelector('select[name="comp_country_id"]').value;
    var comp_state_id = document.getElementById('comp_state_id').value;
    var comp_city = document.getElementById('comp_city').value;
    var comp_zipcode = document.getElementById('comp_zipcode').value;
    var comp_address = document.getElementById('comp_address').value;

    if (comp_name.trim() == '') {
      alert('Company Name is required');
      return false;
    }
    if (name.trim() == '') {
      alert('Contact Name is required');
      return false;
    }
    if (comp_mobile.trim() == '') {
      alert('Mobile Number is required');
      return false;
    }
    if (comp_email.trim() == '') {
      alert('Email is required');
      return false;
    }
    if (comp_country_id == '') {
      alert('Please select a country');
      return false;
    }
    if (comp_state_id == '') {
      alert('Please select a state');
      return false;
    }
    if (comp_city.trim() == '') {
      alert('City is required');
      return false;
    }
    if (comp_zipcode.trim() == '') {
      alert('Zipcode is required');
      return false;
    }
    if (comp_address.trim() == '') {
      alert('Address is required');
      return false;
    }

    // Email validation
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(comp_email)) {
      alert('Please enter a valid email address');
      return false;
    }

    return true;
  }
</script>

<?php require_once("footer.php"); ?>