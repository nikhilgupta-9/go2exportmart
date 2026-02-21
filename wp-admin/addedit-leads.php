<?php
require_once("header.php");
require_once('../includes/photoshop.php');
?>

<?php
// Initialize variables
$id = isset($_REQUEST['id']) ? trim($_REQUEST['id']) : '0';
$categoryID = isset($_GET['id']) ? trim($_GET['id']) : '0';

// Check for image deletion
if (isset($_REQUEST['delImage']) && $_REQUEST['delImage'] != "") {
    $delImage = $_REQUEST['delImage'];
    if (file_exists("../uploaded_files/$delImage")) {
        @unlink("../uploaded_files/$delImage");
    }

    $isDel = db_query("UPDATE tbl_offers SET image_name='' WHERE id = '$categoryID'");
    header("location:addedit-leads.php?id=$categoryID");
    exit;
}

// Initialize form variables
$cat_id = $subcat_id = $finalcat_id = $name = $offer_title = $status = 'Active';
$qty = $unit = $mobile = $email = $description = $country = '';

// Load existing data
if ($id != '' && $id != '0') {
    $result = db_query("SELECT * FROM tbl_offers WHERE id = '$id'");
    if ($result && $line_raw = mysqli_fetch_array($result)) {
        $cat_id = $line_raw['cat_id'] ?? '';
        $subcat_id = $line_raw['subcat_id'] ?? '';
        $finalcat_id = $line_raw['finalcat_id'] ?? '';
        $name = $line_raw['name'] ?? '';
        $offer_title = $line_raw['offer_title'] ?? '';
        $status = $line_raw['status'] ?? 'Active';
        $qty = $line_raw['qty'] ?? '';
        $unit = $line_raw['unit'] ?? '';
        $mobile = $line_raw['mobile'] ?? '';
        $email = $line_raw['email'] ?? '';
        $description = $line_raw['description'] ?? '';
        $country = $line_raw['country'] ?? '';
    }
}

if (is_post_back()) {
    // Sanitize inputs
    $cat_id = isset($_REQUEST['cat_id']) ? sanitize_input($_REQUEST['cat_id']) : '';
    $subcat_id = isset($_REQUEST['subcat_id']) ? sanitize_input($_REQUEST['subcat_id']) : '';
    $finalcat_id = isset($_REQUEST['finalcat_id']) ? sanitize_input($_REQUEST['finalcat_id']) : '';
    $name = isset($_REQUEST['name']) ? sanitize_input($_REQUEST['name']) : '';
    $offer_title = isset($_REQUEST['offer_title']) ? sanitize_input($_REQUEST['offer_title']) : '';
    $status = isset($_REQUEST['status']) ? sanitize_input($_REQUEST['status']) : 'Active';
    $qty = isset($_REQUEST['qty']) ? sanitize_input($_REQUEST['qty']) : '';
    $unit = isset($_REQUEST['unit']) ? sanitize_input($_REQUEST['unit']) : '';
    $mobile = isset($_REQUEST['mobile']) ? sanitize_input($_REQUEST['mobile']) : '';
    $email = isset($_REQUEST['email']) ? sanitize_input($_REQUEST['email']) : '';
    $description = isset($_REQUEST['description']) ? sanitize_input($_REQUEST['description']) : '';
    $is_post_by_admin = "Yes";
    $country = isset($_REQUEST['country']) ? $_REQUEST['country'] : '';

    $curr_date_time = date("Y-m-d H:i:s");

    if ($id != '0') {
        // UPDATE EXISTING OFFER
        $url = ami_crete_url($offer_title);

        $sql = "UPDATE tbl_offers SET  
                cat_id = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $cat_id) . "',
                subcat_id = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $subcat_id) . "',
                finalcat_id = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $finalcat_id) . "',      
                name = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $name) . "',
                offer_title = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $offer_title) . "',
                url = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $url) . "',
                status = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $status) . "',
                qty = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $qty) . "',
                unit = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $unit) . "',
                mobile = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $mobile) . "',
                email = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $email) . "',
                country = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $country) . "',
                description = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $description) . "',
                is_post_by_admin = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $is_post_by_admin) . "',
                created_at = '$curr_date_time'
                WHERE id = '$id'";

        db_query($sql);
        $_SESSION["msg"] = "Offer updated successfully!";
        header("Location:addedit-leads.php?id=$id");
        exit;
    } else {
        // INSERT NEW OFFER
        $url = ami_crete_url($offer_title);

        $sql = "INSERT INTO tbl_offers SET 
                cat_id = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $cat_id) . "',
                subcat_id = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $subcat_id) . "',
                finalcat_id = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $finalcat_id) . "',      
                name = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $name) . "',
                offer_title = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $offer_title) . "',
                url = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $url) . "',
                status = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $status) . "',
                qty = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $qty) . "',
                unit = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $unit) . "',
                mobile = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $mobile) . "',
                email = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $email) . "',
                country = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $country) . "',
                description = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $description) . "',
                is_post_by_admin = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $is_post_by_admin) . "',
                created_at = '$curr_date_time'";

        db_query($sql);
        $new_id = mysqli_insert_id($GLOBALS['dbcon']);
        $_SESSION["msg"] = "Offer added successfully!";
        header("Location:addedit-leads.php?id=$new_id");
        exit;
    }
}
?>

