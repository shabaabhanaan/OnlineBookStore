<?php
session_start();

// Redirect if user not logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../login/login.php");
    exit;
}

$user_email = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Favorites</title>
<style>
body { font-family: 'Segoe UI', sans-serif; background: #f1f2f6; padding: 20px; }
h2 { text-align: center; margin-bottom: 20px; color: #333; }
.books-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 25px; max-width: 1200px; margin: auto; }
.book-card { padding: 15px; background: #fff; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); text-align: center; }
.book-card img { width: 100%; height: 260px; object-fit: cover; border-radius: 8px; }
.book-title { font-weight: 600; margin: 10px 0 5px; }
.book-author { color: #555; font-size: 14px; }
.button { margin-top: 10px; padding: 8px 12px; border: none; border-radius: 5px; cursor: pointer; color: white; display: inline-block; text-decoration: none; }
.remove { background: #e74c3c; }
.remove:hover { background: #c0392b; }
.no-favs { text-align: center; padding: 20px; color: #555; font-size: 16px; }
a.back { display: block; width: 180px; margin: 20px auto; text-align: center; padding: 10px; background: #764ba2; color: white; text-decoration: none; border-radius: 6px; }
a.back:hover { background: #667eea; }
</style>
</head>
<body>

<h2>My Favorites ❤️</h2>

<div class="books-grid" id="favoritesGrid"></div>
<div class="no-favs" id="noFavs" style="display:none;">You have no favorite books yet.</div>

<a href="booklist.php" class="back">← Back to Books</a>

<script>
// Fetch favorites from localStorage
function loadFavorites() {
    const favsGrid = document.getElementById('favoritesGrid');
    const noFavs = document.getElementById('noFavs');

    let favorites = JSON.parse(localStorage.getItem("favorites") || "[]");
    favsGrid.innerHTML = "";

    if(favorites.length === 0){
        noFavs.style.display = "block";
        return;
    } else {
        noFavs.style.display = "none";
    }

    favorites.forEach((book, index) => {
        const card = document.createElement('div');
        card.className = 'book-card';
        card.innerHTML = `
            <img src="${book.img}" alt="${book.title}">
            <div class="book-title">${book.title}</div>
            <div class="book-author">${book.author}</div>
            <button class="button remove" onclick="removeFavorite(${index})">Remove</button>
        `;
        favsGrid.appendChild(card);
    });
}

// Remove a book from favorites
function removeFavorite(index) {
    let favorites = JSON.parse(localStorage.getItem("favorites") || "[]");
    favorites.splice(index, 1);
    localStorage.setItem("favorites", JSON.stringify(favorites));
    loadFavorites();
}

// Load favorites on page load
window.onload = loadFavorites;
</script>

</body>
</html>
