<?php
require_once __DIR__ . '/../Config/auth_helper.php';
check_login();
require_once __DIR__ . '/../Config/db.php';

$id = $_GET['id'];
$stmt = $connection->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title     = $_POST['title'];
    $author    = $_POST['author'];
    $genre     = $_POST['genre'];
    $pub_year  = $_POST['pub_year'];
    $publisher = $_POST['publisher'];
    $isbn      = $_POST['isbn'];
    $price     = $_POST['price'];

    $sql = "UPDATE books SET title=?, author=?, genre=?, publication_year=?, publisher=?, isbn=?, price=? WHERE id=?";
    $updateStmt = $connection->prepare($sql);
    
    $updateStmt->bind_param("sssissdi", $title, $author, $genre, $pub_year, $publisher, $isbn, $price, $id);
    
    if ($updateStmt->execute()) {
        header("Location: ../Pages/index.php");
        exit();
    } else {
        echo "Error updating record: " . $connection->error;
    }
}
?>

<h2>Edit Book</h2>
<form method="POST">
    <label>Title:</label>
    <input type="text" name="title" value="<?php echo $book['title']; ?>" required><br>
    
    <label>Author:</label>
    <input type="text" name="author" value="<?php echo $book['author']; ?>" required><br>
    
    <label>Genre:</label>
    <input type="text" name="genre" value="<?php echo $book['genre']; ?>"><br>
    
    <label>Year:</label>
    <input type="number" name="pub_year" value="<?php echo $book['publication_year']; ?>"><br>
    
    <label>Publisher:</label>
    <input type="text" name="publisher" value="<?php echo $book['publisher']; ?>" required><br> <label>ISBN:</label>
    <input type="text" name="isbn" value="<?php echo $book['isbn']; ?>"><br>
    
    <label>Price:</label>
    <input type="number" step="0.01" name="price" value="<?php echo $book['price']; ?>"><br>
    
    <button type="submit">Update Book</button>
    <a href="../Pages/index.php">Cancel</a>
</form>