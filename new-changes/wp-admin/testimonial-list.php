<?php
require_once("header.php");
?>
<style>
    .v-middle {
        vertical-align: middle !important;
    }
</style>
<?php
// Initialize variables
$start = isset($_REQUEST['start']) ? intval($_REQUEST['start']) : 0;
$pagesize = isset($_REQUEST['pagesize']) ? intval($_REQUEST['pagesize']) : 0;
$pagesize = ($pagesize == 0) ? DEF_PAGE_SIZE : $pagesize;
$order_by = isset($_REQUEST['order_by']) ? $_REQUEST['order_by'] : 'test_status';
$order_by2 = isset($_REQUEST['order_by2']) ? $_REQUEST['order_by2'] : 'asc';
$testimonial_name = isset($_REQUEST['testimonial_name']) ? $_REQUEST['testimonial_name'] : '';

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
$sql .= " ORDER BY $order_by $order_by2 ";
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
            
            <a href="add-edit-testimonial.php?id=0">
                <button id="btn-go-back" type="button" class="btn btn-labeled btn-inverse m-b-5 pull-right">
                    <span class="btn-label"><i class="fa fa-plus" aria-hidden="true"></i></span>Add Testimonial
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
                                                   <th class="text-center">Given By/Company Name</th>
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
                                                     // Define variables explicitly instead of using @extract
                                                     $test_id = $line_raw['test_id'] ?? 0;
                                                     $test_given_by = $line_raw['test_given_by'] ?? '';
                                                     $test_comp_name = $line_raw['test_comp_name'] ?? '';
                                                     $test_status = $line_raw['test_status'] ?? '';
                                                     $test_order_by = $line_raw['test_order_by'] ?? 0;

                                                     $css = ($css == 'trOdd') ? 'trEven' : 'trOdd';
                                                     ?>
                                                             <tr>
                                                                 <td class="text-center v-middle"><?php echo ++$cnt; ?></td>
                                                                 <td class="text-center v-middle">
                                                                     <p><a href="Javascript:void(0)"><?php echo htmlspecialchars($test_given_by); ?></a></p>
                                                                     <p><a href="Javascript:void(0)" class="font-black bold"><?php echo htmlspecialchars($test_comp_name); ?></a></p>
                                                                 </td>
                                                                 <td class="text-center v-middle">
                                                                     <?php if ($test_status == "Active") { ?>
                                                                            <a href="testimonial-list.php?st=1&pid=<?php echo $test_id; ?>">
                                                                                <span class="label-custom label label-default">Active</span>
                                                                            </a>
                                                                     <?php } else { ?>
                                                                            <a href="testimonial-list.php?st=0&pid=<?php echo $test_id; ?>">
                                                                                <span class="label-danger label label-default">Inactive</span>
                                                                            </a>
                                                                     <?php } ?>
                                                                 </td>
                                                                 <td class="v-middle" align="center">
                                                                     <input type="number" 
                                                                            name="test_order_by[<?php echo $test_id; ?>]" 
                                                                            id="test_order_by_<?php echo $test_id; ?>" 
                                                                            value="<?php echo htmlspecialchars($test_order_by); ?>" 
                                                                            class="form-control" 
                                                                            style="width:60px" 
                                                                            min="0" />
                                                                 </td>
                                                                 <td class="text-center v-middle">
                                                                     <a href="add-edit-testimonial.php?id=<?php echo $test_id; ?>">
                                                                         <button type="button" class="btn btn-add btn-sm">
                                                                             <i class="fa fa-pencil"></i>
                                                                         </button>
                                                                     </a>
                                                                 </td>
                                                                 <td class="text-center v-middle">
                                                                     <input name="arr_ids[]" 
                                                                            type="checkbox" 
                                                                            id="arr_ids_<?php echo $cnt; ?>" 
                                                                            value="<?php echo $test_id; ?>" />
                                                                 </td>
                                                             </tr>
                                                             <?php
                                                  }
                                               }
                                               ?>
                                               <tr>
                                                   <td colspan="6">
                                                       <?php if (isset($_SESSION['sess_admin_type']) && $_SESSION['sess_admin_type'] == 'Admin') { ?>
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
                                            echo '<li><a href="testimonial-list.php?start=' . $prev_start . '&pagesize=' . $pagesize . '">&laquo;</a></li>';
                                         }
                                         // Pages
                                         for ($i = 1; $i <= $total_pages; $i++) {
                                            $page_start = ($i - 1) * $pagesize;
                                            $active = ($i == $current_page) ? ' class="active"' : '';
                                            echo '<li' . $active . '><a href="testimonial-list.php?start=' . $page_start . '&pagesize=' . $pagesize . '">' . $i . '</a></li>';
                                         }
                                         // Next
                                         if ($current_page < $total_pages) {
                                            $next_start = $current_page * $pagesize;
                                            echo '<li><a href="testimonial-list.php?start=' . $next_start . '&pagesize=' . $pagesize . '">&raquo;</a></li>';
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
        alert('Please select at least one testimonial to delete.');
        return false;
    }
    return confirm('Are you sure you want to delete the selected testimonials? This action cannot be undone.');
}

function validateForm() {
    return true;
}
</script>

<?php require_once("footer.php"); ?>