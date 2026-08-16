<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $customerno = $_POST['customerno'];
    $customername = $_POST['customername'];
    $customeraddress = $_POST['customeraddress'];
    $city = $_POST['city'];
    $pin = $_POST['pin'];
    $phoneno = $_POST['phoneno'];
    $emailid = $_POST['emailid'];
    $productgrade = $_POST['productgrade'];

    // Validate form data
    if (!empty($customerno) && !empty($emailid) && !empty($productgrade) && is_numeric($pin) && is_numeric($phoneno)) {

        // Sanitize data to prevent SQL Injection
        $customerno = mysqli_real_escape_string($connections, $customerno);
        $customername = mysqli_real_escape_string($connections, $customername);
        $customeraddress = mysqli_real_escape_string($connections, $customeraddress);
        $city = mysqli_real_escape_string($connections, $city);
        $pin = mysqli_real_escape_string($connections, $pin);
        $phoneno = mysqli_real_escape_string($connections, $phoneno);
        $emailid = mysqli_real_escape_string($connections, $emailid);
        $productgrade = mysqli_real_escape_string($connections, $productgrade);

        // Insert data into database
        $query = "INSERT INTO master (customerno, customername, customeraddress, city, pin, phoneno, emailid, productgrade) 
                  VALUES ('$customerno', '$customername', '$customeraddress', '$city', '$pin', '$phoneno', '$emailid', '$productgrade')";
        if (mysqli_query($connections, $query)) {
            echo "<script>alert('Successfully Registered');</script>";
            // Redirect to order.php
            echo "<script>window.location = 'order.php';</script>";
            exit;
        } else {
            echo "<script>alert('Error: " . mysqli_error($connections) . "');</script>";
        }
    } else {
        echo "<script>alert('Please Enter Valid Information');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Registration</title>
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: sans-serif;
            line-height: 1.5;
            min-height: 100vh;
            flex-direction: column;
            background: white;
            margin: 0;
        }
        
        .main {
            background-color: whitesmoke;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            padding: 10px 20px;
            transition: transform 0.2s;
            width: 500px;
            text-align: center;
        }
        
        h1 {
            color: green;
            text-decoration: underline;
        }
        
        label {
            display: block;
            width: 100%;
            margin-top: 10px;
            margin-bottom: 5px;
            text-align: left;
            color: #555;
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
            background-color: black;
            width: 100%;
            font-size: 16px;
        }
        
        .wrap {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .log {
            margin-top: 0px;
            background-color: black;
            color: #ddd;
            width: 100px;
            text-decoration: none;
        }
        
        .login {
            text-decoration: none;
            color: aliceblue;
        }
    </style>
</head>
<body>
    <h1>Welcome User</h1>
    <div class="main">
        <h2>Customer Master</h2>
        <form method="POST">
            <label>Customer No:</label>
            <input type="text" name="customerno" required>
            <label>Customer Name:</label>
            <input type="text" name="customername" required>
            <label>Customer Address:</label>
            <input type="text" name="customeraddress" required>
            <label>City:</label>
            <input type="text" name="city" required>
            <label>Pin:</label>
            <input type="number" name="pin" required>
            <label>Phone No:</label>
            <input type="number" name="phoneno" required>
            <label>Email ID:</label>
            <input type="email" name="emailid" required>
            <label>Product Grade:</label>
            <input type="text" name="productgrade" required>
            <div class="wrap">
                <button type="submit">Order</button>
            </div>
            <button type="reset" class="log"><a class="login" href="customerlog.php">Log out</a></button>
        </form>
    </div>
</body>
</html>
