<?php require_once("header.php"); ?>
<style>
    .v-middle {
        vertical-align: middle !important;
    }
</style>
<?php
// Initialize all variables to avoid undefined variable warnings
$start = isset($_REQUEST['start']) ? intval($_REQUEST['start']) : 0;
$pagesize = isset($_REQUEST['pagesize']) ? intval($_REQUEST['pagesize']) : DEF_PAGE_SIZE;
$pagesize = ($pagesize == 0) ? DEF_PAGE_SIZE : $pagesize;
$order_by = isset($_REQUEST['order_by']) ? $_REQUEST['order_by'] : 'status';
$order_by2 = isset($_REQUEST['order_by2']) ? $_REQUEST['order_by2'] : 'asc';

// Check if 'st' exists before using it
if (isset($_REQUEST['st']) && $_REQUEST['st'] != "") {
    $st = $_REQUEST['st'];
    $catID = isset($_REQUEST['pid']) ? $_REQUEST['pid'] : '';

    if ($st == 1) {
        $sql = "UPDATE tbl_offers SET status='Inactive' WHERE id='$catID' ";
        $res = db_query($sql);
        if ($res > 0) {
            $_SESSION["msg"] = "Selected offer is deactivated successfully.";
        }
    } else {
        $sql = "UPDATE tbl_offers SET status='Active' WHERE id='$catID' ";
        $res = db_query($sql);
        if ($res > 0) {
            $_SESSION["msg"] = "Selected offer is activated successfully.";
        }
    }
    header("location:leads_list.php");
    exit;
}

if (is_post_back()) {
    $count = "";
    $arr_ids = isset($_REQUEST['arr_ids']) ? $_REQUEST['arr_ids'] : array();
    if (is_array($arr_ids) && count($arr_ids) > 0) {
        $str_ids = implode(',', array_map('intval', $arr_ids)); // Sanitize IDs
        if (isset($_REQUEST['Activate']) || isset($_REQUEST['Activate_x'])) {
            db_query("UPDATE tbl_offers SET status='Active' WHERE id IN ($str_ids)");
            $_SESSION["msg"] = "Selected offers are activated.";
        } else if (isset($_REQUEST['Deactivate']) || isset($_REQUEST['Deactivate_x'])) {
            db_query("UPDATE tbl_offers SET status='Inactive' WHERE id IN ($str_ids)");
            $_SESSION["msg"] = "Selected offers are deactivated.";
        } else if (isset($_REQUEST['Delete'])) {
            $count = count($arr_ids);
            db_query("DELETE FROM tbl_offers WHERE id IN ($str_ids)");
            $_SESSION["msg"] = "Selected offers are deleted.";
        }
    }

    // Check if HTTP_REFERER exists
    $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'leads_list.php';
    header("Location: " . $referer);
    exit;
}

$sql = "SELECT * FROM tbl_offers WHERE 1";
$sql .= " ORDER BY $order_by $order_by2 ";
$sql .= " LIMIT $start, $pagesize ";

// Check if midas_pager_sql class exists, otherwise use fallback
if (class_exists('midas_pager_sql')) {
    $pager = new midas_pager_sql($sql, $pagesize, $start);
} else {
    // Simple fallback pagination
    $result = db_query($sql);
    $total_query = db_query("SELECT COUNT(*) as total FROM tbl_offers");
    $total_row = mysqli_fetch_assoc($total_query);
    $total_records = $total_row['total'];
    $pager = new stdClass();
    $pager->total_records = $total_records;
}

