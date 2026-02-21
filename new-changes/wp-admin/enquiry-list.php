<?php
require_once("header.php");
?>
<style>
   h5.source-title {
      background: #009688;
      color: #fff;
      padding: 6px;
      width: 200px;
      font-weight: 600;
   }

   .v-middle {
      vertical-align: middle !important;
   }
</style>
<?php
// Initialize variables
$start = isset($_REQUEST['start']) ? intval($_REQUEST['start']) : 0;
$pagesize = isset($_REQUEST['pagesize']) ? intval($_REQUEST['pagesize']) : 0;
$pagesize = ($pagesize == 0) ? DEF_PAGE_SIZE : $pagesize;
$order_by = isset($_REQUEST['order_by']) ? $_REQUEST['order_by'] : 'enquiry_id';
$order_by2 = isset($_REQUEST['order_by2']) ? $_REQUEST['order_by2'] : 'desc';

if (is_post_back()) {
   $arr_ids = isset($_REQUEST['arr_ids']) ? $_REQUEST['arr_ids'] : array();
   if (is_array($arr_ids) && count($arr_ids) > 0) {
      // Sanitize IDs
      $arr_ids = array_map('intval', $arr_ids);
      $str_ids = implode(',', $arr_ids);

      if (isset($_REQUEST['Delete'])) {
         db_query("DELETE FROM tbl_enquiry WHERE enquiry_id IN ($str_ids)");
         $_SESSION["msg"] = "Selected enquiries are deleted.";
      }
   }

   $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'enquiries_list.php';
   header("Location: " . $referer);
   exit;
}

// Handle pagination
if (!class_exists('midas_pager_sql') && file_exists('includes/pagination.php')) {
   require_once('includes/pagination.php');
}

$sql = "SELECT * FROM tbl_enquiry WHERE 1 ";
$sql .= " ORDER BY $order_by $order_by2 ";
$sql .= " LIMIT $start, $pagesize ";

if (class_exists('midas_pager_sql')) {
   $pager = new midas_pager_sql($sql, $pagesize, $start);
} else {
   // Simple fallback pagination
   $result = db_query($sql);
   $total_result = db_query("SELECT COUNT(*) as total FROM tbl_enquiry WHERE 1");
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
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Email/Source</th>
                                    <th class="text-center">Mobile</th>
                                    <th class="text-center">Purpose</th>
                                    <th class="text-center">Country</th>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">
                                       <input name="check_all" type="checkbox" id="check_all" value="1"
                                          onclick="checkall(this.form)" />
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
                                       $enquiry_id = $line_raw['enquiry_id'] ?? 0;
                                       $enquiry_name = $line_raw['enquiry_name'] ?? '';
                                       $enquiry_email = $line_raw['enquiry_email'] ?? '';
                                       $enquiry_source = $line_raw['enquiry_source'] ?? '';
                                       $enquiry_subject = $line_raw['enquiry_subject'] ?? '';
                                       $enquiry_mobile = $line_raw['enquiry_mobile'] ?? '';
                                       $enquiry_detail = $line_raw['enquiry_detail'] ?? '';
                                       $country_name = $line_raw['country_name'] ?? '';
                                       $enquiry_add_date = $line_raw['enquiry_add_date'] ?? '';

                                       $css = ($css == 'trOdd') ? 'trEven' : 'trOdd';
                                       ?>
                                       <tr>
                                          <td class="text-center v-middle"><?php echo ++$cnt; ?></td>
                                          <td class="v-middle">
                                             <p>
                                                <a href="view-enquiry.php?enquiry_id=<?php echo $enquiry_id; ?>" target="_blank">
                                                   <i class="fa fa-search-plus fa-lg pull-left" style="color:#000"></i>&nbsp;
                                                   <?php echo htmlspecialchars($enquiry_name); ?>
                                                </a>
                                             </p>
                                          </td>
                                          <td class="text-center v-middle">
                                             <a href="mailto:<?php echo htmlspecialchars($enquiry_email); ?>">
                                                <?php echo htmlspecialchars($enquiry_email); ?>
                                             </a>
                                             <?php if (!empty($enquiry_source)) { ?>
                                                <div class="col-lg-12 bold source" align="center">
                                                   <h5 class="source-title">Enquiry From:
                                                      <?php echo htmlspecialchars($enquiry_source); ?></h5>
                                                   <?php if (!empty($enquiry_subject)) { ?>
                                                      <h5 class="source-title">Enquiry Subject:
                                                         <?php echo htmlspecialchars($enquiry_subject); ?></h5>
                                                   <?php } ?>
                                                </div>
                                             <?php } ?>
                                          </td>
                                          <td class="text-center v-middle">
                                             <a href="tel:<?php echo htmlspecialchars($enquiry_mobile); ?>">
                                                <?php echo htmlspecialchars($enquiry_mobile); ?>
                                             </a>
                                          </td>
                                          <td class="text-center v-middle">
                                             <?php echo htmlspecialchars($enquiry_detail); ?>
                                          </td>
                                          <td class="text-center v-middle">
                                             <?php echo htmlspecialchars($country_name); ?>
                                          </td>
                                          <td class="text-center v-middle">
                                             <?php echo date("d-M-Y", strtotime($enquiry_add_date)); ?>
                                          </td>
                                          <td class="text-center v-middle">
                                             <input name="arr_ids[]" type="checkbox" id="arr_ids_<?php echo $cnt; ?>"
                                                value="<?php echo $enquiry_id; ?>" />
                                          </td>
                                       </tr>
                                       <?php
                                    }
                                 }
                                 ?>
                                 <tr>
                                    <td colspan="8">
                                       <?php if (isset($_SESSION['sess_admin_type']) && $_SESSION['sess_admin_type'] == 'Admin') { ?>
                                          <button style="background-color:#CA0000;border:solid #CA0000" type="submit"
                                             name="Delete" onclick="return confirmDelete()"
                                             class="btn btn-primary pull-right ml5">Delete</button>
                                       <?php } ?>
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
                                 echo '<li><a href="enquiries_list.php?start=' . $prev_start . '&pagesize=' . $pagesize . '">&laquo;</a></li>';
                              }
                              // Pages
                              for ($i = 1; $i <= $total_pages; $i++) {
                                 $page_start = ($i - 1) * $pagesize;
                                 $active = ($i == $current_page) ? ' class="active"' : '';
                                 echo '<li' . $active . '><a href="enquiries_list.php?start=' . $page_start . '&pagesize=' . $pagesize . '">' . $i . '</a></li>';
                              }
                              // Next
                              if ($current_page < $total_pages) {
                                 $next_start = $current_page * $pagesize;
                                 echo '<li><a href="enquiries_list.php?start=' . $next_start . '&pagesize=' . $pagesize . '">&raquo;</a></li>';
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
         alert('Please select at least one enquiry to delete.');
         return false;
      }
      return confirm('Are you sure you want to delete the selected enquiries? This action cannot be undone.');
   }

   function validateForm() {
      return true;
   }
</script>

<?php require_once("footer.php"); ?>