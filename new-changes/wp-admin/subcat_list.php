<?php 
require_once("header.php");
$catID = isset($_REQUEST["catID"]) ? $_REQUEST["catID"] : '';
?>
<?php
// Initialize variables
$catID = isset($_REQUEST["catID"]) ? $_REQUEST["catID"] : '';

// Handle single status toggle
if (isset($_REQUEST['st']) && $_REQUEST['st'] !== '') {
    $st = $_REQUEST['st'];
    $subcatID = isset($_REQUEST['pid']) ? $_REQUEST['pid'] : '';

    if ($st == 1) {
        $sql = "UPDATE tbl_category SET category_status='Inactive' WHERE category_id='$subcatID'";
        $res = db_query($sql);
        if ($res) {
            $_SESSION["msg"] = "Selected category is deactivated successfully.";
        }
    } else {
        $sql = "UPDATE tbl_category SET category_status='Active' WHERE category_id='$subcatID'";
        $res = db_query($sql);
        if ($res) {
            $_SESSION["msg"] = "Selected category is activated successfully.";
        }
    }

    header("Location: subcat_list.php?catID=$catID");
    exit;
}

// Handle bulk delete
if (isset($_REQUEST["Delete"])) {
    $arr_ids = isset($_REQUEST["arr_ids"]) ? $_REQUEST["arr_ids"] : array();
    
    if (is_array($arr_ids) && count($arr_ids) > 0) {
        // Sanitize IDs
        $arr_ids = array_map('intval', $arr_ids);
        
        function del_sub($CAT) {
            $select = db_query("SELECT * FROM tbl_category WHERE category_parent_id='$CAT'");
            while ($SQL = mysqli_fetch_array($select)) {
                del_sub($SQL["category_id"]);
                $delete = db_query("DELETE FROM tbl_category WHERE category_parent_id='{$SQL['category_id']}'");
                
                // DELETE SUB CATEGORY AND PRODUCTS MORE IMAGES
                $del_image = db_query("DELETE FROM tbl_category_image WHERE category_image_cat_id='{$SQL['category_id']}'");
            }
            
            // DELETE ALL CATEGORY MORE IMAGES FROM FOLDER
            $img_select = db_query("SELECT category_image_id, category_image_name FROM tbl_category_image WHERE category_image_cat_id='$CAT'");
            while ($sqlsel = mysqli_fetch_array($img_select)) {
                $imgName = $sqlsel["category_image_name"] ?? '';
                if ($imgName && file_exists("../category_more_images/$imgName")) {
                    @unlink("../category_more_images/$imgName");
                }
            }
            
            // DELETE ALL CATEGORY IMAGES FROM FOLDER
            $ct_img_result = db_query("SELECT category_image_name FROM tbl_category WHERE category_id='$CAT'");
            if ($ct_img_result && $ct_img = mysqli_fetch_array($ct_img_result)) {
                $imgName = $ct_img["category_image_name"] ?? '';
                if ($imgName && file_exists("../uploaded_files/$imgName")) {
                    @unlink("../uploaded_files/$imgName");
                }
            }
            
            $ct_banner_result = db_query("SELECT category_inner_banner FROM tbl_category WHERE category_id='$CAT'");
            if ($ct_banner_result && $ct_banner = mysqli_fetch_array($ct_banner_result)) {
                $bannerName = $ct_banner["category_inner_banner"] ?? '';
                if ($bannerName && file_exists("../uploaded_files/$bannerName")) {
                    @unlink("../uploaded_files/$bannerName");
                }
            }
            
            $del = db_query("DELETE FROM tbl_category WHERE category_id='$CAT'");
            $del_img = db_query("DELETE FROM tbl_category_image WHERE category_image_cat_id='$CAT'");
        }
        
        foreach ($arr_ids as $category_id) {
            del_sub($category_id);
        }
        
        $_SESSION["msg"] = "Selected categories deleted successfully.";
    }
}

