<?php
require_once("header.php");
// require_once("left-nav.php");

// Define db_escape function if it doesn't exist
if (!function_exists('db_escape')) {
   function db_escape($string)
   {
      global $conn; // Assuming $conn is your database connection
      if (isset($conn) && is_object($conn)) {
         return mysqli_real_escape_string($conn, $string);
      }
      // Fallback if $conn is not available
      return addslashes($string);
   }
}
?>

<style>
   .v-middle {
      vertical-align: middle !important;
   }
</style>

<?php
// Initialize variables
$DelID = $_GET["DelID"] ?? '';
$st = $_GET["st"] ?? '';
$pageID = $_GET["pid"] ?? '';
$start = $_GET["start"] ?? 0;
$pagesize = $_GET["pagesize"] ?? (defined('DEF_PAGE_SIZE') ? DEF_PAGE_SIZE : 20);
$order_by = $_GET["order_by"] ?? 'header_status';
$order_by2 = $_GET["order_by2"] ?? 'asc';
$header_flash_title = $_GET["header_flash_title"] ?? '';

// Delete single record
if ($DelID != "") {
   $escaped_DelID = db_escape($DelID);
   $imgDel = db_scalar("SELECT header_logo FROM tbl_header WHERE header_id='$escaped_DelID'");
   $sql = "DELETE FROM tbl_header WHERE header_id='$escaped_DelID'";
   db_query($sql);
   if ($imgDel && file_exists("../header_files/" . $imgDel)) {
      unlink("../header_files/" . $imgDel);
   }
   header("location:manage-logo.php");
   exit;
}

// Status toggle
if ($st != "" && $pageID != "") {
   $st = intval($st);
   $escaped_pageID = db_escape($pageID);

   if ($st == 1) {
      $sql = "UPDATE tbl_header SET header_status='Inactive' WHERE header_id='$escaped_pageID'";
      $res = db_query($sql);
      if ($res) {
         $_SESSION["msg"] = "Selected logo is deactivated successfully.";
      }
   } else {
      $sql = "UPDATE tbl_header SET header_status='Active' WHERE header_id='$escaped_pageID'";
      $res = db_query($sql);
      if ($res) {
         $_SESSION["msg"] = "Selected logo is activated successfully.";
      }
   }

   header("location:manage-logo.php");
   exit;
}

// Bulk actions
if (is_post_back()) {
   $arr_ids = $_POST['arr_ids'] ?? [];

   if (is_array($arr_ids) && !empty($arr_ids)) {
      // Sanitize all IDs
      $sanitized_ids = array();
      foreach ($arr_ids as $id) {
         $sanitized_ids[] = db_escape($id);
      }
      $str_ids = implode("','", $sanitized_ids);

      if (isset($_POST['Delete'])) {
         foreach ($sanitized_ids as $id) {
            $qc_del = db_scalar("SELECT header_logo FROM tbl_header WHERE header_id='$id'");
            if ($qc_del && file_exists("../header_files/" . $qc_del)) {
               unlink("../header_files/" . $qc_del);
            }
            db_query("DELETE FROM tbl_header WHERE header_id='$id'");
         }
         $_SESSION["msg"] = "Selected logos deleted successfully.";

      } else if (isset($_POST['Activate'])) {
         $res = db_query("UPDATE tbl_header SET header_status = 'Active' WHERE header_id IN ('$str_ids')");
         if ($res) {
            $_SESSION["msg"] = "Selected logos activated successfully.";
         }

      } else if (isset($_POST['Deactivate'])) {
         $res = db_query("UPDATE tbl_header SET header_status = 'Inactive' WHERE header_id IN ('$str_ids')");
         if ($res) {
            $_SESSION["msg"] = "Selected logos deactivated successfully.";
         }
      }
   }

   // Redirect to current page
   $referer = $_SERVER['HTTP_REFERER'] ?? 'manage-logo.php';
   header("Location: " . $referer);
   exit;
}

// Pagination setup
$start = intval($start);
$pagesize = intval($pagesize);
$pagesize = ($pagesize == 0) ? (defined('DEF_PAGE_SIZE') ? DEF_PAGE_SIZE : 20) : $pagesize;

// Build SQL query
$sql = "SELECT * FROM tbl_header WHERE 1 ";
if (!empty($header_flash_title)) {
   $escaped_title = db_escape($header_flash_title);
   $sql .= " AND header_image_title LIKE '%$escaped_title%' ";
}
$sql .= " ORDER BY $order_by $order_by2 ";
$sql .= " LIMIT $start, $pagesize ";

