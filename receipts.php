<?php
session_start();
include("db.php");

// Function to escape special characters to prevent SQL injection
function escape($str) {
    global $conn;
    return mysqli_real_escape_string($conn, $str);
}

// Handle update receipt form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $receiptid = escape($_POST['receiptid']);
    $truckid = escape($_POST['truckid']);
    $productid = escape($_POST['productid']);
    $receiveddate = escape($_POST['receiveddate']);
    $receivedquantity = escape($_POST['receivedquantity']);
    $remarks = escape($_POST['remarks']);

    // Update receipt in database
    $query = "UPDATE receipts SET truckid = '$truckid', productid = '$productid', receiveddate = '$receiveddate', receivedquantity = '$receivedquantity', remarks = '$remarks' WHERE receiptid = '$receiptid'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "Receipt updated successfully.";
        // Redirect or display success message as needed
    } else {
        echo "Error updating receipt: " . mysqli_error($conn);
        // Handle update error
    }
}

// Check if there is a session message after deletion
if(isset($_SESSION['delete_message'])) {
    echo "<p>" . $_SESSION['delete_message'] . "</p>";
    unset($_SESSION['delete_message']); // Clear the message once displayed
}

// Check if receipt ID is provided for editing
if(isset($_GET['receiptid'])) {
    $receiptid = $_GET['receiptid'];
    
    // Fetch receipt details from database
    $query = "SELECT * FROM receipts WHERE receiptid = '$receiptid'";
    $result = mysqli_query($conn, $query);
    $receipt = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipts Management</title>
    <style>
        table {
            border-collapse: collapse; /* Ensure cells are separated with borders */
            width: 100%; /* Full width of the container */
        }
        th, td {
            border: 1px solid black; /* Border style for cells */
            padding: 8px; /* Padding inside cells for better readability */
            text-align: left; /* Align text to the left within cells */
        }
        tr:nth-child(even) {
            background-color: #f2f2f2; /* Alternate row background color */
        }
        th {
            background-color: #4CAF50; /* Header background color */
            color: white; /* Header text color */
        }
        .create-button {
            display: inline-block;
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            margin-top: 10px;
        }
        .create-button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="main">
        <h1>Receipt Details</h1>
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <label>Road Receipt ID</label>
            <input type="text" name="receiptid" value="<?php echo isset($receipt['receiptid']) ? $receipt['receiptid'] : ''; ?>" readonly>
            <label>Truck ID</label>
            <input type="text" name="truckid" value="<?php echo isset($receipt['truckid']) ? $receipt['truckid'] : ''; ?>" required>
            <label>Product ID</label>
            <input type="text" name="productid" value="<?php echo isset($receipt['productid']) ? $receipt['productid'] : ''; ?>" required>
            <label>Received Date</label>
            <input type="date" name="receiveddate" value="<?php echo isset($receipt['receiveddate']) ? $receipt['receiveddate'] : ''; ?>" required>
            <label>Received Quantity</label>
            <input type="number" min="100" max="1000" name="receivedquantity" value="<?php echo isset($receipt['receivedquantity']) ? $receipt['receivedquantity'] : ''; ?>" required>
            <label>Remarks</label>
            <input type="text" name="remarks" value="<?php echo isset($receipt['remarks']) ? $receipt['remarks'] : ''; ?>" required>
            <input type="submit" value="Update">
        </form>
        
        <table>
            <thead>
                <tr>
                    <th>Receipt ID</th>
                    <th>Truck ID</th>
                    <th>Product ID</th>
                    <th>Received Date</th>
                    <th>Received Quantity</th>
                    <th>Remarks</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    // Fetch and display receipts with edit/delete links
                    $query = "SELECT * FROM receipts";
                    $result = mysqli_query($conn, $query);

                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['receiptid'] . "</td>";
                            echo "<td>" . $row['truckid'] . "</td>";
                            echo "<td>" . $row['productid'] . "</td>";
                            echo "<td>" . $row['receiveddate'] . "</td>";
                            echo "<td>" . $row['receivedquantity'] . "</td>";
                            echo "<td>" . $row['remarks'] . "</td>";
                            echo "<td><a href='receipts.php?receiptid=" . urlencode($row['receiptid']) . "'>Edit</a> | <a href='delete_receipt.php?receiptid=" . urlencode($row['receiptid']) . "'>Delete</a></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7'>No receipts found</td></tr>";
                    }
                ?>
            </tbody>
        </table>

        <!-- Create button to redirect to roadreceipts.php -->
        <a class="create-button" href="roadreceipts.php">Create</a>
    </div>
</body>
</html>

<?php
// Close database connection
mysqli_close($conn);
?>
