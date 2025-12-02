<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <h1>Full Stack Development</h1>
    
    <form method="post" action="search.php" class="search-form">
        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" required>
        <button type="submit">Search</button>
    </form>

    <p>Cristian Segura</p>
    <p><?php echo date('F j, Y'); ?></p>

    <script src="scripts/main.js"></script>
</body>
</html>
