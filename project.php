<?php
    include('db.php');
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin page</title>
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: sans-serif;
            line-height: 1.5;
            min-height: 100vh;
            flex-direction: column;
            background-image: url(steel.jpg);
            margin: 0;
        }

        .main {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            padding: 10px 20px;
            transition: transform 0.2s;
            width: 500px;
            text-align: center;
        }

        h1 {
            color: black;
        }

        h3 {
            color: grey;
        }

        label {
            display: block;
            width: 100%;
            margin-top: 10px;
            margin-bottom: 5px;
            text-align: left;
            color: grey;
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

        .click {
            width: 100px;
        }
    </style>
</head>

<body>
    <div class="main">
        <h1>Welcome Admin</h1>
        <h3>RASHTRIYA ISPAT NIGAM LIMITED</h3>
        <form action="">
            <div class="wrap">
                <a href="roadreceipts.php">
                    <button type="button">
                        Road Receipt
                    </button>
                </a>
            </div>
            <div class="wrap">
                <a href="roaddispatches.php">
                    <button type="button">
                        Road Dispatches
                    </button>
                </a>
            </div>
            <div class="wrap">
                <a href="ordersgenerated.php"> <!-- Replace with appropriate link -->
                    <button type="button">
                        Orders Generated
                    </button>
                </a>
            </div>
            <div class="wrap">
                <a href="page3.php">
                    <button type="button" class="click">
                        Log Out
                    </button>
                </a>
            </div>
        </form>
    </div>
</body>

</html>
