<?php
    session_start();
    include("db.php"); // Ensure db.php includes your database connection

    if($_SERVER['REQUEST_METHOD'] == "POST")
    {
        $receiptid = $_POST['receiptid'];
        $truckid = $_POST['truckid'];
        $productid = $_POST['productid'];
        $receiveddate = $_POST['receiveddate'];
        $receivedquantity = $_POST['receivedquantity'];
        $remarks = $_POST['remarks'];

        // Check if fields are not empty
        if(!empty($receiptid) && !empty($truckid) && !empty($productid) && !empty($receiveddate) && is_numeric($receivedquantity) && !empty($remarks))
        {
            // Insert data into the database
            $query = "INSERT INTO receipts (receiptid, truckid, productid, receiveddate, receivedquantity, remarks) 
                      VALUES ('$receiptid', '$truckid', '$productid', '$receiveddate', '$receivedquantity', '$remarks')";

            if(mysqli_query($conn, $query))
            {
                // Redirect to receipts.php with receipt ID as query parameter
                header("Location: receipts.php?receiptid=" . urlencode($receiptid));
                exit();
            }
            else
            {
                echo "<script type='text/javascript'>alert('Failed to insert data');</script>";
            }
        }
        else
        {
            echo "<script type='text/javascript'>alert('Please enter valid information');</script>";
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Road Receipts</title>
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: sans-serif;
            line-height: 1.5;
            min-height: 100vh;
            flex-direction: column;
            background: grey;
            margin: 0;
        }

        .main {
            background-color: black;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            padding: 10px 20px;
            transition: transform 0.2s;
            width: 500px;
            text-align: center;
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

        input {
            display: block;
            width: 100%;
            margin-bottom: 15px;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            padding: 15px;
            border-radius: 10px;
            margin-top: 15px;
            margin-bottom: 15px;
            border: none;
            color: white;
            cursor: pointer;
            background-color: white;
            width: 100%;
            font-size: 16px;
        }
    </style>
</head>

<body>
<div class="main">
    <h1>Road Receipts</h1>
    <form method="POST">
        <label>Road Receipt ID</label>
        <input type="text" name="receiptid" required>
        <label>Truck ID</label>
        <input type="text" name="truckid" required>
        <label>Product ID</label>
        <input type="text" name="productid" required>
        <label>Received Date</label>
        <input type="date" name="receiveddate" required>
        <label>Received Quantity</label>
        <input type="number" min="100" max="1000" name="receivedquantity" required>
        <label>Remarks</label>
        <input type="text" name="remarks" required>
        <input type="submit" value="Submit">
    </form>
    <p>By clicking on the Submit button, you agree to our
        <a href="#" style="text-decoration: underline;">Terms and conditions and privacy policy</a>
    </p>
</div>
</body>
</html>
