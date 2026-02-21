<?php
include_once "includes/db_connection.php";

$state_query = $conn->query("SELECT `name` FROM `states` WHERE `country_id` = '101'");


if(isset($_POST['post-enq'])){
    $product = $_POST['product'];
    $quantity = $_POST['quantity'];
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $state = $_POST['state'];
    $description = $_POST['descrip'];
    $query = "INSERT INTO `tbl_post_enquiry`(`product`,`quantity`,`name`,`mobile`,`email`,`state`,`descrip`) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sssssss", $product, $quantity, $name, $mobile, $email, $state, $description);
    if($stmt->execute()){
        echo '<div class="query-msg"><div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> Enquiry Inserted Successfully.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
               </div></div>';
    } else {
        echo '<div class="query-msg"><div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> Unable to insert enquiry.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div></div>';

              error_log("Error: " . $stmt->error);
    }
    $stmt->close();
    $conn->close();
}
?>

<style>
.conta{
    display: flex;
    justify-content: center;
    align-items: center;
}
</style>
<div class="container">
    <div class="conta mt-5">
        <form action="#" method="post">
        <div class="row">
            <div class="col-md-5 mb-4">
                <label for="product">Product</label>
                <input type="text" name="product" id="product" class="form-control">
            </div>
            <div class="col-md-5 mb-4   ">
                <label for="quantity">Quantity</label>
                <input type="text" name="quantity" id="quantity" class="form-control">
            </div>
            <div class="col-md-5 mb-4">
                <label for="name">Buyer Name</label>
                <input type="text" name="name" id="name" class="form-control">
            </div>
            <div class="col-md-5 mb-4">
                <label for="mobile">Buyer Contact Number</label>
                <input type="text" name="mobile" id="mobile" class="form-control">
            </div>
            <div class="col-md-5 mb-4">
                <label for="email">Buyer Email</label>
                <input type="text" name="email" id="email" class="form-control">
            </div>
            <div class="col-md-5 mb-4">
                <label for="state">State</label>
                <select name="state" id="state" class="form-select">
                    <?php while($row_estate = mysqli_fetch_assoc($state_query)){?>
                        <option value="<?=$row_estate['name']?>"><?=$row_estate['name']?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-5 mb-4">
                <label for="descrip">Description</label>
                <textarea name="descrip" id="descrip" class="form-control" placeholder="Enter Buyer Description"></textarea>
            </div>
        </div>
        <div class="text-center">
            <button type="submit" name="post-enq" class="btn btn-primary">Post Enquiry</button>
        </div>
    </form>
</div>
</div>

<?php
include_once "includes/footer.php"
?>