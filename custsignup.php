<?php
    session_start();
    include("db.php");
    if($_SERVER['REQUEST_METHOD']=="POST")
    {
        $firstname=$_POST['fname'];
        $lastname=$_POST['lname'];
        $email=$_POST['email'];
        $username=$_POST['uname'];
        $password=$_POST['pass'];
        $contact=$_POST['cno'];

        if(!empty($email) && !empty($password) &&!is_numeric($email))
        {

            $query = "insert into form(fname,lname,email,pass,cno) values('$firstname','$lastname','$email','$password','$contact')";
            mysqli_query($connection,$query);

            echo "<script type='text/javascript'> alert('Successfully Registered')</script>";
        }

        else
        {
            echo "<script type='text/javascript'> alert('Please Enter Valid Information')</script>";
        }
    }
?>
<!DOCTYPE html>
<html>
 
<head>
    <title>Customer registration</title>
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
    color: #4CAF50;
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
   </style>
</head>
 
<body>
    <div class="main">
        <h1>Customer Signup</h1>
        <h3>Create your account</h3>
        <form method="POST">
            <label>First Name</label>
            <input type="text" name="fname" required>
            <label>Last Name</label>
            <input type="text" name="lname" required>
            <label>User Name</label>
            <input type="text" name="uname" required>
            <label>E-mail</label>
            <input type="email" name="email" required>
            <label>Password</label>
            <input type="password" name="pass" required>
            <label>Contact</label>
            <input type="number" name="cno" required>
            <div class="wrap">
                <button type="submit"
                        onclick="solve()">
                    Submit
                </button>
            </div>
        </form>
        
        <p style="font-weight: bold;">
            already have an account? 
            <a href="customerlog.php" style="text-decoration: none;">log in</a>
        </p>
        <p>clicking on submit button, you agree to our <a href="#" style="text-decoration: none;">Terms and conditions and privacy policy</a>

        </p>
    </div>
</body>
 
</html>