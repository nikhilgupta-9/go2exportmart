<?php 
require_once("header.php");
?>
<style>
    .v-middle {
        vertical-align:middle !important;
    }
</style>
<?php
// Initialize variables
$comp_id = isset($_REQUEST['comp_id']) ? $_REQUEST['comp_id'] : '';
$start = isset($_REQUEST['start']) ? intval($_REQUEST['start']) : 0;
$pagesize = isset($_REQUEST['pagesize']) ? intval($_REQUEST['pagesize']) : 0;
$pagesize = ($pagesize == 0) ? DEF_PAGE_SIZE : $pagesize;

// Check if 'st' parameter exists
if (isset($_REQUEST['st']) && $_REQUEST['st'] != "") {
    $st = $_REQUEST['st'];
    $catID = isset($_REQUEST['pid']) ? $_REQUEST['pid'] : '';
    
    if($st == 1) {
        $sql = "UPDATE tbl_products SET status='Inactive' WHERE id='$catID'";    
        $res = db_query($sql);    
        if($res > 0) {
            $_SESSION["msg"] = "Selected product is deactivated successfully.";    
        }    
    } else {
        $sql = "UPDATE tbl_products SET status='Active' WHERE id='$catID'";    
        $res = db_query($sql);    
        if($res > 0) {
            $_SESSION["msg"] = "Selected product is activated successfully.";    
        }    
    }
    header("location:comp_products.php?comp_id=$comp_id");
    exit;
}

if(is_post_back()) {
    $count = "";
    $arr_ids = isset($_REQUEST['arr_ids']) ? $_REQUEST['arr_ids'] : array();
    if(is_array($arr_ids) && count($arr_ids) > 0) {
        $str_ids = implode(',', $arr_ids); 
        if(isset($_REQUEST['Activate']) || isset($_REQUEST['Activate_x'])) {
            db_query("UPDATE tbl_products SET status='Active' WHERE id IN ($str_ids)");
            $_SESSION["msg"] = "Selected products are activated.";
        } else if(isset($_REQUEST['Deactivate']) || isset($_REQUEST['Deactivate_x'])) {
            db_query("UPDATE tbl_products SET status='Inactive' WHERE id IN ($str_ids)");
            $_SESSION["msg"] = "Selected products are deactivated.";
        } else if(isset($_REQUEST['Delete'])) {
            $count = count($arr_ids);    
            for($i = 0; $i < $count; $i++) {
                $old_img = db_scalar("SELECT image_name FROM tbl_products WHERE id='{$arr_ids[$i]}'");
                if($old_img && file_exists("../uploaded_files/$old_img")) {
                    @unlink("../uploaded_files/$old_img");
                }
            }

            db_query("DELETE FROM tbl_products WHERE id IN ($str_ids)");
            $_SESSION["msg"] = "Selected products are deleted.";
        }
    }
    
    if(isset($_REQUEST['Update'])) {
        $product_order_bys = isset($_REQUEST['product_order_by']) ? $_REQUEST['product_order_by'] : array();
        foreach($product_order_bys as $key => $value) {
            $key = intval($key);
            $value = intval($value);
            db_query("UPDATE tbl_products SET product_order_by='$value' WHERE id='$key'");
        }
        $_SESSION["msg"] = "Selected product(s) order updated";  
    }
    
    $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : "comp_products.php?comp_id=$comp_id";
    header("Location: " . $referer);
    exit;
}

$sql = "SELECT * FROM tbl_products WHERE comp_id='$comp_id'";
$sql .= " ORDER BY product_order_by ASC ";
$sql .= " LIMIT $start, $pagesize ";

// Handle pagination
$pager = null;
if(class_exists('midas_pager_sql')) {
    $pager = new midas_pager_sql($sql, $pagesize, $start);
} else {
    // Create a simple object
    $pager = new stdClass();
    $pager->total_records = 0;
    // Get total count
    $count_sql = "SELECT COUNT(*) as cnt FROM tbl_products WHERE comp_id='$comp_id'";
    $count_res = db_query($count_sql);
    if($count_res && $count_row = mysqli_fetch_array($count_res)) {
        $pager->total_records = $count_row[0];
    }
}

$result = null;
if(isset($pager->total_records) && $pager->total_records > 0) {
    $result = db_query($sql);
}
?>

