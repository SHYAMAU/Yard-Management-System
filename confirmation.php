<?php
session_start(); // Ensure session is started

// Check if order details are present in session
if (!isset($_SESSION['order_details'])) {
    // Redirect to customer_details.php if session data is not found
    header("Location: customer_details.php");
    exit();
}

$order_details = $_SESSION['order_details'];

// Database connection settings
$servername = "localhost:3307";
$username = "root";
$password = ""; // default password is empty in XAMPP
$dbname = "orders_db"; // replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare SQL statement to insert order details into the database
$sql = "INSERT INTO orders (customer_name, address, phone, total_price, total_quantity, items)
        VALUES (?, ?, ?, ?, ?, ?)";

// Prepare and bind parameters
$stmt = $conn->prepare($sql);

// Initialize variables to bind parameters
$customer_name = $order_details['customer_name'];
$address = $order_details['address'];
$phone = $order_details['phone'];
$total_price = $order_details['total_price'];
$total_quantity = $order_details['total_quantity'];
$items_json = json_encode($order_details['cart']); // Serialize items array to JSON

// Bind parameters
$stmt->bind_param("sssdss", $customer_name, $address, $phone, $total_price, $total_quantity, $items_json);

// Execute the statement
if ($stmt->execute()) {
    // Order successfully inserted into database
    $order_id = $stmt->insert_id; // Get the auto-generated order ID
    unset($_SESSION['order_details']); // Clear session data after successful insertion
} else {
    // Error occurred while inserting the order
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close statement and connection
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
     rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .order-summary {
            border: 1px solid #ddd; /* Border style */
            border-radius: 8px; /* Rounded corners */
            padding: 20px; /* Padding inside the box */
            margin: 20px auto; /* Center align and add margin */
            max-width: 600px; /* Limit maximum width */
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="order-summary"> <!-- Boxed layout starts here -->
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Order Confirmation</h5>
                            <p>Thank you for your order, <?php echo htmlspecialchars($order_details['customer_name']); ?>!</p>
                            <p>Your order details:</p>
                            <ul class="list-group">
                                <?php foreach ($order_details['cart'] as $item): ?>
                                    <li class="list-group-item">
                                        <span><strong><?php echo htmlspecialchars($item['Item_Name']); ?></strong></span><br>
                                        <span>Quantity: <?php echo $item['Quantity']; ?></span><br>
                                        <span>Price: ₹ <?php echo number_format($item['Price'], 2); ?> each</span><br>
                                        <span>Subtotal: ₹ <?php echo number_format($item['Price'] * $item['Quantity'], 2); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <hr>
                            <p><strong>Delivery Address:</strong> <?php echo htmlspecialchars($order_details['address']); ?></p>
                            <p><strong>Contact Number:</strong> <?php echo htmlspecialchars($order_details['phone']); ?></p>
                            <p><strong>Total Price:</strong> ₹ <?php echo number_format($order_details['total_price'], 2); ?></p>
                            <p><strong>Total Quantity:</strong> <?php echo $order_details['total_quantity']; ?></p>
                            <p>Your order has been confirmed and will be processed shortly.</p>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>
</body>
</html>
