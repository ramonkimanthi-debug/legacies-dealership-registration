<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Client Registration Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>Client Registration Details</h2>

    <?php

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "client_registration";

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $Client_Name = trim($_POST["Client_Name"] ?? $_POST["Client_name"] ?? "");
        $Phone_Number = trim($_POST["Phone_Number"] ?? "");
        $Model = trim($_POST["Model"] ?? "");
        $Make = trim($_POST["Make"] ?? "");

        try {

            if ($Client_Name === "" || $Phone_Number === "" || $Model === "" || $Make === "") {
                throw new Exception("All fields are required.");
            }

            $conn = new mysqli($servername, $username, $password, $dbname);
            $conn->set_charset("utf8mb4");

            $sql = "INSERT INTO dealership (Client_Name, Phone_Number, Model, Make) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $Client_Name, $Phone_Number, $Model, $Make);
            $stmt->execute();

            echo "<script>alert('Client registration successful!');</script>";
            echo "<h3>Registration Successful!</h3>";
            echo "<p><b>Client Name:</b> " . htmlspecialchars($Client_Name) . "</p>";
            echo "<p><b>Phone Number:</b> " . htmlspecialchars($Phone_Number) . "</p>";
            echo "<p><b>Model:</b> " . htmlspecialchars($Model) . "</p>";
            echo "<p><b>Make:</b> " . htmlspecialchars($Make) . "</p>";

            $stmt->close();
            $conn->close();

        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() == 1062) {
                echo "<script>alert('Error: Client already registered!');</script>";
                echo "<p>Client name already exists.</p>";
            } else {
                echo "<script>alert('Error: Registration failed!');</script>";
                echo "<p>Unable to register Client.</p>";
                echo "<p><b>Database Error:</b> " . htmlspecialchars($e->getMessage()) . "</p>";
            }

        } catch (Exception $e) {

            echo "<script>alert('Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES) . "');</script>";
            echo "<p>Registration unsuccessful: " . htmlspecialchars($e->getMessage()) . "</p>";
        }

    } else {

        echo "<p>No registration details submitted.</p>";
    }

    ?>

    <a href="index.html">Back to Registration Form</a>

</div>

</body>
</html>