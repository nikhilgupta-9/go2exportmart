<?php
require_once("header.php");
?>
<style>
    .v-middle {
        vertical-align: middle !important;
    }
</style>
<?php
// Initialize variables to avoid undefined warnings
$start = isset($_REQUEST['start']) ? intval($_REQUEST['start']) : 0;
$pagesize = isset($_REQUEST['pagesize']) ? intval($_REQUEST['pagesize']) : 0;
$pagesize = ($pagesize == 0) ? DEF_PAGE_SIZE : $pagesize;
$order_by = isset($_REQUEST['order_by']) ? $_REQUEST['order_by'] : '';
$order_by2 = isset($_REQUEST['order_by2']) ? $_REQUEST['order_by2'] : '';
$comp_name = isset($_REQUEST['comp_name']) ? $_REQUEST['comp_name'] : '';

// Check if 'st' parameter exists
if (isset($_REQUEST['st']) && $_REQUEST['st'] != "") {
    $st = $_REQUEST['st'];
    $catID = isset($_REQUEST['pid']) ? $_REQUEST['pid'] : '';

    if ($st == 1) {
        $sql = "UPDATE tbl_companies SET comp_status='Inactive' WHERE id='$catID' ";
        $res = db_query($sql);
        if ($res > 0) {
            $_SESSION["msg"] = "Selected company is deactivated successfully.";
        }
    } else {
        $sql = "UPDATE tbl_companies SET comp_status='Active' WHERE id='$catID' ";
        $res = db_query($sql);
        if ($res > 0) {
            $_SESSION["msg"] = "Selected company is activated successfully.";
        }
    }
    header("location:companies_list.php");
    exit;
}

if (is_post_back()) {
    $count = "";
    $arr_ids = isset($_REQUEST['arr_ids']) ? $_REQUEST['arr_ids'] : [];
    if (is_array($arr_ids) && !empty($arr_ids)) {
        // Sanitize IDs to prevent SQL injection
        $arr_ids = array_map('intval', $arr_ids);
        $str_ids = implode(',', $arr_ids);

        if (isset($_REQUEST['Activate']) || isset($_REQUEST['Activate_x'])) {
            db_query("UPDATE tbl_companies SET comp_status='Active' WHERE id IN ($str_ids)");
            $_SESSION["msg"] = "Selected companies are activated.";
        } else if (isset($_REQUEST['Deactivate']) || isset($_REQUEST['Deactivate_x'])) {
            db_query("UPDATE tbl_companies SET comp_status='Inactive' WHERE id IN ($str_ids)");
            $_SESSION["msg"] = "Selected companies are deactivated.";
        } else if (isset($_REQUEST['Delete'])) {
            $count = count($arr_ids);
            for ($i = 0; $i < $count; $i++) {
                // DELETE PRODUCTS
                $prds = db_query("SELECT * FROM tbl_products WHERE comp_id='{$arr_ids[$i]}'");
                if ($prds) {
                    while ($data = mysqli_fetch_array($prds)) {
                        $prd_img = $data['image_name'] ?? '';
                        if ($prd_img) {
                            @unlink("../uploaded_files/$prd_img");
                        }
                        db_query("DELETE FROM tbl_products WHERE id='{$data['id']}'");
                    }
                }

                $old_img = db_scalar("SELECT comp_logo FROM tbl_companies WHERE id='{$arr_ids[$i]}'");
                if ($old_img) {
                    @unlink("../company_logo/$old_img");
                }
            }

            db_query("DELETE FROM tbl_companies WHERE id IN ($str_ids)");
            $_SESSION["msg"] = "Selected companies are deleted.";
        }
    }

    if (isset($_REQUEST['Update'])) {
        $comp_order_bys = $_REQUEST['comp_order_by'] ?? [];
        foreach ($comp_order_bys as $key => $value) {
            $key = intval($key);
            $value = intval($value);
            db_query("UPDATE tbl_companies SET comp_order_by='$value' WHERE id='$key'");
        }
        $_SESSION["msg"] = "Selected company(s) order updated";
    }

    $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'companies_list.php';
    header("Location: " . $referer);
    exit;
}

