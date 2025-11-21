<?php
$conn = new mysqli('localhost', 'root', '', 'db_lcs');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search_query = $_POST['search_query'];

    $sql = "SELECT * FROM library WHERE title LIKE '%$search_query%' OR author LIKE '%$search_query%'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $error[] = "<br><h2>Search Results:</h2><br>";
        $error[] = "<ul>";
        while ($row = $result->fetch_assoc()) {
            $error[] = "<br><li>Title: " . $row["title"] . "<br>" . "Author: " . $row["author"] . "</li>";
        }
        $error[] = "</ul>";
    } else {
      $error[] = "<br><h2>Search Results:</h2><br>";
      $error[] = "<ul>";
        $error[] = "<br>No book found in the library";
    }
}
?>
