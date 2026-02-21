<?php
include_once 'header.php';

// Get page content
$page_id = 77; // Adjust this ID as needed
$page_data = db_query("SELECT * FROM tbl_site_pages WHERE site_pages_id='$page_id'");
$page = mysqli_fetch_array($page_data) ?? [];

// Pagination setup
$start = isset($_GET['start']) ? intval($_GET['start']) : 0;
$pagesize = isset($_GET['pagesize']) ? intval($_GET['pagesize']) : 10;
$category = isset($_GET['category']) ? $_GET['category'] : '';
$location = isset($_GET['location']) ? $_GET['location'] : '';

// Build query
$query = "SELECT o.*, c.category_name, c.category_image_name 
          FROM tbl_offers o 
          LEFT JOIN tbl_category c ON o.finalcat_id = c.category_id 
          WHERE o.status='Active'";

// Apply filters
if (!empty($category)) {
    $query .= " AND c.category_url = '" . db_escape($category) . "'";
}
if (!empty($location)) {
    $query .= " AND o.country LIKE '%" . db_escape($location) . "%'";
}

// Get total count for pagination
$count_query = str_replace("SELECT o.*, c.category_name, c.category_image_name", "SELECT COUNT(*) as total", $query);
$count_result = db_query($count_query);
$total_row = mysqli_fetch_array($count_result);
$total_records = $total_row['total'] ?? 0;

// Add pagination to main query
$query .= " ORDER BY o.id DESC LIMIT $start, $pagesize";

// Fetch offers
$offers = db_query($query);
$has_offers = $offers && mysqli_num_rows($offers) > 0;

// Get all categories for filter dropdown
$categories = db_query("SELECT category_url, category_name FROM tbl_category WHERE category_is_product='Yes' ORDER BY category_name");
?>