$sql = "SELECT * FROM tbl_companies WHERE 1 ";
$sql = apply_filter($sql, $comp_name, 'like', 'comp_name');
$sql .= " ORDER BY comp_order_by ASC ";
$sql .= " LIMIT $start, $pagesize ";

// Check if pagination class exists or include it
if (!class_exists('midas_pager_sql')) {
    // Try to include the pagination class
    $pagination_file = dirname(__FILE__) . '/includes/pagination.php';
    if (file_exists($pagination_file)) {
        require_once($pagination_file);
    }
}

// If class still doesn't exist, create a simple fallback
if (class_exists('midas_pager_sql')) {
    $pager = new midas_pager_sql($sql, $pagesize, $start);
} else {
    // Simple fallback pagination
    $result = db_query($sql);
    $total_result = db_query("SELECT COUNT(*) as total FROM tbl_companies");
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
            <a href="addedit-company.php?id=0">
                <button id="btn-go-back" type="button" class="btn btn-labeled btn-inverse m-b-5 pull-right">
                    <span class="btn-label"><i class="fa fa-plus" aria-hidden="true"></i></span>Add New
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
                <div class="panel panel-bd lobidrag" data-edit-title='false' data-close='false' data-reload='false'>
                    <div class="panel-body">
                        <?php if (isset($pager->total_records) && $pager->total_records > 0) { ?>
                                <div class="table-responsive">
                                    <form action="" method="post" enctype="multipart/form-data" onsubmit="return validateForm()">
                                        <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                                            <thead>
                                                <tr class="info">
                                                    <th class="text-center">S.No.</th>
                                                    <th class="text-center">Company Name</th>
                                                    <th class="text-center">Client Name</th>
                                                    <th class="text-center">Email</th>
                                                    <th class="text-center">Mobile No</th>
                                                    <th class="text-center">Products</th>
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
                                                if (isset($result) && $result) {
                                                    while ($line_raw = mysqli_fetch_array($result)) {
                                                        // Use ms_display_value if it exists
                                                        if (function_exists('ms_display_value')) {
                                                            $line = ms_display_value($line_raw);
                                                        } else {
                                                            $line = $line_raw; // Fallback
                                                        }

                                                        // Extract variables safely
                                                        $id = $line_raw['id'] ?? 0;
                                                        $comp_name_val = $line_raw['comp_name'] ?? '';
                                                        $client_name = $line_raw['name'] ?? '';
                                                        $comp_email = $line_raw['comp_email'] ?? '';
                                                        $comp_mobile = $line_raw['comp_mobile'] ?? '';
                                                        $comp_status = $line_raw['comp_status'] ?? '';
                                                        $comp_order_by = $line_raw['comp_order_by'] ?? 0;

                                                        $css = ($css == 'trOdd') ? 'trEven' : 'trOdd';
                                                        ?>
                                                                <tr>
                                                                    <td class="text-center v-middle"><?php echo ++$cnt; ?></td>
                                                                    <td class="text-center v-middle">
                                                                        <p><?php echo htmlspecialchars($comp_name_val); ?></p>
                                                                    </td>
                                                                    <td class="text-center v-middle">
                                                                        <p><?php echo htmlspecialchars($client_name); ?></p>
                                                                    </td>
                                                                    <td class="text-center v-middle">
                                                                        <p><?php echo htmlspecialchars($comp_email); ?></p>
                                                                    </td>
                                                                    <td class="text-center v-middle">
                                                                        <p><?php echo htmlspecialchars($comp_mobile); ?></p>
                                                                    </td>
                                                                    <td class="text-center v-middle">
                                                                        <p>
                                                                            <a href="comp_products.php?comp_id=<?php echo $id; ?>" class="btn btn-info btn-sm">
                                                                                <i class="fa fa-plus"></i> Products
                                                                            </a>
                                                                        </p>
                                                                    </td>
                                                                    <td class="text-center v-middle">
                                                                        <?php if ($comp_status == "Active") { ?>
                                                                                <a href="companies_list.php?st=1&pid=<?php echo $id; ?>">
                                                                                    <span class="label-custom label label-default">Active</span>
                                                                                </a>
                                                                        <?php } else { ?>
                                                                                <a href="companies_list.php?st=0&pid=<?php echo $id; ?>">
                                                                                    <span class="label-danger label label-default">Inactive</span>
                                                                                </a>
                                                                        <?php } ?>
                                                                    </td>
                                                                    <td class="v-middle" align="center">
                                                                        <input type="number" name="comp_order_by[<?php echo $id; ?>]" 
                                                                               id="comp_order_by_<?php echo $id; ?>" 
                                                                               value="<?php echo $comp_order_by; ?>" 
                                                                               class="form-control" style="width:60px" min="0" />
                                                                    </td>
                                                                    <td class="text-center v-middle">
                                                                        <a href="addedit-company.php?id=<?php echo $id; ?>">
                                                                            <button type="button" class="btn btn-add btn-sm">
                                                                                <i class="fa fa-pencil"></i>
                                                                            </button>
                                                                        </a>
                                                                    </td>
                                                                    <td class="text-center v-middle">
                                                                        <input name="arr_ids[]" type="checkbox" 
                                                                               id="arr_ids_<?php echo $cnt; ?>" 
                                                                               value="<?php echo $id; ?>" />
                                                                    </td>
                                                                </tr>
                                                                <?php
                                                    }
                                                }
                                                ?>
                                                <tr>
                                                    <td colspan="10">
                                                        <?php if (isset($_SESSION['sess_admin_type']) && $_SESSION['sess_admin_type'] == 'Admin') { ?>
                                                                <button style="background-color:#CA0000;border:solid #CA0000" 
                                                                        type="submit" name="Delete" 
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
                                    // Display pagination
                                    if (isset($pager) && method_exists($pager, 'show_pager')) {
                                        echo $pager->show_pager();
                                    } elseif (isset($total_records)) {
                                        // Simple pagination fallback
                                        $total_pages = ceil($total_records / $pagesize);
                                        $current_page = floor($start / $pagesize) + 1;
                                        if ($total_pages > 1) {
                                            echo '<div class="text-center"><ul class="pagination">';
                                            // Previous
                                            if ($current_page > 1) {
                                                $prev_start = ($current_page - 2) * $pagesize;
                                                echo '<li><a href="companies_list.php?start=' . $prev_start . '&pagesize=' . $pagesize . '">&laquo;</a></li>';
                                            }
                                            // Pages
                                            for ($i = 1; $i <= $total_pages; $i++) {
                                                $page_start = ($i - 1) * $pagesize;
                                                $active = ($i == $current_page) ? ' class="active"' : '';
                                                echo '<li' . $active . '><a href="companies_list.php?start=' . $page_start . '&pagesize=' . $pagesize . '">' . $i . '</a></li>';
                                            }
                                            // Next
                                            if ($current_page < $total_pages) {
                                                $next_start = $current_page * $pagesize;
                                                echo '<li><a href="companies_list.php?start=' . $next_start . '&pagesize=' . $pagesize . '">&raquo;</a></li>';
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
    
    for (var i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = check_all.checked;
    }
}

function confirmDelete() {
    var checkboxes = document.querySelectorAll('input[name="arr_ids[]"]:checked');
    if (checkboxes.length === 0) {
        alert('Please select at least one company to delete.');
        return false;
    }
    return confirm('Are you sure you want to delete the selected companies? This action cannot be undone.');
}

function validateForm() {
    // Add any additional validation here
    return true;
}
</script>

<?php require_once("footer.php"); ?>