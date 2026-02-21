<?php
include_once "includes/layout.php";
$keywords = $conn->query("SELECT `name` FROM `tbl_products` WHERE `comp_id` = '$comp_id'");
?>
<div class="mx-2">
    <form action="#" method="post" class="my-3">
        <div class="row">
            <div class="col-7">
                <h3 class="py-2 text-danger">Enquiries</h3>
            </div>
            <!-- <div class="col-5">
                <div class="d-flex">
                    <input type="text" name="keyword" class="form-control" placeholder="Search Keyword">
                    <button class="btn btn-outline-primary ms-2" name="keyword-search">Search</button>
                </div>
            </div> -->
        </div>
    </form>
    <div class="table-container">
        <table class="table table-striped table-hover">
            <thead class="table-danger">
                <th>Sno</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Name</th>
                <th>Mobile</th>
                <th>Email</th>
                <th>Description</th>
            </thead>
            <tbody>
                <?php
                if (isset($_POST['keyword-search'])) {
                    while ($keyword = mysqli_fetch_assoc($keywords)) {
                        $query = "SELECT * FROM `tbl_offers` WHERE `offer_title` RLIKE '[[:<:]]" . $conn->real_escape_string($keyword) . "[[:>:]]' AND `status` = 'Inactive'";
                        $result = $conn->query($query);
                        $sno = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <tr>
                    <td><?= $sno ?></td>
                    <td><?= htmlspecialchars($row['offer_title']) ?></td>
                    <td><?= htmlspecialchars($row['qty'] . " " . $row['unit']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['mobile']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                </tr>
                    <?php
                            ++$sno;
                        }
                    }
                } else {
                    ?>
                    <tr>
                        <td>No Result Found!</td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        document.title = "Enquiry";
        const listUl = document.querySelector('.side-nav-ul');
        const allLinks = listUl.querySelectorAll('a');
        allLinks.forEach(link => {
            if (link.innerHTML == "Enquiry") {
                link.classList.add('active');
            }
        })
    </script>

    <?php
    include_once "includes/footer.php";
    ?>