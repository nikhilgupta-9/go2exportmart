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
                cat_id = '" . mysqli_real_escape_string($GLOBALS['conn'], $cat_id) . "',
                subcat_id = '" . mysqli_real_escape_string($GLOBALS['conn'], $subcat_id) . "',
                finalcat_id = '" . mysqli_real_escape_string($GLOBALS['conn'], $finalcat_id) . "',      
                name = '" . mysqli_real_escape_string($GLOBALS['conn'], $name) . "',
                offer_title = '" . mysqli_real_escape_string($GLOBALS['conn'], $offer_title) . "',
                url = '" . mysqli_real_escape_string($GLOBALS['conn'], $url) . "',
                status = '" . mysqli_real_escape_string($GLOBALS['conn'], $status) . "',
                qty = '" . mysqli_real_escape_string($GLOBALS['conn'], $qty) . "',
                unit = '" . mysqli_real_escape_string($GLOBALS['conn'], $unit) . "',
                mobile = '" . mysqli_real_escape_string($GLOBALS['conn'], $mobile) . "',
                email = '" . mysqli_real_escape_string($GLOBALS['conn'], $email) . "',
                country = '" . mysqli_real_escape_string($GLOBALS['conn'], $country) . "',
                description = '" . mysqli_real_escape_string($GLOBALS['conn'], $description) . "',
                is_post_by_admin = '" . mysqli_real_escape_string($GLOBALS['conn'], $is_post_by_admin) . "',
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
                cat_id = '" . mysqli_real_escape_string($GLOBALS['conn'], $cat_id) . "',
                subcat_id = '" . mysqli_real_escape_string($GLOBALS['conn'], $subcat_id) . "',
                finalcat_id = '" . mysqli_real_escape_string($GLOBALS['conn'], $finalcat_id) . "',      
                name = '" . mysqli_real_escape_string($GLOBALS['conn'], $name) . "',
                offer_title = '" . mysqli_real_escape_string($GLOBALS['conn'], $offer_title) . "',
                url = '" . mysqli_real_escape_string($GLOBALS['conn'], $url) . "',
                status = '" . mysqli_real_escape_string($GLOBALS['conn'], $status) . "',
                qty = '" . mysqli_real_escape_string($GLOBALS['conn'], $qty) . "',
                unit = '" . mysqli_real_escape_string($GLOBALS['conn'], $unit) . "',
                mobile = '" . mysqli_real_escape_string($GLOBALS['conn'], $mobile) . "',
                email = '" . mysqli_real_escape_string($GLOBALS['conn'], $email) . "',
                country = '" . mysqli_real_escape_string($GLOBALS['conn'], $country) . "',
                description = '" . mysqli_real_escape_string($GLOBALS['conn'], $description) . "',
                is_post_by_admin = '" . mysqli_real_escape_string($GLOBALS['conn'], $is_post_by_admin) . "',
                created_at = '$curr_date_time'";
                
        db_query($sql);
        $new_id = mysqli_insert_id($GLOBALS['conn']);
        $_SESSION["msg"] = "Offer added successfully!";
        header("Location:addedit-leads.php?id=$new_id");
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
            
            <a href="leads_list.php">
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
            <div class="alert alert-success alert-dismissable fade in text-center" style="background-color:#dff0d8;border:none; color:#000;margin:10px 0 10px 0">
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
                        <form name="form1" method="post" onsubmit="return formValidation()" enctype="multipart/form-data" class="col-sm-12">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                            
                            <div class="form-group col-lg-4">
                                <label>Category</label>
                                <select name="cat_id" id="cat_id" class="form-control" onChange="getSubcat(this.value)" required>
                                    <option value="">-- Select any --</option>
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

                            <div class="form-group col-lg-4">
                                <label>Sub Category</label>
                                <select name="subcat_id" id="subcat_id" class="form-control" onChange="getFinalcat(this.value)" required>
                                    <option value="">-- Select any --</option>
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

                            <div class="form-group col-lg-4">
                                <label>Final Category</label>
                                <select name="finalcat_id" id="finalcat_id" class="form-control" required>
                                    <option value="">-- Select any --</option>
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

                            <div class="form-group col-lg-6">
                                <label>Offer Title</label>
                                <input type="text" class="form-control" placeholder="Enter Offer title" 
                                       name="offer_title" id="offer_title"  
                                       value="<?php echo htmlspecialchars($offer_title); ?>" required>
                            </div>

                            <div class="form-group col-lg-2">
                                <label>Offer Qty</label>
                                <input type="text" class="form-control" placeholder="Offer Qty" 
                                       name="qty" id="qty"  
                                       value="<?php echo htmlspecialchars($qty); ?>">
                            </div>

                            <div class="form-group col-lg-2">
                                <label>Offer Unit</label>
                                <select class="form-control" name="unit" id="unit" required>
                                    <option value="" selected>Select Quantity Unit</option>
                                    <option value="Kilogram" <?php if ($unit == "Kilogram") echo 'selected'; ?>>Kilogram</option>
                                    <option value="Nos" <?php if ($unit == "Nos") echo 'selected'; ?>>Nos</option>
                                    <option value="Tons" <?php if ($unit == "Tons") echo 'selected'; ?>>Tons</option>
                                    <option value="Units" <?php if ($unit == "Units") echo 'selected'; ?>>Units</option>
                                    <optgroup label="--Others--"></optgroup>
                                    <option value="20' Container" <?php if ($unit == "20' Container") echo 'selected'; ?>>20' Container</option>
                                    <option value="40' Container" <?php if ($unit == "40' Container") echo 'selected'; ?>>40' Container</option>
                                    <option value="Bag" <?php if ($unit == "Bag") echo 'selected'; ?>>Bag</option>
                                    <option value="Barrel" <?php if ($unit == "Barrel") echo 'selected'; ?>>Barrel</option>
                                    <option value="Bottles" <?php if ($unit == "Bottles") echo 'selected'; ?>>Bottles</option>
                                    <option value="Boxes" <?php if ($unit == "Boxes") echo 'selected'; ?>>Boxes</option>
                                    <option value="Bushel" <?php if ($unit == "Bushel") echo 'selected'; ?>>Bushel</option>
                                    <option value="Cartons" <?php if ($unit == "Cartons") echo 'selected'; ?>>Cartons</option>
                                    <option value="Dozens" <?php if ($unit == "Dozens") echo 'selected'; ?>>Dozens</option>
                                    <option value="Foot" <?php if ($unit == "Foot") echo 'selected'; ?>>Foot</option>
                                    <option value="Gallon" <?php if ($unit == "Gallon") echo 'selected'; ?>>Gallon</option>
                                    <option value="Grams" <?php if ($unit == "Grams") echo 'selected'; ?>>Grams</option>
                                    <option value="Hectare" <?php if ($unit == "Hectare") echo 'selected'; ?>>Hectare</option>
                                    <option value="Kilometer" <?php if ($unit == "Kilometer") echo 'selected'; ?>>Kilometer</option>
                                    <option value="Litre" <?php if ($unit == "Litre") echo 'selected'; ?>>Litre</option>
                                    <option value="Long Ton" <?php if ($unit == "Long Ton") echo 'selected'; ?>>Long Ton</option>
                                    <option value="Meter" <?php if ($unit == "Meter") echo 'selected'; ?>>Meter</option>
                                    <option value="Metric Ton" <?php if ($unit == "Metric Ton") echo 'selected'; ?>>Metric Ton</option>
                                    <option value="Ounce" <?php if ($unit == "Ounce") echo 'selected'; ?>>Ounce</option>
                                    <option value="Packets" <?php if ($unit == "Packets") echo 'selected'; ?>>Packets</option>
                                    <option value="Packs" <?php if ($unit == "Packs") echo 'selected'; ?>>Packs</option>
                                    <option value="Pair" <?php if ($unit == "Pair") echo 'selected'; ?>>Pair</option>
                                    <option value="Piece" <?php if ($unit == "Piece") echo 'selected'; ?>>Piece</option>
                                    <option value="Pound" <?php if ($unit == "Pound") echo 'selected'; ?>>Pound</option>
                                    <option value="Reams" <?php if ($unit == "Reams") echo 'selected'; ?>>Reams</option>
                                    <option value="Rolls" <?php if ($unit == "Rolls") echo 'selected'; ?>>Rolls</option>
                                    <option value="Sets" <?php if ($unit == "Sets") echo 'selected'; ?>>Sets</option>
                                    <option value="Sheets" <?php if ($unit == "Sheets") echo 'selected'; ?>>Sheets</option>
                                    <option value="Short Ton" <?php if ($unit == "Short Ton") echo 'selected'; ?>>Short Ton</option>
                                    <option value="Square Feet" <?php if ($unit == "Square Feet") echo 'selected'; ?>>Square Feet</option>
                                    <option value="Square Meters" <?php if ($unit == "Square Meters") echo 'selected'; ?>>Square Meters</option>	
                                </select>
                            </div>

                            <div class="form-group col-lg-2">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="Active" <?php if ($status == 'Active') echo 'selected'; ?>>Active</option>
                                    <option value="Inactive" <?php if ($status == 'Inactive') echo 'selected'; ?>>Inactive</option>
                                </select>
                            </div>

                            <div class="form-group col-lg-12">
                                <label>Offer Description</label>
                                <textarea class="form-control" rows="4" name="description" id="editor1">
                                    <?php echo htmlspecialchars($description); ?>
                                </textarea>
                            </div>
                            
                            <script>
                                CKEDITOR.replace('editor1');
                            </script> 
                                                                                                                                            
                            <div class="col-lg-12" style="padding:0;background-color:#e8f1f3;margin:20px 0 20px 0">
                                <div class="btn-group" id="buttonexport">
                                    <a href="#">
                                        <h4 style="color:#000;font-weight:600;padding:5px">Contact Information</h4>
                                    </a>
                                </div>
                            </div>                             

                            <div class="form-group col-lg-3">
                                <label>Name</label>
                                <input type="text" class="form-control" placeholder="Enter name" 
                                       name="name" id="name"  
                                       value="<?php echo htmlspecialchars($name); ?>" required>
                            </div>

                            <div class="form-group col-lg-4">
                                <label>Email</label>
                                <input type="email" class="form-control" placeholder="Enter email" 
                                       name="email" id="email"  
                                       value="<?php echo htmlspecialchars($email); ?>" required>
                            </div>

                            <div class="form-group col-lg-2">
                                <label>Mobile no</label>
                                <input type="text" class="form-control" placeholder="Enter mobile no" 
                                       name="mobile" id="mobile"  
                                       value="<?php echo htmlspecialchars($mobile); ?>" required>
                            </div>

                            <div class="form-group col-lg-3">
                                <label for="country">Country</label>    
                                <select name="country" class="form-control" onChange="getStates(this.value);" required>
                                    <option value="">-- select any --</option>   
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

                            <div class="col-lg-12 reset-button">                                    
                                <button type="submit" class="btn btn-add">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
