<?php
include("db.php"); // Include your database connection logic

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['update_id'])) {
    $update_id = $_POST['update_id'];
    $saleorder = $_POST['saleorder'];
    $dispatchedquantity = $_POST['dispatchedquantity'];
    $dispatchdate = $_POST['dispatchdate'];
    $truckid = $_POST['truckid'];
    $remarks = $_POST['remarks'];

    // Update operation
    $query = "UPDATE dispatches SET 
              saleorder='$saleorder', 
              dispatchedquantity='$dispatchedquantity', 
              dispatchdate='$dispatchdate', 
              truckid='$truckid', 
              remarks='$remarks' 
              WHERE id='$update_id'";

    if (mysqli_query($connect, $query)) {
        echo "<script>alert('Successfully Updated');</script>";
        echo "<script>window.location.href = 'dispatches.php';</script>";
    } else {
        echo "<script>alert('Error updating record: " . mysqli_error($connect) . "');</script>";
    }
} else {
    echo "Invalid request.";
}
?>