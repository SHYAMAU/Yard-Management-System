<?php
    session_start();
    include("db.php");

    if($_SERVER['REQUEST_METHOD']=="POST"){
        $email=$_POST['email'];
        $password=$_POST['pass'];


        if(!empty($email) && !empty($password) &&!is_numeric($email)){
            $query="select *from form where email='$email' limit 1";
            $result=mysqli_query($connection,$query);

            if($result){
                if($result && mysqli_num_rows($result)>0){
                    $user_data=mysqli_fetch_assoc($result);

                    if($user_data['pass']==$password){
                        header("location:order.php");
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
    <title>Customer login</title>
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
        <h1>Customer login</h1>
        <h3>Enter your login credentials</h3>
        <form method="POST">
            <label for="first">
                  Email:
              </label>
            <input type="text"
                   id="first"
                   name="email"
                   placeholder="Enter your email" required>
 
            <label for="password">
                  Password:
              </label>
            <input type="password"
                   id="password"
                   name="pass"
                   placeholder="Enter your Password" required>
 
            <div class="wrap">
                <button type="submit"
                        onclick="solve()">
                    Submit
                </button>
            </div>
        </form>
        <p>Not registered? 
              <a href="custsignup.php"
              style="text-decoration: none;">
                Sign up
            </a>
        </p>
    </div>
</body>
 
</html>