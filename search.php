<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "mysql";
$database = "student_directory";

// Create connection using mysqli object
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$results = array();
$search_results = "";

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['last_name'])) {
    // Get the last name from form submission
    $last_name = $_POST['last_name'];
    
    // Prepare the statement for the stored procedure
    $stmt = $conn->prepare("CALL search_students(?)");
    
    // Check if prepare was successful
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }
    
    // Bind the parameter securely
    $stmt->bind_param("s", $last_name);
    
    // Execute the statement
    if ($stmt->execute()) {
        // Get the result
        $result = $stmt->get_result();
        
        // Fetch all results into array
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
        
        // Check if any records were returned
        if (empty($results)) {
            $search_results = "No students found";
        } else {
            $search_results = "Found " . count($results) . " student(s).";
        }
    } else {
        $search_results = "Error executing search: " . $stmt->error;
    }
    
    // Close the statement
    $stmt->close();
}

// Close the connection when done
// $conn->close(); // Uncomment when script is complete
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <h1>Search Results</h1>
    
    <p><a href="index.php">Return to Home Page</a></p>
    
    <?php if ($search_results): ?>
        <p><?php echo htmlspecialchars($search_results); ?></p>
        
        <?php if (!empty($results)): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $index = 0;
                    while ($index < count($results)): 
                        $row = $results[$index];
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['first_name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['last_name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['email'] ?? ''); ?></td>
                        </tr>
                    <?php 
                        $index++;
                    endwhile; 
                    ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>
    
    <script src="scripts/main.js"></script>
</body>
</html>
