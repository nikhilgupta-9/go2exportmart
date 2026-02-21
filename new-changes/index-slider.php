<section class="hero1 p-0">
    <?php

    $index_slider = db_query("select * from tbl_header_flash where header_flash_status='Active'");

    if (mysqli_num_rows($index_slider) > 0) { ?>
        <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner"><?php $i = 1;
            while ($row = mysqli_fetch_array($index_slider)) { ?>

                    <div class="carousel-item <?php if ($i++ == 1) { ?> active <?php } ?>">
                        <img src="<?= $site_url ?>/flash_images/<?= $row['header_flash_image_name'] ?>" alt="Vision World Mart"
                            class="d-block w-100 h-80%">
                    </div><?php } ?>
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls"
                data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true"></span><span
                    class="visually-hidden">Previous</span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls"
                data-bs-slide="next"><span class="carousel-control-next-icon" aria-hidden="true"></span><span
                    class="visually-hidden">Next</span></button>
        </div> <?php } ?>
</section>