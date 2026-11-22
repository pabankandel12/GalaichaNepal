<?php
session_start();
include('../admin/config.php');

if (isset($_GET['pid']) && isset($_GET['pname'])) {

    // Handle pid (can be array or string)
    $pid = $_GET['pid'];
    $pidArray = json_decode($pid, true);
    if (is_array($pidArray)) {
        $pid = implode(", ", $pidArray);
    }
    $pid = mysqli_real_escape_string($conn, $pid);
    
    // Other details
    $username = mysqli_real_escape_string($conn, $_GET['username']);
    $tamt = floatval($_GET['tAmt']);
    $name = mysqli_real_escape_string($conn, $_GET['name']);
    $phone = mysqli_real_escape_string($conn, $_GET['phone']);
    $email = mysqli_real_escape_string($conn, $_GET['email']);
    $address = mysqli_real_escape_string($conn, $_GET['address']);
    $date = date("Y-m-d H:i:s");


    if (isset($_GET['pname'])) {
        $raw_pname = urldecode($_GET['pname']);

        // Remove the ?data= part if it exists
        $clean_pname = explode('?data=', $raw_pname)[0];

        // Try decoding JSON
        $pname_array = json_decode($clean_pname, true);

        if (!is_array($pname_array)) {
            // If not valid JSON, just save as plain string
            $pname_array = [$clean_pname];
        }

        // Convert to comma-separated string
        $pname_for_db = implode(", ", $pname_array);
    }



    // Insert into DB
    $sql = "INSERT INTO P_order (name, phone, email, address, pname, totalam, username, order_date,product_id) 
            VALUES ('$name', '$phone', '$email', '$address', '$pname_for_db', '$tamt', '$username', '$date', '$pid')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Order placed successfully!'); window.location='../index.php';</script>";
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Required parameters missing!";
}
