<?php
require_once("header.php");
?>

<?php
// Initialize variables
$start = isset($_REQUEST['start']) ? intval($_REQUEST['start']) : 0;
$pagesize = isset($_REQUEST['pagesize']) ? intval($_REQUEST['pagesize']) : 0;
$pagesize = ($pagesize == 0) ? DEF_PAGE_SIZE : $pagesize;
$order_by = isset($_REQUEST['order_by']) ? $_REQUEST['order_by'] : 'test_status';
$order_by2 = isset($_REQUEST['order_by2']) ? $_REQUEST['order_by2'] : 'asc';
$testimonial_name = isset($_REQUEST['testimonial_name']) ? $_REQUEST['testimonial_name'] : '';

// Handle single delete via GET
if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'delete' && isset($_REQUEST['id'])) {
    $delete_id = intval($_REQUEST['id']);

    // Delete image file first
    $old_img = db_scalar("SELECT test_image_name FROM tbl_testimonial WHERE test_id='$delete_id'");
    if ($old_img && file_exists("../test_images/$old_img")) {
        @unlink("../test_images/$old_img");
    }

    db_query("DELETE FROM tbl_testimonial WHERE test_id = '$delete_id'");
    $_SESSION["msg"] = "Testimonial deleted successfully.";
    header("location: testimonial-list.php");
    exit;
}

// Toggle status for single record
if (isset($_REQUEST['st']) && $_REQUEST['st'] != "") {
    $st = $_REQUEST['st'];
    $catID = isset($_REQUEST['pid']) ? $_REQUEST['pid'] : '';

    if ($st == 1) {
        $sql = "UPDATE tbl_testimonial SET test_status='Inactive' WHERE test_id='$catID' ";
        $res = db_query($sql);
        if ($res > 0) {
            $_SESSION["msg"] = "Selected testimonial is deactivated successfully.";
        }
    } else {
        $sql = "UPDATE tbl_testimonial SET test_status='Active' WHERE test_id='$catID' ";
        $res = db_query($sql);
        if ($res > 0) {
            $_SESSION["msg"] = "Selected testimonial is activated successfully.";
        }
    }

    header("location:testimonial-list.php");
    exit;
}

