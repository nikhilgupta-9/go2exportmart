<?php
include_once "db_connection.php";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'];
    $stmt = $conn->prepare("SELECT `mobile`, `email` FROM `tbl_offers` WHERE `id` = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $stmt->bind_result($mobile, $email);
    $stmt->fetch();      
    $response = array(
        'mobile' => $mobile,
        'email' => $email
    );
    header('Content-Type: application/json');
    echo json_encode($response);

    // Close the statement
    $stmt->close();
} else {
    // If request method is not POST
    echo "Invalid request method.";
}