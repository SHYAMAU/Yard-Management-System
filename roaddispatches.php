<?php
session_start();
include("db.php"); // Include your database connection logic

// Handle form submission for creating dispatch
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $saleorder = $_POST['saleorder'];
    $dispatchedquantity = $_POST['dispatchedquantity'];
    $dispatchdate = $_POST['dispatchdate'];
    $truckid = $_POST['truckid'];
    $remarks = $_POST['remarks'];

    if (!empty($saleorder) && !empty($dispatchedquantity) && !empty($dispatchdate) && !empty($truckid) && !empty($remarks)) {
        // Sanitize inputs to prevent SQL injection
        $saleorder = mysqli_real_escape_string($connect, $saleorder);
        $dispatchedquantity = mysqli_real_escape_string($connect, $dispatchedquantity);
        $dispatchdate = mysqli_real_escape_string($connect, $dispatchdate);
        $truckid = mysqli_real_escape_string($connect, $truckid);
        $remarks = mysqli_real_escape_string($connect, $remarks);

        // Insert data into database
        $query = "INSERT INTO dispatches (saleorder, dispatchedquantity, dispatchdate, truckid, remarks) 
                  VALUES ('$saleorder', '$dispatchedquantity', '$dispatchdate', '$truckid', '$remarks')";

        if (mysqli_query($connect, $query)) {
            $_SESSION['success_message'] = "Successfully Dispatched";
            // Redirect to dispatches.php after successful submission
            header("Location: dispatches.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Error: " . mysqli_error($connect);
        }
    } else {
        $_SESSION['error_message'] = "Please Enter Valid Information";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Road Dispatch</title>
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: sans-serif;
            line-height: 1.5;
            min-height: 100vh;
            flex-direction: column;
            background: gray;
            margin: 0;
        }

        .main {
            background-color: black;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            padding: 20px;
            transition: transform 0.2s;
            width: 80%;
            text-align: center;
            overflow-x: auto;
        }

        h1 {
            color: white;
        }

        label {
            display: block;
            width: 100%;
            margin-top: 10px;
            margin-bottom: 5px;
            text-align: left;
            color: white;
            font-weight: bold;
        }

        input, button {
            display: block;
            width: 100%;
            margin-bottom: 15px;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button[type=submit] {
            background-color: black;
            color: white;
            font-weight: bold;
            border: 2px solid white; /* Adding a white border around the button */
            padding: 8px 12px; /* Adjusting padding for better appearance */
            cursor: pointer; /* Add cursor pointer on hover */
            transition: background-color 0.3s, color 0.3s, border-color 0.3s; /* Adding smooth transition */
        }

        button[type=submit]:hover {
            background-color: white;
            color: black;
        }

        .wrap {
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body>
<div class="main">
    <h1>Dispatch System</h1>

    <form method="POST">
        <label for="saleorder">Sale Order</label>
        <input type="text" id="saleorder" name="saleorder" placeholder="Sale Order" required>

        <label for="dispatchedquantity">Dispatched Quantity</label>
        <input type="text" id="dispatchedquantity" name="dispatchedquantity" placeholder="Dispatched Quantity" required>

        <label for="dispatchdate">Dispatched Date</label>
        <input type="date" id="dispatchdate" name="dispatchdate" required>

        <label for="truckid">Truck ID</label>
        <input type="text" id="truckid" name="truckid" placeholder="Truck ID" required>

        <label for="remarks">Remarks</label>
        <input type="text" id="remarks" name="remarks" placeholder="Remarks" required>

        <div class="wrap">
            <button type="submit">Submit</button>
        </div>
    </form>
</div>
</body>
</html>
