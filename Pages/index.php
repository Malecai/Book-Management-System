<?php
    require_once __DIR__ . '/../Config/db.php';
    require_once __DIR__ . '/../Helpers/authentication.php';
    check_login();

    $current_user = get_current_user_data();
    echo "Welcome, " . ($current_user['username']) . " (" . $current_user['role'] . ")";
    if($current_user['role'] == 'admin') echo ' | <a href="users.php">Manage Users</a>';
    echo ' | <a href="../Helpers/auth_process.php?action=logout" 
    onclick="return confirm(\'Are you sure you want to logout?\')">Logout</a>';

    $stmt = $connection->query("SELECT * FROM books");
    $books = $stmt->fetch_ALL(MYSQLI_ASSOC);
?>

<h2>Book Management Systems</h2>
<a href="../Pages/add.php">Add New Book</a>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Genre</th>
        <th>Year</th>
        <th>Publisher</th>
        <th>ISBM</th>
        <th>Price</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($books as $book): ?>
    <tr>
        <td><?php echo $book['id']; ?></td>
        <td><?php echo $book['title']; ?></td>
        <td><?php echo $book['author']; ?></td>
        <td><?php echo $book['genre']; ?></td>
        <td><?php echo $book['publication_year']; ?></td>
        <td><?php echo $book['publisher']; ?></td>
        <td><?php echo $book['isbn']; ?></td> 
        <td><?php echo $book['price']; ?></td>
        <td>
            <a href="../Function/edit.php?id=<?php echo (int)$book['id']; ?>">Edit</a>

            <?php 
                if ($current_user['role'] === 'admin'): 
            ?>
                | <a href="../Function/delete.php?id=<?php echo (int)$book['id']; ?>" 
                    onclick="return confirm('Are you sure you want to delete this book?')">Delete</a>
            <?php endif; ?>
        </td>
            </tr>
            <?php endforeach; ?>
            
            <?php if (empty($books)): ?>
                <tr><td colspan="9" align="center">No books found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>