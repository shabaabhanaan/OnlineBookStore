<!DOCTYPE html> 
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Explore Library - BookVault</title>
<style>
/* ================= THEME VARIABLES ================= */
:root {
    --primary: #d81b60;
    --secondary: #ff6b81;
    --bg-dark: #121212;
    --bg-light: #1f1f1f;
    --text: #ffffff;
    --text-light: #cccccc;
    --success: #28a745;
    --error: #e74c3c;
}

/* ================= GLOBAL STYLES ================= */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: var(--bg-dark);
    color: var(--text);
    margin: 0;
}
.container {
    max-width: 1300px;
    margin: 30px auto;
    padding: 0 20px;
}
.search-box {
    text-align: center;
    margin-bottom: 30px;
}
.search-box input {
    width: 100%;
    max-width: 450px;
    padding: 12px 20px;
    border: none;
    border-radius: 35px;
    background: var(--bg-light);
    outline: none;
    color: var(--text-light);
    font-size: 16px;
}

/* ================= HEADER ================= */
header {
    background: var(--bg-light);
    padding: 15px 0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    position: sticky;
    top: 0;
    z-index: 1000;
}
.header-content {
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.logo {
    font-size: 24px;
    font-weight: bold;
    color: var(--primary);
}
.nav-links {
    display: flex;
    gap: 25px;
    align-items: center;
}
.nav-links a {
    color: var(--text);
    text-decoration: none;
    transition: 0.3s;
}
.nav-links a:hover { color: var(--primary); }
.logout-btn {
    padding: 8px 20px;
    background: var(--primary);
    color: #fff;
    border: none;
    border-radius: 20px;
    cursor: pointer;
    font-size: 14px;
    transition: 0.3s;
}
.logout-btn:hover {
    background: #e91e63;
    transform: scale(1.05);
}

/* ================= PROFILE DROPDOWN ================= */
.profile-dropdown {
    position: relative;
    cursor: pointer;
}
.profile-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 2px solid var(--primary);
    transition: 0.3s;
}
.profile-icon:hover { transform: scale(1.1); }
.dropdown-menu {
    position: absolute;
    top: 48px;
    right: 0;
    background: var(--bg-light);
    border-radius: 8px;
    width: 160px;
    padding: 10px 0;
    display: none;
    flex-direction: column;
    box-shadow: 0 4px 12px rgba(0,0,0,0.5);
}
.dropdown-menu a {
    display: block;
    padding: 10px 15px;
    color: var(--text);
    text-decoration: none;
    transition: 0.3s;
}
.dropdown-menu a:hover { background: var(--primary); color: #fff; }
.profile-dropdown:hover .dropdown-menu { display: flex; }

/* ================= CATEGORY STYLES ================= */
.category-section { margin-bottom: 30px; }
.categories {
    display: flex;
    gap: 15px;
    overflow-x: auto;
    padding-bottom: 10px;
}
.category {
    padding: 10px 20px;
    background: var(--bg-light);
    border-radius: 20px;
    white-space: nowrap;
    cursor: pointer;
    transition: 0.3s;
    font-weight: 500;
}
.category:hover, .category.active {
    background: var(--primary);
    color: #fff;
}
.section-title {
    font-size: 22px;
    font-weight: bold;
    margin: 20px 0;
}

/* ================= FEATURED BOOKS ================= */
.featured-books {
    display: flex;
    gap: 20px;
    overflow-x: auto;
    padding-bottom: 15px;
}
.featured-card {
    min-width: 280px;
    background: var(--bg-light);
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.2);
    transition: transform 0.3s, box-shadow 0.3s;
}
.featured-card:hover {
    transform: translateY(-5px) scale(1.03);
    box-shadow: 0 12px 24px rgba(0,0,0,0.25);
}
.featured-card img {
    width: 100%;
    border-radius: 10px;
    height: 350px;
    object-fit: cover;
}
.featured-card .book-title { margin-top: 10px; font-weight: 600; }
.featured-card .book-author { color: var(--text-light); font-size: 14px; }

