<?php
session_start(); // Ensure session is started

// Check if cart is empty
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "Your cart is empty. Please add items to your cart before proceeding.";
    exit();
}

// Calculate total price and quantity
$total_price = 0;
$total_quantity = 0;

foreach ($_SESSION['cart'] as $item) {
    $total_price += $item['Price'] * $item['Quantity'];
    $total_quantity += $item['Quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
     rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Customer Details</h5>
                        <p><strong>Order Summary:</strong></p>
                        <ul class="list-group">
                            <?php foreach ($_SESSION['cart'] as $key => $item): ?>
                                <li class="list-group-item">
                                    <span><?php echo $item['Item_Name']; ?></span>
                                    <span class="float-end">Quantity: <?php echo $item['Quantity']; ?></span><br>
                                    <span>Price: ₹ <?php echo number_format($item['Price'], 2); ?> each</span><br>
                                    <span>Subtotal: ₹ <span class="subtotal"><?php echo number_format($item['Price'] * $item['Quantity'], 2); ?></span></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <hr>
                        <form action="process_order.php" method="POST">
                            <div class="mb-3">
                                <label for="customer_name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="customer_name" name="customer_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control" id="address" name="address" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="text" class="form-control" id="phone" name="phone" required>
                            </div>
                            <input type="hidden" name="total" value="<?php echo $total_price; ?>">
                            <input type="hidden" name="quantity" value="<?php echo $total_quantity; ?>">
                            <button type="submit" class="btn btn-primary" onclick="return confirm('Are you sure you want to place this order?')">Place Order</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript to update total dynamically -->
    <script>
        // Function to update subtotal and total
        function updateTotal() {
            let total = 0;
            document.querySelectorAll('.list-group-item').forEach((item, index) => {
                const quantity = parseInt(item.querySelector('.float-end').textContent.split(' ')[1]);
                const price = parseFloat(item.querySelector('span:nth-child(3)').textContent.split(' ')[1]);
                const subtotal = quantity * price;
                total += subtotal;
                item.querySelector('.subtotal').textContent = subtotal.toFixed(2);
            });

            document.querySelector('.text-right.total').textContent = total.toFixed(2);
        }

        // Initial calculation on page load
        updateTotal();
    </script>

</body>
</html>
