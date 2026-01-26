<?php
// 1. Database connection details
$host = "localhost";
$username = "root";
$password = "";
$database = "pustak_pasal";

// 2. Create connection
$conn = new mysqli($host, $username, $password, $database);

// 3. Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 4. Query to read books
$sql = "SELECT * FROM books";
$result = $conn->query($sql);

// 5. Check if books exist
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<hr>";
        echo "<strong>Title:</strong> " . $row["book_name"] . "<br>";
        echo "<strong>Author:</strong> " . $row["author_name"] . "<br>";
        echo "<strong>Price:</strong> $" . $row["book_price"] . "<br>";
        echo "<strong>Category:</strong> " . $row["category"] . "<br>";
        echo "<strong>Stock:</strong> " . $row["stock"] . "<br>";
        echo "<strong>Details:</strong> " . $row["book_detail"] . "<br>";

        // Fix image path
        $image_path = $row["image_url"];
        echo '<strong>Image:</strong> <img src="' . $image_path . '" alt="Book Image"><br>';
    }
} else {
    echo "No books found.";
}


// 6. Close connection
$conn->close();
?>