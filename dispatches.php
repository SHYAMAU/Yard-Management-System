<?php
session_start();
include("db.php"); // Include your database connection logic

// Check if there's a message to display (success or error)
$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Handle delete request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'delete') {
    // Check if delete_id is set and is a number
    if (isset($_POST['delete_id']) && is_numeric($_POST['delete_id'])) {
        $delete_id = $_POST['delete_id'];

        // Prepare a delete statement
        $delete_query = "DELETE FROM dispatches WHERE id = ?";

        if ($stmt = mysqli_prepare($connect, $delete_query)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "i", $delete_id);

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Record deleted successfully, set success message
                $_SESSION['message'] = "Dispatch record deleted successfully.";
            } else {
                // If execution fails, set error message
                $_SESSION['error'] = "Error deleting record: " . mysqli_error($connect);
            }

            // Close statement
            mysqli_stmt_close($stmt);
        } else {
            // If preparation fails, set error message
            $_SESSION['error'] = "Error preparing delete statement.";
        }

        // Redirect back to this page after processing delete
        header("Location: dispatches.php");
        exit();
    } else {
        // If delete_id is missing or not a number, set error message
        $_SESSION['error'] = "Invalid delete request.";
        header("Location: dispatches.php");
        exit();
    }
}

// Fetch all dispatches after deletion if any
$select_query = "SELECT * FROM dispatches";
$result = mysqli_query($connect, $select_query);

// Check if query was successful
if (!$result) {
    die("Database query failed.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dispatches List</title>
    <style>
        body {
            font-family: sans-serif;
            line-height: 1.5;
            background-color: #f0f0f0;
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            background-color: #fff;
            text-align: left;
        }

        th {
            background-color: #333;
            color: white;
        }

        .message {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
            border: 1px solid transparent;
            border-radius: .25rem;
        }

        .error {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            border: 1px solid transparent;
            border-radius: .25rem;
        }

        .create-button {
            margin-top: 20px;
        }

        .create-button button {
            padding: 10px;
            background-color: #007bff;
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 4px;
        }

        .create-button button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h1>Dispatches List</h1>

    <?php
    // Display success or error messages
    if (!empty($message)) {
        echo '<div class="message">' . $message . '</div>';
    }
    if (!empty($error)) {
        echo '<div class="error">' . $error . '</div>';
    }
    ?>

    <table>
        <tr>
            <th>Sale Order</th>
            <th>Dispatched Quantity</th>
            <th>Dispatch Date</th>
            <th>Truck ID</th>
            <th>Remarks</th>
            <th>Actions</th>
        </tr>
        <?php
        // Display fetched data
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['saleorder']) . "</td>";
            echo "<td>" . htmlspecialchars($row['dispatchedquantity']) . "</td>";
            echo "<td>" . htmlspecialchars($row['dispatchdate']) . "</td>";
            echo "<td>" . htmlspecialchars($row['truckid']) . "</td>";
            echo "<td>" . htmlspecialchars($row['remarks']) . "</td>";
            echo "<td>
                      <a href='edit.php?id=" . $row['id'] . "'>Edit</a> | 
                      <form method='POST' action='dispatches.php' style='display:inline;'>
                          <input type='hidden' name='delete_id' value='" . $row['id'] . "'>
                          <button type='submit' name='action' value='delete' onclick='return confirm(\"Are you sure you want to delete this record?\")'>Delete</button>
                      </form>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>

    <!-- Create button -->
    <div class="create-button">
        <form method="GET" action="roaddispatches.php">
            <button type="submit">Create</button>
        </form>
    </div>

</body>
</html>
