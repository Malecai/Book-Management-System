<?php
    require_once __DIR__ . '/../Helpers/authentication.php';
    check_login();
    require_once __DIR__ . '/../Config/db.php';

    if($_SERVER['REQUEST_METHOD'] == 'POST') {
        $title = trim($_POST['title']);
        $author = trim($_POST['author']);
        $genre = trim($_POST['genre']);
        $year = trim($_POST['publication_year']);
        $publisher = trim($_POST['publisher']);
        $isbn = trim($_POST['isbn']);
        $price = trim($_POST['price']);

        if (empty($title) || empty($author) || empty($publisher) || !is_numeric($price)) {
            echo "Error: Please fill all required fields correctly.";
        } else {
            $sql = "INSERT INTO books (title, author, genre, publication_year, publisher, isbn, price) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $connection->prepare($sql);
            
            $stmt->bind_param("sssissd", $title, $author, $genre, $year, $publisher, $isbn, $price);

            if($stmt->execute()) {
                header("Location: ../Pages/index.php");
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }
        }
    }
?>
<h1>ADD A NEW BOOK</h1></br>
<form method="POST">
    <input type="text" name="title" placeholder="Title" required>
    <input type="text" name="author" placeholder="Author" required>
    <input type="text" name="genre" placeholder="Genre">
    <input type="number" name="publication_year" placeholder="Year">
    <input type="text" name="publisher" placeholder="Publisher" required>
    <input type="text" name="isbn" placeholder="ISBN">
    <input type="number" step="0.01" name="price" placeholder="Price">
    <button type="submit">Save Book</button>
</form>