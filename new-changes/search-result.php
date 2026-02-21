<?php include_once 'header.php'; ?>

<!-- variable sent from header.php (search form) -->
<?php $search_keyword = $_REQUEST['search_keyword']; ?>
<?php $search_type = $_REQUEST['search_type']; ?>

<div class="gray py-3">
    <div class="container">
        <div class="row">
            <div class="colxl-12 col-lg-12 col-md-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= $site_url ?>">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <?php
                            
              // in breadcrumb it show the search type 
              if ($search_type == "prod&ser") {
                echo $search_keyword . " (Products & Services)";
              } else if ($search_type == "comp") {
                echo $search_keyword . ' (Companies)';
              } elseif ($search_type == "leads") {
                echo $search_keyword . " (Leads)";
              }
              ?>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- buy lead section start  -->
<section class="space min pt-0">
    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                <div class="sec_title position-relative text-center mt-5 mb-5">
                    <?php
          // if user id searching for leads then this block will show otherwise not 
          if ($search_type == "leads") { ?>
                    <h2 class="ft-bold">"
                        <?php 
              echo $search_keyword ?>" Search Result</h2>
                    <?php
          } ?>
                </div>
            </div>
        </div>
        <div class="wishlist-table-container">
            <?php  
    echo "testing";
      if ($search_type == "leads") {
        $key = '%' . $search_keyword . '%';
        $query = "select * from tbl_offers where status='Active' and offer_title like ?";
        $resStatement = mysqli_prepare($GLOBALS['dbcon'], $query);
        mysqli_stmt_bind_param($resStatement, 's', $key);
        mysqli_stmt_execute($resStatement);
        $offers = mysqli_stmt_get_result($resStatement);
        if (mysqli_num_rows($offers) > 0) { ?>
            <?php
            
              while ($row = mysqli_fetch_array($offers)) {
                $img = db_scalar("select category_image_name from tbl_category where category_id='$row[finalcat_id]'");
                $offer_title = wordLimit($row['offer_title'], 25);
              ?>
            <div class="lead-container">
                <div class="lead-details">
                    <div class="lead-info">
                        <h5>
                          <a href="<?= $site_url ?>/offer/<?= $row['url'] ?>.html">Looking for <?=$offer_title?></a>
                        </h5>
                        <p class="lead-location">
                            <span class="text-danger">&#9906;</span> <?= $row['country'] ?>
                        </p>
                        <div>
                            <?=htmlspecialchars(strip_tags($row['description']))?>
                        </div>
                    </div>
                    <div class="buyer-detail">
                        <p>Buyer Name: <?=$row['name']?></p>
                        <p>Mobile Number: 
                            <?php
                            $mobile = $row['mobile'];
                            $last_digit = substr($mobile, -2);
                            $hidd_mob = 'XXXXXXXX'.$last_digit;
                            ?>
                            <?=$hidd_mob?> </p>
                        <p>Quanity: <?=$row['qty']?>/<?=$row['unit']?></p>
                    </div>
                </div>
                <button class="lead-btn">Contact Buyer</button>
            </div>
            <?php } ?>
            <?php } else { ?>
            <h4>No Record Found...!</h4>
            <?php }
      } ?>
        </div>

    </div>
    <!-- buy lead section ends -->


    <!-- companies or product section starts  -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                <div class="sec_title position-relative text-center mb-5">
                    <h2 class="ft-bold">
                        <?php
            if ($search_type == 'comp') {
              echo '"' . $search_keyword . '" Companies';
            } else if ($search_type == 'prod&ser') {
              echo '"' . $search_keyword . ' " Products';
            } ?>
                    </h2>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="row row-sm">
                <?php
        // if user searched for product or service then this block of code will run till line no 230
        if ($search_type == "prod&ser") {
          $key = '%' . $search_keyword . '%';
          $query = "select tbl_products.*, tbl_companies.comp_url, tbl_companies.comp_name, tbl_companies.comp_profile, tbl_companies.membership, tbl_companies.listing_priority from tbl_products join tbl_companies on tbl_products.comp_id = tbl_companies.id where tbl_products.status='Active' and tbl_products.name like ? order by tbl_companies.listing_priority Desc";
          $resStatement = mysqli_prepare($GLOBALS['dbcon'], $query);
          mysqli_stmt_bind_param($resStatement, 's', $key);
          mysqli_stmt_execute($resStatement);
          $products = mysqli_stmt_get_result($resStatement);
          if (mysqli_num_rows($products) > 0) { ?>
                <div class="container">
                    <?php while ($row = mysqli_fetch_array($products)) {
                $name = wordLimit($row['name'], 25);
                $pro_url = $site_url . "/" . $row['url'] . ".html";
                $comp_url = $row['comp_url'];
                $profile = $row['comp_profile'];
                if (!empty($_REQUEST['state_name'])) {
                  $pro_url = $site_url . "/" . $_REQUEST['state_name'] . "/" . $row['url'] . ".html";
                } ?>
                    <div class="visionworldmart-grid-wrap">
                        <div class="visionworldmart-grid-upper">
                            <div class="visionworldmart-grid-thumb">
                                <a href="<?= $site_url . '/' . $comp_url . '/' . $row['url'] . ".htm" ?>"
                                    class="text-center m-auto">
                                    <img src="<?= $site_url ?>/uploaded_files/<?= $row['image_name'] ?>"
                                        alt="<?= $name ?>" title="<?= $name ?>" class="img-fluid">
                                </a>
                            </div>
                            <div class="visionworldmart-rating overlay">
                                <div class="visionworldmart-pr-average high">
                                    <i class="fas fa-user-lock"></i>
                                </div>
                                <div class="visionworldmart-aldeio">
                                    <div class="visionworldmart-rates">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <div class="visionworldmart-all-review"><span>Reviews</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="visionworldmart-grid-fl-wrap">
                            <div class="visionworldmart-caption px-3 py-2">
                                <h4 class="mb-0 ft-medium medium desc">
                                    <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#enquiry"
                                        class="text-dark fs-md"> <?= $name ?>
                                    </a>
                                    <div>
                                        <?= substr($profile, strpos($profile, '>') + 1, 300) . "..." ?>
                                    </div>
                                    <div>
                                        <a class="readmore"
                                            href="<?= $site_url . '/' . $comp_url . '/' . $row['url'] . ".htm" ?>">Read
                                            More</a>
                                    </div>
                                </h4>
                                <div class="visionworldmart-middle-caption mt-3 d-none">
                                    <div class="visionworldmart-location">
                                        <i class="fas fa-check-square"></i>
                                        <?php if (!empty($row['t1'])) { ?>
                                        <?= $row['t1'] ?>
                                        <?php } ?>
                                        <?php if (!empty($row['t2'])) { ?>
                                        <?= $row['t2'] ?>
                                        <?php } ?>
                                        <?php if (!empty($row['b1'])) { ?>
                                        <?= $row['b1'] ?>
                                        <?php } ?>
                                        <?php if (empty($row['b2'])) { ?>
                                        <?= "b2" ?>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                            <div class="visionworldmart-grid-footer py-2 px-3">
                                <a target="_blank" href="<?= $site_url . "/" . $row['comp_url'] ?>">
                                    <span class="verified-badge"><i class="fas fa-check-circle"></i></span>
                                    <?= $row['comp_name'] ?> <br>
                                    <span class="my-5 mx-2"
                                        style="font-size:11px; margin-top:10px;"><?=$row['membership']?></span>
                                </a>
                                <?php if($row['listing_priority'] > 0){?>
                                <img class="premium-listing-img" src="assets/img/pre-listing.png" alt="">
                                <?php }?>
                                <div class="visionworldmart-ft-first">
                                    <div class="visionworldmart-price-range">
                                        <?= $row['price'] ?>
                                    </div>
                                </div>
                                <div class="visionworldmart-ft-last">
                                    <div class="visionworldmart-inline">
                                        <a data-bs-toggle="modal" data-bs-target="#enquiry" title="Call Now">
                                            <button class="cont-supp-btn">Contact Supplier</button></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>

                <?php } else { ?>
                <h4>No Record Found...!</h4>
                <?php }


          // if user searched for company type then this block of code will run 
        } elseif ($search_type == 'comp') {
          $key = '%' . $search_keyword . '%';
          $query = "select id,comp_name,comp_profile,comp_url from tbl_companies where comp_name like ?";
          $resStatement = mysqli_prepare($GLOBALS['dbcon'], $query);
          mysqli_stmt_bind_param($resStatement, 's', $key);
          mysqli_stmt_execute($resStatement);
          $companies = mysqli_stmt_get_result($resStatement);
          if (mysqli_num_rows($companies) > 0) {
            while ($row = mysqli_fetch_assoc($companies)) {
              $comp_id = $row['id'];
              $comp_name = $row['comp_name'];
              $profile = $row['comp_profile'];
              $com_url = $row['comp_url'];
              $query = "select * from tbl_products where comp_id = ?";
              $resStatement = mysqli_prepare($GLOBALS['dbcon'], $query);
              mysqli_stmt_bind_param($resStatement, 's', $comp_id);
              mysqli_stmt_execute($resStatement);
              $product = mysqli_stmt_get_result($resStatement);
              echo '<div class="row row-sm">';
              while ($row = mysqli_fetch_assoc($product)) {
                $name = wordLimit($row['name'], 25);
                $pro_url = $site_url . "/" . $row['url'] . ".html";
                if (!empty($_REQUEST['state_name'])) {
                  $pro_url = $site_url . "/" . $_REQUEST['state_name'] . "/" . $row['url'] . ".html";
                } ?>
                <div class="visionworldmart-grid-wrap">
                    <div class="visionworldmart-grid-upper">
                        <div class="visionworldmart-grid-thumb">
                            <a href="<?= $site_url . '/' . $com_url . '/' . $row['url'] . ".htm" ?>"
                                class="text-center m-auto">
                                <img src="<?= $site_url ?>/uploaded_files/<?= $row['image_name'] ?>" alt="<?= $name ?>"
                                    title="<?= $name ?>" class="prod-img">
                            </a>
                        </div>
                        <div class="visionworldmart-rating overlay">
                            <div class="visionworldmart-pr-average high">
                                <i class="fas fa-user-lock"></i>
                            </div>
                            <div class="visionworldmart-aldeio">
                                <div class="visionworldmart-rates">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <div class="visionworldmart-all-review"><span>Reviews</span></div>
                            </div>
                        </div>
                    </div>
                    <div class="visionworldmart-grid-fl-wrap">
                        <div class="visionworldmart-caption px-3 py-2">
                            <h4 class="mb-0 ft-medium medium desc">
                                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#enquiry"
                                    class="text-dark fs-md"> <?= $name ?>
                                </a>
                                <div>
                                    <?= substr($profile, strpos($profile, '>') + 1, 300) . "..." ?>
                                </div>
                                <div>
                                    <a class="readmore"
                                        href="<?= $site_url . '/' . $com_url . '/' . $row['url'] . ".htm" ?>">Read
                                        More</a>
                                </div>
                            </h4>
                            <div class="visionworldmart-middle-caption mt-3 d-none">
                                <div class="visionworldmart-location">
                                    <i class="fas fa-check-square"></i>
                                    <?php if (!empty($row['t1'])) { ?>
                                    <?= $row['t1'] ?>
                                    <?php } ?>
                                    <?php if (!empty($row['t2'])) { ?>
                                    <?= $row['t2'] ?>
                                    <?php } ?>
                                    <?php if (!empty($row['b1'])) { ?>
                                    <?= $row['b1'] ?>
                                    <?php } ?>
                                    <?php if (empty($row['b2'])) { ?>
                                    <?= "b2" ?>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="visionworldmart-grid-footer py-2 px-3">
                            <a target="_blank" href="<?= $site_url . "/" . $com_url ?>">
                                <span class="verified-badge"><i class="fas fa-check-circle"></i></span>
                                <?= $comp_name ?> <br>
                            </a>
                            <div class="visionworldmart-ft-first">
                                <div class="visionworldmart-price-range">
                                    <?= $row['price'] ?>
                                </div>
                            </div>
                            <div class="visionworldmart-ft-last">
                                <div class="visionworldmart-inline">
                                    <a data-bs-toggle="modal" data-bs-target="#enquiry" title="Call Now">
                                        <button class="cont-supp-btn">Contact Supplier</button></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
              }
            }
            ?>
                <?php
          } else { ?>
                <h4>No Record Found...!</h4>
                <?php
          }
        }
        ?>
            </div>
        </div>
    </div>
</section>


<?php include_once 'footer.php'; ?>