if ($pager->total_records > 0) {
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
            <a href="addedit-leads.php?id=0">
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
                    <strong>Success!&nbsp;&nbsp;&nbsp;</strong> <?php echo $_SESSION["msg"]; ?>
                </div>
                <?php
                unset($_SESSION["msg"]);
            } ?>

            <div class="col-sm-12">
                <div class="panel panel-bd lobidrag" data-edit-title='false' data-close='false' data-reload='false'>
                    <div class="panel-body">
                        <?php if (isset($pager->total_records) && $pager->total_records > 0) { ?>
                            <div class="table-responsive">
                                <form action="" method="post" enctype="multipart/form-data">
                                    <table id="dataTableExample1" class="table table-bordered table-striped table-hover">
                                        <thead>
                                            <tr class="info">
                                                <th class="text-center">S.No.</th>
                                                <th class="text-center">Offer Title</th>
                                                <th class="text-center">Qty/Unit</th>
                                                <th class="text-center">Name</th>
                                                <th class="text-center">Email</th>
                                                <th class="text-center">Mobile</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center">Action</th>
                                                <th class="text-center">
                                                    <input name="check_all" type="checkbox" id="check_all" value="1"
                                                        onclick="checkall(this.form)" />
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $cnt = 0;
                                            if (isset($result)) {
                                                while ($line_raw = mysqli_fetch_array($result)) {
                                                    $line = ms_display_value($line_raw);
                                                    $css = (isset($css) && $css == 'trOdd') ? 'trEven' : 'trOdd';
                                                    ?>
                                                    <tr>
                                                        <td class="text-center v-middle"><?php echo ++$cnt; ?></td>
                                                        <td class="text-center v-middle">
                                                            <p><?php echo htmlspecialchars($line_raw["offer_title"] ?? ''); ?></p>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <p><?php echo htmlspecialchars($line_raw['qty'] ?? ''); ?>/<?php echo htmlspecialchars($line_raw['unit'] ?? ''); ?>
                                                            </p>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <p><?php echo htmlspecialchars($line_raw["name"] ?? ''); ?></p>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <p><?php echo htmlspecialchars($line_raw["email"] ?? ''); ?></p>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <p><?php echo htmlspecialchars($line_raw["mobile"] ?? ''); ?></p>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <?php if (($line_raw["status"] ?? '') == "Active") { ?>
                                                                <a href="leads_list.php?st=1&pid=<?php echo $line_raw["id"]; ?>">
                                                                    <span class="label-custom label label-default">Active</span>
                                                                </a>
                                                            <?php } else { ?>
                                                                <a href="leads_list.php?st=0&pid=<?php echo $line_raw["id"]; ?>">
                                                                    <span class="label-danger label label-default">Inactive</span>
                                                                </a>
                                                            <?php } ?>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <a href="addedit-leads.php?id=<?php echo $line_raw["id"]; ?>">
                                                                <button type="button" class="btn btn-add btn-sm">
                                                                    <i class="fa fa-pencil"></i>
                                                                </button>
                                                            </a>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <input name="arr_ids[]" type="checkbox" id="arr_ids_<?php echo $cnt; ?>"
                                                                value="<?php echo $line_raw["id"]; ?>" />
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            <tr>
                                                <td colspan="8">
                                                    <?php if (isset($_SESSION['sess_admin_type']) && $_SESSION['sess_admin_type'] == 'Admin') { ?>
                                                        <button style="background-color:#CA0000;border:solid #CA0000"
                                                            type="submit" name="Delete" onClick="return select_chk()"
                                                            class="btn btn-primary pull-left ml5">Delete</button>
                                                    <?php } ?>
                                                    <button type="submit" name="Deactivate"
                                                        class="btn btn-danger pull-right mr5">Make Inactive</button>
                                                    <button type="submit" name="Activate"
                                                        class="btn btn-success pull-right mr5">Make Active</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </form>
                                <?php
                                // Simple pagination display if midas_pager_sql is not available
                                if (!class_exists('midas_pager_sql') && isset($total_records)) {
                                    $total_pages = ceil($total_records / $pagesize);
                                    $current_page = floor($start / $pagesize) + 1;
                                    if ($total_pages > 1) {
                                        echo '<div class="pagination">';
                                        for ($i = 1; $i <= $total_pages; $i++) {
                                            $new_start = ($i - 1) * $pagesize;
                                            $active = ($i == $current_page) ? 'class="active"' : '';
                                            echo '<a href="leads_list.php?start=' . $new_start . '&pagesize=' . $pagesize . '" ' . $active . '>' . $i . '</a> ';
                                        }
                                        echo '</div>';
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
<?php require_once("footer.php"); ?>