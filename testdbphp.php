<!DOCTYPE html>
<html>
<head>
    <title>Ayuub Warsame - PHP Test Page</title>
</head>
<body>
    <h1>Northland Analytics PHP/MySQL Test Page</h1>
    <p>Database Records Found</p>

    <?php
    // Include the credentials file for database access
    include 'credentials.php';

    // Create the connection using variables from credentials.php
    $conn = new mysqli($servername, $dbuser, $dbpass, $dbname);

    // Check for connection success
    if ($conn->connect_error) {
        die("MySQL Connection Failed: " . $conn->connect_error);
    }

    // SQL query to find the specific "Weedman" records
    $sql = "SELECT first_name, last_name, hire_date FROM employees WHERE last_name = 'Weedman'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Loop through and display the 3 columns (Submission 2 requirement)
        while($row = $result->fetch_assoc()) {
            echo "Employee: " . $row["first_name"]. " " . $row["last_name"]. " - Hire Date: " . $row["hire_date"] . "<br>";
        }
    } else {
        echo "No Records Found for 'Weedman'";
    }

    // Close the database connection
    $conn->close();
    ?>

    <hr>
    <p>For more information on connecting PHP to MySQL 
       <a href="https://www.php.net/manual/en/book.mysqli.php" target="_blank">click here</a>
    </p>

</body>
</html>
