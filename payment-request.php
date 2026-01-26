<?php
session_start();

// Determine if request is coming from cart.php
$fromCart = isset($_POST['from_cart']);

// Common fields
$amount = null;
$purchase_order_id = null;
$purchase_order_name = null;
$name = '';
$email = '';
$phone = '';

if ($fromCart) {
    // Flow coming directly from cart.php
    $amount = $_POST['inputAmount4'] * 100; // already in rupees on cart, convert to paisa
    $purchase_order_id = $_POST['inputPurchasedOrderId4'];
    $purchase_order_name = $_POST['inputPurchasedOrderName'];

    // Use logged-in user info where available; fall back to safe defaults
    $name = $_SESSION['user_name'] ?? 'Customer';
    $email = $_SESSION['user_email'] ?? 'customer@example.com';
    // simple numeric placeholder if phone not tracked in users table
    $phone = $_SESSION['user_phone'] ?? '9800000000';

    $redirectOnError = 'cart.php';
} else {
    // Invalid entry point
    header('Location: cart.php');
    exit();
}

// Basic validation
if (empty($amount) || empty($purchase_order_id) || empty($purchase_order_name) || empty($name) || empty($email) || empty($phone)) {
    header("Location: " . $redirectOnError);
    exit();
}
// check if the amount is a number
if (!is_numeric($amount)) {
    header("Location: " . $redirectOnError);
    exit();
}

// check if the phone number is a number
if (!is_numeric($phone)) {
    header("Location: " . $redirectOnError);
    exit();
}

// check if the email is valid
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: " . $redirectOnError);
    exit();
}

$postFields = array(
    
    "return_url" => "http://localhost/ecom/payment-response.php",
    
    "website_url" => "http://localhost/ecom/",
    "amount" => $amount,
    "purchase_order_id" => $purchase_order_id,
    "purchase_order_name" => $purchase_order_name,
    "customer_info" => array(
        "name" => $name,
        "email" => $email,
        "phone" => $phone
    )
);

$jsonData = json_encode($postFields);

$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://a.khalti.com/api/v2/epayment/initiate/',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => $jsonData,
    CURLOPT_HTTPHEADER => array(
        'Authorization: key ce0b9c17973c49f5b6b45c63e73fe5fd',
        'Content-Type: application/json',
    ),
));

$response = curl_exec($curl);


if (curl_errno($curl)) {
    echo 'Error:' . curl_error($curl);
} else {
    $responseArray = json_decode($response, true);

    if (isset($responseArray['error'])) {
        echo 'Error: ' . $responseArray['error'];
    } elseif (isset($responseArray['payment_url'])) {
        // Redirect the user to the payment page
        header('Location: ' . $responseArray['payment_url']);
    } else {
        echo 'Unexpected response: ' . $response;
    }
}

curl_close($curl);
