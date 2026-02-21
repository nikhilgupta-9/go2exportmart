<style>
    /* SECTION BACKGROUND */
    .b2b-section {
        background: linear-gradient(135deg, #f4f7fb, #eef3fa);
    }

    /* CARD STYLING */
    .b2b-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }

    /* FORM HEADER */
    .form-header {
        background: #2151A0;
        color: #fff;
        padding: 18px;
    }

    /* BUTTON PRIMARY */
    .btn-brand {
        background: #2151A0;
        border: none;
        color: #fff;
        transition: 0.3s ease;
    }

    .btn-brand:hover {
        background: #CA8409;
        color: #fff;
    }

    /* LEADS HEADER */
    .lead-header {
        background: #2151A0;
        color: #fff;
        font-size: 14px;
    }

    /* SCROLL BODY */
    .lead-scroll-body {
        max-height: 420px;
        overflow: hidden;
        position: relative;
    }

    /* LEAD ROW */
    .lead-row {
        background: #fff;
        font-size: 14px;
        transition: 0.3s ease;
    }

    .lead-row:hover {
        background: #f4f7fb;
        transform: translateX(4px);
    }

    /* BADGE STYLE */
    .lead-badge {
        background: #CA8409;
        font-weight: 500;
    }

    /* JOIN BUTTON */
    .btn-join {
        border: 1px solid #2151A0;
        color: #2151A0;
        transition: 0.3s ease;
    }

    .btn-join:hover {
        background: #2151A0;
        color: #fff;
    }

    /* Highlight newest lead */
    .lead-row:first-child {
        background: #fff8ea;
        border-left: 4px solid #CA8409;
    }

    /* Flag Styles */
    .country-flag {
        width: 24px;
        height: 18px;
        border-radius: 3px;
        margin-right: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        vertical-align: middle;
        object-fit: cover;
    }

    .country-name {
        display: flex;
        align-items: center;
    }

    /* Flag fallback when image not available */
    .flag-fallback {
        width: 24px;
        height: 18px;
        background: #f0f0f0;
        border-radius: 3px;
        margin-right: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: bold;
        color: #666;
        border: 1px solid #ddd;
    }
</style>