/* ================= BOOK GRID ================= */
.books-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 25px;
    margin-top: 25px;
}

/* ================= BOOK CARD ================= */
.book-card {
    padding: 15px;
    background: var(--bg-light);
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    transition: transform 0.3s, box-shadow 0.3s;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}
.book-card:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 12px 24px rgba(0,0,0,0.25);
}
.book-card img {
    width: 100%;
    height: 260px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 10px;
}
.book-card .book-title {
    font-weight: 600;
    font-size: 1.1rem;
    color: #fff;
    margin-bottom: 5px;
}
.book-card .book-author {
    font-size: 0.9rem;
    color: var(--text-light);
    margin-bottom: 10px;
}

/* ================= CARD ACTIONS ================= */
.card-actions {
    width: 100%;
    display: flex;
    justify-content: center;
    margin-bottom: 10px;
}
.fav-btn {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    background-color: var(--secondary);
    color: #fff;
    font-weight: 600;
    font-size: 0.95rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.2s;
}
.fav-btn:hover {
    background-color: #e91e63;
    transform: scale(1.05);
}
.fav-btn:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.3);
}

/* ================= BOOK BUTTON ================= */
.book-btn {
    width: 100%;
    padding: 10px;
    background: var(--primary);
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.3s, transform 0.2s;
}
.book-btn:hover {
    background: #e91e63;
    transform: scale(1.05);
}

/* ================= NO RESULTS ================= */
.no-results {
    text-align: center;
    padding: 40px;
    color: var(--text-light);
    font-size: 18px;
    display: none;
}
.no-results.show { display: block; }

