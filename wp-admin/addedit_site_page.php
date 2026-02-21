<?php
require_once("header.php");

$id = isset($_REQUEST['id']) ? $_REQUEST['id'] : 0;
$operation = $id > 0 ? 'Edit' : 'Add';


// Handle form submission
if (isset($_POST['submit'])) {
    $site_pages_name = $_POST['site_pages_name'] ?? '';
    $site_pages_title = $_POST['site_pages_title'] ?? '';
    $site_pages_link = $_POST['site_pages_link'] ?? '';
    $site_pages_show_in_header = $_POST['site_pages_show_in_header'] ?? 'No';
    $site_pages_show_in_footer = $_POST['site_pages_show_in_footer'] ?? 'No';
    $site_pages_url = $_POST['site_pages_url'] ?? '';
    $site_pages_meta_title = $_POST['site_pages_meta_title'] ?? '';
    $site_pages_meta_description = $_POST['site_pages_meta_description'] ?? '';
    $site_pages_meta_keyword = $_POST['site_pages_meta_keyword'] ?? '';
    $site_pages_description = $_POST['site_pages_description'] ?? '';
    $site_pages_order_by = $_POST['site_pages_order_by'] ?? 0;
    $site_pages_status = $_POST['site_pages_status'] ?? 'Active';

    // File upload handling
    $site_pages_image_name = '';
    if (isset($_FILES['site_pages_image_name']) && $_FILES['site_pages_image_name']['error'] == 0) {
        $image_ext = pathinfo($_FILES['site_pages_image_name']['name'], PATHINFO_EXTENSION);
        $site_pages_image_name = time() . '_page.' . $image_ext;
        move_uploaded_file($_FILES['site_pages_image_name']['tmp_name'], "../uploaded_files/" . $site_pages_image_name);
    }

    $site_pages_video_name = $_FILES['site_pages_video_name']['name'] ?? '';
    if (!empty($site_pages_video_name)) {
        $video_ext = pathinfo($site_pages_video_name, PATHINFO_EXTENSION);
        $site_pages_video_name = time() . '_video.' . $video_ext;
        move_uploaded_file($_FILES['site_pages_video_name']['tmp_name'], "../uploaded_files/" . $site_pages_video_name);
    }

    $site_pages_inner_banner = '';
    if (isset($_FILES['site_pages_inner_banner']) && $_FILES['site_pages_inner_banner']['error'] == 0) {
        $banner_ext = pathinfo($_FILES['site_pages_inner_banner']['name'], PATHINFO_EXTENSION);
        $site_pages_inner_banner = time() . '_banner.' . $banner_ext;
        move_uploaded_file($_FILES['site_pages_inner_banner']['tmp_name'], "../uploaded_files/" . $site_pages_inner_banner);
    }

    $page_background_image_name = '';
    if (isset($_FILES['page_background_image_name']) && $_FILES['page_background_image_name']['error'] == 0) {
        $bg_ext = pathinfo($_FILES['page_background_image_name']['name'], PATHINFO_EXTENSION);
        $page_background_image_name = time() . '_bg.' . $bg_ext;
        move_uploaded_file($_FILES['page_background_image_name']['tmp_name'], "../uploaded_files/" . $page_background_image_name);
    }

    if ($id > 0) {
        // Update existing record
        $existing = db_query("SELECT * FROM tbl_site_pages WHERE site_pages_id='$id'");
        if ($existing_row = mysqli_fetch_array($existing)) {
            // Keep existing images if not updated
            if (empty($site_pages_image_name)) {
                $site_pages_image_name = $existing_row['site_pages_image_name'] ?? '';
            } else {
                // Delete old image
                if (!empty($existing_row['site_pages_image_name']) && file_exists("../uploaded_files/" . $existing_row['site_pages_image_name'])) {
                    @unlink("../uploaded_files/" . $existing_row['site_pages_image_name']);
                }
            }

            if (empty($site_pages_video_name)) {
                $site_pages_video_name = $existing_row['site_pages_video_name'] ?? '';
            } else {
                if (!empty($existing_row['site_pages_video_name']) && file_exists("../uploaded_files/" . $existing_row['site_pages_video_name'])) {
                    @unlink("../uploaded_files/" . $existing_row['site_pages_video_name']);
                }
            }

            if (empty($site_pages_inner_banner)) {
                $site_pages_inner_banner = $existing_row['site_pages_inner_banner'] ?? '';
            } else {
                if (!empty($existing_row['site_pages_inner_banner']) && file_exists("../uploaded_files/" . $existing_row['site_pages_inner_banner'])) {
                    @unlink("../uploaded_files/" . $existing_row['site_pages_inner_banner']);
                }
            }

            if (empty($page_background_image_name)) {
                $page_background_image_name = $existing_row['page_background_image_name'] ?? '';
            } else {
                if (!empty($existing_row['page_background_image_name']) && file_exists("../uploaded_files/" . $existing_row['page_background_image_name'])) {
                    @unlink("../uploaded_files/" . $existing_row['page_background_image_name']);
                }
            }
        }

        // Use mysqli_real_escape_string instead of db_escape
        $sql = "UPDATE tbl_site_pages SET 
                site_pages_name = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_name) . "',
                site_pages_title = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_title) . "',
                site_pages_link = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_link) . "',
                site_pages_show_in_header = '$site_pages_show_in_header',
                site_pages_show_in_footer = '$site_pages_show_in_footer',
                site_pages_url = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_url) . "',
                site_pages_image_name = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_image_name) . "',
                site_pages_video_name = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_video_name) . "',
                site_pages_meta_title = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_meta_title) . "',
                site_pages_meta_description = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_meta_description) . "',
                site_pages_meta_keyword = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_meta_keyword) . "',
                site_pages_description = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_description) . "',
                site_pages_order_by = '$site_pages_order_by',
                site_pages_status = '$site_pages_status',
                site_pages_inner_banner = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_inner_banner) . "',
                page_background_image_name = '" . mysqli_real_escape_string($GLOBALS['dbcon'], $page_background_image_name) . "'
                WHERE site_pages_id = '$id'";
    } else {
        // Insert new record
        $sql = "INSERT INTO tbl_site_pages (
                site_pages_name, site_pages_title, site_pages_link, 
                site_pages_show_in_header, site_pages_show_in_footer, site_pages_url,
                site_pages_image_name, site_pages_video_name, 
                site_pages_meta_title, site_pages_meta_description, site_pages_meta_keyword,
                site_pages_description, site_pages_order_by, site_pages_status,
                site_pages_inner_banner, page_background_image_name, site_pages_add_date
                ) VALUES (
                '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_name) . "',
                '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_title) . "',
                '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_link) . "',
                '$site_pages_show_in_header',
                '$site_pages_show_in_footer',
                '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_url) . "',
                '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_image_name) . "',
                '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_video_name) . "',
                '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_meta_title) . "',
                '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_meta_description) . "',
                '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_meta_keyword) . "',
                '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_description) . "',
                '$site_pages_order_by',
                '$site_pages_status',
                '" . mysqli_real_escape_string($GLOBALS['dbcon'], $site_pages_inner_banner) . "',
                '" . mysqli_real_escape_string($GLOBALS['dbcon'], $page_background_image_name) . "',
                NOW()
                )";
    }

    $result = db_query($sql);
    if ($result) {
        $_SESSION["msg"] = "Site page $operation successfully.";
        header("Location: site_pages_list.php");
        exit();
    } else {
        $_SESSION["msg"] = "Error: Could not $operation site page.";
    }
}

