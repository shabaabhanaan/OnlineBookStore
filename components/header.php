<?php
echo <<<HTML
<header class="header">
    <nav class="nav">
        <div class="logo">BookVault</div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="featured.php">Featured</a></li>
         <li><a href="../pages/collection.php">Collections</a></li>

           <li><a href="../review/reviews.php">Reviews</a></li>

            <li><a href="contact.php">Contact</a></li>
            <li><a href="pages/login/login.php">Login</a></li>
        </ul>
        <div class="search-bar">
            <input type="text" placeholder="Search books...">
        </div>
    </nav>
</header>

<style>
/* Header Background */
.header {
    background: #121212;
    padding: 1rem 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.6);
    position: sticky;
    top: 0;
    z-index: 1000;
}

/* Navigation Layout */
.nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1400px;
    margin: 0 auto;
}

/* Logo */
.logo {
    font-size: 1.8rem;
    font-weight: 700;
    color: #d81b60;
    letter-spacing: 1px;
}

/* Nav Links */
.nav-links {
    list-style: none;
    display: flex;
    gap: 2.5rem;
}

.nav-links a {
    text-decoration: none;
    color: #eaeaea;
    font-weight: 500;
    transition: 0.3s ease;
    padding-bottom: 3px;
    border-bottom: 2px solid transparent;
}

.nav-links a:hover {
    color: #d81b60;
    border-bottom: 2px solid #d81b60;
}

/* Search Bar */
.search-bar input {
    background: #1e1e1e;
    border: 1px solid #333;
    padding: 0.6rem 1rem;
    border-radius: 50px;
    color: #dcdcdc;
    width: 180px;
    transition: 0.3s;
}

.search-bar input::placeholder {
    color: #888;
}

.search-bar input:focus {
    width: 240px;
    outline: none;
    border-color: #d81b60;
}
</style>
HTML;
?>
