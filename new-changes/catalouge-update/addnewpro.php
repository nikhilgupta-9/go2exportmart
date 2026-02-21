<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Include your database connection file
    include 'db_connection.php';

    // Variables from POST data
    $sub_cat = $_POST['cat'];
    $nProd = $_POST['name_of_prod'];
    $name_of_prod = strtoupper(mb_substr($nProd, 0, 1)) . strtolower(mb_substr($nProd, 1));
    $url = strtolower(str_replace(' ', '-', $name_of_prod));
    $final_cat = $_POST['sub-cat'];
    $descrip = $_POST['discription'];
    $discription = '<p style="text-align:justify">' . $descrip . '</p>';
    $dtstamp = date("Y-m-d h:i:s");

    // File upload handling
    if (isset($_FILES['image'])) {
        $file_name = $_FILES['image']['name'];
        $file_size = $_FILES['image']['size'];
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_type = $_FILES['image']['type'];
        $file_error = $_FILES['image']['error'];

        // Check for upload errors
        if ($file_error !== UPLOAD_ERR_OK) {
            echo "File upload error: " . $file_error;
            exit;
        }

        // File extension and size validation
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
        $uploadOk = true;

        // Validate file extension
        if (!in_array($file_ext, $allowed_extensions)) {
            echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            $uploadOk = false;
        }

        // Validate file size (example limit: 5MB)
        $max_file_size = 5 * 1024 * 1024; // 5MB in bytes
        if ($file_size > $max_file_size) {
            echo "Sorry, your file is too large.";
            $uploadOk = false;
        }

        if ($uploadOk) {
            // Move uploaded file to destination directory
            $upload_directory = "../uploaded_files/";
            if (move_uploaded_file($file_tmp, $upload_directory . $file_name)) {
                // Prepare SQL statement with placeholders
                $sql = "INSERT INTO `tbl_products` (`comp_id`, `cat_id`, `subcat_id`, `finalcat_id`, `image_name`, `name`, `url`, `description`, `meta_title`, `meta_description`, `meta_keywords`, `status`, `created_at`)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Active', ?)";

                // Use prepared statement to prevent SQL injection
                if ($stmt = mysqli_prepare($conn, $sql)) {
                    // Bind parameters to the prepared statement
                    mysqli_stmt_bind_param($stmt, "ssssssssssss", $comp_id, $sub_cat, $final_cat, $file_name, $name_of_prod, $url, $discription, $name_of_prod, $name_of_prod, $name_of_prod, $dtstamp);

                    // Set comp_id based on your application logic (example: hardcoded for demo)
                    $comp_id = 1; // Replace with actual comp_id from your application logic

                    // Execute the statement
                    if (mysqli_stmt_execute($stmt)) {
                        echo "File uploaded successfully and product added.";
                    } else {
                        echo "Error: " . mysqli_error($conn);
                    }

                    // Close statement
                    mysqli_stmt_close($stmt);
                } else {
                    echo "Error: Unable to prepare SQL statement.";
                }
            } else {
                echo '<script>alert("Can\'t upload image ")</script>';
            }
        }
    } else {
        echo "No file uploaded.";
    }

    // Close database connection
    mysqli_close($conn);
}
?>
