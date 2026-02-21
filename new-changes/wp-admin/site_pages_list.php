<?php 
require_once("header.php");

// Handle single status toggle
if (isset($_REQUEST['st']) && $_REQUEST['st'] !== '') {
    $st = $_REQUEST['st'];
    $pageID = isset($_REQUEST['pid']) ? $_REQUEST['pid'] : '';

    if ($st == 1) {
        $sql = "UPDATE tbl_site_pages SET site_pages_status='Inactive' WHERE site_pages_id='$pageID'";
        $res = db_query($sql);
        if ($res) {
            $_SESSION["msg"] = "Selected page is deactivated successfully.";
        }
    } else {
        $sql = "UPDATE tbl_site_pages SET site_pages_status='Active' WHERE site_pages_id='$pageID'";
        $res = db_query($sql);
        if ($res) {
            $_SESSION["msg"] = "Selected page is activated successfully.";
        }
    }

    header("Location: site_pages_list.php");
    exit;
}

// Handle bulk delete
if (isset($_REQUEST["Delete"])) {
    $arr_ids = isset($_REQUEST["arr_ids"]) ? $_REQUEST["arr_ids"] : array();
    
    if (is_array($arr_ids) && count($arr_ids) > 0) {
        // Sanitize IDs
        $arr_ids = array_map('intval', $arr_ids);
        
        foreach ($arr_ids as $page_id) {
            // Delete images from folder
            $page_result = db_query("SELECT site_pages_image_name, site_pages_inner_banner, page_background_image_name 
                                   FROM tbl_site_pages WHERE site_pages_id='$page_id'");
            if ($page_result && $page_row = mysqli_fetch_array($page_result)) {
                // Delete page image
                if (!empty($page_row["site_pages_image_name"]) && file_exists("../uploaded_files/" . $page_row["site_pages_image_name"])) {
                    @unlink("../uploaded_files/" . $page_row["site_pages_image_name"]);
                }
                // Delete inner banner
                if (!empty($page_row["site_pages_inner_banner"]) && file_exists("../uploaded_files/" . $page_row["site_pages_inner_banner"])) {
                    @unlink("../uploaded_files/" . $page_row["site_pages_inner_banner"]);
                }
                // Delete background image
                if (!empty($page_row["page_background_image_name"]) && file_exists("../uploaded_files/" . $page_row["page_background_image_name"])) {
                    @unlink("../uploaded_files/" . $page_row["page_background_image_name"]);
                }
            }
            
            // Delete from database
            $del = db_query("DELETE FROM tbl_site_pages WHERE site_pages_id='$page_id'");
        }
        
        $_SESSION["msg"] = "Selected pages deleted successfully.";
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
            db_query("UPDATE tbl_site_pages SET site_pages_status='Active' WHERE site_pages_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected pages are activated.";
        } elseif (isset($_REQUEST["Deactivate"]) || isset($_REQUEST["Deactivate_x"])) {
            db_query("UPDATE tbl_site_pages SET site_pages_status='Inactive' WHERE site_pages_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected pages are deactivated.";
        } elseif (isset($_REQUEST["set_header"]) || isset($_REQUEST["set_header_x"])) {
            db_query("UPDATE tbl_site_pages SET site_pages_show_in_header='Yes' WHERE site_pages_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected pages are set to show in header.";
        } elseif (isset($_REQUEST["remove_header"]) || isset($_REQUEST["remove_header_x"])) {
            db_query("UPDATE tbl_site_pages SET site_pages_show_in_header='No' WHERE site_pages_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected pages are removed from header.";
        } elseif (isset($_REQUEST["set_footer"]) || isset($_REQUEST["set_footer_x"])) {
            db_query("UPDATE tbl_site_pages SET site_pages_show_in_footer='Yes' WHERE site_pages_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected pages are set to show in footer.";
        } elseif (isset($_REQUEST["remove_footer"]) || isset($_REQUEST["remove_footer_x"])) {
            db_query("UPDATE tbl_site_pages SET site_pages_show_in_footer='No' WHERE site_pages_id IN ($str_ids)");
            $_SESSION["msg"] = "Selected pages are removed from footer.";
        }
    }
    
    if (isset($_REQUEST["Update"])) {
        $page_order_bys = isset($_REQUEST["page_order_by"]) ? $_REQUEST["page_order_by"] : array();
        foreach ($page_order_bys as $key => $value) {
            $key = intval($key);
            $value = intval($value);
            db_query("UPDATE tbl_site_pages SET site_pages_order_by='$value' WHERE site_pages_id='$key'");
        }
        $_SESSION["msg"] = "Selected page order is set.";
    }
    
    $referer = isset($_SERVER["HTTP_REFERER"]) ? $_SERVER["HTTP_REFERER"] : "site_pages_list.php";
    header("Location: " . $referer);
    exit();
}

// Pagination setup
$start = isset($_GET['start']) ? (int) $_GET['start'] : 0;
$pagesize = isset($_GET['pagesize']) ? (int) $_GET['pagesize'] : DEF_PAGE_SIZE;
$order_by = isset($_GET['order_by']) ? $_GET['order_by'] : 'site_pages_order_by';
$order_by2 = isset($_GET['order_by2']) ? $_GET['order_by2'] : 'asc';
$page_name = isset($_GET['page_name']) ? $_GET['page_name'] : '';

// Handle pagination
if (!class_exists('midas_pager_sql') && file_exists('includes/pagination.php')) {
    require_once('includes/pagination.php');
}

$sql = "SELECT * FROM tbl_site_pages WHERE 1=1";
if (!empty($page_name)) {
    $sql .= " AND site_pages_name LIKE '%" . db_escape($page_name) . "%'";
}
$sql .= " ORDER BY $order_by $order_by2 ";
$sql .= " LIMIT $start, $pagesize ";

if (class_exists('midas_pager_sql')) {
    $pager = new midas_pager_sql($sql, $pagesize, $start);
} else {
    // Simple fallback pagination
    $result = db_query($sql);
    $total_result = db_query("SELECT COUNT(*) as total FROM tbl_site_pages");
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
            <h2>Site Pages Management</h2>
            <div class="d-flex justify-content-between">
            <small>Manage all static pages of your website</small>
            
            <a href="addedit_site_page.php?id=0" class="r-0 mb-3">
                <button id="btn-go-back" type="button" class="btn btn-sm btn-outline-primary  m-b-5 pull-right">
                    <span class="btn-label"><i class="fa fa-plus" aria-hidden="true"></i></span>Add New Page
                </button>
            </a>
            </div>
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

            <!-- Search Box -->
            <div class="col-sm-12 mb-3">
                <div class="card">
                    <div class="card-body">
                        <form method="get" action="">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="input-group">
                                        <input type="text" name="page_name" class="form-control" 
                                               placeholder="Search by page name..." 
                                               value="<?php echo htmlspecialchars($page_name); ?>">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="submit">
                                                <i class="fas fa-search"></i> Search
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-right">
                                    <?php if (!empty($page_name)): ?>
                                        <a href="site_pages_list.php" class="btn btn-outline-secondary">
                                            Clear Search
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-sm-12">
                <div class="admin-card">
                    <div class="card-header" style="background: #f8f9fa; padding: 15px; border-bottom: 1px solid #eaeaea;">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 style="margin: 0; color: #333;">
                                    <i class="fas fa-file-alt mr-2"></i>Site Pages List
                                    <?php if (isset($pager->total_records)): ?>
                                        <span class="badge badge-primary ml-2"><?php echo $pager->total_records; ?> pages</span>
                                    <?php endif; ?>
                                </h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-outline-info btn-sm" onclick="window.location.reload()">
                                        <i class="fas fa-sync-alt"></i> Refresh
                                    </button>
                                </div>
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
                                                <th class="text-center">Page Details</th>
                                                <th class="text-center" width="10%">Display</th>
                                                <th class="text-center" width="10%">Status</th>
                                                <th class="text-center" width="10%">Order</th>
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
                                                while ($row = mysqli_fetch_array($result)) {
                                                    $page_id = $row['site_pages_id'] ?? 0;
                                                    $page_name = $row['site_pages_name'] ?? '';
                                                    $page_title = $row['site_pages_title'] ?? '';
                                                    $page_url = $row['site_pages_url'] ?? '';
                                                    $show_header = $row['site_pages_show_in_header'] ?? '';
                                                    $show_footer = $row['site_pages_show_in_footer'] ?? '';
                                                    $page_status = $row['site_pages_status'] ?? '';
                                                    $page_order = $row['site_pages_order_by'] ?? 0;
                                                    $page_image = $row['site_pages_image_name'] ?? '';
                                                    
                                                    $cnt++;
                                                    $row_class = ($cnt % 2 == 0) ? "even" : "odd";
                                                    ?>
                                                    <tr class="<?php echo $row_class; ?>">
                                                        <td class="text-center v-middle"><?php echo $cnt; ?></td>
                                                        <td class="v-middle">
                                                            <div class="d-flex align-items-start">
                                                                <?php if (!empty($page_image)): ?>
                                                                    <div class="mr-3">
                                                                        <img src="../uploaded_files/<?php echo htmlspecialchars($page_image); ?>" 
                                                                             alt="<?php echo htmlspecialchars($page_name); ?>" 
                                                                             style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                                                                    </div>
                                                                <?php endif; ?>
                                                                <div>
                                                                    <h6 class="mb-1 font-weight-bold">
                                                                        <a href="addedit_site_page.php?id=<?php echo $page_id; ?>" 
                                                                           class="text-primary">
                                                                            <?php echo htmlspecialchars($page_name); ?>
                                                                        </a>
                                                                    </h6>
                                                                    <?php if (!empty($page_title)): ?>
                                                                        <p class="mb-1 text-muted small">
                                                                            <?php echo htmlspecialchars($page_title); ?>
                                                                        </p>
                                                                    <?php endif; ?>
                                                                    <?php if (!empty($page_url)): ?>
                                                                        <p class="mb-0">
                                                                            <span class="badge badge-secondary">
                                                                                <i class="fas fa-link"></i> 
                                                                                /<?php echo htmlspecialchars($page_url); ?>.html
                                                                            </span>
                                                                        </p>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <div class="d-flex flex-column gap-1">
                                                                <?php if ($show_header == "Yes"): ?>
                                                                    <span class="badge badge-info" title="Shows in header">
                                                                        <i class="fas fa-header"></i> Header
                                                                    </span>
                                                                <?php endif; ?>
                                                                <?php if ($show_footer == "Yes"): ?>
                                                                    <span class="badge badge-dark" title="Shows in footer">
                                                                        <i class="fas fa-footer"></i> Footer
                                                                    </span>
                                                                <?php endif; ?>
                                                            </div>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <?php if ($page_status == "Active") { ?>
                                                                <a href="site_pages_list.php?st=1&pid=<?php echo $page_id; ?>" 
                                                                   class="badge badge-success" 
                                                                   onclick="return confirm('Deactivate this page?')">
                                                                    <i class="fas fa-check-circle"></i> Active
                                                                </a>
                                                            <?php } else { ?>
                                                                <a href="site_pages_list.php?st=0&pid=<?php echo $page_id; ?>" 
                                                                   class="badge badge-danger" 
                                                                   onclick="return confirm('Activate this page?')">
                                                                    <i class="fas fa-times-circle"></i> Inactive
                                                                </a>
                                                            <?php } ?>
                                                        </td>
                                                        <td class="v-middle" align="center">
                                                            <input type="number" 
                                                                   name="page_order_by[<?php echo $page_id; ?>]" 
                                                                   id="page_order_by_<?php echo $page_id; ?>" 
                                                                   value="<?php echo htmlspecialchars($page_order); ?>" 
                                                                   class="form-control form-control-sm" 
                                                                   style="width: 70px;" 
                                                                   min="0" />
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <div class="btn-group" role="group">
                                                                <a href="addedit_site_page.php?id=<?php echo $page_id; ?>" 
                                                                   class="btn btn-sm btn-outline-primary" 
                                                                   title="Edit">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                <?php if (!empty($page_url)): ?>
                                                                    <a href="<?php echo $site_url . '/' . htmlspecialchars($page_url) . '.html'; ?>" 
                                                                       target="_blank" 
                                                                       class="btn btn-sm btn-outline-success"
                                                                       title="View Page">
                                                                        <i class="fas fa-eye"></i>
                                                                    </a>
                                                                <?php endif; ?>
                                                                <?php if (isset($_SESSION["sess_admin_type"]) && $_SESSION["sess_admin_type"] == "Admin") { ?>
                                                                    <a href="javascript:void(0)" 
                                                                       onclick="if(confirm('Are you sure you want to delete this page?')){ window.location='site_pages_list.php?Delete=1&arr_ids[]=<?php echo $page_id; ?>'; }" 
                                                                       class="btn btn-sm btn-outline-danger"
                                                                       title="Delete">
                                                                        <i class="fas fa-trash"></i>
                                                                    </a>
                                                                <?php } ?>
                                                            </div>
                                                        </td>
                                                        <td class="text-center v-middle">
                                                            <input name="arr_ids[]" type="checkbox" 
                                                                   id="arr_ids_<?php echo $cnt; ?>" 
                                                                   value="<?php echo $page_id; ?>" />
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                            <tr>
                                                <td colspan="7">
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
                                                                <button type="submit" name="set_header" class="btn btn-outline-info">
                                                                    <i class="fas fa-header"></i> Show in Header
                                                                </button>
                                                                <button type="submit" name="remove_header" class="btn btn-outline-secondary">
                                                                    <i class="fas fa-header"></i> Hide from Header
                                                                </button>
                                                            </div>
                                                            
                                                            <div class="btn-group ml-2" role="group">
                                                                <button type="submit" name="set_footer" class="btn btn-outline-dark">
                                                                    <i class="fas fa-footer"></i> Show in Footer
                                                                </button>
                                                                <button type="submit" name="remove_footer" class="btn btn-outline-secondary">
                                                                    <i class="fas fa-footer"></i> Hide from Footer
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
                                    $total_pages = ceil($total_records / $pagesize);
                                    $current_page = floor($start / $pagesize) + 1;
                                    if ($total_pages > 1) {
                                        echo '<div class="text-center mt-3"><ul class="pagination justify-content-center">';
                                        // Previous
                                        if ($current_page > 1) {
                                            $prev_start = ($current_page - 2) * $pagesize;
                                            echo '<li class="page-item"><a class="page-link" href="site_pages_list.php?start=' . $prev_start . '&pagesize=' . $pagesize . '">&laquo;</a></li>';
                                        }
                                        // Pages
                                        for ($i = 1; $i <= $total_pages; $i++) {
                                            $page_start = ($i - 1) * $pagesize;
                                            $active = ($i == $current_page) ? ' active' : '';
                                            echo '<li class="page-item' . $active . '"><a class="page-link" href="site_pages_list.php?start=' . $page_start . '&pagesize=' . $pagesize . '">' . $i . '</a></li>';
                                        }
                                        // Next
                                        if ($current_page < $total_pages) {
                                            $next_start = $current_page * $pagesize;
                                            echo '<li class="page-item"><a class="page-link" href="site_pages_list.php?start=' . $next_start . '&pagesize=' . $pagesize . '">&raquo;</a></li>';
                                        }
                                        echo '</ul></div>';
                                    }
                                }
                                ?>
                            </div>
                        <?php } else { ?>
                            <div class="text-center py-5">
                                <i class="fas fa-file-alt fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">No Site Pages Found</h4>
                                <p class="text-muted">Get started by adding your first site page</p>
                                <a href="addedit_site_page.php?id=0" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add First Site Page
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
        alert('Please select at least one page to delete.');
        return false;
    }
    return confirm('Are you sure you want to delete the selected pages? This action cannot be undone.');
}

function validateForm() {
    return true;
}
</script>

<?php require_once("footer.php"); ?>