// Fetch existing data for editing
$page_data = array();
if ($id > 0) {
    $result = db_query("SELECT * FROM tbl_site_pages WHERE site_pages_id = '$id'");
    if ($result && mysqli_num_rows($result) > 0) {
        $page_data = mysqli_fetch_array($result);
    } else {
        $_SESSION["msg"] = "Page not found!";
        header("Location: site_pages_list.php");
        exit();
    }
}
?>

<div class="container-fluid mt-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="fas fa-file-alt me-2"></i><?php echo $operation; ?> Site Page
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="site_pages_list.php">Site Pages</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo $operation; ?></li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="site_pages_list.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Pages
            </a>
        </div>
    </div>

    <!-- Success Message -->
    <?php if (isset($_SESSION["msg"]) && $_SESSION["msg"] != "") { ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <?php echo htmlspecialchars($_SESSION["msg"]); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION["msg"]); ?>
    <?php } ?>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i><?php echo $operation; ?> Page Details</h5>
                </div>
                <div class="card-body">
                    <form method="post" action="" enctype="multipart/form-data" onsubmit="return validateForm()">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">

                        <!-- Basic Information -->
                        <div class="row mb-4">
                            <div class="col-lg-8">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label fw-bold">Page Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="site_pages_name" class="form-control form-control-lg"
                                            value="<?php echo htmlspecialchars($page_data['site_pages_name'] ?? ''); ?>"
                                            placeholder="Enter page name" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Page Title</label>
                                        <input type="text" name="site_pages_title" class="form-control"
                                            value="<?php echo htmlspecialchars($page_data['site_pages_title'] ?? ''); ?>"
                                            placeholder="Enter page title">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">URL Slug <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="site_pages_url" class="form-control"
                                            value="<?php echo htmlspecialchars($page_data['site_pages_url'] ?? ''); ?>"
                                            placeholder="page-url" required>
                                        <div class="form-text">Example: about-us.html</div>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label class="form-label fw-bold">External Link</label>
                                        <input type="text" name="site_pages_link" class="form-control"
                                            value="<?php echo htmlspecialchars($page_data['site_pages_link'] ?? ''); ?>"
                                            placeholder="https://example.com (optional)">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Show in Header</label>
                                        <select name="site_pages_show_in_header" class="form-select">
                                            <option value="Yes" <?php echo ($page_data['site_pages_show_in_header'] ?? '') == 'Yes' ? 'selected' : ''; ?>>Yes - Show in navigation</option>
                                            <option value="No" <?php echo ($page_data['site_pages_show_in_header'] ?? '') == 'No' ? 'selected' : ''; ?>>No - Hide from navigation</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Show in Footer</label>
                                        <select name="site_pages_show_in_footer" class="form-select">
                                            <option value="Yes" <?php echo ($page_data['site_pages_show_in_footer'] ?? '') == 'Yes' ? 'selected' : ''; ?>>Yes - Show in footer</option>
                                            <option value="No" <?php echo ($page_data['site_pages_show_in_footer'] ?? '') == 'No' ? 'selected' : ''; ?>>No - Hide from footer</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Order Priority</label>
                                        <input type="number" name="site_pages_order_by" class="form-control"
                                            value="<?php echo htmlspecialchars($page_data['site_pages_order_by'] ?? 0); ?>"
                                            min="0" placeholder="0">
                                        <div class="form-text">Lower number = Higher priority</div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Status</label>
                                        <select name="site_pages_status" class="form-select">
                                            <option value="Active" <?php echo ($page_data['site_pages_status'] ?? '') == 'Active' ? 'selected' : ''; ?>>Active</option>
                                            <option value="Inactive" <?php echo ($page_data['site_pages_status'] ?? '') == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Image Upload Section -->
                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-image me-2"></i>Featured Image</h6>
                                    </div>
                                    <div class="card-body text-center">
                                        <?php if (!empty($page_data['site_pages_image_name'])): ?>
                                            <img src="../uploaded_files/<?php echo htmlspecialchars($page_data['site_pages_image_name']); ?>"
                                                class="img-fluid rounded mb-3"
                                                style="max-height: 150px; object-fit: contain;" alt="Page Image">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="delete_image"
                                                    value="1" id="deleteImage">
                                                <label class="form-check-label text-danger" for="deleteImage">
                                                    <i class="fas fa-trash-alt me-1"></i>Delete current image
                                                </label>
                                            </div>
                                        <?php else: ?>
                                            <div class="border rounded p-4 mb-3 bg-light">
                                                <i class="fas fa-image fa-3x text-muted mb-3"></i>
                                                <p class="text-muted">No image uploaded</p>
                                            </div>
                                        <?php endif; ?>
                                        <input type="file" name="site_pages_image_name" class="form-control mt-3">
                                    </div>
                                </div>

                                <div class="card mt-3">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-photo-video me-2"></i>Additional Media</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label">Inner Banner</label>
                                            <?php if (!empty($page_data['site_pages_inner_banner'])): ?>
                                                <div class="mb-2">
                                                    <img src="../uploaded_files/<?php echo htmlspecialchars($page_data['site_pages_inner_banner']); ?>"
                                                        class="img-fluid rounded" style="max-height: 80px;" alt="Banner">
                                                    <div class="form-check mt-2">
                                                        <input class="form-check-input" type="checkbox" name="delete_banner"
                                                            value="1" id="deleteBanner">
                                                        <label class="form-check-label text-danger" for="deleteBanner">
                                                            Delete banner
                                                        </label>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                            <input type="file" name="site_pages_inner_banner" class="form-control">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Video File</label>
                                            <input type="file" name="site_pages_video_name" class="form-control">
                                            <div class="form-text">Optional video content</div>
                                        </div>

                                        <div class="mb-0">
                                            <label class="form-label">Background Image</label>
                                            <input type="file" name="page_background_image_name" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SEO Section -->
                        <div class="card border-primary mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-search me-2"></i>SEO Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label class="form-label fw-bold">Meta Title</label>
                                        <input type="text" name="site_pages_meta_title" class="form-control"
                                            value="<?php echo htmlspecialchars($page_data['site_pages_meta_title'] ?? ''); ?>"
                                            placeholder="Meta title for search engines">
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label class="form-label fw-bold">Meta Description</label>
                                        <textarea name="site_pages_meta_description" class="form-control" rows="2"
                                            placeholder="Brief description for search results"><?php echo htmlspecialchars($page_data['site_pages_meta_description'] ?? ''); ?></textarea>
                                        <div class="form-text">Recommended: 150-160 characters</div>
                                    </div>

                                    <div class="col-md-12 mb-0">
                                        <label class="form-label fw-bold">Meta Keywords</label>
                                        <input type="text" name="site_pages_meta_keyword" class="form-control"
                                            value="<?php echo htmlspecialchars($page_data['site_pages_meta_keyword'] ?? ''); ?>"
                                            placeholder="keyword1, keyword2, keyword3">
                                        <div class="form-text">Separate keywords with commas</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Page Content -->
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white border-bottom">
                                <h5 class="mb-0"><i class="fas fa-align-left me-2"></i>Page Content <span
                                        class="text-danger">*</span></h5>
                            </div>
                            <div class="card-body">
                                <textarea name="site_pages_description" id="editor1" class="form-control" rows="10"
                                    required><?php echo htmlspecialchars($page_data['site_pages_description'] ?? ''); ?></textarea>
                                <script src="ckeditor/ckeditor.js"></script>
                                <script>
                                    CKEDITOR.replace('editor1', {
                                        height: 400
                                    });
                                </script>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="site_pages_list.php" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" name="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                <?php echo $operation; ?> Page
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function validateForm() {
        var pageName = document.getElementsByName('site_pages_name')[0].value.trim();
        var pageUrl = document.getElementsByName('site_pages_url')[0].value.trim();

        if (pageName === '') {
            alert('Page Name is required!');
            document.getElementsByName('site_pages_name')[0].focus();
            return false;
        }

        if (pageUrl === '') {
            alert('URL Slug is required!');
            document.getElementsByName('site_pages_url')[0].focus();
            return false;
        }

        return true;
    }

    // Auto-generate URL slug from page name
    document.getElementsByName('site_pages_name')[0].addEventListener('blur', function () {
        var urlField = document.getElementsByName('site_pages_url')[0];
        if (!urlField.dataset.manual && urlField.value === '') {
            var slug = this.value.toLowerCase()
                .replace(/[^\w\s-]/gi, '')
                .replace(/\s+/g, '-')
                .replace(/--+/g, '-')
                .replace(/^-+|-+$/g, '');
            urlField.value = slug + '.html';
        }
    });

    // Mark URL as manually edited
    document.getElementsByName('site_pages_url')[0].addEventListener('input', function () {
        this.dataset.manual = 'true';
    });
</script>

<?php require_once("footer.php"); ?>