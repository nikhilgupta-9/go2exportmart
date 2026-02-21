<?php
include_once "includes/layout.php";
?>
<div class="mx-2">
    <form action="#" method="post" class="my-3">
        <div class="row">
            <div class="col-7">
                <h3 class="py-2 text-danger">Buy Leads</h3>
            </div>
            <div class="col-5">
                <div class="d-flex">
                    <input type="text" name="keyword" class="form-control" placeholder="Search Keyword">
                    <button class="btn btn-outline-primary ms-2" name="keyword-search">Search</button>
                </div>
            </div>
        </div>
    </form>
    <?php
    if (isset($_POST['keyword-search'])) {
        $keyword = htmlspecialchars($_POST['keyword']);
        $query = "SELECT * FROM `tbl_offers` WHERE `offer_title` RLIKE '[[:<:]]" . $conn->real_escape_string($keyword) . "[[:>:]]' AND `status` = 'Active'";
        $result = $conn->query($query);
        $sno = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            $mobile = $row['mobile'];   
            $hidd_m = substr($mobile, 8, 2);
            $email = htmlspecialchars($row['email']);
            $e_len = strlen($email);
            $mail_last = substr($email, $e_len-12, 12);
            $x_len = $e_len - 12;
    ?>
    <div class="lead-container">
        <div class="lead-box">
            <div class="lead-action">
            </div>
            <h5><?= htmlspecialchars($row['offer_title']) ?></h5>
            <div class="row">
                <div class="col-md-7">
                    <div class="lead-deta">
                        <p><?= htmlspecialchars($row['qty'] . " " . $row['unit']) ?></p>
                        <p>
                            <?= htmlspecialchars($row['description']) ?>
                        </p>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="lead-action">
                        <input type="hidden" value="<?=$row['id']?>">
                        <p><?= htmlspecialchars($row['name']); ?></p>
                        <p id="mobile">Mobile: <?='XXXXXXXX' . htmlspecialchars($hidd_m)?><br>Email:
                            <?php
                            for($i = 1; $i<=$x_len; $i++){
                                echo "X";
                            }
                            echo $mail_last;
                            ?>
                        </p>
                        <button value="<?=$row['id']?>" class="btn btn-outline-success contactBuyer">Contact
                            Buyer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
        ++$sno;
            }
        } else {
            echo 'No Result Found!';
        }
    ?>
    </tbody>
    </table>
</div>
<script>
$(document).ready(function() {
    $('.contactBuyer').click(function() {
        const id = $(this).val();
        const $button = $(this);
        const $mobile = $button.closest('.lead-action').find('#mobile');
        console.log(id);
        $.ajax({
            url: 'includes/get_info.php',
            type: 'POST',
            data: {
                id: id,
                comp_id: <?=$comp_id?>
            },
            success: function(response) {
                // console.log('Response: ', response);
                $mobile.html(`
                    <p>Mobile: ${response.mobile}<br>
                    Email: ${response.email}</p>
                `);
            },
            error: function(xhr, status, error) {
                console.error('Request failed with status: ', status);
            }
        });
    });
});


document.title = "Buy Leads";

const listUl = document.querySelector('.side-nav-ul');
const allLinks = listUl.querySelectorAll('a');

allLinks.forEach(link => {
    if (link.innerHTML == "Buy Leads") {
        link.classList.add('active');
    }
})
</script>
<?php
include_once "includes/footer.php";
?>