<?php
$offers = db_query("
    SELECT * 
    FROM tbl_offers 
    WHERE status='Active' 
    AND created_at >= DATE_SUB(NOW(), INTERVAL 4 MONTH)
    ORDER BY created_at DESC
    LIMIT 200
");

// Function to get flag image URL based on country name
function getCountryFlag($country_name)
{
    if (empty($country_name))
        return '';

    // Map of country names to flag codes (ISO 3166-1 alpha-2 codes)
    $country_flags = [
        'India' => 'in',
        'United States' => 'us',
        'USA' => 'us',
        'UK' => 'gb',
        'United Kingdom' => 'gb',
        'Canada' => 'ca',
        'Australia' => 'au',
        'Germany' => 'de',
        'France' => 'fr',
        'Italy' => 'it',
        'Spain' => 'es',
        'Portugal' => 'pt',
        'Netherlands' => 'nl',
        'Belgium' => 'be',
        'Switzerland' => 'ch',
        'Austria' => 'at',
        'Sweden' => 'se',
        'Norway' => 'no',
        'Denmark' => 'dk',
        'Finland' => 'fi',
        'Japan' => 'jp',
        'China' => 'cn',
        'South Korea' => 'kr',
        'Singapore' => 'sg',
        'Malaysia' => 'my',
        'Thailand' => 'th',
        'Vietnam' => 'vn',
        'Indonesia' => 'id',
        'Philippines' => 'ph',
        'Brazil' => 'br',
        'Mexico' => 'mx',
        'Argentina' => 'ar',
        'Chile' => 'cl',
        'Colombia' => 'co',
        'Peru' => 'pe',
        'South Africa' => 'za',
        'Egypt' => 'eg',
        'Nigeria' => 'ng',
        'Kenya' => 'ke',
        'Morocco' => 'ma',
        'UAE' => 'ae',
        'United Arab Emirates' => 'ae',
        'Saudi Arabia' => 'sa',
        'Qatar' => 'qa',
        'Kuwait' => 'kw',
        'Turkey' => 'tr',
        'Russia' => 'ru',
        'Poland' => 'pl',
        'Czech Republic' => 'cz',
        'Hungary' => 'hu',
        'Greece' => 'gr',
        'Romania' => 'ro',
        'Bulgaria' => 'bg',
        'Ukraine' => 'ua',
        'Israel' => 'il',
        'Pakistan' => 'pk',
        'Bangladesh' => 'bd',
        'Sri Lanka' => 'lk',
        'Nepal' => 'np',
        'Afghanistan' => 'af',
        'Iran' => 'ir',
        'Iraq' => 'iq',
        'Jordan' => 'jo',
        'Lebanon' => 'lb',
        'Oman' => 'om',
        'Yemen' => 'ye',
        'Bahrain' => 'bh'
    ];

    // Clean and normalize country name
    $country_name = trim($country_name);

    // Check if country exists in mapping
    if (isset($country_flags[$country_name])) {
        $flag_code = $country_flags[$country_name];
        return "https://flagcdn.com/w40/{$flag_code}.png"; // Using flagcdn.com
    }

    // Alternative: Try to match partial names
    foreach ($country_flags as $name => $code) {
        if (stripos($country_name, $name) !== false || stripos($name, $country_name) !== false) {
            return "https://flagcdn.com/w40/{$code}.png";
        }
    }

    return ''; // Return empty if no flag found
}
?>

<section class="py-5 b2b-section">
    <div class="container p-0">
        <div class="row g-4">

            <!-- LEFT FORM -->
            <div class="col-lg-5">
                <div class="card b2b-card h-100">

                    <div class="form-header">
                        <h5 class="mb-1 fw-bold text-light">Post Your Requirement</h5>
                        <small>Get quotes from verified suppliers</small>
                    </div>

                    <div class="card-body p-4">

                        <form method="post" action="<?= htmlspecialchars($site_url . "/lead.php") ?>">
                            <input type="hidden" name="current_url" value="<?= $actual_link ?>">
                            <input type="hidden" name="submit" value="1">
                            <input type="hidden" name="comp_id" value="1">
                            <input type="hidden" name="cat_id" value="<?= $cat_id ?? '' ?>">
                            <input type="hidden" name="subcat_id" value="<?= $subcat_id ?? '' ?>">
                            <input type="hidden" name="finalcat_id" value="<?= $finalcat_id ?? '' ?>">
                            <input type="hidden" name="country_name" value="India">

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <input type="text" class="form-control" placeholder="Product / Offer Title *"
                                        name="offer_title" required>
                                </div>

                                <div class="col-md-6">
                                    <input type="number" class="form-control" placeholder="Quantity *" name="qty"
                                        required>
                                </div>

                                <div class="col-md-6">
                                    <select class="form-select" name="unit" required>
                                        <option value="">Select Unit *</option>
                                        <option value="Kilogram">Kilogram</option>
                                        <option value="Nos">Nos</option>
                                        <option value="Tons">Tons</option>
                                        <option value="Units">Units</option>
                                        <option value="Boxes">Boxes</option>
                                        <option value="Cartons">Cartons</option>
                                        <option value="Piece">Piece</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <input type="text" class="form-control" placeholder="Your Name *" name="u_name"
                                        required>
                                </div>

                                <div class="col-12">
                                    <textarea class="form-control" rows="3" placeholder="Describe your requirement *"
                                        name="u_message" required></textarea>
                                </div>

                                <div class="col-md-6">
                                    <input type="email" class="form-control" placeholder="Email *" name="u_email"
                                        required>
                                </div>

                                <div class="col-md-6">
                                    <input type="text" class="form-control" placeholder="Phone *" name="u_phone"
                                        required>
                                </div>

                                <!-- Honeypot field to prevent spam -->
                                <div class="d-none">
                                    <input type="text" name="website">
                                </div>

                                <div class="col-12">
                                    <button type="submit" name="submit" class="btn btn-brand w-100 py-2 fw-semibold">
                                        Submit Requirement
                                    </button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>
            </div>

            <!-- RIGHT LEADS -->
            <div class="col-lg-7">
                <div class="card b2b-card h-100">

                    <div class="p-4 border-bottom">
                        <h5 class="fw-bold mb-0" style="color:#2151A0;">
                            Latest Buy Leads (Last 4 Months)
                        </h5>
                        <small class="text-muted">Auto updating requirements</small>
                    </div>

                    <?php if (mysqli_num_rows($offers) > 0) { ?>

                        <!-- Header -->
                        <div class="lead-header d-flex px-4 py-3 fw-semibold">
                            <div class="flex-fill">Product</div>
                            <div class="flex-fill">Location</div>
                            <div class="flex-fill">Quantity</div>
                            <div class="flex-fill">Status</div>
                            <div class="flex-fill text-center">Action</div>
                        </div>

                        <!-- Scroll Body -->
                        <div class="lead-scroll-body">

                            <?php while ($row = mysqli_fetch_array($offers)) {
                                $flag_url = getCountryFlag($row['country']);
                                ?>
                                <div class="lead-row d-flex align-items-center px-4 py-3 border-bottom">

                                    <div class="flex-fill fw-semibold">
                                        <?= substr(htmlspecialchars($row['offer_title']), 0, 30) . "..." ?>
                                    </div>

                                    <div class="flex-fill country-name">
                                        <?php if ($flag_url) { ?>
                                            <img src="<?= $flag_url ?>" alt="<?= htmlspecialchars($row['country']) ?> flag"
                                                class="country-flag"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                                            <span class="flag-fallback" style="display: none;">
                                                <?= substr(htmlspecialchars($row['country']), 0, 2) ?>
                                            </span>
                                        <?php } else { ?>
                                            <span class="flag-fallback">
                                                <?= substr(htmlspecialchars($row['country']), 0, 2) ?>
                                            </span>
                                        <?php } ?>
                                        <span><?= htmlspecialchars($row['country']) ?></span>
                                    </div>

                                    <div class="flex-fill">
                                        <?= htmlspecialchars($row['qty']) ?>         <?= htmlspecialchars($row['unit']) ?>
                                    </div>

                                    <div class="flex-fill">
                                        <span class="badge lead-badge">
                                            <?= htmlspecialchars($row['status']) ?>
                                        </span>
                                    </div>

                                    <div class="flex-fill text-center">
                                        <a href="<?= $site_url ?>contact-us.html" data-bs-toggle="modal"
                                            data-bs-target="#enquiry" class="btn btn-sm btn-join p-1">
                                            Join Deal
                                        </a>
                                    </div>

                                </div>
                            <?php } ?>

                        </div>

                    <?php } else { ?>
                        <div class="p-4 text-center text-muted">
                            No active buy leads found in the last 4 months.
                        </div>
                    <?php } ?>

                </div>
            </div>

        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function () {

        const scrollBody = document.querySelector(".lead-scroll-body");

        // Only initialize scroll if element exists
        if (scrollBody) {
            let scrollSpeed = 1;

            function autoScroll() {
                scrollBody.scrollTop += scrollSpeed;

                if (scrollBody.scrollTop + scrollBody.clientHeight >= scrollBody.scrollHeight) {
                    scrollBody.scrollTop = 0;
                }
            }

            let scrollInterval = setInterval(autoScroll, 30);

            scrollBody.addEventListener("mouseenter", function () {
                clearInterval(scrollInterval);
            });

            scrollBody.addEventListener("mouseleave", function () {
                scrollInterval = setInterval(autoScroll, 30);
            });
        }

    });
</script>