// Bulk operations
if (is_post_back()) {
    $count = "";
    $arr_ids = isset($_REQUEST['arr_ids']) ? $_REQUEST['arr_ids'] : array();

    if (is_array($arr_ids) && count($arr_ids) > 0) {
        // Sanitize IDs
        $arr_ids = array_map('intval', $arr_ids);
        $str_ids = implode(',', $arr_ids);

        if (isset($_REQUEST['Activate']) || isset($_REQUEST['Activate_x'])) {
            db_query("UPDATE tbl_testimonial SET test_status='Active' WHERE test_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected testimonials are activated.";
        } else if (isset($_REQUEST['Deactivate']) || isset($_REQUEST['Deactivate_x'])) {
            db_query("UPDATE tbl_testimonial SET test_status='Inactive' WHERE test_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected testimonials are deactivated.";
        } else if (isset($_REQUEST['Delete'])) {
            $count = count($arr_ids);
            for ($i = 0; $i < $count; $i++) {
                $old_img = db_scalar("SELECT test_image_name FROM tbl_testimonial WHERE test_id='{$arr_ids[$i]}'");
                if ($old_img && file_exists("../test_images/$old_img")) {
                    @unlink("../test_images/$old_img");
                }
            }

            db_query("DELETE FROM tbl_testimonial WHERE test_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected testimonials are deleted.";
        }
    }

    if (isset($_REQUEST['Update'])) {
        $test_order_bys = isset($_REQUEST['test_order_by']) ? $_REQUEST['test_order_by'] : array();
        foreach ($test_order_bys as $key => $value) {
            $key = intval($key);
            $value = intval($value);
            db_query("UPDATE tbl_testimonial SET test_order_by='$value' WHERE test_id='$key'");
        }
        $_SESSION["msg"] = "Selected testimonial(s) order updated";
    }

    $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'testimonial-list.php';
    header("Location: " . $referer);
    exit;
}

// Handle pagination
if (!class_exists('midas_pager_sql') && file_exists('includes/pagination.php')) {
    require_once('includes/pagination.php');
}

$sql = "SELECT * FROM tbl_testimonial WHERE 1 ";
$sql = apply_filter($sql, $testimonial_name, 'like', 'test_given_by');
$sql .= " ORDER BY test_order_by ASC, test_id DESC ";
$sql .= " LIMIT $start, $pagesize ";

if (class_exists('midas_pager_sql')) {
    $pager = new midas_pager_sql($sql, $pagesize, $start);
} else {
    // Simple fallback pagination
    $result = db_query($sql);
    $total_result = db_query("SELECT COUNT(*) as total FROM tbl_testimonial WHERE 1");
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

<style>
    :root {
        --primary: #2151A0;
        --secondary: #CA8409;
    }

    .status-active {
        color: #28a745 !important;
        background: rgba(40, 167, 69, 0.1) !important;
        border-color: #28a745 !important;
    }

    .status-inactive {
        color: #dc3545 !important;
        background: rgba(220, 53, 69, 0.1) !important;
        border-color: #dc3545 !important;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(33, 81, 160, 0.02);
    }

    .order-input {
        width: 70px;
        text-align: center;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 5px;
        font-weight: 600;
        color: var(--primary);
    }

    .order-input:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(33, 81, 160, 0.1);
    }

    .pagination .page-item.active .page-link {
        background-color: var(--primary);
        border-color: var(--primary);
    }
</style>

<!-- Content Wrapper -->
<div class="content-wrapper bg-light">

    <!-- Page Header -->
    <div class="content-header">
        <div class="container-fluid px-4 py-3">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="m-0 font-weight-bold" style="color: #2151A0;">
                        <i class="fas fa-star mr-2" style="color: #CA8409;"></i>
                        Manage Testimonials
                    </h1>
                    <small class="text-muted">View and manage client testimonials</small>
                </div>
                <div class="col-sm-6">
                    <a href="add-edit-testimonial.php?id=0" class="btn float-right"
                        style="background: linear-gradient(45deg, #2151A0, #1a3e7c); color: white; border-radius: 50px; padding: 10px 25px; font-weight: 600; border: none; box-shadow: 0 5px 15px rgba(33,81,160,0.2);">
                        <i class="fas fa-plus mr-2"></i> Add Testimonial
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid px-4 pb-4">

            <!-- Success Message -->
            <?php if (isset($_SESSION["msg"]) && $_SESSION["msg"] != "") { ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0"
                    style="border-radius: 15px; background: white; border-left: 5px solid #28a745 !important; margin-bottom: 25px;">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <div class="d-flex align-items-center">
                        <div class="mr-3 bg-success rounded-circle p-2"
                            style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-check-circle text-white"></i>
                        </div>
                        <div>
                            <strong class="text-success">Success!</strong>
                            <span class="text-dark"><?php echo htmlspecialchars($_SESSION["msg"]); ?></span>
                        </div>
                    </div>
                </div>
                <?php unset($_SESSION["msg"]);
            } ?>

            <div class="card shadow-sm border-0 rounded-lg">
                <div class="card-body p-4">

                    <?php if (isset($pager->total_records) && $pager->total_records > 0) { ?>

                        <!-- Bulk Actions Bar -->
                        <form action="" method="post" enctype="multipart/form-data" id="bulkActionForm">
                            <div class="row mb-4 align-items-center">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle p-3 mr-3"
                                            style="width: 55px; height: 55px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-list-ul" style="color: #CA8409; font-size: 24px;"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-0 font-weight-bold" style="color: #2151A0;">
                                                All Testimonials (<?php echo number_format($pager->total_records); ?>)
                                            </h5>
                                            <small class="text-muted">Displaying <?php echo $start + 1; ?> -
                                                <?php echo min($start + $pagesize, $pager->total_records); ?></small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-end">
                                        <?php if (isset($_SESSION['sess_admin_type']) && $_SESSION['sess_admin_type'] == 'Admin') { ?>
                                            <button type="submit" name="Delete" onclick="return confirmBulkDelete()"
                                                class="btn btn-outline-danger mr-2 px-4 rounded-pill"
                                                style="border-width: 2px; font-weight: 600;">
                                                <i class="fas fa-trash-alt mr-2"></i>Delete
                                            </button>
                                        <?php } ?>
                                        <button type="submit" name="Deactivate" onclick="return selectChk()"
                                            class="btn btn-outline-warning mr-2 px-4 rounded-pill"
                                            style="border-width: 2px; color: #dc3545; border-color: #dc3545; font-weight: 600;">
                                            <i class="fas fa-ban mr-2"></i>Deactivate
                                        </button>
                                        <button type="submit" name="Activate" onclick="return selectChk()"
                                            class="btn btn-outline-success mr-2 px-4 rounded-pill"
                                            style="border-width: 2px; font-weight: 600;">
                                            <i class="fas fa-check-circle mr-2"></i>Activate
                                        </button>
                                        <button type="submit" name="Update" onclick="return selectChk()"
                                            class="btn px-4 rounded-pill"
                                            style="background: linear-gradient(45deg, #2151A0, #1a3e7c); color: white; border: none; font-weight: 600;">
                                            <i class="fas fa-sort-amount-up mr-2"></i>Update Order
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Responsive Table -->
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-4" style="min-width: 800px;">
                                    <thead>
                                        <tr
                                            style="background: linear-gradient(145deg, #f8f9fc, #f1f4f9); border-bottom: 3px solid #2151A0;">
                                            <th class="py-3 pl-4 rounded-left" style="border-top-left-radius: 15px;">#</th>
                                            <th class="py-3">Client/Company</th>
                                            <th class="py-3">Status</th>
                                            <th class="py-3">Order</th>
                                            <th class="py-3">Actions</th>
                                            <th class="py-3 pr-4 rounded-right text-center"
                                                style="border-top-right-radius: 15px;">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" id="check_all"
                                                        onclick="checkAll(this.form)">
                                                    <label class="custom-control-label" for="check_all"></label>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $cnt = 0;
                                        if (isset($result) && $result) {
                                            while ($line_raw = mysqli_fetch_array($result)) {
                                                $test_id = $line_raw['test_id'] ?? 0;
                                                $test_given_by = $line_raw['test_given_by'] ?? '';
                                                $test_comp_name = $line_raw['test_comp_name'] ?? '';
                                                $test_status = $line_raw['test_status'] ?? '';
                                                $test_order_by = $line_raw['test_order_by'] ?? 0;
                                                $cnt++;
                                                ?>
                                                <tr class="border-bottom">
                                                    <td class="pl-4 font-weight-bold" style="color: #2151A0;">
                                                        <?php echo $start + $cnt; ?>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex flex-column">
                                                            <span class="font-weight-bold text-dark">
                                                                <?php echo htmlspecialchars($test_given_by); ?>
                                                            </span>
                                                            <small class="text-muted">
                                                                <i class="fas fa-building mr-1" style="color: #CA8409;"></i>
                                                                <?php echo htmlspecialchars($test_comp_name); ?>
                                                            </small>
                                                            <small class="text-primary">
                                                                ID: #<?php echo str_pad($test_id, 4, '0', STR_PAD_LEFT); ?>
                                                            </small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <?php if ($test_status == "Active") { ?>
                                                            <a href="testimonial-list.php?st=1&pid=<?php echo $test_id; ?>"
                                                                class="text-decoration-none"
                                                                onclick="return confirm('Deactivate this testimonial?')">
                                                                <span class="badge badge-pill px-3 py-2 status-active"
                                                                    style="background: rgba(40,167,69,0.1); color: #28a745; border: 1px solid #28a745; font-weight: 500;">
                                                                    <i class="fas fa-circle mr-1" style="font-size: 8px;"></i>
                                                                    Active
                                                                </span>
                                                            </a>
                                                        <?php } else { ?>
                                                            <a href="testimonial-list.php?st=0&pid=<?php echo $test_id; ?>"
                                                                class="text-decoration-none"
                                                                onclick="return confirm('Activate this testimonial?')">
                                                                <span class="badge badge-pill px-3 py-2 status-inactive"
                                                                    style="background: rgba(220,53,69,0.1); color: #dc3545; border: 1px solid #dc3545; font-weight: 500;">
                                                                    <i class="fas fa-circle mr-1" style="font-size: 8px;"></i>
                                                                    Inactive
                                                                </span>
                                                            </a>
                                                        <?php } ?>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="test_order_by[<?php echo $test_id; ?>]"
                                                            value="<?php echo htmlspecialchars($test_order_by); ?>"
                                                            class="order-input" min="0" />
                                                    </td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <a href="add-edit-testimonial.php?id=<?php echo $test_id; ?>"
                                                                class="btn btn-sm rounded-circle mr-2"
                                                                style="background: rgba(33,81,160,0.1); color: #2151A0; width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;"
                                                                title="Edit Testimonial">
                                                                <i class="fas fa-pencil-alt"></i>
                                                            </a>
                                                            <?php if (isset($_SESSION['sess_admin_type']) && $_SESSION['sess_admin_type'] == 'Admin') { ?>
                                                                <a href="testimonial-list.php?action=delete&id=<?php echo $test_id; ?>"
                                                                    onclick="return confirm('Are you sure you want to delete this testimonial? This action cannot be undone.')"
                                                                    class="btn btn-sm rounded-circle"
                                                                    style="background: rgba(220,53,69,0.1); color: #dc3545; width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;"
                                                                    title="Delete Testimonial">
                                                                    <i class="fas fa-trash"></i>
                                                                </a>
                                                            <?php } ?>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="checkbox" class="custom-control-input" name="arr_ids[]"
                                                                id="arr_ids_<?php echo $cnt; ?>" value="<?php echo $test_id; ?>">
                                                            <label class="custom-control-label"
                                                                for="arr_ids_<?php echo $cnt; ?>"></label>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Bottom Bulk Actions -->
                            <div class="row mt-4 align-items-center">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <span class="mr-2 text-muted">Show:</span>
                                        <select class="form-control form-control-sm rounded-pill"
                                            style="width: 80px; background: #f8f9fc; border: 1px solid #e9ecef;"
                                            onchange="window.location='testimonial-list.php?pagesize='+this.value">
                                            <option value="10" <?php echo $pagesize == 10 ? 'selected' : ''; ?>>10</option>
                                            <option value="25" <?php echo $pagesize == 25 ? 'selected' : ''; ?>>25</option>
                                            <option value="50" <?php echo $pagesize == 50 ? 'selected' : ''; ?>>50</option>
                                            <option value="100" <?php echo $pagesize == 100 ? 'selected' : ''; ?>>100</option>
                                        </select>
                                        <span class="ml-2 text-muted">entries</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-end align-items-center">
                                        <?php if (isset($_SESSION['sess_admin_type']) && $_SESSION['sess_admin_type'] == 'Admin') { ?>
                                            <button type="submit" name="Delete" onclick="return confirmBulkDelete()"
                                                class="btn btn-outline-danger mr-2 px-4 rounded-pill">
                                                <i class="fas fa-trash-alt mr-2"></i>Delete
                                            </button>
                                        <?php } ?>
                                        <button type="submit" name="Deactivate" onclick="return selectChk()"
                                            class="btn btn-outline-warning mr-2 px-4 rounded-pill">
                                            <i class="fas fa-ban mr-2"></i>Deactivate
                                        </button>
                                        <button type="submit" name="Activate" onclick="return selectChk()"
                                            class="btn btn-outline-success mr-2 px-4 rounded-pill">
                                            <i class="fas fa-check-circle mr-2"></i>Activate
                                        </button>
                                        <button type="submit" name="Update" onclick="return selectChk()"
                                            class="btn px-4 rounded-pill"
                                            style="background: linear-gradient(45deg, #2151A0, #1a3e7c); color: white; border: none; font-weight: 600;">
                                            <i class="fas fa-sort-amount-up mr-2"></i>Update Order
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <!-- Pagination -->
                        <?php
                        if (!class_exists('midas_pager_sql') && isset($total_records)) {
                            $total_pages = ceil($total_records / $pagesize);
                            $current_page = floor($start / $pagesize) + 1;
                            if ($total_pages > 1) {
                                ?>
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <nav aria-label="Page navigation">
                                            <ul class="pagination justify-content-center">
                                                <li class="page-item <?php echo $current_page <= 1 ? 'disabled' : ''; ?>">
                                                    <a class="page-link rounded-pill mr-2 px-4"
                                                        href="?start=<?php echo ($current_page - 2) * $pagesize; ?>&pagesize=<?php echo $pagesize; ?>"
                                                        style="color: #2151A0; border: 2px solid #e9ecef; background: white;">
                                                        <i class="fas fa-chevron-left mr-1"></i> Previous
                                                    </a>
                                                </li>

                                                <?php
                                                $start_page = max(1, $current_page - 2);
                                                $end_page = min($total_pages, $current_page + 2);

                                                for ($i = $start_page; $i <= $end_page; $i++) {
                                                    $page_start = ($i - 1) * $pagesize;
                                                    $active = ($i == $current_page) ? 'active' : '';
                                                    ?>
                                                    <li class="page-item <?php echo $active; ?>">
                                                        <a class="page-link mx-1"
                                                            href="?start=<?php echo $page_start; ?>&pagesize=<?php echo $pagesize; ?>"
                                                            style="border-radius: 10px; color: <?php echo $active ? 'white' : '#2151A0'; ?>; background: <?php echo $active ? '#2151A0' : 'white'; ?>; border: 2px solid <?php echo $active ? '#2151A0' : '#e9ecef'; ?>; font-weight: 600; min-width: 45px; text-align: center;">
                                                            <?php echo $i; ?>
                                                        </a>
                                                    </li>
                                                <?php } ?>

                                                <li
                                                    class="page-item <?php echo $current_page >= $total_pages ? 'disabled' : ''; ?>">
                                                    <a class="page-link rounded-pill ml-2 px-4"
                                                        href="?start=<?php echo $current_page * $pagesize; ?>&pagesize=<?php echo $pagesize; ?>"
                                                        style="color: #2151A0; border: 2px solid #e9ecef; background: white;">
                                                        Next <i class="fas fa-chevron-right ml-1"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </nav>
                                    </div>
                                </div>
                                <?php
                            }
                        }
                        ?>

                    <?php } else { ?>

                        <!-- No Records Found -->
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-star fa-4x" style="color: #CA8409; opacity: 0.3;"></i>
                            </div>
                            <h4 class="font-weight-bold mb-2" style="color: #2151A0;">No Testimonials Found</h4>
                            <p class="text-muted mb-4">Get started by adding your first client testimonial</p>
                            <a href="add-edit-testimonial.php?id=0" class="btn px-5 py-3"
                                style="background: linear-gradient(45deg, #2151A0, #1a3e7c); color: white; border-radius: 50px; font-weight: 600; border: none; box-shadow: 0 8px 20px rgba(33,81,160,0.2);">
                                <i class="fas fa-plus mr-2"></i> Add Testimonial
                            </a>
                        </div>

                    <?php } ?>

                </div>
            </div>
        </div>
    </section>
</div>

<script>
    // Check all checkboxes
    function checkAll(form) {
        var checkAll = document.getElementById('check_all');
        var checkboxes = document.getElementsByName('arr_ids[]');

        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = checkAll.checked;
        }
    }

    // Check if any checkbox is selected for bulk actions
    function selectChk() {
        var checkboxes = document.getElementsByName('arr_ids[]');
        var checked = false;

        for (var i = 0; i < checkboxes.length; i++) {
            if (checkboxes[i].checked) {
                checked = true;
                break;
            }
        }

        if (!checked) {
            alert('Please select at least one testimonial to perform this action.');
            return false;
        }

        return true;
    }

    // Confirm bulk delete
    function confirmBulkDelete() {
        if (!selectChk()) {
            return false;
        }
        return confirm('Are you sure you want to delete the selected testimonials? This action cannot be undone.');
    }

    // Enhance table row hover
    document.addEventListener('DOMContentLoaded', function () {
        var rows = document.querySelectorAll('tbody tr');
        rows.forEach(function (row) {
            row.addEventListener('mouseenter', function () {
                this.style.backgroundColor = 'rgba(33, 81, 160, 0.02)';
            });
            row.addEventListener('mouseleave', function () {
                this.style.backgroundColor = '';
            });
        });
    });
</script>

<!-- Add Bootstrap Custom Checkbox CSS -->
<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-4-utilities/4.0.0/bootstrap-utilities.min.css">

<?php require_once("footer.php"); ?>