<?php
// Database connection settings
$servername = "localhost";
$port = "3307"; // Change the port if necessary
$username = "root";
$password = "";
$dbname = "orders_db";

// Create connection
$conn = new mysqli($servername . ":" . $port, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle CRUD operations
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $customer_name = $_POST['customer_name'];
                $address = $_POST['address'];
                $phone = $_POST['phone'];
                $total_price = $_POST['total_price'];
                $total_quantity = $_POST['total_quantity'];
                $items_json = json_encode($_POST['items']);

                $sql = "INSERT INTO orders (customer_name, address, phone, total_price, total_quantity, items) 
                        VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssdss", $customer_name, $address, $phone, $total_price, $total_quantity, $items_json);

                if ($stmt->execute()) {
                    echo "Order created successfully.";
                } else {
                    echo "Error creating order: " . $stmt->error;
                }
                $stmt->close();
                break;

            case 'update':
                $order_id = $_POST['order_id'];
                $customer_name = $_POST['customer_name'];
                $address = $_POST['address'];
                $phone = $_POST['phone'];
                $total_price = $_POST['total_price'];
                $total_quantity = $_POST['total_quantity'];
                $items_json = json_encode($_POST['items']);

                $sql = "UPDATE orders SET customer_name = ?, address = ?, phone = ?, total_price = ?, total_quantity = ?, items = ? 
                        WHERE order_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssdssi", $customer_name, $address, $phone, $total_price, $total_quantity, $items_json, $order_id);

                if ($stmt->execute()) {
                    echo "Order updated successfully.";
                } else {
                    echo "Error updating order: " . $stmt->error;
                }
                $stmt->close();
                break;

            case 'delete':
                $order_id = $_POST['order_id'];
                $sql = "DELETE FROM orders WHERE order_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $order_id);
                if ($stmt->execute()) {
                    echo "Order deleted successfully.";
                } else {
                    echo "Error deleting order: " . $stmt->error;
                }
                $stmt->close();
                break;
        }
    }
}