<!-- Content Wrapper -->
<div class="content-wrapper bg-light">
    
    <!-- Page Header -->
    <div class="content-header">
        <div class="container-fluid px-4 py-3">
            
        </div>
    </div>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid px-4">
            
        <div class="row align-items-center">
                <div class="col-sm-6">
                    <h2 class="m-0" style="color: #2151A0; font-weight: 600;">
                        <i class="fas fa-tag mr-2" style="color: #CA8409;"></i>
                        <?php echo $id != '0' ? 'Edit Offer' : 'Add New Leads'; ?>
                    </h2>
                </div>
                <div class="col-sm-6 ">
                    <div class="d-flex align-items-right">

                        <a href="leads_list.php" class="btn float-right" 
                        style="background: white; color: #2151A0; border: 2px solid #2151A0; border-radius: 50px; padding: 8px 25px; font-weight: 600;">
                        <i class="fas fa-arrow-left mr-2"></i> Back to List
                    </a>
                </div>
                </div>
            </div>
            <!-- Success Message -->
            <?php if (isset($_SESSION["msg"]) && $_SESSION["msg"] != "") { ?>               
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" 
                         style="border-left: 5px solid #28a745; border-radius: 12px; background: white;">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="fas fa-check-circle mr-2" style="color: #28a745;"></i>
                        <strong>Success!</strong> <?php echo htmlspecialchars($_SESSION["msg"]); ?>
                    </div>
                    <?php unset($_SESSION["msg"]);
            } ?>     

            <!-- Main Form Card -->
            <div class="card shadow-sm border-0 rounded-lg mb-4">
                <div class="card-body p-4">
                    <form name="form1" method="post" onsubmit="return formValidation()" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                        
                        <!-- General Information Section -->
                        <div class="d-flex align-items-center mb-4">
                            <div style="background: rgba(202,132,9,0.1); padding: 12px; border-radius: 12px; margin-right: 15px;">
                                <i class="fas fa-info-circle" style="color: #CA8409; font-size: 24px;"></i>
                            </div>
                            <div>
                                <h4 class="mb-1" style="color: #2151A0; font-weight: 700;">General Information</h4>
                                <p class="text-muted mb-0">Basic details about the offer</p>
                            </div>
                        </div>
                        
                        <div class="row">
                            <!-- Category Selection -->
                            <div class="col-lg-4 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-600 mb-2" style="color: #2c3e50;">
                                        <i class="fas fa-folder mr-1" style="color: #CA8409;"></i>
                                        Category <span class="text-danger">*</span>
                                    </label>
                                    <select name="cat_id" id="cat_id" class="form-control rounded-pill border-0 bg-light" 
                                            style="padding: 10px 20px; border: 2px solid transparent; transition: all 0.2s;"
                                            onchange="this.style.borderColor='#2151A0'; getSubcat(this.value)" required>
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
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-600 mb-2" style="color: #2c3e50;">
                                        <i class="fas fa-folder-open mr-1" style="color: #CA8409;"></i>
                                        Sub Category <span class="text-danger">*</span>
                                    </label>
                                    <select name="subcat_id" id="subcat_id" class="form-control rounded-pill border-0 bg-light" 
                                            style="padding: 10px 20px;"
                                            onchange="getFinalcat(this.value)" required>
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
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-600 mb-2" style="color: #2c3e50;">
                                        <i class="fas fa-tags mr-1" style="color: #CA8409;"></i>
                                        Final Category <span class="text-danger">*</span>
                                    </label>
                                    <select name="finalcat_id" id="finalcat_id" class="form-control rounded-pill border-0 bg-light" 
                                            style="padding: 10px 20px;" required>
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

                            <!-- Offer Details -->
                            <div class="col-lg-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-600 mb-2" style="color: #2c3e50;">
                                        <i class="fas fa-heading mr-1" style="color: #CA8409;"></i>
                                        Offer Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control rounded-pill border-0 bg-light" 
                                           style="padding: 10px 20px;"
                                           placeholder="Enter offer title" 
                                           name="offer_title" id="offer_title"  
                                           value="<?php echo htmlspecialchars($offer_title); ?>" required>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-600 mb-2" style="color: #2c3e50;">
                                        <i class="fas fa-cubes mr-1" style="color: #CA8409;"></i>
                                        Quantity
                                    </label>
                                    <input type="text" class="form-control rounded-pill border-0 bg-light" 
                                           style="padding: 10px 20px;"
                                           placeholder="Enter quantity" 
                                           name="qty" id="qty"  
                                           value="<?php echo htmlspecialchars($qty); ?>">
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-600 mb-2" style="color: #2c3e50;">
                                        <i class="fas fa-balance-scale mr-1" style="color: #CA8409;"></i>
                                        Unit <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control rounded-pill border-0 bg-light" 
                                            style="padding: 10px 20px;" 
                                            name="unit" id="unit" required>
                                        <option value="">Select Unit</option>
                                        <option value="Kilogram" <?php if ($unit == "Kilogram")
                                            echo 'selected'; ?>>Kilogram</option>
                                        <option value="Nos" <?php if ($unit == "Nos")
                                            echo 'selected'; ?>>Nos</option>
                                        <option value="Tons" <?php if ($unit == "Tons")
                                            echo 'selected'; ?>>Tons</option>
                                        <option value="Units" <?php if ($unit == "Units")
                                            echo 'selected'; ?>>Units</option>
                                        <option value="Bag" <?php if ($unit == "Bag")
                                            echo 'selected'; ?>>Bag</option>
                                        <option value="Boxes" <?php if ($unit == "Boxes")
                                            echo 'selected'; ?>>Boxes</option>
                                        <option value="Litre" <?php if ($unit == "Litre")
                                            echo 'selected'; ?>>Litre</option>
                                        <option value="Meter" <?php if ($unit == "Meter")
                                            echo 'selected'; ?>>Meter</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="form-group mb-3">
                                    <label class="font-weight-600 mb-2" style="color: #2c3e50;">
                                        <i class="fas fa-align-left mr-1" style="color: #CA8409;"></i>
                                        Offer Description
                                    </label>
                                    <textarea class="form-control" rows="5" name="description" id="editor1" 
                                              style="border-radius: 15px; border: 2px solid #e9ecef; padding: 15px;">
                                        <?php echo$description; ?>
                                    </textarea>
                                </div>
                            </div>
                            

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-600 mb-2" style="color: #2c3e50;">
                                        <i class="fas fa-toggle-on mr-1" style="color: #CA8409;"></i>
                                        Status
                                    </label>
                                    <select name="status" class="form-control rounded-pill border-0 bg-light" 
                                            style="padding: 10px 20px;">
                                        <option value="Active" <?php if ($status == 'Active')
                                            echo 'selected'; ?>>
                                            <span class="badge badge-success">Active</span>
                                        </option>
                                        <option value="Inactive" <?php if ($status == 'Inactive')
                                            echo 'selected'; ?>>
                                            Inactive
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Information Section -->
                        <hr style="border-top: 2px dashed #e9ecef; margin: 30px 0;">
                        
                        <div class="d-flex align-items-center mb-4">
                            <div style="background: rgba(202,132,9,0.1); padding: 12px; border-radius: 12px; margin-right: 15px;">
                                <i class="fas fa-address-card" style="color: #CA8409; font-size: 24px;"></i>
                            </div>
                            <div>
                                <h4 class="mb-1" style="color: #2151A0; font-weight: 700;">Contact Information</h4>
                                <p class="text-muted mb-0">Contact details of the offer provider</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-600 mb-2" style="color: #2c3e50;">
                                        <i class="fas fa-user mr-1" style="color: #CA8409;"></i>
                                        Full Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control rounded-pill border-0 bg-light" 
                                           style="padding: 10px 20px;"
                                           placeholder="Enter full name" 
                                           name="name" id="name"  
                                           value="<?php echo htmlspecialchars($name); ?>" required>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-600 mb-2" style="color: #2c3e50;">
                                        <i class="fas fa-envelope mr-1" style="color: #CA8409;"></i>
                                        Email Address <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control rounded-pill border-0 bg-light" 
                                           style="padding: 10px 20px;"
                                           placeholder="Enter email address" 
                                           name="email" id="email"  
                                           value="<?php echo htmlspecialchars($email); ?>" required>
                                </div>
                            </div>

                            <div class="col-lg-2 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-600 mb-2" style="color: #2c3e50;">
                                        <i class="fas fa-mobile-alt mr-1" style="color: #CA8409;"></i>
                                        Mobile No <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control rounded-pill border-0 bg-light" 
                                           style="padding: 10px 20px;"
                                           placeholder="Mobile number" 
                                           name="mobile" id="mobile"  
                                           value="<?php echo htmlspecialchars($mobile); ?>" required>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-600 mb-2" style="color: #2c3e50;">
                                        <i class="fas fa-globe mr-1" style="color: #CA8409;"></i>
                                        Country <span class="text-danger">*</span>
                                    </label>
                                    <select name="country" class="form-control rounded-pill border-0 bg-light" 
                                            style="padding: 10px 20px;" 
                                            onChange="getStates(this.value);" required>
                                        <option value="">-- Select Country --</option>   
                                        <?php
                                        $countries = db_query("SELECT * FROM countries ORDER BY name");
                                        if ($countries) {
                                            while ($row = mysqli_fetch_array($countries)) {
                                                $selected = ($country == $row['name']) ? 'selected="selected"' : '';
                                                ?>
                                                        <option value="<?php echo htmlspecialchars($row['name']); ?>" <?php echo $selected; ?>>
                                                            <?php echo htmlspecialchars($row['name']); ?>
                                                        </option>
                                                        <?php
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="row mt-4">
                            <div class="col-12 text-center">
                                <button type="submit" class="btn px-5 py-3" 
                                        style="background: linear-gradient(45deg, #2151A0, #1a3e7c); color: white; border-radius: 50px; font-weight: 600; font-size: 16px; border: none; box-shadow: 0 8px 20px rgba(33,81,160,0.2);">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    <?php echo $id != '0' ? 'Update Offer' : 'Publish Offer'; ?>
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
// CKEditor
// CKEDITOR.replace('editor1', {
//     height: 200,
//     toolbar: [
//         { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike'] },
//         { name: 'paragraph', items: ['NumberedList', 'BulletedList'] },
//         { name: 'styles', items: ['Format', 'FontSize'] },
//         { name: 'colors', items: ['TextColor', 'BGColor'] }
//     ]
// });

// Category functions
function getSubcat(catId) {
    if (catId == "") {
        document.getElementById('subcat_id').innerHTML = '<option value="">-- Select Sub Category --</option>';
        document.getElementById('finalcat_id').innerHTML = '<option value="">-- Select Final Category --</option>';
        return;
    }
    
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_subcategories.php?cat_id=' + catId, true);
    xhr.onreadystatechange = function() {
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
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById('finalcat_id').innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}

// Form validation
function formValidation() {
    var cat_id = document.getElementById('cat_id').value;
    var subcat_id = document.getElementById('subcat_id').value;
    var finalcat_id = document.getElementById('finalcat_id').value;
    var offer_title = document.getElementById('offer_title').value;
    var name = document.getElementById('name').value;
    var email = document.getElementById('email').value;
    var mobile = document.getElementById('mobile').value;
    var country = document.querySelector('select[name="country"]').value;
    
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
    if (offer_title.trim() == '') {
        alert('Offer title is required');
        document.getElementById('offer_title').focus();
        return false;
    }
    if (name.trim() == '') {
        alert('Name is required');
        document.getElementById('name').focus();
        return false;
    }
    if (email.trim() == '') {
        alert('Email is required');
        document.getElementById('email').focus();
        return false;
    }
    
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        alert('Please enter a valid email address');
        document.getElementById('email').focus();
        return false;
    }
    
    if (mobile.trim() == '') {
        alert('Mobile number is required');
        document.getElementById('mobile').focus();
        return false;
    }
    
    var mobilePattern = /^[0-9]{10,12}$/;
    if (!mobilePattern.test(mobile.replace(/[^0-9]/g, ''))) {
        alert('Please enter a valid mobile number (10-12 digits)');
        document.getElementById('mobile').focus();
        return false;
    }
    
    if (country == '') {
        alert('Please select a country');
        return false;
    }
    
    return true;
}

// Input focus effects
document.querySelectorAll('.form-control').forEach(input => {
    input.addEventListener('focus', function() {
        this.style.borderColor = '#2151A0';
        this.style.backgroundColor = 'white';
    });
    
    input.addEventListener('blur', function() {
        this.style.borderColor = 'transparent';
        this.style.backgroundColor = '#f8f9fc';
    });
});
</script>
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
   <script>
                                CKEDITOR.replace('editor1');
                            </script>
<?php require_once("footer.php"); ?>