// Handle other bulk operations
if (is_post_back()) {
    $arr_ids = isset($_REQUEST["arr_ids"]) ? $_REQUEST["arr_ids"] : array();
    
    if (is_array($arr_ids) && count($arr_ids) > 0) {
        // Sanitize IDs
        $arr_ids = array_map('intval', $arr_ids);
        $str_ids = implode(",", $arr_ids);
        
        if (isset($_REQUEST["Activate"]) || isset($_REQUEST["Activate_x"])) {
            db_query("UPDATE tbl_category SET category_status='Active' WHERE category_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected categories are activated.";
        } elseif (isset($_REQUEST["Deactivate"]) || isset($_REQUEST["Deactivate_x"])) {
            db_query("UPDATE tbl_category SET category_status='Inactive' WHERE category_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected categories are deactivated.";
        } elseif (isset($_REQUEST["set_home"]) || isset($_REQUEST["set_home_x"])) {
            db_query("UPDATE tbl_category SET category_for_home='Yes' WHERE category_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected categories are set for home.";
        } elseif (isset($_REQUEST["remove_home"]) || isset($_REQUEST["remove_home_x"])) {
            db_query("UPDATE tbl_category SET category_for_home='No' WHERE category_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected categories are removed from home.";
        } elseif (isset($_REQUEST["set_top"]) || isset($_REQUEST["set_top_x"])) {
            db_query("UPDATE tbl_category SET category_is_top='Yes' WHERE category_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected categories are set for top.";
        } elseif (isset($_REQUEST["remove_top"]) || isset($_REQUEST["remove_top_x"])) {
            db_query("UPDATE tbl_category SET category_is_top='No' WHERE category_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected categories are removed from top.";
        }
    }
    
    if (isset($_REQUEST["Update"])) {
        $category_order_bys = isset($_REQUEST["category_order_by"]) ? $_REQUEST["category_order_by"] : array();
        foreach ($category_order_bys as $key => $value) {
            $key = intval($key);
            $value = intval($value);
            db_query("UPDATE tbl_category SET category_order_by='$value' WHERE category_id='$key'");
        }
        $_SESSION["msg"] = "Selected category order is set.";
    }
    
    $referer = isset($_SERVER["HTTP_REFERER"]) ? $_SERVER["HTTP_REFERER"] : "subcat_list.php?catID=$catID";
    header("Location: " . $referer);
    exit();
}

// Pagination setup
$start = isset($_GET['start']) ? (int) $_GET['start'] : 0;
$pagesize = isset($_GET['pagesize']) ? (int) $_GET['pagesize'] : DEF_PAGE_SIZE;
$order_by = isset($_GET['order_by']) ? $_GET['order_by'] : 'category_status';
$order_by2 = isset($_GET['order_by2']) ? $_GET['order_by2'] : 'asc';
$category_name = isset($_GET['category_name']) ? $_GET['category_name'] : '';

// Get parent category name
$parent_category = '';
if ($catID) {
    $parent_result = db_query("SELECT category_name FROM tbl_category WHERE category_id='$catID'");
    if ($parent_row = mysqli_fetch_assoc($parent_result)) {
        $parent_category = $parent_row['category_name'] ?? '';
    }
}

// Handle pagination
if (!class_exists('midas_pager_sql') && file_exists('includes/pagination.php')) {
    require_once('includes/pagination.php');
}

$sql = "SELECT * FROM tbl_category WHERE 1 AND category_parent_id='$catID'";
$sql = apply_filter($sql, $category_name, "like", "category_name");
$sql .= " ORDER BY $order_by $order_by2 ";
$sql .= " LIMIT $start, $pagesize ";

if (class_exists('midas_pager_sql')) {
    $pager = new midas_pager_sql($sql, $pagesize, $start);
} else {
    // Simple fallback pagination
    $result = db_query($sql);
    $total_result = db_query("SELECT COUNT(*) as total FROM tbl_category WHERE category_parent_id='$catID'");
    $total_row = mysqli_fetch_assoc($total_result);
    $total_records = $total_row['total'] ?? 0;
    
    $pager = new stdClass();
    $pager->total_records = $total_records;
    $pager->start = $start;
    $pager->pagesize = $pagesize;
}

if (isset($pager->total_records) && $pager->total_records > 0) {
    $result = db_query($sql);
}
?>

<!-- =============================================== -->
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="header-icon"></div>
        <div class="header-title">
            <h1>Categories Management</h1>
            <small>
                <?php if ($parent_category): ?>
                    Subcategories of: <strong><?php echo htmlspecialchars($parent_category); ?></strong>
                <?php endif; ?>
            </small>
            
            <a href="addedit-subcategory.php?id=0&subCatID=<?php echo htmlspecialchars($catID); ?>">
                <button id="btn-go-back" type="button" class="btn btn-labeled btn-inverse m-b-5 pull-right">
                    <span class="btn-label"><i class="fa fa-plus" aria-hidden="true"></i></span>Add Sub Category
                </button>
            </a>
        </div>
    </section>
    
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <?php if (isset($_SESSION["msg"]) && $_SESSION["msg"] != "") { ?>
                <div class="alert alert-success alert-dismissable fade in text-center" 
                     style="background-color:#dff0d8;border:none; color:#000;margin:10px 0 0 0">
                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                    <strong>Success!&nbsp;&nbsp;&nbsp;</strong> <?php echo htmlspecialchars($_SESSION["msg"]); ?>
                </div>
                <?php 
                unset($_SESSION["msg"]);
            } ?>

            <div class="col-sm-12">
                <div class="admin-card">
                    <div class="card-header" style="background: #f8f9fa; padding: 15px; border-bottom: 1px solid #eaeaea;">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 style="margin: 0; color: #333;">
                                    <i class="fas fa-list-alt mr-2"></i>Sub Categories List
                                    <?php if (isset($pager->total_records)): ?>
                                        <span class="badge badge-primary ml-2"><?php echo $pager->total_records; ?> items</span>
                                    <?php endif; ?>
                                </h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <?php if ($catID): ?>
                                    <a href="subcat_list.php" class="btn btn-outline-secondary btn-sm">
                                        <i class="fas fa-arrow-left"></i> Back to Main Categories
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <?php if (isset($pager->total_records) && $pager->total_records > 0) { ?>
                            <div class="table-responsive">
                                <form action="" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                                    <table class="admin-table">
                                        <thead>
                                            <tr class="info">
                                                <th class="text-center" width="5%">S.No.</th>
                                                <th class="text-center">Name</th>
                                                <th class="text-center" width="10%">Status</th>
                                                <th class="text-center" width="15%">Order</th>
                                                <th class="text-center" width="15%">Actions</th>
                                                <th class="text-center" width="5%">
                                                    <input name="check_all" type="checkbox" id="check_all" 
                                                           value="1" onclick="checkall(this.form)" />
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $cnt = 0;
                                            if (isset($result) && $result) {
                                                while ($line_raw = mysqli_fetch_array($result)) {
                                                    // Define variables explicitly
                                                    $category_id = $line_raw['category_id'] ?? 0;
                                                    $category_name = $line_raw['category_name'] ?? '';
                                                    $category_status = $line_raw['category_status'] ?? '';
                                                    $category_order_by = $line_raw['category_order_by'] ?? 0;
                                                    $category_for_home = $line_raw['category_for_home'] ?? '';
                                                    $category_is_top = $line_raw['category_is_top'] ?? '';
                                                    
                                                    $cnt++;
                                                    $row_class = ($cnt % 2 == 0) ? "even" : "odd";
                                                    ?>
                                                    <tr class="<?php echo $row_class; ?>">
                                                        <td class="text-center v-middle"><?php echo $cnt; ?></td>
                                                        <td class="v-middle">
                                                            <div class="d-flex align-items-center">
                                                                <a href="product_list.php?subcatid=<?php echo $category_id; ?>&catid=<?php echo htmlspecialchars($catID); ?>" 
                                                                   class="font-weight-bold text-primary">
                                                                    <?php echo htmlspecialchars($category_name); ?>
                                                                </a>
                                                                <i class="fas fa-arrow-right ml-2 text-muted"></i>
                                                                <div class="ml-3">
                                                                    <?php if ($category_for_home == "Yes") { ?>
                                                                        <span class="badge badge-success mr-1">
                                                                            <i class="fas fa-home"></i> Home
                                                                        </span>
                                                                    <?php } ?>
                                                                    <?php if ($category_is_top == "Yes") { ?>
                                                                        <span class="badge badge-warning">
                                                                            <i class="fas fa-star"></i> Top
                                                                        </span>
                                                                    <?php } ?>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <?php if ($category_status == "Active") { ?>
                                                                <a href="subcat_list.php?st=1&pid=<?php echo $category_id; ?>&catID=<?php echo htmlspecialchars($catID); ?>" 
                                                                   class="badge badge-success" 
                                                                   onclick="return confirm('Deactivate this category?')">
                                                                    Active
                                                                </a>
                                                            <?php } else { ?>
                                                                <a href="subcat_list.php?st=0&pid=<?php echo $category_id; ?>&catID=<?php echo htmlspecialchars($catID); ?>" 
                                                                   class="badge badge-danger" 
                                                                   onclick="return confirm('Activate this category?')">
                                                                    Inactive
                                                                </a>
                                                            <?php } ?>
                                                        </td>
                                                        <td class="v-middle" align="center">
                                                            <input type="number" 
                                                                   name="category_order_by[<?php echo $category_id; ?>]" 
                                                                   id="category_order_by_<?php echo $category_id; ?>" 
                                                                   value="<?php echo htmlspecialchars($category_order_by); ?>" 
                                                                   class="form-control form-control-sm" 
                                                                   style="width: 70px;" 
                                                                   min="0" />
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <div class="btn-group" role="group">
                                                                <a href="addedit-subcategory.php?id=<?php echo $category_id; ?>&subCatID=<?php echo htmlspecialchars($catID); ?>" 
                                                                   class="btn btn-sm btn-outline-primary" 
                                                                   title="Edit">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                <?php 
                                                                // Get subcategory count
                                                                $subcat_count = db_scalar("SELECT COUNT(*) FROM tbl_category WHERE category_parent_id='$category_id'");
                                                                ?>
                                                                <?php if ($subcat_count > 0): ?>
                                                                    <a href="subcat_list.php?catID=<?php echo $category_id; ?>" 
                                                                       class="btn btn-sm btn-outline-info" 
                                                                       title="View Subcategories (<?php echo $subcat_count; ?>)">
                                                                        <i class="fas fa-folder"></i> <?php echo $subcat_count; ?>
                                                                    </a>
                                                                <?php endif; ?>
                                                            </div>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <input name="arr_ids[]" type="checkbox" 
                                                                   id="arr_ids_<?php echo $cnt; ?>" 
                                                                   value="<?php echo $category_id; ?>" />
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            <tr>
                                                <td colspan="6">
                                                    <div class="d-flex justify-content-between align-items-center p-3 bg-light">
                                                        <div>
                                                            <?php if (isset($_SESSION["sess_admin_type"]) && $_SESSION["sess_admin_type"] == "Admin") { ?>
                                                                <button type="submit" 
                                                                        name="Delete" 
                                                                        onclick="return confirmDelete()" 
                                                                        class="btn btn-danger">
                                                                    <i class="fas fa-trash"></i> Delete Selected
                                                                </button>
                                                            <?php } ?>
                                                            
                                                            <div class="btn-group ml-2" role="group">
                                                                <button type="submit" name="set_home" class="btn btn-outline-secondary">
                                                                    <i class="fas fa-home"></i> Set Home
                                                                </button>
                                                                <button type="submit" name="remove_home" class="btn btn-outline-secondary">
                                                                    <i class="fas fa-home"></i> Remove Home
                                                                </button>
                                                            </div>
                                                        </div>
                                                        
                                                        <div>
                                                            <button type="submit" name="Update" class="btn btn-primary mr-2">
                                                                <i class="fas fa-save"></i> Update Order
                                                            </button>
                                                            
                                                            <div class="btn-group" role="group">
                                                                <button type="submit" name="Deactivate" class="btn btn-warning">
                                                                    <i class="fas fa-ban"></i> Inactivate
                                                                </button>
                                                                <button type="submit" name="Activate" class="btn btn-success">
                                                                    <i class="fas fa-check"></i> Activate
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </form>
                                
                                <?php 
                                if (isset($pager) && method_exists($pager, 'show_pager')) {
                                    echo $pager->show_pager();
                                } elseif (isset($total_records)) {
                                    // Simple pagination fallback
                                    $total_pages = ceil($total_records / $pagesize);
                                    $current_page = floor($start / $pagesize) + 1;
                                    if ($total_pages > 1) {
                                        echo '<div class="text-center mt-3"><ul class="pagination justify-content-center">';
                                        // Previous
                                        if ($current_page > 1) {
                                            $prev_start = ($current_page - 2) * $pagesize;
                                            echo '<li class="page-item"><a class="page-link" href="subcat_list.php?catID=' . $catID . '&start=' . $prev_start . '&pagesize=' . $pagesize . '">&laquo;</a></li>';
                                        }
                                        // Pages
                                        for ($i = 1; $i <= $total_pages; $i++) {
                                            $page_start = ($i - 1) * $pagesize;
                                            $active = ($i == $current_page) ? ' active' : '';
                                            echo '<li class="page-item' . $active . '"><a class="page-link" href="subcat_list.php?catID=' . $catID . '&start=' . $page_start . '&pagesize=' . $pagesize . '">' . $i . '</a></li>';
                                        }
                                        // Next
                                        if ($current_page < $total_pages) {
                                            $next_start = $current_page * $pagesize;
                                            echo '<li class="page-item"><a class="page-link" href="subcat_list.php?catID=' . $catID . '&start=' . $next_start . '&pagesize=' . $pagesize . '">&raquo;</a></li>';
                                        }
                                        echo '</ul></div>';
                                    }
                                }
                                ?>
                            </div>
                        <?php } else { ?>
                            <div class="text-center py-5">
                                <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">No Sub Categories Found</h4>
                                <p class="text-muted">Get started by adding your first sub category</p>
                                <a href="addedit-subcategory.php?id=0&subCatID=<?php echo htmlspecialchars($catID); ?>" 
                                   class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add First Sub Category
                                </a>
                            </div>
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
    
    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = check_all.checked;
    }
}

function confirmDelete() {
    var checkboxes = document.querySelectorAll('input[name="arr_ids[]"]:checked');
    if (checkboxes.length === 0) {
        alert('Please select at least one category to delete.');
        return false;
    }
    return confirm('Are you sure you want to delete the selected categories? This action will also delete all subcategories and cannot be undone.');
}

function validateForm() {
    return true;
}
</script>

<?php require_once("footer.php"); ?>