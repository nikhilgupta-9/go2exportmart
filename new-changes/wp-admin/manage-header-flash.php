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
$DelID = isset($_GET["DelID"]) ? $_GET["DelID"] : '';
$start = isset($_REQUEST['start']) ? intval($_REQUEST['start']) : 0;
$pagesize = isset($_REQUEST['pagesize']) ? intval($_REQUEST['pagesize']) : 0;
$pagesize = ($pagesize == 0) ? DEF_PAGE_SIZE : $pagesize;
$order_by = isset($_REQUEST['order_by']) ? $_REQUEST['order_by'] : 'header_flash_status';
$order_by2 = isset($_REQUEST['order_by2']) ? $_REQUEST['order_by2'] : 'asc';
$header_flash_title = isset($_REQUEST['header_flash_title']) ? $_REQUEST['header_flash_title'] : '';

// Delete single record
if ($DelID != "") {
   $imgDel = db_scalar("SELECT header_flash_image_name FROM tbl_header_flash WHERE header_flash_id='$DelID'");
   if ($imgDel && file_exists("../flash_images/$imgDel")) {
      @unlink("../flash_images/$imgDel");
   }

   $sql = "DELETE FROM tbl_header_flash WHERE header_flash_id='$DelID'";
   db_query($sql);
   header("location:manage-header-flash.php");
   exit;
}

// Toggle status for single record
if (isset($_REQUEST['st']) && $_REQUEST['st'] != "") {
   $st = $_REQUEST['st'];
   $pageID = isset($_REQUEST['pid']) ? $_REQUEST['pid'] : '';

   if ($st == 1) {
      $sql = "UPDATE tbl_header_flash SET header_flash_status='Inactive' WHERE header_flash_id='$pageID'";
      $res = db_query($sql);
      if ($res > 0) {
         $_SESSION["msg"] = "Selected slider is deactivated successfully.";
      }
   } else {
      $sql = "UPDATE tbl_header_flash SET header_flash_status='Active' WHERE header_flash_id='$pageID'";
      $res = db_query($sql);
      if ($res > 0) {
         $_SESSION["msg"] = "Selected slider is activated successfully.";
      }
   }

   header("location:manage-header-flash.php");
   exit;
}

// Bulk operations
if (is_post_back()) {
   $arr_ids = isset($_REQUEST['arr_ids']) ? $_REQUEST['arr_ids'] : array();
   if (is_array($arr_ids) && count($arr_ids) > 0) {
      // Sanitize IDs
      $arr_ids = array_map('intval', $arr_ids);
      $str_ids = implode(',', $arr_ids);

      if (isset($_REQUEST['Delete']) || isset($_REQUEST['Delete_x'])) {
         for ($i = 0; $i < count($arr_ids); $i++) {
            $qc_del = db_scalar("SELECT header_flash_image_name FROM tbl_header_flash WHERE header_flash_id='{$arr_ids[$i]}'");
            if ($qc_del && file_exists("../flash_images/$qc_del")) {
               @unlink("../flash_images/$qc_del");
            }
            db_query("DELETE FROM tbl_header_flash WHERE header_flash_id='{$arr_ids[$i]}'");
         }
         $_SESSION["msg"] = "Selected sliders are deleted successfully.";

      } else if (isset($_REQUEST['Activate']) || isset($_REQUEST['Activate_x'])) {
         $res = db_query("UPDATE tbl_header_flash SET header_flash_status = 'Active' WHERE header_flash_id IN ($str_ids)");
         if ($res > 0) {
            $_SESSION["msg"] = "Selected sliders are activated successfully.";
         }

      } else if (isset($_REQUEST['Deactivate']) || isset($_REQUEST['Deactivate_x'])) {
         $res = db_query("UPDATE tbl_header_flash SET header_flash_status = 'Inactive' WHERE header_flash_id IN ($str_ids)");
         if ($res > 0) {
            $_SESSION["msg"] = "Selected sliders are deactivated successfully.";
         }
      }
   }

   if (isset($_REQUEST['Update'])) {
      $site_pages_order_by = isset($_REQUEST['site_pages_order_by']) ? $_REQUEST['site_pages_order_by'] : array();
      foreach ($site_pages_order_by as $key => $value) {
         $key = intval($key);
         $value = intval($value);
         db_query("UPDATE tbl_header_flash SET site_pages_order_by='$value' WHERE header_flash_id='$key'");
      }
   }

   $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'manage-header-flash.php';
   header("Location: " . $referer);
   exit;
}

// Handle pagination
if (!class_exists('midas_pager_sql') && file_exists('includes/pagination.php')) {
   require_once('includes/pagination.php');
}

$sql = "SELECT * FROM tbl_header_flash WHERE 1 AND header_flash_type='Main'";
$sql = apply_filter($sql, $header_flash_title, 'like', 'header_flash_title');
$sql .= " ORDER BY $order_by $order_by2 ";
$sql .= " LIMIT $start, $pagesize ";

