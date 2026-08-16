<?php
session_start();
include("db.php");

if(isset($_GET['receiptid'])) {
    $receiptid = $_GET['receiptid'];

    // Perform deletion from database based on $receiptid
    $query = "DELETE FROM receipts WHERE receiptid = '$receiptid'";
    $result = mysqli_query($conn, $query);

    if($result) {
        $_SESSION['delete_message'] = "Receipt deleted successfully.";
        // Redirect back to receipts.php after deletion
        header("Location: receipts.php");
        exit();
    } else {
        $_SESSION['delete_message'] = "Error deleting receipt: " . mysqli_error($conn);
        // Handle error if deletion fails
        header("Location: receipts.php");
        exit();
    }
} else {
    $_SESSION['delete_message'] = "Error: Receipt ID not provided.";
    // Handle error if receiptid is not provided
    header("Location: receipts.php");
    exit();
}

// Close database connection
mysqli_close($conn);
?>