<!-- Hero Section -->
<section class="hero-section bg-gradient-primary py-5 mb-5"
    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10 mx-auto text-center">
                <h1 class="display-5 text-white mb-3 fw-bold">Find Profitable Purchase Leads</h1>
                <p class="lead text-white mb-4">Access verified buy leads from genuine buyers worldwide. Expand your
                    business with quality deals.</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="#buy-leads" class="btn btn-light btn-lg px-4 py-3 rounded-pill shadow-sm">
                        <i class="fas fa-bolt me-2"></i>Explore Leads
                    </a>
                    <a href="<?= $site_url ?>/membership.html"
                        class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill">
                        <i class="fas fa-crown me-2"></i>Premium Membership
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-sm-6 text-center">
                <div class="stat-card p-3">
                    <div class="stat-icon mb-2">
                        <i class="fas fa-briefcase fa-2x text-primary"></i>
                    </div>
                    <h3 class="stat-number fw-bold mb-1"><?php echo number_format($total_records); ?>+</h3>
                    <p class="text-muted mb-0">Active Leads</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="stat-card p-3">
                    <div class="stat-icon mb-2">
                        <i class="fas fa-globe-asia fa-2x text-success"></i>
                    </div>
                    <h3 class="stat-number fw-bold mb-1">25+</h3>
                    <p class="text-muted mb-0">Countries</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="stat-card p-3">
                    <div class="stat-icon mb-2">
                        <i class="fas fa-industry fa-2x text-warning"></i>
                    </div>
                    <h3 class="stat-number fw-bold mb-1">50+</h3>
                    <p class="text-muted mb-0">Categories</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="stat-card p-3">
                    <div class="stat-icon mb-2">
                        <i class="fas fa-check-circle fa-2x text-info"></i>
                    </div>
                    <h3 class="stat-number fw-bold mb-1">98%</h3>
                    <p class="text-muted mb-0">Verified Buyers</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="py-4" id="buy-leads">
    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h4 class="mb-0"><i class="fas fa-filter me-2 text-primary"></i>Filter Buy Leads</h4>
            </div>
            <div class="card-body">
                <form method="get" action="" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category" class="form-select" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            <?php while ($cat = mysqli_fetch_array($categories)): ?>
                                <option value="<?= $cat['category_url'] ?>" <?= ($category == $cat['category_url']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['category_name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Location</label>
                        <input type="text" name="location" class="form-control" placeholder="Enter country or city"
                            value="<?= htmlspecialchars($location) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">&nbsp;</label>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="fas fa-search me-2"></i>Search Leads
                            </button>
                            <?php if ($category || $location): ?>
                                <a href="buy-leads.html" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Leads Listing Section -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 fw-bold">
                <i class="fas fa-list-alt me-2 text-primary"></i>Available Purchase Leads
                <?php if ($total_records > 0): ?>
                    <span class="badge bg-primary ms-2"><?= $total_records ?> Leads</span>
                <?php endif; ?>
            </h2>

            <div class="d-flex align-items-center gap-3">
                <div class="text-muted small">
                    Showing <?= $start + 1 ?> - <?= min($start + $pagesize, $total_records) ?> of <?= $total_records ?>
                </div>
                <select name="pagesize" class="form-select form-select-sm w-auto"
                    onchange="window.location.href='?pagesize='+this.value+'&category=<?= $category ?>&location=<?= $location ?>'">
                    <option value="10" <?= $pagesize == 10 ? 'selected' : '' ?>>10 per page</option>
                    <option value="20" <?= $pagesize == 20 ? 'selected' : '' ?>>20 per page</option>
                    <option value="50" <?= $pagesize == 50 ? 'selected' : '' ?>>50 per page</option>
                </select>
            </div>
        </div>

        <?php if ($has_offers): ?>
            <div class="row g-4">
                <?php
                $counter = 0;
                while ($row = mysqli_fetch_array($offers)):
                    $counter++;
                    $offer_title = wordLimit($row['offer_title'], 25);
                    $category_name = $row['category_name'] ?? 'N/A';
                    $category_image = !empty($row['category_image_name']) ? $site_url . '/uploaded_files/' . $row['category_image_name'] : $site_url . '/assets/img/default-category.jpg';
                    $posted_date = !empty($row['posted_date']) ? date('d M Y', strtotime($row['posted_date'])) : 'Recently';
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card lead-card h-100 border-0 shadow-sm hover-shadow transition-all">
                            <div class="card-body">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="flex-shrink-0">
                                        <img src="<?= $category_image ?>" alt="<?= $category_name ?>" class="rounded" width="60"
                                            height="60" style="object-fit: cover;">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <span class="badge bg-success mb-2">Verified Lead</span>
                                                <h5 class="card-title mb-1">
                                                    <a href="<?= $site_url ?>/offer/<?= $row['url'] ?>.html"
                                                        class="text-dark text-decoration-none">
                                                        <?= htmlspecialchars($offer_title) ?>
                                                    </a>
                                                </h5>
                                            </div>
                                            <span class="badge bg-light text-dark">#<?= $counter + $start ?></span>
                                        </div>
                                        <p class="text-muted small mb-0">
                                            <i class="fas fa-tag me-1"></i><?= htmlspecialchars($category_name) ?>
                                        </p>
                                    </div>
                                </div>

                                <div class="lead-details mb-3">
                                    <div class="row small g-2">
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                                <span><?= htmlspecialchars($row['country'] ?: 'Global') ?></span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-calendar text-info me-2"></i>
                                                <span><?= $posted_date ?></span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-box text-warning me-2"></i>
                                                <span><?= $row['qty'] ?>         <?= $row['unit'] ?></span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-bullseye text-success me-2"></i>
                                                <span><?= htmlspecialchars($row['status']) ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="lead-description mb-3">
                                    <p class="small text-muted mb-2">Description:</p>
                                    <p class="small mb-0 text-truncate-3">
                                        <?= wordLimit($row['description'] ?? 'No description provided', 80) ?>
                                    </p>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="<?= $site_url ?>/offer/<?= $row['url'] ?>.html"
                                        class="btn btn-sm btn-outline-primary flex-grow-1 me-2">
                                        <i class="fas fa-eye me-1"></i> View Details
                                    </a>
                                    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal"
                                        data-bs-target="#enquiry">
                                        <i class="fas fa-handshake me-1"></i> Connect
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Pagination -->
            <?php if ($total_records > $pagesize): ?>
                <div class="row mt-5">
                    <div class="col-12">
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center">
                                <?php
                                $total_pages = ceil($total_records / $pagesize);
                                $current_page = floor($start / $pagesize) + 1;

                                // Previous button
                                if ($current_page > 1):
                                    $prev_start = ($current_page - 2) * $pagesize;
                                    ?>
                                    <li class="page-item">
                                        <a class="page-link"
                                            href="?start=<?= $prev_start ?>&pagesize=<?= $pagesize ?>&category=<?= $category ?>&location=<?= $location ?>">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php
                                // Page numbers
                                $start_page = max(1, $current_page - 2);
                                $end_page = min($total_pages, $current_page + 2);

                                for ($i = $start_page; $i <= $end_page; $i++):
                                    $page_start = ($i - 1) * $pagesize;
                                    $active = $i == $current_page ? ' active' : '';
                                    ?>
                                    <li class="page-item<?= $active ?>">
                                        <a class="page-link"
                                            href="?start=<?= $page_start ?>&pagesize=<?= $pagesize ?>&category=<?= $category ?>&location=<?= $location ?>">
                                            <?= $i ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>

                                <?php
                                // Next button
                                if ($current_page < $total_pages):
                                    $next_start = $current_page * $pagesize;
                                    ?>
                                    <li class="page-item">
                                        <a class="page-link"
                                            href="?start=<?= $next_start ?>&pagesize=<?= $pagesize ?>&category=<?= $category ?>&location=<?= $location ?>">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    </div>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <!-- No Leads Found -->
            <div class="text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-search fa-4x text-muted mb-4"></i>
                    <h3 class="h4 text-muted mb-3">No Purchase Leads Found</h3>
                    <p class="text-muted mb-4">
                        <?php if ($category || $location): ?>
                            Try adjusting your filters or search criteria
                        <?php else: ?>
                            Check back soon for new leads or contact us for premium access
                        <?php endif; ?>
                    </p>
                    <?php if ($category || $location): ?>
                        <a href="buy-leads.html" class="btn btn-primary">
                            <i class="fas fa-redo me-2"></i>Clear Filters
                        </a>
                    <?php endif; ?>
                    <a href="<?= $site_url ?>/post-your-requirement.html" class="btn btn-outline-primary ms-2">
                        <i class="fas fa-plus me-2"></i>Post Your Requirement
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Benefits Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 mx-auto text-center mb-5">
                <h2 class="h2 fw-bold mb-3">Why Choose Our Buy Leads?</h2>
                <p class="lead text-muted">Get access to genuine purchase leads with verified buyers</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="benefit-card text-center p-4">
                    <div class="benefit-icon mb-3">
                        <i class="fas fa-shield-alt fa-3x text-primary"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Verified Buyers</h5>
                    <p class="text-muted small">All leads are verified for authenticity and buying capacity</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="benefit-card text-center p-4">
                    <div class="benefit-icon mb-3">
                        <i class="fas fa-bolt fa-3x text-success"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Real-time Updates</h5>
                    <p class="text-muted small">Get instant notifications for new leads matching your profile</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="benefit-card text-center p-4">
                    <div class="benefit-icon mb-3">
                        <i class="fas fa-globe fa-3x text-warning"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Global Reach</h5>
                    <p class="text-muted small">Access leads from buyers across 25+ countries worldwide</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="benefit-card text-center p-4">
                    <div class="benefit-icon mb-3">
                        <i class="fas fa-headset fa-3x text-info"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Dedicated Support</h5>
                    <p class="text-muted small">Our team assists you in connecting with potential buyers</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12 col-md-12 mx-auto text-center">
                <h2 class="h2 text-white mb-3">Ready to Grow Your Business?</h2>
                <p class="lead text-white mb-4">Join thousands of successful suppliers who found profitable deals
                    through our platform</p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="<?= $site_url ?>/membership.html"
                        class="btn btn-light btn-lg px-5 py-3 rounded-pill shadow">
                        <i class="fas fa-rocket me-2"></i>Upgrade to Premium
                    </a>
                    <button type="button" data-bs-toggle="modal" data-bs-target="#enquiry"
                        class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill">
                        <i class="fas fa-question-circle me-2"></i>Get Assistance
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Page Content Section -->
<?php if (!empty($page['site_pages_description'])): ?>
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 mx-auto">
                    <div class="page-content bg-white p-4 rounded shadow-sm">
                        <?= $page['site_pages_description'] ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<style>
    .page-content p {
        margin-top: 0;
        margin-bottom: 1rem;
        font-size: 16px;
        font-weight: 400;
    }

    p {
        font-weight: 400;
    }

    .hero-section {
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
        background-size: cover;
    }

    .stat-card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    /* .stat-number {
        color: #2c3e50;
        font-size: 2rem;
    } */

    .lead-card {
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .lead-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }

    .hover-shadow {
        transition: box-shadow 0.3s ease;
    }

    .hover-shadow:hover {
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .benefit-card {
        background: white;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .benefit-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .benefit-icon {
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .text-truncate-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .empty-state {
        padding: 3rem;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .page-content {
        box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
    }

    .page-content h2,
    .page-content h3 {
        color: #2c3e50;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }

    .page-content p {
        margin-bottom: 1.5rem;
    }
</style>

<?php include_once 'footer.php'; ?>