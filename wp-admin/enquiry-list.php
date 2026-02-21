<?php
require_once("header.php");
?>
<?php
// Initialize variables
$start = isset($_REQUEST['start']) ? intval($_REQUEST['start']) : 0;
$pagesize = isset($_REQUEST['pagesize']) ? intval($_REQUEST['pagesize']) : 0;
$pagesize = ($pagesize == 0) ? DEF_PAGE_SIZE : $pagesize;
$order_by = isset($_REQUEST['order_by']) ? $_REQUEST['order_by'] : 'enquiry_id';
$order_by2 = isset($_REQUEST['order_by2']) ? $_REQUEST['order_by2'] : 'desc';
$search_name = isset($_REQUEST['search_name']) ? $_REQUEST['search_name'] : '';

// Handle bulk operations
if (is_post_back()) {
   $arr_ids = isset($_REQUEST['arr_ids']) ? $_REQUEST['arr_ids'] : array();

   if (is_array($arr_ids) && count($arr_ids) > 0) {
      // Sanitize IDs
      $arr_ids = array_map('intval', $arr_ids);
      $str_ids = implode(',', $arr_ids);

      if (isset($_REQUEST['Delete']) || isset($_REQUEST['Delete_x'])) {
         db_query("DELETE FROM tbl_enquiry WHERE enquiry_id IN ($str_ids)");
         $_SESSION["msg"] = "Selected enquiries deleted successfully.";
      }
   }

   $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'enquiries-list.php';
   header("Location: " . $referer);
   exit;
}

// Handle single delete via GET
if (isset($_REQUEST['action']) && $_REQUEST['action'] == 'delete' && isset($_REQUEST['id'])) {
   $delete_id = intval($_REQUEST['id']);
   db_query("DELETE FROM tbl_enquiry WHERE enquiry_id = '$delete_id'");
   $_SESSION["msg"] = "Enquiry deleted successfully.";
   header("location: enquiries-list.php");
   exit;
}

// Handle pagination
if (!class_exists('midas_pager_sql') && file_exists('includes/pagination.php')) {
   require_once('includes/pagination.php');
}

// Build search condition
$search_condition = "WHERE 1 ";
if (!empty($search_name)) {
   $search_name = db_escape($search_name);
   $search_condition .= " AND (enquiry_name LIKE '%$search_name%' OR enquiry_email LIKE '%$search_name%' OR enquiry_mobile LIKE '%$search_name%') ";
}

$sql = "SELECT * FROM tbl_enquiry $search_condition ";
$sql .= " ORDER BY $order_by $order_by2 ";
$sql .= " LIMIT $start, $pagesize ";

