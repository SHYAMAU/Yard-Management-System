<?php
    session_start();
    include("db.php");

    if($_SERVER['REQUEST_METHOD']=="POST"){
        $email=$_POST['mail'];
        $password=$_POST['pass'];


        if(!empty($email) && !empty($password) &&!is_numeric($email)){
            $query="select *from register where email='$email' limit 1";
            $result=mysqli_query($con,$query);

            if($result){
                if($result && mysqli_num_rows($result)>0){
                    $user_data=mysqli_fetch_assoc($result);

                    if($user_data['password']==$password){
                        header("location:project.php");
                        die;
                    }
                }
            }
            echo "<script type='text/javascript'> alert('Incorrect Username or Password')</script>";
        }
        else{
            echo "<script type='text/javascript'> alert('Incorrect Username or Password')</script>";
        }
    }
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.5;
            min-height: 100vh;
            background-image: url("");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .main {
            background-color: rgba(255, 255, 255, 0.9);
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

        a {
            color: #4CAF50;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="main">
        <h1>Admin Login</h1>
        <h3>Enter your login credentials</h3>
        <form method="POST">
            <label for="first">Email:</label>
            <input type="text" id="first" name="mail" placeholder="Enter your Mail id" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="pass" placeholder="Enter your Password" required>

            <button type="submit">Submit</button>
        </form>
        <p><strong>Not registered?</strong> <a href="signup.php">Sign up</a></p>
    </div>
</body>

</html>