// Initialize result variable
$result = null;
$pager = null;

// Check if pager class exists and create instance
if (class_exists('midas_pager_sql')) {
   $pager = new midas_pager_sql($sql, $pagesize, $start);
   if ($pager->total_records > 0) {
      $result = db_query($sql);
   }
} else {
   // Fallback if pager class doesn't exist
   $result = db_query($sql);
   if ($result && mysqli_num_rows($result) > 0) {
      // Create a simple pager if needed
      $total_records = db_scalar("SELECT COUNT(*) FROM tbl_header");
   }
}
?>

<script language="JavaScript" type="text/javascript" src="../includes/general.js"></script>

<!-- Content Wrapper -->
<div class="content-wrapper">
   <!-- Content Header -->
   <section class="content-header">
      <div class="header-icon">
         <i class="fa fa-picture-o" aria-hidden="true"></i>
      </div>
      <div class="header-title">

         <small>Manage Website Logos</small>

         <a href="addedit-logo.php">
            <button id="btn-go-back" type="button" class="btn btn-labeled btn-inverse m-b-5 pull-right">
               <span class="btn-label"><i class="fa fa-plus" aria-hidden="true"></i></span>Add New Logo
            </button>
         </a>
      </div>
   </section>

   <!-- Main content -->
   <section class="content">
      <div class="row">
         <?php if (isset($_SESSION["msg"]) && $_SESSION["msg"] != ""): ?>
            <div class="col-lg-12">
               <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <strong>Success!</strong> <?php echo htmlspecialchars($_SESSION["msg"]); ?>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
               </div>
            </div>
            <?php
            unset($_SESSION["msg"]);
         endif; ?>

         <div class="col-lg-12">
            <?php if (isset($pager) && $pager->total_records > 0): ?>
               <div class="row mb-3">
                  <div class="col-lg-6 text-left">
                     <?php echo $pager->show_displaying(); ?>
                  </div>
                  <div class="col-lg-6 text-right">
                     Records Per Page:
                     <?php
                     if (function_exists('pagesize_dropdown')) {
                        echo pagesize_dropdown('pagesize', $pagesize);
                     }
                     ?>
                  </div>
               </div>
            <?php endif; ?>
         </div>

         <div class="col-sm-12">
            <div class="panel panel-bd lobidrag" data-edit-title='false' data-close='false' data-reload='false'>
               <div class="panel-heading">
                  <div class="btn-group" id="buttonexport">
                     <h4>Logo List</h4>
                  </div>
               </div>

               <div class="panel-body">
                  <?php if (isset($result) && mysqli_num_rows($result) > 0): ?>
                     <div class="table-responsive">
                        <form action="" method="post" enctype="multipart/form-data" id="logo-form">
                           <table class="table table-bordered table-striped table-hover">
                              <thead>
                                 <tr class="info">
                                    <th class="text-center">S.No.</th>
                                    <th class="text-center">Logo Preview</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Actions</th>
                                    <th class="text-center">
                                       <input name="check_all" type="checkbox" id="check_all" value="1"
                                          onclick="checkall(this.form)" />
                                    </th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                 $cnt = 0;
                                 while ($line_raw = mysqli_fetch_array($result)) {
                                    $header_id = $line_raw['header_id'] ?? '';
                                    $header_logo = $line_raw['header_logo'] ?? '';
                                    $header_status = $line_raw['header_status'] ?? 'Inactive';

                                    // Alternate row colors
                                    $cnt++;
                                    $row_class = ($cnt % 2 == 0) ? 'even' : 'odd';
                                    ?>
                                    <tr class="<?php echo $row_class; ?>">
                                       <td class="text-center v-middle"><?php echo $cnt + $start; ?></td>
                                       <td class="text-center v-middle">
                                          <?php if (!empty($header_logo) && file_exists("../header_files/" . $header_logo)): ?>
                                             <img src="../header_files/<?php echo htmlspecialchars($header_logo); ?>"
                                                height="100" width="150" style="border:solid thin #ccc;padding:5px;" alt="Logo">
                                             <div class="small text-muted mt-1">
                                                <?php echo htmlspecialchars(basename($header_logo)); ?>
                                             </div>
                                          <?php else: ?>
                                             <span class="text-muted">No Image</span>
                                          <?php endif; ?>
                                       </td>
                                       <td class="text-center v-middle">
                                          <?php if ($header_status == "Active"): ?>
                                             <span class="badge bg-success">Active</span>
                                          <?php else: ?>
                                             <span class="badge bg-secondary">Inactive</span>
                                          <?php endif; ?>
                                       </td>
                                       <td class="text-center v-middle">
                                          <div class="btn-group btn-group-sm" role="group">
                                             <a href="addedit-logo.php?edit_header_id=<?php echo urlencode($header_id); ?>"
                                                class="btn btn-primary" title="Edit">
                                                <i class="fa fa-pencil"></i>
                                             </a>

                                             <?php if ($header_status == "Active"): ?>
                                                <a href="manage-logo.php?st=1&pid=<?php echo urlencode($header_id); ?>"
                                                   class="btn btn-warning" title="Deactivate"
                                                   onclick="return confirm('Are you sure you want to deactivate this logo?')">
                                                   <i class="fa fa-ban"></i>
                                                </a>
                                             <?php else: ?>
                                                <a href="manage-logo.php?st=0&pid=<?php echo urlencode($header_id); ?>"
                                                   class="btn btn-success" title="Activate"
                                                   onclick="return confirm('Are you sure you want to activate this logo?')">
                                                   <i class="fa fa-check"></i>
                                                </a>
                                             <?php endif; ?>

                                             <a href="manage-logo.php?DelID=<?php echo urlencode($header_id); ?>"
                                                class="btn btn-danger" title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this logo? This action cannot be undone.')">
                                                <i class="fa fa-trash"></i>
                                             </a>
                                          </div>
                                       </td>
                                       <td class="text-center v-middle">
                                          <input name="arr_ids[]" type="checkbox" id="arr_ids_<?php echo $header_id; ?>"
                                             value="<?php echo htmlspecialchars($header_id); ?>" />
                                       </td>
                                    </tr>
                                 <?php } ?>
                              </tbody>
                              <tfoot>
                                 <tr>
                                    <td colspan="5">
                                       <div class="d-flex justify-content-between">
                                          <div>
                                             <button type="submit" name="Delete" class="btn btn-danger"
                                                onclick="return select_chk()">
                                                <i class="fa fa-trash"></i> Delete Selected
                                             </button>
                                          </div>
                                          <div>
                                             <button type="submit" name="Activate" class="btn btn-success mr-2"
                                                onclick="return select_chk()">
                                                <i class="fa fa-check"></i> Activate Selected
                                             </button>
                                             <button type="submit" name="Deactivate" class="btn btn-warning"
                                                onclick="return select_chk()">
                                                <i class="fa fa-ban"></i> Deactivate Selected
                                             </button>
                                          </div>
                                       </div>
                                    </td>
                                 </tr>
                              </tfoot>
                           </table>
                        </form>

                        <?php if (isset($pager)): ?>
                           <div class="mt-3">
                              <?php echo $pager->show_pager(); ?>
                           </div>
                        <?php endif; ?>
                     </div>
                  <?php else: ?>
                     <div class="text-center py-5">
                        <i class="fa fa-image fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">No Logos Found</h4>
                        <p>You haven't added any logos yet. Click "Add New Logo" to get started.</p>
                        <a href="addedit-logo.php" class="btn btn-primary">
                           <i class="fa fa-plus"></i> Add Your First Logo
                        </a>
                     </div>
                  <?php endif; ?>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>

<script>
   function select_chk() {
      var chks = document.querySelectorAll('input[name="arr_ids[]"]:checked');
      if (chks.length == 0) {
         alert("Please select at least one logo.");
         return false;
      }

      // Confirm based on action
      var form = document.getElementById('logo-form');
      var action = '';
      if (event.submitter) {
         action = event.submitter.name;
      }

      var message = '';
      switch (action) {
         case 'Delete':
            message = 'Are you sure you want to delete the selected logos? This action cannot be undone.';
            break;
         case 'Activate':
            message = 'Are you sure you want to activate the selected logos?';
            break;
         case 'Deactivate':
            message = 'Are you sure you want to deactivate the selected logos?';
            break;
         default:
            message = 'Are you sure you want to proceed?';
      }

      return confirm(message);
   }

   function checkall(form) {
      var check_all = document.getElementById('check_all');
      var checkboxes = document.querySelectorAll('input[name="arr_ids[]"]');

      for (var i = 0; i < checkboxes.length; i++) {
         checkboxes[i].checked = check_all.checked;
      }
   }
</script>

<?php require_once("footer.php"); ?>