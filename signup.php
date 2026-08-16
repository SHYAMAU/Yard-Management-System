<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $email = $_POST['mail']; // Corrected from 'email' to 'mail'
    $username = $_POST['uname'];
    $password = $_POST['pass'];
    $confirmpassword = $_POST['confirmpass']; // Corrected from 'confirmpass' to 'confirmpass'
    $contact = $_POST['cnumber'];

    // Validate and insert into database
    if (!empty($email) && !empty($password) && !is_numeric($email)) {
        // Assuming 'form' is your table name in the database
        $query = "INSERT INTO register (fname, lname, uname, email, password , confirmpass, cnum) 
                  VALUES ('$firstname', '$lastname', '$username', '$email', '$password', '$confirmpassword', '$contact')";
        mysqli_query($con, $query);

        echo "<script type='text/javascript'> alert('Successfully Registered')</script>";
    } else {
        echo "<script type='text/javascript'> alert('Please Enter Valid Information')</script>";
    }
}
?>


<!DOCTYPE html>
<html>

<head>
    <title>Admin Signup</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f3f3f3;
            margin: 0;
            background-image: url("");
        }

        .main {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            padding: 30px;
            width: 500px;
            text-align: center;
        }

        h1 {
            color: #4CAF50;
            margin-bottom: 20px;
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
            background-color: #4CAF50;
            width: 100%;
            font-size: 16px;
        }

        .wrap {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        a {
            color: #4CAF50;
            text-decoration: underline;
        }

        a:hover {
            color: #2E8B57;
        }
    </style>
</head>

<body>
    <div class="main">
        <h1>Admin Signup</h1>
        <h3>Create your account</h3>
        <form method="POST">
            <label for="fname">First Name:</label>
            <input type="text" id="fname" name="fname" placeholder="Enter your First Name" required>

            <label for="lname">Last Name:</label>
            <input type="text" id="lname" name="lname" placeholder="Enter your Last Name" required>

            <label for="uname">Username:</label>
            <input type="text" id="uname" name="uname" placeholder="Enter your Username" required>

            <label for="pass">Password:</label>
            <input type="password" id="pass" name="pass" placeholder="Enter your Password" required>

            <label for="confirmpass">Confirm password:</label>
            <input type="password" id="confirmpass" name="confirmpass" placeholder="Re-enter your password" required>

            <label for="mail">Email:</label>
            <input type="email" id="mail" name="mail" placeholder="Enter your Email" required>

            <label for="cnumber">Contact Number:</label>
            <input type="tel" id="cnumber" name="cnumber" placeholder="Enter your contact number" required>

            <div class="wrap">
                <button type="submit">Submit</button>
            </div>
        </form>
        <p>By clicking on the signup button, you agree to our <a href="#" style="text-decoration: none;">Terms and conditions and privacy policy</a></p>
        <p>Already have an account? <a href="page3.php">Login Here</a></p>
    </div>
</body>

</html>