if (class_exists('midas_pager_sql')) {
   $pager = new midas_pager_sql($sql, $pagesize, $start);
} else {
   // Simple fallback pagination
   $result = db_query($sql);
   $total_result = db_query("SELECT COUNT(*) as total FROM tbl_enquiry $search_condition");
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

   .enquiry-source {
      background: linear-gradient(135deg, #f5f7fa 0%, #e9ecf2 100%);
      border-radius: 20px;
      padding: 4px 12px;
      display: inline-block;
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--primary);
      border: 1px solid rgba(33, 81, 160, 0.1);
   }

   .enquiry-subject {
      background: rgba(202, 132, 9, 0.1);
      border-radius: 20px;
      padding: 4px 12px;
      display: inline-block;
      font-size: 0.85rem;
      color: var(--secondary);
      border: 1px solid rgba(202, 132, 9, 0.2);
      margin-top: 5px;
   }

   .detail-preview {
      max-width: 250px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      color: #6c757d;
      font-size: 0.9rem;
   }

   .contact-info {
      display: flex;
      flex-direction: column;
      gap: 4px;
   }

   .contact-info a {
      color: var(--primary);
      text-decoration: none;
      transition: color 0.3s ease;
   }

   .contact-info a:hover {
      color: var(--secondary);
   }

   .table-hover tbody tr:hover {
      background-color: rgba(33, 81, 160, 0.02);
   }

   .search-box {
      border: 2px solid #e9ecef;
      border-radius: 50px;
      padding: 10px 20px;
      transition: all 0.3s ease;
   }

   .search-box:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(33, 81, 160, 0.1);
      outline: none;
   }

   .pagination .page-item.active .page-link {
      background-color: var(--primary);
      border-color: var(--primary);
   }

   .badge-country {
      background: rgba(33, 81, 160, 0.1);
      color: var(--primary);
      padding: 5px 15px;
      border-radius: 50px;
      font-weight: 500;
      font-size: 0.85rem;
   }

   .date-badge {
      background: #e9ecef;
      padding: 5px 12px;
      border-radius: 50px;
      font-size: 0.85rem;
      color: #495057;
      display: inline-block;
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
                  <i class="fas fa-envelope mr-2" style="color: #CA8409;"></i>
                  Manage Enquiries
               </h1>
               <small class="text-muted">View and manage customer enquiries</small>
            </div>
            <div class="col-sm-6">
               <!-- Search Box -->
               <form method="GET" action="" class="float-right">
                  <div class="input-group">
                     <input type="text" name="search_name" class="form-control search-box"
                        placeholder="Search by name, email or mobile..."
                        value="<?php echo htmlspecialchars($search_name); ?>"
                        style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                     <div class="input-group-append">
                        <button type="submit" class="btn"
                           style="background: linear-gradient(45deg, #2151A0, #1a3e7c); color: white; border-radius: 0 50px 50px 0; padding: 10px 25px; border: none;">
                           <i class="fas fa-search"></i>
                        </button>
                        <?php if (!empty($search_name)) { ?>
                           <a href="enquiries-list.php" class="btn btn-outline-secondary ml-2 rounded-pill px-4"
                              style="border: 2px solid #e9ecef;">
                              <i class="fas fa-times mr-2"></i>Clear
                           </a>
                        <?php } ?>
                     </div>
                  </div>
               </form>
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
                  <form action="" method="post" enctype="multipart/form-data" id="bulkActionForm" name="bulkActionForm">
                     <div class="row mb-4 align-items-center">
                        <div class="col-md-6">
                           <div class="d-flex align-items-center">
                              <div class="bg-light rounded-circle p-3 mr-3"
                                 style="width: 55px; height: 55px; display: flex; align-items: center; justify-content: center;">
                                 <i class="fas fa-envelope-open-text" style="color: #CA8409; font-size: 24px;"></i>
                              </div>
                              <div>
                                 <h5 class="mb-0 font-weight-bold" style="color: #2151A0;">
                                    All Enquiries (<?php echo number_format($pager->total_records); ?>)
                                 </h5>
                                 <small class="text-muted">Displaying <?php echo $start + 1; ?> -
                                    <?php echo min($start + $pagesize, $pager->total_records); ?></small>
                              </div>
                           </div>
                        </div>
                        <div class="col-md-6">
                           <div class="d-flex justify-content-end">
                              <?php if (isset($_SESSION['sess_admin_type']) && $_SESSION['sess_admin_type'] == 'Admin') { ?>
                                 <button type="submit" name="Delete" onclick="return confirmBulkDelete(event)"
                                    class="btn btn-outline-danger mr-2 px-4 rounded-pill"
                                    style="border-width: 2px; font-weight: 600;">
                                    <i class="fas fa-trash-alt mr-2"></i>Delete Selected
                                 </button>
                              <?php } ?>
                           </div>
                        </div>
                     </div>

                     <!-- Responsive Table -->
                     <div class="table-responsive">
                        <table class="table table-hover align-middle mb-4" style="min-width: 1200px;">
                           <thead>
                              <tr
                                 style="background: linear-gradient(145deg, #f8f9fc, #f1f4f9); border-bottom: 3px solid #2151A0;">
                                 <th class="py-3 pl-4 rounded-left" style="border-top-left-radius: 15px; width: 60px;">#
                                 </th>
                                 <th class="py-3">Client Details</th>
                                 <th class="py-3">Contact Information</th>
                                 <th class="py-3">Enquiry Details</th>
                                 <th class="py-3">Country</th>
                                 <th class="py-3">Date</th>
                                 <th class="py-3">Actions</th>
                                 <th class="py-3 pr-4 rounded-right text-center"
                                    style="border-top-right-radius: 15px; width: 60px;">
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
                                    $enquiry_id = $line_raw['enquiry_id'] ?? 0;
                                    $enquiry_name = $line_raw['enquiry_name'] ?? '';
                                    $enquiry_email = $line_raw['enquiry_email'] ?? '';
                                    $enquiry_source = $line_raw['enquiry_source'] ?? '';
                                    $enquiry_subject = $line_raw['enquiry_subject'] ?? '';
                                    $enquiry_mobile = $line_raw['enquiry_mobile'] ?? '';
                                    $enquiry_detail = $line_raw['enquiry_detail'] ?? '';
                                    $country_name = $line_raw['country_name'] ?? '';
                                    $enquiry_add_date = $line_raw['enquiry_add_date'] ?? '';
                                    $cnt++;
                                    ?>
                                    <tr class="border-bottom">
                                       <td class="pl-4 font-weight-bold" style="color: #2151A0; vertical-align: middle;">
                                          <?php echo $start + $cnt; ?>
                                       </td>
                                       <td style="vertical-align: middle;">
                                          <div class="d-flex flex-column">
                                             <span class="font-weight-bold text-dark">
                                                <i class="fas fa-user mr-2" style="color: #CA8409;"></i>
                                                <?php echo htmlspecialchars($enquiry_name); ?>
                                             </span>
                                             <?php if (!empty($enquiry_source)) { ?>
                                                <span class="enquiry-source mt-2">
                                                   <i class="fas fa-tag mr-1"></i>
                                                   Source: <?php echo htmlspecialchars($enquiry_source); ?>
                                                </span>
                                             <?php } ?>
                                             <small class="text-primary mt-1">
                                                ID: #<?php echo str_pad($enquiry_id, 4, '0', STR_PAD_LEFT); ?>
                                             </small>
                                          </div>
                                       </td>
                                       <td style="vertical-align: middle;">
                                          <div class="contact-info">
                                             <a href="mailto:<?php echo htmlspecialchars($enquiry_email); ?>"
                                                class="text-decoration-none">
                                                <i class="fas fa-envelope mr-2" style="color: #CA8409; width: 16px;"></i>
                                                <?php echo htmlspecialchars($enquiry_email); ?>
                                             </a>
                                             <a href="tel:<?php echo htmlspecialchars($enquiry_mobile); ?>"
                                                class="text-decoration-none">
                                                <i class="fas fa-phone-alt mr-2" style="color: #CA8409; width: 16px;"></i>
                                                <?php echo htmlspecialchars($enquiry_mobile); ?>
                                             </a>
                                          </div>
                                       </td>
                                       <td style="vertical-align: middle;">
                                          <div class="d-flex flex-column">
                                             <?php if (!empty($enquiry_subject)) { ?>
                                                <span class="enquiry-subject">
                                                   <i class="fas fa-heading mr-1"></i>
                                                   <?php echo htmlspecialchars($enquiry_subject); ?>
                                                </span>
                                             <?php } ?>
                                             <div class="detail-preview mt-2"
                                                title="<?php echo htmlspecialchars($enquiry_detail); ?>">
                                                <i class="fas fa-comment mr-2" style="color: #CA8409;"></i>
                                                <?php echo htmlspecialchars(substr($enquiry_detail, 0, 100)) . (strlen($enquiry_detail) > 100 ? '...' : ''); ?>
                                             </div>
                                          </div>
                                       </td>
                                       <td style="vertical-align: middle;">
                                          <span class="badge-country">
                                             <i class="fas fa-globe-asia mr-1"></i>
                                             <?php echo htmlspecialchars($country_name ?: 'Not Specified'); ?>
                                          </span>
                                       </td>
                                       <td style="vertical-align: middle;">
                                          <span class="date-badge">
                                             <i class="far fa-calendar-alt mr-1" style="color: #CA8409;"></i>
                                             <?php echo date("d M Y", strtotime($enquiry_add_date)); ?>
                                          </span>
                                       </td>
                                       <td style="vertical-align: middle;">
                                          <div class="btn-group">
                                             <a href="view-enquiry.php?enquiry_id=<?php echo $enquiry_id; ?>" target="_blank"
                                                class="btn btn-sm rounded-circle mr-2"
                                                style="background: rgba(33,81,160,0.1); color: #2151A0; width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;"
                                                title="View Enquiry Details">
                                                <i class="fas fa-search-plus"></i>
                                             </a>
                                             <?php if (isset($_SESSION['sess_admin_type']) && $_SESSION['sess_admin_type'] == 'Admin') { ?>
                                                <a href="enquiries-list.php?action=delete&id=<?php echo $enquiry_id; ?>"
                                                   onclick="return confirm('Are you sure you want to delete this enquiry? This action cannot be undone.')"
                                                   class="btn btn-sm rounded-circle"
                                                   style="background: rgba(220,53,69,0.1); color: #dc3545; width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;"
                                                   title="Delete Enquiry">
                                                   <i class="fas fa-trash"></i>
                                                </a>
                                             <?php } ?>
                                          </div>
                                       </td>
                                       <td class="text-center" style="vertical-align: middle;">
                                          <div class="custom-control custom-checkbox">
                                             <input type="checkbox" class="custom-control-input" name="arr_ids[]"
                                                id="arr_ids_<?php echo $cnt; ?>" value="<?php echo $enquiry_id; ?>">
                                             <label class="custom-control-label" for="arr_ids_<?php echo $cnt; ?>"></label>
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
                                 onchange="window.location='enquiries-list.php?pagesize='+this.value<?php echo !empty($search_name) ? '+&search_name=' . urlencode($search_name) : ''; ?>">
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
                                 <button type="submit" name="Delete" onclick="return confirmBulkDelete(event)"
                                    class="btn btn-outline-danger px-4 rounded-pill"
                                    style="border-width: 2px; font-weight: 600;">
                                    <i class="fas fa-trash-alt mr-2"></i>Delete Selected
                                 </button>
                              <?php } ?>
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
                                          href="?start=<?php echo ($current_page - 2) * $pagesize; ?>&pagesize=<?php echo $pagesize; ?><?php echo !empty($search_name) ? '&search_name=' . urlencode($search_name) : ''; ?>"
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
                                             href="?start=<?php echo $page_start; ?>&pagesize=<?php echo $pagesize; ?><?php echo !empty($search_name) ? '&search_name=' . urlencode($search_name) : ''; ?>"
                                             style="border-radius: 10px; color: <?php echo $active ? 'white' : '#2151A0'; ?>; background: <?php echo $active ? '#2151A0' : 'white'; ?>; border: 2px solid <?php echo $active ? '#2151A0' : '#e9ecef'; ?>; font-weight: 600; min-width: 45px; text-align: center;">
                                             <?php echo $i; ?>
                                          </a>
                                       </li>
                                    <?php } ?>

                                    <li class="page-item <?php echo $current_page >= $total_pages ? 'disabled' : ''; ?>">
                                       <a class="page-link rounded-pill ml-2 px-4"
                                          href="?start=<?php echo $current_page * $pagesize; ?>&pagesize=<?php echo $pagesize; ?><?php echo !empty($search_name) ? '&search_name=' . urlencode($search_name) : ''; ?>"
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
                        <i class="fas fa-envelope-open fa-4x" style="color: #CA8409; opacity: 0.3;"></i>
                     </div>
                     <h4 class="font-weight-bold mb-2" style="color: #2151A0;">No Enquiries Found</h4>
                     <p class="text-muted mb-4">
                        <?php echo !empty($search_name) ? 'No enquiries match your search criteria.' : 'There are no enquiries in the system yet.'; ?>
                     </p>
                     <?php if (!empty($search_name)) { ?>
                        <a href="enquiries-list.php" class="btn px-5 py-3"
                           style="background: linear-gradient(45deg, #2151A0, #1a3e7c); color: white; border-radius: 50px; font-weight: 600; border: none; box-shadow: 0 8px 20px rgba(33,81,160,0.2);">
                           <i class="fas fa-times mr-2"></i> Clear Search
                        </a>
                     <?php } ?>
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
   function hasSelectedCheckboxes() {
      var checkboxes = document.getElementsByName('arr_ids[]');

      for (var i = 0; i < checkboxes.length; i++) {
         if (checkboxes[i].checked) {
            return true;
         }
      }
      return false;
   }

   // Confirm bulk delete - Fixed version
   function confirmBulkDelete(event) {
      if (!hasSelectedCheckboxes()) {
         alert('Please select at least one enquiry to delete.');
         event.preventDefault();
         return false;
      }

      if (!confirm('Are you sure you want to delete the selected enquiries? This action cannot be undone.')) {
         event.preventDefault();
         return false;
      }

      // Allow form submission
      return true;
   }

   // Alternative approach: attach to form submit
   document.addEventListener('DOMContentLoaded', function () {
      var form = document.getElementById('bulkActionForm');
      if (form) {
         form.addEventListener('submit', function (e) {
            // Check if delete button was clicked
            var deleteButton = e.submitter && (e.submitter.name === 'Delete' || e.submitter.name === 'Delete_x');

            if (deleteButton) {
               if (!hasSelectedCheckboxes()) {
                  alert('Please select at least one enquiry to delete.');
                  e.preventDefault();
                  return false;
               }

               if (!confirm('Are you sure you want to delete the selected enquiries? This action cannot be undone.')) {
                  e.preventDefault();
                  return false;
               }
            }
         });
      }

      // Enhance table row hover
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