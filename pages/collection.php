<?php
include '../components/header.php';
include '../db.php';
session_start();


// Fetch all books from the database
$sql = "SELECT * FROM books"; // Assuming your table is named 'books'
$result = $conn->query($sql);
?>

<style>
body {
    font-family: Arial, Helvetica, sans-serif;
    background: #121212;
    color: #fff;
    margin: 0;
    padding: 0;
}

.collection-container {
    max-width: 1200px;
    margin: 50px auto;
    padding: 0 20px;
}

h2 {
    text-align: center;
    color: #d81b60;
    margin-bottom: 30px;
}

.books-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.book-card {
    background: #1e1e1e;
    padding: 15px;
    border-radius: 8px;
    text-align: center;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
    transition: transform 0.2s;
}

.book-card:hover {
    transform: scale(1.05);
}

.book-card img {
    max-width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 6px;
}

.book-card h3 {
    margin: 10px 0 5px 0;
    font-size: 18px;
    color: #fff;
}

.book-card p {
    margin: 5px 0;
    font-size: 14px;
    color: #bdbdbd;
}

.book-card .price {
    font-weight: bold;
    color: #d81b60;
    margin-top: 10px;
}

</style>

<div class="collection-container">
    <h2>Book Collection</h2>
    <div class="books-grid">
        <?php
        if ($result->num_rows > 0) {
            while ($book = $result->fetch_assoc()) {
                echo '<div class="book-card">';
                if (!empty($book['image'])) {
                    echo '<img src="'.$book['image'].'" alt="'.$book['title'].'">';
                } else {
                    echo '<img src="../../images/default-book.png" alt="No Image">';
                }
                echo '<h3>'.$book['title'].'</h3>';
                echo '<p>Author: '.$book['author'].'</p>';
                echo '<p class="price">₹'.$book['price'].'</p>';
                echo '</div>';
            }
        } else {
            echo '<p style="grid-column:1/-1; text-align:center; color:#bdbdbd;">No books found!</p>';
        }
        ?>
    </div>
</div>

<?php include '../components/footer.php'; ?>