function getSubcat(catId) {
    if (catId == "") {
        document.getElementById('subcat_id').innerHTML = '<option value="">-- Select any --</option>';
        document.getElementById('finalcat_id').innerHTML = '<option value="">-- Select any --</option>';
        return;
    }
    
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_subcategories.php?cat_id=' + catId, true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState == 4 && xhr.status == 200) {
            document.getElementById('subcat_id').innerHTML = xhr.responseText;
            document.getElementById('finalcat_id').innerHTML = '<option value="">-- Select any --</option>';
        }
    };
    xhr.send();
}

function getFinalcat(subcatId) {
    if (subcatId == "") {
        document.getElementById('finalcat_id').innerHTML = '<option value="">-- Select any --</option>';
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
        return false;
    }
    if (subcat_id == '') {
        alert('Please select a sub category');
        return false;
    }
    if (finalcat_id == '') {
        alert('Please select a final category');
        return false;
    }
    if (offer_title.trim() == '') {
        alert('Offer title is required');
        return false;
    }
    if (name.trim() == '') {
        alert('Name is required');
        return false;
    }
    if (email.trim() == '') {
        alert('Email is required');
        return false;
    }
    if (mobile.trim() == '') {
        alert('Mobile number is required');
        return false;
    }
    if (country == '') {
        alert('Please select a country');
        return false;
    }
    
    // Email validation
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        alert('Please enter a valid email address');
        return false;
    }
    
    return true;
}
</script>

<?php require_once("footer.php"); ?>