/* ================= POPUP ================= */
.popup-overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.8);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 2000;
}
.popup-box {
    background: var(--bg-light);
    padding: 20px;
    width: 350px;
    border-radius: 12px;
    text-align: center;
    color: var(--text);
    animation: pop 0.3s ease;
}
@keyframes pop { from { transform: scale(0.6); opacity: 0; } to { transform: scale(1); opacity: 1; } }
.popup-box img { width: 150px; height: 220px; object-fit: cover; border-radius: 8px; margin-bottom: 10px; }
.popup-actions button {
    margin: 10px 5px;
    padding: 10px 18px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
}
.buy-btn { background: var(--primary); color: #fff; }
.buy-btn a { color: #fff; text-decoration: none; }
.read-btn { background: #2196f3; color: #fff; }

/* ================= TOAST NOTIFICATION ================= */
#toast {
    position: fixed;
    bottom: 30px; right: 30px;
    background: #333;
    color: #fff;
    padding: 15px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s, transform 0.3s;
    z-index: 9999;
}
#toast.show {
    opacity: 1;
    transform: translateY(-10px);
    pointer-events: auto;
}
.hidden {
    display: none !important;
}

</style>
</head>
<body>

<header>
<div class="header-content">
    <div class="logo">📚 BookVault</div>
    <nav class="nav-links">
        <a href="#">Home</a>
        <a href="#">Library</a>
        <a href="#">My Books</a>
        <a href="favourite.php">Favorites</a>
        <a href="payment/myorders.php">My Orders</a>
        <div class="profile-dropdown">
            <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="profile-icon">
            <div class="dropdown-menu">
                <a href="login/profile.php">My Profile</a>
                <a href="settings.php">Settings</a>
                <a href="login/logout.php" style="color:#ff4d4d;">Logout</a>
            </div>
        </div>
    </nav>
</div>
</header>

<div class="container">
    <h1 style="text-align:center;">Explore Library 📚</h1>

    <div class="search-box">
        <input type="text" id="searchInput" placeholder="Search books, authors, genres...">
    </div>

    <div class="category-section">
        <div class="section-title">Categories</div>
        <div class="categories">
            <div class="category active" data-category="All">All</div>
            <div class="category" data-category="Fiction">Fiction</div>
            <div class="category" data-category="Romance">Romance</div>
            <div class="category" data-category="Mystery">Mystery</div>
            <div class="category" data-category="Fantasy">Fantasy</div>
            <div class="category" data-category="Sci-Fi">Sci-Fi</div>
            <div class="category" data-category="Thriller">Thriller</div>
            <div class="category" data-category="Biography">Biography</div>
            <div class="category" data-category="History">History</div>
            <div class="category" data-category="Self-Help">Self-Help</div>
            <div class="category" data-category="Kids">Kids</div>
        </div>
    </div>

    <div class="section-title">Featured Books</div>
    <div class="featured-books">
        <div class="featured-card" data-category="Mystery" data-title="The Silent Observer" data-author="John Marcus">
            <img src="https://images.unsplash.com/photo-1528207776546-365bb710ee93?q=80&w=600">
            <div class="book-title">The Silent Observer</div>
            <div class="book-author">John Marcus</div>
        </div>
        <div class="featured-card" data-category="Sci-Fi" data-title="Digital Dreams" data-author="Clara Watson">
            <img src="https://images.unsplash.com/photo-1473862170180-87e2c23b4e90?auto=format&fit=crop&w=600&q=80">
            <div class="book-title">Digital Dreams</div>
            <div class="book-author">Clara Watson</div>
        </div>
        <div class="featured-card" data-category="Fantasy" data-title="Mystic Tales" data-author="Rachel Stone">
            <img src="https://images.unsplash.com/photo-1544934751-9cf9f2a5d6a9?auto=format&fit=crop&w=600&q=80">
            <div class="book-title">Mystic Tales</div>
            <div class="book-author">Rachel Stone</div>
        </div>
    </div>

    <div class="section-title">All Books</div>
    <div class="books-grid">
        <div id="popup" class="popup-overlay">
            <div class="popup-box">
                <span id="closePopup" class="close-btn">&times;</span>
                <img id="popupImg" src="" alt="">
                <h2 id="popupTitle"></h2>
                <p id="popupAuthor"></p>
                <p id="popupDesc"></p>
                <div class="popup-actions">
                    <button class="buy-btn"><a href="payment/payment.php">Buy Now</a></button>
                    <button class="read-btn">Read Online</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-category="Romance" data-title="Love & Letters" data-author="Emily Harper" data-file="../books/love-letters-of-great-men.pdf">
            <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=600">
            <div class="book-title">Love & Letters</div>
            <div class="book-author">Emily Harper</div>
            <div class="card-actions">
    <button class="fav-btn" onclick="addToFavorites(this)">
        ❤️ Add to Favorites
    </button>
</div>
            <button class="book-btn">Read More</button>
        </div>

        <div class="book-card" data-category="Fantasy" data-title="Stars Beyond" data-author="Michael Carter" data-file="../books/mystic-tales.pdf">
            <img src="https://images.unsplash.com/photo-1446776811953-b23d57bd21aa?q=80&w=600">
            <div class="book-title">Stars Beyond</div>
            <div class="book-author">Michael Carter</div>
            <div class="card-actions">
    <button class="fav-btn" onclick="addToFavorites(this)">
        ❤️ Add to Favorites
    </button>
</div>
            <button class="book-btn">Read More</button>
        </div>

        <div class="book-card" data-category="Fiction" data-title="Golden Kingdom" data-author="Samantha Brooks">
            <img src="https://images.unsplash.com/photo-1535905496755-26ae35d0ae54?q=80&w=600">
            <div class="book-title">Golden Kingdom</div>
            <div class="book-author">Samantha Brooks</div>
            <div class="card-actions">
    <button class="fav-btn" onclick="addToFavorites(this)">
        ❤️ Add to Favorites
    </button>
</div>
            <button class="book-btn">Read More</button>
        </div>
    </div>

    <div class="no-results" id="noResults">
        No books found matching your criteria. Try a different search or category.
    </div>
</div>

<!-- TOAST NOTIFICATION -->
<div id="toast"></div>

<script>
let currentCategory = 'All';
let searchTerm = '';

const searchInput = document.getElementById('searchInput');
const categories = document.querySelectorAll('.category');
const bookCards = document.querySelectorAll('.book-card');
const featuredCards = document.querySelectorAll('.featured-card');
const noResults = document.getElementById('noResults');

searchInput.addEventListener('input', (e) => { searchTerm = e.target.value.toLowerCase(); filterBooks(); });
categories.forEach(category => {
    category.addEventListener('click', () => {
        categories.forEach(c => c.classList.remove('active'));
        category.classList.add('active');
        currentCategory = category.dataset.category;
        filterBooks();
    });
});

function filterBooks() {
    let visibleCount = 0;
    bookCards.forEach(card => {
        const title = card.dataset.title.toLowerCase();
        const author = card.dataset.author.toLowerCase();
        const category = card.dataset.category;
        const matchesSearch = title.includes(searchTerm) || author.includes(searchTerm);
        const matchesCategory = currentCategory === 'All' || category === currentCategory;
        if(matchesSearch && matchesCategory) { card.classList.remove('hidden'); visibleCount++; }
        else { card.classList.add('hidden'); }
    });

    featuredCards.forEach(card => {
        const title = card.dataset.title.toLowerCase();
        const author = card.dataset.author.toLowerCase();
        const category = card.dataset.category;
        const matchesSearch = title.includes(searchTerm) || author.includes(searchTerm);
        const matchesCategory = currentCategory === 'All' || category === currentCategory;
        if(matchesSearch && matchesCategory) { card.classList.remove('hidden'); visibleCount++; }
        else { card.classList.add('hidden'); }
    });

    noResults.classList.toggle('show', visibleCount === 0);
}

// BOOK POPUP
document.querySelectorAll(".book-btn").forEach(btn => {
    btn.addEventListener("click", function () {
        const card = this.parentElement;
        document.getElementById("popupImg").src = card.querySelector("img").src;
        document.getElementById("popupTitle").innerText = card.dataset.title;
        document.getElementById("popupAuthor").innerText = "by " + card.dataset.author;
        document.getElementById("popupDesc").innerText = "This is a short summary of the book. Enjoy reading online or purchase instantly.";
        document.querySelector(".read-btn").dataset.file = card.dataset.file;
        document.getElementById("popup").style.display = "flex";
    });
});

document.querySelector(".read-btn").addEventListener("click", function() {
    const file = this.dataset.file;
    if(file){ window.open(file, "_blank"); }
    else{ showToast("Book file not available yet.", false); }
});

// FAVORITES & CART TOAST
function showToast(message, success=true){
    const toast = document.getElementById("toast");
    toast.innerText = message;
    toast.style.background = success ? "#28a745" : "#e74c3c";
    toast.classList.add("show");
    setTimeout(() => toast.classList.remove("show"), 2500);
}

function addToFavorites(el){
    const card = el.closest(".book-card");
    const item = { title: card.dataset.title, author: card.dataset.author, img: card.querySelector("img").src };
    let favs = JSON.parse(localStorage.getItem("favorites") || "[]");
    if(!favs.some(f=>f.title===item.title)){
        favs.push(item);
        localStorage.setItem("favorites", JSON.stringify(favs));
        showToast("Added to Favorites ❤️");
    } else { showToast("Already in Favorites!", false); }
}

function addToCart(el){
    const card = el.closest(".book-card");
    const item = { title: card.dataset.title, author: card.dataset.author, img: card.querySelector("img").src };
    let cart = JSON.parse(localStorage.getItem("cart") || "[]");
    if(!cart.some(c=>c.title===item.title)){
        cart.push(item);
        localStorage.setItem("cart", JSON.stringify(cart));
        showToast("Added to Cart 🛒");
    } else { showToast("Already in Cart!", false); }
}

// CLOSE POPUP
document.getElementById("closePopup").addEventListener("click", ()=>{ document.getElementById("popup").style.display="none"; });
document.getElementById("popup").addEventListener("click", (e)=>{ if(e.target===document.getElementById("popup")) document.getElementById("popup").style.display="none"; });

// LOGOUT FUNCTION
function handleLogout(){ if(confirm("Are you sure you want to logout?")) location.replace("login/login.php"); }
</script>

</body>
</html>