<script language="JavaScript" type="text/javascript" src="../includes/general.js"></script>

<!-- =============================================== -->
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="header-icon">
        </div>
        <div class="header-title">
            <h1><br></h1>
            <small><br></small>

            <a href="addedit-comp-product.php?id=0&comp_id=<?php echo htmlspecialchars($comp_id); ?>">
                <button id="btn-go-back" type="button" class="btn btn-labeled btn-inverse m-b-5 pull-right">
                    <span class="btn-label"><i class="fa fa-plus" aria-hidden="true"></i></span>Add New
                </button>
            </a>

            <a href="companies_list.php" class="btn btn-link" style="float: right; font-size: 14px; margin: -20px 18px 0 0; border: solid thin #337ab785;">
                <i class="fa fa-chevron-circle-left" aria-hidden="true"></i> Go Back
            </a> 
        </div>
    </section>
    
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <?php if(isset($_SESSION["msg"]) && $_SESSION["msg"] != "") { ?>               
                <div class="alert alert-success alert-dismissable fade in text-center" style="background-color:#dff0d8;border:none; color:#000;margin:10px 0 0 0">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <strong>Success!&nbsp;&nbsp;&nbsp;</strong> <?php echo htmlspecialchars($_SESSION["msg"]); ?>
                </div>
                <?php 
                unset($_SESSION["msg"]);
            } ?>     

            <div class="col-sm-12">
                <div class="panel panel-bd lobidrag" data-edit-title='false' data-close='false' data-reload='false'>
                    <div class="panel-body">
                        <?php if(isset($pager->total_records) && $pager->total_records > 0) { ?>                       
                            <div class="table-responsive">
                                <form action="" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">                           
                                    <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                                        <thead>
                                            <tr class="info">                                      
                                                <th class="text-center">S.No.</th> 
                                                <th class="text-center">Image</th>           
                                                <th class="text-center">Product Name</th>
                                                <th class="text-center">Price</th>            
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Order By</th>
                                                <th class="text-center">Action</th>
                                                <th class="text-center">
                                                    <input name="check_all" type="checkbox" id="check_all" value="1" onclick="checkall(this.form)" />
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $cnt = 0;
                                            $css = '';
                                            if($result) {
                                                while($line_raw = mysqli_fetch_array($result)) {
                                                    // Don't use @extract - define variables explicitly
                                                    $id = $line_raw['id'] ?? 0;
                                                    $image_name = $line_raw['image_name'] ?? '';
                                                    $name = $line_raw['name'] ?? '';
                                                    $price = $line_raw['price'] ?? '';
                                                    $status = $line_raw['status'] ?? '';
                                                    $product_order_by = $line_raw['product_order_by'] ?? 0;
                                                    
                                                    $css = ($css == 'trOdd') ? 'trEven' : 'trOdd';
                                                    ?>                                   
                                                    <tr>
                                                        <td class="text-center v-middle"><?php echo ++$cnt; ?></td>
                                                        <td align="center">
                                                            <?php if(!empty($image_name)) { ?>                             
                                                                <img src="../uploaded_files/<?php echo htmlspecialchars($image_name); ?>" 
                                                                     class="thumbnail" 
                                                                     style="width:65px;height:65px; margin-top:0;margin-bottom:0" 
                                                                     alt="<?php echo htmlspecialchars($name); ?>" />
                                                            <?php } else { ?>
                                                                <img src="assets/dist/img/Noimage.png" 
                                                                     class="thumbnail" 
                                                                     style="width:65px;height:65px; margin-top:0;margin-bottom:0" 
                                                                     alt="No Image" />
                                                            <?php } ?>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <p><?php echo htmlspecialchars($name); ?></p>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <p><?php echo htmlspecialchars($price); ?></p>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <?php if($status == "Active") { ?>
                                                                <a href="comp_products.php?st=1&pid=<?php echo $id; ?>&comp_id=<?php echo htmlspecialchars($comp_id); ?>">
                                                                    <span class="label-custom label label-default">Active</span>
                                                                </a>
                                                            <?php } else { ?>
                                                                <a href="comp_products.php?st=0&pid=<?php echo $id; ?>&comp_id=<?php echo htmlspecialchars($comp_id); ?>">
                                                                    <span class="label-danger label label-default">Inactive</span>
                                                                </a>
                                                            <?php } ?>
                                                        </td>
                                                        <td class="v-middle" align="center">
                                                            <input type="number" 
                                                                   name="product_order_by[<?php echo $id; ?>]" 
                                                                   id="product_order_by_<?php echo $id; ?>" 
                                                                   value="<?php echo htmlspecialchars($product_order_by); ?>" 
                                                                   class="form-control" 
                                                                   style="width:60px" 
                                                                   min="0" />
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <a href="addedit-comp-product.php?id=<?php echo $id; ?>&comp_id=<?php echo htmlspecialchars($comp_id); ?>">
                                                                <button type="button" class="btn btn-add btn-sm">
                                                                    <i class="fa fa-pencil"></i>
                                                                </button>
                                                            </a>                                          
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <input name="arr_ids[]" 
                                                                   type="checkbox" 
                                                                   id="arr_ids_<?php echo $cnt; ?>" 
                                                                   value="<?php echo $id; ?>" />
                                                        </td>                                           
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            <tr>
                                                <td colspan="8">
                                                    <?php if(isset($_SESSION['sess_admin_type']) && $_SESSION['sess_admin_type'] == 'Admin') { ?>
                                                        <button style="background-color:#CA0000;border:solid #CA0000" 
                                                                type="submit" 
                                                                name="Delete" 
                                                                onclick="return confirmDelete()"  
                                                                class="btn btn-primary pull-left ml5">Delete</button>
                                                    <?php } ?>
                                                    <button type="submit" name="Update" class="btn btn-primary pull-right ml5">Update Order</button>
                                                    <button type="submit" name="Deactivate" class="btn btn-danger pull-right mr5">Make Inactive</button>
                                                    <button type="submit" name="Activate" class="btn btn-success pull-right mr5">Make Active</button>
                                                </td>
                                            </tr>                                    
                                        </tbody>
                                    </table>
                                </form>
                                
                                <?php 
                                if(isset($pager) && method_exists($pager, 'show_pager')) {
                                    echo $pager->show_pager();
                                } elseif(isset($pager->total_records)) {
                                    // Simple pagination fallback
                                    $total_pages = ceil($pager->total_records / $pagesize);
                                    $current_page = floor($start / $pagesize) + 1;
                                    if($total_pages > 1) {
                                        echo '<div class="text-center"><ul class="pagination">';
                                        // Previous
                                        if($current_page > 1) {
                                            $prev_start = ($current_page - 2) * $pagesize;
                                            echo '<li><a href="comp_products.php?comp_id=' . $comp_id . '&start=' . $prev_start . '&pagesize=' . $pagesize . '">&laquo;</a></li>';
                                        }
                                        // Pages
                                        for($i = 1; $i <= $total_pages; $i++) {
                                            $page_start = ($i - 1) * $pagesize;
                                            $active = ($i == $current_page) ? ' class="active"' : '';
                                            echo '<li' . $active . '><a href="comp_products.php?comp_id=' . $comp_id . '&start=' . $page_start . '&pagesize=' . $pagesize . '">' . $i . '</a></li>';
                                        }
                                        // Next
                                        if($current_page < $total_pages) {
                                            $next_start = $current_page * $pagesize;
                                            echo '<li><a href="comp_products.php?comp_id=' . $comp_id . '&start=' . $next_start . '&pagesize=' . $pagesize . '">&raquo;</a></li>';
                                        }
                                        echo '</ul></div>';
                                    }
                                }
                                ?>        
                            </div>
                        <?php } else { ?>
                            <div class="col-lg-12 msg text-center">Sorry, no records found.</div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
function checkall(form) {
    var check_all = document.getElementById('check_all');
    var checkboxes = form.querySelectorAll('input[name="arr_ids[]"]');
    
    for(var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = check_all.checked;
    }
}

function confirmDelete() {
    var checkboxes = document.querySelectorAll('input[name="arr_ids[]"]:checked');
    if(checkboxes.length === 0) {
        alert('Please select at least one product to delete.');
        return false;
    }
    return confirm('Are you sure you want to delete the selected products? This action cannot be undone.');
}

function validateForm() {
    // Add any additional validation here
    return true;
}
</script>

<?php require_once("footer.php"); ?>