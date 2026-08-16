<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yard Management System</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #004d40;
            background-image: url("inter.jpg");
            background-size: cover;
            background-repeat: no-repeat; 
            background-position: center; 
            margin: 0;
            padding: 0;
        }
        .navigation-container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
            text-align: center;
        }
        .navigation-container h1 {
            margin-bottom: 20px;
            color: #004d40;
            font-size: 36px;
        }
        .navigation-container h2 {
            margin-bottom: 30px;
            color: #004d40;
            font-size: 24px;
        }
        .navigation-container button {
            width: 100%;
            padding: 15px;
            margin: 15px 0;
            background-color: #00796b;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 18px;
            transition: background-color 0.3s ease;
        }
        .navigation-container button:hover {
            background-color: #004d40;
        }
        .top-right-buttons {
            position: absolute;
            top: 20px;
            right: 20px;
        }
        .top-right-buttons button {
            margin-left: 10px;
            background-color: #009688; /* Brighter color */
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px 20px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        .top-right-buttons button:hover {
            background-color: #00796b; /* Darker hover color */
        }
        .footer {
            position: fixed;
            bottom: 20px;
            left: 0;
            width: 100%;
            text-align: center;
            color: white;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="top-right-buttons">
        <button onclick="navigateToPage('page1.php')"><b>About VSP</b></button>
        <button onclick="navigateToPage('page2.php')"><b>About YMS</b></button>
    </div>
    <div class="navigation-container">
        <h1><b>Welcome to the Yard Management System</b></h1>
        <h2>(Select a Page)</h2>
        <button onclick="navigateToPage('page3.php')"><b>Admin Login</b></button>
        <button onclick="navigateToPage('customerlog.php')"><b>Customer Login</b></button>
    </div>
    <div class="footer">
        <p>Created by RINL</p>
    </div>
    <script>
        function navigateToPage(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
