<?php
require_once("header.php");
?>

<link href="assets/plugins/icheck/skins/all.css" rel="stylesheet" type="text/css" />
<link href="assets/plugins/bootstrap-toggle/bootstrap-toggle.min.css" rel="stylesheet" type="text/css" />

<?php
// Initialize variables
$header_flash_id = $_GET['header_flash_id'] ?? '';

// Define db_escape function if it doesn't exist
if (!function_exists('db_escape')) {
    function db_escape($string)
    {
        global $conn; // Assuming your connection variable is $conn
        if (isset($conn) && $conn) {
            return mysqli_real_escape_string($conn, $string);
        }
        // Fallback if connection not available
        return addslashes($string);
    }
}

// Define sanitize_input function if it doesn't exist
if (!function_exists('sanitize_input')) {
    function sanitize_input($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        return $data;
    }
}

// Define getExtension function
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
    if (file_exists("../flash_images/" . $delImage)) {
        unlink("../flash_images/" . $delImage);
    }

    $isDel = db_query("UPDATE tbl_header_flash SET header_flash_image_name='' WHERE header_flash_id = '" . db_escape($header_flash_id) . "'");
    header("location:addedit-header-flash.php?header_flash_id=" . urlencode($header_flash_id));
    exit;
}

// Initialize form variables
$header_flash_title = $header_flash_description = $header_flash_link = '';
$header_flash_status = 'Active';
$header_flash_image_name = '';

// Load existing data
if (!empty($header_flash_id)) {
    $sql = "SELECT * FROM tbl_header_flash WHERE header_flash_id = '" . db_escape($header_flash_id) . "'";
    $result = db_query($sql);
    if ($result && $line_raw = mysqli_fetch_array($result)) {
        $header_flash_title = $line_raw['header_flash_title'] ?? '';
        $header_flash_description = $line_raw['header_flash_description'] ?? '';
        $header_flash_link = $line_raw['header_flash_link'] ?? '';
        $header_flash_status = $line_raw['header_flash_status'] ?? 'Active';
        $header_flash_image_name = $line_raw['header_flash_image_name'] ?? '';
    }
}

