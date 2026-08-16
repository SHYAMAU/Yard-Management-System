<?php
include("db.php"); // Include your database connection logic

// Initialize variables to hold existing data
$update_id = $saleorder = $dispatchedquantity = $dispatchdate = $truckid = $remarks = '';

// Check if ID parameter is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Fetch record from database based on ID
    $select_query = "SELECT * FROM dispatches WHERE id='$id'";
    $result = mysqli_query($connect, $select_query);
    $row = mysqli_fetch_assoc($result);
    
    // Check if record exists
    if ($row) {
        // Populate variables with existing data
        $update_id = $row['id'];
        $saleorder = $row['saleorder'];
        $dispatchedquantity = $row['dispatchedquantity'];
        $dispatchdate = $row['dispatchdate'];
        $truckid = $row['truckid'];
        $remarks = $row['remarks'];
    } else {
        echo "Record not found.";
    }
} else {
    echo "ID parameter not provided.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Dispatch</title>
    <style>
        /* Your CSS styles */
    </style>
</head>
<body>
    <h1>Edit Dispatch</h1>
    <form method="POST" action="update.php">
        <!-- Hidden input for update operation -->
        <input type="hidden" name="update_id" value="<?php echo $update_id; ?>">
        
        <label for="saleorder">Sale Order</label>
        <input type="text" id="saleorder" name="saleorder" value="<?php echo $saleorder; ?>" required>
        
        <label for="dispatchedquantity">Dispatched Quantity</label>
        <input type="text" id="dispatchedquantity" name="dispatchedquantity" value="<?php echo $dispatchedquantity; ?>" required>
        
        <label for="dispatchdate">Dispatched Date</label>
        <input type="date" id="dispatchdate" name="dispatchdate" value="<?php echo $dispatchdate; ?>" required>
        
        <label for="truckid">Truck ID</label>
        <input type="text" id="truckid" name="truckid" value="<?php echo $truckid; ?>" required>
        
        <label for="remarks">Remarks</label>
        <input type="text" id="remarks" name="remarks" value="<?php echo $remarks; ?>" required>
        
        <!-- Submit button -->
        <button type="submit">Update</button>
    </form>
</body>
</html>
