<?php
session_start(); // Ensure session is started

// Check if the form data is received
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize inputs
    $customer_name = htmlspecialchars($_POST['customer_name']);
    $address = htmlspecialchars($_POST['address']);
    $phone = htmlspecialchars($_POST['phone']);
    $total_price = floatval($_POST['total']);
    $total_quantity = intval($_POST['quantity']);

    // Example of handling the data (you would typically store or process this data as per your application's requirements)
    // Here, we can redirect to confirmation page with session data or display inline confirmation message
    $_SESSION['order_details'] = array(
        'customer_name' => $customer_name,
        'address' => $address,
        'phone' => $phone,
        'total_price' => $total_price,
        'total_quantity' => $total_quantity,
        'cart' => $_SESSION['cart']
    );

    // Redirect to confirmation page
    header("Location: confirmation.php");
    exit();
} else {
    // Redirect if accessed directly without POST method
    header("Location: customer_details.php");
    exit();
}
?>