if (class_exists('midas_pager_sql')) {
   $pager = new midas_pager_sql($sql, $pagesize, $start);
} else {
   // Simple fallback pagination
   $result = db_query($sql);
   $total_result = db_query("SELECT COUNT(*) as total FROM tbl_header_flash WHERE 1 AND header_flash_type='Main'");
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
            
            <a href="addedit-header-flash.php">
                <button id="btn-go-back" type="button" class="btn btn-labeled btn-inverse m-b-5 pull-right">
                    <span class="btn-label">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                    </span>Add New
                </button>
            </a>
        </div>
    </section>
    
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <?php if (isset($_SESSION["msg"]) && $_SESSION["msg"] != "") { ?>               
                   <div class="alert alert-success alert-dismissable fade in text-center" style="background-color:#dff0d8;border:none; color:#000;margin:10px 0 0 0">
                       <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                       <strong>Success!&nbsp;&nbsp;&nbsp;</strong> <?php echo htmlspecialchars($_SESSION["msg"]); ?>.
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
                                                   <th class="text-center">Image</th>    
                                                   <th class="text-center">Title</th>
                                                   <th class="text-center">Description</th> 
                                                   <th class="text-center">Status</th>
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
                                                     $header_flash_id = $line_raw['header_flash_id'] ?? 0;
                                                     $header_flash_image_name = $line_raw['header_flash_image_name'] ?? '';
                                                     $header_flash_title = $line_raw['header_flash_title'] ?? '';
                                                     $header_flash_description = $line_raw['header_flash_description'] ?? '';
                                                     $header_flash_status = $line_raw['header_flash_status'] ?? '';

                                                     $css = ($css == 'trOdd') ? 'trEven' : 'trOdd';
                                                     ?>                                   
                                                             <tr>
                                                                 <td class="text-center v-middle"><?php echo ++$cnt; ?></td>
                                                                 <td class="text-center v-middle">
                                                                     <a href="<?php echo SITE_WS_PATH; ?>" target="_blank">
                                                                         <img src="../flash_images/<?php echo htmlspecialchars($header_flash_image_name); ?>" 
                                                                              height="100" width="200"  
                                                                              style="border:solid thin #ccc;padding:5px;" 
                                                                              alt="<?php echo htmlspecialchars($header_flash_title); ?>">
                                                                     </a>
                                                                 </td>                            
                                                                 <td class="text-center v-middle"><?php echo htmlspecialchars($header_flash_title); ?></td>
                                                                 <td class="text-center v-middle"><?php echo htmlspecialchars($header_flash_description); ?></td>
                                                                 <td class="text-center v-middle">
                                                                     <?php if ($header_flash_status == "Active") { ?>
                                                                            <a href="manage-header-flash.php?st=1&pid=<?php echo $header_flash_id; ?>">
                                                                                <span class="label-custom label label-default">Active</span>
                                                                            </a>
                                                                     <?php } else { ?>
                                                                            <a href="manage-header-flash.php?st=0&pid=<?php echo $header_flash_id; ?>">
                                                                                <span class="label-danger label label-default">Inactive</span>
                                                                            </a>
                                                                     <?php } ?>
                                                                 </td>
                                                                 <td class="text-center v-middle">
                                                                     <a href="addedit-header-flash.php?header_flash_id=<?php echo $header_flash_id; ?>">
                                                                         <button type="button" class="btn btn-add btn-sm">
                                                                             <i class="fa fa-pencil"></i>
                                                                         </button>
                                                                     </a>                                          
                                                                     <a href="manage-header-flash.php?DelID=<?php echo $header_flash_id; ?>" 
                                                                        onclick="return confirm('Are you sure you want to delete this slider?')">
                                                                         <button type="button" class="btn btn-danger btn-sm">
                                                                             <i class="fa fa-trash"></i>
                                                                         </button>
                                                                     </a>                                          
                                                                 </td>
                                                                 <td class="text-center v-middle">
                                                                     <input name="arr_ids[]" type="checkbox" id="arr_ids_<?php echo $cnt; ?>" value="<?php echo $header_flash_id; ?>" />
                                                                 </td>                                           
                                                             </tr>
                                                             <?php
                                                  }
                                               }
                                               ?>
                                            
                                               <tr>
                                                   <td colspan="7">
                                                       <button type="submit" name="Delete" 
                                                               class="btn btn-danger pull-right mr5" 
                                                               onclick="return confirmDelete()">Delete</button>
                                                       <button type="submit" name="Deactivate"  
                                                               class="btn btn-warning pull-right mr5" 
                                                               onclick="return confirmBulkAction()">Make Inactive</button>
                                                       <button type="submit" name="Activate" 
                                                               class="btn btn-success pull-right mr5" 
                                                               onclick="return confirmBulkAction()">Make Active</button>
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
                                            echo '<li><a href="manage-header-flash.php?start=' . $prev_start . '&pagesize=' . $pagesize . '">&laquo;</a></li>';
                                         }
                                         // Pages
                                         for ($i = 1; $i <= $total_pages; $i++) {
                                            $page_start = ($i - 1) * $pagesize;
                                            $active = ($i == $current_page) ? ' class="active"' : '';
                                            echo '<li' . $active . '><a href="manage-header-flash.php?start=' . $page_start . '&pagesize=' . $pagesize . '">' . $i . '</a></li>';
                                         }
                                         // Next
                                         if ($current_page < $total_pages) {
                                            $next_start = $current_page * $pagesize;
                                            echo '<li><a href="manage-header-flash.php?start=' . $next_start . '&pagesize=' . $pagesize . '">&raquo;</a></li>';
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
        alert('Please select at least one slider to delete.');
        return false;
    }
    return confirm('Are you sure you want to delete the selected sliders? This action cannot be undone.');
}

function confirmBulkAction() {
    var checkboxes = document.querySelectorAll('input[name="arr_ids[]"]:checked');
    if (checkboxes.length === 0) {
        alert('Please select at least one slider.');
        return false;
    }
    return true;
}

function validateForm() {
    return true;
}
</script>

<?php require_once("footer.php"); ?>