if (is_post_back()) {
    // Sanitize inputs
    $header_flash_title = $_POST['header_flash_title'] ?? '';
    $header_flash_description = $_POST['header_flash_description'] ?? '';
    $header_flash_link = $_POST['header_flash_link'] ?? '';
    $header_flash_status = $_POST['header_flash_status'] ?? 'Active';

    // Create URL from title
    if ($header_flash_title == 'Home') {
        $pg_url = 'index';
    } else {
        $pg_url = ami_crete_url($header_flash_title);
    }

    $imgNAME = $header_flash_image_name; // Keep existing image by default

    if (!empty($header_flash_id)) {
        // UPDATE EXISTING FLASH

        // Handle image upload
        if (isset($_FILES["file"]["name"]) && !empty($_FILES["file"]["name"])) {
            $image = $_FILES["file"]["name"];
            $uploadedfile = $_FILES['file']['tmp_name'];

            if ($image && !empty($uploadedfile)) {
                // Delete old image
                if (!empty($header_flash_image_name) && file_exists("../flash_images/" . $header_flash_image_name)) {
                    unlink("../flash_images/" . $header_flash_image_name);
                }

                $filename = stripslashes($_FILES['file']['name']);
                $extension = getExtension($filename);

                if (!empty($extension) && in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    $imgNAME = $pg_url . rand(11111, 55555) . "." . $extension;

                    // Validate file size (max 5MB)
                    $max_size = 5 * 1024 * 1024;
                    if ($_FILES['file']['size'] <= $max_size) {
                        move_uploaded_file($_FILES['file']['tmp_name'], "../flash_images/" . $imgNAME);
                    } else {
                        $_SESSION['msg'] = "Error: File size exceeds 5MB limit.";
                        header("Location: addedit-header-flash.php?header_flash_id=" . urlencode($header_flash_id));
                        exit;
                    }
                }
            }
        }

        $sqlupdate = "UPDATE tbl_header_flash SET 
                    header_flash_title = '" . db_escape($header_flash_title) . "', 
                    header_flash_image_name = '" . db_escape($imgNAME) . "',
                    header_flash_link = '" . db_escape($header_flash_link) . "',
                    header_flash_description = '" . db_escape($header_flash_description) . "',                         
                    header_flash_status = '" . db_escape($header_flash_status) . "'  
                    WHERE header_flash_id = '" . db_escape($header_flash_id) . "'";

        db_query($sqlupdate);
        $_SESSION["msg"] = "Flash image updated successfully!";

    } else {
        // INSERT NEW FLASH

        // Check if file is uploaded for new record
        if (isset($_FILES["file"]["name"]) && !empty($_FILES["file"]["name"])) {
            $image = $_FILES["file"]["name"];
            $uploadedfile = $_FILES['file']['tmp_name'];

            if ($image && !empty($uploadedfile)) {
                $filename = stripslashes($_FILES['file']['name']);
                $extension = getExtension($filename);

                if (!empty($extension) && in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    $imgNAME = $pg_url . rand(111111, 55555) . "." . $extension;

                    // Validate file size
                    $max_size = 5 * 1024 * 1024;
                    if ($_FILES['file']['size'] <= $max_size) {
                        move_uploaded_file($_FILES['file']['tmp_name'], "../flash_images/" . $imgNAME);
                    } else {
                        $_SESSION['msg'] = "Error: File size exceeds 5MB limit.";
                        header("Location: addedit-header-flash.php");
                        exit;
                    }
                }
            }
        } else {
            // For new record, image is required
            $_SESSION['msg'] = "Error: Image is required for new flash.";
            header("Location: addedit-header-flash.php");
            exit;
        }

        $sqlinsert = "INSERT INTO tbl_header_flash SET 
                    header_flash_title = '" . db_escape($header_flash_title) . "', 
                    header_flash_image_name = '" . db_escape($imgNAME) . "',
                    header_flash_type = 'Main',
                    header_flash_link = '" . db_escape($header_flash_link) . "',                         
                    header_flash_description = '" . db_escape($header_flash_description) . "',                         
                    header_flash_status = '" . db_escape($header_flash_status) . "'";

        db_query($sqlinsert);
        $_SESSION["msg"] = "Flash image added successfully!";
    }

    header("Location: manage-header-flash.php");
    exit;
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="header-icon">
            <i class="fa fa-image"></i>
        </div>
        <div class="header-title">
            <h1><?php echo !empty($header_flash_id) ? 'Edit Flash' : 'Add New Flash'; ?></h1>
            <small><?php echo !empty($header_flash_id) ? 'Edit flash image details' : 'Add new flash image'; ?></small>

            <a href="manage-header-flash.php">
                <button id="btn-go-back" type="button" class="btn btn-labeled btn-inverse m-b-5 pull-right">
                    <span class="btn-label"><i class="fa fa-chevron-circle-left"></i></span>Go Back
                </button>
            </a>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <!-- Form controls -->
            <div class="col-sm-12">
                <div class="panel panel-bd lobidrag">
                    <div class="panel-heading">
                        <div class="btn-group">
                            <h4>Flash Details</h4>
                        </div>
                    </div>
                    <div class="panel-body">
                        <form name="form1" method="post" onsubmit="return formValidation()"
                            enctype="multipart/form-data">
                            <input type="hidden" name="header_flash_id"
                                value="<?php echo htmlspecialchars($header_flash_id); ?>">

                            <div class="row">
                                <!-- Image Preview -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Flash Image Preview</label>
                                        <div class="image-preview-container"
                                            style="border: 2px dashed #ddd; padding: 15px; text-align: center;">
                                            <?php if (!empty($header_flash_image_name) && file_exists("../flash_images/" . $header_flash_image_name)) { ?>
                                                <img src="../flash_images/<?php echo htmlspecialchars($header_flash_image_name); ?>"
                                                    class="img-fluid" style="max-height: 300px;"
                                                    alt="<?php echo htmlspecialchars($header_flash_title); ?>" />
                                                <div class="mt-2">
                                                    <a href="addedit-header-flash.php?delImage=<?php echo urlencode($header_flash_image_name); ?>&header_flash_id=<?php echo htmlspecialchars($header_flash_id); ?>"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure you want to remove this image?')">
                                                        <i class="fa fa-trash"></i> Remove Image
                                                    </a>
                                                </div>
                                            <?php } else { ?>
                                                <i class="fa fa-image fa-5x text-muted"></i>
                                                <p class="text-muted mt-2">No image uploaded</p>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Form Fields -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Upload Image *</label>
                                        <input type="file" name="file" id="file" class="form-control"
                                            accept="image/*" />
                                        <small class="text-muted">Recommended: JPG, PNG, GIF, WebP. Max size:
                                            5MB</small>
                                    </div>

                                    <div class="form-group">
                                        <label>Title *</label>
                                        <input type="text" class="form-control" placeholder="Enter Flash Title"
                                            name="header_flash_title" id="header_flash_title"
                                            value="<?php echo htmlspecialchars($header_flash_title); ?>" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Link URL</label>
                                        <input type="text" class="form-control" placeholder="https://example.com"
                                            name="header_flash_link" id="header_flash_link"
                                            value="<?php echo htmlspecialchars($header_flash_link); ?>">
                                        <small class="text-muted">Optional: URL to redirect when clicked</small>
                                    </div>

                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="header_flash_status" class="form-control">
                                            <option value="Active" <?php echo ($header_flash_status == 'Active') ? 'selected' : ''; ?>>Active</option>
                                            <option value="Inactive" <?php echo ($header_flash_status == 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea class="form-control" name="header_flash_description" rows="4"
                                            id="header_flash_description"
                                            placeholder="Enter description (optional)"><?php echo htmlspecialchars($header_flash_description); ?></textarea>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="fa fa-save"></i>
                                            <?php echo !empty($header_flash_id) ? 'Update Flash' : 'Add Flash'; ?>
                                        </button>
                                        <a href="manage-header-flash.php" class="btn btn-secondary btn-lg">
                                            <i class="fa fa-times"></i> Cancel
                                        </a>
                                    </div>
                                </div>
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
        var title = document.getElementById('header_flash_title').value;
        var file = document.getElementById('file').value;
        var existingImage = '<?php echo !empty($header_flash_image_name) ? "yes" : "no"; ?>';

        // Validate title
        if (title.trim() == '') {
            alert('Flash title is required');
            return false;
        }

        // Validate file for new record
        if (existingImage == 'no' && file.trim() == '') {
            alert('Please upload an image for the flash');
            return false;
        }

        // If file is selected, validate it
        if (file.trim() != '') {
            var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif|\.webp)$/i;
            if (!allowedExtensions.exec(file)) {
                alert('Please upload an image file (JPG, JPEG, PNG, GIF, or WebP)');
                return false;
            }

            // Check file size (5MB limit)
            var fileInput = document.getElementById('file');
            if (fileInput.files.length > 0) {
                var fileSize = fileInput.files[0].size; // in bytes
                var maxSize = 5 * 1024 * 1024; // 5MB
                if (fileSize > maxSize) {
                    alert('File size exceeds 5MB limit. Please choose a smaller file.');
                    return false;
                }
            }
        }

        return true;
    }

    // Preview image before upload
    document.getElementById('file').addEventListener('change', function (e) {
        var file = e.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function (e) {
                // Create preview image
                var previewContainer = document.querySelector('.image-preview-container');
                previewContainer.innerHTML = '<img src="' + e.target.result + '" class="img-fluid" style="max-height: 300px;" alt="Preview">';
            }
            reader.readAsDataURL(file);
        }
    });
</script>

<?php require_once("footer.php"); ?>