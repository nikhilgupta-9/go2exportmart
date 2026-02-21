<?php include_once 'header.php';?>

<script src="assets/js/validate.js"></script>
<div class="container">
    <div class="new-mem-form">
        <h4 class="text-center">Create your Company Account for <span class="text-highlight">FREE</span></h4>
        <p class="text-center">"Open the door for customers to easily discover and reach out to you."</p>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <form action="<?= htmlspecialchars($site_url . "/enquiry-submit.php") ?>" method="post">
                    <div class="mb-3">
                        <label for="njName">Enter your Name</label>
                        <input type="text" id="njName" name="u_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="njCName">Enter your Company Name</label>
                        <input type="text" id="njCName" name="u_email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="njEmail">Enter your Email</label>
                        <input type="email" class="form-control" id="u_email" name="njEmail" required>
                    </div>
                    <div class="mb-3">
                        <label for="njNum">Mobile Number</label>
                        <input id="njNum" name="u_phone" type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="njPro">Product/Serivice</label>
                        <input type="text" id="njPro" name="u_message" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="njState">State</label>
                    <select class="form-select" name="njState" id="njState" required>
                            <option value="">Select your State</option>
                            <option value="Andhra Pradesh">Andhra Pradesh</option>
                            <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                            <option value="Assam">Assam</option>
                            <option value="Bihar">Bihar</option>
                            <option value="Chhattisgarh">Chhattisgarh</option>
                            <option value="Delhi">Delhi</option>
                            <option value="Goa">Goa</option>
                            <option value="Gujarat">Gujarat</option>
                            <option value="Haryana">Haryana</option>
                            <option value="Himachal Pradesh">Himachal Pradesh</option>
                            <option value="Jammu & Kashmir">Jammu & Kashmir</option>
                            <option value="Jharkhand">Jharkhand</option>
                            <option value="Karnataka">Karnataka</option>
                            <option value="Kerala">Kerala</option>
                            <option value="Madhya Pradesh">Madhya Pradesh</option>
                            <option value="Maharashtra">Maharashtra</option>
                            <option value="Manipur">Manipur</option>
                            <option value="Meghalaya">Meghalaya</option>
                            <option value="Mizoram">Mizoram</option>
                            <option value="Nagaland">Nagaland</option>
                            <option value="Odisha">Odisha</option>
                            <option value="Punjab">Punjab</option>
                            <option value="Rajasthan">Rajasthan</option>
                            <option value="Sikkim">Sikkim</option>
                            <option value="Tamil Nadu">Tamil Nadu</option>
                            <option value="Telangana">Telangana</option>
                            <option value="Tripura">Tripura</option>
                            <option value="Uttar Pradesh">Uttar Pradesh</option>
                            <option value="Uttarakhand">Uttarakhand</option>
                            <option value="West Bengal">West Bengal</option>
                        </select>
                    </div>
                <div class="text-center">
                    <button onclick="validateForm()" name="submit" type="submit" class="new-j-btn">Create Account</button>
                </div>
                    </form>
            </div>
        </div>
    </div>
</div>



<?php include_once 'footer.php';?>