// Fetch orders from the database
$sql = "SELECT * FROM orders";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .container {
            margin-top: 50px;
        }

        .table-responsive {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="text-center mb-4">Orders Management</h2>

        <!-- Create Order Form -->
        <div class="mb-4">
            <h4>Create New Order</h4>
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <div class="row">
                    <div class="col-sm-2">
                        <input type="text" class="form-control" name="customer_name" placeholder="Customer Name" required>
                    </div>
                    <div class="col-sm-2">
                        <input type="text" class="form-control" name="address" placeholder="Address" required>
                    </div>
                    <div class="col-sm-2">
                        <input type="text" class="form-control" name="phone" placeholder="Phone" required>
                    </div>
                    <div class="col-sm-2">
                        <input type="number" class="form-control" name="total_price" placeholder="Total Price" step="0.01" required>
                    </div>
                    <div class="col-sm-2">
                        <input type="number" class="form-control" name="total_quantity" placeholder="Total Quantity" required>
                    </div>
                    <div class="col-sm-2">
                        <button type="submit" name="action" value="create" class="btn btn-primary">Create Order</button>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col">
                        <textarea class="form-control" name="items" placeholder="Items JSON Array (e.g., [{&quot;Item_Name&quot;: &quot;Item1&quot;, &quot;Price&quot;: 10, &quot;Quantity&quot;: 2}, ...])" required></textarea>
                    </div>
                </div>
            </form>
        </div>

        <!-- Orders Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer Name</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Total Price</th>
                        <th>Total Quantity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['order_id'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['customer_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                            echo "<td>₹ " . number_format($row['total_price'], 2) . "</td>";
                            echo "<td>" . $row['total_quantity'] . "</td>";
                            echo "<td>";
                            // Update Button with Modal
                            echo "<button type='button' class='btn btn-primary btn-sm me-1' data-bs-toggle='modal' data-bs-target='#updateModal" . $row['order_id'] . "'>Update</button>";
                            // Delete Form
                            echo "<form method='post' action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "'>";
                            echo "<input type='hidden' name='order_id' value='" . $row['order_id'] . "'>";
                            echo "<button type='submit' name='action' value='delete' class='btn btn-danger btn-sm'>Delete</button>";
                            echo "</form>";
                            echo "</td>";
                            echo "</tr>";

                            // Update Modal
                            echo "<div class='modal fade' id='updateModal" . $row['order_id'] . "' tabindex='-1' aria-labelledby='updateModalLabel" . $row['order_id'] . "' aria-hidden='true'>";
                            echo "<div class='modal-dialog'>";
                            echo "<div class='modal-content'>";
                            echo "<div class='modal-header'>";
                            echo "<h5 class='modal-title' id='updateModalLabel" . $row['order_id'] . "'>Update Order</h5>";
                            echo "<button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>";
                            echo "</div>";
                            echo "<form method='post' action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "'>";
                            echo "<div class='modal-body'>";
                            echo "<input type='hidden' name='order_id' value='" . $row['order_id'] . "'>";
                            echo "<div class='mb-3'>";
                            echo "<label for='customer_name_update" . $row['order_id'] . "' class='form-label'>Customer Name</label>";
                            echo "<input type='text' class='form-control' id='customer_name_update" . $row['order_id'] . "' name='customer_name' value='" . htmlspecialchars($row['customer_name']) . "' required>";
                            echo "</div>";
                            echo "<div class='mb-3'>";
                            echo "<label for='address_update" . $row['order_id'] . "' class='form-label'>Address</label>";
                            echo "<input type='text' class='form-control' id='address_update" . $row['order_id'] . "' name='address' value='" . htmlspecialchars($row['address']) . "' required>";
                            echo "</div>";
                            echo "<div class='mb-3'>";
                            echo "<label for='phone_update" . $row['order_id'] . "' class='form-label'>Phone</label>";
                            echo "<input type='text' class='form-control' id='phone_update" . $row['order_id'] . "' name='phone' value='" . htmlspecialchars($row['phone']) . "' required>";
                            echo "</div>";
                            echo "<div class='mb-3'>";
                            echo "<label for='total_price_update" . $row['order_id'] . "' class='form-label'>Total Price</label>";
                            echo "<input type='number' class='form-control' id='total_price_update" . $row['order_id'] . "' name='total_price' value='" . $row['total_price'] . "' step='0.01' required>";
                            echo "</div>";
                            echo "<div class='mb-3'>";
                            echo "<label for='total_quantity_update" . $row['order_id'] . "' class='form-label'>Total Quantity</label>";
                            echo "<input type='number' class='form-control' id='total_quantity_update" . $row['order_id'] . "' name='total_quantity' value='" . $row['total_quantity'] . "' required>";
                            echo "</div>";
                            echo "<div class='mb-3'>";
                            echo "<label for='items_update" . $row['order_id'] . "' class='form-label'>Items JSON Array</label>";
                            echo "<textarea class='form-control' id='items_update" . $row['order_id'] . "' name='items' required>" . htmlspecialchars($row['items']) . "</textarea>";
                            echo "</div>";
                            echo "</div>";
                            echo "<div class='modal-footer'>";
                            echo "<button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>";
                            echo "<button type='submit' name='action' value='update' class='btn btn-primary'>Save changes</button>";
                            echo "</div>";
                            echo "</form>";
                            echo "</div>";
                            echo "</div>";
                            echo "</div>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center'>No orders found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JavaScript Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"
        integrity="sha384-QCk5axFpF+PR0BdcyKEhX1oQgdj/DzL9LxWCxoBjQ68Kr4ABbO2A3kD1qgj9n3CI"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
        integrity="sha384-hxssg3zp5Gq1aXKAT5bPfNw/JPIXL3kqy0m9tC8x7ZIUnqJ+qkp8zYlDkKS+gTgW"
        crossorigin="anonymous"></script>
</body>

</html>

<?php
// Close database connection
$conn->close();
?>