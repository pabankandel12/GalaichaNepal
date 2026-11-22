<?php
session_start();
if (!isset($_SESSION['Normal_username'])) {
    header("Location: login.php");
    exit();
} else {
    $username = $_SESSION['Normal_username'];
}

// Initialize variables to avoid undefined warnings
$name = $phone = $email = $address = "";
if (isset($_POST['oname'])) {
    $name = $_POST['oname'];
    $phone = $_POST['ophone'];
    $email = $_POST['oemail'];
    $address = $_POST['oaddress'];
}

// Cart calculation
$total = 0;
$pid = [];
$pname = [];
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += ($item['p_price'] * 1); // Change '1' to qty if exists
        $pid[] = $item['p_id'];
        $pname[] = $item['p_name'];
    }
} else {
    $total = 100;
}

// eSewa setup
$tax_amount = 10;
$total_amount = $total + $tax_amount;
$transaction_uuid = uniqid();
$product_code = "EPAYTEST";
$secret = "8gBm/:&EnhH.1/q";
$data = [
    "total_amount" => $total_amount,
    "transaction_uuid" => $transaction_uuid,
    "product_code" => $product_code
];
$message = "";
foreach ($data as $key => $value) {
    $message .= "$key=$value,";
}
$message = rtrim($message, ",");
$signature = base64_encode(hash_hmac('sha256', $message, $secret, true));

// Prepare URL encoded variables for success_url
$pid_str = $pid;
$pname_str = urlencode(json_encode($pname));
$name_enc = urlencode($name);
$phone_enc = urlencode($phone);
$email_enc = urlencode($email);
$address_enc = urlencode($address);
$username_enc = urlencode($username);
$total_amount_enc = urlencode($total_amount);

$success_url = "http://localhost:8888/FinalProject-ERROR%20MANAGE/payments/success_payment.php?"
    . "pid=" . urlencode(json_encode($pid))
    . "&username={$username_enc}"
    . "&tAmt={$total_amount_enc}"
    . "&name={$name_enc}"
    . "&phone={$phone_enc}"
    . "&email={$email_enc}"
    . "&address={$address_enc}"
    . "&pname={$pname_str}"; // Only product names
//"http://localhost/FinalProject-ERROR%20MANAGE/testing/success_payment.php?pid={$pid_str}&username={$username_enc}&tAmt={$total_amount_enc}&name={$name_enc}&phone={$phone_enc}&email={$email_enc}&address={$address_enc}&pname={$pname_str}"
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-sewa payment</title>
</head>

<body>
    <form method="POST" action="https://rc-epay.esewa.com.np/api/epay/main/v2/form">
        <input type="hidden" name="amount" value="<?php echo $total; ?>">
        <input type="hidden" name="tax_amount" value="<?php echo $tax_amount; ?>">
        <input type="hidden" name="total_amount" value="<?php echo $total_amount; ?>">
        <input type="hidden" name="transaction_uuid" value="<?php echo $transaction_uuid; ?>">
        <input type="hidden" name="product_code" value="<?php echo $product_code; ?>">
        <input type="hidden" name="product_service_charge" value="0">
        <input type="hidden" name="product_delivery_charge" value="0">
        <input type="hidden" name="success_url"
            value="<?php echo $success_url; ?>">
        <input type="hidden" name="failure_url" value="http://localhost/FinalProject-ERROR%20MANAGE/index.php">
        <input type="hidden" name="signed_field_names" value="total_amount,transaction_uuid,product_code">
        <input type="hidden" name="signature" value="<?php echo $signature; ?>">

        <button type="submit" id="esewaPayBtn">Pay with eSewa</button>
    </form>

</body>

</html>